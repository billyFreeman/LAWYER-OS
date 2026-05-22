<?php

namespace App\Services\CRM;

use App\Models\Client;
use Illuminate\Support\Facades\Log;

class ClientSimilarityService
{
    /**
     * Finds potential duplicate clients in the CRM matching the extracted judgment data.
     */
    public function findDuplicates(array $extractedData): array
    {
        $name = trim($extractedData['plaintiff_name'] ?? '');
        $cin = strtoupper(trim($extractedData['cin'] ?? ''));
        $phone = trim($extractedData['phone'] ?? '');
        $address = trim($extractedData['address'] ?? '');

        if (empty($name) && empty($cin)) {
            return [];
        }

        // Retrieve all clients in the tenant (tenant scope is automatically applied by BelongsToTenant)
        $clients = Client::all();
        $matches = [];

        foreach ($clients as $client) {
            $score = 0;
            $reasons = [];

            // 1. Exact CIN Match
            if (!empty($cin) && !empty($client->cin) && strtoupper(trim($client->cin)) === $cin) {
                $score = 100;
                $reasons[] = "تطابق تام لرقم بطاقة التعريف الوطنية (CIN: {$cin})";
            }

            // 2. Exact Phone Match
            if ($score < 100 && !empty($phone) && !empty($client->phone) && trim($client->phone) === $phone) {
                $score = max($score, 90);
                $reasons[] = "تطابق تام لرقم الهاتف ({$phone})";
            }

            // 3. Name Similarity using Levenshtein distance
            $dbName = trim($client->name);
            if (!empty($name) && !empty($dbName)) {
                $distance = levenshtein(mb_strtolower($name), mb_strtolower($dbName));
                $maxLength = max(mb_strlen($name), mb_strlen($dbName));
                if ($maxLength > 0) {
                    $nameSim = 100 - ($distance / $maxLength) * 100;
                    if ($nameSim >= 75) {
                        $score = max($score, (int) $nameSim);
                        $reasons[] = "تطابق اسم بنسبة " . round($nameSim) . "%";
                    }
                }
            }

            // 4. Exact Address Match
            if ($score < 100 && !empty($address) && !empty($client->address) && trim($client->address) === $address) {
                $score = max($score, 50);
                $reasons[] = "تطابق تام للعنوان المكتوب";
            }

            if ($score >= 70) {
                $matches[] = [
                    'client' => $client,
                    'score' => $score,
                    'reasons' => $reasons,
                ];
            }
        }

        // Sort matches by similarity score descending
        usort($matches, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        Log::info("ClientSimilarityService found " . count($matches) . " potential duplicate CRM matches.");

        return $matches;
    }
}
