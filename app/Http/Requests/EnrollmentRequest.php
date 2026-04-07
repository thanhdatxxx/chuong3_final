<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
            'student_name' => ['required', 'string', 'max:255'],
            'student_email' => ['required', 'email', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Vui lòng chọn khóa học.',
            'course_id.exists' => 'Khóa học được chọn không tồn tại.',
            'student_name.required' => 'Vui lòng nhập tên học viên.',
            'student_name.string' => 'Tên học viên phải là chuỗi hợp lệ.',
            'student_name.max' => 'Tên học viên không được vượt quá 255 ký tự.',
            'student_email.required' => 'Vui lòng nhập email học viên.',
            'student_email.email' => 'Email học viên phải là địa chỉ hợp lệ.',
            'student_email.max' => 'Email học viên không được vượt quá 255 ký tự.',
        ];
    }

    public function attributes(): array
    {
        return [
            'course_id' => 'khóa học',
            'student_name' => 'tên học viên',
            'student_email' => 'email học viên',
        ];
    }
}