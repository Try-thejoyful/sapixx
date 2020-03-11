<?php /*a:2:{s:59:"E:\gitee\upload\application\fastshop\view\config\index.html";i:1569576027;s:53:"E:\gitee\upload\application\fastshop\view\layout.html";i:1559528887;}*/ ?>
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
<form id="form" action="<?php echo url('fastshop/config/index'); ?>">
<div class="titlebar">
    <div class="fn-fb"><i class="iconfont icon-line-chart_icon"></i>会员配置</div>
</div>
<table class="formtable">
    <tr><th>购买限制:</th><td>
        <select datatype="*" class="select w180" name="shop_types">
            <option value="0"<?php if($info['shop_types'] == 0): ?>selected<?php endif; ?>>任何人</option>
            <option value="1"<?php if($info['shop_types'] == 1): ?>selected<?php endif; ?>>仅会员</option>
        </select>
        <span class="gray">想要获得推荐奖励,必须自己先开通会员.</span>
    </td></tr>
    <tr><th>开通会员:</th><td>
        <input class="input" datatype="n" type="text" name="regvip_price" value="<?php echo htmlentities($info['regvip_price']); ?>" />(￥)
        <span class="gray">开通会员费用</span>
    </td></tr>
    <tr><th>直推返比:</th><td><input class="input" datatype="n" type="text" name="regvip_level1_ratio" value="<?php echo htmlentities($info['regvip_level1_ratio']); ?>" /> %</td></tr>
    <tr><th>间推返比:</th><td><input class="input" datatype="n" type="text" name="regvip_level2_ratio" value="<?php echo htmlentities($info['regvip_level2_ratio']); ?>" /> %</td></tr>
    <tr><th>提现手续费:</th><td>
        <input class="input" datatype="n" type="text" name="tax" value="<?php echo htmlentities($info['tax']); ?>" /> (%)
        <span class="gray">公式：【 实际提现金额 - 实际提现金额*手续费 】 </span>
    </td></tr>
</table>
<div class="titlebar">
    <div class="fn-fb"><i class="iconfont icon-line-chart_icon"></i>抢购奖励</div>
</div>
<table class="formtable">
    <tr><th>成交利润率:</th><td>
        <input class="input" datatype="n" type="text" name="profit" value="<?php echo htmlentities($info['profit']); ?>" /> (%)
        <span class="gray">单件商品成交利润率.<span class="fn-f12">公式:商品1000元,10%利润率【A1000=B1000+C1000 】(A1000*10%=100)+(B1000*10%=100) = 200元</span></span><br />
    </td></tr>
    <tr><th>购物金比例:</th><td>
        <input class="input" datatype="n" type="text" name="shopping" value="<?php echo htmlentities($info['shopping']); ?>" /> (%)
        <span class="gray">公式：【 禁止提现,只能用于闪商城消费 】 </span>
    </td></tr>
    <tr><th>奖励方式:</th><td>
        <select datatype="*" class="select w180" name="reward_types">
            <option value="0"<?php if($info['reward_types'] == 0): ?>selected<?php endif; ?>>成交奖励</option>
            <option value="1"<?php if($info['reward_types'] == 1): ?>selected<?php endif; ?>>利润奖励</option>
        </select>
        <span class="gray">您推荐新用户成交的奖励方式</span>
    </td></tr>
    <tr><th class="rules_1"><?php if($info['reward_types'] == 0): ?>推荐奖励<?php else: ?>奖励倍数<?php endif; ?>:</th><td>
        <input class="input" datatype="n" type="text" name="reward_nth" value="<?php echo htmlentities($info['reward_nth']); ?>" />
        <span class="gray rules_1text"><?php if($info['reward_types'] == 0): ?> (%)商品本身成交价的百分比奖励给推荐人 <?php else: ?> 公式（成交利润率 - 购物金比例 ÷ 奖励倍数）= (奖励金额 ÷ 奖励倍数)N次(最小1元)<?php endif; ?></span>
    </td></tr>
    <tr><th class="rules_2"><?php if($info['reward_types'] == 0): ?>间接奖励<?php else: ?>绩效奖励比例<?php endif; ?>:</th><td>
        <input class="input" datatype="n" type="text" name="reward_ratio" value="<?php echo htmlentities($info['reward_ratio']); ?>" /> (%)
        <span class="gray rules_2text"><?php if($info['reward_types'] == 0): ?>商品本身成交价的百分比奖励给推荐人<?php else: ?>商品本身成交价的百分比奖励给满足绩效规则的用户<?php endif; ?></span>
    </td></tr>
</table>
<table class="formtable rules <?php if($info['reward_types'] == 0): ?>fn-hide<?php endif; ?>" id="props">
<?php if(empty($info['rules'] )): ?>
<tr>
    <th>绩效奖励规则:</th>
    <td>
        <input class="input" type="text" name="num[]" value="" placeholder="人数"  />
        <input class="input" type="text" name="much[]" value="" placeholder="成绩"/>
        <input class="input" type="text" name="ratio[]" value="" placeholder="比例"/>(%)
        <span class="fn-cp" id="add"><i class="iconfont icon-add_icon"></i></span>
    </td>
</tr>
<?php else: foreach($info['rules'] as $key => $vo): ?>
    <tr>
        <th><?php if(!$key): ?>绩效奖励规则:<?php endif; ?></th>
        <td>
            <input class="input" type="text" name="num[]" value="<?php echo htmlentities($vo['num']); ?>" placeholder="人数" />
            <input class="input" type="text" name="much[]" value="<?php echo htmlentities($vo['much']); ?>" placeholder="成绩" />
            <input class="input" type="text" name="ratio[]" value="<?php echo htmlentities($vo['ratio']); ?>" placeholder="比例" />(%)
            <?php if(!$key): ?><span class="fn-cp" id="add"><i class="iconfont icon-add_icon"></i></span>
            <?php else: ?><span class="fn-cp" onclick="delProps(this)"><i class="iconfont icon-reduce_icon"></i></span><?php endif; ?>
        </td>
    </tr>
<?php endforeach; ?>
<?php endif; ?>
</table>
<table class="formtable">
    <tr class="rules <?php if($info['reward_types'] == 0): ?>fn-hide<?php endif; ?>">
        <th>平台奖励比例</th><td><input class="input" datatype="n" type="text" name="platform_ratio" value="<?php echo !empty($info['platform_ratio']) ? htmlentities($info['platform_ratio']) :  0; ?>" /> (%) <span class="gray">0不启用</span></td>
    </tr>
    <tr class="rules <?php if($info['reward_types'] == 0): ?>fn-hide<?php endif; ?>">
        <th>平台奖励条件</th><td>
            <input class="input" type="text" name="platform_amout" value="<?php echo !empty($info['platform_amout']) ? htmlentities($info['platform_amout']) :  0; ?>" placeholder="成绩"/>
            <span class="gray rules_2text"><?php if($info['reward_types'] == 0): ?>商品本身成交价的百分比奖励给推荐人<?php else: ?>商品本身成交价的百分比奖励给满足绩效规则的用户<?php endif; ?></span>
        </td>
    </tr>
    <tr>
        <th></th>
        <td>
            <input type="submit" value="确定" class="button submit" />
            <input type="reset" value="重置" class="button button-blank" />
        </td>
    </tr>
</table>
</form>
<script type="text/javascript">
Do('base', 'layer', 'form', function () {
    $('#form').isForm();
    //增加商品属性
    $('#add').click(function () {
        $("#props").append(
            "<tr><th></th><td>" +
            '<input class="input" type="text" name="num[]" placeholder="人数" /> ' +
            '<input class="input" type="text" name="much[]" placeholder="成绩"  /> ' +
            '<input class="input" type="text" name="ratio[]" placeholder="比例"  />(%)</div>' +
            ' <span class="fn-cp" onClick="delProps(this)"><i class="iconfont icon-reduce_icon"></i></span></td></tr>')
    })
    $("select[name='reward_types']").change(function () {
        var id = $(this).val();
        if(id == 1){
            $('.rules').show();
            $('.rules_1').text('奖励倍数:');
            $('.rules_2').text('绩效奖励比例:');
            $('.rules_1text').text('公式（成交利润率 - 购物金比例 ÷ 奖励倍数）= (奖励金额 ÷ 奖励倍数)N次(最小1元)');
            $('.rules_2text').text('商品本身成交价的百分比奖励给满足绩效规则的用户');
        }else{
            $('.rules').hide();
            $('.rules_1').text('推荐奖励:');
            $('.rules_2').text('间接奖励:');
            $('.rules_1text').text('(%)商品本身成交价的百分比奖励给推荐人');
            $('.rules_2text').text('商品本身成交价的百分比奖励给推荐人');
        }
    })
})
//删除属性
function delProps(dom) {
    $(dom).parents("tr").remove();
    $(dom).parent().remove();
}
</script></div>
</body>
</html>