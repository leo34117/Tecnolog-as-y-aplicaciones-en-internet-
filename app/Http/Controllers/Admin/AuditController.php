<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; // Clase base obligatoria
use App\Models\Audit;

class AuditController extends Controller
{
    public function __construct()
    {
        // Protección estricta: Solo los usuarios con rol 'admin' pueden entrar aquí
        $this->middleware('role:admin');
    }

    public function index()
    {
        // Traemos todos los registros del más nuevo al más viejo, paginados de 20 en 20
        $audits = Audit::latest()->paginate(20);
        return view('admin.audits.index', compact('audits'));
    }

    public function show(Audit $audit)
    {
        // Muestra el detalle específico de un solo movimiento de auditoría
        return view('admin.audits.show', compact('audit'));
    }
}