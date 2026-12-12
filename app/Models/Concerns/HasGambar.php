<?php
namespace App\Models\Concerns;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HasGambar
{
    abstract protected function mediaType(): string;

    public function getGambarUrlAttribute(): ?string
    {
        if (!empty($this->gambar_data)) {
            $ver = $this->updated_at?->timestamp ?? 1;
            return '/media/' . $this->mediaType() . '/' . $this->getKey() . '?v=' . $ver;
        }
        if (!$this->gambar) {
            return null;
        }
        $path = ltrim($this->gambar, '/');
        if (is_file(public_path('images/' . $path))) {
            return '/images/' . $path;
        }
        return '/storage/' . $path;
    }

    public function getGambarPathAttribute(): ?string
    {
        if (!$this->gambar) {
            return null;
        }
        $path = ltrim($this->gambar, '/');
        foreach ([storage_path('app/public/' . $path), public_path('images/' . $path), public_path('storage/' . $path)] as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }
        return null;
    }

    public function getGambarPdfSrcAttribute(): ?string
    {
        return !empty($this->gambar_data) ? $this->gambar_data : $this->gambar_path;
    }

    public static function encodeUploadedImage(UploadedFile $file): string
    {
        $raw = file_get_contents($file->getRealPath());
        $info = @getimagesizefromstring($raw);
        $mime = $info['mime'] ?? ($file->getClientMimeType() ?: 'image/jpeg');

        if (function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
            $img = @imagecreatefromstring($raw);
            if ($img !== false) {
                $w = imagesx($img);
                $h = imagesy($img);
                $maxW = 1000;
                if ($w > $maxW) {
                    $newH = (int) round($h * ($maxW / $w));
                    $resized = imagecreatetruecolor($maxW, $newH);
                    imagefill($resized, 0, 0, imagecolorallocate($resized, 255, 255, 255));
                    imagecopyresampled($resized, $img, 0, 0, 0, 0, $maxW, $newH, $w, $h);
                    imagedestroy($img);
                    $img = $resized;
                }
                ob_start();
                imagejpeg($img, null, 82);
                $encoded = ob_get_clean();
                imagedestroy($img);
                if ($encoded !== false && strlen($encoded) > 0) {
                    return 'data:image/jpeg;base64,' . base64_encode($encoded);
                }
            }
        }

        return 'data:' . $mime . ';base64,' . base64_encode($raw);
    }

    public static function processUpload(UploadedFile $file, string $folder, string $table, ?string $oldPath = null): array
    {
        if (!Schema::hasColumn($table, 'gambar_data')) {
            Schema::table($table, fn (Blueprint $t) => $t->longText('gambar_data')->nullable()->after('gambar'));
        }

        $result = ['gambar_data' => static::encodeUploadedImage($file)];
        try {
            if ($oldPath) {
                Storage::disk('public')->delete($oldPath);
            }
            $result['gambar'] = $file->store($folder, 'public');
        } catch (\Throwable) {
            $ext = $file->getClientOriginalExtension() ?: 'jpg';
            $result['gambar'] = $oldPath ?? ($folder . '/' . Str::random(32) . '.' . $ext);
        }

        return $result;
    }

    public static function deleteStoredFile(?string $path): void
    {
        if (!$path) {
            return;
        }
        try {
            Storage::disk('public')->delete($path);
        } catch (\Throwable) {
            // Abaikan jika filesystem read-only saat deploy serverless
        }
    }
}
