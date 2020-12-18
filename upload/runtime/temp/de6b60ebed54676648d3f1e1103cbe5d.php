<?php /*a:2:{s:69:"E:\gitee\upload\application\system\view\admin\miniapp\authorizar.html";i:1587288818;s:57:"E:\gitee\upload\application\system\view\admin\layout.html";i:1586250815;}*/ ?>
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
    <div class="fn-left button-group">
        <a href="<?php echo url('system/admin.miniapp/authorizar',['types'=>0,'miniapp_id' => $miniapp_id]); ?>" class="button<?php if($types == 0): ?> button-green<?php endif; ?>">正常</a>
        <a href="<?php echo url('system/admin.miniapp/authorizar',['types'=>1,'miniapp_id' => $miniapp_id]); ?>" class="button<?php if($types == 1): ?> button-green<?php endif; ?>">锁定</a>
    </div>
    <div class="fn-left">
        <form id="form" action="<?php echo url('system/admin.miniapp/authorizar'); ?>" method="get" class="input-group">
            <input type="hidden" name="types" value="<?php echo htmlentities($types); ?>" />
            <input type="hidden" name="miniapp_id" value="<?php echo htmlentities($miniapp_id); ?>" />
            <input placeholder="请输入用户手机号/应用名称" class="input w200" type="text" name="keyword" value="<?php echo htmlentities($keyword); ?>" />
            <input type="submit" value="搜索" class="button" />
        </form>
    </div> 
    <div class="fn-right">
        <a href="<?php echo url('system/admin.miniapp/addAuthorizar'); ?>" class="button button-blue"><i class="iconfont icon-add_icon"></i>创建应用</a>
    </div>
</div>
<div class="cards">
    <div class="card red">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($miniapp_num); ?></div><div class="text">应用数量</div></div>
    </div>
    <div class="card blue">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($member_miniapp_num); ?></div><div class="text">客户应用</div></div>
    </div>
    <div class="card yellow">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($money)); ?></div><div class="text">帐号余额</div></div>
    </div>
    <div class="card yellow">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($consume)); ?></div><div class="text">消费总额</div></div>
    </div>
</div>
<table class="table table-border">
<thead>
    <tr>
        <th class="fn-tac w50">#</th>
        <th class="w120">手机号</th>
        <th class="w80"></th>
        <th>应用名称</th>
        <th>客户端ID</th>
        <th class="w100 fn-tac">应用类型</th>
        <th class="w70 fn-tac">状态</th>
        <th class="w160">创建时间</th>
        <th class="w80 fn-tac">管理</th>
    </tr>
</thead>
<tbody>
<?php foreach($apps as $rs): ?>
    <tr>
        <th class="fn-tac"><?php echo htmlentities($rs->id); ?></th>
        <td><a href="<?php echo url('system/admin.miniapp/authorizar',['keyword' => $rs['member']['phone_id']]); ?>"><?php echo htmlentities($rs['member']['phone_id']); ?></a></td>
        <td class="fn-tac"><a href="<?php echo url('system/admin.member/manage',['id' => $rs->id]); ?>"  target="_blank"><img class="w60" src="<?php echo htmlentities($rs['logo']); ?>" style="border-radius: 10px;"></a></td>
        <td><a href="<?php echo url('system/admin.member/manage',['id' => $rs->id]); ?>"  target="_blank"><?php echo htmlentities($rs['appname']); ?></a></td>
        <td><?php echo htmlentities($rs['service_id']); ?></td>
        <td class="fn-tac">
            <?php switch($rs['miniapp']['types']): case "mp": ?><svg class="icon" aria-hidden="true"><use xlink:href="#icon-gonggaoxinxi"></use></svg> 公众号<?php break; case "program": ?><svg class="icon" aria-hidden="true"><use xlink:href="#icon-xiaochengxu"></use></svg> 小程序<?php break; case "app": ?>APP<?php break; case "mp_program": ?>
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-xiaochengxu"></use></svg> 小程序<br />
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-gonggaoxinxi"></use></svg> 公众号<?php break; case "mp_program_app": ?>
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-xiaochengxu"></use></svg> 小程序<br />
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-gonggaoxinxi"></use></svg> 公众号<br />
            <svg class="icon" aria-hidden="true"><use xlink:href="#icon-yingyongyuanma"></use></svg> 轻应用
            <?php break; default: ?><span class="badge">应用异常</span>
            <?php endswitch; ?>  
        </td>
        <td class="fn-tac">
            <a class="isLock" url="<?php echo url('system/admin.miniapp/islockAuthorizar',array('id'=>$rs['id'])); ?>" href="javascript:;" title="锁定/解锁">
            <?php if($rs['is_lock']): ?>
                <span class="badge bg-red">锁定</span>
            <?php else: ?>
                <span class="badge">正常</span>
            <?php endif; ?>
            </a>
        </td>
        <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($rs['create_time'])? strtotime($rs['create_time']) : $rs['create_time'])); ?></td>
        <td class="fn-tac">
            <a class="button" href="<?php echo url('system/admin.miniapp/editAuthorizar',['id'=>$rs->id]); ?>"><i class="iconfont icon-edit"></i>设置</a>
        </td> 
    </tr>
<?php endforeach; ?>
</tbody>
</table>
<?php echo $list; ?>
<script type="text/javascript">
Do('base','layer',function(){
    $('.isDel').isDel();
    $('.isLock').actUrl();
})
</script></div>
</body>
</html>