<?php
/**
 * Links to change the order of the photos of a gallery
 *
 * @uses $vars['gallery']  The gallery
 * @uses $vars['sort']     The current sort option
 * @uses $vars['sortable'] Whether the photos can be dragged
 */

$gallery = elgg_extract('gallery', $vars);
if (!$gallery instanceof \EntityGallery) {
    return;
}

// no point in sorting less than two photos
if (count($gallery->getGalleryImages(2, EntityGallery::SORT_NEWEST)) < 2) {
    return;
}

$default = $gallery->getDefaultSort();
$current = $gallery->resolveSort(elgg_extract('sort', $vars));

$links = [];
foreach (EntityGallery::getSortOptions() as $option) {
    $links[] = elgg_view('output/url', [
        'text' => elgg_echo("egallery:sort:$option"),
        'href' => elgg_http_add_url_query_elements($gallery->getURL(), ['sort' => $option === $default ? null : $option, 'tag' => elgg_extract('tag', $vars)]),
        'class' => $option === $current ? 'elgg-state elgg-state-selected' : '',
    ]);
}

$output = elgg_format_element('div', ['class' => 'egallery-sort'], elgg_echo('egallery:sort:label') . ' ' . implode(' | ', $links));
if (elgg_extract('sortable', $vars, false)) {
    $output .= elgg_format_element('div', ['class' => 'elgg-subtext'], elgg_echo('egallery:sort:custom:help'));
}

echo $output;
