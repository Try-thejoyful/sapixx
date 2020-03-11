<?php /*a:2:{s:64:"E:\gitee\upload\application\popupshop\view\sale_order\index.html";i:1575556504;s:54:"E:\gitee\upload\application\popupshop\view\layout.html";i:1571150140;}*/ ?>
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
    <?php if($status == 4): ?>
    <div class="fn-left">
        <a href="javascript::" class="button button-blue bar" url="<?php echo url("popupshop/saleOrder/alldelete"); ?>" msg="【彻底删除】选择商品" issale="0">清空回收站</a>
    </div>
    <?php endif; if($status != 4): ?>
    <div class="fn-left">
        <a href="<?php echo url('popupshop/saleOrder/excel',['status' => $status,'starttime' => date('Y-m-d',$starttime),'endtime' => date('Y-m-d',$endtime)]); ?>" class="button button-green">导出表格</a>
    </div>
    <?php endif; ?>
    <div class="fn-right pl5">
        <form id="form" action="<?php echo url('popupshop/saleOrder/index'); ?>" method="get">
            <input type="hidden" name="status" value="<?php echo htmlentities($status); ?>" />
            <input readonly placeholder="开始时间" class="input ui-date w100" type="text" name="starttime" value="<?php if($starttime): ?><?php echo htmlentities(date("Y-m-d",!is_numeric($starttime)? strtotime($starttime) : $starttime)); ?><?php endif; ?>" /> 至 
            <input readonly placeholder="结束时间" class="input ui-date w100" type="text" name="endtime" value="<?php if($endtime): ?><?php echo htmlentities(date("Y-m-d",!is_numeric($endtime)? strtotime($endtime) : $endtime)); ?><?php endif; ?>" />
            <input placeholder="订单编号" class="input w150" type="text" name="keyword" value="<?php echo htmlentities($keyword); ?>" />
            <input type="submit" value="搜索" class="button button-blue" />
        </form>
    </div>
    <div class="fn-right button-group">
        <a href="<?php echo url('popupshop/saleOrder/index'); ?>" class="button <?php if(!$status): ?> button-green<?php endif; ?>">全部商品</a>
        <a href="<?php echo url('popupshop/saleOrder/index',['status'=>1]); ?>" class="button <?php if($status ==1): ?> button-green<?php endif; ?>">未付款</a>
        <a href="<?php echo url('popupshop/saleOrder/index',['status'=>2]); ?>" class="button <?php if($status ==2): ?> button-green<?php endif; ?>">已付款</a>
        <a href="<?php echo url('popupshop/saleOrder/index',['status'=>3]); ?>" class="button <?php if($status ==3): ?> button-green<?php endif; ?>">已发货</a>
        <a href="<?php echo url('popupshop/saleOrder/index',['status'=>5]); ?>" class="button <?php if($status ==5): ?> button-green<?php endif; ?>">已结单</a>
        <a href="<?php echo url('popupshop/saleOrder/index',['status'=>4]); ?>" class="button <?php if($status ==4): ?> button-green<?php endif; ?>">回收站</a>
    </div>
</div>
<div class="cards">
    <div class="card green">
        <div class="fn-left"><i class="iconfont icon-my_icon"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities($count); ?></div><div class="text">总数量</div></div>
    </div>
    <div class="card yellow">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($no_payment)); ?></div><div class="text">未付款金额</div></div>
    </div>
    <div class="card yellow">
        <div class="fn-left"><i class="iconfont icon-renminbi1688"></i></div>
        <div class="fn-right fn-tar"><div class="num"><?php echo htmlentities(money($payment)); ?></div><div class="text">已付款金额</div></div>
    </div>
</div>
<table class="pure-table">
    <thead>
        <tr>
            <th>订单详情</th>
            <th class="w100 fn-tac">订单金额</th>
            <th class="w100 fn-tac">交易状态</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($order as $order_no => $rs): ?>
        <tr class="pure-table-title">
            <td colspan="5" class="fn">
            <div class="fn-left">
                <?php echo htmlentities($rs['order_starttime']); ?></span>&nbsp;&nbsp;订单号: <a href="javascript:openwin('<?php echo url('popupshop/saleOrder/view',['order_no' => $rs['order_no']]); ?>')"><?php echo htmlentities($rs['order_no']); ?></a>
            </div>
            <div class="fn-right button-group">
                <?php if($rs['status']): ?>
                    <a href="javascript:;" class="button button-mini button-disabled">结束订单</a>
                <?php else: if($rs['paid_at']): if($rs['express_status'] == 0): ?>
                            <a href="javascript:;" url="<?php echo url('popupshop/saleOrder/sendgoods',['order_no' =>$rs['order_no']]); ?>" class="win button button-red button-mini">订单发货</a>
                        <?php else: ?>
                            <a href="javascript:;" class="button button-mini button-green bar" url="<?php echo url('popupshop/saleOrder/completion',['order_no'=>$rs['order_no'],'status' => $status]); ?>" msg="您确定要改为已签收">确认签收</a>
                        <?php endif; else: ?>
                        <a href="javascript:;" class="button button-mini button-green bar" url="<?php echo url('popupshop/saleOrder/force_completion',['order_no'=>$rs['order_no'],'status' => $status]); ?>" msg="您确定要结束当前订单">结束订单</a>
                    <?php endif; ?>
                <?php endif; if($rs['is_del'] == 0 && $rs['paid_at'] == 0): ?>
                    <a href="javascript:;" class="button button-mini button-violet bar" url="<?php echo url('popupshop/saleOrder/delete',['order_no'=>$rs['order_no'],'status' => $status]); ?>" msg="确认要删除当前订单">删除订单</a>
                <?php else: ?>
                    <a href="javascript:;" class="button button-mini button-disabled">删除订单</a>
                <?php endif; ?>
            </div>
            </td>
        </tr>
        <tr>
            <td>
                <?php foreach($rs['orderList'] as $key => $vo): ?>
                <div class="fn-clear order">
                    <div class="img fn-left"><img src="<?php echo htmlentities($vo['img']); ?>" /></div>
                    <div class="info fn-left fn-f14">
                       <p><?php echo htmlentities($vo['name']); ?></p>
                       <p class="gray"><?php echo htmlentities($vo['note']); ?></p>
                        <?php if($rs['paid_at'] == 1): if($rs['is_entrust']): if($vo['is_sales']): ?>
                                    <p class="badge blue">提货</p>
                                <?php else: if($vo['is_entrust']): ?>
                                        <p class="badge bg-blue">寄卖</p>
                                    <?php else: ?> 
                                        <p class="badge bg-green">提货</p>
                                    <?php endif; ?>
                                <?php endif; else: ?>
                                <p class="badge bg-yellow">待确认</p>
                            <?php endif; else: ?>
                            <p class="badge bg-red">未付款</p>
                        <?php endif; ?>
                    </div>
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
                    <?php else: if($rs['paid_at']): if($rs['express_status']): ?>
                                <span class="badge bg-green">已发货</span>
                            <?php else: ?>
                                <span class="badge bg-blue">待发货</span>
                            <?php endif; else: ?>
                            <span class="badge bg-red">待付款</span>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php echo $lists; ?>
<style type="text/css">
    .order {border-bottom: 1px #e9ecf3 solid;display: flex;}
    .order:last-child{border-bottom:none}
    .order div {margin: 5px;}
    .order .img {width: 80px;height: 80px;overflow: hidden;border: 1px dotted #e9ecf3;padding: 2px;}
    .order .img img {width: 78px;}
    .order .info {line-height: 25px;margin-top: 10px;display: block;flex: 1px;}
    .order .info .gray {color: #9e9e9e;font-size: 12px;}
    .order .number {line-height: 50px;margin: 10px 20px;}
</style>
<script type="text/javascript">
    Do('base', 'layer','form','date', function () {
        $('#form').isForm({types:1});
        $('.win').win({reload:1});
        $(".bar").click(function() {
            var url = $(this).attr('url');
            var msg = $(this).attr('msg');
            tools_submit({action:url,msg:msg})
        })
    })
</script></div>
</body>
</html>