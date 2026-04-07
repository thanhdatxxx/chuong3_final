<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'video_url' => ['nullable', 'url', 'max:2048'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Vui lòng nhập tiêu đề bài học.',
            'title.string' => 'Tiêu đề bài học phải là chuỗi hợp lệ.',
            'title.max' => 'Tiêu đề bài học không được vượt quá 255 ký tự.',
            'content.required' => 'Vui lòng nhập nội dung bài học.',
            'content.string' => 'Nội dung bài học phải là chuỗi hợp lệ.',
            'video_url.url' => 'Liên kết video phải là URL hợp lệ.',
            'video_url.max' => 'Liên kết video không được vượt quá 2048 ký tự.',
            'sort_order.required' => 'Vui lòng nhập thứ tự bài học.',
            'sort_order.integer' => 'Thứ tự bài học phải là số nguyên.',
            'sort_order.min' => 'Thứ tự bài học phải lớn hơn hoặc bằng 0.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'tiêu đề',
            'content' => 'nội dung',
            'video_url' => 'liên kết video',
            'sort_order' => 'thứ tự',
        ];
    }
}