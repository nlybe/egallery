<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

// Get variables
$title = get_input("title");
$description = nl2br(get_input('description'));
$url = get_input("url");
$alt_text = trim((string) get_input("alt_text"));
$credit = trim((string) get_input("credit"));
$tags = get_input("tags");
$access_id = (int) get_input("access_id");
$guid = (int) get_input('guid');
$container_guid = (int) get_input('container_guid');

elgg_make_sticky_form('egallery_item');

if (!$title) {
    return elgg_error_response(elgg_echo('egallery:item:save:missing_title'));
}

if ($url && !filter_var($url, FILTER_VALIDATE_URL)) {
	return elgg_error_response(elgg_echo('egallery:item:save:url_error'));
}

// photos are created by uploading, here only existing ones are edited
$entity = get_entity($guid);
if (!$entity instanceof \GalleryItem) {
    return elgg_error_response(elgg_echo('egallery:invalid_item'), REFERRER, ELGG_HTTP_NOT_FOUND);
}
if (!$entity->canEdit()) {
    return elgg_error_response(elgg_echo('egallery:invalid_access'), REFERRER, ELGG_HTTP_FORBIDDEN);
}

// a photo can only be moved to another gallery
if (!$container_guid) {
    $container_guid = $entity->container_guid;
}
if ($entity->container_guid !== $container_guid) {
    $container = get_entity($container_guid);
    if (!$container instanceof \EntityGallery || !$container->canWriteToContainer(0, 'object', GalleryItem::SUBTYPE)) {
        return elgg_error_response(elgg_echo('egallery:invalid_access'), REFERRER, ELGG_HTTP_FORBIDDEN);
    }
}

$tagarray = elgg_string_to_array($tags);

$entity->title = $title;
$entity->description = $description;
$entity->url = $url;
$entity->alt_text = $alt_text;
$entity->credit = $credit;
$entity->tags = $tagarray;
$entity->container_guid = $container_guid;
$entity->access_id = $access_id;

if ($entity->save()) {
    elgg_clear_sticky_form('egallery_item');
    return elgg_ok_response('', elgg_echo('egallery:item:save:success'), REFERRER);
} 
else {
    return elgg_error_response(elgg_echo('egallery:item:save:failed'));
}


