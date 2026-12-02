<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class AuditLogger
{
    /** Keys whose values must never be written to the audit trail. */
    private const REDACT = ['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'];

    public function log(string $event, ?Model $subject = null, ?array $old = null, ?array $new = null, ?int $userId = null): AuditLog
    {
        $request = request();
        $entry = AuditLog::create([
            'user_id' => $userId ?? auth()->id(),
            'event' => $event,
            'auditable_type' => $subject?->getMorphClass(),
            'auditable_id' => $subject?->getKey(),
            'old_values' => $this->redact($old),
            'new_values' => $this->redact($new),
            'ip_address' => $request?->ip(),
            'user_agent' => substr((string) $request?->userAgent(), 0, 512),
        ]);
        Log::channel('security')->info($event, ['audit_id' => $entry->id, 'user_id' => $entry->user_id, 'ip' => $entry->ip_address]);

        return $entry;
    }

    private function redact(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }
        foreach (self::REDACT as $k) {
            if (array_key_exists($k, $values)) {
                $values[$k] = '[redacted]';
            }
        }

        return $values;
    }
}
