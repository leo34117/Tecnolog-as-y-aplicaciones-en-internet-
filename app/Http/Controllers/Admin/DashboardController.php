<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; // ¡Importación clave para que no falle!
use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use App\Models\Audit;

class DashboardController extends Controller
{
    public function index()
    {
        // Recolectamos todas las estadísticas en un solo arreglo
        $stats = [
            'total_posts' => Post::count(),
            'total_users' => User::count(),
            'total_comments' => Comment::count(),
            'recent_posts' => Post::latest()->take(5)->get(),
            'recent_audits' => Audit::latest()->take(10)->get(),
        ];

        // Mandamos los datos a la vista del dashboard de administración
        return view('admin.dashboard', $stats);
    }
}