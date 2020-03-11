<?php /*a:2:{s:67:"E:\gitee\upload\application\system\view\passport\setting\index.html";i:1577357587;s:60:"E:\gitee\upload\application\system\view\passport\layout.html";i:1566031233;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="renderer" content="webkit">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <script src="/common/base/iconfont.js"></script>
    <title><?php echo htmlentities($web['name']); ?> - <?php echo htmlentities($web['title']); ?></title>
    <link rel="stylesheet" type="text/css" href="/common/manage/style.css" /><script type="text/javascript" src="/common/js/do.js"></script><script type="text/javascript" src="/common/js/package.js"></script><script type="text/javascript" src="/common/admin/common.js"></script>
</head>
<body>
    <div id="infobar">
        <ul>
            <li><a href="javascript:;"><i class="iconfont icon-home_icon"></i>首页</a></li>
            <?php if(isset($pathMaps)): foreach($pathMaps as $vo): ?><li><a href="<?php echo htmlentities($vo['url']); ?>"> > <?php echo htmlentities($vo['name']); ?> </a></li><?php endforeach; ?><?php endif; ?>
        </ul>
    </div>
    <div id="wrapper">
<div class="titlebar">
    <svg class="icon fn-f18" aria-hidden="true"><use xlink:href="#icon-yingyongyuanma"></use></svg> 应用信息
</div>
<div class="tipbox tipbox-error mb5">
    <span class="fn-fb">应用描述:</span>
    <br />尊敬的【<?php echo htmlentities($member_miniapp['appname']); ?>】合作伙伴您好,今天是<?php echo date('Y-m-d'); ?>日,欢迎使用【<?php echo htmlentities($web['name']); ?>】SaaS平台的《<?php echo htmlentities($member_miniapp['miniapp']['title']); ?>》应用。<br />
    <p class="gray"><?php echo htmlentities($member_miniapp['miniapp']['describe']); ?></p>
</div>  
<div class="tabs">
    <ul class="tab_menu mb5">
        <a href="<?php echo url('passport.setting/index'); ?>"><li class="current">关于应用</li></a>
        <a href="<?php echo url('passport.setting/edit'); ?>"><li>应用配置</li></a>
        <?php if($member_miniapp['miniapp']['is_wechat_pay']): ?><a href="<?php echo url('passport.setting/wepay'); ?>"><li>微信支付</li></a><?php endif; if($member_miniapp['miniapp']['is_alipay_pay']): ?><a href="<?php echo url('passport.setting/alipay'); ?>"><li>支付宝</li></a><?php endif; if(!empty($member_miniapp->mp_appid) || !empty($member_miniapp->miniapp_appid)): ?><a href="<?php echo url('passport.setting/tplmsg'); ?>"><li>模板消息</li></a><?php endif; ?>
    </ul>
</div>
<table class="pure-table mb10 w100-100">
    <tbody>
        <tr>
            <td class="w170" rowspan="5" colspan="1"><img src="<?php echo htmlentities($logo); ?>" class="w140 logo"></td>
            <td>
                <h5><?php echo htmlentities($member_miniapp['miniapp']['title']); ?>
                    <span class="fn-tar"><?php if($miniapp): ?><span class="badge bg-blue">已授权 <?php echo htmlentities($miniapp); ?> 个应用</span><?php else: ?><span class="badge">未授权</span><?php endif; ?></span>
                </h5>
            </td>
        </tr>
        <tr><td colspan="1" rowspan="1">应用类型：
            <?php switch($member_miniapp['miniapp']['types']): case "h5mp": ?><span class="badge bg-blue">公众号</span><?php break; case "program": ?><span class="badge bg-green">小程序</span><?php break; case "app": ?><span class="badge bg-yellow">APP</span><?php break; case "mp_program": ?><span class="badge bg-red">小程序/公众号</span><?php break; case "mp_program_app": ?><span class="badge bg-red">小程序/公众号/APP</span><?php break; default: ?><span class="badge">应用异常</span>
            <?php endswitch; ?>
        </td></tr>
        <tr><td colspan="1" rowspan="1">服务方式：<?php if($member_miniapp['miniapp']['is_openapp']): ?><span class="badge">独立应用</span><?php else: ?><span class="badge">开放平台</span><?php endif; ?></td></tr>
        <tr><td colspan="1" rowspan="1">更新时间：<?php echo htmlentities(date('Y-m-d H:i:s',!is_numeric($member_miniapp['miniapp']['update_time'])? strtotime($member_miniapp['miniapp']['update_time']) : $member_miniapp['miniapp']['update_time'])); ?></td></tr>
        <tr><td colspan="1" rowspan="1">最新版本：v<?php echo htmlentities($member_miniapp['miniapp']['version']); ?></td></tr>
    </tbody>
</table> 
<div class="titlebar">
    <svg class="icon fn-f18" aria-hidden="true"><use xlink:href="#icon-yingyongyuanma"></use></svg> 我的应用
</div>
<table class="pure-table">
    <thead>
        <tr>
            <th class="w150">应用名称</th> 
            <th class="w80 fn-tac">应用ID</th>
            <?php if($member_miniapp['miniapp']['types'] == 'mp' || $member_miniapp['miniapp']['types'] == 'mp_program' || $member_miniapp['miniapp']['types'] == 'mp_program_app'): ?>
            <th class="w120 fn-tac">公众号APPID</th>
            <?php endif; ?>
            <th class="w120 fn-tac">小程序APPID</th>
            <th>客户端ID</th>
            <th class="w100 fn-tac">当前版本</th> 
            <th class="w120">更新时间</th> 
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?php echo htmlentities($member_miniapp['appname']); ?></td>
            <td class="fn-tac"><?php echo htmlentities($member_miniapp['id']); ?></td>
            <?php if($member_miniapp['miniapp']['types'] == 'mp' || $member_miniapp['miniapp']['types'] == 'mp_program' || $member_miniapp['miniapp']['types'] == 'mp_program_app'): ?>
            <td><?php echo !empty($member_miniapp['mp_appid']) ? htmlentities($member_miniapp['mp_appid']) : '未授权'; ?></td>
            <?php endif; ?>
            <td><?php echo htmlentities($member_miniapp['miniapp_appid']); ?></td>
            <td><?php echo htmlentities($member_miniapp['service_id']); ?></td>
            <td class="fn-tac">
                <?php if($member_miniapp->miniapp->is_openapp): if($member_miniapp->miniapp->template_id > $member_miniapp->order->update_var): if($member_miniapp['miniapp']['types'] != 'app' || $member_miniapp.$miniapp['types'] != 'mp'): ?>
                            <a href="<?php echo url('system/passport.miniapp/index'); ?>"><span class="badge bg-red">立即升级</span></a>
                        <?php else: ?>
                            <span class="badge bg-red">有新版</span>
                        <?php endif; else: ?>
                        v<?php echo htmlentities($member_miniapp['miniapp']['version']); ?>
                    <?php endif; else: ?>
                    v<?php echo htmlentities($member_miniapp['miniapp']['version']); ?>
                <?php endif; ?>
            </td>
            <td><?php echo htmlentities(date('Y-m-d',!is_numeric($member_miniapp['miniapp']['update_time'])? strtotime($member_miniapp['miniapp']['update_time']) : $member_miniapp['miniapp']['update_time'])); ?></td>
        </tr>
    </tbody>
</table>
<style type="text/css">.logo{border-radius: 10px;}</style></div>
</body>
</html>