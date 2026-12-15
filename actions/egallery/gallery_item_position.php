<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 * 
 * Set, or remove (clear=1), the position of a photo on a map
 */

$item = get_entity((int) get_input('guid'));
if (!$item instanceof \GalleryItem) {
    return elgg_error_response(elgg_echo('egallery:invalid_item'), REFERRER, ELGG_HTTP_NOT_FOUND);
}

if (!$item->canSetPosition()) {
    return elgg_error_response(elgg_echo('egallery:invalid_access'), REFERRER, ELGG_HTTP_FORBIDDEN);
}

// a position set here is not replaced by the one of the file, when it is read again
if (get_input('clear')) {
    $item->{'geo:manual'} = 1;
    $item->deleteMetadata('geo:lat');
    $item->deleteMetadata('geo:long');

    return elgg_ok_response(['guid' => $item->guid], elgg_echo('egallery:item:position:removed'));
}

$lat = get_input('lat');
$long = get_input('long');
if (
    !is_numeric($lat) || !is_numeric($long)
    || abs((float) $lat) > 90 || abs((float) $long) > 180
) {
    return elgg_error_response(elgg_echo('egallery:item:position:invalid'), REFERRER, ELGG_HTTP_BAD_REQUEST);
}

$item->{'geo:manual'} = 1;
$item->{'geo:lat'} = round((float) $lat, 7);
$item->{'geo:long'} = round((float) $long, 7);

return elgg_ok_response(['guid' => $item->guid], elgg_echo('egallery:item:position:saved'));
