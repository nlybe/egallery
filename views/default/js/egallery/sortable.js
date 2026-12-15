define(['jquery', 'elgg/Ajax', 'jquery-ui/widgets/sortable'], function ($, Ajax) {
    var $list = $('ul.egallery-sortable');
    var ajax = new Ajax(false);

    $list.sortable({
        items: '> li',
        forcePlaceholderSize: true,
        opacity: 0.8,
        tolerance: 'pointer',
        stop: function () {
            var order = $list.sortable('toArray').map(function (id) {
                return parseInt(id.replace('pgi_', ''), 10);
            });

            ajax.action('egallery/gallery_item_order', {
                data: {
                    guid: $list.data('galleryGuid'),
                    order: order
                }
            });
        }
    });
});
