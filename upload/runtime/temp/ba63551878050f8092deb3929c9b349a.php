<?php /*a:2:{s:60:"E:\gitee\upload\application\popupshop\view\config\index.html";i:1574411820;s:54:"E:\gitee\upload\application\popupshop\view\layout.html";i:1571150140;}*/ ?>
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
<form id="form" action="<?php echo url('popupshop/config/index'); ?>">
<div class="titlebar"><i class="iconfont icon-line-chart_icon"></i>会员配置</div>
<table class="formtable">
    <tr><th>提现方式:</th><td>
        <select datatype="*" class="select w180" name="is_wechat_touser">
            <option value="0"<?php if($info['is_wechat_touser'] == 0): ?> selected<?php endif; ?>>转账到卡号</option>
            <option value="1"<?php if($info['is_wechat_touser'] == 1): ?> selected<?php endif; ?>>付款到零钱</option>
        </select>
        <span class="gray">是否允许使用您的帐号余额来支付</span>
    </td></tr>
    <tr><th>提现手续费:</th><td>
        <input class="input" datatype="n" type="text" name="tax" value="<?php echo htmlentities($info['tax']); ?>" /> (%)
        <span class="gray">公式：【 实际提现金额 - 实际提现金额*手续费 】 </span>
    </td></tr>
    <tr><th>交易服务费:</th><td>
        <input class="input" datatype="n" type="text" name="profit" value="<?php echo htmlentities($info['profit']); ?>" /> (%)
        <span class="gray">单件商品成交利润率.<span class="fn-f12">商品成交价-商品成本价-交易服务费=利润</span></span><br />
    </td></tr>
</table>
<div class="titlebar"><i class="iconfont icon-money_icon"></i>提现规则</div>
<table class="formtable">
    <tr><th>提现周期(天):</th><td>
        <input class="input" datatype="n" type="text" name="cycle" value="<?php echo htmlentities($info['cycle']); ?>" /> 天
        <span class="gray">每一次申请提现到账间隔天数</span>
    </td></tr>
    <tr><th>提现限额(元):</th><td>
        <input class="input" datatype="n" type="text" name="lack_cash" value="<?php echo htmlentities($info['lack_cash']); ?>" />(￥)
        <span class="gray">应付金额最少多少钱的时候才允许提现</span>
    </td></tr>
    <tr><th>限制委托(天)</th><td>
        <input class="input" datatype="n" type="text" name="lock_sale_day" value="<?php echo htmlentities($info['lock_sale_day']); ?>" />
        <span class="gray">新委托寄卖的商品,如到期未寄卖成功,将会自动转换为下架发货商品</span>
    </td></tr>
</table>
<div class="titlebar"><i class="iconfont icon-weixinzhifu"></i>购买规则</div>
<table class="formtable"> 
    <tr><th>推荐绩效(人):</th><td>
        <input class="input" datatype="n" type="text" name="num_referee_people" value="<?php echo htmlentities($info['num_referee_people']); ?>" />
        <span class="gray">每推荐N个人允许抢购(人数/N=单),0不限制</span>
    </td></tr>
    <tr><th></th>
    <td>
        <input type="submit" value="确定" class="button button-blue submit" />
        <input type="reset" value="重置" class="button button-blank" />
    </td>
    </tr>
</table>
</form>
<script type="text/javascript">
Do('base', 'layer', 'form', function () {
    $('#form').isForm();
})
</script></div>
</body>
</html>