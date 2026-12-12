<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    // Tabel order_items tidak memakai kolom created_at dan updated_at
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'menu_id',
        'jumlah',
        'subtotal',
        'catatan',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
