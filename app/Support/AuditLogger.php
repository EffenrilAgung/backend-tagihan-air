<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class AuditLogger
{
    /**
     * @param  array<string, mixed>  $context
     */
    public static function log(string $action, ?User $user = null, array $context = []): void
    {
        Log::info('[AUDIT] '.$action, array_merge([
            'user_id' => $user?->id,
            'email' => $user?->email,
            'ip' => request()->ip(),
        ], $context));
    }
}
