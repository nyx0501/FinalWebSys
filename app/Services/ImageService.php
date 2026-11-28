<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImageService
{
    /**
     * @param  string
     * @param  int
     * @param  string
     * @return string
     *
     * @throws ValidationException
     */
    public function store(UploadedFile $file, string $directory, int $size = 400, string $field = 'image'): string
    {
        $path = $file->getRealPath();
        $info = $path ? getimagesize($path) : false;

        if ($info === false) {
            throw ValidationException::withMessages([$field => 'The uploaded file is not a readable image.']);
        }

        [$width, $height, $type] = $info;

        $source = match ($type) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($path),
            IMAGETYPE_PNG => imagecreatefrompng($path),
            default => throw ValidationException::withMessages([$field => 'Only JPG and PNG images are supported.']),
        };

        if ($type === IMAGETYPE_JPEG) {
            $source = $this->applyExifOrientation($source, $path);
            $width = imagesx($source);
            $height = imagesy($source);
        }

        $side = min($width, $height);
        $target = imagecreatetruecolor($size, $size);

        if ($type === IMAGETYPE_PNG) {
            imagealphablending($target, false);
            imagesavealpha($target, true);
            imagefill($target, 0, 0, imagecolorallocatealpha($target, 0, 0, 0, 127));
        }

        imagecopyresampled(
            $target, $source,
            0, 0,
            intdiv($width - $side, 2), intdiv($height - $side, 2),
            $size, $size,
            $side, $side,
        );

        $extension = $type === IMAGETYPE_PNG ? 'png' : 'jpg';
        $filename = Str::uuid().'.'.$extension;

        ob_start();
        $type === IMAGETYPE_PNG ? imagepng($target, null, 6) : imagejpeg($target, null, 85);
        $binary = ob_get_clean();

        Storage::disk('public')->put($directory.'/'.$filename, $binary);

        return $filename;
    }

    public function delete(?string $filename, string $directory): void
    {
        if ($filename) {
            Storage::disk('public')->delete($directory.'/'.$filename);
        }
    }

    private function applyExifOrientation(GdImage $image, string $path): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $orientation = @exif_read_data($path)['Orientation'] ?? 1;
        $angle = match ($orientation) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $angle ? (imagerotate($image, $angle, 0) ?: $image) : $image;
    }
}