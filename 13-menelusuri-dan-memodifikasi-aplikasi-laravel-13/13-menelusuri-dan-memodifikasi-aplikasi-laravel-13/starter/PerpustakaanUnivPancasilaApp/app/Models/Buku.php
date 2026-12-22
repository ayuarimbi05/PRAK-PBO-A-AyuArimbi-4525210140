<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'Buku';
    protected $fillable =[
    'isbn',
    'nama penulis',
    'title',
    'jumlah_eksamplar',
    ];

    protected $casts= [
    'jumlah_eksamplar' =>'integer',
    ];

    
}
