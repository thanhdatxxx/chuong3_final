<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        $name = fake()->randomElement([
            'Lập trình PHP cơ bản',
            'Xây dựng website với Laravel',
            'Thiết kế giao diện quản trị',
            'Cơ sở dữ liệu MySQL thực hành',
            'Quản lý dự án phần mềm',
            'Phân tích yêu cầu hệ thống',
            'Kiểm thử ứng dụng web',
            'Lập trình hướng đối tượng',
            'Kỹ thuật tối ưu hiệu năng',
            'Triển khai ứng dụng lên máy chủ',
            'Thực hành API RESTful',
            'Bảo mật ứng dụng web',
        ]);

        $description = fake()->randomElement([
            'Khóa học giúp học viên nắm vững kiến thức nền tảng và thực hành ngay trên dự án mẫu bằng tiếng Việt.',
            'Nội dung được sắp xếp từ dễ đến khó, phù hợp cho người mới bắt đầu và cả người muốn ôn tập lại kiến thức.',
            'Học viên sẽ đi qua từng bước xây dựng hệ thống hoàn chỉnh, từ thiết kế dữ liệu đến giao diện quản trị.',
            'Chương trình tập trung vào thực hành, giúp học viên hiểu quy trình làm việc và áp dụng được vào dự án thực tế.',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(10, 9999),
            'price' => fake()->numberBetween(100000, 5000000),
            'description' => $description.PHP_EOL.PHP_EOL.fake()->randomElement([
                'Phần bài học được trình bày ngắn gọn, rõ ràng và có ví dụ minh họa dễ theo dõi.',
                'Người học có thể dùng bộ dữ liệu mẫu này để kiểm tra danh sách, chi tiết và các bộ lọc của hệ thống.',
                'Mỗi bài học đều có thứ tự, nội dung và liên kết video để mô phỏng quy trình học tập đầy đủ.',
            ]),
            'image_path' => null,
            'status' => fake()->randomElement(['draft', 'published']),
        ];
    }
}