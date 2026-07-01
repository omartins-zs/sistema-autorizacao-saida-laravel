<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogController extends Controller
{
    public function index()
    {
        // Apenas admin e rh podem visualizar logs
        $user = Auth::user();
        if (!$user->isRH()) {
            abort(403, 'Acesso não autorizado para esta funcionalidade.');
        }

        $logs = AuditLog::with('user')
            ->orderBy('id', 'desc')
            ->paginate(50);

        return view('audit-logs.index', [
            'titulo' => 'Logs de Auditoria',
            'logs' => $logs,
            'user' => $user
        ]);
    }
}
