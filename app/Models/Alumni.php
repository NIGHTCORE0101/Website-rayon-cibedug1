<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk memastikan nama tabel yang benar
    protected $table = 'alumni';

    protected $fillable = [
        'name',
        'graduation_year',
        'university',
        'major',
        'description',
        'photo',
    ];
}
