<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bookstore;

class BookstoreController extends Controller
{
    public function index()
    {
        $stores = Bookstore::paginate(20);
        return view('admin.bookstores.index', compact('stores'));
    }

    public function create()
    {
        return view('admin.bookstores.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'businessmantor_id' => 'nullable|exists:users,id',
        ]);

        Bookstore::create($data);

        return redirect()->route('admin.bookstores.index')->with('success', 'Bookstore created.');
    }

    public function show(Bookstore $bookstore)
    {
        return view('admin.bookstores.show', compact('bookstore'));
    }

    public function edit(Bookstore $bookstore)
    {
        return view('admin.bookstores.edit', compact('bookstore'));
    }

    public function update(Request $request, Bookstore $bookstore)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'businessmantor_id' => 'nullable|exists:users,id',
        ]);

        $bookstore->update($data);

        return redirect()->route('admin.bookstores.index')->with('success', 'Bookstore updated.');
    }

    public function destroy(Bookstore $bookstore)
    {
        $bookstore->delete();
        return redirect()->route('admin.bookstores.index')->with('success', 'Bookstore deleted.');
    }
}
