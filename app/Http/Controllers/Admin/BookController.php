<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Bookstore;
use App\Models\Category;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('categories')->paginate(20);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        $bookstores = Bookstore::all();
        return view('admin.books.create', compact('categories', 'bookstores'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0',
            'publication_date' => 'nullable|date',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_ids' => 'nullable|array',
            'bookstore_id' => 'nullable|exists:bookstores,id',
            'category_ids.*' => 'exists:categories,id',
        ]);

        if ($request->hasFile('cover_image')) {
            $cover_image = $request->file('cover_image');
            $cover_image_filename = time() . '_' . uniqid() . '.' . $cover_image->getClientOriginalExtension();

            $targetDir = public_path('storage/cover_images');
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            $cover_image->move($targetDir, $cover_image_filename);
            $data['cover_image'] = 'storage/cover_images/' . $cover_image_filename;
        }

        $book = Book::create($data);
        if (!empty($data['category_ids'])) {
            $book->categories()->sync($data['category_ids']);
        }

        return redirect()->route('admin.books.index')->with('success', 'Book created.');
    }

    public function show(Book $book)
    {
        return view('admin.books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        $bookstores = Bookstore::all();
        return view('admin.books.edit', compact('book', 'categories', 'bookstores'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_ids' => 'nullable|array',
            'publication_date' => 'nullable|date',
            'publication_date' => 'nullable|date',
            'bookstore_id' => 'nullable|exists:bookstores,id',
            'category_ids.*' => 'exists:categories,id',
        ]);


        if ($request->hasFile('cover_image')) {
            $cover_image = $request->file('cover_image');
            $imageName = time() . '_' . Str::random(10) . '.' . $cover_image->extension();
            $cover_image->move(public_path('uploads'), $imageName); 
            $data['cover_image'] = '/uploads/' . $imageName;
        }

        $book->update($data);
        if (array_key_exists('category_ids', $data)) {
            $book->categories()->sync($data['category_ids'] ?? []);
        }

        // dd($data);
        return redirect()->route('admin.books.index')->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Book deleted.');
    }
}
