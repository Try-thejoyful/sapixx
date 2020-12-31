/*JS组件包*/
var js = document.scripts;
var jspath = js[js.length-1].src.substring(0,js[js.length-1].src.lastIndexOf("/")+1);
// Do.setConfig('coreLib', [jspath + 'jquery-3.3.1.min.js']);
Do.setConfig('coreLib', [jspath + 'jquery-2.2.4.min.js']);
var package = jspath + 'package/';
Do.add('pjax', { path: jspath + 'jquery.pjax.js', type: 'js'});
Do.add('nprogress_css',{path :package + 'nprogress/nprogress.css',type : 'css'});
Do.add('nprogress', { path: package + 'nprogress/nprogress.js', type: 'js' });
Do.add('icon', { path: '//at.alicdn.com/t/font_2117548_1aqwtlt8sfg.css', type: 'css' });
Do.add('base', { path: package + 'common.js', type: 'js', requires: ['pjax','nprogress_css','nprogress','layer','icon']});
//layer
Do.add('layer_css',{path :package + 'layer/theme/default/layer.css',type : 'css'});
Do.add('layer', { path: package + 'layer/layer.js', type: 'js', requires: ['layer_css'] });
//DatePicker
Do.add('date',{path : package + 'laydate/laydate.js'});
//JS模板引擎
Do.add('tpl', { path: package + 'art-tpl/template-web.js', type: 'js' });
//SuperSlide
Do.add('slide',{path : package + 'slide/jquery.slide.js'});
//uploadify
Do.add('upload_css',{path : package + 'uploader/webuploader.css',type : 'css'});
Do.add('upload',{path : package + 'uploader/webuploader.min.js',requires : ['upload_css']});
//tip
Do.add('tip_css',{path : package + 'tip/style.css',type : 'css'});
Do.add('tip',{path : package + 'tip/powerFloat.js',requires : ['tip_css']});
//editor
Do.add('editor_js',{path : package + 'editor/kindeditor-min.js'});
Do.add('editor', { path: package + 'editor/lang/zh_CN.js', requires: ['editor_js'] });
//表单
Do.add('validator',{path : package + 'form/validator.js?local=zh-CN',type: 'js'});
Do.add('form', {path: package + 'form/jquery.form.js',type: 'js',requires : ['validator']});
//图片动画效果
Do.add('swipercss',{path : package + 'swiper/swiper.css',type:'css'});
Do.add('swiper',{path : package + 'swiper/swiper.js',type : 'js',requires : ['swipercss']});
//城市
Do.add('city', {path: package + 'city/distpicker.min.js',type: 'js'});
//菜单
Do.add('menucss',{path : package + 'menu/selectmenu.css',type : 'css'});
Do.add('menu', { path: package + 'menu/selectmenu.min.js', type: 'js', requires: ['menucss'] });
//layout
Do.add('ztree_css',{path : package + 'ztree/zTreeStyle.css',type:'css'});
Do.add('ztree',{path : package + 'ztree/jquery.ztree.js',requires:['ztree_css']});
//二维码
Do.add('qrcode', {path: package + 'qrcode/qrcode.min.js',type: 'js'});