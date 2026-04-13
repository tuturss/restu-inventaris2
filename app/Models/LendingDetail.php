<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LendingDetail extends Model
{
    //
    protected $fillable = [
        'lending_id', 'item_id', 'total'
    ];

    public function lending() {
        return $this->belongsTo(Lending::class);
    }

    public function item() {
        return $this->belongsTo(Item::class);
    }
}
