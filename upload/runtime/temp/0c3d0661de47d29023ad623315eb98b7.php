<?php /*a:2:{s:58:"E:\gitee\upload\application\popupshop\view\sale\index.html";i:1574057530;s:54:"E:\gitee\upload\application\popupshop\view\layout.html";i:1571150140;}*/ ?>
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
    <div class="fn-left"><a href="<?php echo url('popupshop/sale/add'); ?>" class="button button-blue"><i class="iconfont icon-add_icon"></i>增加</a></div>
    <div class="fn-right">
        <a href="<?php echo url('popupshop/sale/index',['types'=>0]); ?>" class="button <?php if($types == 0): ?>button-green<?php endif; ?>">全部商品</a>
        <a href="<?php echo url('popupshop/sale/index',['types'=>1]); ?>" class="button <?php if($types == 1): ?>button-green<?php endif; ?>">平台商品</a>
        <a href="<?php echo url('popupshop/sale/index',['types'=>2]); ?>" class="button <?php if($types == 2): ?>button-green<?php endif; ?>">用户商品</a>
        <a href="<?php echo url('popupshop/sale/index',['types'=>3]); ?>" class="button <?php if($types == 3): ?>button-green<?php endif; ?>">未成交</a>
        <a href="<?php echo url('popupshop/sale/index',['types'=>4]); ?>" class="button <?php if($types == 4): ?>button-green<?php endif; ?>">已成交</a>
    </div>
</div>
<div class="cards">
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($platform); ?></div><div class="text">平台商品</div></div>
    </div>
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($user); ?></div><div class="text">用户商品</div></div>
    </div>
    <div class="card yellow">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($no_complete)); ?></div><div class="text">未成交金额</div></div>
    </div>
    <div class="card yellow">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($complete)); ?></div><div class="text">已成交金额</div></div>
    </div>
</div>
<?php foreach($lists as $vo): ?>
<table class="pure-table mb5">
    <thead>
        <tr>
            <th class="blue"><svg class="icon mr10 fn-f18" aria-hidden="true"><use xlink:href="#icon-cuxiaohuodong"></use></svg><?php echo htmlentities($vo['house']['title']); ?></th>
            <th class="w80 fn-tar">成本价</th>
            <th class="w80 fn-tar">委托价</th>
            <th class="w80 fn-tar">销售价</th>
            <th class="w80 fn-tac">状态</th>
        </tr>
    </thead>
    <tbody>
        <tr class="pure-table-title">
            <td colspan="5">
                <div class="fn-left mr10">创建时间：<?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo['create_time'])? strtotime($vo['create_time']) : $vo['create_time'])); ?></div>
                <div class="fn-left">更新时间：<?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo['update_time'])? strtotime($vo['update_time']) : $vo['update_time'])); ?></div>
                <div class="fn-right button-group">
                    <?php if($vo['is_pay']): ?>
                    <button class="button button-mini button-disabled"><i class="iconfont icon-edit"></i>编辑</button>
                    <button class="button button-mini button-disabled"><i class="iconfont icon-arrowdown"></i>下架</button>
                    <button class="button button-mini button-disabled"><i class="iconfont icon-arrowup"></i>上架</button>
                    <button class="button button-mini button-disabled"><i class="iconfont icon-lajixiang"></i>删除</button>
                    <?php else: ?>
                    <a href="<?php echo url('popupshop/sale/edit',['id' => $vo['id']]); ?>" class="button button-mini" msg="【下架】选择商品" issale="0"><i class="iconfont icon-edit"></i>编辑</a>
                    <button class="button button-mini bar" url="<?php echo url('popupshop/sale/offSale',['id' => $vo['id']]); ?>" msg="【下架】选择商品" issale="0"><i class="iconfont icon-arrowdown"></i>下架</button>
                    <button class="button button-mini bar" url="<?php echo url('popupshop/sale/onSale',['id' => $vo['id']]); ?>" msg="【上架】选择商品" issale="1"><i class="iconfont icon-arrowup"></i>上架</button>
                    <button class="button button-mini bar" url="<?php echo url('popupshop/sale/delete',['id' => $vo['id']]); ?>" msg="【删除】选择商品? 可恢复" issale="2"><i class="iconfont icon-lajixiang"></i>删除</button>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="5" class="store">
                <?php if($vo['user_id'] == 0): ?>
                    <div class="fn-left"><img src="/static/popupshop/me.png" class="w40"></div>
                    <div class="fn-left pl10">匿名<br /><spam class="badge bg-blue">官方小店</spam></div>
                <?php else: ?>
                    <div class="fn-left"><img src="<?php echo htmlentities($vo['user']['face']); ?>" class="w40"></div>
                    <div class="fn-left pl10"><?php echo htmlentities($vo['user']['nickname']); ?><br /><?php if($vo['store_id'] > 0): ?><spam class="badge bg-green"><?php echo htmlentities($vo['store']['name']); ?></spam><?php endif; ?></div>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td>
                <table class="table">
                 <thead>
                    <tr>
                        <th class="w100 fn-tac">预览</th>
                        <th>产品信息</th>
                        <th class="w100 fn-tar">成本价</th>
                        <th class="w100 fn-tar">销售价</th>
                    </tr>
                 </thead>
                  <tbody>
                    <tr>
                        <td><img src="<?php echo htmlentities($vo['house']['img']); ?>?x-oss-process=style/80"  class="w80" /></td>
                        <td class="no"><spam class="badge bg-red mr5">主</spam><?php echo htmlentities($vo['house']['name']); ?><br ><span class="gray"><?php echo htmlentities($vo['house']['note']); ?></span></td>
                        <td class="fn-tar">￥<?php echo htmlentities($vo['house']['cost_price']); ?></td>
                        <td class="fn-tar">￥<?php echo htmlentities($vo['house']['sell_price']); ?></td>
                    </tr>
                    <?php foreach($vo['gift'] as $rs): ?>
                    <tr>
                        <td><img src="<?php echo htmlentities($rs['img']); ?>?x-oss-process=style/80"  class="w80" /></td>
                        <td class="no"><spam class="badge bg-blue mr5">赠</spam><?php echo htmlentities($rs['name']); ?><br ><span class="gray"><?php echo htmlentities($rs['note']); ?></span></td>
                        <td class="fn-tar">￥<?php echo htmlentities($rs['cost_price']); ?></td>
                        <td class="fn-tar">￥<?php echo htmlentities($rs['sell_price']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                </table>
            </td>
            <td class="fn-tac"><?php echo htmlentities($vo['user_cost_price']); ?></td>
            <td class="fn-tac"><?php echo htmlentities($vo['user_entrust_price']); ?></td>
            <td class="fn-tac"><?php echo htmlentities($vo['user_sale_price']); ?></td>
            <td class="fn-tac">
                 <?php if($vo['is_out']): ?>
                    <span class="badge bg-blue">退出提货</span>
                <?php else: if($vo['is_sale']): if($vo['is_pay']): ?>
                            <span class="badge">已成交</span>
                        <?php else: ?>
                            <span class="badge bg-green">销售中</span>
                        <?php endif; else: ?>
                        <span class="badge bg-red">下架中</span>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
        </tr>
    </tbody>
</table>
<?php endforeach; ?>
<?php echo $lists; ?>
<style type="text/css">
 .store{line-height:20px;}
</style>
<script type="text/javascript">
Do('base', 'layer',function () {
    $('.isDel').isDel();
    $(".bar").click(function () {
        var index = parent.layer.getFrameIndex(window.name);
        var url =  $(this).attr('url');
        parent.layer.confirm($(this).attr('msg'),{icon:3},function(index){
            $.post(url,function(data) {
                window.location.reload()
            },"json");
            parent.layer.close(index);
        });

    })
})
</script></div>
</body>
</html>