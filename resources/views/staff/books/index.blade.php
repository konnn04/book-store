@extends('layouts.staff')

@section('content')
<h1>Your Books</h1>
@foreach($books as $book)
    <div>{{ $book->title }}</div>
@endforeach
{{ $books->links() }}
@endsection
