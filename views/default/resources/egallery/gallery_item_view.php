<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

use Elgg\Exceptions\Http\EntityNotFoundException;

// get entity
$guid = (int) elgg_extract('guid', $vars, 0);
$img = get_entity($guid);
if (!$img instanceof \GalleryItem) {
    throw new EntityNotFoundException();
}

$size = elgg_extract('size', $vars) ?: 'medium';
if (!array_key_exists($size, elgg_get_config('gallery_item_sizes'))) {
    throw new EntityNotFoundException();
}
$img->setFilename("gallery_item/".$img->getGUID() .'_'. $size . '.jpg');
$filename = $img->getFilenameOnFilestore();

$filesize = @filesize($filename);
if ($filesize) {
    header("Content-type: image/jpeg");
    header('Expires: ' . gmdate('D, d M Y H:i:s \G\M\T', strtotime("+6 months")), true);
    // proxies must not keep a copy of photos which are not for everyone
    $public = (int) $img->access_id === ACCESS_PUBLIC && !elgg_get_config('walled_garden');
    header_remove('Pragma');
    header('Cache-Control: ' . ($public ? 'public' : 'private') . ', max-age=' . (180 * 86400));
    header("Content-Length: $filesize");
    readfile($filename);
    exit;
}

throw new EntityNotFoundException();
