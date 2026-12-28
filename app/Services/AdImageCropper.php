<?php
namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Server-side guarantee for Ad Spaces banner images: whatever the admin
 * uploads (and wherever they dragged/zoomed the client-side crop preview),
 * the stored file is exactly the configured Ad Size.
 *
 * fit=crop    -> crop the chosen region (or centre) to the target aspect,
 *                then resize to exact width x height.
 * fit=contain -> scale the whole image inside exact width x height,
 *                padding the remainder (transparent for png/webp/gif,
 *                white for jpeg).
 */
class AdImageCropper
{
    /**
     * @param  array{x?:float,y?:float,w?:float,h?:float}|null  $crop  normalised 0-1 source rect
     * @return string path on the public disk
     */
    public function store(UploadedFile $file, int $width, int $height, string $fit = 'crop', ?array $crop = null): string
    {
        $width = max(1, min(2000, $width));
        $height = max(1, min(2000, $height));
        $fit = $fit === 'contain' ? 'contain' : 'crop';

        $raw = file_get_contents($file->getRealPath());
        $src = $raw !== false ? @imagecreatefromstring($raw) : false;
        if ($src === false) {
            // Not decodable by GD (svg/avif/heic/tiff): store original via
            // ImageUpload (any image type accepted, gallery-registered).
            return ImageUpload::store($file, 'ads');
        }

        $sw = imagesx($src);
        $sh = imagesy($src);
        $mime = $file->getMimeType() ?: 'image/jpeg';
        $ext = match ($mime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            default => 'jpg',
        };

        $dst = imagecreatetruecolor($width, $height);
        $transparent = in_array($ext, ['png', 'webp', 'gif'], true);
        if ($transparent) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
            imagealphablending($dst, true);
        } else {
            imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        }

        if ($fit === 'contain') {
            $scale = min($width / $sw, $height / $sh);
            $dw = max(1, (int) round($sw * $scale));
            $dh = max(1, (int) round($sh * $scale));
            imagecopyresampled($dst, $src, intdiv($width - $dw, 2), intdiv($height - $dh, 2), 0, 0, $dw, $dh, $sw, $sh);
        } else {
            [$cx, $cy, $cw, $ch] = $this->cropRect($sw, $sh, $width, $height, $crop);
            imagecopyresampled($dst, $src, 0, 0, $cx, $cy, $width, $height, $cw, $ch);
        }

        ob_start();
        match ($ext) {
            'png' => imagepng($dst),
            'webp' => function_exists('imagewebp') ? imagewebp($dst, null, 90) : imagejpeg($dst, null, 90),
            'gif' => imagegif($dst),
            default => imagejpeg($dst, null, 90),
        };
        $binary = ob_get_clean();
        imagedestroy($src);
        imagedestroy($dst);
        if ($ext === 'webp' && !function_exists('imagewebp')) {
            $ext = 'jpg';
        }

        $path = 'ads/'.Str::random(24).'.'.$ext;
        Storage::disk('public')->put($path, $binary);
        try { \App\Models\Media::firstOrCreate(['path'=>$path],
            ['name'=>$file->getClientOriginalName(),'mime'=>$mime,'size'=>strlen($binary)]); } catch (\Throwable) {}

        return $path;
    }

    /** Source rectangle (px) matching the target aspect, honouring the client crop when valid. */
    private function cropRect(int $sw, int $sh, int $width, int $height, ?array $crop): array
    {
        $aspect = $width / $height;
        if ($crop && isset($crop['x'], $crop['y'], $crop['w'], $crop['h'])
            && $crop['w'] > 0.01 && $crop['h'] > 0.01) {
            $cw = max(1, min($sw, (int) round($crop['w'] * $sw)));
            $ch = max(1, min($sh, (int) round($crop['h'] * $sh)));
            // Force exact target aspect around the chosen rect's centre.
            if ($cw / $ch > $aspect) {
                $cw = max(1, (int) round($ch * $aspect));
            } else {
                $ch = max(1, (int) round($cw / $aspect));
            }
            $cx = (int) round($crop['x'] * $sw + ($crop['w'] * $sw - $cw) / 2);
            $cy = (int) round($crop['y'] * $sh + ($crop['h'] * $sh - $ch) / 2);
        } else {
            // Centre crop.
            if ($sw / $sh > $aspect) {
                $ch = $sh;
                $cw = max(1, (int) round($sh * $aspect));
            } else {
                $cw = $sw;
                $ch = max(1, (int) round($sw / $aspect));
            }
            $cx = intdiv($sw - $cw, 2);
            $cy = intdiv($sh - $ch, 2);
        }
        $cx = max(0, min($sw - $cw, $cx));
        $cy = max(0, min($sh - $ch, $cy));

        return [$cx, $cy, $cw, $ch];
    }
}
