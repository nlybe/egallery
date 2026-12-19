define(['jquery', 'elgg/Ajax'], function($, Ajax) {   
    
    $( ".dropzone_upload_trigger" ).on('change',function () {
        var ajax = new Ajax();
        // an error message is shown by Ajax when the upload has been rejected
        ajax.action('egallery/get_latest_item', {
            data: {
                file_guid: $(this).val()
            }
        }).done(function (result) {
            $('#egallery_default_cat').prepend(result.content);
        });
    });   

});
