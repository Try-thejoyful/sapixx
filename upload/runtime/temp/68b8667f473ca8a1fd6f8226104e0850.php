<?php /*a:2:{s:69:"E:\gitee\upload\application\system\view\admin\setting\web_config.html";i:1575555650;s:57:"E:\gitee\upload\application\system\view\admin\layout.html";i:1557823365;}*/ ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="renderer" content="webkit">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<title><?php echo htmlentities($web['name']); ?> - <?php echo htmlentities($web['title']); ?></title>
<link rel="stylesheet" type="text/css" href="/common/base/base.css" /><link rel="stylesheet" type="text/css" href="/common/admin/style.css" /><script type="text/javascript" src="/common/js/do.js"></script><script type="text/javascript" src="/common/js/package.js"></script><script type="text/javascript" src="/common/admin/common.js"></script>
<script src="/common/base/iconfont.js"></script>
</head>
<body>
<div id="infobar">
    <ul><li><a href="javascript:;"><i class="iconfont icon-home_icon"></i><?php echo htmlentities($web['name']); ?></a></li><?php if(isset($pathMaps)): foreach($pathMaps as $vo): ?><li><a href="<?php echo htmlentities($vo['url']); ?>"> > <?php echo htmlentities($vo['name']); ?> </a></li><?php endforeach; ?><?php endif; ?></ul>
</div>
<div id="wrapper">

<form id="form" action="<?php echo url('system/admin.setting/webConfig'); ?>">
<input type="hidden" name="logo" value="<?php echo htmlentities($info['logo']); ?>" id="logo" />
<table class="formtable">
    <tr><th>站点LOGO</th><td><div class="img-review fn-cp" url="<?php echo url("system/admin.common/upload"); ?>"><img src="<?php echo htmlentities($info['logo']); ?>"></div></td></tr>
    <tr><th>站点名称:</th><td><input class="input w400" datatype="*" type="text" name="name" value="<?php echo htmlentities($info['name']); ?>" /></td></tr>
    <tr><th>站点副标题:</th><td><input datatype="*" class="input w400" type="text" name="title" value="<?php echo htmlentities($info['title']); ?>" /></td></tr>
    <tr><th>域名:</th><td><div class="ext-select fn-left">https://</div><input class="input fn-left input_end w200" datatype="url" type="text" name="url" value="<?php echo htmlentities($info['url']); ?>" />
        <span class="gray fn-f12 pl5">结尾不包含 / 授权主域名</span>
    </td></tr>
    <tr><th>SEO关键词:</th><td><textarea datatype="*" name="keywords" class="textarea w400 h100" ><?php echo htmlentities($info['keywords']); ?></textarea></td></tr>
    <tr><th>SEO描述:</th><td><textarea datatype="*" name="description" class="textarea w400 h100"><?php echo htmlentities($info['description']); ?></textarea></td></tr>
    <tr><th>ICP备案号:</th><td><input datatype="*" class="input w400" type="text" name="icp" value="<?php echo htmlentities($info['icp']); ?>" /></td></tr>
    <tr><th>联系方式:</th><td><input datatype="*" class="input w400" type="text" name="contacts" value="<?php echo htmlentities($info['contacts']); ?>" /></td></tr>
    <tr><th>公司地址:</th><td><input datatype="*" class="input w400" type="text" name="address" value="<?php echo htmlentities($info['address']); ?>" /></td></tr>
    <tr><th></th><td><input type="submit" value="确定" class="button submit" /> <input type="reset" value="重置" class="button button-blank" /></td></tr>
</table>
</form>
<style type="text/css">
.img-review{height:auto;padding: 5px}
</style>
<script type="text/javascript">
Do('base', 'layer', 'form', function () {
    $('#form').isForm();
    $(".img-review").win();
})
//添加图片
function setImg(show_src){
    $("#logo").val(show_src);
    $(".img-review").html('<img src="'+show_src+'">');  
}
</script></div>
</body>
</html>