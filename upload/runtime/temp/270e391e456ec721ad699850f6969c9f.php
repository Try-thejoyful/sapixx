<?php /*a:2:{s:63:"E:\gitee\upload\application\popupshop\view\sale_user\index.html";i:1575558486;s:54:"E:\gitee\upload\application\popupshop\view\layout.html";i:1571150140;}*/ ?>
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
<div class="titlebar">
    <div class="fn-left"><i class="iconfont icon-text_icon"></i>客户商品</div>
    <div class="fn-right">
        <form class="input-group" id="form" action="<?php echo url('sale_user/index'); ?>">
            <input placeholder="开始时间" class="input w100 ui-date" type="text" name="starttime" readonly autocomplete="false" value="<?php echo htmlentities($starttime); ?>"/>
            <input placeholder="结束时间" class="input w100 ui-date" type="text" name="endtime" readonly autocomplete="false" value="<?php echo htmlentities($endtime); ?>"/>
            <input id="uid" url="<?php echo url('system/passport.user/selectUser'); ?>" placeholder="用户ID" class="input w100 selectID" type="text" name="uid" value="<?php echo htmlentities($uid); ?>" />
            <input type="submit" value="搜索" class="button button-blue" />
        </form>
    </div>
    <div class="fn-right button-group">
        <a href="<?php echo url('sale_user/index',['time' => 1]); ?>" class="button <?php echo $time==1 ? 'button-violet' : ''; ?>">今日</a>
        <a href="<?php echo url('sale_user/index',['time' => 2]); ?>" class="button <?php echo $time==2 ? 'button-violet' : ''; ?>">昨日</a>
        <a href="<?php echo url('sale_user/index',['time' => 30]); ?>" class="button <?php echo $time==30 ? 'button-violet' : ''; ?>">本月</a>
        <a href="<?php echo url('sale_user/index',['time' => 60]); ?>" class="button <?php echo $time==60 ? 'button-violet' : ''; ?>">上月</a>
    </div>

</div>
<div class="cards">
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($count); ?></div><div class="text">总数量</div></div>
    </div>
    <div class="card yellow">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($money)); ?></div><div class="text">总金额</div></div>
    </div>
</div>
<table class="table table-border">
    <thead>
        <tr>
            <th class="fn-tac w80">所属用户</th>
            <th class="w200"></th>
            <th class="fn-tac w80">商品名称</th>
            <th></th>
            <th class="w80 fn-tac">状态</th>
            <th class="w100 fn-tar">成本价</th>
            <th class="w100 fn-tar">销售价</th>
            <th class="w140">更新时间</th>
            <th class="fn-tac w90">操作</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($lists as $vo): ?>
        <tr>
            <td class="fn-tac"><img src="<?php echo htmlentities($vo['user']['face']); ?>?x-oss-process=style/80" class="w60" /></td>
            <td><a class="selectID" href="javascript:;" url="<?php echo url('system/passport.user/review',['uid' => $vo['user_id']]); ?>" title="预览"><?php echo htmlentities($vo['user']['nickname']); ?></a></td>
            <td class="fn-tac"><img src="<?php echo htmlentities($vo['house']['img']); ?>?x-oss-process=style/80" class="w60" /></td>
            <td>
                <span class="fn-fb">【<?php echo htmlentities($vo['house']['category']['title']); ?>】</span>
                <a href="<?php echo url('popupshop/saleHouse/edit',['id' => $vo['house_id']]); ?>"><?php echo htmlentities($vo['house']['name']); ?></a><br />
                <span class="gray"><?php echo htmlentities($vo['house']['note']); ?></span>
            </td>
            <td class="fn-tac">
                <?php if($vo['is_out']): ?>
                    <spam class="badge">退出</spam>
                <?php else: if($vo['is_sale']): ?>
                        <spam class="badge bg-green">上架</spam>
                    <?php else: ?>
                        <spam class="badge">下架</spam>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
            <td class="fn-tar"><span class="red">￥<?php echo htmlentities($vo['user_price']); ?></span></td>
            <td class="fn-tar">
                <?php if($vo['is_out']): ?>
                    ￥0.0
                <?php else: if($vo['is_rebate'] == 1): ?>
                        <span class="red">￥<?php echo htmlentities($vo['rebate']); ?></span>
                    <?php else: ?>
                        <spam class="badge bg-blue">未成交</spam>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo['update_time'])? strtotime($vo['update_time']) : $vo['update_time'])); ?></td>
            <td class="fn-tac">
                <a class="button isDel" url="<?php echo url('popupshop/saleUser/delete',['id'=>$vo['id']]); ?>" href="javascript:;" title="删除"><i class="iconfont icon-lajixiang"></i>删除</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php echo $lists; ?>
<script type="text/javascript">
Do('base', 'layer','form','tip','date',  function () {
    $('#form').isForm({types:1});
    $(".isDel").click(function () {
        var index = parent.layer.getFrameIndex(window.name);
        var url =  $(this).attr('url');
        parent.layer.confirm('删除后不发货,用户已商家的活动套装也同步删除。确定要删除？',{icon:3},function(index){
            $.post(url,function(rel) {
                if(rel.code == 200){
                    window.location.reload()
                }else{
                    parent.layer.alert(rel.msg);
                }
            },"json");
            parent.layer.close(index);
        });
    })
    $(".selectID").win();
})
</script></div>
</body>
</html>