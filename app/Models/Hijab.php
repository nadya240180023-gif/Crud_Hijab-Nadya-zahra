<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hijab extends Model
{
    protected $fillable = ['nama', 'harga', 'stok', 'deskripsi'];
}