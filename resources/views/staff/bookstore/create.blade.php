@extends('layouts.staff')

@section('content')
<h1>Create Bookstore</h1>
<form method="post" action="{{ route('staff.bookstore.store') }}">@csrf
    <input name="name" placeholder="Name">
    <textarea name="description" placeholder="Description"></textarea>
    <button type="submit">Create</button>
</form>
@endsection
