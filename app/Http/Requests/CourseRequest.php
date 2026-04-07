<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'gt:0'],
            'description' => ['nullable', 'string'],
            'image' => [$this->isMethod('post') ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên khóa học.',
            'name.string' => 'Tên khóa học phải là chuỗi hợp lệ.',
            'name.max' => 'Tên khóa học không được vượt quá 255 ký tự.',
            'price.required' => 'Vui lòng nhập học phí.',
            'price.numeric' => 'Học phí phải là một con số.',
            'price.gt' => 'Học phí phải lớn hơn 0.',
            'description.string' => 'Mô tả phải là chuỗi hợp lệ.',
            'image.required' => 'Vui lòng chọn ảnh khóa học.',
            'image.image' => 'Tệp tải lên phải là hình ảnh.',
            'image.mimes' => 'Ảnh phải có định dạng jpg, jpeg, png hoặc webp.',
            'image.max' => 'Ảnh không được lớn hơn 4 MB.',
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'tên khóa học',
            'price' => 'học phí',
            'description' => 'mô tả',
            'image' => 'ảnh khóa học',
            'status' => 'trạng thái',
        ];
    }
}