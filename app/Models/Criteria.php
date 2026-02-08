<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kriteria', // Contoh: Kedisiplinan
        'jenis',         // Benefit atau Cost
        'prioritas',     // Ranking 1, 2, 3 (Inputan Admin)
        'bobot'          // Hasil Hitung ROC (Otomatis)
    ];
}