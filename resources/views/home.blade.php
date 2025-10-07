@extends('layouts.customer')

@section('title', 'Home')

@section('page_title', 'Welcome to the Book Store')

@section('content')
<section class="text-center py-12">
	<h2 class="text-4xl font-bold mb-4">Find your next favorite book</h2>
	<p class="text-gray-600 mb-6">Browse bestsellers, new arrivals, and curated collections from our community of bookstores.</p>
	<div class="flex justify-center gap-4">
	</div>
</section>

<section class="py-8">
	<h3 class="text-2xl font-semibold mb-4">Categories</h3>
	<div class="flex flex-wrap gap-2 mb-6">
		@foreach ( $categories as $category )
		<a href="{{
				 route('books.index', ['category' => $category->id]) }}
				" class="px-4 py-2 bg-blue-100 text-blue-800 rounded hover:bg-blue-200">
			{{ $category->name }} ({{ $category->books()->count() }})
		</a>
		@endforeach
	</div>

	<section class="py-8">
		<h3 class="text-2xl font-semibold mb-4">Last Added Books</h3>
		<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
			@foreach ( $books['lastest'] as $book )
			<article class="bg-white rounded shadow">
				<div class="bg-gray-100 mb-3 rounded flex items-center justify-center">
					<img src="{{ $book->cover_image ?? '/images/default-book.jpg' }}" alt="{{ $book->title }}" class="max-h-full">
				</div>
				<div class="p-4">
					<div class="flex items-center mb-2">
						@foreach ($book->categories as $c)
						<span class="text-sm bg-gray-200 text-gray-800 px-2 py-1 rounded mr-2">{{ $c->name }}</span>
						@endforeach
					</div>
					<h4 class="text-lg font-semibold mb-2">{{ $book->title }}</h4>
					<p class="text-gray-600 mb-2">by {{ $book->author }}</p>
					<p class="text-blue-600 font-bold mb-2">${{ number_format($book->price, 2) }}</p>
					<a href="{{ route('books.show', $book) }}" class="text-blue-500 hover:underline">View Details</a>
				</div>
			</article>
			@endforeach
		</div>
	</section>

	<section class="py-8">
		<h3 class="text-2xl font-semibold mb-4">Best seller</h3>
		<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
			@foreach ( $books['bestsellers'] as $book )
			<article class="bg-white rounded shadow">
				<div class="bg-gray-100 mb-3 rounded flex items-center justify-center">
					<img src="{{ $book->cover_image ?? '/images/default-book.jpg' }}" alt="{{ $book->title }}" class="max-h-full">
				</div>
				<div class="p-4">
					<div class="flex items-center mb-2">
						@foreach ($book->categories as $c)
						<span class="text-sm bg-gray-200 text-gray-800 px-2 py-1 rounded mr-2">{{ $c->name }}</span>
						@endforeach
					</div>
					<h4 class="text-lg font-semibold mb-2">{{ $book->title }}</h4>
					<p class="text-gray-600 mb-2">by {{ $book->author }}</p>
					<p class="text-blue-600 font-bold mb-2">${{ number_format($book->price, 2) }}</p>
					<a href="{{ route('books.show', $book) }}" class="text-blue-500 hover:underline">View Details</a>
				</div>
			</article>
			@endforeach
		</div>
	</section>


	<section class="py-8">
		<div class="bg-blue-50 p-6 rounded">
			<h4 class="text-lg font-semibold">Start selling your books</h4>
			<p class="text-gray-700">Open a bookstore and reach readers across the world.</p>
			<div class="mt-4">
			</div>
		</div>
	</section>
	@endsection