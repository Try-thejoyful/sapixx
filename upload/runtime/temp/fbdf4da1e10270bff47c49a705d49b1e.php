<?php /*a:2:{s:61:"E:\gitee\upload\application\fastshop\view\config\message.html";i:1552203164;s:53:"E:\gitee\upload\application\fastshop\view\layout.html";i:1559528887;}*/ ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="renderer" content="webkit">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<title><?php echo htmlentities($web['name']); ?> - <?php echo htmlentities($web['title']); ?></title>
<link rel="stylesheet" type="text/css" href="/common/base/base.css" /><link rel="stylesheet" type="text/css" href="/common/manage/style.css" /><script type="text/javascript" src="/common/js/do.js"></script><script type="text/javascript" src="/common/js/package.js"></script><script type="text/javascript" src="/common/admin/common.js"></script>
</head>
<body>
<div id="infobar">
    <ul>
        <li><a href="javascript:;"><i class="iconfont icon-home_icon"></i>首页</a></li>
        <li><a href="javascript:;"> > <span class="fn-fb blue"><?php echo htmlentities($member_miniapp['appname']); ?></span></a></li>
        <?php if(isset($pathMaps)): foreach($pathMaps as $vo): ?><li><a href="<?php echo htmlentities($vo['url']); ?>"> > <?php echo htmlentities($vo['name']); ?> </a></li><?php endforeach; ?><?php endif; ?>
    </ul>
</div>
<div id="wrapper">
<form id="form" action="<?php echo url('fastshop/config/message'); ?>">
<table class="formtable">
    <tr><th>友情提示:</th><td>
        <input class="input w400" datatype="*" type="text" name="message" value="<?php echo htmlentities($info['message']); ?>" />
        <span class="gray">15个字符以内</span>
    </td></tr>
    <tr><th></th>
        <td>
            <input type="submit" value="确定" class="button submit" />
            <input type="reset" value="重置" class="button button-blank" />
        </td>
    </tr>
</table>
</form>
<script type="text/javascript">
Do('base', 'layer', 'form', function () {
    $('#form').isForm();
})
</script></div>
</body>
</html>