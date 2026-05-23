<?php

namespace App\Services\CRM;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Exception;
use Illuminate\Support\Facades\Log;

class ClientAvatarService
{
    /**
     * Stores full resolution front and back CIN files securely, crops the avatar from the front card,
     * and maps files under the proper secure tenant storage paths.
     *
     * @param string|null $frontPath Temporary local storage path of the front card image
     * @param string|null $backPath Temporary local storage path of the back card image
     * @param int $tenantId Tenant identifier
     * @param string $clientUuid Client UUID
     * @return array Contains absolute/relative paths for: avatar, cin_front, cin_back
     */
    public function processIntakeImages(?string $frontPath, ?string $backPath, int $tenantId, string $clientUuid): array
    {
        $result = [
            'avatar_path' => null,
            'cin_front_path' => null,
            'cin_back_path' => null,
        ];

        // Ensure target directories exist inside the private local disk
        $upload = app(\App\Services\Upload\UploadService::class);

        $secureCinCategory = 'clients/cin';
        $secureAvatarCategory = 'clients/avatar';

        // Process Front Card
        if ($frontPath && \Illuminate\Support\Facades\Storage::disk('local')->exists($frontPath)) {
            $frontExtension = pathinfo(\Illuminate\Support\Facades\Storage::disk('local')->path($frontPath), PATHINFO_EXTENSION) ?: 'jpg';

            // Copy to tenant-aware secure storage via UploadService
            $finalFrontPath = $upload->storeFromDisk('local', $frontPath, $secureCinCategory, $tenantId, 'front.' . $frontExtension);
            $result['cin_front_path'] = $finalFrontPath;

            // Generate avatar by cropping front card (get a local filesystem path for processing)
            try {
                $absoluteFrontPath = $upload->getLocalPathForProcessing($finalFrontPath, $secureCinCategory);
                $tmpAvatarPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'avatar_' . \Illuminate\Support\Str::uuid()->toString() . '.jpg';

                $this->generateAvatarFromCin($absoluteFrontPath, $tmpAvatarPath);

                // Store avatar into tenant avatar category
                $finalAvatarPath = $upload->storeFromLocalPath($tmpAvatarPath, $secureAvatarCategory, $tenantId, 'avatar.jpg');
                $result['avatar_path'] = $finalAvatarPath;
                @unlink($tmpAvatarPath);
            } catch (Exception $e) {
                Log::error("ClientAvatarService face cropping failed, falling back to full copy: " . $e->getMessage());
                // Fallback: copy full front image as avatar
                $finalAvatarPath = $upload->storeFromDisk('local', $frontPath, $secureAvatarCategory, $tenantId, 'avatar.' . $frontExtension);
                $result['avatar_path'] = $finalAvatarPath;
            }
        }

        // Process Back Card
        if ($backPath && \Illuminate\Support\Facades\Storage::disk('local')->exists($backPath)) {
            $backExtension = pathinfo(\Illuminate\Support\Facades\Storage::disk('local')->path($backPath), PATHINFO_EXTENSION) ?: 'jpg';
            $finalBackPath = $upload->storeFromDisk('local', $backPath, $secureCinCategory, $tenantId, 'back.' . $backExtension);
            $result['cin_back_path'] = $finalBackPath;
        }

        return $result;
    }

    /**
     * Crops the portrait section (usually left side of a Moroccan CIN card) and optimizes the image quality.
     */
    protected function generateAvatarFromCin(string $sourcePath, string $targetPath): void
    {
        if (!extension_loaded('gd')) {
            throw new Exception("GD PHP Extension is not loaded.");
        }

        // Get image details
        $imageInfo = @getimagesize($sourcePath);
        if (!$imageInfo) {
            throw new Exception("Invalid image source file.");
        }

        $mime = $imageInfo['mime'];
        switch ($mime) {
            case 'image/jpeg':
            case 'image/jpg':
                $srcImage = @imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $srcImage = @imagecreatefrompng($sourcePath);
                break;
            case 'image/webp':
                if (function_exists('imagecreatefromwebp')) {
                    $srcImage = @imagecreatefromwebp($sourcePath);
                } else {
                    throw new Exception("WebP image creation is not supported.");
                }
                break;
            default:
                throw new Exception("Unsupported image mime type: {$mime}");
        }

        if (!$srcImage) {
            throw new Exception("Could not load image resource.");
        }

        $width = imagesx($srcImage);
        $height = imagesy($srcImage);

        // Portrait on a Moroccan CIN is usually on the LEFT side of the front card
        // Let's define the cropping crop box:
        // Left offset: 5% to 40% of the card's width
        // Top offset: 15% to 75% of the card's height
        $cropX = (int) ($width * 0.04);
        $cropY = (int) ($height * 0.15);
        $cropW = (int) ($width * 0.38);
        $cropH = (int) ($height * 0.65);

        // Limit dimensions to fit original image boundaries
        $cropW = min($cropW, $width - $cropX);
        $cropH = min($cropH, $height - $cropY);

        if ($cropW <= 0 || $cropH <= 0) {
            imagedestroy($srcImage);
            throw new Exception("Invalid calculated crop boundaries.");
        }

        // Create canvas for the thumbnail (e.g. 300x350 box)
        $targetW = 300;
        $targetH = 350;
        $destImage = imagecreatetruecolor($targetW, $targetH);

        // Retain alpha channel if target output needs transparency (output as JPG with clean background)
        $white = imagecolorallocate($destImage, 255, 255, 255);
        imagefill($destImage, 0, 0, $white);

        // Resample and crop
        imagecopyresampled(
            $destImage,
            $srcImage,
            0, 0,
            $cropX, $cropY,
            $targetW, $targetH,
            $cropW, $cropH
        );

        // Save target image with optimization (Quality: 85)
        imagejpeg($destImage, $targetPath, 85);

        // Free memory
        imagedestroy($srcImage);
        imagedestroy($destImage);
    }
}
