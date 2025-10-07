@extends('layouts.customer')

@section('title', 'Books')

@section('page_title', 'Browse Books')

@section('content')
    <div class="mb-6">
        <form method="GET" action="{{ route('books.index') }}" class="flex gap-4 mb-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title, author, or description..." class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Search</button>
        </form>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('books.index') }}" class="px-4 py-2 bg-gray-100 text-gray-800 rounded hover:bg-gray-200 {{ !request('category') ? 'bg-blue-100 text-blue-800' : '' }}">All Categories</a>
            @foreach ($categories as $category)
                <a href="{{ route('books.index', ['category' => $category->id]) }}" class="px-4 py-2 bg-gray-100 text-gray-800 rounded hover:bg-gray-200 {{ request('category') == $category->id ? 'bg-blue-100 text-blue-800' : '' }}">
                    {{ $category->name }} ({{ $category->books()->count() }})
                </a>
            @endforeach
        </div>
    </div>


    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse ($books as $book)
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

                    @auth
                        <form method="POST" action="{{ route('cart.add', $book->id) }}" class="mt-2">
                            @csrf
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add to Cart</button>
                        </form>
                    @else
                        <p class="text-sm text-gray-500 mt-2">Login to add to cart.</p>
                    @endauth
                </div>
            </article>
        @empty
            <p class="col-span-full text-center text-gray-500">No books found.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $books->links() }}
    </div>
@endsection