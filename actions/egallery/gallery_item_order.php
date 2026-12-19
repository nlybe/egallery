<?php
/**
 * Elgg Entities Gallery
 * @package egallery
 */

// Save the custom order of the photos of a gallery
$gallery = get_entity((int) get_input('guid'));
if (!$gallery instanceof \EntityGallery) {
    return elgg_error_response(elgg_echo('egallery:invalid_gallery'));
}

if (!$gallery->canEdit()) {
    return elgg_error_response(elgg_echo('egallery:invalid_access'));
}

$order = (array) get_input('order', []);

// keep only the photos of this gallery
$guids = [];
foreach ($order as $guid) {
    $item = get_entity((int) $guid);
    if ($item instanceof \GalleryItem && $item->container_guid === $gallery->guid) {
        $guids[] = $item->guid;
    }
}

$gallery->setItemOrder($guids);

return elgg_ok_response('', '');
