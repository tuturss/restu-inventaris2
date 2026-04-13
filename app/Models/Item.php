<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    //
    protected $fillable = [
        'name', 'category_id', 'total', 'repair', 'lending_id'
    ];

    public function category() {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function lendingDetails()
    {
        return $this->hasMany(LendingDetail::class, 'item_id');
    }

    public function lendingTotal()
    {
        return $this->lendingDetails()->sum('total');
    }

    public function available()
    {
        $available = $this->total - $this->lendingTotal();
        return max($available, 0); // tidak akan minus
    }
}
