@php
    $book = $book ?? null;
    $selectedCategories = old('category_ids', $book?->categories?->pluck('id')->toArray() ?? []);
@endphp

<!-- @if($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif -->

<div class="grid grid-cols-1 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Title</label>
        <input name="title" value="{{ old('title', $book->title ?? '') }}" class="mt-1 block w-full rounded border-gray-300" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Author</label>
        <input name="author" value="{{ old('author', $book->author ?? '') }}" class="mt-1 block w-full rounded border-gray-300" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Publisher</label>
        <input name="publisher" value="{{ old('author', $book->author ?? '') }}" class="mt-1 block w-full rounded border-gray-300" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">ISBN</label>
        <input name="isbn" value="{{ old('author', $book->author ?? '') }}" class="mt-1 block w-full rounded border-gray-300" />
    </div>

     <div>
        <label class="block text-sm font-medium text-gray-700">Publication date</label>
        <input name="publication_date" value="{{ old('publication_date', $book->publication_date ?? '') }}" class="mt-1 block w-full rounded border-gray-300" type="date" />
    </div>


    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Price</label>
            <input name="price" type="number" step="0.01" value="{{ old('price', $book->price ?? '') }}" class="mt-1 block w-full rounded border-gray-300" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Stock</label>
            <input name="stock_quantity" type="number" value="{{ old('stock', $book->stock_quantity ?? $book->stock_quantity ?? 0) }}" class="mt-1 block w-full rounded border-gray-300" />
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Cover Image</label>
        <div class="mb-2">
            @if(isset($book) && $book->cover_image)
                <img src="{{ $book->cover_image }}" alt="{{ $book->title }}" class="h-32">
            @endif
        </div>
        <input name="cover_image" value="{{ old('cover_image', $book->cover_image ?? '') }}" class="mt-1 block w-full rounded border-gray-300" type="file" />

    <div>
        <label class="block text-sm font-medium text-gray-700">Categories</label>
        <select name="category_ids[]" multiple class="mt-1 block w-full rounded border-gray-300">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ in_array($category->id, $selectedCategories) ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Description</label>
        <textarea name="description" rows="6" class="mt-1 block w-full rounded border-gray-300">{{ old('description', $book->description ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Book store</label>
        <select name="bookstore_id" class="mt-1 block w-full rounded border-gray-300">
            <option value="">Select a bookstore</option>
            @foreach($bookstores as $bookstore)
                <option value="{{ $bookstore->id }}" {{ (old('bookstore_id', $book->bookstore_id ?? '') == $bookstore->id) ? 'selected' : '' }}>{{ $bookstore->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">{{ $submitText ?? 'Save' }}</button>
    </div>
</div>
