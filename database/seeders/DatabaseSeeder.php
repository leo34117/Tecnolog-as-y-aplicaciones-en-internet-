<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Comment;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Crear usuario admin
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Asignar rol admin
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $admin->roles()->attach($adminRole);
        }

        // 2. Crear más usuarios (10 falsos)
        $users = User::factory(10)->create();
        $editorRole = Role::where('name', 'editor')->first();
        
        // Asignar rol de editor a 5 de esos usuarios al azar
        if ($editorRole) {
            $users->random(5)->each(function ($user) use ($editorRole) {
                $user->roles()->attach($editorRole);
            });
        }

        // 3. Crear 5 categorías
        $categories = Category::factory(5)->create();

        // 4. Crear 50 posts y amarrarlos a usuarios/categorías al azar
        Post::factory(50)
            ->for($users->random(), 'author')
            ->for($categories->random(), 'category')
            ->create()
            ->each(function ($post) {
                
                // Por cada post, crear 3 etiquetas y amarrarlas
                $tags = Tag::factory(3)->create();
                $post->tags()->attach($tags);
                
                // Por cada post, crear 5 comentarios
                Comment::factory(5)->for($post)->create();
            });
    }
}