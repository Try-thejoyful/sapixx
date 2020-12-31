(function ($) {
    //随机字符串
    $.fn.randomWord = function (options) {
        var options = $.extend({len:43,min:43,max:43,dom:this},options);
        $(this).click(function () {
            var str = "", range = options.min;
            var arr = ['0','1','2','3','4','5','6','7','8','9','a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','v','w','x','y','z','A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z'];
            // 随机产生
            if(options.len){
                range = Math.round(Math.random() * (options.max-options.min)) + options.min;
            }  
            for(var i=0; i < range; i++){
                pos = Math.round(Math.random() * (arr.length-1));
                str += arr[pos];
            }
            $(options.dom).val(str)
        }) 
    };
    //批量操作选择的表单
    $.fn.multiAction = function (options) {
        var options = $.extend({msg:'确认执行当前操作',resultType:'json'}, options);
        $(this).click(function () {
            if ($.isEmptyObject(options.uri) ) {
                options.uri = $(this).attr("url") == undefined ? $(this).attr("href") : $(this).attr("url");
            }
            var ids = "";
            $("input:checkbox[name='ids[]']:checked").each(function() {
               ids += $(this).val() + ",";
            });
            parent.layer.confirm(options.msg,{icon:3},function(index){
                $.post(options.uri, { ids: ids }, function (rel) {
                    switch (rel.code) {
                        case 200:
                            parent.layer.alert(rel.msg,{icon:1,closeBtn:0},function(index){
                                $.isEmptyObject(rel.url) ? window.location.reload(): window.location.replace(rel.url);
                                parent.layer.close(index);
                            });
                            break;
                        case 202:
                            "function" == typeof options.fun && options.fun(rel);
                            break;
                        case 302:
                            $.isEmptyObject(rel.url) ? window.location.reload(): window.location.replace(rel.url);
                            break;
                        default:
                            parent.layer.alert(rel.msg,{icon:5});
                            break;
                    }
                },options.resultType);
                parent.layer.close(index);
            });
        })
    };
    //pjax无刷新加载
    $.fn.isPjax = function (options) {
        var options = $.extend({dom:"#pjax-content"},options);
        $(this).pjax('a[data-pjax]',options.dom,{push:false,timeout:1500,fragment:options.dom})
        $(this).on('pjax:start',NProgress.start).on('pjax:end',NProgress.done);
    };
    //点击URL请求
    $.fn.actUrl = function (options) {
        var options = $.extend({confirm:true}, options);
        $(this).click(function () {
            options.uri = $.isEmptyObject(options.uri) ? ($(this).attr("href") == undefined ? $(this).attr("url") : $(this).attr("href")) : options.uri
            if ($.isEmptyObject(options.uri)) {
                parent.layer.msg('未找到执行的URL',{icon:5,shade:0.5})
            }
            $(this).requestUrl(options);
            delete options.uri;
            return false;
        })
    };
    //表单改变值请求
    $.fn.changeUrl = function (options) {
        var options = $.extend({ispost: true,confirm: false},options);
        $(this).change(function () {
            if ($.isEmptyObject(options.param)) {
                options.param = {id:$(this).attr('id'),sort: $(this).val()}
            }
            $(this).requestUrl(options);
        })
    };
    //通过AJAX请求
    $.fn.requestUrl = function (options) {
        var options = $.extend({confirm: true, parent: false, ispost: false, isdel: false,fun:function (rel){},msg: '确认要操作当前资源?'},options);
        return this.each(function () {
            var that = this;
            var param = $.isEmptyObject(options.param) ? {} : options.param, url = $.isEmptyObject(options.uri) ? $(this).attr("url") : options.uri;
            var load = 0;
            if ((options.ispost && $.isEmptyObject(options.param)) || (options.ispost && $.isEmptyObject(url))) {
                console.log('%cJQuery的actUrl参数在{ispost:true}下必须设置param和url对象参数\n{\nispost:true,\nparam:{}\nurl:"http://***"\n}',"color:red");
                return;
            }
            var callbackfun = function (data) {
                switch (data.code ) {
                    case 200:
                        if (options.isdel) {
                            $(that).parents("tr").remove();
                            $(that).parent().remove();
                            $.isEmptyObject(data.url) ? '' : window.location.replace(data.url);
                        } else {
                            if (options.parent) {
                                $.isEmptyObject(data.url) ? window.parent.location.reload() : window.parent.location.replace(data.url);
                            } else {
                                $.isEmptyObject(data.url) ? window.location.reload() : window.location.replace(data.url);
                            } 
                        }
                        break;
                    case 202:
                        "function" == typeof options.fun && options.fun(data);
                        break;
                    default:
                        parent.layer.msg(data.msg,{icon:5,shade:0.5})
                        break;
                }
                parent.layer.close(load);
            }
            if (options.confirm) {
                parent.layer.confirm(options.msg,{icon:3,title:'友情提示'},function (index) {
                    parent.layer.close(index);
                    load = parent.layer.load(0, { shade: [0.3, '#393D49'], time: 3000 }); 
                    options.ispost ? $.post(url,param,callbackfun,"json") : $.get(url,param,callbackfun,"json");
                });   
            } else {
                options.ispost ? $.post(url,param,callbackfun,"json") : $.get(url,param,callbackfun,"json");
            }
            return false;
        });
    }
    //弹出窗口
    $.fn.win = function (options) {
        $(this).click(function () {
            $(this).popup(options);
            return false;
        })
    };
    $.fn.popup = function (options){
        var options = $.extend({area:'50%',title:'快捷窗口',reload: 0}, options);
        return this.each(function () {
            if ($.isEmptyObject(options.uri)) {
                options.uri = $(this).attr("url") == undefined ? $(this).attr("href") : $(this).attr("url");
            }
            console.log(options);
            parent.layer.open({
                type: 2, offset: '3rem', title: options.title, area: options.area, maxmin: true, content: options.uri,
                success: function (layero,index) {
                    parent.layer.getChildFrame('body',index).addClass(window.name);
                    parent.layer.iframeAuto(index)
                    $('body',document).on('keyup',function(e){if (e.which === 27) {parent.layer.close(index);}})//按ESC键关闭层
                }, end: function () {
                    1 == options.reload && parent.$("#" + window.name)[0].contentWindow.location.reload();
                }
            });
        });
    };
    $.fn.upload = function (options) {
        $(this).click(function () {
            options.uri = $(this).attr("callbacks") == undefined ? options.upload : options.upload + '?close=1&callbacks=' + $(this).attr("callbacks");
            $(this).popup(options);
            return false;
        })
    };
    //表单
    $.fn.isForm = function (options){
        var options = $.extend({type:'POST',title: '友情提示',pjax: false,upload_num:0,dom: "#pjax-content",fun:function (rel){}}, options);
        return this.each(function () {
            var that = this, win = $.isEmptyObject(window.name) ? 0 : parent.layer.getFrameIndex(window.name);
            //表单元素
            $(".ui-date").length > 0 && $(that).find('.ui-date').layday()   //时间选择器
            $(".ui-time").length > 0 && $(that).find('.ui-time').laytime()  //时间选择器
            $(".ui-editor").length > 0 && $(that).find('.ui-editor').editor(options.upload)
            $(".ui-upload").length > 0 && $(".ui-upload").upload({upload: options.upload,upload_num:options.upload_num,area: '70%' })
            $(".ui-layer").length > 0 && $(".ui-layer").win()
            //开始提交
            options.type = options.type.toLowerCase();
            if (options.pjax || options.type == 'get') {
                $(that).on('submit',function (event) {
                    $.pjax.submit(event,options.dom,{push:false,timeout:1500,fragment:options.dom})
                });
            } else {
                //上传附件
                $(that).validator({msgWrapper:'div',msgMaker: function(opt){return '<sapn class="msg-error msg-wrap '+ opt.type +'">' + opt.msg + '</sapn>';},valid:function (form) {
                    var me = this; me.holdSubmit(true);
                    $(form).ajaxSubmit({type:options.type,dataType:"json",timeout: 3000, success:function (rel, statusText, xhr) {
                        me.holdSubmit(false);
                        if(xhr.status == 204) {
                            parent.layer.alert(xhr.responseJSON.msg,{icon:5});
                        }
                        switch (rel.code) {
                            case 200:
                                parent.layer.alert(rel.msg, { icon: 1, title: options.title }, function (index) {
                                    $.isEmptyObject(rel.url) ? window.location.reload(): window.location.replace(rel.url);
                                    parent.layer.close(index);
                                    parent.layer.close(win);
                                });
                                break;
                            case 202:
                                "function" == typeof options.fun && options.fun(rel);
                                parent.layer.close(win);
                                break;
                            case 302:
                                $.isEmptyObject(rel.url) ? window.location.reload(): window.location.replace(rel.url);
                                parent.layer.close(win);
                                break;
                            default:

                                parent.layer.alert(rel.msg,{icon:5,title:options.title});
                                break;
                        }
                    },error:function (rel) { 
                        me.holdSubmit(false);
                        console.log(options);
                        parent.layer.open({type:1,title:options.type+'请求异常',content: rel.responseText,maxmin: true,area: ['80%','80%']});
                    }});
                    return false;
                }});
            }

        });
    };
    //颜色
    $.fn.color = function (){
        return this.each(function (){
            $(this).soColorPacker();
        });
    };
    //时间插件不带时间
    $.fn.layday = function () {
        this.each(function () {
            laydate.render({elem:this});
        });
    };
    //时间插件带时间
    $.fn.laytime = function () {
        this.each(function () {
            laydate.render({elem:this,'type':'datetime'});
        });
    };
    //编辑器
    $.fn.editor = function (uploads){
        return this.each(function (){
            var editorConfig = {
                minWidth:750,minHeight:200,
                allowFileManager: false, uploadJson: uploads, urlType: "domain", width: '100%', height: '250px', themeType: 'simple', filePostName: 'file',
                items:['plainpaste', 'wordpaste','|','formatblock','fontsize','forecolor','hilitecolor','bold', 'italic','underline','|','justifyleft','justifycenter','justifyright','|','image','multiimage','|','link','unlink','|','clearhtml','removeformat','quickformat','|','source','fullscreen'],
                afterBlur: function () { this.sync() }
            };
            KindEditor.create(this,editorConfig);
        });
    };
})(jQuery);
//独立常用函数
//全选
function checkAll(event){
    var checked = event.checked;
    $(".table tbody input[type='checkbox']").each(function(i){
        if(!$(this).prop("disabled")){
            $(this).prop("checked",checked)
        }
    });
}
//添加图片
function setImg(show_src) {
    var upload_num    = $("input[name='imgs[]']").length;
    var ui_upload_num = $("#ui-upload-num").val();
    if (upload_num != 0 && upload_num >= ui_upload_num) {
        parent.layer.msg("文件数量已满");
        return false;
    }
    if ($("img[src='" + show_src + "']").get(0)) {
        parent.layer.msg("文件已经添加,请不要重复添加");
    } else {
        parent.layer.msg('文件成功添加,请继续添加')
        var $file = '<div class="column col-auto c-hand ui-img">'
            + '<div class="card w160">'
            + '<div class="card-image">'
            + '<input type="hidden" name="imgs[]" value="' + show_src + '" />'
            + '<img class="img-responsive img-fit-cover card-upload ui-img-flag" src="' + show_src + '" onclick="selectImg(this)" />'
            + '</div>'
            + '<div class="card-footer hide-md">'
            + '<div class="btn-group btn-group-block">'
            + '<button type="button" class="btn btn-sm ui-img-left"><i class="icon icon-arrow-left"></i></button>'
            + '<button type="button" class="btn btn-sm ui-img-right"><i class="icon icon-arrow-right"></i></button>'
            + '<button type="button" class="btn btn-sm" onclick="viewImg(this)"><i class="icon icon-photo"></i></button>'
            + '<button type="button" class="btn btn-sm" onclick="delImg(this)"><i class="icon icon-delete"></i></button>'
            + '</div>'
            + '</div>'
            + '</div>';
        $("#ui-imgs").append($file);
        if ($("#ui-img-index").val() == "") {
            $("#ui-img-index").val(show_src);
        }
        bindEvent();
    }
}
//删除添加的图片
function delImg(id) {
    $(id).closest('.ui-img').remove();
    var upload_num    = $("input[name='imgs[]']").length;
    var ui_upload_num = $("#ui-upload-num").val();
    if (upload_num == 0 || upload_num < ui_upload_num) {
        $('.img-add').show();
    }
}
//放大图片URL
function viewImg(src) {
    layer.photos({photos:{"status":1,"title": "图片预览","id":8,"start": 0,"data":[{"alt":"layer","pid": 109,"src":$(src).closest('.card').find('img').attr('src')}]},anim:5});
}
//操作左右按钮事件绑定
bindEvent();
function bindEvent() {
    var upload_num    = $("input[name='imgs[]']").length;
    var ui_upload_num = $("#ui-upload-num").val();
    if (ui_upload_num > 0 && upload_num == ui_upload_num) {
        if ($('#ui-imgs').find('img').length > 1) {
            $('.img-add').hide();
        }
        $("#ui-img-index").val($('#ui-imgs').find('.ui-img-flag').attr('src'));
    }
    $(".ui-img-right").off();
    $(".ui-img-left").off();
    $(".ui-img-right").on("click",function () {
        var current_tr = $(this).closest('.ui-img');
        current_tr.insertAfter(current_tr.next());
    });
    $(".ui-img-left").on("click",function () {
        var current_tr = $(this).closest('.ui-img');
        if (current_tr.prev().html() != null) current_tr.insertBefore(current_tr.prev());
    });
}
//设置默认图片
function selectImg(id) {
    $(".ui-img > .card").removeClass("ui-img-action");
    $(id).closest('.card').addClass("ui-img-action");
    $("#ui-img-index").val($(id).attr('src'));
}