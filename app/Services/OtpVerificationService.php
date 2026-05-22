<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OtpVerificationService
{
    protected string $cachePrefix = 'otp_';
    protected int $expirationMinutes = 10;

    /**
     * Generate a 6-digit OTP and store it hashed in cache.
     */
    public function generateOtp(string $identifier): string
    {
        $otp = (string) rand(100000, 999999);
        
        // Store hashed OTP for security
        Cache::put(
            $this->getCacheKey($identifier),
            Hash::make($otp),
            now()->addMinutes($this->expirationMinutes)
        );

        // Store attempt count
        Cache::put($this->getCacheKey($identifier . '_attempts'), 0, now()->addMinutes($this->expirationMinutes));

        return $otp;
    }

    /**
     * Verify the provided OTP against the hashed value in cache.
     */
    public function verifyOtp(string $identifier, string $otp): bool
    {
        $hashedOtp = Cache::get($this->getCacheKey($identifier));
        
        if (!$hashedOtp) {
            return false;
        }

        $attemptsKey = $this->getCacheKey($identifier . '_attempts');
        $attempts = Cache::get($attemptsKey, 0);

        if ($attempts >= 5) {
            $this->clearOtp($identifier);
            return false;
        }

        if (Hash::check($otp, $hashedOtp)) {
            $this->clearOtp($identifier);
            return true;
        }

        Cache::increment($attemptsKey);
        return false;
    }

    /**
     * Clear the OTP from cache after successful verification or expiration.
     */
    public function clearOtp(string $identifier): void
    {
        Cache::forget($this->getCacheKey($identifier));
        Cache::forget($this->getCacheKey($identifier . '_attempts'));
    }

    protected function getCacheKey(string $identifier): string
    {
        return $this->cachePrefix . md5($identifier);
    }
}
