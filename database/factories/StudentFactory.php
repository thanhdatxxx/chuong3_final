<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        $name = fake()->randomElement([
            'Nguyễn Văn An',
            'Trần Thị Mai',
            'Lê Hoàng Nam',
            'Phạm Ngọc Anh',
            'Hoàng Minh Khoa',
            'Võ Thu Hà',
            'Đặng Quốc Bảo',
            'Bùi Thanh Tùng',
            'Ngô Mỹ Linh',
            'Đỗ Gia Huy',
            'Phan Thảo Nguyên',
            'Huỳnh Tuấn Kiệt',
            'Lý Bảo Trâm',
            'Nguyễn Thanh Tâm',
            'Trịnh Quốc Khánh',
            'Cao Minh Châu',
            'Vũ Đức Long',
            'Dương Khánh Vy',
            'Tạ Quốc Hưng',
            'Lâm Phương Nhi',
            'Mai Đức Anh',
            'Phùng Thùy Dung',
            'Quách Gia Bảo',
            'Tô Ngọc Hân',
        ]);

        return [
            'name' => $name,
            'email' => Str::slug($name).'.'.fake()->unique()->numberBetween(1000, 9999).'@example.com',
        ];
    }
}