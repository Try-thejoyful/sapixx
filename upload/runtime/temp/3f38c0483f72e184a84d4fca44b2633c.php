<?php /*a:2:{s:69:"E:\gitee\upload\application\system\view\passport\keyword\miniapp.html";i:1577417105;s:60:"E:\gitee\upload\application\system\view\passport\layout.html";i:1566031233;}*/ ?>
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
    <svg class="icon fn-f18" aria-hidden="true"><use xlink:href="#icon-xiaochengxu"></use></svg> 小程序应答
</div>
<?php if(empty($member_miniapp->mp_appid) && empty($member_miniapp->miniapp_appid)): ?>
<div class="tipbox tipbox-wait mb5">
    <span class="fn-fb">友情提示:</span><span class="gray">请先授权或配置您的小程序信息</span>
</div>
<?php else: ?>
<div class="tipbox tipbox-error mb5">
    <span class="fn-fb">公众号应答:</span>
    <p class="gray">公众号应答服务是微信公众号关键字的自动回复功能,根据设置关键字答复设置的内容。</p>
</div>  
<div class="tabs">
    <ul class="tab_menu mb5">
        <?php if(!empty($member_miniapp->mp_appid)): ?>
        <a href="<?php echo url('passport.official/index'); ?>"><li>公众号菜单</li></a>
        <a href="<?php echo url('passport.keyword/official'); ?>"><li>公众号应答</li></a>
        <?php endif; if(!empty($member_miniapp->miniapp_appid)): ?><a href="<?php echo url('passport.keyword/miniapp'); ?>"><li class="current">小程序应答</li></a><?php endif; ?>
    </ul>
</div>
<div id="actionbar">
    <div class="fn-left button-group">
        <a href="javascript:;" url="<?php echo url('passport.keyword/miniappText'); ?>" class="button win"> <i class="iconfont icon-text_icon"></i>文本消息</a>
        <a href="javascript:;" url="<?php echo url('passport.keyword/miniappLink'); ?>" class="button win"> <i class="iconfont icon-lianjie"></i>内容链接</a>
        <a href="javascript:;" url="<?php echo url('passport.keyword/miniappImage'); ?>" class="button win"> <i class="iconfont icon-pic"></i>图片消息</a>
    </div>
</div>
<table class="table">
    <thead><tr><th class="w80">应答类型</th><th class="w220">关键字</th><th>回复内容</th><th class="w140">更新时间</th><th class="w160">操作</th></tr></thead>
    <tbody>
        <?php foreach($list as $rs): ?>
        <tr>
            <td><?php switch($rs['type']): case "image": ?><span class="badge bg-red">图片</span><?php break; case "link": ?><span class="badge bg-blue">链接</span><?php break; case "media": ?><span class="badge bg-green">图文</span><?php break; default: ?><span class="badge">文字</span><?php endswitch; ?></td>
            <td><?php echo htmlentities($rs['keyword']); ?></td>
            <td><?php if($rs['type'] == 'image'): ?><?php echo htmlentities($rs['image']); elseif($rs['type'] == 'media'): ?><?php echo htmlentities($rs['media_id']); else: ?><?php echo htmlentities($rs['content']); ?><?php endif; ?></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($rs['update_time'])? strtotime($rs['update_time']) : $rs['update_time'])); ?></td>
            <td class="button-group">
                <a href="javascript:;" url="<?php switch($rs['type']): case "image": ?><?php echo url('passport.keyword/miniappImage',['id' => $rs['id']]); break; case "link": ?><?php echo url('passport.keyword/miniappLink',['id' => $rs['id']]); break; default: ?><?php echo url('passport.keyword/miniappText',['id' => $rs['id']]); ?><?php endswitch; ?>" class="button button-blue win"><i class="iconfont icon-edit"></i>编辑</a>
                <a class="button isDel" url="<?php echo url('passport.keyword/delete',['id' => $rs['id']]); ?>"><i class="iconfont icon-lajixiang"></i>删除</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php echo $list; ?>
<script type="text/javascript">
Do('base','layer',function () {
    $('.isDel').isDel();
    $(".win").win({reload:1,area:['650px','400px']});
})
</script>
<?php endif; ?></div>
</body>
</html>