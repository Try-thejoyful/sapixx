<?php /*a:2:{s:57:"E:\gitee\upload\application\popupshop\view\bank\cash.html";i:1575558306;s:54:"E:\gitee\upload\application\popupshop\view\layout.html";i:1571150140;}*/ ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="renderer" content="webkit">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<title><?php echo htmlentities($web['name']); ?> - <?php echo htmlentities($web['title']); ?></title>
<script src="/common/base/iconfont.js"></script>
<link rel="stylesheet" type="text/css" href="/common/base/base.css" /><link rel="stylesheet" type="text/css" href="/common/manage/style.css" /><script type="text/javascript" src="/common/js/do.js"></script><script type="text/javascript" src="/common/js/package.js"></script><script type="text/javascript" src="/common/admin/common.js"></script>
</head>
<body>
<div id="infobar">
    <ul>
        <li><a href="javascript:;"><i class="iconfont icon-home_icon"></i>首页</a></li>
        <li><a href="javascript:;"> > <span class="fn-fb blue"><?php echo htmlentities($member_miniapp['appname']); ?></span></a></li>
        <?php if(isset($pathMaps)): foreach($pathMaps as $vo): ?><li><a href="<?php echo htmlentities($vo['url']); ?>"> > <?php echo htmlentities($vo['name']); ?> </a></li><?php endforeach; ?><?php endif; ?>
    </ul>
</div>
<div id="wrapper">
<div id="actionbar">
    <div class="fn-left">
        <a href="<?php echo url('bank/cashExcel',['types'=>$types]); ?>" class="button button-red">导出到表格</a>
    </div>
    <div class="fn-right">
        <form id="form" action="<?php echo url('bank/cash'); ?>" method="get">
            <input type="hidden" value="<?php echo htmlentities($types); ?>" name="types" /> 
            <input placeholder="请输入用户完整手机号" class="input w200" type="text" name="keyword" value="<?php echo htmlentities($keyword); ?>" /><input type="submit" value="搜索" class="button button-blue" />
        </form>
    </div>
    <div class="fn-right button-group">
        <a href="<?php echo url('bank/cash',['types'=>0]); ?>" class="button<?php if($types == 0): ?> button-blue<?php endif; ?>">待审</a>
        <a href="<?php echo url('bank/cash',['types'=>2]); ?>" class="button<?php if($types == 2): ?> button-green<?php endif; ?>">已通过</a>
        <a href="<?php echo url('bank/cash',['types'=>1]); ?>" class="button<?php if($types == 1): ?> button-yellow<?php endif; ?>">未通过</a>
    </div>
</div>
<div class="cards">
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($pending); ?></div><div class="text">待审</div></div>
    </div>
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($pass); ?></div><div class="text">已通过</div></div>
    </div>
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($no_pass); ?></div><div class="text">未通过</div></div>
    </div>
    <div class="card yellow">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($money)); ?></div><div class="text">申请金额</div></div>
    </div>
</div>
<table class="table">
    <thead>
        <tr>
            <th class="w80 fn-tac">#</th>
            <th class="w80">操作</th>
            <th class="w60 fn-tac">昵称</th>
            <th class="w120"></th>
            <th class="w160"><i class="iconfont icon-renminbi1688"></i>申请金额</th>
            <th>更新时间</th>
            <th class="w80 fn-tac">状态</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($list as $vo): ?>
        <tr>
            <td class="fn-tac li"><?php echo htmlentities($vo['id']); ?></td>
            <td>
                <a class="button button-blue" href="<?php echo url('popupshop/bank/cashpass',['id'=>$vo['id']]); ?>" title="审核">审核</a>
            </td>
            <td><img src="<?php echo htmlentities($vo['user']['face']); ?>" class="w40" /></td>
            <td><a class="win" href="javascript:;" url="<?php echo url('system/passport.user/review',['uid' => $vo['user_id']]); ?>" title="预览"><?php echo htmlentities($vo['user']['nickname']); ?></a></td>
            <td><i class="iconfont icon-renminbi1688"></i><?php echo htmlentities($vo['money']); ?></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo->update_time)? strtotime($vo->update_time) : $vo->update_time)); ?></td>
            <td class="fn-tac li"><?php if($vo['state'] == 1): ?><span class="badge bg-green">已通过</span><?php elseif($vo['state'] == -1): ?><span class="badge bg-red">不通过</span><?php else: ?><span class="badge bg-yellow">待审</span><?php endif; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<div class="page"><?php echo $list; ?></div>
<script type="text/javascript">
    Do('base', 'layer', function () {
        $('.win').win()
    })
</script></div>
</body>
</html>