<?php /*a:2:{s:58:"E:\gitee\upload\application\fastshop\view\times\index.html";i:1552360459;s:53:"E:\gitee\upload\application\fastshop\view\layout.html";i:1559528887;}*/ ?>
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
<div id="actionbar">
    <a href="<?php echo url('times/add'); ?>" class="button button-blue"> <i class="iconfont icon-add_icon"></i>增加</a>
</div>
<table class="table">
    <thead>
        <tr>
            <th class="w40 fn-tac"><input type="checkbox" onclick="CheckAll(this)"></th>
            <th class="w60 fn-tac">排序</th>
            <th>名称</th>
            <th class="w90 fn-tac">操作</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($lists as $vo): ?>
        <tr>
            <td class="fn-tac"><input name="ids[]" type="checkbox" value="<?php echo htmlentities($vo['id']); ?>"></td>
            <td class="fn-tac"><input name="sort" class="fn-tac w40 input input-mini" type="text" value="<?php echo htmlentities($vo['sort']); ?>" id="<?php echo htmlentities($vo['id']); ?>" /></td>
            <td><i class="iconfont icon-edit"></i><a href="<?php echo url('times/edit',array('id'=>$vo['id'])); ?>"><?php echo htmlentities($vo['name']); ?></a></td>
            <td class="fn-tac"><a class="button isDel" url="<?php echo url('times/delete',array('id'=>$vo['id'])); ?>" href="javascript:;"><i class="iconfont icon-lajixiang"></i>删除</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php echo $lists; ?>
<script type="text/javascript">
    Do('base', 'layer', function () {
        $('.isDel').isDel();
        sort("<?php echo url('times/sort'); ?>");
    })
</script></div>
</body>
</html>