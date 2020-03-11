<?php /*a:2:{s:58:"E:\gitee\upload\application\fastshop\view\order\index.html";i:1574037795;s:53:"E:\gitee\upload\application\fastshop\view\layout.html";i:1559528887;}*/ ?>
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
        <a href="<?php echo url('order/index'); ?>" class="button <?php if(!$status): ?> button-green<?php endif; ?>">全部商品</a>
        <a href="<?php echo url('order/index',['status'=>1]); ?>" class="button <?php if($status ==1): ?> button-green<?php endif; ?>">未付款</a>
        <a href="<?php echo url('order/index',['status'=>2]); ?>" class="button <?php if($status ==2): ?> button-green<?php endif; ?>">已付款</a>
        <a href="<?php echo url('order/index',['status'=>7]); ?>" class="button <?php if($status ==7): ?> button-green<?php endif; ?>">未确认</a>
        <a href="<?php echo url('order/index',['status'=>6]); ?>" class="button <?php if($status ==6): ?> button-green<?php endif; ?>">已确认</a>
        <a href="<?php echo url('order/index',['status'=>3]); ?>" class="button <?php if($status ==3): ?> button-green<?php endif; ?>">已发货</a>
        <a href="<?php echo url('order/index',['status'=>5]); ?>" class="button <?php if($status ==5): ?> button-green<?php endif; ?>">已结单</a>
        <a href="<?php echo url('order/index',['status'=>4]); ?>" class="button <?php if($status ==4): ?> button-green<?php endif; ?>">回收站</a>
    </div>
    <?php if($status != 4): ?>
    <div class="fn-right">
        <a href="<?php echo url('fastshop/order/excel',['status' => $status,'starttime' => date('Y-m-d',$starttime),'endtime' => date('Y-m-d',$endtime)]); ?>" class="button button-green">导出</a>
    </div>
    <?php endif; ?>
    <div class="fn-right">
        <form id="form" action="<?php echo url('order/index'); ?>" method="get">
            <input type="hidden" name="status" value="<?php echo htmlentities($status); ?>" />
            <input readonly placeholder="开始时间" class="input ui-date w100" type="text" name="starttime" value="<?php if($starttime): ?><?php echo htmlentities(date("Y-m-d",!is_numeric($starttime)? strtotime($starttime) : $starttime)); ?><?php endif; ?>" /> 至 
            <input readonly placeholder="结束时间" class="input ui-date w100" type="text" name="endtime" value="<?php if($endtime): ?><?php echo htmlentities(date("Y-m-d",!is_numeric($endtime)? strtotime($endtime) : $endtime)); ?><?php endif; ?>" />
            <input placeholder="订单编号" class="input w150" type="text" name="keyword" value="<?php echo htmlentities($keyword); ?>" />
            <input type="submit" value="搜索" class="button button-blue" />
        </form>
    </div>    
    <?php if($status == 4): ?>
    <div class="fn-right">
        <a href="javascript::" class="button bar" url="<?php echo url("fastshop/order/alldelete"); ?>" msg="【彻底删除】选择商品" issale="0">清空回收站</a>
    </div>
    <?php endif; ?>
</div>
<table class="pure-table">
    <thead>
        <tr>
            <th>订单详情</th>
            <th class="w100 fn-tac">订单金额</th>
            <th class="w100 fn-tac">交易状态</th>
        </tr>
    </thead>
    <?php foreach($order as $order_no => $rs): ?>
    <tbody>
        <tr class="pure-table-title">
            <td colspan="5" class="fn">
            <div class="fn-left">
                <?php echo htmlentities($rs['order_starttime']); ?>&nbsp;&nbsp;订单号: <a href="<?php echo url('fastshop/order/view',['order_no' => $order_no]); ?>"><?php echo htmlentities($order_no); ?></a>
            </div>
            <div class="fn-right">
                <?php if($rs['paid_at'] == 1 && $rs['express_status'] == 0 && $rs['is_entrust'] != 0): ?>
                    <a href="javascript:openwin('<?php echo url('fastshop/order/sendgoods',['order_no' =>$order_no]); ?>')" class="button button-red button-mini">订单发货</a>
                <?php endif; if($rs['paid_at']): ?>
                    <a href="javascript:;" class="button button-mini button-disabled"><i class="iconfont icon-close_icon"></i>结束订单</a>
                <?php else: ?>
                    <a href="javascript:;" class="button button-mini bar" url="<?php echo url('fastshop/order/force_completion',['order_no'=>$order_no,'status' => $status]); ?>" msg="【结单？】您确定要结束当前订单"><i class="iconfont icon-close_icon"></i>结束订单</a>
                    <?php if($rs['is_del'] == 0): ?>
                        <a href="javascript:;" class="button button-mini bar" url="<?php echo url('fastshop/order/delete',['order_no'=>$order_no,'status' => $status]); ?>" msg="【删除？】确认要删除当前订单"><i class="iconfont icon-lajixiang"></i>删除订单</a>
                    <?php else: ?>
                        <a href="javascript:;" class="button button-mini button-disabled"><i class="iconfont icon-lajixiang"></i>删除订单</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="fn-clear order">
                    <div class="img fn-left"><img src="<?php echo htmlentities($rs['item']['img']); ?>?x-oss-process=style/80" /></div>
                        <a href="<?php echo url('fastshop/item/edit',['id'=>$rs['item']['item_id']]); ?>" class="info fn-left fn-f14"><?php echo htmlentities($rs['item']['name']); if($rs['is_entrust']): if($rs['fusion_state'] == 1): ?>
                                <p class="gray"><span class="badge">寄卖中</span></p>
                            <?php else: ?>
                                <p class="gray"><span class="badge bg-red">已提货</span></p>
                            <?php endif; else: ?> 
                            <p class="gray"><span class="badge">待提货</span></p>
                        <?php endif; ?>
                    </a>                    
                    <div class="number fn-right">￥<?php echo htmlentities($rs['item']['amount']); ?></div>
                </div>
                <?php foreach($rs['gift'] as $key => $vo): ?>
                <div class="fn-clear order">
                    <div class="img fn-left"><img src="<?php echo htmlentities($vo['img']); ?>" /></div>
                    <a href="<?php echo url('fastshop/item/edit',['id'=>$vo['item_id']]); ?>" class="info fn-left fn-f14"><?php echo htmlentities($vo['name']); if($rs['is_entrust']): if($rs['fusion_state'] == 1): ?>
                                <p class="gray"><span class="badge bg-red">已提货</span></p>
                            <?php else: if($rs['entrust'][$key] == true): ?>
                                    <p class="gray"><span class="badge">寄卖中</span></p>
                                <?php else: ?>
                                    <p class="gray"><span class="badge bg-red">已提货</span></p>
                                <?php endif; ?>
                            <?php endif; else: ?> 
                            <p class="gray"><span class="badge">待提货</span></p>
                        <?php endif; ?>
                    </a>
                    <div class="number fn-right">￥<?php echo htmlentities($vo['sale_price']); ?></div>
                </div>
                <?php endforeach; ?>
            </td>
            <td class="fn-tac">￥<?php echo htmlentities($rs['order_amount']); ?></td>
            <td class="fn-tac">
                <?php if($rs['is_del'] ==1): ?>
                <span class="badge">已删除</span>
                <?php else: if($rs['status'] == 1): ?>
                        <span class="badge">已完成</span>
                    <?php else: if($rs['paid_at']): if($rs['is_point']): ?><span class="badge bg-yellow">积分付</span><?php else: ?><span class="badge bg-yellow">钱支付</span><?php endif; if($rs['express_status']): ?>
                                <span class="badge bg-green">已发货</span>
                            <?php else: if($rs['is_entrust']): ?>
                                    <span class="badge bg-blue">待发货</span>
                                <?php else: ?>
                                    <span class="badge bg-yellow">待确认</span>
                                <?php endif; ?>  
                            <?php endif; else: ?>
                            <span class="badge bg-red">待付款</span>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
        </tr>
    </tbody>
    <?php endforeach; ?>
</table>
<?php echo $lists; ?>
<style type="text/css">
    .order {border-bottom: 1px #e9ecf3 solid}
    .order:first-child{background: #ebedf5}
    .order:last-child{border-bottom:none}
    .order div {margin: 5px;}
    .order .img {width: 80px;height: 80px;overflow: hidden;border: 1px dotted #e9ecf3;padding: 2px}
    .order .img img {width: 78px;}
    .order .info {line-height: 25px;margin-top: 10px;display: block;}
    .order .info .gray {color: #9e9e9e}
    .order .number {line-height: 50px;margin: 10px 20px;}
</style>
<script type="text/javascript">
    Do('base', 'layer','form','date',function () {
        $('#form').isForm({types:1});
        $(".bar").click(function() {
            var url = $(this).attr('url');
            var msg = $(this).attr('msg');
            tools_submit({action:url,msg:msg})
        })
    })
</script></div>
</body>
</html>