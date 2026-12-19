<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

elgg_require_js('egallery/gallery_popup');
$full = elgg_extract('full_view', $vars, false);
$entity = elgg_extract('entity', $vars, false);

if (!$entity) { 
    return;
}

$owner = $entity->getOwnerEntity();
$container = $entity->getContainerEntity();

if ($full) {
    $owner_icon = elgg_view_entity_icon($owner, 'small');
}
else {
    $cover_image = $entity->getGalleryCoverImage();
    if ($cover_image) {
        $cover_size = 'small';
        if ($full) {
            $cover_size = 'tiny';
        }
        $thumb_url = $cover_image->getImageURL('small');
        $owner_icon .= elgg_view('output/url', [
            'class' => 'elgg-showcase-screenshot-cover elgg-photo',
            'href' => $entity->getURL(),
            'rel' => 'showcase-gallery',
            'title' => $entity->title,
            'text' => elgg_view('output/img', [
                'src' => $thumb_url,
                'alt' => $cover_image->getAltText(),
                'loading' => 'lazy',
            ]),
        ]);    
    }
    else {
        $owner_icon = elgg_view_entity_icon($owner, 'medium');
        $owner_icon = elgg_format_element('div', ['class' => 'elgg-showcase-screenshot-cover'], $owner_icon);
    }
}


$imprint = [];
if ($container && !$container instanceof \ElggUser && !$container instanceof \ElggGroup) {
    $imprint[] = [
        'icon_name' => 'angle-double-up',
        'content' => elgg_view('output/url', [
            'href' => $container->getURL(),
            'title' => elgg_echo('egallery:add:value', [$container->getDisplayName()]),
            'text' => $container->getDisplayName(),
        ])
    ];
}

if ($full && !elgg_in_context('gallery')) {
    $body = elgg_format_element('div', ['class' => 'desc'], $entity->description?$entity->description:'&nbsp;'); 
    $params = [
        'icon' => $owner_icon,
        'show_summary' => true,
        'body' => $body, 
        'show_navigation' => true,
        'title' => false,
        'imprint' => $imprint,
    ];
    $params = $params + $vars;

    echo elgg_view('object/elements/full', $params);

    if ($container && $container->canWriteToContainer(0, 'object', EntityGallery::SUBTYPE)) {
        $form_vars = ['name' => 'photos_upload', 'enctype' => 'multipart/form-data', 'class' => 'dropzone'];
        echo elgg_view_form('egallery/photos_upload', $form_vars, [
            'container_guid' => $entity->getGUID(), 
            'subtype' => GalleryItem::SUBTYPE,
        ]);
    }

    $vars['thumb_size'] = 'medium';
    $vars['sort'] = $entity->resolveSort(get_input('sort'));
    $vars['selectable'] = true;

    $images = $entity->getGalleryImages(0, $vars['sort']);
    $tags = [];
    foreach ($images as $image) {
        foreach ((array) $image->tags as $image_tag) {
            $tags[(string) $image_tag] = (string) $image_tag;
        }
    }
    natcasesort($tags);
    $tags = array_values($tags);

    $tag = (string) get_input('tag');
    $vars['tag'] = in_array($tag, $tags, true) ? $tag : null;
    $vars['tags'] = $tags;
    if ($vars['tag'] !== null) {
        $images = array_values(array_filter($images, function ($image) use ($tag) {
            return in_array($tag, array_map('strval', (array) $image->tags), true);
        }));
    }
    $vars['images'] = $images;

    // the order of only some of the photos cannot be saved
    $vars['sortable'] = $entity->canEdit() && $vars['sort'] === EntityGallery::SORT_CUSTOM && $vars['tag'] === null;
    echo elgg_view('egallery/gallery_sort', $vars);
    echo elgg_view('egallery/gallery_tags', $vars);
    echo elgg_view('egallery/gallery_images', $vars);

    // finally show the comments
    $params['show_responses'] = true;
    echo elgg_view('object/elements/full/responses', $params);
    
    return;
} 
else {
    $params = [
        'content' => $entity->description?elgg_get_excerpt($entity->description):'',
        'icon' => false,
        'imprint' => $imprint,
    ];
    $params = $params + $vars;
    $body = elgg_view('object/elements/summary', $params);
    
    echo elgg_view_image_block($owner_icon, $body);
}

