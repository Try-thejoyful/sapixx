<?php /*a:2:{s:57:"E:\gitee\upload\application\fastshop\view\bank\index.html";i:1576217153;s:53:"E:\gitee\upload\application\fastshop\view\layout.html";i:1559528887;}*/ ?>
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
<div id="actionbar" class="fn-clear">
    <div class="fn-left">
        <a href="<?php echo url('bank/index',['types'=>0]); ?>" class="button<?php if($types == 0): ?> button-green<?php endif; ?>">最近交易</a>
        <a href="<?php echo url('bank/index',['types'=>1]); ?>" class="button<?php if($types == 1): ?> button-green<?php endif; ?>">收益排行</a>
        <a href="<?php echo url('bank/index',['types'=>2]); ?>" class="button<?php if($types == 2): ?> button-green<?php endif; ?>">余额排行</a>
        <a href="<?php echo url('bank/index',['types'=>3]); ?>" class="button<?php if($types == 3): ?> button-green<?php endif; ?>">锁定排行</a>
        <a href="<?php echo url('bank/index',['types'=>4]); ?>" class="button<?php if($types == 4): ?> button-green<?php endif; ?>">积分排行</a>
    </div>
    <div class="fn-right">
        <form id="form" action="<?php echo url('bank/index'); ?>" method="get">
            <input placeholder="请输入用户完整手机号" class="input w200" type="text" name="keyword" value="<?php echo htmlentities($keyword); ?>" />
            <input type="submit" value="搜索" class="button button-blue" />
        </form>
    </div>
</div>
<table class="pure-table">
    <thead>
        <tr>
            <th class="w80 fn-tac">#</th>
            <th class="w360 fn-tac">操作</th>
            <th>昵称</th>
            <th class="w120 fn-tar">累计收益</th>
            <th class="w120 fn-tar">帐号余额</th>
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
            <td class="fn-tac"> 
                <a class="button button-green win" href="javascript:;" url="<?php echo url('user/pyramid',['id'=>$vo['user_id']]); ?>" title="伞下"><i class="iconfont icon-iconset0280"></i>伞下</a>
                <a class="button button-red win"  href="javascript:;" url="<?php echo url('system/passport.user/level',['id'=>$vo['user_id']]); ?>" title="溯源"><i class="iconfont icon-lianjie"></i>溯源</a>
                <a class="button win" href="javascript:;" id="<?php echo htmlentities($vo['user_id']); ?>" url="<?php echo url('fastshop/bank/logs'); ?>" title="账单">
                    <i class="iconfont icon-wodedingdan2"></i>账单
                </a>
                <a class="button win" href="javascript:;" id="<?php echo htmlentities($vo['user_id']); ?>" url="<?php echo url('fastshop/bank/recharge'); ?>" title="充值">
                    <i class="iconfont icon-chuzhijine"></i>充/提
                </a>
            </td>
            <td><a class="win" href="javascript:;" url="<?php echo url('system/passport.user/review',['uid' => $vo['user_id']]); ?>" title="预览"><?php echo htmlentities($vo['nickname']); ?></a></td>
            <td class="fn-tar"><?php echo htmlentities(money($vo['income_money']/100)); ?></td>
            <td class="fn-tar"><?php echo htmlentities(money($vo['money']/100)); ?></td>
            <td class="fn-tar"><?php echo htmlentities(money($vo['due_money']/100)); ?></td>
            <td class="fn-tar"><?php echo htmlentities(money($vo['shop_money']/100)); ?></td>
            <td class="fn-tar"><?php echo htmlentities(money($vo['lack_money']/100)); ?></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo->update_time)? strtotime($vo->update_time) : $vo->update_time)); ?></td>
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