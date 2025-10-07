@extends('layouts.admin')

@section('content')
<h1>Bookstores</h1>
@foreach($stores as $s)
    <div>{{ $s->name }}</div>
@endforeach
{{ $stores->links() }}
@endsection
