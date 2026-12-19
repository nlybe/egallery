<?php
/**
 * Elgg Entities Gallery
 * @package egallery
 */

// Change who can see several photos of a gallery at once
$gallery = get_entity((int) get_input('guid'));
if (!$gallery instanceof \EntityGallery) {
    return elgg_error_response(elgg_echo('egallery:invalid_gallery'));
}

$guids = array_unique(array_map('intval', (array) get_input('guids', [])));
if (empty($guids)) {
    return elgg_error_response(elgg_echo('egallery:items:delete:none'));
}

// a missing value must not be read as 0, which is private
$access_id = get_input('access_id');
if (!is_numeric($access_id)) {
    return elgg_error_response(elgg_echo('egallery:items:access:failed'));
}

$changed = 0;
$failed = 0;
foreach ($guids as $guid) {
    $item = get_entity($guid);
    // only photos of this gallery, and only the ones the user may edit
    if (!$item instanceof \GalleryItem || $item->container_guid !== $gallery->guid || !$item->canEdit()) {
        $failed++;
        continue;
    }

    $item->access_id = (int) $access_id;
    if ($item->save()) {
        $changed++;
    } else {
        $failed++;
    }
}

if (!$changed) {
    return elgg_error_response(elgg_echo('egallery:items:access:failed'));
}

$message = elgg_echo('egallery:items:access:success', [$changed]);
if ($failed) {
    $message .= ' ' . elgg_echo('egallery:items:access:partial', [$failed]);
}

return elgg_ok_response('', $message);
