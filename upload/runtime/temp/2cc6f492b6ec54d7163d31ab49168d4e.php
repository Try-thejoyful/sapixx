<?php /*a:2:{s:62:"E:\gitee\upload\application\popupshop\view\bank\bankcount.html";i:1576217153;s:54:"E:\gitee\upload\application\popupshop\view\layout.html";i:1571150140;}*/ ?>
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
<div class="titlebar fn-clear">
    <div class="fn-fb fn-left"><i class="iconfont icon-chuzhijine"></i>账户统计</div>
</div>
<div class="cards">
    <div class="card red">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($income_money); ?></div><div class="text">流水</div></div>
    </div>
    <div class="card red">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($due_money); ?></div><div class="text">应付款</div></div>
    </div>
    <div class="card red">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($shop_money); ?></div><div class="text">购物积分</div></div>
    </div>
    <div class="card red">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($lack_money)); ?></div><div class="text">待结算</div></div>
    </div>
</div>
<div class="titlebar">
    <div class="fn-left"><i class="iconfont icon-text_icon"></i>财务统计</div>
    <div class="fn-right">
        <form id="form" action="<?php echo url('bank/bankcount'); ?>" method="get">
            <input placeholder="开始日期" class="input ui-time" type="text" readonly="readonly" name="starttime" value="<?php if($starttime): ?><?php echo htmlentities(date("Y-m-d H:i:s",!is_numeric($starttime)? strtotime($starttime) : $starttime)); ?><?php endif; ?>" /> 至
            <input placeholder="结束日期" class="input ui-time" type="text" readonly="readonly" name="endtime" value="<?php if($endtime): ?><?php echo htmlentities(date("Y-m-d H:i:s",!is_numeric($endtime)? strtotime($endtime) : $endtime)); ?><?php endif; ?>" />
            <input type="submit" value="搜索" class="button button-blue" />
        </form>
    </div>
</div>
<div class="cards">
    <div class="card">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($transaction_money); ?></div><div class="text"><span class="gray fn-f12">交易流水,没参考价值</span> 日志流水</div></div>
    </div>
    <div class="card">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($apply_money); ?></div><div class="text">提现待结算</div></div>
    </div>
    <div class="card">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($apply_pass_money); ?></div><div class="text">提现已结算</div></div>
    </div>
</div>
<div class="titlebar fn-clear">
    <div class="fn-left"><i class="iconfont icon-discount"></i>利润计算<span class="gray">(仅参考,请根据实际物流账单计算)</span></div>
</div>
<div class="cards">
    <div class="card yellow">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($user_money); ?></div><div class="text"><span class="gray fn-f12">购买的价,非用户寄卖价</span> 寄卖未成交</div></div>
    </div>
    <div class="card">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($cost); ?></div><div class="text">商品成本</div></div>
    </div>
    <div class="card">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($fees); ?></div><div class="text">服务费</div></div>
    </div>
    <div class="card">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($tax); ?></div><div class="text">平台费</div></div>
    </div>
</div>
<script type="text/javascript">
Do('base', 'layer','form','date', function () {
    $('#form').isForm({types:1});
})
</script></div>
</body>
</html>