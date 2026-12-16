<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

namespace Egallery\Upgrades;

use Egallery\Derivatives;

/**
 * Create again the resized copies of the photos which are shown sideways or upside down
 */
class FixPhotoOrientation extends ReadPhotoLocations {

    public function getVersion(): int {
        return 2026121600;
    }

    protected function readItem(\GalleryItem $item, string $path): void {
        if (Derivatives::isRotated($path)) {
            Derivatives::create($item, $path);
        }
    }
}
