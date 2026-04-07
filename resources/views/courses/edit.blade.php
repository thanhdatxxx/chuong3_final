@extends('layouts.master')

@section('title', 'Chỉnh sửa khóa học')
@section('page-title', 'Chỉnh sửa khóa học')

@section('content')
    <x-form title="Chỉnh sửa khóa học" description="Cập nhật thông tin hiện tại mà vẫn giữ dữ liệu cũ trên biểu mẫu.">
        @include('courses._form', ['action' => route('courses.update', $course), 'method' => 'PUT'])
    </x-form>
@endsection