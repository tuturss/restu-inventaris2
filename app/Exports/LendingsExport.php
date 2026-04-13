<?php

namespace App\Exports;

use App\Models\Lending;
use Maatwebsite\Excel\Concerns\FromArray;

class LendingsExport implements FromArray
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function array(): array
    {
        $lendings = Lending::with('lendingDetails')->get();

        $data = [];
        $data[] = ['Item', 'Total', 'Name', 'Ket.', 'Date', 'Return Date', 'Edited By'];

        foreach ($lendings as $l) {

        $data[] = [
            $l->lendingDetails->map(function($d){
                return optional($d->item)->name;
            })->implode(', ') ?: '-',
            $l->total,
            $l->name,
            $l->ket,
            $l->created_at->format('M d, Y'),
            $l->return_date ? $l->return_date->format('M d, Y') : '-',
            $l->edited_by ? $l->edited_by : '-'
        ];
        }

        return $data;
    }
}
