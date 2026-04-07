<?php

namespace Database\Factories;

use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        $title = fake()->randomElement([
            'Giới thiệu tổng quan',
            'Cài đặt môi trường làm việc',
            'Tạo cấu trúc dự án',
            'Thiết kế cơ sở dữ liệu',
            'Xây dựng model và quan hệ',
            'Tạo giao diện danh sách',
            'Thêm mới và chỉnh sửa dữ liệu',
            'Xử lý xóa mềm và khôi phục',
            'Lọc và tìm kiếm dữ liệu',
            'Phân trang danh sách',
            'Tải tệp và ảnh minh họa',
            'Kiểm thử và hoàn thiện',
        ]);

        $content = fake()->randomElement([
            'Bài học này giới thiệu mục tiêu của phần học và các thành phần chính sẽ được triển khai trong hệ thống.',
            'Học viên cần chuẩn bị môi trường, kiểm tra cấu hình và cài đặt các gói cần thiết trước khi bắt đầu.',
            'Phần này hướng dẫn cách tổ chức mã nguồn, đặt tên file và liên kết giữa các lớp để dễ bảo trì hơn.',
            'Nội dung tập trung vào thao tác với dữ liệu, hiển thị thông tin và đảm bảo trải nghiệm người dùng rõ ràng.',
            'Sau khi hoàn thành bài học, học viên có thể áp dụng kiến thức vào biểu mẫu tạo mới, cập nhật và xóa dữ liệu.',
        ]);

        return [
            'course_id' => null,
            'title' => $title,
            'content' => $content.PHP_EOL.PHP_EOL.fake()->randomElement([
                'Các bước được viết ngắn gọn để học viên dễ đọc lại khi ôn tập.',
                'Mỗi ví dụ đều ưu tiên tiếng Việt để phù hợp với giao diện và dữ liệu của dự án.',
                'Người học có thể dựa vào phần này để thực hành trực tiếp trên màn hình quản trị.',
            ]),
            'video_url' => fake()->url(),
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }
}