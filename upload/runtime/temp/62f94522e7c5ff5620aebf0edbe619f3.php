<?php /*a:2:{s:58:"E:\gitee\upload\application\fastshop\view\group\index.html";i:1557373392;s:53:"E:\gitee\upload\application\fastshop\view\layout.html";i:1559528887;}*/ ?>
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
    <button class="button button-blue openwin" url="<?php echo url('group/add'); ?>"><i class="iconfont icon-list_icon"></i>选择商品</button>
</div>
<table class="table table-border">
    <thead>
        <tr>
            <th class="fn-tac w100">操作</th>
            <th class="fn-tac w100">￥团购价</th>  
            <th class="fn-tac w100">几人团</th>          
            <th class="fn-tac w80">商品名称</th>
            <th></th>
            <th class="w100 fn-tar">￥销售价</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($lists as $vo): ?><tr>
            <td class="fn-tac">
                <a class="button isDel" url="<?php echo url('group/delete',['id'=>$vo['id']]); ?>"href="javascript:;" title="删除">
                    <i class="iconfont icon-lajixiang"></i>删除
                </a>
            </td>
            <td class="fn-tac"><input name="sort" class="w80 input fn-tac" type="text" value="<?php echo htmlentities($vo['amount']); ?>" id="<?php echo htmlentities($vo['id']); ?>" /></td> 
            <td class="fn-tac"><input name="hao_people" class="w80 input fn-tac" type="text" value="<?php echo htmlentities($vo['hao_people']); ?>" id="<?php echo htmlentities($vo['id']); ?>" /></td>           
            <td class="fn-tac"><img src="<?php echo htmlentities($vo['item']['img']); ?>?x-oss-process=style/80" class="w60" /></td>
            <td><?php echo htmlentities($vo['item']['name']); ?></td>
            <td class="fn-tar">￥<?php echo htmlentities($vo['item']['sell_price']); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php echo $lists; ?>
<script type="text/javascript">
    Do('base', 'layer', function () {
        $('.isDel').isDel();
        sort("<?php echo url('group/amount'); ?>");
        //修改价格
        $("input[name='hao_people']").change(function () {
            var id = $(this).attr('id');
            var value = $(this).val();
            var url = "<?php echo url('group/hao_people'); ?>";
            $.post(url, { id: id, sort: value }, function (data) {
                if (data.code == 200) {
                    layer.msg(data.msg, { time: 300 }, function () { window.location.reload(); });
                } else {
                    layer.msg(data.msg);
                }
            })
        });
        $(".openwin").click(function () {
            var url = $(this).attr('url');
            var index = parent.layer.getFrameIndex(window.name);
            parent.layer.open({
                type: 2, maxmin: false, area: ['60%', '70%'], content: url, end: function () {
                    window.location.reload()
                }
            });
        });
    })
</script></div>
</body>
</html>