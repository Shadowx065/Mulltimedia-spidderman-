<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comic extends Model
{
    use HasFactory;

    protected $table = 'comics';

    protected $fillable = [
        'titulo',
        'descripcion',
        'autor',
        'editorial',
        'numero',
        'anio',
        'portada'
    ];
}