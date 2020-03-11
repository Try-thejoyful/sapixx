<?php /*a:2:{s:73:"E:\gitee\upload\application\system\view\admin\miniapp\add_authorizar.html";i:1575555650;s:57:"E:\gitee\upload\application\system\view\admin\layout.html";i:1557823365;}*/ ?>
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

<div class="tipbox tipbox-message">
    <span class="fn-f14 fn-fb red">注意：</span>添加绑定小程序授权应用ID和用户ID后禁止修改,请谨慎选择。
</div>    
<form id="form" action="<?php echo url('system/admin.miniapp/addAuthorizar'); ?>">
<table class="formtable">
    <tr>
        <th>选择用户:</th>
        <td class="button-group">
            <input readonly="readonly" id="member_id" class="readonly input fn-left" type="text" name="member_id" value="" />
            <button url="<?php echo url('system/admin.member/select'); ?>" data="member_id" type="button" class="win button"><i class="iconfont icon-lianjie"></i>选择用户</button> 
        </td>
    </tr>
    <tr>
        <th>选择应用:</th>
        <td class="button-group">
            <input readonly="readonly" id="miniapp_id" class="readonly input fn-left" type="text" name="miniapp_id" value="" />
            <button  url="<?php echo url('system/admin.miniapp/select'); ?>"  data="miniapp_id" type="button" class="win button"><i class="iconfont icon-lianjie"></i>选择应用</button> 
        </td>
    </tr>
    <tr>
        <th>应用名称:</th>
        <td><input datatype="*" class="input w280" type="text" name="appname" value="" /></td>
    </tr>
    <tr>
        <th></th>
        <td>
            <input type="submit" value="确定" class="button button-blue submit" />
            <input type="reset" value="重置" class="button button-blank" />
        </td>
    </tr>
</table>
</form>
</div>
<script type="text/javascript">
Do('base','layer','form','date',function () {
    $('#form').isForm();
    $(".win").win();
});
</script></div>
</body>
</html>