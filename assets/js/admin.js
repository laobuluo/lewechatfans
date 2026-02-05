jQuery(document).ready(function($) {
    var mediaUploader;
    
    $('#upload_qrcode_button').on('click', function(e) {
        e.preventDefault();
        
        // 如果已经存在上传器，则打开它
        if (mediaUploader) {
            mediaUploader.open();
            return;
        }
        
        // 创建媒体上传器
        mediaUploader = wp.media({
            title: '选择或上传二维码图片',
            button: {
                text: '使用这个图片'
            },
            multiple: false
        });
        
        // 当选择了图片时
        mediaUploader.on('select', function() {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('#qrcode_url').val(attachment.url);
            $('.qrcode-preview').html('<img src="' + attachment.url + '" style="max-width: 200px; height: auto;" />');
        });
        
        // 打开媒体上传器
        mediaUploader.open();
    });
}); 