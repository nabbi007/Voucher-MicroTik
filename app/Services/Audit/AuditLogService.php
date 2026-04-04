<?php

namespace App\Services\Audit;

use App\Models\AuditLog;
use App\Models\User;

class AuditLogService
{
    /**
     * Persist an audit log entry.
     *
     * @param array<string, mixed>|null $detail
     */
    public function log(
        ?User $actor,
        string $action,
        ?string $targetType = null,
        ?int $targetId = null,
        ?array $detail = null
    ): AuditLog {
        return AuditLog::query()->create([
            'actor_type' => $actor?->role ?? 'system',
            'actor_id' => $actor?->id,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'detail' => $detail,
        ]);
    }
}

