<?php

namespace Database\Factories;

use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enrollment>
 */
class EnrollmentFactory extends Factory
{
    protected $model = Enrollment::class;

    public function definition(): array
    {
        return [
            'course_id' => null,
            'student_id' => null,
            'amount' => fake()->numberBetween(100000, 5000000),
            'enrolled_at' => now(),
        ];
    }
}