<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    use HasFactory;

    protected $table = 'pengguna'; // Kunci biar gak eror
    protected $fillable = ['nama', 'kelas', 'jurusan', 'no_hp'];
}