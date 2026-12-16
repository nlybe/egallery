<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

namespace Egallery;

/**
 * The resized copies of a photo
 */
class Derivatives {

    /**
     * Has the photo to be rotated or flipped, in order to be shown upright? Requires the PHP exif extension
     *
     * @param string $path file of the original upload
     *
     * @return bool
     */
    public static function isRotated(string $path): bool {
        if (!function_exists('exif_read_data') || !is_file($path)) {
            return false;
        }

        $exif = @exif_read_data($path);

        return !empty($exif['Orientation']) && (int) $exif['Orientation'] > 1;
    }

    /**
     * Write one copy of the photo for each of the gallery item sizes.
     * The filename of the item points to the last copy afterwards.
     * The existing copies are replaced only if all the new ones have been created
     *
     * @param \GalleryItem $item
     * @param string       $source file of the original upload, which is not changed
     *
     * @return void
     * @throws \RuntimeException if a copy cannot be created
     */
    public static function create(\GalleryItem $item, string $source): void {
        // resizing drops the EXIF data, so the orientation has to be applied to the pixels first
        $rotated = self::isRotated($source) ? self::uprightCopy($source) : null;
        $watermark = Watermark::getText();
        $watermarked = false;
        // temporary path => final path
        $copies = [];

        try {
            foreach (elgg_get_config('gallery_item_sizes') as $name => $size_info) {
                $filename = "gallery_item/{$item->guid}_{$name}.jpg";

                $file = new \ElggFile();
                $file->owner_guid = $item->owner_guid;
                $file->setFilename($filename);
                $final = $file->getFilenameOnFilestore();

                $file->setFilename("gallery_item/{$item->guid}_{$name}.tmp.jpg");
                // touch file location in order to create the file
                $file->open('write');
                $file->close();
                $temp = $file->getFilenameOnFilestore();
                $copies[$temp] = $final;

                $resized = elgg_save_resized_image($rotated ?? $source, $temp, [
                    'w' => $size_info['w'],
                    'h' => $size_info['h'],
                    'square' => $size_info['square'],
                    'upscale' => $size_info['upscale'],
                ]);
                if (!$resized) {
                    throw new \RuntimeException("Could not create the {$name} copy of gallery item {$item->guid}");
                }

                // thumbnails are too small for a watermark
                if ($watermark !== '' && !$size_info['square']) {
                    $watermarked = Watermark::apply($temp, $watermark) || $watermarked;
                }
            }

            foreach ($copies as $temp => $final) {
                if (!rename($temp, $final)) {
                    throw new \RuntimeException("Could not save {$final}");
                }
            }

            $item->setFilename($filename);
            $item->watermarked = $watermarked ? 1 : null;
            // part of the URL of the copies, so as browsers do not keep showing the old ones
            $item->derivatives_time = time();
        } finally {
            // left only after a failure
            foreach (array_keys($copies) as $temp) {
                if (is_file($temp)) {
                    @unlink($temp);
                }
            }
            if ($rotated !== null) {
                @unlink($rotated);
            }
        }
    }

    /**
     * Temporary copy of a photo, rotated as its EXIF data says
     *
     * @return string|null path of the copy or null on failure
     */
    private static function uprightCopy(string $source): ?string {
        $temp = tempnam(sys_get_temp_dir(), 'egallery');
        if ($temp === false) {
            return null;
        }

        // the format to save in is taken from the extension
        $path = $temp . '.' . (strtolower(pathinfo($source, PATHINFO_EXTENSION)) ?: 'jpg');
        @unlink($temp);

        if (!copy($source, $path)) {
            return null;
        }

        if (!_elgg_services()->imageService->fixOrientation($path)) {
            @unlink($path);
            return null;
        }

        return $path;
    }
}
