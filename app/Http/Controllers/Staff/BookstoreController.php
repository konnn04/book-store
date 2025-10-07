<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Bookstore;

class BookstoreController extends Controller
{
    public function create()
    {
        return view('staff.bookstore.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

    $data['businessmantor_id'] = Auth::id();
        Bookstore::create($data);

        return redirect()->route('staff.dashboard')->with('success', 'Bookstore created.');
    }

    public function edit()
    {
    $bookstore = Bookstore::where('businessmantor_id', Auth::id())->firstOrFail();
        return view('staff.bookstore.edit', compact('bookstore'));
    }

    public function update(Request $request)
    {
    $bookstore = Bookstore::where('businessmantor_id', Auth::id())->firstOrFail();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $bookstore->update($data);
        return redirect()->route('staff.dashboard')->with('success', 'Bookstore updated.');
    }
}
