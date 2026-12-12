<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    // Wajib ditulis, karena nama tabelnya 'notifikasi' (bukan 'notifikasis')
    protected $table = 'notifikasi';

    protected $fillable = [
        'user_id',
        'order_id',
        'pesan',
        'dibaca',
    ];

    protected function casts(): array
    {
        return [
            'dibaca' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
