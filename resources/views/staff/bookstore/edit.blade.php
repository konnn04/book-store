@extends('layouts.staff')

@section('content')
<h1>Edit Bookstore</h1>
<form method="post" action="{{ route('staff.bookstore.update') }}">@csrf @method('PUT')
    <input name="name" value="{{ $bookstore->name }}">
    <textarea name="description">{{ $bookstore->description }}</textarea>
    <button type="submit">Update</button>
</form>
@endsection
