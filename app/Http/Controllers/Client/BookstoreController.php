<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bookstore;

class BookstoreController extends Controller
{
    public function index(Request $request)
    {
        $query = Bookstore::query();
        
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }
        return view('bookstores.index');
    }

    public function show($id)
    {
        $bookstore = Bookstore::findOrFail($id);
        return view('bookstores.show', compact('bookstore'));
    }

    public function create()
    {
        return view('bookstores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'description' => 'nullable|string',
        ]);

        Bookstore::create($request->only('name', 'address', 'description'));

        return redirect()->route('bookstores.index')->with('success', 'Bookstore created successfully.');
    }

    public function edit($id)
    {
        $bookstore = Bookstore::findOrFail($id);
        return view('bookstores.edit', compact('bookstore'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'description' => 'nullable|string',
        ]);

        $bookstore = Bookstore::findOrFail($id);
        $bookstore->update($request->only('name', 'address', 'description'));

        return redirect()->route('bookstores.index')->with('success', 'Bookstore updated successfully.');
    }

    public function destroy($id)
    {
        $bookstore = Bookstore::findOrFail($id);
        $bookstore->delete();

        return redirect()->route('bookstores.index')->with('success', 'Bookstore deleted successfully.');
    }
}
