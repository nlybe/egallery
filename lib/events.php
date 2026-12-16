<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

use Egallery\EgalleryOptions;
use Egallery\GeoLocation;

 /**
 * Add gallery option on entities, if enabled on settings
 * 
 * @param \Elgg\Event $event
 */ 
function egallery_entity_menu_setup(\Elgg\Event $event) {
    $return = $event->getValue();
    $entity = $event->getEntityParam();
    if (!$entity instanceof \ElggEntity) {
        return false;
    }
    
    $sub = ($entity instanceof \ElggEntity)?$entity->getSubtype():'';
    if (
        !in_array($sub, ['user', 'group']) 
        && EgalleryOptions::isEntityTypeGalleryEnabled($sub) 
        && $entity->canEdit()
        // e.g. only the owner of a map can add a gallery to it
        && $entity->canWriteToContainer(0, 'object', EntityGallery::SUBTYPE)
    ) {
        $options = [
            'name' => "egallery_{$sub}",
            'icon' => 'images',
            'text' => elgg_echo("egallery:menu:label"),
            'title' => elgg_echo("egallery:menu:title", [$entity->title]),
            'priority' => 60,
        ];

        $gallery = EntityGallery::getGallery($entity);
        if ($gallery) {
            $options['href'] = $gallery->getUrl();
        }
        else {
            $options['href'] = elgg_normalize_url("egallery/edit/{$entity->getGUID()}");
            $options['class'] = 'elgg-lightbox';
        }
        
        $return[] = ElggMenuItem::factory($options);
    }

    if ($entity instanceof \EntityGallery && $entity->canEdit()) {
        $return[] = ElggMenuItem::factory([
            'name' => 'delete',
            'icon' => 'delete',
            'text' => elgg_echo('delete'),
            'href' => elgg_generate_action_url('egallery/gallery_delete', [
                'guid' => $entity->guid,
            ]),
            'confirm' => true,
            'priority' => 900,
        ]);

        $return[] = ElggMenuItem::factory([
            'name' => 'edit',
            'icon' => 'edit',
            'text' => elgg_echo('edit'),
            'href' => elgg_generate_url('edit:object:entity_gallery', [
                'guid' => $entity->guid,
            ]),
            'priority' => 800,
            'class' => 'elgg-anchor elgg-menu-content elgg-lightbox',
        ]);         
    }

    if ($entity instanceof \GalleryItem && $entity->canEdit()) {
        $return[] = ElggMenuItem::factory([
            'name' => 'edit',
            'icon' => 'edit',
            'text' => elgg_echo('edit'),
            'href' => elgg_generate_url('view:object:gallery_item:edit', [
                'guid' => $entity->guid,
            ]),
            'priority' => 800,
            'class' => 'elgg-anchor elgg-menu-content elgg-lightbox',
        ]);         
    }
        
    return $return;
}

 /**
 * Register gallery item to user menu
 * 
 * @param \Elgg\Event $event
 */ 
function egallery_gallery_owner_menu(\Elgg\Event $event) {
    $entity = $event->getEntityParam();
    $return = $event->getValue();
    
    if ($entity instanceof \ElggUser && EgalleryOptions::isEntityTypeGalleryEnabled('user')) {
        $return[] = \ElggMenuItem::factory([
            'name' => 'entity_galley',
            'text' => elgg_echo('collection:object:entity_gallery'),
            'href' => elgg_generate_url('collection:object:entity_gallery:owner', [
                'username' => $entity->username,
            ]),
        ]);
    }
    elseif (
        $entity instanceof \ElggGroup 
        && EgalleryOptions::isEntityTypeGalleryEnabled('group')
        && $entity->isToolEnabled('entity_gallery')
    ) {
        $url = "egallery/group/{$entity->guid}/all";
        $item = new ElggMenuItem('egallery', elgg_echo('collection:object:entity_gallery:group'), $url);
        $return[] = $item;
    }
            
    return $return;
}

/**
 * Format and return the URL for entity gallery objects
 *
 * @param \Elgg\Event $event
 */
function egallery_object_set_url(\Elgg\Event $event) {
    $entity = $event->getEntityParam();    
    if (!$entity instanceof \EntityGallery) {
		return;
	}

    $friendly_title = EgalleryOptions::includeTitleOnGalleryPhotosUrl()?elgg_get_friendly_title($entity->title):"";
    return "egallery/view/{$entity->guid}/$friendly_title";
}

/**
 * Format and return the URL for entity gallery item objects
 *
 * @param \Elgg\Event $event
 */
function egallery_item_object_set_url(\Elgg\Event $event) {
    $entity = $event->getEntityParam();    
    if (!$entity instanceof \GalleryItem) {
		return;
	}

    $friendly_title = EgalleryOptions::includeTitleOnGalleryPhotosUrl()?elgg_get_friendly_title($entity->title):"";
    return "egallery/photo/{$entity->guid}/$friendly_title";
}

/**
 * Called before an uploaded file is moved to the filestore
 *
 * @param \Elgg\Event $event 'upload', 'file'
 *
 * @return void
 */
function egallery_unique_upload_filename(\Elgg\Event $event) {
    $file = $event->getParam('file');
    if ($file instanceof \GalleryItem) {
        $file->setUniqueOriginalFile((string) $file->originalfilename);
    }
}

/**
 * Create Gallery Items from items uploaded
 * 
 * @param \Elgg\Event $event
 */
function egallery_item_upload(\Elgg\Event $event) {
    elgg_gatekeeper();
    $return = $event->getValue();
    
    // a refused or failed upload has an error instead of a file
    $file = $event->getParam('upload')->file ?? null;
    if (!$file instanceof \GalleryItem) {
        return $return;
    }

    $created = elgg_call(ELGG_IGNORE_ACCESS, function() use ($file) {
        $fh = get_entity($file->getGUID());
        $container = $fh->getContainerentity();   
        $pieces = explode(".", $fh->getFilename());
        $prefix = $pieces[0];
        $fh->file_prefix = $prefix;
        $fh->access_id = $container->access_id;    
        $fh->save();
        $source = $fh->getFilenameOnFilestore();

        // only the original has the EXIF data, so read it before resizing
        GeoLocation::saveFromFile($fh, $source);
        \Egallery\TakenDate::saveFromFile($fh, $source);
        \Egallery\CameraInfo::saveFromFile($fh, $source);
    
        try {
            \Egallery\Derivatives::create($fh, $source);
        } catch (Exception $e) {
            elgg_log($e->getMessage(), 'ERROR');
            $fh->delete();
            return false;
        }

        return true;
    });        

    // e.g. the file is not an image
    if (!$created) {
        // the guid is kept, so as the page asks for the photo and shows the error of egallery/get_latest_item
        $return['success'] = false;
        $return['messages'][] = elgg_echo('egallery:item:upload:failed');
    }

    return $return;
}

/**
 * Do not let the photos of a gallery be seen by more people than the gallery, after its access changed
 *
 * @param \Elgg\Event $event 'update:after', 'object'
 *
 * @return void
 */
function egallery_tighten_items_access(\Elgg\Event $event) {
    $entity = $event->getObject();
    if (!$entity instanceof \EntityGallery) {
        return;
    }

    $original = $entity->getOriginalAttributes();
    if (array_key_exists('access_id', $original)) {
        $entity->tightenItemsAccess((int) $original['access_id']);
    }
}

/**
 * Remove the files of a photo which is deleted. Used instead of GalleryItem::delete(), 
 * which is not called when a gallery, group or other container is deleted
 *
 * @param \Elgg\Event $event 'delete', 'object'
 *
 * @return void
 */
function egallery_delete_item_files(\Elgg\Event $event) {
    $entity = $event->getObject();
    if ($entity instanceof \GalleryItem) {
        $entity->deleteFiles();
    }
}

/**
 * Appends gallery to entity's full view
 *
 * @param \Elgg\Event $event
 * @return array
 */
function egallery_filter_full_view_vars(\Elgg\Event $event) {

    $return = $event->getValue();
    $entity = elgg_extract('entity', $return);
    if (!$entity instanceof \ElggEntity) {
        return;
    }
    
    $attached = elgg_view('object/elements/egallery/full', [
        'entity' => $entity,
    ]);    
    if (!$attached) {
        return;
    }
    
    $body = elgg_extract('body', $return, '');
    if (!$body) {
        $body = $attached;
    } 
    else {
        $body .= '<br />' . $attached;
    }
    $return['body'] = $body;

    return $return;
}

 /**
 * Update gallery entity title menu
 * 
 * @param \Elgg\Event $event
 */ 
function egallery_title_menu_setup(\Elgg\Event $event) {
    $entity = $event->getEntityParam();
    if (!$entity instanceof \EntityGallery) {
        return;
    }
    
    if (!$entity->canEdit()) {
        return;
    }
    
    $result = $event->getValue();
    foreach ($result->all() as $section_key => $section) {
        foreach ($section->getItems() as $item_key => $item) {
            if ($item->getName() == 'edit') {
                $item->addLinkClass('elgg-lightbox');
            }
        }
    }

    return $return;
}

/**
 * Only the owner of a map can add a gallery or photos to it. Admins bypass this check
 *
 * @param \Elgg\Event $event 'container_permissions_check', 'object'
 *
 * @return bool|void
 */
function egallery_map_container_permissions(\Elgg\Event $event) {
    $container = $event->getParam('container');
    $subtype = $event->getParam('subtype');

    if ($subtype === GalleryItem::SUBTYPE && $container instanceof \EntityGallery) {
        $container = $container->getContainerEntity();
    } 
    elseif ($subtype !== EntityGallery::SUBTYPE) {
        return;
    }

    if (!$container instanceof \ElggMap) {
        return;
    }

    $user = $event->getUserParam();

    return $user instanceof \ElggUser && $user->guid === $container->owner_guid;
}

/**
 * Give to the sharemaps plugin the photos of a map which have a location
 *
 * @param \Elgg\Event $event 'map_photos', 'sharemaps'
 *
 * @return array|void
 */
function egallery_map_photos(\Elgg\Event $event) {
    $map = $event->getEntityParam();
    if (
        !$map instanceof \ElggMap
        || EgalleryOptions::getParams('show_photos_on_maps') !== 'yes'
        || !EgalleryOptions::isEntityTypeGalleryEnabled($map->getSubtype())
    ) {
        return;
    }

    $gallery = EntityGallery::getGallery($map);
    if (!$gallery) {
        return;
    }

    $photos = $event->getValue();
    foreach ($gallery->getGalleryImages(0, EntityGallery::SORT_NEWEST) as $item) {
        $lat = $item->{'geo:lat'};
        $long = $item->{'geo:long'};
        $located = is_numeric($lat) && is_numeric($long);

        // those who can change positions also get the photos which have none, so as to place them
        $editable = $item->canSetPosition();
        if (!$located && !$editable) {
            continue;
        }

        $photo = [
            'lat' => $located ? (float) $lat : null,
            'long' => $located ? (float) $long : null,
            // shown as text by the script, so entities must not be encoded
            'title' => html_entity_decode((string) $item->getDisplayName(), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            // same text and image as when a photo is opened from the gallery
            'caption' => html_entity_decode((string) ($item->description ? $item->getDescription() : $item->title), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            'url' => $item->getURL(),
            'thumb' => $item->getImageURL('small'),
            'preview' => $item->getImageURL('master'),
        ];

        if ($editable) {
            $photo['guid'] = $item->guid;
            $photo['action'] = 'egallery/gallery_item_position';
        }

        $photos[] = $photo;
    }

    return $photos;
}
