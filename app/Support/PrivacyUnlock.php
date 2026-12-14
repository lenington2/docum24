<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class PrivacyUnlock
{
    const MINUTES = 30;

    protected static function key($uid): string { return "privacy_unlock:{$uid}"; }
    protected static function codeKey($uid): string { return "privacy_code:{$uid}"; }

    public static function unlock($uid): int
    {
        $until = now()->addMinutes(self::MINUTES)->timestamp;
        Cache::put(self::key($uid), $until, now()->addMinutes(self::MINUTES));
        return $until;
    }

    public static function isUnlocked($uid): bool
    {
        return (bool) Cache::get(self::key($uid));
    }

    public static function until($uid): ?int
    {
        return Cache::get(self::key($uid));
    }

    public static function putCode($uid, string $code): void
    {
        Cache::put(self::codeKey($uid), $code, now()->addMinutes(10));
    }

    public static function checkCode($uid, string $code): bool
    {
        $stored = Cache::get(self::codeKey($uid));
        if ($stored && hash_equals((string) $stored, (string) $code)) {
            Cache::forget(self::codeKey($uid));
            return true;
        }
        return false;
    }
}
