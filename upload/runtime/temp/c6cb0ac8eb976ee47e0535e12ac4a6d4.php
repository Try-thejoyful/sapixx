<?php /*a:2:{s:63:"E:\gitee\upload\application\popupshop\view\bank\statistics.html";i:1577960002;s:54:"E:\gitee\upload\application\popupshop\view\layout.html";i:1571150140;}*/ ?>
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
    <div class="fn-fb fn-left"><i class="iconfont icon-text_icon"></i>订单统计</div>
    <div class="fn-right">
        <form id="form" action="<?php echo url('bank/statistics'); ?>" method="get">
            <input placeholder="开始日期" class="input ui-time" type="text" readonly="readonly" name="starttime" value="<?php if($starttime): ?><?php echo htmlentities(date("Y-m-d H:i:s",!is_numeric($starttime)? strtotime($starttime) : $starttime)); ?><?php endif; ?>" /> 至
            <input placeholder="结束日期" class="input ui-time" type="text" readonly="readonly" name="endtime" value="<?php if($endtime): ?><?php echo htmlentities(date("Y-m-d H:i:s",!is_numeric($endtime)? strtotime($endtime) : $endtime)); ?><?php endif; ?>" />
            <input type="submit" value="搜索" class="button button-blue" />
        </form>
    </div>
</div>
<div class="titlebar fn-clear">
    <div class="fn-left"><i class="iconfont icon-discount"></i>寄卖商品<span class="gray">(用户活动商品不含提货商品)</span></div>
</div>
<div class="cards">
    <div class="card blue">
        <div class="fn-left"><i class="iconfont icon-wodedingdan2"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($sale_count); ?></div><div class="text">活动产品<span class="gray fn-f12">(包含平台产品)</span></div></div>
    </div>
    <div class="card blue">
        <div class="fn-left"><i class="iconfont icon-wodedingdan2"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($sale_pay_count); ?></div><div class="text">已成交</div></div>
    </div>
    <div class="card blue">
        <div class="fn-left"><i class="iconfont icon-wodedingdan2"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($sale_pay_no_count); ?></div><div class="text">未成交</div></div>
    </div>
    <div class="card yellow">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($sale_pay)); ?></div><div class="text">已成交价</div></div>
    </div>
</div>
<div class="titlebar fn-clear">
    <div class="fn-left"><i class="iconfont icon-discount"></i>用户商品<span class="gray">(包含未上架的商品,不包含提货商品)</span></div>
</div>
<div class="cards">
    <div class="card blue">
        <div class="fn-left"><i class="iconfont icon-wodedingdan2"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($user_count); ?></div><div class="text">用户商品</div></div>
    </div>
    <div class="card blue">
        <div class="fn-left"><i class="iconfont icon-wodedingdan2"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($user_pay_count); ?></div><div class="text">已成交</div></div>
    </div>
    <div class="card blue">
        <div class="fn-left"><i class="iconfont icon-wodedingdan2"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($user_pay_no_count); ?></div><div class="text">未成交</div></div>
    </div>
    <div class="card yellow">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($user_money)); ?></div><div class="text">成交收益</div></div>
    </div>
</div>
<div class="titlebar fn-clear">
    <div class="fn-left"><i class="iconfont icon-discount"></i>寄卖订单</div>
</div>
<div class="cards">
<div class="card">
    <div class="fn-left"><i class="iconfont icon-wodedingdan2"></i></div>
    <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($event_count); ?></div><div class="text">活动订单</div></div>
</div>
<div class="card">
    <div class="fn-left"><i class="iconfont icon-wodedingdan2"></i></div>
    <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($event_no_express); ?></div><div class="text">待发货</div></div>
</div>
<div class="card">
    <div class="fn-left"><i class="iconfont icon-wodedingdan2"></i></div>
    <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($event_express); ?></div><div class="text">已发货</div></div>
</div>
<div class="card yellow">
    <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
    <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($event_payment)); ?></div><div class="text">付款金额</div></div>
</div>
</div>
<div class="titlebar fn-clear">
    <div class="fn-left"><i class="iconfont icon-store_icon"></i>商城订单</div>
</div>
<div class="cards">
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-wodedingdan2"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($shop_count); ?></div><div class="text">总订单</div></div>
    </div>
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-wodedingdan2"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($shop_no_express); ?></div><div class="text">待发货</div></div>
    </div>
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-wodedingdan2"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($shop_express); ?></div><div class="text">已发货</div></div>
    </div>
    <div class="card yellow">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($shop_payment)); ?></div><div class="text">付款金额</div></div>
    </div>
</div>


<script type="text/javascript">
Do('base', 'layer','form','date', function () {
    $('#form').isForm({types:1});
})
</script></div>
</body>
</html>