<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Item;
use App\Models\Category;

class ItemController extends Controller
{
    public function index() {
        $items = Item::with('lendingDetails.lending')->get();
        $categories = Category::all();

        return view('items.index', compact('items', 'categories'));
    }

    public function staffIndex() {
        $items = Item::all();
        $categories = Category::all();

        return view('items.staff.index', compact('items', 'categories'));
    }

    public function store(Request $r) {
        $r->validate([
            'name' => 'required',
            'category' => 'required',
            'total' => 'required|integer',
        ]);

        Item::create([
            'name' => $r->name,
            'category_id' => $r->category,
            'total' => $r->total,
            'repair' => 0,
        ]);

        return back()->with('success', 'added');
    }

    public function update(Request $r, $id) {
        $item = Item::findOrFail($id);

        // validasi
        $r->validate([
            'name' => 'required',
            'category_id' => 'required',
            'total' => 'required|integer',
            'new_broke_item' => 'nullable|integer|min:0',
        ]);

        // ambil nilai repair lama
        $oldRepair = $item->repair;
        // tambahin klo misal ada new broke item
        $newRepair = $oldRepair + ($r->new_broke_item ?? 0);

        // update item
        $item->update([
            'name' => $r->name,
            'category_id' => $r->category_id,
            'total' => $r->total,
            'repair' => $newRepair,
        ]);

        return back()->with('success', 'updated');
    }
 }