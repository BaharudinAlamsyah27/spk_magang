<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Intern extends Model
{
    use HasFactory;

    // DAFTAR KOLOM YANG BOLEH DIISI (Whitelisted)
    protected $fillable = [
        'nama_lengkap',
        'nis_nim',
        'asal_instansi',
        'jurusan',
        'no_hp',
        'tanggal_masuk',
        'tanggal_selesai',
        'foto',
        'status'
    ];
}