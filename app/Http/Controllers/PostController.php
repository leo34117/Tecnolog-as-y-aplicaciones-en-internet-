<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use Illuminate\Http\Request;
use App\Http\Requests\StorePostWithAttachmentsRequest;
use App\Services\FileService;
use App\Models\Attachment;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Traemos todos los posts junto con la información de su autor
        $posts = \App\Models\Post::with('author')->get(); 
        
        // Retornamos la vista que acabas de crear pasándole los datos
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostWithAttachmentsRequest $request)
    {
        // 1. Creamos el post con los datos validados
        $post = auth()->user()->posts()->create($request->validated());

        // 2. Si vienen archivos en el formulario, usamos el Servicio para guardarlos
        if ($request->hasFile('attachments')) {
            $fileService = new FileService();
            
            foreach ($request->file('attachments') as $file) {
                // Aquí usamos 'upload', que es el nombre correcto que le dimos en el Paso 5
                $fileService->upload($file, $post->id); 
            }
        }

        return redirect()->route('posts.show', $post)
                         ->with('success', 'Post con archivos creado exitosamente');
    }

    // Método exclusivo para borrar un archivo individual
    public function destroyAttachment(Attachment $attachment)
    {
        // Verificamos con tu Policy si el usuario es dueño del post al que pertenece el archivo
        $this->authorize('delete', $attachment->post);
        
        // Llamamos al servicio para que borre el registro en BD y el archivo físico
        $fileService = new FileService();
        $fileService->deleteAttachment($attachment);
        
        return redirect()->back()->with('success', 'Archivo eliminado');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Verificamos si tiene permiso de editar usando la Policy (la crearemos en el Paso 6)
        $this->authorize('update', $post); 

        // Actualizamos con los datos ya validados
        $post->update($request->validated());

        // Sincronizamos las etiquetas (borra las viejas y pone las nuevas)
        $post->tags()->sync($request->tags);

        return redirect()->route('posts.show', $post)->with('success', 'Post actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
