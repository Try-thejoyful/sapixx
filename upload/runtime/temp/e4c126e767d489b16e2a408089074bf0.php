<?php /*a:2:{s:66:"E:\gitee\upload\application\system\view\admin\setting\ali_api.html";i:1572527635;s:57:"E:\gitee\upload\application\system\view\admin\layout.html";i:1557823365;}*/ ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="renderer" content="webkit">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<title><?php echo htmlentities($web['name']); ?> - <?php echo htmlentities($web['title']); ?></title>
<link rel="stylesheet" type="text/css" href="/common/base/base.css" /><link rel="stylesheet" type="text/css" href="/common/admin/style.css" /><script type="text/javascript" src="/common/js/do.js"></script><script type="text/javascript" src="/common/js/package.js"></script><script type="text/javascript" src="/common/admin/common.js"></script>
<script src="/common/base/iconfont.js"></script>
</head>
<body>
<div id="infobar">
    <ul><li><a href="javascript:;"><i class="iconfont icon-home_icon"></i><?php echo htmlentities($web['name']); ?></a></li><?php if(isset($pathMaps)): foreach($pathMaps as $vo): ?><li><a href="<?php echo htmlentities($vo['url']); ?>"> > <?php echo htmlentities($vo['name']); ?> </a></li><?php endforeach; ?><?php endif; ?></ul>
</div>
<div id="wrapper">

<div class="tipbox tipbox-message">
    <span class="fn-fb">友情提示:</span>
    <p class="gray">
        1、本平台很多服务接口都是用的阿里云市场的接口,</a><br /> 
        2、打开阿里云市场官网:<a href="https://market.aliyun.com/products" target="_blank" class="gray">https://market.aliyun.com/products</a> 申请开通自己的服务<br />
        3、例如Gps定位服务、Ip定位等服务,开发者自己开发的应用请查看官网<a href="https://www.sapixx.com" target="_blank" class="gray">https://www.sapixx.com</a>的开放帮助</a>
    </p>
</div>
<form id="form" action="<?php echo url("","",true,false);?>">
    <table class="formtable">
        <tr>
            <th>APPCODE:</th>
            <td><input class="input w300" datatype="*" type="text" name="appcode" value="<?php echo htmlentities($info['appcode']); ?>" /></td>
        </tr>
        <tr>
            <th>价格/次:</th>
            <td><input class="input w300" datatype="*" type="text" name="price" value="<?php echo !empty($info['price']) ? htmlentities($info['price']) :  0; ?>"/></td>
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
    })
</script></div>
</body>
</html>