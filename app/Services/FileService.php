<?php

namespace App\Services;

use App\Models\Attachment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileService
{
    /**
     * Sube el archivo físico al disco y guarda el registro en BD.
     */
    public function upload(UploadedFile $file, $postId)
    {
        // Generamos un nombre único combinando el tiempo y su extensión original
        $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();

        // Guardamos el archivo en la ruta 'storage/app/public/posts/{ID_DEL_POST}'
        $path = $file->storeAs('posts/' . $postId, $filename, 'public');

        // Creamos el registro en la tabla attachments
        return Attachment::create([
            'post_id' => $postId,
            'filename' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'path' => $path,
        ]);
    }

    /**
     * Elimina el archivo físico y su registro en la BD.
     */
    public function deleteAttachment(Attachment $attachment)
    {
        // Usamos la fachada Storage para borrar el archivo del disco 'public'
        Storage::disk('public')->delete($attachment->path);
        
        // Borramos el registro de la tabla
        $attachment->delete();
    }

    /**
     * Obtiene la ruta pública del archivo para mostrarlo en el navegador.
     */
    public function getFileUrl(Attachment $attachment)
    {
        return asset('storage/' . $attachment->path);
    }
}