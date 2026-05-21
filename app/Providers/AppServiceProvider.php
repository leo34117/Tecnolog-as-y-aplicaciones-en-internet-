<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // 1. Agrega esta línea aquí arriba

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // 2. Definimos los permisos (Gates) aquí adentro

        Gate::define('view-dashboard', function ($user) {
            return $user->hasRole('admin') || $user->hasRole('editor'); // admin o editor pueden ver
        });

        Gate::define('edit-post', function ($user) {
            return $user->hasRole('admin') || $user->hasRole('editor'); // admin o editor pueden editar
        });

        Gate::define('delete-post', function ($user) {
            return $user->hasRole('admin'); // SOLO el admin puede borrar
        });
    }
}