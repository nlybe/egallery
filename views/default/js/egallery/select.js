define(['jquery', 'elgg/Ajax'], function ($, Ajax) {
    var $toolbar = $('.egallery-select-toolbar');
    var $list = $('ul.elgg-egallery');
    var $all = $toolbar.find('.egallery-select-all');
    var $button = $toolbar.find('.egallery-delete-selected');
    var $count = $toolbar.find('.egallery-selected-count');
    var ajax = new Ajax();

    function checked() {
        return $list.find('.egallery-select-item:checked');
    }

    function refresh() {
        var total = $list.find('.egallery-select-item').length;
        var n = checked().length;
        $button.prop('disabled', n === 0);
        $count.text(n ? '(' + n + ')' : '');
        $all.prop('checked', total > 0 && n === total);
    }

    $all.on('change', function () {
        $list.find('.egallery-select-item').prop('checked', this.checked);
        refresh();
    });

    $list.on('change', '.egallery-select-item', refresh);

    $button.on('click', function () {
        var guids = checked().map(function () {
            return parseInt(this.value, 10);
        }).get();

        if (!guids.length || !window.confirm($toolbar.data('confirm'))) {
            return;
        }

        $button.prop('disabled', true);
        ajax.action('egallery/gallery_items_delete', {
            data: {
                guid: $toolbar.data('galleryGuid'),
                guids: guids
            }
        }).done(function (output) {
            $.each(output.deleted || [], function (i, guid) {
                $('#pgi_' + guid).remove();
            });
        }).always(refresh);
    });

    refresh();
});
