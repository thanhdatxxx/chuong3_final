# Course Management System

Mini project quản lý khóa học xây dựng bằng Laravel 12, Eloquent ORM, FormRequest, Soft Delete và Blade Components.

## Tính năng chính

- Quản lý khóa học: thêm, sửa, xóa mềm, khôi phục
- Quản lý bài học theo từng khóa học
- Quản lý đăng ký học viên qua bảng trung gian `enrollments`
- Dashboard thống kê tổng số khóa học, học viên, doanh thu và khóa học nhiều học viên nhất
- Tìm kiếm, lọc và sắp xếp theo tên, giá, trạng thái, số học viên, ngày tạo
- Eager loading quan hệ để hạn chế N+1 query

## Yêu cầu hệ thống

- PHP 8.2+
- Composer
- Node.js 18+

## Cài đặt

```bash
composer install
npm install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run dev
php artisan serve
```

## Tài khoản dữ liệu mẫu

Project này không dùng authentication, nên có thể truy cập trực tiếp các màn hình qua menu sidebar.

## Cấu trúc chính

- `app/Models/Course.php`
- `app/Models/Lesson.php`
- `app/Models/Student.php`
- `app/Models/Enrollment.php`
- `app/Http/Controllers/CourseController.php`
- `app/Http/Controllers/LessonController.php`
- `app/Http/Controllers/EnrollmentController.php`
- `app/Http/Controllers/DashboardController.php`
- `app/Http/Requests/CourseRequest.php`
- `resources/views/layouts/master.blade.php`

## Ghi chú kỹ thuật

- `Course` dùng `SoftDeletes` và hỗ trợ restore.
- `Course::scopePublished()` và `Course::scopePriceBetween()` phục vụ lọc nâng cao.
- Danh sách khóa học eager load `lessons` và `enrollments` để tránh N+1 query.
- Upload ảnh lưu trong disk `public` và hiển thị qua `Storage::url()`.
- Nếu chưa gắn `image_path` trong database, hệ thống vẫn tự dò ảnh theo slug trong `public/images/courses` hoặc `storage/app/public/courses` rồi hiển thị.
- Tên file ảnh nên khớp với slug của khóa học, ví dụ `lap-trinh-php-co-ban.jpg`.

## ERD ngắn gọn

```mermaid
erDiagram
	COURSES ||--o{ LESSONS : has_many
	COURSES ||--o{ ENROLLMENTS : has_many
	STUDENTS ||--o{ ENROLLMENTS : has_many
	COURSES ||--o{ STUDENTS : belongs_to_many
```

## Chạy lại database mẫu

```bash
php artisan migrate:fresh --seed
```
