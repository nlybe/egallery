<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

namespace Egallery;

/**
 * Date a photo was taken, as recorded in its EXIF data
 */
class TakenDate {

    /**
     * Read the date taken of an image file. Requires the PHP exif extension
     *
     * @param string $path file of the original upload, as resized copies have no EXIF data
     *
     * @return int|null timestamp or null if not available. EXIF dates have no time zone, so they are read as UTC
     */
    public static function fromFile(string $path): ?int {
        if (!function_exists('exif_read_data') || !is_file($path)) {
            return null;
        }

        $exif = @exif_read_data($path, 'EXIF');
        if (!$exif) {
            return null;
        }

        $value = $exif['DateTimeOriginal'] ?? $exif['DateTimeDigitized'] ?? $exif['DateTime'] ?? null;
        if (!is_string($value)) {
            return null;
        }

        $date = \DateTimeImmutable::createFromFormat('!Y:m:d H:i:s', trim($value), new \DateTimeZone('UTC'));
        // devices write 0000:00:00 00:00:00 when the clock was not set
        if (!$date || $date->format('Y:m:d H:i:s') !== trim($value) || $date->getTimestamp() <= 0) {
            return null;
        }

        return $date->getTimestamp();
    }

    /**
     * Read the date taken of an image file and save it on the gallery item
     *
     * @param \GalleryItem $item
     * @param string       $path
     *
     * @return void
     */
    public static function saveFromFile(\GalleryItem $item, string $path): void {
        $taken = self::fromFile($path);
        if ($taken !== null) {
            $item->taken_time = $taken;
        }
    }
}
