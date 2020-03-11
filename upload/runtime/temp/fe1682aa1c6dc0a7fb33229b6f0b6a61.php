<?php /*a:2:{s:64:"E:\gitee\upload\application\system\view\admin\member\select.html";i:1556706279;s:55:"E:\gitee\upload\application\system\view\admin\main.html";i:1556618764;}*/ ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="renderer" content="webkit">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<title><?php echo htmlentities($web['name']); ?> - <?php echo htmlentities($web['title']); ?></title>
<link rel="stylesheet" type="text/css" href="/common/base/base.css" /><link rel="stylesheet" type="text/css" href="/common/admin/style.css" /><script type="text/javascript" src="/common/js/do.js"></script><script type="text/javascript" src="/common/js/package.js"></script><script type="text/javascript" src="/common/admin/common.js"></script>
</head>
<body>
<div id="main">

<div id="actionbar" class="fn-clear">
    <form id="form" action="<?php echo url('system/admin.member/select'); ?>" method="get">
        <input type="hidden" name="input" value="<?php echo htmlentities($input); ?>" />
        <input placeholder="请输入用户完整手机号" class="input w200" type="text" name="keyword" value="<?php echo htmlentities($keyword); ?>" />
        <input type="submit" value="搜索" class="button button-blue" />
    </form>
</div>
<table class="table">
    <thead>
        <tr>
            <th class="w40 fn-tac">#</th>
            <th class="w100">操作</th>
            <th class="w100">手机号</th>
            <th>昵称</th>
            <th class="w140">登录时间</th>
            <th class="w140">更新时间</th>
            <th class="w140">创建时间</th>
            <th class="w70 fn-tac">状态</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($list as $vo): ?>
        <tr>
            <td class="fn-tac li"><?php echo htmlentities($vo['id']); ?></td>
            <td><a href="javascript:;" class="button select" title="选择" data-id="<?php echo htmlentities($vo['id']); ?>"><i class="iconfont icon-affirm_icon"></i>选择</a></td>
            <td><?php echo htmlentities($vo['phone_id']); ?></td>
            <td><?php echo htmlentities($vo['username']); ?></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo->login_time)? strtotime($vo->login_time) : $vo->login_time)); ?></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo->create_time)? strtotime($vo->create_time) : $vo->create_time)); ?></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo->update_time)? strtotime($vo->update_time) : $vo->update_time)); ?></td>
            <td class="fn-tac li"><?php if($vo['is_lock']): ?><span class="badge bg-red">锁定</span><?php else: ?><span class="badge">正常</span><?php endif; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<div class="page"><?php echo $list; ?></div>
<script type="text/javascript">
    Do('base', 'layer', function () {
        var index = parent.layer.getFrameIndex(window.name);
        $('.select').click(function(){
            var member_id = $(this).attr('data-id');
            parent.$("#iframe").contents().find("#<?php echo htmlentities($input); ?>").val(member_id);  
            parent.layer.close(index); 
        });
    })
</script></div>
</body>
</html>