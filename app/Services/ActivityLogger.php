<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    private static array $beforeUpdate = [];

    public static function record(string $event, ?Model $subject = null, ?array $changes = null, ?int $actorId = null, ?string $geoLocation = null): ActivityLog
    {
        $safeChanges = $changes === null ? null : self::sanitize($changes);

        return ActivityLog::create([
            'actor_user_id' => $actorId ?? Auth::id(),
            'event' => $event,
            'subject_type' => $subject ? $subject->getTable() : null,
            'subject_id' => $subject?->getKey(),
            'changes' => $safeChanges,
            'geo_location' => $geoLocation ? mb_substr($geoLocation, 0, 64) : null,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent() ? mb_substr(request()->userAgent(), 0, 1000) : null,
            'created_at' => now(),
        ]);
    }

    public static function watch(Model $model): void
    {
        $model::created(function (Model $record) {
            self::record('created', $record, ['after' => $record->getAttributes()]);
        });

        $model::updating(function (Model $record) {
            self::$beforeUpdate[spl_object_id($record)] = $record->getOriginal();
        });

        $model::updated(function (Model $record) {
            $before = self::$beforeUpdate[spl_object_id($record)] ?? [];
            unset(self::$beforeUpdate[spl_object_id($record)]);
            $changes = [];
            foreach ($record->getChanges() as $key => $after) {
                if (in_array($key, ['updated_at', 'created_at'], true)) {
                    continue;
                }
                $changes[$key] = ['before' => $before[$key] ?? null, 'after' => $after];
            }
            if ($changes !== []) {
                self::record('updated', $record, $changes);
            }
        });

        $model::deleted(function (Model $record) {
            self::record('deleted', $record, ['before' => $record->getAttributes()]);
        });
    }

    private static function sanitize(array $data): array
    {
        $safe = [];
        foreach ($data as $key => $value) {
            $normalizedKey = strtolower((string) $key);
            if (str_contains($normalizedKey, 'password') || str_contains($normalizedKey, 'token') || $normalizedKey === 'secret') {
                $safe[$key] = '[redacted]';
            } elseif (is_array($value)) {
                $safe[$key] = self::sanitize($value);
            } elseif (is_string($value)) {
                $safe[$key] = mb_substr($value, 0, 4000);
            } else {
                $safe[$key] = $value;
            }
        }

        return $safe;
    }
}
