<?php /*a:2:{s:57:"E:\gitee\upload\application\popupshop\view\bank\bill.html";i:1575558299;s:54:"E:\gitee\upload\application\popupshop\view\layout.html";i:1571150140;}*/ ?>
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
<div class="titlebar">
    <div class="fn-left"><i class="iconfont icon-text_icon"></i>财务流水</div>    
    <div class="fn-right">
        <form id="form" action="<?php echo url('bank/logs'); ?>" method="get">
            <input type="hidden" name="input" value="<?php echo htmlentities($input); ?>">
            <input placeholder="开始日期" class="input ui-time" type="text" readonly="readonly" name="starttime" value="<?php if($starttime): ?><?php echo htmlentities(date("Y-m-d H:i:s",!is_numeric($starttime)? strtotime($starttime) : $starttime)); ?><?php endif; ?>" /> 至 
            <input placeholder="结束日期" class="input ui-time" type="text" readonly="readonly" name="endtime" value="<?php if($endtime): ?><?php echo htmlentities(date("Y-m-d H:i:s",!is_numeric($endtime)? strtotime($endtime) : $endtime)); ?><?php endif; ?>" />
            <input type="submit" value="搜索" class="button button-blue" />
        </form>
    </div>
</div>
<div class="cards">
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($count); ?></div><div class="text">数量</div></div>
    </div>
    <div class="card yellow">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($money)); ?></div><div class="text">金额</div></div>
    </div>
</div>
<table class="table">
    <thead>
        <tr>
            <th class="w60 fn-tac"></th>
            <th class="w120">所属用户</th>
            <th class="w60 fn-tac"></th>
            <th class="w120">来自用户</th>
            <th class="w160">更新时间</th>
            <th class="w100"><i class="iconfont icon-renminbi1688"></i>金额</th>
            <th class="w220">单号</th>
            <th>内容</th> 
        </tr>
    </thead>
    <tbody>
        <?php foreach($list as $vo): ?>
        <tr>
            <td class="fn-tac"><img src="<?php echo htmlentities($vo['user']['face']); ?>" class="w40" /></td>
            <td><a href="javascript:;" url="<?php echo url('system/passport.user/review',['uid' => $vo['user']['id']]); ?>" class="review"><?php echo htmlentities($vo['user']['nickname']); ?></a></td>
            <td class="fn-tac"><img src="<?php echo htmlentities($vo['formuser']['face']); ?>" class="w40" /></td>
            <td><a href="javascript:;" url="<?php echo url('system/passport.user/review',['uid' => $vo['formuser']['id']]); ?>" class="review"><?php echo htmlentities($vo['formuser']['nickname']); ?></a></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo->update_time)? strtotime($vo->update_time) : $vo->update_time)); ?></td>
            <td><i class="iconfont icon-renminbi1688"></i><span class="<?php if($vo['money'] > 0): ?>red<?php else: ?>green<?php endif; ?>"><?php echo htmlentities(money($vo['money'])); ?></span></td>
            <td><?php echo htmlentities($vo['order_no']); ?></td>
            <td><?php echo htmlentities($vo['message']); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<div class="page"><?php echo $list; ?></div>
<script type="text/javascript">
Do('base', 'layer','form','date', function () {
    $('#form').isForm({types:1});
    $('.review').win()
})
</script></div>
</body>
</html>