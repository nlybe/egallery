<?php
/**
 * Elgg Entities Gallery
 * @package egallery
 */

use Egallery\Derivatives;

// Create again the resized copies of several photos, so as to add, change or remove the watermark
$gallery = get_entity((int) get_input('guid'));
if (!$gallery instanceof \EntityGallery) {
    return elgg_error_response(elgg_echo('egallery:invalid_gallery'));
}

$guids = array_unique(array_map('intval', (array) get_input('guids', [])));
if (empty($guids)) {
    return elgg_error_response(elgg_echo('egallery:items:delete:none'));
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

    // without the original the existing copies are kept
    $source = $item->getOriginalPath();
    if (!is_file($source)) {
        $failed++;
        continue;
    }

    try {
        Derivatives::create($item, $source);
        $changed++;
    } catch (\Exception $e) {
        elgg_log($e->getMessage(), 'ERROR');
        $failed++;
    }
}

if (!$changed) {
    return elgg_error_response(elgg_echo('egallery:items:edit:failed'));
}

// the script sends the photos in batches and reports the totals itself
return elgg_ok_response(['changed' => $changed, 'failed' => $failed]);
