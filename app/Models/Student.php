<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Data yang boleh diisi
    protected $fillable = [
        'no_daftar',
        'nama_lengkap',
        'nisn',
        'asal_sekolah',
        'email',
        'no_hp',
        'alamat',
        'nilai_rata_rata',
        'status'
    ];
}