<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beasiswa extends Model
{
    protected $table = 'beasiswas';

    protected $fillable = [
        'nama_beasiswa',
        'penyelenggara',
        'jenjang',
        'deadline',
        'link'
    ];

}
