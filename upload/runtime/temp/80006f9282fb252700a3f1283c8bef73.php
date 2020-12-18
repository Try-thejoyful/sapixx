<?php /*a:2:{s:66:"E:\gitee\upload\application\system\view\admin\setting\ali_sms.html";i:1587458982;s:57:"E:\gitee\upload\application\system\view\admin\layout.html";i:1586250815;}*/ ?>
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
    <p class="gray">1、接口使用阿里云短信接口,网址:<a href="https://www.aliyun.com/product/sms" target="_blank" class="gray">https://www.aliyun.com/product/sms</a>
    <br /> 2、创建阿里云接口AccessKeyId和AccessKeySecret,网址:<a href="https://ak-console.aliyun.com" target="_blank" class="gray">https://ak-console.aliyun.com</a>
    <br /> 3、短信只支持 CODE 一个变量</p>
</div>
<form id="form" action="<?php echo url("","",true,false);?>">
    <table class="formtable">
        <tr>
            <th>AccessKeyId:</th>
            <td><input class="input w300" datatype="*" type="text" name="aes_key" value="<?php echo !empty($info['aes_key']) ? htmlentities($info['aes_key']) : ''; ?>"/></td>
        </tr>
        <tr>
            <th>AccessKeySecret:</th>
            <td><input class="input w300" datatype="*" type="text" name="secret" value="<?php echo !empty($info['secret']) ? htmlentities($info['secret']) : ''; ?>"/></td>
        </tr>
        <tr>
            <th>短信模板ID:</th>
            <td>
                <input class="input w150" datatype="*" type="text" name="tpl_id" value="<?php echo !empty($info['tpl_id']) ? htmlentities($info['tpl_id']) : ''; ?>"/>
                <span class="gray">短信只支持 ${code}和${product}两个变量</span>
            </td>
        </tr>
        <tr>
            <th>短信签名:</th>
            <td><input class="input w150" datatype="*" type="text" name="sign_name" value="<?php echo !empty($info['sign_name']) ? htmlentities($info['sign_name']) : ''; ?>"/></td>
        </tr>
        <tr>
            <th>价格/条:</th>
            <td><input class="input w150" datatype="*" type="text" name="price" value="<?php echo !empty($info['price']) ? htmlentities($info['price']) :  0; ?>"/> <span class="gray">开通应用的客户发送短信价格</span></td>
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