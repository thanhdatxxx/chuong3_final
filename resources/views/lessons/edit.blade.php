@extends('layouts.master')

@section('title', 'Chỉnh sửa bài học')
@section('page-title', 'Chỉnh sửa bài học')

@section('content')
    <x-form title="Chỉnh sửa bài học" description="Cập nhật thông tin bài học nhưng vẫn giữ nguyên dữ liệu hiện tại trên biểu mẫu.">
        @include('lessons._form', ['action' => route('courses.lessons.update', [$course, $lesson]), 'method' => 'PUT'])
    </x-form>
@endsection