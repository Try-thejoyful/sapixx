<?php /*a:2:{s:69:"E:\gitee\upload\application\system\view\admin\setting\wechat_pay.html";i:1570254279;s:57:"E:\gitee\upload\application\system\view\admin\layout.html";i:1557823365;}*/ ?>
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
    <span class="fn-fb">友情提示:</span><p class="gray">当前配置的支付接入仅是客户开通和服务费充值,客户开通的每个应用需要单独配置支付秘钥。</p>
</div>
<form id="form" action="<?php echo url('system/admin.setting/wechatPay'); ?>">
<table class="formtable"> 
        <tr><th>应用ID(app_id):</th><td><input class="input" datatype="*" type="text" name="app_id" value="<?php echo htmlentities($info['app_id']); ?>" /></td></tr>
        <tr><th>商户ID(mch_id):</th><td><input class="input" datatype="*" type="text" name="mch_id" value="<?php echo htmlentities($info['mch_id']); ?>" /></td></tr></tr>
        <tr><th>API密钥:</th><td><input class="input w400" datatype="*" type="text" name="key" value="<?php echo htmlentities($info['key']); ?>" /></td></tr></tr>
        <tr><th>支付证书:</th><td><input id="cert_path" readonly="readonly" class="cert input readonly w400" type="text" name="cert_path" value="<?php echo htmlentities($info['cert_path']); ?>" /></td></tr></tr>
        <tr><th>证书密钥:</th><td><input id="key_path" readonly="readonly" class="cert input readonly w400" type="text" name="key_path" value="<?php echo htmlentities($info['key_path']); ?>" /></td></tr></tr>
        <tr>
            <th></th>
            <td>
                <input type="submit" value="确定" class="button submit" />
                <input type="reset" value="重置" class="button button-blank"/>
            </td>
        </tr>
    </table>
</form>
<script type="text/javascript">
Do('base', 'layer', 'form', function () {
    $('#form').isForm();
    $('.cert').click(function(){
        var input = $(this).attr('id');
        var url ='<?php echo url("system/admin.common/cert"); ?>?input='+input;
        parent.layer.open({type: 2,area: ['400','300'],content: url,cancel: function (index, layero) {
            parent.layer.close(index);
        }});
    });
})
</script></div>
</body>
</html>