<?php /*a:2:{s:65:"E:\gitee\upload\application\system\view\passport\login\index.html";i:1573814891;s:66:"E:\gitee\upload\application\system\view\passport\login\layout.html";i:1566106132;}*/ ?>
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
  <form id="form" action="<?php echo url('system/passport.login/index'); ?>">
    <input type="hidden" name="__token__" value="<?php echo htmlentities(app('request')->token()); ?>" />
    <div class="row fn-clear"><input datatype="m" class="input" type="text" name="login_id" placeholder="您的手机号" x-webkit-speech /></div>
    <div class="row fn-clear"><input datatype="*" class="input" type="password" name="login_password" placeholder="登录密码" autocomplete="off" /></div>
    <div class="row fn-clear captcha">
        <div class="fn-left"><input autocomplete="off" datatype="*" class="input" type="text" name="captcha" placeholder="验证码" /></div>
        <div class="fn-left"><img id="captcha"  src="<?php echo captcha_src(); ?>" alt="captcha" onclick="reimg()"/></div>
    </div>
    <div class="row"><button class="btn" type="submit">登 录</button></div>
  </form>
  <div class="bottom">
    <a href="<?php echo url('system/passport.login/getpassword'); ?>" class="button"><i class="iconfont icon-xiugaidenglumima"></i> 找回密码</a>
    <a href="<?php echo url('system/passport.login/reg'); ?>" class="button button-green"><i class="iconfont icon-add_icon"></i> 创建账户</a>
  </div>
</div>
<script type = "text/javascript" >
  Do('layer','form',function(){
    $("#form").Validform({
        btnSubmit:".btn",ajaxPost:true,tiptype:function(){},postonce:true,callback:function(data){
          if(data.code == 200){
              window.location.href = data.url;
          }else{
              layer.alert(data.message,{icon:5},function(index){
                layer.close(index);
                location.reload();
              });
          }}
    });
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