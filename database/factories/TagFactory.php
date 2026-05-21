<?php

namespace Database\Factories;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    protected $model = Tag::class;

    public function definition()
    {
        return [
            // Crea una sola palabra única para la etiqueta (ej. "novedades", "tech")
            'name' => $this->faker->unique()->word(),
        ];
    }
}
