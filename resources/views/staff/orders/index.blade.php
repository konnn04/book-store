@extends('layouts.staff')

@section('content')
<h1>Orders for your bookstore</h1>
@foreach($orders as $order)
    <div>Order #{{ $order->id }}</div>
@foreach($order->items as $item)
    <div>- {{ $item->book?->title }} x {{ $item->quantity }}</div>
@endforeach
@endforeach
{{ $orders->links() }}
@endsection
