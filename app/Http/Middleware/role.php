<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class role
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403);
        }

        if ($user->isPedagogico) {
            return $next($request);
        }

        $permitted = collect($roles)->contains(function ($role) use ($user) {
            return match ($role) {
                'secretaria' => (bool) $user->isSecretaria,
                'professor' => (bool) $user->isProfessor,
                'membro' => (bool) $user->isMembro,
                'cordenador' => (bool) $user->isCordenador,
                'comum' => (bool) ($user->isAluno || $user->isEncarregado),
                'pedagogico' => (bool) $user->isPedagogico,
                default => false,
            };
        });

        abort_unless($permitted, 403);

        return $next($request);
    }
}
