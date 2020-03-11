<?php /*a:2:{s:61:"E:\gitee\upload\application\system\view\admin\user\index.html";i:1556706678;s:57:"E:\gitee\upload\application\system\view\admin\layout.html";i:1557823365;}*/ ?>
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

<div id="actionbar">
    <a href="<?php echo url('system/admin.user/add'); ?>" class="button button-blue"><i class="iconfont icon-add_icon"></i>增加</a>
</div>
<table class="table table-border">
<thead>
    <tr>
        <th class="fn-tac w50"><input type="checkbox" onclick="CheckAll(this)"></th>
        <th class="fn-tac w50">#</th>
        <th class="w170">操作</th>
        <th>用户名</th>
        <th class="w140">最后登录时间</th>
        <th class="w140">最后登录IP</th>
    </tr>
</thead>
<tbody>
<?php foreach($list as $rs): ?>
    <tr>
        <td class="fn-tac"><input name="sub" type="checkbox" value="<?php echo htmlentities($rs['id']); ?>"></td>
        <th class="fn-tac"><?php echo htmlentities($rs->id); ?></th>
        <td class="button-group">
            <a class="button" href="<?php echo url('system/admin.user/edit',['id'=>$rs->id]); ?>"><i class="iconfont icon-edit"></i>编辑</a>
            <a class="button isDel" url="<?php echo url('system/admin.user/delete',['id'=>$rs->id]); ?>" href="javascript:;"><i class="iconfont icon-lajixiang"></i>删除</a>
        </td>
        <td><?php echo htmlentities($rs->username); ?></td>
        <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($rs->last_login_time)? strtotime($rs->last_login_time) : $rs->last_login_time)); ?></td>
        <td><?php echo htmlentities($rs->last_login_ip); ?></td>
    </tr>
<?php endforeach; ?>
</tbody>
</table>
<?php echo $list; ?>
<script type="text/javascript">
Do('base','layer',function(){
    $('.isDel').isDel();
})
</script></div>
</body>
</html>