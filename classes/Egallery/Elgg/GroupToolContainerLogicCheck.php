<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

namespace Egallery\Elgg;

use Elgg\Groups\ToolContainerLogicCheck;

/**
 * No new galleries in groups which have galleries turned off
 */
class GroupToolContainerLogicCheck extends ToolContainerLogicCheck {

    public function getContentType(): string {
        return 'object';
    }

    public function getContentSubtype(): string {
        return \EntityGallery::SUBTYPE;
    }

    public function getToolName(): string {
        return 'entity_gallery';
    }
}
