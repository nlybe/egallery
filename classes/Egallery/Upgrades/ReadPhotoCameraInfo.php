<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

namespace Egallery\Upgrades;

use Egallery\CameraInfo;

/**
 * Save the camera data of the photos which were uploaded before it was read at upload
 */
class ReadPhotoCameraInfo extends ReadPhotoLocations {

    public function getVersion(): int {
        return 2026121501;
    }

    protected function readItem(\GalleryItem $item, string $path): void {
        CameraInfo::saveFromFile($item, $path);
    }
}
