<?php /*a:2:{s:58:"E:\gitee\upload\application\popupshop\view\fare\index.html";i:1571142896;s:54:"E:\gitee\upload\application\popupshop\view\layout.html";i:1571150140;}*/ ?>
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
<form id="form" action="<?php echo url('popupshop/fare/save'); ?>">
    <table class="formtable"> 
        <tr><th>初始重量(g):</th><td><input class="input" datatype="n" type="text" name="first_weight" value="<?php echo htmlentities($info['first_weight']); ?>" /> (g)</td></tr>        
        <tr><th>初始运费(￥):</th><td><input class="input" datatype="npot" type="text" name="first_price" value="<?php echo htmlentities($info['first_price']); ?>" /> 元</td></tr>
        <tr><th>每增加(g):</th><td><input class="input" datatype="n" type="text" name="second_weight" value="<?php echo htmlentities($info['second_weight']); ?>" /> (g)</td></tr>
        <tr><th>增加运费￥):</th><td><input class="input" datatype="npot" type="text" name="second_price" value="<?php echo htmlentities($info['second_price']); ?>" /> 元</td></tr>
        <tr><th></th><td class="button-group"><input type="submit" value="确定" class="button button-blue submit" /><input type="reset" value="重置" class="button button-blank"/></td></tr>
    </table>
</div>
</form>
<script type="text/javascript">
Do('base','layer','form',function(){
    $('#form').isForm();
})
</script></div>
</body>
</html>