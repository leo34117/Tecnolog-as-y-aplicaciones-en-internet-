<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // 1. Importar
use App\Models\Post;
use App\Traits\Auditable;

class Category extends Model
{
    use HasFactory; // 2. Usar dentro de la clase
    use Auditable; // 2. Activar

    protected $fillable = ['name', 'description'];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}

