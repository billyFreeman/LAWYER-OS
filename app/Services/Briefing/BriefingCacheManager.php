<?php

namespace App\Services\Briefing;

use App\Models\User;
use App\Models\DailyBriefing;
use Illuminate\Support\Facades\Cache;

class BriefingCacheManager
{
    /**
     * Get the active cache version for a user.
     */
    public function getVersion(User $user): int
    {
        $key = "briefing.user.{$user->id}.version";
        
        // Default version is 1 if not exists
        return (int) Cache::rememberForever($key, function () {
            return 1;
        });
    }

    /**
     * Invalidate user's daily briefing cache by incrementing their version counter.
     */
    public function invalidateUser(User $user): void
    {
        $key = "briefing.user.{$user->id}.version";
        
        $currentVersion = $this->getVersion($user);
        
        Cache::forever($key, $currentVersion + 1);
    }

    /**
     * Build the fully qualified cache key for a specific user incorporating their current cache version.
     */
    public function getCacheKey(User $user): string
    {
        $version = $this->getVersion($user);
        
        return "briefing.user.{$user->id}.v{$version}";
    }

    /**
     * Retrieve cached daily briefing content.
     */
    public function get(User $user): ?DailyBriefing
    {
        $key = $this->getCacheKey($user);
        
        $cached = Cache::get($key);
        if (is_array($cached)) {
            return new DailyBriefing($cached);
        }
        return $cached instanceof DailyBriefing ? $cached : null;
    }

    /**
     * Cache daily briefing content.
     */
    public function put(User $user, DailyBriefing|array $content, int $ttlSeconds = 86400): void
    {
        $key = $this->getCacheKey($user);
        
        Cache::put($key, $content, $ttlSeconds);
    }
}
