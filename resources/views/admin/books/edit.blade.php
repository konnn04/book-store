@extends('layouts.admin')

@section('title', 'Edit Book')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Edit Book</h1>

    <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.books.form', ['book' => $book, 'categories' => \App\Models\Category::all(), 'submitText' => 'Update'])
    </form>
@endsection
