<?php /*a:2:{s:33:"E:\gitee\upload\themes\index.html";i:1587628104;s:34:"E:\gitee\upload\themes\layout.html";i:1587562687;}*/ ?>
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
    <link rel="stylesheet" type="text/css" href="/common/base/base.css" /><link rel="stylesheet" type="text/css" href="/common/base/iconfont.css" /><link rel="stylesheet" type="text/css" href="/themes/style.css" /><script type="text/javascript" src="/common/js/do.js"></script><script type="text/javascript" src="/common/js/package.js"></script>
</head>
<body>     
<div id="header" class="wrapper">
    <div class="wrap auto row">
        <div class="col-s20 col-m40 plr">
            <div class="logo"><a href="/"><img src="<?php echo !empty($web['logo']) ? htmlentities($web['logo']) : '/themes/logo2.png'; ?>" /></a></div>
        </div>
        <div class="col-s60 hide-m">
            <ul class="nav fn-right">
                <li><a href="//www.sapixx.com/">官网首页</a></li>
                <li><a href="//www.sapixx.com/sapixx.php">开源下载</a></li>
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

<div class="banner wrapper">
    <div class="wrap auto banner-text">
        <p class="inabout">
            <h2>场景话的应用服务</h2>
            <p>打破应用的千篇一律 - 每一款都是你的专属需求</p>
        </p>
    </div> 
</div>
<div class="wrap auto">
    <div class="row apps">
        <?php foreach($list as $rs): ?>
            <div class="col-33 col-m100">
                <a class="app row" href="<?php echo url('system/home.index/review',['id' => $rs['id']]); ?>">
                    <div class="col-30"><img src="/static/<?php echo htmlentities($rs['miniapp_dir']); ?>/logo.png" class="applogo"/></div>
                    <div class="col-70">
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
<div id="footer" class="wrapper">
    <div class="wrap auto row">
        <div class="copyright  col-s100 col-m100">
            <p class="tel"><?php echo htmlentities($web['contacts']); ?></p>
            <p><?php echo htmlentities($web['address']); ?></p>
            <p>© &lt;?php echo date('Y'); ?&gt; <?php echo htmlentities($web['name']); ?> 版权所有 <a href="http://www.beian.miit.gov.cn" target="_blank" class="icp"><?php echo htmlentities($web['icp']); ?></a></p>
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