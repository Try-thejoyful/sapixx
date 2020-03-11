<?php /*a:2:{s:58:"E:\gitee\upload\application\popupshop\view\auth\index.html";i:1571046705;s:54:"E:\gitee\upload\application\popupshop\view\layout.html";i:1571150140;}*/ ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="renderer" content="webkit">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<title><?php echo htmlentities($web['name']); ?> - <?php echo htmlentities($web['title']); ?></title>
<script src="/common/base/iconfont.js"></script>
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
<div id="actionbar">
    <a href="<?php echo url('system/passport.member/staffadd'); ?>" class="button button-blue"><i class="iconfont icon-add_icon"></i>添加员工</a>
</div>
<table class="table">
    <thead>
        <tr>
            <th class="w40 fn-tac">#</th>
            <th class="w350">操作</th>
            <th class="w100">手机号</th>
            <th>昵称</th>
            <th class="w140">登录IP</th>
            <th class="w140">登录时间</th>
            <th class="w140">创建时间</th>
            <th class="w70 fn-tac">状态</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($list as $vo): ?>
        <tr>
            <td class="fn-tac li"><?php echo htmlentities($vo['id']); ?></td>
            <td class="button-group">
                <a class="button button-green" href="<?php echo url('popupshop/auth/edit',['id' => $vo['id']]); ?>" title="权限"><i class="iconfont icon-edit"></i>权限</a>
                <a class="button" href="<?php echo url('system/passport.member/staffEdit',['id' => $vo['id']]); ?>" title="编辑"><i class="iconfont icon-edit"></i>编辑</a>
                <a class="button isLock" url="<?php echo url('system/passport.member/staffLock',['id' => $vo['id']]); ?>" href="javascript:;" title="锁定/解锁"><?php if($vo['is_lock']): ?><i class="iconfont icon-jiesuo"></i>解锁<?php else: ?><i class="iconfont icon-password_icon"></i>锁定<?php endif; ?></a>
                <a class="button isDel" url="<?php echo url('system/passport.member/staffDelete',['id' => $vo['id']]); ?>" href="javascript:;" title="删除"><i class="iconfont icon-lajixiang"></i>删除</a>
            </td>
            <td><?php echo htmlentities($vo['phone_id']); ?></td>
            <td><?php echo htmlentities($vo['username']); ?></td>
            <td><?php echo htmlentities($vo['login_ip']); ?></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo->login_time)? strtotime($vo->login_time) : $vo->login_time)); ?></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo->create_time)? strtotime($vo->create_time) : $vo->create_time)); ?></td>
            <td class="fn-tac li"><?php if($vo['is_lock']): ?><span class="badge bg-red">锁定</span><?php else: ?><span class="badge">正常</span><?php endif; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<div class="page"><?php echo $list; ?></div>
<script type="text/javascript">
    Do('base', 'layer', function () {
        $('.isDel').isDel();
        $('.isLock').click(function () {
            var url = $(this).attr("url");
            parent.layer.confirm('确认要锁定当前用户?',{ icon: 3,title: '友情提示' }, function (index) {
                $.getJSON(url, function (data) {window.location.reload();});
                parent.layer.close(index);
            });
        })
    })
</script></div>
</body>
</html>