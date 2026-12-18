<?php

namespace App\Http\Controllers;

use App\Models\audit_logs;
use Illuminate\Support\Facades\Auth;

class auditoriaController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()?->isPedagogico, 403);

        $logs = audit_logs::with('user')
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->paginate(25);

        return view('pedagogico.auditoria', compact('logs'));
    }
}
