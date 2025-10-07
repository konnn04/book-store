@extends('layouts.admin')

@section('content')
<h1>Categories</h1>
@foreach($categories as $c)
    <div>{{ $c->name }}</div>
@endforeach
{{ $categories->links() }}
@endsection
