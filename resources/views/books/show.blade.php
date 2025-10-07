@extends('layouts.customer')

@section('title', $book->title)

@section('page_title', $book->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/3 p-6">
                <img src="{{ $book->cover_image ?? '/images/default-book.jpg' }}" alt="{{ $book->title }}" class="w-full h-auto rounded-lg shadow">
            </div>
            <div class="md:w-2/3 p-6">
                <h1 class="text-3xl font-bold mb-2">{{ $book->title }}</h1>
                <p class="text-xl text-gray-600 mb-4">by {{ $book->author }}</p>
                <p class="text-2xl font-bold text-blue-600 mb-4">${{ number_format($book->price, 2) }}</p>
                <div class="mb-4">
                    <h3 class="text-lg font-semibold mb-2">Categories:</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($book->categories as $category)
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">{{ $category->name }}</span>
                        @endforeach
                    </div>
                </div>
                <p class="text-gray-700 mb-6">{{ $book->description }}</p>
                <div class="flex gap-4">
                    @auth
                    <form method="POST" action="{{ route('cart.add', $book->id) }}" class="mt-2">
                        @csrf
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add to Cart</button>
                    </form>
                    @else
                    <p class="text-sm text-gray-500 mt-2">Login to add to cart.</p>
                    @endauth
                    <button class="bg-gray-200 text-gray-800 px-6 py-2 rounded hover:bg-gray-300">Wishlist</button>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8">
        <h2 class="text-2xl font-bold mb-4">Reviews</h2>
        @if($book->reviews->count() > 0)
        @foreach($book->reviews as $review)
        <div class="bg-white rounded-lg shadow p-4 mb-4">
            <div class="flex items-center mb-2">
                <span class="font-semibold">{{ $review->user->first_name }} {{ $review->user->last_name }}</span>
                <span class="ml-2 text-yellow-500">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <=$review->rating)
                        ★
                        @else
                        ☆
                        @endif
                        @endfor
                </span>
            </div>
            <p class="text-gray-700">{{ $review->comment }}</p>
        </div>
        @endforeach
        @else
        <p class="text-gray-500">No reviews yet.</p>
        @endif
    </div>
</div>
@endsection