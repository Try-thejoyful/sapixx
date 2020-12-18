<?php /*a:2:{s:61:"E:\gitee\upload\application\system\view\cms\themes\index.html";i:1587628235;s:57:"E:\gitee\upload\application\system\view\admin\layout.html";i:1586250815;}*/ ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="renderer" content="webkit">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<title><?php echo htmlentities($web['name']); ?> - <?php echo htmlentities($web['title']); ?></title>
<link rel="stylesheet" type="text/css" href="/common/base/base.css" /><link rel="stylesheet" type="text/css" href="/common/admin/style.css" /><script type="text/javascript" src="/common/js/do.js"></script><script type="text/javascript" src="/common/js/package.js"></script><script type="text/javascript" src="/common/admin/common.js"></script>
<script src="/common/base/iconfont.js"></script>
</head>
<body>
<div id="infobar">
    <ul><li><a href="javascript:;"><i class="iconfont icon-home_icon"></i><?php echo htmlentities($web['name']); ?></a></li><?php if(isset($pathMaps)): foreach($pathMaps as $vo): ?><li><a href="<?php echo htmlentities($vo['url']); ?>"> > <?php echo htmlentities($vo['name']); ?> </a></li><?php endforeach; ?><?php endif; ?></ul>
</div>
<div id="wrapper">
<div id="actionbar" class="button-group">
    <a href="javascript:;" url="<?php echo url('cms.themes/createFolder',['folder' => $folder_path]); ?>" class="button button-blue win">新建目录</a>
    <a href="<?php echo url('cms.themes/createFile',['folder' => $folder_path]); ?>" class="button button-green">新建模板</a>
</div>
<table class="pure-table">
    <thead><tr><th class="w80">属性</th><th>模板名称</th><th class="w170">操作</th></tr></thead>
    <tbody>
<?php foreach($files['folder'] as $folder): ?>
    <tr>
        <td><i class="iconfont icon-wallet_icon"></i>目录</td>
        <td><a href="<?php echo url('cms.themes/index',['folder' => $folder_path.$folder]); ?>"><?php echo htmlentities($folder); ?></a></td>
        <td class="button-group">
            <a href="javascript:;" url="<?php echo url('cms.themes/editFolder',['folder' => $folder_path.$folder]); ?>" class="button win"><i class="iconfont icon-edit"></i>改名</a>
            <a href="javascript:;" url="<?php echo url('cms.themes/deleteFolder',['folder' => $folder_path.$folder]); ?>" class="button isDel"><i class="iconfont icon-lajixiang"></i>删除</a>
        </td>
    </tr>
<?php endforeach; foreach($files['file'] as $file): ?>
    <tr>
        <td><i class="iconfont icon-text_icon"></i>文件</td>
        <td><a href="<?php echo url('cms.themes/editFile',['file' => $folder_path.$file]); ?>"><?php echo htmlentities($file); ?></a></td>
        <td class="button-group">
            <a href="<?php echo url('cms.themes/editFile',['file' => $folder_path.$file]); ?>" class="button"><i class="iconfont icon-edit"></i>编辑</a>
            <a href="javascript:;" url="<?php echo url('cms.themes/deleteFile',['file' => $folder_path.$file]); ?>" class="button isDel"><i class="iconfont icon-lajixiang"></i>删除</a>
        </td>
    </tr>
<?php endforeach; ?>
    </tbody>
</table>
<script type="text/javascript">
    Do('base','layer','form','date',function () {
        $(".win").win({area:['600px', '300px'],reload:1});
        $('.isDel').isDel();
    });
</script></div>
</body>
</html>