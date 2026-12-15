<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

namespace Egallery\Upgrades;

use Egallery\TakenDate;

/**
 * Save the date taken of the photos which were uploaded before it was read at upload
 */
class ReadPhotoDates extends ReadPhotoLocations {

    public function getVersion(): int {
        return 2026121500;
    }

    protected function readItem(\GalleryItem $item, string $path): void {
        TakenDate::saveFromFile($item, $path);
    }
}
