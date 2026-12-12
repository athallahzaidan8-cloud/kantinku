<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoUpload extends Model
{
    protected $table = 'foto_upload';

    // Primary key-nya kolom 'nama' (teks), bukan id angka
    protected $primaryKey = 'nama';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'tipe',
        'data',
    ];
}
