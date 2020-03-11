<?php /*a:2:{s:58:"E:\gitee\upload\application\fastshop\view\bank\counts.html";i:1567393384;s:53:"E:\gitee\upload\application\fastshop\view\layout.html";i:1559528887;}*/ ?>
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
<div class="titlebar">
    <div class="fn-fb"><i class="iconfont icon-line-chart_icon"></i>营业额与订单数</div>
</div>
<div id="actionbar">
    <div class="fn-left">
        <form id="form" action="<?php echo url('bank/counts'); ?>" method="get">
            <input placeholder="开始日期" class="input ui-time" type="text" readonly="readonly" name="starttime" value="<?php if($starttime): ?><?php echo htmlentities(date("Y-m-d H:i:s",!is_numeric($starttime)? strtotime($starttime) : $starttime)); ?><?php endif; ?>" /> 至 
            <input placeholder="结束日期" class="input ui-time" type="text" readonly="readonly" name="endtime" value="<?php if($endtime): ?><?php echo htmlentities(date("Y-m-d H:i:s",!is_numeric($endtime)? strtotime($endtime) : $endtime)); ?><?php endif; ?>" />
            <input type="submit" value="搜索" class="button button-blue" />
        </form>
    </div>
</div>
<div class="titlebar fn-clear">
    <div class="fn-fb fn-left"><i class="iconfont icon-navlist"></i>订单数据</div>
</div>
<div class="counts">
    <div class="box">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities(money($bank)); ?></div>
            <div class="text">微信支付(元)</div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left"><i class="iconfont icon-chuzhijine"></i></div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities(money($point)); ?></div>
            <div class="text">积分额(积分)</div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left"><i class="iconfont icon-wodedingdan2"></i></div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities($order_wechat); ?></div>
            <div class="text">微信支付(单)</div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left"><i class="iconfont icon-wodedingdan2"></i></div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities($order_point); ?></div>
            <div class="text">积分支付(单)</div>
        </div>
    </div>
</div>
<div class="titlebar fn-clear">
    <div class="fn-fb fn-left"><i class="iconfont icon-navlist"></i>委托数据</div>
</div>
<div class="counts">
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-wodedingdan2"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities($entrust); ?></div>
            <div class="text">委托中(个)</div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-wodedingdan2"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities($entrust_rebate); ?></div>
            <div class="text">已成交(个)</div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities(money($entrust_money/100)); ?></div>
            <div class="text">成交金额</div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-wodedingdan2"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities($entrust_diy); ?></div>
            <div class="text">已回购(个)</div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities(money($entrust_diy_money/100)); ?></div>
            <div class="text">回购金额</div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities(money($bonus_money/100)); ?></div>
            <div class="text">分账金额<br /><span class="gray fn-f12">不包含代理(仅参数)</span></div>
        </div>
    </div>
</div>
<div class="titlebar fn-clear">
    <div class="fn-fb fn-left"><i class="iconfont icon-navlist"></i>客户收益统计</div>
</div>
<div class="counts">
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-chongzhi"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities(money($due_money/100)); ?></div>
            <div class="text">应付(积分)<span class="fn-f12 gray">[不包含已提现和已购买商品]</span></div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-chongzhi"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities(money($shop_money/100)); ?></div>
            <div class="text">购物(积分)<span class="fn-f12 gray">[不包含已购物]</span></div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-chongzhi"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities(money($lack_money/100)); ?></div>
            <div class="text">提现中(积分)</div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-chongzhi"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities(money($alllack_money/100)); ?></div>
            <div class="text">已提现(积分)</div>
        </div>
    </div>
</div>
<style type="text/css">
    .counts{display: flex;}
    .counts .box{flex: 1;background: #efefef;margin: 10px;padding: 20px;color: #333}
    .counts .box:first-child{margin-left: 0px;}
    .counts .box:last-child{margin-right: 0px;}
    .counts .box .iconfont{font-size:40px;}
    .counts .box .num{font-size:25px;}
    .counts .box .text{font-size:14px;}
</style>
<script type="text/javascript">
    Do('base','layer','form','date', function () {
        $('#form').isForm({types:1});
    })
</script></div>
</body>
</html>