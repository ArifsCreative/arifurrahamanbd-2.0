jQuery(document).ready(function ($) {
    let mediaUploader;

    $('#myexp_upload_image_button').on('click', function (e) {
        e.preventDefault();

        mediaUploader = wp.media({
            title: 'Select Hero Image',
            button: {
                text: 'Use this image'
            },
            multiple: false
        });

        mediaUploader.on('select', function () {
            const attachment = mediaUploader.state().get('selection').first().toJSON();
            $('#myexp_hero_image_id').val(attachment.id);
            $('#myexp_image_preview').html('<img src="' + attachment.url + '" alt="">');
        });

        mediaUploader.open();
    });

    $('#myexp_remove_image_button').on('click', function (e) {
        e.preventDefault();
        $('#myexp_hero_image_id').val('');
        $('#myexp_image_preview').html('');
    });
});