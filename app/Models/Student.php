<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'class',
        'birth_date',
        'address',
        'village',
        'contact',
        'photo',
    ];

    // Tambahkan casting untuk tanggal
    protected $casts = [
        'birth_date' => 'date',
    ];
}
