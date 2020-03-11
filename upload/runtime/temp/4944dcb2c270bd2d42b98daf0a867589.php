<?php /*a:2:{s:62:"E:\gitee\upload\application\popupshop\view\category\index.html";i:1571142937;s:54:"E:\gitee\upload\application\popupshop\view\layout.html";i:1571150140;}*/ ?>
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
<div id="actionbar"  class="button-group">
    <a href="<?php echo url('popupshop/category/add',['parent_id'=>$parent_id]); ?>" class="button button-blue"> <i class="iconfont icon-add_icon"></i>增加</a>
    <a href="javascript:;" class="button bar" url="<?php echo url("popupshop/category/alldelete"); ?>" msg="【删除】您确定要删除当前分类? " issale="0"><i class="iconfont icon-lajixiang"></i>删除</a> 
</div>
<table class="table">
    <thead>
        <tr>
            <th class="w60 fn-tac">#</th>
            <th class="w40 fn-tac"><input type="checkbox" onclick="CheckAll(this)"></th>
            <th class="w60 fn-tac">排序</th>
            <th class="w140"><i class="iconfont icon-sousuoleimu"></i>分类名称</th>
            <th>分类别名(商品)</th>
            <th class="w100 fn-tac">分类属性</th>
            <th class="w140">更新时间</th>
            <th class="w160 fn-tac">操作</th>

        </tr>
    </thead>
    <tbody>
        <?php foreach($lists as $vo): ?>
        <tr>
            <td class="fn-tac"><a href="<?php echo url('popupshop/item/index',['keyword'=>'*'.$vo['id']]); ?>"><?php echo htmlentities($vo['id']); ?></a></td>
            <td class="fn-tac"><input name="ids[]" type="checkbox" value="<?php echo htmlentities($vo['id']); ?>"></td>
            <td class="fn-tac"><input name="sort" class="fn-tac w40 input input-mini" type="text" value="<?php echo htmlentities($vo['sort']); ?>" id="<?php echo htmlentities($vo['id']); ?>" /></td>
            <td><i class="iconfont icon-list_icon"></i><a href="<?php echo url('popupshop/category/index',['parent_id'=>$vo['id']]); ?>"><?php echo htmlentities($vo['title']); ?></a></td>
            <td><?php echo htmlentities($vo['name']); ?></td>
            <td class="fn-tac"><?php if($vo['types']): ?><span class="badge bg-green">首页推荐</span><?php else: ?><span class="badge">默认分类</span><?php endif; ?></td>
            <td><?php echo htmlentities(date('Y-m-d H:i',!is_numeric($vo['update_time'])? strtotime($vo['update_time']) : $vo['update_time'])); ?></td>
            <td class="button-group fn-tac">
                <a class="button" href="<?php echo url('popupshop/category/edit',array('id'=>$vo['id'])); ?>"><i class="iconfont icon-edit"></i>编辑</a>
                <a class="button isDel" url="<?php echo url('popupshop/category/delete',array('id'=>$vo['id'])); ?>" href="javascript:;"><i class="iconfont icon-lajixiang"></i>删除</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php echo $lists; ?>
<script type="text/javascript">
    Do('base', 'layer', function () {
        $('.isDel').isDel();
        sort("<?php echo url('popupshop/category/sort'); ?>");
        $(".bar").click(function() {
            var url = $(this).attr('url');
            var msg = $(this).attr('msg');
            tools_submit({action:url,msg:msg})
        })
    })
</script></div>
</body>
</html>