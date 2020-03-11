<?php /*a:2:{s:55:"E:\gitee\upload\application\system\view\home\index.html";i:1583910601;s:56:"E:\gitee\upload\application\system\view\home\layout.html";i:1583910576;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="renderer" content="webkit">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="Cache-Control" content="no-siteapp"/>
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">   
    <title><?php echo !empty($web['name']) ? htmlentities($web['name']) : 'SAPI++微信服务SaaS框架'; ?> - <?php echo htmlentities($web['title']); ?></title>
    <meta name="description" content="<?php echo htmlentities($web['description']); ?>"/>
    <meta name="keywords" content="<?php echo htmlentities($web['keywords']); ?>"/>
    <script src="/common/base/iconfont.js"></script>
    <link rel="stylesheet" type="text/css" href="/common/base/base.css" /><link rel="stylesheet" type="text/css" href="/common/base/iconfont.css" /><link rel="stylesheet" type="text/css" href="/common/home/style.css" /><script type="text/javascript" src="/common/js/do.js"></script><script type="text/javascript" src="/common/js/package.js"></script>
</head>
<body>     
<div id="header">
    <div class="wrap auto row">
        <div class="col-s20 col-m40 plr">
            <div class="logo"><a href="/"><img src="<?php echo !empty($web['logo']) ? htmlentities($web['logo']) : '/common/home/logo2.png'; ?>" /></a></div>
        </div>
        <div class="col-s60 hide-m">
            <ul class="nav fn-right">
                <li><a href="//www.sapixx.com/">官网首页</a></li>
                <li><a href="//www.sapixx.com/sapixx.php">开放源码</a></li>
                <li><a href="//www.sapixx.com/forum">官方社区</a></li>
                <li><a href="//www.sapixx.com/about.php">联系我们</a></li>
                <li class="active"><a href="./">应用市场</a></li>
            </ul>
        </div>
        <div class="col-s20 col-m60 plr">
            <div class="fn-right btn">
                <a class="comm-btn primary reg" href="<?php echo url('system/passport.Login/reg'); ?>">注册账户<i>立即注册，创建自己能赚钱的小程序</i></a>
                <a class="comm-btn" href="<?php echo url('system/passport.Login/index'); ?>">立即登录</a>
            </div>
        </div>
    </div>
</div>

<div class="banner">
    <div class="wrap auto banner-text">
        <h2>领先的小程序解决方案</h2>
        <p>我们提供与微信生态圈紧密结合的服务，使站点不为孤岛</p>
    </div> 
</div>    
<div class="wrap auto">
    <h1 class="mtitle hide-m">定制化小程序<i class="data-line"></i></h1>
    <div class="row apps">
        <?php foreach($list as $rs): ?>
            <div class="col-33 col-m100">
                <a class="app row" href="<?php echo url('system/home.index/review',['id' => $rs['id']]); ?>">
                    <div class="col-20"><img src="/static/<?php echo htmlentities($rs['miniapp_dir']); ?>/logo.png" class="applogo"/></div>
                    <div class="col-80">
                        <div class="title"><h4><?php echo htmlentities($rs['title']); ?></h4>
                            <span class="hide-m">
                                <?php switch($rs['types']): case "mp": ?>公众号<?php break; case "program": ?>小程序<?php break; case "app": ?>APP<?php break; case "mp_program": ?>小程序/公众号<?php break; case "mp_program_app": ?>小程序/公众号/APP<?php break; default: ?>开放应用<?php endswitch; ?> 
                                <div class="qrcode fn-hide"><img src="<?php echo htmlentities($rs['qrcode']); ?>" />微信扫码体验</div>
                            </span><span class="hide-s go">进入</span>
                        </div>
                        <div class="miniapp-footer"><p class="describe"><?php echo htmlentities(dehtml($rs['describe'])); ?></p></div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
        <div class="col-s100 col-m100"><?php echo $list; ?></div>
    </div>
</div>  
<div class="text">
    <div class="wrap auto">
        <h1 class="mtitle">我们的特点<i class="data-line"></i></h1>
        <p class="inabout">SAPI++的小程序非网上泛滥的类同应用,每一个应用都经过我们客户市场验证，清晰的盈利模式和目标客户才是你开通应用的目的。合作与开源版，详询微信：Lee_Pillar</p>
    </div>
</div>

<div id="link" class="hide-m">
    <div class="wrap auto">
        <div class="row">
            <div class="col-30 fn-tac gdcode">
                <img src="/common/home/gdcode.jpg">
                <p>古德公众号</p>
            </div>
            <div class="col-30">
                <ul class="limenu">
                    <li>公司产品</li>
                    <li><a href="//www.sapixx.com/app.php?app=allwin">锁客宝(线下店铺锁客解决方案)</a></li>
                    <li><a href="//www.sapixx.com/app.php?app=bestbao">售后宝(线下门店售后服务解决方案)</a></li>
                    <li><a href="//www.sapixx.com/app.php?app=goodpay">云收银台(个人收银解决方案)</a></li>
                    <li><a href="//www.sapixx.com/app.php?app=popupshop">闪客多店(模式商城)</a></li>
                    <li><a href="//www.sapixx.com/app.php?app=fastshop">闪客商城(模式商城)</a></li>
                <ul>
            </div> 
            <div class="col-20">
                <ul class="limenu">
                    <li>关于我们</li>
                    <li><a href="/about.php">联系我们</a></li>
                    <li><a href="/forum">官方社区</a></li>
                <ul>
            </div>  
            <div class="col-20">
                <ul class="limenu">
                    <li>友情链接</li>
                    <li><a href="https://www.aliyun.com" target="_blank">阿里云</a></li>
                    <li><a href="https://open.alipay.com" target="_blank">支付宝开放平台</a></li>
                    <li><a href="https://pay.weixin.qq.com" target="_blank">微信支付</a></li>
                    <li><a href="https://open.weixin.qq.com" target="_blank">微信开放平台</a></li>
                    <li><a href="https://developers.weixin.qq.com/doc/" target="_blank">微信开发文档</a></li>
                <ul>
            </div>
        </div>
    </div>
</div>
<div id="footer">
    <div class="wrap auto row">
        <div class="copyright plr col-s80 col-m100">
            <p>© <?php echo date('Y'); ?> <?php echo htmlentities($web['name']); ?> 版权所有</p>
            <p class="icp"><a href="http://www.beian.miit.gov.cn" target="_blank">网站备案/许可证号：<?php echo htmlentities($web['icp']); ?></a></p>
            <p class="tel">合作QQ：81760805 | 7x24电话：<?php echo htmlentities($web['contacts']); ?></p>
        </div>
        <div class="plr col-s20 kefu hide-m">
            <div class="img"><img src="/common/home/kefu.png"></div>
            <div class="qq">
                <p class="h1">售前咨询QQ</p>
                <p class="h3"><a href="http://wpa.qq.com/msgrd?v=3&uin=81760805&site=qq&menu=yes" target="_blank"><span class="iconfont icon-service_icon"></span> 在线客服 </a></p>
            </div>
        </div>
    </div>
</div>
<script type = "text/javascript">
    Do('swiper',function(){
        new Swiper('.swiper-container',{autoplay: true,loop : true,pagination: { el: '.swiper-pagination',clickable: true }});
    });
</script>
</body>
</html>