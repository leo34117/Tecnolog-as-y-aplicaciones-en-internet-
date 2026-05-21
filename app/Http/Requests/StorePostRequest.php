<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    /**
     * Determine si el usuario está autorizado para hacer esta petición.
     */
    public function authorize(): bool
    {
        // Lo cambiamos a true. La seguridad la manejará la Policy después.
        return true;
    }

    /**
     * Reglas de validación.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:200|unique:posts',
            'content' => 'required|string|min:50',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'array|min:1|max:5',
            'tags.*' => 'exists:tags,id',
            'published_at' => 'nullable|date|after:today',
        ];
    }

    /**
     * Mensajes de error personalizados (traducidos al español).
     */
    public function messages(): array
    {
        return [
            'title.required' => 'El título es obligatorio',
            'title.min' => 'El título debe tener al menos 5 caracteres',
            'content.min' => 'El contenido debe tener al menos 50 caracteres',
            'tags.min' => 'Debes seleccionar al menos 1 etiqueta',
        ];
    }
}