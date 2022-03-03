(function ($) {
    $.fn.upload = function (options, callback) {
        var options = $.extend({
            server: location.origin +'/tenant/upload',
            multiple: false,
            duplicate: true,
            resize: true,
            auto: true,
            compress: false,
            fileNumLimit: 10,
            chunked: true,
            private:false,
            accept: {
                title:'application',
                extensions: 'gif,jpg,jpeg,bmp,png,mp3,pem',
                mimeTypes: 'image/jpg,image/jpeg,image/png,audio/mpeg,text/plain,application/pdf'
            }
        }, options);
        return this.each(function () {
            var that = this;
            options.pick = {'id':this,multiple:options.multiple};
            options.server = options.hasOwnProperty('uri') ? options.uri : options.server;
            options.formData = {
                private:options.private
            };
            var uploader = new WebUploader.Uploader(options);
            //上传队列
            uploader.on('fileQueued', function (file) {
                $(that).addClass('loading');
            });
            //上传成功
            uploader.on('uploadSuccess',function (file, data) {
                parent.layer.toast(data.message,{'skin':'success'});
                "function" == typeof callback && callback(data);
            });
            //上传结束
            uploader.on('uploadComplete', function (file) {
                $(that).removeClass('loading');
                uploader.refresh();
            });
        });
    };
    //批量上传
    $.fn.uploadMultiple = function (options,callback) {
        var options = $.extend({multiple: true,fileNumLimit:10},options);
        return $(this).upload(options,callback);
    };
})(jQuery);