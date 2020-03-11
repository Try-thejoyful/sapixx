<?php /*a:2:{s:59:"E:\gitee\upload\application\fastshop\view\banner\index.html";i:1567925569;s:53:"E:\gitee\upload\application\fastshop\view\layout.html";i:1559528887;}*/ ?>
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
    <a href="<?php echo url('fastshop/Banner/add',['group' => $group]); ?>" class="button button-blue"> <i class="iconfont icon-add_icon"></i>增加</a>
</div>
<table class="table">
    <thead>
        <tr>
            <th class="w40 fn-tac"><input type="checkbox" onclick="CheckAll(this)"></th>         
            <th class="w60 fn-tac">排序</th>
            <th class="w90 fn-tac">编辑</th>
            <th class="w150 fn-tac">内容</th>
            <th>链接地址</th>
            <th class="w140">更新时间</th>
            <th class="w90 fn-tac">操作</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($lists as $vo): ?>
        <tr>
            <td class="fn-tac"><input name="sub" type="checkbox" value="<?php echo htmlentities($vo['id']); ?>"></td>
            <td class="fn-tac"><input name="sort" class="fn-tac w40 input input-mini" type="text" value="<?php echo htmlentities($vo['sort']); ?>" id="<?php echo htmlentities($vo['id']); ?>" /></td>
            <td><a class="button" href="<?php echo url('fastshop/banner/edit',['id'=>$vo['id']]); ?>" title="编辑"><i class="iconfont icon-edit"></i>编辑</a></td>
            <td class="fn-tac"><img src="<?php echo htmlentities($vo['picture']); ?>" style="max-width:130px;" /></td>
            <td><?php echo htmlentities(dehtml($vo['link'])); ?></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo['update_time'])? strtotime($vo['update_time']) : $vo['update_time'])); ?></td>
            <td>
                <a class="button isDel" url="<?php echo url('fastshop/banner/delete',array('id'=>$vo['id'])); ?>" href="javascript:;" title="删除"><i class="iconfont icon-lajixiang"></i>删除</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php echo $lists; ?>
<script type="text/javascript">
    Do('base', 'layer', function () {
        $('.isDel').isDel();
        sort("<?php echo url('fastshop/banner/sort'); ?>");
    })
</script></div>
</body>
</html>