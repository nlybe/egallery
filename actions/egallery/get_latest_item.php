<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

// The thumbnail of a photo which has just been uploaded
$file = get_entity((int) get_input('file_guid'));
if (!$file instanceof \GalleryItem) {
    // it has been removed because it could not be processed
    return elgg_error_response(elgg_echo('egallery:item:upload:failed'));
}

$content = elgg_format_element('li', ['id' => 'pgi_'.$file->getGUID()], 
    elgg_view('egallery/gallery_item', [
        'p_gallery_item' => $file,
        'item_class' => 'cboxElement',
        'thumb_size' => 'medium',
    ])
);

return elgg_ok_response(['content' => $content]);
