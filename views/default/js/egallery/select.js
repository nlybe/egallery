define(['jquery', 'elgg/Ajax', 'elgg/system_messages', 'elgg/i18n'], function ($, Ajax, system_messages, i18n) {
    var $toolbar = $('.egallery-select-toolbar');
    var $list = $('ul.elgg-egallery');
    var $all = $toolbar.find('.egallery-select-all');
    var $button = $toolbar.find('.egallery-delete-selected');
    var $accessButton = $toolbar.find('.egallery-change-access');
    var $editButton = $toolbar.find('.egallery-bulk-apply');
    var $watermarkButton = $toolbar.find('.egallery-watermark');
    var $buttons = $button.add($accessButton).add($editButton).add($watermarkButton);
    var $count = $toolbar.find('.egallery-selected-count');
    var ajax = new Ajax();

    function checked() {
        return $list.find('.egallery-select-item:checked');
    }

    function selectedGuids() {
        return checked().map(function () {
            return parseInt(this.value, 10);
        }).get();
    }

    function refresh() {
        var total = $list.find('.egallery-select-item').length;
        var n = checked().length;
        $buttons.prop('disabled', n === 0);
        $count.text(n ? '(' + n + ')' : '');
        $all.prop('checked', total > 0 && n === total);
    }

    $all.on('change', function () {
        $list.find('.egallery-select-item').prop('checked', this.checked);
        refresh();
    });

    $list.on('change', '.egallery-select-item', refresh);

    $button.on('click', function () {
        var guids = selectedGuids();

        if (!guids.length || !window.confirm($toolbar.data('deleteMessage'))) {
            return;
        }

        $buttons.prop('disabled', true);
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

    $accessButton.on('click', function () {
        var guids = selectedGuids();
        if (!guids.length) {
            return;
        }

        $buttons.prop('disabled', true);
        ajax.action('egallery/gallery_items_access', {
            data: {
                guid: $toolbar.data('galleryGuid'),
                guids: guids,
                access_id: $toolbar.find('.egallery-access').val()
            }
        }).always(refresh);
    });

    $editButton.on('click', function () {
        var guids = selectedGuids();
        var $fields = $toolbar.find('.egallery-credit, .egallery-tags');
        if (!guids.length) {
            return;
        }

        $buttons.prop('disabled', true);
        ajax.action('egallery/gallery_items_edit', {
            data: {
                guid: $toolbar.data('galleryGuid'),
                guids: guids,
                credit: $toolbar.find('.egallery-credit').val(),
                tags: $toolbar.find('.egallery-tags').val()
            }
        }).done(function () {
            // keep what was typed when nothing was saved
            $fields.val('');
        }).always(refresh);
    });

    $watermarkButton.on('click', function () {
        var guids = selectedGuids();
        if (!guids.length) {
            return;
        }

        var changed = 0;
        $buttons.prop('disabled', true);

        // a few photos per request, as resizing is slow
        (function next(start) {
            if (start >= guids.length) {
                system_messages.success(i18n.echo('egallery:items:watermark:success', [changed, guids.length]));
                refresh();
                return;
            }

            var sent = false;
            ajax.action('egallery/gallery_items_rebuild', {
                data: {
                    guid: $toolbar.data('galleryGuid'),
                    guids: guids.slice(start, start + 5)
                }
            }).done(function (output) {
                sent = true;
                changed += output.changed;
            }).always(function () {
                // after a failed request the error is already shown, so stop there
                if (sent) {
                    next(start + 5);
                } else {
                    refresh();
                }
            });
        })(0);
    });

    refresh();
});
