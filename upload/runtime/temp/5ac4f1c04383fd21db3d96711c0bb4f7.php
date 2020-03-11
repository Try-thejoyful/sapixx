<?php /*a:2:{s:59:"E:\gitee\upload\application\fastshop\view\manage\index.html";i:1552209581;s:53:"E:\gitee\upload\application\fastshop\view\layout.html";i:1559528887;}*/ ?>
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
    <div class="fn-left">
        <form id="form" action="<?php echo url('bank/counts'); ?>" method="get">
            <input placeholder="开始日期" class="input ui-time" type="text" readonly="readonly" name="starttime" value="<?php if($starttime): ?><?php echo htmlentities(date("Y-m-d H:i:s",!is_numeric($starttime)? strtotime($starttime) : $starttime)); ?><?php endif; ?>" /> 至 
            <input placeholder="结束日期" class="input ui-time" type="text" readonly="readonly" name="endtime" value="<?php if($endtime): ?><?php echo htmlentities(date("Y-m-d H:i:s",!is_numeric($endtime)? strtotime($endtime) : $endtime)); ?><?php endif; ?>" />
            <input type="submit" value="搜索" class="button button-blue" />
        </form>
    </div>
</div>
<div class="titlebar"><i class="iconfont icon-cart"></i>商城订单</div>
<div class="counts">
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-text_icon"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities($shopping); ?></div>
            <div class="text">订单数(单)</div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-lingcunwei"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities($shoppingexpress); ?></div>
            <div class="text">已发货(单)</div>
        </div>
    </div>
</div>
<div class="titlebar"><i class="iconfont icon-discount"></i>活动订单</div>
<div class="counts">
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-text_icon"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities($order); ?></div>
            <div class="text">订单数(单)</div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-lingcunwei"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities($express); ?></div>
            <div class="text">已发货(单)</div>
        </div>
    </div>
</div>
<div class="titlebar"><i class="iconfont icon-license"></i>委托交易</div>
<div class="counts">
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-zhuanzhang"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities($entrust); ?></div>
            <div class="text">成交中(个)</div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-chongzhi"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities($entrust_rebate); ?></div>
            <div class="text">已成交(个)</div>
        </div>
    </div>
</div>
<div class="titlebar"><i class="iconfont icon-my_icon"></i>用户统计</div>
<div class="counts">
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-text_icon"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities($countuser); ?></div>
            <div class="text">用户总数(单)</div>
        </div>
    </div>
    <div class="box">
        <div class="fn-left">
            <i class="iconfont icon-text_icon"></i>
        </div>
        <div class="fn-right fn-tar">
            <div class="num"><?php echo htmlentities($agent); ?></div>
            <div class="text">代理用户(单)</div>
        </div>
    </div>
</div>
<style type="text/css">
    .counts{display: flex;}
    .counts .box{flex: 1;background: #efefef;margin: 10px;padding: 20px;color: #333;border-left:2px solid #2d8cf0;}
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