<?php

namespace App\Services\CRM;

use App\Models\Client;

class ClientDuplicateDetectionService
{
    /**
     * Checks if a client already exists inside the active tenant context with a similar CIN, RC, or Name.
     * Returns an array with duplicate flags and matching client instances.
     */
    public function detect(array $params): array
    {
        $tenantId = auth()->check() ? auth()->user()->tenant_id : (tenant() ?: null);
        if (!$tenantId) {
            return ['has_duplicates' => false, 'matches' => []];
        }

        $matches = [];
        $hasDuplicates = false;

        // 1. Check exact CIN match
        if (!empty($params['cin'])) {
            $cinMatch = Client::where('tenant_id', $tenantId)
                ->where('cin', $params['cin'])
                ->first();

            if ($cinMatch) {
                $hasDuplicates = true;
                $matches[] = [
                    'client' => $cinMatch,
                    'reason' => 'رقم البطاقة الوطنية (CIN) متطابق بالكامل مع العميل: ' . $cinMatch->name,
                    'field' => 'cin'
                ];
            }
        }

        // 1.5 Check exact Phone match
        if (!empty($params['phone'])) {
            $phoneMatch = Client::where('tenant_id', $tenantId)
                ->where('phone', $params['phone'])
                ->first();

            if ($phoneMatch) {
                $hasDuplicates = true;
                $matches[] = [
                    'client' => $phoneMatch,
                    'reason' => 'رقم الهاتف متطابق بالكامل مع العميل: ' . $phoneMatch->name,
                    'field' => 'phone'
                ];
            }
        }

        // 2. Check exact RC match (corporate)
        if (!empty($params['rc'])) {
            $rcMatch = Client::where('tenant_id', $tenantId)
                ->where('rc', $params['rc'])
                ->first();

            if ($rcMatch) {
                $hasDuplicates = true;
                $matches[] = [
                    'client' => $rcMatch,
                    'reason' => 'رقم السجل التجاري (RC) متطابق بالكامل مع العميل: ' . $rcMatch->name,
                    'field' => 'rc'
                ];
            }
        }

        // 3. Check fuzzy name match (using soundex or basic ILIKE substring)
        if (!empty($params['name'])) {
            $cleanedName = trim($params['name']);
            $isSqlite = \DB::getDriverName() === 'sqlite';

            $nameMatches = Client::where('tenant_id', $tenantId)
                ->where(function ($query) use ($cleanedName, $isSqlite) {
                    $query->where('name', 'like', "%{$cleanedName}%");
                    
                    if (!$isSqlite) {
                        $query->orWhereRaw('soundex(name) = soundex(?)', [$cleanedName]);
                    }
                })
                ->get();

            foreach ($nameMatches as $nameMatch) {
                // Ensure we don't duplicate matches already found by CIN/RC
                $alreadyMatched = collect($matches)->contains(fn($m) => $m['client']->id === $nameMatch->id);
                if (!$alreadyMatched) {
                    $hasDuplicates = true;
                    $matches[] = [
                        'client' => $nameMatch,
                        'reason' => 'اسم مشابه للعميل المسجل: ' . $nameMatch->name,
                        'field' => 'name'
                    ];
                }
            }
        }

        return [
            'has_duplicates' => $hasDuplicates,
            'matches' => $matches
        ];
    }
}
