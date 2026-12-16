<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

use Egallery\EgalleryOptions;

elgg_require_js('egallery/gallery');

$egallery = elgg_extract('gallery', $vars, '');
if (!$egallery instanceof \EntityGallery) {
    return;
}

$images = elgg_extract('images', $vars, '');
if (!$images) {
    $images = $egallery->getGalleryImages(0, elgg_extract('sort', $vars));
}

if (!$images) {
    return;
}

$cover = $egallery->getGalleryCoverImage();
$thumb_size = elgg_extract('thumb_size', $vars, 'small');
$list_options = [
    'id' => EgalleryOptions::DEFAULT_CAT,
    'class' => 'elgg-gallery elgg-egallery elgg-showcase-screenshots',
];
if (elgg_extract('sortable', $vars, false)) {
    // the owner can drag the photos to a new order
    elgg_require_js('egallery/sortable');
    $list_options['class'] .= ' egallery-sortable';
    $list_options['data-gallery-guid'] = $egallery->guid;
}
$output = '';

$toolbar = '';
if (elgg_extract('selectable', $vars, false)) {
    foreach ($images as $image) {
        if ($image->canDelete()) {
            // the owner can select photos, so as to delete them or change who can see them in one go
            elgg_require_js('egallery/select');
            $access = elgg_view('input/access', [
                'class' => 'egallery-access',
                'aria-label' => elgg_echo('access'),
                'value' => $egallery->access_id,
                'entity_type' => 'object',
                'entity_subtype' => \GalleryItem::SUBTYPE,
                'container_guid' => $egallery->guid,
            ]);
            // offered when a watermark is set, or has to be removed
            $watermark_button = '';
            $has_watermark = \Egallery\Watermark::getText() !== '';
            foreach ($images as $photo) {
                $has_watermark = $has_watermark || $photo->watermarked;
            }
            if ($has_watermark) {
                $watermark_button = elgg_format_element('button', ['type' => 'button', 'class' => 'elgg-button elgg-button-action egallery-watermark', 'disabled' => true], elgg_echo('egallery:items:watermark:apply'));
            }

            $toolbar = elgg_format_element('div', [
                'class' => 'egallery-select-toolbar',
                'data-delete-message' => elgg_echo('egallery:items:delete:confirm'),
                'data-gallery-guid' => $egallery->guid,
            ], 
                elgg_format_element('label', [], elgg_format_element('input', ['type' => 'checkbox', 'class' => 'egallery-select-all']) . ' ' . elgg_echo('egallery:items:select_all')) .
                elgg_format_element('button', ['type' => 'button', 'class' => 'elgg-button elgg-button-delete egallery-delete-selected', 'disabled' => true], elgg_echo('egallery:items:delete_selected') . ' <span class="egallery-selected-count"></span>') .
                elgg_format_element('div', ['class' => 'egallery-access-change'], 
                    elgg_format_element('span', [], elgg_echo('access') . ':') . $access .
                    elgg_format_element('button', ['type' => 'button', 'class' => 'elgg-button elgg-button-action egallery-change-access', 'disabled' => true], elgg_echo('egallery:items:access:apply'))
                ) .
                elgg_format_element('div', ['class' => 'egallery-bulk-edit'],
                    elgg_view('input/text', [
                        'class' => 'egallery-credit',
                        'placeholder' => elgg_echo('egallery:item:add:credit'),
                        'aria-label' => elgg_echo('egallery:item:add:credit'),
                    ]) .
                    elgg_view('input/text', [
                        'class' => 'egallery-tags',
                        'placeholder' => elgg_echo('egallery:items:edit:tags'),
                        'aria-label' => elgg_echo('egallery:items:edit:tags'),
                    ]) .
                    elgg_format_element('button', ['type' => 'button', 'class' => 'elgg-button elgg-button-action egallery-bulk-apply', 'disabled' => true], elgg_echo('egallery:items:edit:apply'))
                ) .
                $watermark_button
            );
            break;
        }
    }
}

foreach ($images as $file) {
    $li_options = ['id' => 'pgi_'.$file->getGUID()];
    $li_options['class'] = $thumb_size;
    if ($file->guid == $cover->guid) {
        $li_options['class'] = "elgg-showcase-screenshot-cover " . $thumb_size;
    }        
    $vars['p_gallery_item'] = $file;
    $output .= elgg_format_element('li', $li_options, elgg_view('egallery/gallery_item', $vars));    
}
echo $toolbar . elgg_format_element('ul', $list_options, $output);

