<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;
    protected $fillable = [
        'no_kamar',
        'nama_kamar',
        'lantai_kamar',
        'foto_kamar',
        'harga_kamar',
        'status_kamar',
    ];
}
