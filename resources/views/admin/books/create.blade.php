@extends('layouts.admin')

@section('title', 'Create Book')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Create Book</h1>

    <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.books.form', ['categories' => \App\Models\Category::all(), 'submitText' => 'Create'])
    </form>
@endsection
