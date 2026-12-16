<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

// Get variables
$title = get_input("title");
$description = nl2br(get_input('description'));
$tags = get_input("tags");
$guid = (int) get_input('guid');
$container_guid = (int) get_input('container_guid');
$comments_on = get_input("comments_on");
$sort_default = get_input("sort_default");
$show_exif = get_input("show_exif");

// only an existing gallery can be edited
$entity = null;
if ($guid) {
    $entity = get_entity($guid);
    if (!$entity instanceof \EntityGallery) {
        return elgg_error_response(elgg_echo('egallery:invalid_gallery'), REFERRER, ELGG_HTTP_NOT_FOUND);
    }
    if (!$entity->canEdit()) {
        return elgg_error_response(elgg_echo('egallery:invalid_access'), REFERRER, ELGG_HTTP_FORBIDDEN);
    }
}

// get the container entity, an existing gallery stays where it is if none is given
if (!$container_guid) {
    $container_guid = $entity ? $entity->container_guid : elgg_get_logged_in_user_guid();
}
$container = get_entity($container_guid);
if (!$container && (!$entity || $entity->container_guid !== $container_guid)) {
    return elgg_error_response(elgg_echo('egallery:invalid_access'), REFERRER, ELGG_HTTP_NOT_FOUND);
}

// get access id or assign according site default access and container
$access_level = elgg_get_default_access();
if ($container instanceof \ElggGroup) {
    $access_level = $container->group_acl;
}
$access_id = (int) get_input("access_id", $access_level);
            
elgg_make_sticky_form('entity_gallery');

if (!$title) {
    return elgg_error_response(elgg_echo('egallery:save:missing_title'));
}

$new_entity = false;
if (!$entity) {
    $entity = new EntityGallery;
    $entity->container_guid = $container_guid;
    $new_entity = true;
} elseif (
    $entity->container_guid !== $container_guid
    && !$container->canWriteToContainer(0, 'object', EntityGallery::SUBTYPE)
) {
    return elgg_error_response(elgg_echo('egallery:invalid_access'), REFERRER, ELGG_HTTP_FORBIDDEN);
}

$entity->title = $title;
$entity->description = $description;
$entity->tags = elgg_string_to_array($tags);
$entity->container_guid = $container_guid;
$entity->comments_on = $comments_on;
$entity->show_exif = $show_exif === 'no' ? 'no' : 'yes';
$entity->sort_default = in_array($sort_default, EntityGallery::getSortOptions(), true) ? $sort_default : EntityGallery::SORT_NEWEST;
$entity->access_id = $access_id;

if ($entity->save()) {
    elgg_clear_sticky_form('entity_gallery');

    //add to river only if new
    if ($new_entity) {
        elgg_create_river_item([
            'view' => 'river/object/entity_gallery/create',
            'action_type' => 'create',
            'object_guid' => $entity->guid,
        ]);
    }
    return elgg_ok_response('', elgg_echo('egallery:save:success'), $entity->getURL());
} 
else {
    return elgg_error_response(elgg_echo('egallery:save:failed'));
}


