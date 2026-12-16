<?php
/**
 * Links to show only the photos of a gallery which have a tag
 *
 * @uses $vars['gallery'] The gallery
 * @uses $vars['tags']    The tags of its photos
 * @uses $vars['tag']     The selected tag
 * @uses $vars['sort']    The current sort option
 */

$gallery = elgg_extract('gallery', $vars);
$tags = elgg_extract('tags', $vars);
if (!$gallery instanceof \EntityGallery || empty($tags)) {
    return;
}

$current = elgg_extract('tag', $vars);
$sort = elgg_extract('sort', $vars);
$sort = $sort === $gallery->getDefaultSort() ? null : $sort;

$links = [];
foreach (array_merge([null], $tags) as $tag) {
    $links[] = elgg_view('output/url', [
        'text' => $tag === null ? elgg_echo('egallery:tags:all') : htmlspecialchars($tag, ENT_QUOTES, 'UTF-8', false),
        'href' => elgg_http_add_url_query_elements($gallery->getURL(), ['tag' => $tag, 'sort' => $sort]),
        'class' => $tag === $current ? 'elgg-state elgg-state-selected' : '',
    ]);
}

echo elgg_format_element('div', ['class' => 'egallery-sort'], elgg_echo('egallery:tags:label') . ' ' . implode(' | ', $links));
