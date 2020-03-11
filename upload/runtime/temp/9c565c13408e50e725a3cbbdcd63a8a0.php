<?php /*a:2:{s:58:"E:\gitee\upload\application\popupshop\view\item\index.html";i:1575687476;s:54:"E:\gitee\upload\application\popupshop\view\layout.html";i:1571150140;}*/ ?>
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
<div class="tipbox tipbox-message mb10">
    友情提示:<br />
    1、若商品已产生过交易,没有特殊情况建议不要做回收站清空操作.因为会影响到当前寄卖产品。<br />
    2、如果确认当前商品或客户寄卖商品已完全交易完成,建议仅作下架或删除到回收站。
</div>
<div id="actionbar">
    <div class="fn-left  button-group">
        <a href="<?php echo url('popupshop/item/add'); ?>" class="button button-blue"><i class="iconfont icon-add_icon"></i>增加</a>
        <?php if(empty($status)): ?>
            <button class="button bar" msg="【下架】选择商品" issale="0"><i class="iconfont icon-arrowdown"></i>下架</button>
            <button class="button bar" msg="【上架】选择商品" issale="2"><i class="iconfont icon-arrowup"></i>上架</button>
            <button class="button bar" url="<?php echo url('popupshop/item/delete'); ?>" msg="【删除】选择商品? 可恢复" issale="2"><i class="iconfont icon-lajixiang"></i>删除</button>
        <?php else: if($status == 'trash'): ?>
            <button class="button bar" msg="【恢复】选择商品" issale="2"><i class="iconfont icon-affirm_icon"></i>恢复商品</button>
            <button class="button bar" url="<?php echo url('popupshop/item/delete'); ?>" msg="【彻底删除】选择的商品吗?建议不要删除" issale="1"><i class="iconfont icon-lajixiang"></i>清空回收站</button>
        <?php else: if($status == 'off_sale'): ?>
                <button class="button bar" msg="【下架】选择商品" issale="0"><i class="iconfont icon-arrowdown"></i>下架</button>
            <?php elseif($status == 'on_sale'): ?>
                <button class="button bar" msg="【下架】选择商品" issale="2"><i class="iconfont icon-arrowup"></i>上架</button>
            <?php endif; ?>
                <button class="button bar" url="<?php echo url('popupshop/item/delete'); ?>" msg="【删除】选择商品? 可恢复" issale="0"><i class="iconfont icon-lajixiang"></i>删除</button>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <div class="fn-right pl5">
        <form id="form" action="<?php echo url('popupshop/item/index'); ?>" method="get">
            <input type="hidden" name="status" value="<?php echo htmlentities($status); ?>" />
            <input placeholder="请输入商品关键字" class="input w200" type="text" name="keyword" value="<?php echo htmlentities($keyword); ?>" />
            <input type="submit" value="搜索" class="button button-blue" />
        </form>
    </div>
    <div class="fn-right button-group">
        <a href="<?php echo url('popupshop/item/index'); ?>" class="button <?php if($status == '0'): ?> button-green<?php endif; ?>">全部商品</a>
        <a href="<?php echo url('popupshop/item/index',['status' =>'off_sale']); ?>" class="button <?php if($status == 'off_sale' && $status != '0'): ?> button-green<?php endif; ?>">在售</a>
        <a href="<?php echo url('popupshop/item/index',['status' =>'on_sale']); ?>" class="button <?php if($status == 'on_sale' && $status != '0'): ?> button-green<?php endif; ?>">下架</a>
        <a href="<?php echo url('popupshop/item/index',['status' =>'trash']); ?>" class="button <?php if($status == 'trash' && $status != '0'): ?> button-green<?php endif; ?>">回收站</a>
    </div>
</div>
<table class="table table-border">
    <thead>
        <tr>
            <th class="fn-tac w80">#</th>
            <th class="fn-tac w40"><input type="checkbox" onclick="CheckAll(this)"></th>
            <th class="fn-tac w80">商品名称</th>
            <th></th>
            <th class="w80 fn-tac">状态</th>
            <th class="w80 fn-tac">商品属性</th>
            <th class="w100 fn-tar">成本价</th>
            <th class="w100 fn-tar">市场/销售价</th>
            <th class="w140">更新时间</th>
            <th class="fn-tac w90">操作</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($lists as $vo): ?>
        <tr>
            <td class="fn-tac"><?php echo htmlentities($vo['id']); ?></td>
            <td class="fn-tac"><input name="ids[]" type="checkbox" value="<?php echo htmlentities($vo['id']); ?>"></td>
            <td class="fn-tac"><img src="<?php echo htmlentities($vo['img']); ?>?x-oss-process=style/80" class="w60" /></td>
            <td>
                <span class="fn-fb">【<?php echo htmlentities($vo['category']['title']); ?>】</span>
                <a href="<?php echo url('popupshop/item/edit',['id'=>$vo['id'],'keyword'=>$keyword,'status' => $status,'page' => $page]); ?>"><?php echo htmlentities($vo['name']); ?></a><br />
                <span class="gray"><?php echo htmlentities($vo['note']); ?></span>
            </td>
            <td class="fn-tac">
                <?php if($vo['is_sale'] == 1): ?><span class="badge bg-red">回收站</span>
                <?php elseif($vo['is_sale'] == 2): ?><span class="badge bg-blue">在售</span>
                <?php else: ?><span class="badge">下架</span><?php endif; ?>
            </td>
            <td class="fn-tac">
                <?php if($vo['types'] == 1): ?><span class="badge bg-green">首页</span>
                <?php elseif($vo['types'] == 2): ?><span class="badge bg-blue">搜索页</span>
                <?php elseif($vo['types'] == 3): ?><span class="badge bg-yellow">购物车</span>
                <?php else: ?><span class="badge">默认</span>
                <?php endif; ?></td>
            <td class="fn-tar">￥<?php echo htmlentities(money($vo['cost_price']/100)); ?></td>
            <td class="fn-tar"><span class="red">￥<?php echo htmlentities(money($vo['sell_price'])); ?></span><br ><span class="gray"><del>￥<?php echo htmlentities(money($vo['market_price'])); ?></del></span></span></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo['update_time'])? strtotime($vo['update_time']) : $vo['update_time'])); ?></td>
            <td class="fn-tac">
                <a class="button isDel" url="<?php echo url('popupshop/item/delete',['id'=>$vo['id']]); ?>" href="javascript:;" title="删除"><i class="iconfont icon-lajixiang"></i>删除</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php echo $lists; ?>
<script type="text/javascript">
    Do('base', 'layer', 'tip', 'ztree', function () {
        $('.isDel').isDel();
        sort("<?php echo url('shop/admin.spec/sort'); ?>");
        $(".bar").click(function () {
            var url = $(this).attr('url');
            var issale = $(this).attr('issale');
            if (typeof (url) == 'undefined') {
                url = '<?php echo url("popupshop/item/ids_action"); ?>?issale=' + issale;
            }
            var msg = $(this).attr('msg');
            tools_submit({ action: url, msg: msg })
        })
    })
</script></div>
</body>
</html>