<?php /*a:2:{s:60:"E:\gitee\upload\application\fastshop\view\order\entrust.html";i:1573097796;s:53:"E:\gitee\upload\application\fastshop\view\layout.html";i:1559528887;}*/ ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="renderer" content="webkit">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<title><?php echo htmlentities($web['name']); ?> - <?php echo htmlentities($web['title']); ?></title>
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
<div id="actionbar" class="fn-clear">
    <div class="fn-left">
        <a href="<?php echo url('entrust/index'); ?>" class="button <?php if(!$types): ?> button-green<?php endif; ?>">全部商品</a>
        <a href="<?php echo url('entrust/index',['types'=>1,'keyword' => $keyword]); ?>" class="button <?php if($types ==1): ?> button-green<?php endif; ?>">未成交</a>
        <a href="<?php echo url('entrust/index',['types'=>2,'keyword' => $keyword]); ?>" class="button <?php if($types ==2): ?> button-green<?php endif; ?>">已成交</a>
        <a href="<?php echo url('entrust/index',['types'=>3,'keyword' => $keyword]); ?>" class="button <?php if($types ==3): ?> button-green<?php endif; ?>">平台回购</a>
    </div>
    <div class="fn-right">
        <form id="form" action="<?php echo url('entrust/index'); ?>" method="get">
            <input type="hidden" name="types" value="<?php echo htmlentities($types); ?>" />
            <input placeholder="请输入用户完整手机号" class="input w200" type="text" name="keyword" value="<?php echo htmlentities($keyword); ?>" />
            <input type="submit" value="搜索" class="button button-blue" />
        </form>
    </div>
</div>
<div class="cards">
    <div class="card blue">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($on_under); ?></div><div class="text">已上架</div></div>
    </div>
    <div class="card blue">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($off_under); ?></div><div class="text">未上架</div></div>
    </div> 
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($on_rebate); ?></div><div class="text">未成交</div></div>
    </div>
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($off_rebate); ?></div><div class="text">已成交</div></div>
    </div>
    <div class="card red">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($diy); ?></div><div class="text">已回购</div></div>
    </div>

</div>
<table class="table">
    <thead>
        <tr>
            <th class="w80 fn-tac">#</th>
            <th class="w80 fn-tac">用户</th>
            <th class="w80"></th>
            <th>订单详情</th>
            <th class="w140 fn-tac">委托时间</th>
            <th class="w100 fn-tac">订单价</th>
            <th class="w100 fn-tac">状态</th>
            <th class="w100 fn-tac">委托时间</th>
            <th class="w100 fn-tac">上下架</th>
            <th class="w140 fn-tac">成交时间</th>
            <th class="w100 fn-tac">成交价</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($lists as $key => $rs): ?>
        <tr>
            <td class="fn-tac"><?php echo htmlentities($rs['id']); ?></td> 
            <td class="fn-tac"><img src="<?php echo htmlentities($rs['face']); ?>" class="w40"/> <p><?php echo htmlentities($rs['nickname']); ?></p></td>
            <td class="fn-tac"><img src="<?php echo htmlentities($rs['img']); ?>?x-oss-process=style/80" class="w60"/></td>
            <td><a href="<?php echo url('item/edit',['id'=>$rs['item_id']]); ?>">【<?php echo htmlentities($rs['item_id']); ?>】<?php echo htmlentities($rs['name']); ?></a></td>
            <td class="fn-tac"><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($rs['create_time'])? strtotime($rs['create_time']) : $rs['create_time'])); ?></td>
            <td class="fn-tac">￥<?php echo htmlentities($rs['entrust_price']); ?></td>
            <td class="fn-tac"><?php if($rs['is_rebate']): ?><span class="badge">已成交</span><?php else: ?><span class="badge bg-red">未成交</span><?php endif; ?></td>
            <td class="fn-tac"><?php echo htmlentities($rs['howday']); ?></td> 
            <td class="fn-tac">
                <?php if($rs['is_rebate']): ?>
                    <a class="button button-disabled" href="javascript:;" title="上下架">下架</a>
                <?php else: ?>
                    <a class="button is_under <?php echo !empty($rs['is_under']) ? 'button-green'  :  'button-red'; ?>" url="<?php echo url('entrust/isUnder',['id' => $rs['id']]); ?>" href="javascript:;" title="上下架"><?php echo !empty($rs['is_under']) ? '上架'  :  '下架'; ?></a>
                <?php endif; ?>
            </td>
            <td class="fn-tac"><?php if($rs['update_time']): ?><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($rs['update_time'])? strtotime($rs['update_time']) : $rs['update_time'])); else: ?>待成交<?php endif; ?></td>
            <td class="fn-tac">
                <?php if($rs['is_rebate']): ?>￥<?php echo htmlentities($rs['rebate']); ?><?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<div class="page fn-clear"><?php echo $pages; ?></div>
<style type="text/css">
    .order div {margin: 5px;}
    .order .img {width: 60px;height: 60px;overflow: hidden;padding: 2px;box-sizing:border-box}
    .order .img img {width:60px;}
    .order .info {line-height: 25px;margin-top: 10px;display: block;}
    .order .info .gray {color: #9e9e9e}
    .order .number {line-height: 50px;margin: 10px 20px;}
</style>
<script type="text/javascript">
Do('base', 'layer', function () {
    $('.is_under').click(function () {
        var url = $(this).attr("url");
        parent.layer.confirm('确认要设置当前商品?',{ icon: 3,title: '友情提示' }, function (index) {
            $.getJSON(url, function (data) {window.location.reload();});
            parent.layer.close(index);
        });
    })
})
</script></div>
</body>
</html>