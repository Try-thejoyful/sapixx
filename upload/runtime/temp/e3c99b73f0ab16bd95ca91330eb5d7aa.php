<?php /*a:2:{s:63:"E:\gitee\upload\application\system\view\passport\login\reg.html";i:1573814887;s:66:"E:\gitee\upload\application\system\view\passport\login\layout.html";i:1566106132;}*/ ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?php echo htmlentities($web['name']); ?> - <?php echo htmlentities($web['title']); ?></title>
<meta name="keywords" content=<?php echo htmlentities($web['keywords']); ?>"/>
<meta name="description" content="<?php echo htmlentities($web['description']); ?>" /> 
<meta name="renderer" content="webkit">
<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=0.5, maximum-scale=2.0, user-scalable=yes">
<link rel="stylesheet" type="text/css" href="/common/base/base.css" /><link rel="stylesheet" type="text/css" href="/common/base/ui.css" /><link rel="stylesheet" type="text/css" href="/common/base/iconfont.css" /><link rel="stylesheet" type="text/css" href="/common/manage/login.css" /><script type="text/javascript" src="/common/js/do.js"></script><script type="text/javascript" src="/common/js/package.js"></script><script type="text/javascript" src="/common/admin/common.js"></script>
</head>
<body>

<div class="login_wrap">
    <div class="title"><a href="//<?php echo htmlentities($web['url']); ?>"><img src="/common/manage/managerlogo.png" /></a></div>
    <form id="form" action="<?php echo url('system/passport.Login/reg'); ?>">
        <input type="hidden" name="__token__" value="<?php echo htmlentities(app('request')->token()); ?>" />
        <div class="row fn-clear"><input autocomplete="off"  datatype="*" class="input" type="txt" name="username" placeholder="昵称" /></div>
        <div class="row fn-clear">
            <input autocomplete="off" datatype="m" class="input w200 fn-left" type="text" id="regphone_id" name="phone_id" placeholder="手机号" x-webkit-speech />
            <button id="reg_code" type="button" class="button fn-right fn-cp">获取验证码</button>
        </div>
        <div class="row fn-clear"><input autocomplete="off" datatype="*" class="input" type="txt" name="sms_code" placeholder="验证码" /></div>
        <div class="row fn-clear"><input autocomplete="off" datatype="*" class="input" type="password" name="login_password" placeholder="密码" autocomplete="off" /></div>
        <div class="row fn-clear captcha">
            <div class="fn-left"><input autocomplete="off" datatype="*" class="input" type="text" name="captcha" placeholder="验证码" /></div>
            <div class="fn-left"><img id="captcha"  src="<?php echo captcha_src(); ?>" alt="captcha" onclick="reimg()"/></div>
        </div>
        <div class="row"><button class="btn" type="submit">注册</button></div>
    </form>
    <div class="bottom">
        <a href="<?php echo url('system/passport.Login/index'); ?>" class="button button-violet"><i class="iconfont icon-xiugaidenglumima"></i> 返回登录</a>
        <a href="<?php echo url('system/passport.Login/getpassword'); ?>" class="button"><i class="iconfont icon-security"></i> 找回密码</a>
    </div>
</div>
<script type="text/javascript">
Do.add('common',{path:'/common/manage/common.js'});
Do('layer','form','common',function(){
    $("#form").Validform({
        btnSubmit:".btn",ajaxPost:true,tiptype:function(){},postonce:true,callback:function(data){
        if(data.code == 200){
            layer.alert(data.message,{icon:1},function(index){
                layer.close(index);
                window.location.href = data.url;
            });
        }else{
            layer.alert(data.message,{icon:5}
        );
        }}
    });
    /*获取验证码*/
    var sms_api = "<?php echo url('system/passport.login/getRegSms'); ?>";
    $("#reg_code").click([sms_api],function(){
        wechat_getsms($('#regphone_id').val(),sms_api,this);
    })
})
//刷新验证码
function reimg(){
var img = document.getElementById("captcha");
img.src = "<?php echo captcha_src(); ?>?rnd=" + Math.random();
}
</script>
<div class="footer">© <?php echo date('Y'); ?> <?php echo htmlentities($web['name']); ?> <a href="http://www.miibeian.gov.cn" target="_blank"><?php echo htmlentities($web['icp']); ?></a></div>
</body>
</html>