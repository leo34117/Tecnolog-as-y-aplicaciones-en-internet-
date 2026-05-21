@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Registro de Auditoría</h1>
    
    <div class="table-responsive shadow-sm">
        <table class="table table-striped table-hover border">
            <thead class="table-dark">
                <tr>
                    <th>Usuario</th>
                    <th>Modelo</th>
                    <th>ID</th>
                    <th>Acción</th>
                    <th>IP</th>
                    <th>Fecha</th>
                    <th>Detalles</th>
                </tr>
            </thead>
            <tbody>
                @forelse($audits as $audit)
                    <tr>
                        <td>{{ $audit->user_name }}</td>
                        <td>{{ $audit->model_type }}</td>
                        <td>{{ $audit->model_id }}</td>
                        <td>
                            <span class="badge bg-{{ $audit->action === 'create' ? 'success' : ($audit->action === 'update' ? 'warning' : 'danger') }}">
                                {{ strtoupper($audit->action) }}
                            </span>
                        </td>
                        <td>{{ $audit->ip_address }}</td>
                        <td>{{ $audit->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>
                            <a href="{{ route('admin.audits.show', $audit) }}" class="btn btn-sm btn-primary">
                                Ver
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">Sin registros de auditoría</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $audits->links() }}
    </div>
</div>
@endsection