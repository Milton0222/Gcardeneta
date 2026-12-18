<?php

namespace App\Services;

use App\Models\audit_logs;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    public static function registrar(
        string $service,
        string $entityType,
        ?int $entityId,
        string $entityLabel,
        ?string $url = null
    ): void {
        audit_logs::create([
            'user_id' => Auth::id(),
            'service' => $service,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'entity_label' => $entityLabel,
            'url' => $url,
            'occurred_at' => now(),
        ]);
    }
}
