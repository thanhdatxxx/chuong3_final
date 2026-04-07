# Báo Cáo Mini Project Course Management System

## 1. Mô tả bài toán

Hệ thống quản lý khóa học trực tuyến cho phép:

- Quản lý khóa học
- Quản lý bài học trong từng khóa học
- Quản lý đăng ký học viên
- Dashboard thống kê và tìm kiếm nâng cao

## 2. Sơ đồ ERD

```mermaid
erDiagram
    COURSES ||--o{ LESSONS : has_many
    COURSES ||--o{ ENROLLMENTS : has_many
    STUDENTS ||--o{ ENROLLMENTS : has_many
    COURSES ||--o{ STUDENTS : belongs_to_many
```

## 3. Phác thảo giao diện

- Layout master có sidebar: Dashboard, Courses, Lessons, Enrollments
- Màn hình dashboard hiển thị số liệu tổng quan
- Màn hình courses hiển thị danh sách, tìm kiếm, lọc, sắp xếp, soft delete và restore
- Màn hình lessons hiển thị bài học theo khóa học và theo thứ tự order
- Màn hình enrollments cho phép đăng ký học viên và xem danh sách theo khóa học

## 4. Giải thích code chính

### Relationship

- `Course hasMany Lesson`
- `Course hasMany Enrollment`
- `Student hasMany Enrollment`
- `Course belongsToMany Student` qua bảng `enrollments`

### Validation

- `CourseRequest` kiểm tra `required`, `price > 0`, upload ảnh, và trạng thái hợp lệ
- `LessonRequest` kiểm tra tiêu đề, nội dung, URL video và order
- `EnrollmentRequest` kiểm tra khóa học, tên và email học viên

### Optimization

- Danh sách khóa học dùng eager loading `with(['lessons', 'enrollments'])`
- Dùng `withCount()` để lấy số bài học và số học viên mà không cần query lặp
- Dashboard và danh sách liên quan đều tránh N+1 query

## 5. 4 câu hỏi lý thuyết

> Điền theo đề lý thuyết chính thức của giảng viên/lớp nếu có.

1. [Câu hỏi 1]
2. [Câu hỏi 2]
3. [Câu hỏi 3]
4. [Câu hỏi 4]

## 6. Kết quả đạt được

- CRUD khóa học
- CRUD bài học
- Đăng ký học viên
- Dashboard thống kê
- Tìm kiếm, lọc, sắp xếp
- Soft delete và restore