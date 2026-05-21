<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $post->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-700 text-base mb-6">{{ $post->content }}</p>

                <div class="border-t border-gray-200 pt-4">
                    <h3 class="text-lg font-semibold mb-2">Archivos Adjuntos:</h3>
                    
                    @if($post->attachments->count() > 0)
                        <ul class="divide-y divide-gray-200">
                            @foreach($post->attachments as $file)
                                <li class="py-3 flex justify-between items-center">
                                    <div>
                                        <a href="{{ asset('storage/' . $file->path) }}" target="_blank" class="text-blue-600 hover:underline">
                                            {{ $file->original_name }}
                                        </a>
                                        <span class="text-sm text-gray-500 ml-2">({{ number_format($file->size / 1024, 2) }} KB)</span>
                                    </div>
                                    
                                    @can('delete', $post)
                                        <form action="{{ route('attachments.destroy', $file->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-semibold">
                                                Eliminar
                                            </button>
                                        </form>
                                    @endcan
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 text-sm">No hay archivos adjuntos en esta publicación.</p>
                    @endif
                </div>

                <div class="mt-6">
                    <a href="{{ route('posts.index') }}" class="text-indigo-600 hover:text-indigo-900">&larr; Volver al listado</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>