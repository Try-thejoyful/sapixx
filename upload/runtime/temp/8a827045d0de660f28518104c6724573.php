<?php /*a:2:{s:63:"E:\gitee\upload\application\system\view\admin\member\index.html";i:1587288971;s:57:"E:\gitee\upload\application\system\view\admin\layout.html";i:1586250815;}*/ ?>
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
    <div class="fn-left button-group">
        <a href="<?php echo url('system/admin.member/index',['types'=>0]); ?>" class="button<?php if($types == 0): ?> button-green<?php endif; ?>">正常</a>
        <a href="<?php echo url('system/admin.member/index',['types'=>1]); ?>" class="button<?php if($types == 1): ?> button-green<?php endif; ?>">锁定</a>
    </div>
    <div class="fn-left">
        <form id="form" action="<?php echo url('system/admin.member/index'); ?>" method="get" class="input-group">
            <input placeholder="请输入用户完整手机号" class="input w200" type="text" name="keyword" value="<?php echo htmlentities($keyword); ?>" />
            <input type="submit" value="搜索" class="button" />
        </form>
    </div>
    <div class="fn-right">
        <a href="<?php echo url('system/admin.member/add'); ?>" class="button button-blue"><i class="iconfont icon-add_icon"></i>增加用户</a>
    </div>
</div>
<div class="cards">
    <div class="card blue">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($money)); ?></div><div class="text">帐号余额</div></div>
    </div>
    <div class="card red">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($lack_money)); ?></div><div class="text">锁定金额</div></div>
    </div>
    <div class="card yellow">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($consume)); ?></div><div class="text">消费总额</div></div>
    </div>
</div>
<table class="table table-border">
    <thead>
        <tr>
            <th class="w50 fn-tac">#</th>
            <th class="w100">手机号</th>
            <th>昵称</th>
            <th class="w140">登录IP</th>
            <th class="w140">登录时间</th>
            <th class="w140">创建时间</th>
            <th class="w70 fn-tac">状态</th>
            <th class="fn-tac w80">配置权限</th>
            <th class="w220">管理</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($list as $vo): ?>
        <tr>
            <td class="fn-tac li"><?php echo htmlentities($vo['id']); ?></td>
            <td><a href="<?php echo url('system/admin.miniapp/authorizar',['keyword' => $vo['phone_id']]); ?>" title="已开通应用"><?php echo htmlentities($vo['phone_id']); ?></a></td>
            <td><a href="<?php echo url('system/admin.miniapp/authorizar',['keyword' => $vo['phone_id']]); ?>" title="已开通应用"><?php echo htmlentities($vo['username']); ?></a></td>
            <td><?php echo htmlentities($vo['login_ip']); ?></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo->login_time)? strtotime($vo->login_time) : $vo->login_time)); ?></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo->create_time)? strtotime($vo->create_time) : $vo->create_time)); ?></td>
            <td class="fn-tac li">
                <a class="isLock" url="<?php echo url('system/admin.member/islock',['id'=>$vo['id']]); ?>" href="javascript:;" title="锁定/解锁">
                <?php if($vo['is_lock']): ?><span class="badge bg-red">锁定</span><?php else: ?><span class="badge">正常</span><?php endif; ?>
                </a>
            </td>
            <td class="fn-tac"><?php echo !empty($vo['lock_config']) ? '<span class="badge bg-red">关闭</span>' : '<span class="badge">开启</span>'; ?></td class="fn-tac li">
                <td class="button-group">
                <a class="button button-green" href="<?php echo url('system/admin.member/manage',['uid'=>$vo['id']]); ?>" title="管理中心" target="_blank"><i class="iconfont icon-text_icon"></i>管理</a>
                <a class="button button-yellow" href="<?php echo url('system/admin.member/bill',['uid'=>$vo['id']]); ?>" title="财务中心"><i class="iconfont icon-text_icon"></i>财务</a>
                <a class="button" href="<?php echo url('system/admin.member/edit',['id'=>$vo['id']]); ?>" title="编辑"><i class="iconfont icon-edit"></i>编辑</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php echo $list; ?>
<script type="text/javascript">
Do('base', 'layer', function () {
    $('.isDel').isDel();
    $('.isLock').actUrl({msg:'锁定/解锁 ? 如锁定用户会同时锁定关联应用'})
})
</script></div>
</body>
</html>