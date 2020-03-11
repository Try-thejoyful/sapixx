<?php /*a:2:{s:58:"E:\gitee\upload\application\popupshop\view\bank\index.html";i:1576217153;s:54:"E:\gitee\upload\application\popupshop\view\layout.html";i:1571150140;}*/ ?>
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
    <div class="fn-left"><i class="iconfont icon-text_icon"></i>客户收益</div>    
    <div class="fn-right">
        <a href="<?php echo url('bank/index',['types'=>0]); ?>" class="button<?php if($types == 0): ?> button-green<?php endif; ?>">最近交易</a>
        <a href="<?php echo url('bank/index',['types'=>1]); ?>" class="button<?php if($types == 1): ?> button-green<?php endif; ?>">收益排行</a>
        <a href="<?php echo url('bank/index',['types'=>2]); ?>" class="button<?php if($types == 2): ?> button-green<?php endif; ?>">余额排行</a>
        <a href="<?php echo url('bank/index',['types'=>3]); ?>" class="button<?php if($types == 3): ?> button-green<?php endif; ?>">锁定排行</a>
        <a href="<?php echo url('bank/index',['types'=>4]); ?>" class="button<?php if($types == 4): ?> button-green<?php endif; ?>">积分排行</a>
    </div>
</div>
<div class="cards">
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($income_money)); ?></div><div class="text">累计金额(包含成本价)</div></div>
    </div>
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($due_money)); ?></div><div class="text">应付金额</div></div>
    </div>
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($shop_money)); ?></div><div class="text">购物积分</div></div>
    </div>
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($lack_money)); ?></div><div class="text">锁定金额</div></div>
    </div>
</div>
<table class="pure-table">
    <thead>
        <tr>
            <th class="w80 fn-tac">#</th>
            <th class="w320 fn-tac">操作</th>
            <th class="w60">昵称</th>
            <th>昵称</th>
            <th class="w120 fn-tar">累计收益</th>
            <th class="w120 fn-tar">应付金额</th>
            <th class="w120 fn-tar">购物积分</th>
            <th class="w120 fn-tar">锁定金额</th>
            <th class="w160">更新日期</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($list as $vo): ?>
        <tr>
            <td class="fn-tac"><?php echo htmlentities($vo['id']); ?></td>
            <td class="fn-tac button-group"> 
                <a class="button button-green win" href="javascript:;" url="<?php echo url('system/passport.user/pyramid',['id'=>$vo['user_id']]); ?>" title="伞下"><i class="iconfont icon-iconset0280"></i>伞下</a>
                <a class="button button-red win"  href="javascript:;" url="<?php echo url('system/passport.user/level',['id'=>$vo['user_id']]); ?>" title="溯源"><i class="iconfont icon-lianjie"></i>溯源</a>
                <a class="button win" href="javascript:;" id="<?php echo htmlentities($vo['user_id']); ?>" url="<?php echo url('popupshop/bank/bill'); ?>" title="账单">
                    <i class="iconfont icon-wodedingdan2"></i>账单
                </a>
                <a class="button win" href="javascript:;" id="<?php echo htmlentities($vo['user_id']); ?>" url="<?php echo url('popupshop/bank/recharge'); ?>" title="充值">
                    <i class="iconfont icon-chuzhijine"></i>充/提
                </a>
            </td>
            <td><img src="<?php echo htmlentities($vo['user']['face']); ?>" class="w40" /></td>
            <td><a class="win" href="javascript:;" url="<?php echo url('system/passport.user/review',['uid' => $vo['user_id']]); ?>" title="预览"><?php echo htmlentities($vo['user']['nickname']); ?></a></td>
            <td class="fn-tar"><?php echo htmlentities(money($vo['income_money'])); ?></td>
            <td class="fn-tar"><?php echo htmlentities(money($vo['due_money'])); ?></td>
            <td class="fn-tar"><?php echo htmlentities(money($vo['shop_money'])); ?></td>
            <td class="fn-tar"><?php echo htmlentities(money($vo['lack_money'])); ?></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo['update_time'])? strtotime($vo['update_time']) : $vo['update_time'])); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<div class="page"><?php echo $list; ?></div>
<script type="text/javascript">
    Do('base', 'layer', function () {
        $('.win').win()
    })
</script></div>
</body>
</html>