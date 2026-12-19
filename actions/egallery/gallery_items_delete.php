<?php
/**
 * Elgg Entities Gallery
 * @package egallery
 */

// Delete several photos of a gallery at once
$gallery = get_entity((int) get_input('guid'));
if (!$gallery instanceof \EntityGallery) {
    return elgg_error_response(elgg_echo('egallery:invalid_gallery'));
}

$guids = array_unique(array_map('intval', (array) get_input('guids', [])));
if (empty($guids)) {
    return elgg_error_response(elgg_echo('egallery:items:delete:none'));
}

$deleted = [];
$failed = 0;
foreach ($guids as $guid) {
    $item = get_entity($guid);
    // only photos of this gallery, and only the ones the user may delete
    if (!$item instanceof \GalleryItem || $item->container_guid !== $gallery->guid || !$item->canDelete()) {
        $failed++;
        continue;
    }

    if ($item->delete()) {
        $deleted[] = $guid;
    } else {
        $failed++;
    }
}

if (empty($deleted)) {
    return elgg_error_response(elgg_echo('egallery:items:delete:failed'));
}

$message = elgg_echo('egallery:items:delete:success', [count($deleted)]);
if ($failed) {
    $message .= ' ' . elgg_echo('egallery:items:delete:partial', [$failed]);
}

return elgg_ok_response(['deleted' => $deleted], $message);
