<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

namespace Egallery;

/**
 * Text written on the bottom right corner of the larger copies of a photo
 */
class Watermark {

    /**
     * Font which also has Greek letters, see fonts/DejaVu-LICENSE.txt
     */
    const FONT = __DIR__ . '/../../fonts/DejaVuSans-Bold.ttf';

    /**
     * Text of the watermark as set in the plugin settings, empty for no watermark
     *
     * @return string
     */
    public static function getText(): string {
        // settings are saved with encoded entities
        return trim(html_entity_decode((string) elgg_get_plugin_setting('watermark_text', EgalleryOptions::PLUGIN_ID), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    /**
     * Write a text on an image file and save it as JPEG. Requires GD with FreeType
     *
     * @param string $path image to change
     * @param string $text
     *
     * @return bool
     */
    public static function apply(string $path, string $text): bool {
        if ($text === '' || !function_exists('imagettftext') || !is_file($path)) {
            return false;
        }

        $data = file_get_contents($path);
        $image = $data ? @imagecreatefromstring($data) : false;
        if (!$image) {
            return false;
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, true);

        $width = imagesx($image);
        $height = imagesy($image);

        // the size follows the width of the photo, and is reduced for long texts
        $size = max(8, $width / 45);
        $box = imagettfbbox($size, 0, self::FONT, $text);
        $text_width = $box[2] - $box[0];
        if ($text_width > $width * 0.9) {
            $size = $size * $width * 0.9 / $text_width;
            $box = imagettfbbox($size, 0, self::FONT, $text);
            $text_width = $box[2] - $box[0];
        }

        $margin = (int) round($size);
        $x = max(0, $width - $text_width - $margin);
        $y = $height - $margin;
        $offset = max(1, (int) round($size / 15));

        // white with a dark shadow, so as to be readable on any photo
        imagettftext($image, $size, 0, (int) $x + $offset, $y + $offset, imagecolorallocatealpha($image, 0, 0, 0, 60), self::FONT, $text);
        imagettftext($image, $size, 0, (int) $x, $y, imagecolorallocatealpha($image, 255, 255, 255, 40), self::FONT, $text);

        $saved = imagejpeg($image, $path, 90);
        imagedestroy($image);

        return $saved;
    }
}
