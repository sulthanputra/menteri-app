<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menteri extends Model
{
    protected $fillable = [
        'nama_menteri',
        'nama_kementerian',
        'periode',
    ];
}