@extends('layouts.master')

@section('title', 'Ghi danh học viên')
@section('page-title', 'Ghi danh học viên')

@section('content')
    <x-form title="Ghi danh học viên" description="Chọn một khóa học và nhập thông tin học viên để tạo hoặc dùng lại bản ghi theo email.">
        @include('enrollments._form', ['action' => route('enrollments.store')])
    </x-form>
@endsection