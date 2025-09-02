<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::all();
        return view('items.index', compact('items'));
    }

    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'summary' => 'required|max:255',
            'details' => 'required'
        ]);

        $item = Item::create($request->only(['summary', 'details']));
        
        return redirect()->route('items.show', $item);
    }

    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'summary' => 'required|max:255',
            'details' => 'required'
        ]);

        $item->update($request->only(['summary', 'details']));
        
        return redirect()->route('items.show', $item);
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect('/');
    }
}