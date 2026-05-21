<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory; // 1. Importar
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\User;
use App\Models\Tag;
use App\Models\Comment;
use App\Traits\Auditable;

class Post extends Model
{
    use HasFactory;
    use Auditable;
    protected $fillable = ['title', 'content', 'category_id', 'published_at'];


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Relación: Un post puede tener muchos archivos adjuntos
    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }
}
