<?php /*a:2:{s:64:"E:\gitee\upload\application\system\view\admin\miniapp\index.html";i:1592039578;s:57:"E:\gitee\upload\application\system\view\admin\layout.html";i:1586250815;}*/ ?>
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

<div id="actionbar">
    <a href="<?php echo url('system/admin.miniapp/add'); ?>" class="button button-blue"><i class="iconfont icon-add_icon"></i>创建新应用</a>
</div>
<table class="table table-border">
<thead>
    <tr>
        <th class="w80"></th>
        <th>应用名称</th>
        <th class="w100 fn-tac">应用类型</th>
        <th class="w100 fn-tar">价格</th>
        <th class="w100 fn-tar">版本</th>
        <th class="w100 fn-tac">接入方式</th>
        <th class="w100 fn-tac">应用类型</th>
        <th class="w70 fn-tac">状态</th>
        <th class="w220 fn-tac">操作</th>
    </tr>
</thead>
<tbody>
<?php foreach($diff as $rs): ?>
    <tr>
        <td class="fn-tac"><img class="w60" src="/static/<?php echo htmlentities($rs['miniapp_dir']); ?>/logo.png"  style="border-radius: 10px;"></td>
        <td><?php echo htmlentities($rs['name']); ?><p class="gray"><?php echo htmlentities($rs['describe']); ?></p></td>
        <td class="fn-tac">
            <?php switch($rs['types']): case "mp": ?><svg class="icon" aria-hidden="true"><use xlink:href="#icon-gonggaoxinxi"></use></svg> 公众号<?php break; case "program": ?><svg class="icon" aria-hidden="true"><use xlink:href="#icon-xiaochengxu"></use></svg> 小程序<?php break; case "app": ?>APP<?php break; case "mp_program": ?>
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-xiaochengxu"></use></svg> 小程序<br />
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-gonggaoxinxi"></use></svg> 公众号<?php break; case "mp_program_app": ?>
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-xiaochengxu"></use></svg> 小程序<br />
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-gonggaoxinxi"></use></svg> 公众号<br />
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-yingyongyuanma"></use></svg> 轻应用
            <?php break; default: ?><span class="badge">应用异常</span>
            <?php endswitch; ?>  
        </td>
        <td class="fn-tar"><sub>￥</sub>0.00</td>
        <td class="fn-tar"><?php echo htmlentities($rs['version']); ?></td>
        <td class="fn-tac"><?php if($rs['is_openapp']): ?><span class="badge bg-green">独立应用</span><?php else: ?><span class="badge">开放平台</span><?php endif; ?></td>
        <td class="fn-tac"><?php if($rs['is_diyapp']): ?><span class="badge bg-red">专属定制</span><?php else: ?><span class="badge">公共应用</span><?php endif; ?></td>
        <td class="fn-tac"><span class="badge bg-red">待安装</span></td>
        <td class="button-group">
            <a class="button button-disabled"><i class="iconfont icon-my_icon"></i>管理</a>
            <a class="button button-disabled"><i class="iconfont icon-edit"></i>设置</a>
            <a class="button button-red install" url="<?php echo url('system/admin.miniapp/install',['dir' => $rs['miniapp_dir']]); ?>"  href="javascript:;"><i class="iconfont icon-add_icon"></i>安装</a>
        </td>
    </tr>
<?php endforeach; foreach($list as $rs): ?>
    <tr>
        <td class="fn-tac">
            <a href="<?php echo url('system/admin.miniapp/authorizar',['miniapp_id' => $rs->id]); ?>">
                <img class="w60" src="/static/<?php echo htmlentities($rs['miniapp_dir']); ?>/logo.png"  style="border-radius: 10px;">
            </a>
        </td>
        <td><a href="<?php echo url('system/admin.miniapp/authorizar',['miniapp_id' => $rs->id]); ?>"><?php echo htmlentities($rs['title']); ?></a><p class="gray"><?php echo htmlentities($rs['describe']); ?></p></td>
        <td class="fn-tac">
            <?php switch($rs['types']): case "mp": ?><svg class="icon" aria-hidden="true"><use xlink:href="#icon-gonggaoxinxi"></use></svg> 公众号<?php break; case "program": ?><svg class="icon" aria-hidden="true"><use xlink:href="#icon-xiaochengxu"></use></svg> 小程序<?php break; case "app": ?>APP<?php break; case "mp_program": ?>
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-xiaochengxu"></use></svg> 小程序<br />
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-gonggaoxinxi"></use></svg> 公众号<?php break; case "mp_program_app": ?>
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-xiaochengxu"></use></svg> 小程序<br />
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-gonggaoxinxi"></use></svg> 公众号<br />
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-yingyongyuanma"></use></svg> 轻应用
            <?php break; default: ?><span class="badge">应用异常</span>
            <?php endswitch; ?>  
        </td>
        <td class="fn-tar"><sub>￥</sub><?php echo htmlentities($rs['sell_price']); ?><br /><del class="gray"><sub>￥</sub><?php echo htmlentities($rs['market_price']); ?></del></td>
        <td class="fn-tar">v<?php echo htmlentities($rs['version']); ?></td>
        <td class="fn-tac"><?php if($rs['is_openapp']): ?><span class="badge bg-green">独立配置</span><?php else: ?><span class="badge">扫码授权</span><?php endif; ?></td>
        <td class="fn-tac"><?php if($rs['is_diyapp']): ?><span class="badge bg-red">专属定制</span><?php else: ?><span class="badge">公共应用</span><?php endif; ?></td>
        <td class="fn-tac">
            <a class="isLock" url="<?php echo url('system/admin.miniapp/islock',array('id'=>$rs['id'])); ?>" href="javascript:;" title="锁定/解锁">
            <?php if($rs['is_lock']): ?><span class="badge bg-red">锁定</span><?php else: ?><span class="badge">正常</span><?php endif; ?></a>
        </td>
        <td class="button-group">
            <?php if($rs['is_manage']): ?><a class="button isManage" href="javascript:;" url="<?php echo url('system/admin.miniapp/manage',['id' => $rs->id]); ?>" >
            <?php else: ?><a class="button button-disabled"><?php endif; ?><i class="iconfont icon-setup_icon"></i>管理</a>
            <a class="button" href="<?php echo url('system/admin.miniapp/edit',['id'=>$rs->id]); ?>"><i class="iconfont icon-edit"></i>设置</a>
            <a class="button isDel" url="<?php echo url('system/admin.miniapp/delete',['id'=>$rs->id]); ?>" href="javascript:;"><i class="iconfont icon-lajixiang"></i>删除</a>
        </td>
    </tr>
<?php endforeach; ?>
</tbody>
</table>
<div class="page"><?php echo $list; ?></div>
<script type="text/javascript">
Do('base','layer',function(){
    $('.isDel').isDel();
    $('.isLock').actUrl()
    $('.install').actUrl({'msg':'确定安装当前应用吗？'})
    $('.isManage').actUrl({'msg':'切换管理当前应用','parent':true});
})
</script></div>
</body>
</html>