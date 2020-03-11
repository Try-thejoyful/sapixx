<?php /*a:2:{s:57:"E:\gitee\upload\application\fastshop\view\user\agent.html";i:1575556452;s:53:"E:\gitee\upload\application\fastshop\view\layout.html";i:1559528887;}*/ ?>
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
<div id="actionbar">
    <div class="fn-right">
        <form id="form" action="<?php echo url('user/agent'); ?>" method="get">
            <input placeholder="请输入用户完整手机号" class="input w200" type="text" name="keyword" value="<?php echo htmlentities($keyword); ?>" /><input type="submit" value="搜索" class="button button-blue" />
        </form>
    </div>
    <div class="fn-left">
        <a href="javascript:;" url="<?php echo url('user/select'); ?>" class="button button-blue select"> <i class="iconfont icon-add_icon"></i>添加代理</a>
    </div>
</div>
<table class="table">
    <thead>
        <tr>
            <th class="w180">操作</th>
            <th class="w100">手机号</th>
            <th class="w60 fn-tac"></th>
            <th>微信昵称</th>
            <th class="w160 fn-tar">返利比例</th>
            <th class="w160">登录IP</th>
            <th class="w140">登录时间</th>
            <th class="w140">创建时间</th>
            <th class="w70 fn-tac">状态</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($list as $vo): ?>
        <tr>
            <td>
                <a class="button" href="<?php echo url('user/agentedit',['id'=>$vo['agent_id']]); ?>" title="编辑"><i class="iconfont icon-edit"></i>编辑</a>
                <a class="button isDel" url="<?php echo url('user/agentdelete',['id'=>$vo['agent_id']]); ?>" href="javascript:;" title="删除"><i class="iconfont icon-lajixiang"></i>删除</a>
            </td>
            <td><?php echo htmlentities($vo['phone_uid']); ?></td>
            <td><img src="<?php echo htmlentities($vo['face']); ?>" class="w40" /></td>
            <td><?php echo htmlentities($vo['nickname']); ?></td>
            <td class="fn-tar red"><?php echo htmlentities($vo['rebate']); ?> ‰</td>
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
    $(".select").win({reload:1});
})
</script></div>
</body>
</html>