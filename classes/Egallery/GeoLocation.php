<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

namespace Egallery;

/**
 * Location of a photo, as recorded in its EXIF data
 */
class GeoLocation {

    /**
     * Read the GPS position of an image file. Requires the PHP exif extension
     *
     * @param string $path file of the original upload, as resized copies have no EXIF data
     *
     * @return array|null ['lat' => float, 'long' => float] or null if not available
     */
    public static function fromFile(string $path): ?array {
        if (!function_exists('exif_read_data') || !is_file($path)) {
            return null;
        }

        // exif_read_data() warns about other file types and about damaged EXIF data
        $exif = @exif_read_data($path);
        if (!$exif) {
            return null;
        }

        $lat = self::toDegrees($exif['GPSLatitude'] ?? null, $exif['GPSLatitudeRef'] ?? '', 'S', 90);
        $long = self::toDegrees($exif['GPSLongitude'] ?? null, $exif['GPSLongitudeRef'] ?? '', 'W', 180);

        // 0,0 is written by some devices without a GPS fix
        if ($lat === null || $long === null || ($lat == 0 && $long == 0)) {
            return null;
        }

        return ['lat' => $lat, 'long' => $long];
    }

    /**
     * Read the position of an image file and save it on the gallery item
     *
     * @param \GalleryItem $item
     * @param string       $path
     *
     * @return void
     */
    public static function saveFromFile(\GalleryItem $item, string $path): void {
        // do not replace a position which has been set by the user
        if ($item->{'geo:manual'}) {
            return;
        }

        $position = self::fromFile($path);
        if ($position === null) {
            return;
        }

        $item->{'geo:lat'} = $position['lat'];
        $item->{'geo:long'} = $position['long'];
    }

    /**
     * Convert degrees, minutes and seconds (as EXIF fractions) to decimal degrees
     */
    private static function toDegrees($parts, $ref, string $negative_ref, int $max): ?float {
        if (!is_array($parts) || count($parts) !== 3) {
            return null;
        }

        $degrees = 0;
        foreach (array_values($parts) as $i => $part) {
            $fraction = explode('/', (string) $part);
            $divisor = (float) ($fraction[1] ?? 1);
            if ($divisor == 0) {
                return null;
            }

            $degrees += (float) $fraction[0] / $divisor / (60 ** $i);
        }

        if ($degrees > $max) {
            return null;
        }

        return round(strtoupper(trim((string) $ref)) === $negative_ref ? -$degrees : $degrees, 7);
    }
}
