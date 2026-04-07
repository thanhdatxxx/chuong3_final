@extends('layouts.master')

@section('title', 'Thêm khóa học')
@section('page-title', 'Thêm khóa học')

@section('content')
    <x-form title="Thêm khóa học" description="Nhập thông tin, tải ảnh minh họa và hệ thống sẽ tự động tạo slug.">
        @include('courses._form', ['action' => route('courses.store'), 'method' => 'POST'])
    </x-form>
@endsection