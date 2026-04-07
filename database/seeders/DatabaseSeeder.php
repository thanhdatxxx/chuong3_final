<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Student;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = Course::factory()->count(8)->create();
        $students = Student::factory()->count(20)->create();

        $courses->each(function (Course $course) {
            Lesson::factory()->count(rand(3, 6))->create([
                'course_id' => $course->id,
            ]);
        });

        for ($index = 0; $index < 35; $index++) {
            $course = $courses->random();
            $student = $students->random();

            Enrollment::updateOrCreate(
                [
                    'course_id' => $course->id,
                    'student_id' => $student->id,
                ],
                [
                    'amount' => $course->price,
                    'enrolled_at' => now()->subDays(rand(1, 60)),
                ]
            );
        }
    }
}
