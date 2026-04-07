<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'price',
        'description',
        'image_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('sort_order');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'enrollments')
            ->withPivot(['amount', 'enrolled_at'])
            ->withTimestamps();
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopePriceBetween($query, ?float $min = null, ?float $max = null)
    {
        return $query
            ->when($min !== null, fn ($builder) => $builder->where('price', '>=', $min))
            ->when($max !== null, fn ($builder) => $builder->where('price', '<=', $max));
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image_path) {
            return Storage::url($this->image_path);
        }

        $slug = Str::slug($this->slug ?: $this->name);
        $extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        foreach ($extensions as $extension) {
            $storagePath = "courses/{$slug}.{$extension}";

            if (Storage::disk('public')->exists($storagePath)) {
                return Storage::url($storagePath);
            }
        }

        foreach (['images/courses', 'images'] as $directory) {
            foreach ($extensions as $extension) {
                $absolutePath = public_path("{$directory}/{$slug}.{$extension}");

                if (is_file($absolutePath)) {
                    return asset(str_replace('\\', '/', "{$directory}/{$slug}.{$extension}"));
                }
            }
        }

        return null;
    }

    public function getFormattedPriceAttribute(): string
    {
        return number_format((float) $this->price, 0, ',', '.')."\u{00A0}đ";
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            static::withTrashed()
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}