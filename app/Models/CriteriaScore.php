<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CriteriaScore extends Model
{
    use HasFactory;

    protected $fillable = ['intern_id', 'criteria_id', 'nilai'];
}