<?php /*a:2:{s:61:"E:\gitee\upload\application\system\view\admin\member\add.html";i:1557116700;s:57:"E:\gitee\upload\application\system\view\admin\layout.html";i:1557823365;}*/ ?>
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

<form id="form" action="<?php echo url('system/admin.member/add'); ?>">
<input type="hidden" name="__token__" value="<?php echo htmlentities(app('request')->token()); ?>" />
<table class="formtable">
    <tr>
        <th>昵称:</th>
        <td><input class="input" type="text" name="username" value="" /></td>
    </tr>
    <tr>
        <th>手机号:</th>
        <td><input ="<?php echo url('system/admin.member/isphone'); ?>" datatype="m" class="input" type="text" name="phone" /></td>
    </tr>
    <tr>
        <th>密码:</th>
        <td><input class="input" type="text" name="password" /></td>
    </tr>
    <tr>
        <th>验证密码:</th>
        <td><input placeholder="请输入验证密码" errormsg="验证密码不一致" datatype="*" recheck="password" class="input" type="password" name="repassword" /></td>
    </tr>
    <tr>
        <th></th>
        <td>
            <input type="submit" value="确定" class="button button-blue submit" />
            <input type="reset" value="重置" class="button" />
        </td>
    </tr>
</table>
</form>
</div>
<script type="text/javascript">
    Do('base', 'layer', 'form', function () {
        $('#form').isForm();
    });
</script></div>
</body>
</html>