<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class PasswordChangeAuditor
{
    public static function record(Request $request, User $user, string $event): ActivityLog
    {
        $knownLogins = ActivityLog::query()
            ->where('actor_user_id', $user->id)
            ->where('event', 'login.succeeded')
            ->latest('created_at')
            ->limit(50)
            ->get(['ip_address', 'user_agent']);

        $device = self::deviceLabel($request->userAgent());
        $knownDevices = $knownLogins->map(fn ($login) => self::deviceLabel($login->user_agent))->unique()->values();
        $knownIps = $knownLogins->pluck('ip_address')->filter()->unique();
        $newDevice = $knownDevices->isNotEmpty() && ! $knownDevices->contains($device);
        $newNetwork = filled($request->ip()) && $knownIps->isNotEmpty() && ! $knownIps->contains($request->ip());

        return ActivityLogger::record($event, $user, [
            'device' => $device,
            'new_device' => $newDevice,
            'new_network' => $newNetwork,
            'security_alert' => $knownLogins->isNotEmpty() && $newDevice && $newNetwork,
        ], $user->id);
    }

    private static function deviceLabel(?string $userAgent): string
    {
        $agent = strtolower((string) $userAgent);
        $system = match (true) {
            str_contains($agent, 'android') => 'Android',
            str_contains($agent, 'iphone') || str_contains($agent, 'ipad') || str_contains($agent, 'ios') => 'iOS',
            str_contains($agent, 'windows') => 'Windows',
            str_contains($agent, 'macintosh') || str_contains($agent, 'mac os') => 'macOS',
            str_contains($agent, 'linux') || str_contains($agent, 'x11') => 'Linux',
            default => 'Unknown OS',
        };
        $browser = match (true) {
            str_contains($agent, 'edg/') => 'Edge',
            str_contains($agent, 'opr/') => 'Opera',
            str_contains($agent, 'firefox/') => 'Firefox',
            str_contains($agent, 'chrome/') => 'Chrome',
            str_contains($agent, 'safari/') => 'Safari',
            default => 'Unknown browser',
        };

        return $system.' · '.$browser;
    }
}
