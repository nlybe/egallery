<?php
/**
 * Elgg Entities Gallery
 * @package egallery
 */

// Set the credit and add tags to several photos of a gallery at once
$gallery = get_entity((int) get_input('guid'));
if (!$gallery instanceof \EntityGallery) {
    return elgg_error_response(elgg_echo('egallery:invalid_gallery'));
}

$guids = array_unique(array_map('intval', (array) get_input('guids', [])));
if (empty($guids)) {
    return elgg_error_response(elgg_echo('egallery:items:delete:none'));
}

$credit = trim((string) get_input('credit'));
$tags = elgg_string_to_array((string) get_input('tags'));
if ($credit === '' && empty($tags)) {
    return elgg_error_response(elgg_echo('egallery:items:edit:empty'));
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

    // an empty field leaves the current value
    if ($credit !== '') {
        $item->credit = $credit;
    }
    if (!empty($tags)) {
        $item->tags = array_values(array_unique(array_merge((array) $item->tags, $tags)));
    }

    if ($item->save()) {
        $changed++;
    } else {
        $failed++;
    }
}

if (!$changed) {
    return elgg_error_response(elgg_echo('egallery:items:edit:failed'));
}

$message = elgg_echo('egallery:items:edit:success', [$changed]);
if ($failed) {
    $message .= ' ' . elgg_echo('egallery:items:access:partial', [$failed]);
}

return elgg_ok_response('', $message);
