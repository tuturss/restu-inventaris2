<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    //
    public function index() {
        $categories = Category::withCount('items')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $r) {
        $r->validate([
            'name' => 'required',
            'division' => 'required'
        ]);

        Category::create($r->all());

        return redirect()->back()->with('success', 'Data Di tambahkan');
    }

    public function update(Request $r, $id) {

        $r->validate([
            'name' => 'required|max:100',
            'division' => 'required'
        ]);

        $category = Category::where('id', $id)->first();

        $category->update([
            'name' => $r->name,
            'division' => $r->division
        ]);

        return redirect()->back()->with('success', 'Berhasil mengedit data');
    }
}
