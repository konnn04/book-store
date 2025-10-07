<?php

namespace App\Http\Controllers\Client;

use App\Models\Book;
use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::query();

        if ($request->has('category')) {
            $books = Category::where('id', $request->input('category'))->firstOrFail()->books();
        }

        if ($request->has('search')) {
            $search = $request->input('search');
            $books->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('author', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $books = $books->paginate(24)->withQueryString();

        $categories = Category::all();

        return view('books.index', compact('books', 'categories'));
    }

    public function show($id)
    {
        $book = Book::findOrFail($id);
        $reviews = $book->reviews()->latest(5)->get();
        return view('books.show', compact('book', 'reviews'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        $book = new Book();
        $book->title = $request->input('title');
        $book->author = $request->input('author');
        $book->description = $request->input('description');
        $book->category_id = $request->input('category_id');    
        $book->price = $request->input('price');
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $book->cover_image = $path;
        }
        $book->save();
        return redirect()->route('books.show', $book->id)->with('success', 'Book created successfully.');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        $book = Book::findOrFail($id);
        $book->title = $request->input('title');
        $book->author = $request->input('author');
        $book->description = $request->input('description');
        $book->category_id = $request->input('category_id');    
        $book->price = $request->input('price');
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $book->cover_image = $path;
        }
        $book->save();
        return redirect()->route('books.show', $book->id)->with('success', 'Book updated successfully.');
    }

    public function detete($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}
