<?php /*a:2:{s:76:"E:\gitee\upload\application\system\view\admin\setting\wechat_open_login.html";i:1578727035;s:57:"E:\gitee\upload\application\system\view\admin\layout.html";i:1557823365;}*/ ?>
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
    1、请打开微信开放平台置查看接口信息,网址:<a href="https://open.weixin.qq.com" target="_blank">https://open.weixin.qq.com</a><br /> 
    2、微信开放平台->网站应用->创建网站应用 审核通过后获取开发者ID(AppID)和开发者密码(AppSecret)<br /> 
    3、授权回调域名填写 (域名：<span class="red"><?php echo htmlentities(app('request')->host()); ?>/system</span>)
    </p>
</div>
<form id="form" action="<?php echo url("","",true,false);?>">
    <table class="formtable">
        <tr><th>授权回调域:</th><td><?php echo htmlentities(app('request')->host()); ?>/system</td></tr>
        <tr>
            <th>AppID:</th>
            <td><input class="input" datatype="*" type="text" name="app_id" value="<?php echo htmlentities($info['app_id']); ?>" /></td>
        </tr>
        <tr>
            <th>AppSecret:</th>
            <td><input class="input w400" datatype="*" type="text" name="secret" value="<?php echo htmlentities($info['secret']); ?>" /></td>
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
        $('.token').click(function(){
            var key = randomWord(32,32,32)
            $('#token').val(key)
        })
        $('.aes_key').click(function(){
            var key = randomWord(43,43,43)
            $('#aes_key').val(key)
        })
    })
    </script></div>
</body>
</html>