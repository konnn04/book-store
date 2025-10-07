@extends('layouts.admin')

@section('content')
<h1>Roles</h1>
<ul>
@foreach($roles as $role)
    <li>{{ $role->name }}</li>
@endforeach
</ul>
{{ $roles->links() }}
@endsection
