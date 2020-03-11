<?php /*a:2:{s:57:"E:\gitee\upload\application\fastshop\view\sale\index.html";i:1572437279;s:53:"E:\gitee\upload\application\fastshop\view\layout.html";i:1559528887;}*/ ?>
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
    <a href="<?php echo url('fastshop/sale/add'); ?>" class="button button-blue"><i class="iconfont icon-add_icon"></i>增加</a>
</div>
<table class="table">
    <thead>
        <tr>
            <th class="fn-tac w60">排序</th>
            <th>商品名称</th>
            <th class="fn-tac w180">活动类型</th>
            <th class="fn-tac w200">活动时间</th>
            <th class="w60">库存</th>
            <th class="w100 fn-tar">成本价</th>
            <th class="w100 fn-tar">销售价</th>
            <th class="w100 fn-tar">市场价</th>
            <th class="fn-tac w90">操作</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($lists as $vo): ?>
        <tr>
            <td class="fn-tac"><input name="sort" class="fn-tac w40 input input-mini" type="text" value="<?php echo htmlentities($vo['sort']); ?>" id="<?php echo htmlentities($vo['id']); ?>" /></td>
            <td>
                <?php if($vo['types']): ?><span class="badge bg-green m5">上线</span><?php else: ?><span class="badge">下线</span><?php endif; ?>
               
                <a href="<?php echo url('fastshop/sale/edit',array('id'=>$vo['id'])); ?>"><?php echo htmlentities($vo['title']); ?></a>
            </td>
            <td class="fn-tac">
                <?php if($vo['is_vip']): ?><span class="badge bg-blue m5">会员</span><?php else: ?><span class="badge m5">普通</span><?php endif; if($vo['is_newuser']): ?><span class="badge bg-green m5">限新</span><?php else: ?><span class="badge m5">限旧</span><?php endif; if($vo['is_fusion']): ?><span class="badge bg-red m5">聚变</span><?php else: ?><span class="badge">裂变</span><?php endif; ?>
            </td>
            <td class="fn-tac"><?php echo htmlentities(date('m-d H:i',!is_numeric($vo['start_time'])? strtotime($vo['start_time']) : $vo['start_time'])); ?> 至 <?php echo htmlentities(date('m-d H:i',!is_numeric($vo['end_time'])? strtotime($vo['end_time']) : $vo['end_time'])); ?> </td>
            <td><?php echo htmlentities($vo['sale_nums']); ?></td>
            <td class="fn-tar">￥<?php echo htmlentities(money($vo['cost_price']/100)); ?></td>
            <td class="fn-tar">￥<?php echo htmlentities(money($vo['sale_price']/100)); ?></td>
            <td class="fn-tar">￥<?php echo htmlentities(money($vo['market_price']/100)); ?></td>
            <td class="fn-tac">
                <a class="button isDel" url="<?php echo url('fastshop/sale/delete',['id'=>$vo['id']]); ?>" href="javascript:;" title="删除"><i class="iconfont icon-lajixiang"></i>删除</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php echo $lists; ?>
<script type="text/javascript">
    Do('base', 'layer', 'tip', 'ztree', function () {
        $('.isDel').isDel();
        sort("<?php echo url('fastshop/sale/sort'); ?>");
        $(".bar").click(function () {
            var url = $(this).attr('url');
            var issale = $(this).attr('issale');
            if (typeof (url) == 'undefined') {
                url = '<?php echo url("fastshop/item/ids_action"); ?>?issale=' + issale;
            }
            var msg = $(this).attr('msg');
            tools_submit({ action: url, msg: msg })
        })
    })
</script></div>
</body>
</html>