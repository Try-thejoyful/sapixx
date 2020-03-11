<?php /*a:2:{s:65:"E:\gitee\upload\application\system\view\admin\miniapp\select.html";i:1569206320;s:55:"E:\gitee\upload\application\system\view\admin\main.html";i:1556618764;}*/ ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="renderer" content="webkit">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<title><?php echo htmlentities($web['name']); ?> - <?php echo htmlentities($web['title']); ?></title>
<link rel="stylesheet" type="text/css" href="/common/base/base.css" /><link rel="stylesheet" type="text/css" href="/common/admin/style.css" /><script type="text/javascript" src="/common/js/do.js"></script><script type="text/javascript" src="/common/js/package.js"></script><script type="text/javascript" src="/common/admin/common.js"></script>
</head>
<body>
<div id="main">

<table class="table table-border">
<thead>
    <tr>
        <th class="w100 fn-tac">操作</th>
        <th class="w120"></th>
        <th>应用名称</th>
        <th class="w60">版本</th>
        <th class="w100 fn-tar">活动价</th>
        <th class="w100 fn-tar">市场价</th>
        <th class="w70 fn-tac">状态</th>
    </tr>
</thead>
<tbody>
<?php foreach($list as $rs): ?>
    <tr>
        <td class="fn-tac">
            <a href="javascript:;" class="button" title="选择" data-id="<?php echo htmlentities($rs['id']); ?>"><i class="iconfont icon-affirm_icon"></i>选择</a>
        </td>
        <td class="fn-tac"><img src="/static/<?php echo htmlentities($rs['miniapp_dir']); ?>/logo.png" class="w80"></td>
        <td><?php echo htmlentities($rs['title']); ?></td>
        <td><?php echo htmlentities($rs['version']); ?></td>
        <td class="fn-tar">￥<?php echo htmlentities($rs['sell_price']); ?></td>
        <td class="fn-tar">￥<?php echo htmlentities($rs['market_price']); ?></td>
        <td class="fn-tac li"><?php if($rs['is_lock']): ?><span class="badge bg-red">锁定</span><?php else: ?><span class="badge">正常</span><?php endif; ?></td>
    </tr>
<?php endforeach; ?>
</tbody>
</table>
<div class="page"><?php echo $list; ?></div>
<script type="text/javascript">
    Do('base','layer',function(){
        var index = parent.layer.getFrameIndex(window.name);
        $('.button').click(function(){
            var member_id = $(this).attr('data-id');
            parent.$("#iframe").contents().find("#<?php echo htmlentities($input); ?>").val(member_id);  
            parent.layer.close(index); 
        });
    })
</script></div>
</body>
</html>