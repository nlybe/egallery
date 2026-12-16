define(function(require) {
    var elgg = require('elgg');
    var $ = require('jquery');
    
    var lightbox = require('elgg/lightbox');
    var i18n = require('elgg/i18n');

    var options = {
        photo: true,
        // a button for it is shown when there are at least two photos
        slideshow: true,
        slideshowAuto: false,
        slideshowSpeed: 4000,
        slideshowStart: i18n.echo('egallery:slideshow:start'),
        slideshowStop: i18n.echo('egallery:slideshow:stop'),
    };

    lightbox.bind('a[rel="showcase-gallery"]', options, false); 

    // colorbox does not set an alt on the image of the popup, so copy it from the clicked link
    // fired for every photo, also when moving to the next or previous one
    $(document).on('cbox_complete', function() {
        var alt = $.colorbox.element().attr('data-alt');
        if (alt !== undefined) {
            $('#cboxLoadedContent .cboxPhoto').attr('alt', alt);
        }
    });
});
