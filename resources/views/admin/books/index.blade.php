@extends('layouts.admin')

@section('content')
<h1>Books</h1>

<div class="mb-4 text-gray-600 flex justify-between items-center">
    <div>
        <span class="font-medium">{{ $books->total() }}</span> book(s) found.
    </div>
    <div>
        <a href="{{ route('admin.books.create') }}" class="btn btn-primary bg-green ">Add New Book</a>
    </div>
</div>


<table class="table-auto w-full border-collapse border border-gray-200">
    <thead>
        <tr>
            <th>ID</th>
            <th></th>
            <th>Title</th>
            <th>Author</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $b)
        <tr>
            <td>
                {{ $b->id }}
            </td>
            <td>
                <img src="{{ $b->cover_image }}" alt="Cover" style="height: 80px;">
            </td>
            <td>
                {{ $b->title }}
            </td>
            <td>
                {{ $b->author }}
            </td>
            <td>
                {{ $b->price }} $
            </td>
            <td>
                {{ $b->stock_quantity }}
            </td>
            <td>
                <a href="{{ route('admin.books.edit', $b->id) }}" class="text-blue-600 hover:underline">Edit</a>
                <form action="{{ route('admin.books.destroy', $b->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>

        </tr>
        @endforeach
    </tbody>
</table>
{{ $books->links() }}
@endsection