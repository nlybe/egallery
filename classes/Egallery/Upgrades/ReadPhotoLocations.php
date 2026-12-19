<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

namespace Egallery\Upgrades;

use Egallery\GeoLocation;
use Elgg\Upgrade\AsynchronousUpgrade;
use Elgg\Upgrade\Result;

/**
 * Save the location of the photos which were uploaded before it was read at upload
 */
class ReadPhotoLocations extends AsynchronousUpgrade {

    public function getVersion(): int {
        return 2026121400;
    }

    public function needsIncrementOffset(): bool {
        return true;
    }

    public function shouldBeSkipped(): bool {
        // without the extension, keep the upgrade pending until it is installed
        return function_exists('exif_read_data') && !$this->countItems();
    }

    public function countItems(): int {
        return elgg_count_entities($this->getOptions());
    }

    public function run(Result $result, $offset): Result {
        if (!function_exists('exif_read_data')) {
            $result->addError('The PHP exif extension is required');
            $result->addFailures($this->countItems());
            return $result;
        }

        $items = elgg_get_entities($this->getOptions([
            'offset' => $offset,
            'limit' => 20,
        ]));

        foreach ($items as $item) {
            try {
                $this->readItem($item, $item->getOriginalPath());
                $result->addSuccesses();
            } catch (\Exception $e) {
                elgg_log($e->getMessage(), 'ERROR');
                $result->addFailures();
            }
        }

        return $result;
    }

    /**
     * Read the EXIF data of the original of an item
     */
    protected function readItem(\GalleryItem $item, string $path): void {
        GeoLocation::saveFromFile($item, $path);
    }

    private function getOptions(array $options = []): array {
        return array_merge([
            'type' => 'object',
            'subtype' => \GalleryItem::SUBTYPE,
            'order_by' => new \Elgg\Database\Clauses\OrderByClause('e.guid', 'ASC'),
        ], $options);
    }
}
