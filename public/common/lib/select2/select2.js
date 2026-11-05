(function ($) {
  $.fn.selectUser = function (options) {
    var options = $.extend({
      uri:location.origin + '/tenant/common/selectUser',
      val:'',
      format: function (data) {
        if (!data.id) return data.text;
        return '<div class="tile tile-centered">'
        +'<div class="tile-icon"><div class="avatar none avatar-xl"><img class="img-fit-cover" src="' + data.as_face + '"></div></div>'
        +'<div class="tile-content"><div class="tile-title">' + data.as_nickname + ' </div><div class="tile-subtitle text-tiny"><i class="icon bi-phone"></i>' + data.as_phone + '</div></div>'
        +'</div>'
      }
    },options);
    return this.each(function () {
      $(this).select2({
          language:'zh-CN',
          templateResult: options.format,
          templateSelection: options.format,
          placeholder: options.val,
          escapeMarkup:(markup) => {return markup;}, 
          ajax: {
            delay: 500,
            url: options.uri,
            cache: true,
            data:(params)=>{ return{keyword:params.term}},
            processResults: (rel) => {return {results: rel.data }},
          }
      })
    })
  };
})(jQuery);