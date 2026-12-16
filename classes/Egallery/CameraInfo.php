<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

namespace Egallery;

/**
 * Camera and exposure settings of a photo, as recorded in its EXIF data
 */
class CameraInfo {

    /**
     * Metadata saved on the gallery item, with the label of each
     */
    const FIELDS = ['camera', 'lens', 'focal_length', 'aperture', 'exposure', 'iso'];

    /**
     * Read the camera data of an image file. Requires the PHP exif extension
     *
     * @param string $path file of the original upload, as resized copies have no EXIF data
     *
     * @return array values by field name, only for those available
     */
    public static function fromFile(string $path): array {
        if (!function_exists('exif_read_data') || !is_file($path)) {
            return [];
        }

        $exif = @exif_read_data($path, 'ANY_TAG');
        if (!$exif) {
            return [];
        }

        $info = [];

        $make = self::text($exif['Make'] ?? null);
        $model = self::text($exif['Model'] ?? null);
        if ($model !== null) {
            // models usually start with the make, e.g. "Canon Canon EOS 5D"
            $info['camera'] = ($make !== null && stripos($model, $make) !== 0) ? "$make $model" : $model;
        } elseif ($make !== null) {
            $info['camera'] = $make;
        }

        $lens = self::text($exif['UndefinedTag:0xA434'] ?? $exif['LensModel'] ?? null);
        if ($lens !== null) {
            $info['lens'] = $lens;
        }

        $focal = self::fraction($exif['FocalLength'] ?? null);
        if ($focal) {
            $info['focal_length'] = round($focal) . ' mm';
        }

        $aperture = self::fraction($exif['FNumber'] ?? null);
        if ($aperture) {
            $info['aperture'] = 'f/' . round($aperture, 1);
        }

        $exposure = self::fraction($exif['ExposureTime'] ?? null);
        if ($exposure) {
            $info['exposure'] = $exposure >= 1 ? round($exposure, 1) . ' s' : '1/' . round(1 / $exposure) . ' s';
        }

        $iso = $exif['ISOSpeedRatings'] ?? null;
        if (is_array($iso)) {
            $iso = reset($iso);
        }
        if (is_numeric($iso) && $iso > 0) {
            $info['iso'] = 'ISO ' . (int) $iso;
        }

        return $info;
    }

    /**
     * Read the camera data of an image file and save it on the gallery item
     *
     * @param \GalleryItem $item
     * @param string       $path
     *
     * @return void
     */
    public static function saveFromFile(\GalleryItem $item, string $path): void {
        foreach (self::fromFile($path) as $field => $value) {
            $item->{"exif:$field"} = $value;
        }
    }

    /**
     * Camera data saved on a gallery item
     *
     * @param \GalleryItem $item
     *
     * @return array label => value, only for the fields which have a value
     */
    public static function forItem(\GalleryItem $item): array {
        $data = [];
        foreach (self::FIELDS as $field) {
            $value = $item->{"exif:$field"};
            if (is_string($value) && $value !== '') {
                $data[elgg_echo("egallery:exif:$field")] = $value;
            }
        }

        return $data;
    }

    /**
     * Clean a string value. Cameras pad them with spaces and NULs
     */
    private static function text($value): ?string {
        if (!is_string($value)) {
            return null;
        }

        $value = trim(preg_replace('/[^\P{C}]+/u', '', $value) ?? '');
        if ($value === '' || !mb_check_encoding($value, 'UTF-8')) {
            return null;
        }

        return mb_substr($value, 0, 100);
    }

    /**
     * Convert an EXIF fraction, e.g. "1/250", to a number
     */
    private static function fraction($value): ?float {
        if (is_numeric($value)) {
            return (float) $value;
        }
        if (!is_string($value) || !str_contains($value, '/')) {
            return null;
        }

        [$a, $b] = array_pad(explode('/', $value, 2), 2, 0);
        if (!is_numeric($a) || !is_numeric($b) || (float) $b == 0) {
            return null;
        }

        return (float) $a / (float) $b;
    }
}
