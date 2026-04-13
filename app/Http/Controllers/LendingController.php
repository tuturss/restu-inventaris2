<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lending;
use App\Models\Item;
use App\Models\LendingDetail;
use Illuminate\Support\Facades\Auth;

class LendingController extends Controller
{
    //
    public function index() {
        $lendings = Lending::with('lendingDetails.item', 'user')->get();
        $items = Item::all();
        
        return view('lendings.index', compact('lendings', 'items'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'name' => 'required',
            'items' => 'required|array',
            'totals' => 'required|array',
        ]);

        foreach ($r->items as $index => $itemId) {

            $item = Item::find($itemId);
            $total = $r->totals[$index];

            if ($total > $item->available()) {
                return back()->with('failed', 'Jumlah peminjaman melebihi stok tersedia.');
            }
        }

        $lending = Lending::create([
            'name'     => $r->name,
            'user_id'  => auth()->id(),
            'ket'      => $r->ket,
            'date'     => now(),
            'total'    => 0,
            'edited_by' => Auth::user()->name
        ]);

        $totalAll = 0;

        foreach ($r->items as $index => $itemId) {

            $total = $r->totals[$index];

            LendingDetail::create([
                'lending_id' => $lending->id,
                'item_id'    => $itemId,
                'total'      => $total,
                'edited_by'  => Auth::user()->name
            ]);

            $totalAll += $total;
        }

        $lending->update(['total' => $totalAll]);

        return back()->with('success', 'Lending Added!');
    }

    public function return($id) {
        $lend = Lending::find($id);
        $lend->return_date = now();
        $lend->save();

        return back();
    }

    public function destroy($id) {
    $lending = Lending::find($id);

    // kalau belum return → balikin stock otomatis
    if (!$lending->return_date) {
        foreach ($lending->lendingDetails as $d) {
            // gak perlu update item karena available dihitung otomatis
        }
    }

    $lending->delete();
    return back();
}
}
