@extends('layouts.admin')

@section('content')
<h1>Orders</h1>
@foreach($orders as $order)
    <div>Order #{{ $order->id }} - {{ $order->customer?->name }}</div>
@endforeach
{{ $orders->links() }}
@endsection
