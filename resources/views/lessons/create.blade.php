@extends('layouts.master')

@section('title', 'Thêm bài học')
@section('page-title', 'Thêm bài học')

@section('content')
    <x-form title="Thêm bài học" description="Bổ sung một bài học mới cho khóa học đang chọn và sắp xếp theo thứ tự.">
        @include('lessons._form', ['action' => route('courses.lessons.store', $course), 'method' => 'POST'])
    </x-form>
@endsection