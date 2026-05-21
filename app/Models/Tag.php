<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // 1. Importar

class Tag extends Model
{
    use HasFactory; // 2. Usar dentro de la clase

    protected $fillable = ['name'];

    // ... (sus relaciones si las tiene)
}