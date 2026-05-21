<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Post;

class Attachment extends Model
{
    // ¡Prevenimos el MassAssignmentException!
    protected $fillable = [
        'post_id', 
        'filename', 
        'original_name', 
        'mime_type', 
        'size', 
        'path'
    ];

    // Relación: Un archivo adjunto pertenece a un Post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
