<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string)$request->query('q',''));
        $logs = AuditLog::query()->with('actor')->orderByDesc('id');

        if ($q !== '') {
            $logs->where('action','like',"%{$q}%")
                ->orWhere('entity_type','like',"%{$q}%");
        }

        $logs = $logs->paginate(25)->withQueryString();
        return view('admin.audit.index', compact('logs','q'));
    }
}
