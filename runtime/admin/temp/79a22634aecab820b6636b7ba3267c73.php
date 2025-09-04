<?php /*a:4:{s:66:"D:\system\phpEnv\www\heyue.com\app\admin\view\cms\models\edit.html";i:1751504910;s:62:"D:\system\phpEnv\www\heyue.com\app\admin\view\layout\form.html";i:1753931706;s:62:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\meta.html";i:1753931706;s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\modules.html";i:1753931716;}*/ ?>
<!--
	thinkphp layout 模板布局
	https://doc.thinkphp.cn/@think-template/mubanbuju.html
-->
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="/assets/libs/bootstrap/bootstrap.min.css">
<link rel="stylesheet" href="/assets/libs/pear/dist/css/pear.css" />
<link rel="stylesheet" href="/assets/libs/pear/dist/css/loader.css" />
<link rel="stylesheet" href="/assets/libs/font-awesome/css/font-awesome.min.css" />
<link rel="stylesheet" href="/assets/css/admin.css" />
<link rel="stylesheet" href="/assets/css/admin.dark.css" />
<!-- <link rel="stylesheet" href="/assets/css/variables.css" /> -->
<!-- <link rel="stylesheet" href="/assets/css/reset.css" /> -->
<link rel="stylesheet" href="/assets/css/badouadmin.min.css" />
<link rel="stylesheet" href="/assets/libs/jstree/themes/default/style.min.css" />
<script type="text/javascript">
	var Config = <?php echo json_encode($config); ?>;
</script>
<!-- 依 赖 脚 本 -->
<script src="/assets/libs/jquery.min.js"></script>
<script src="/assets/libs/layui/layui.js"></script>
<script src="/assets/libs/pear/dist/pear.js"></script>
<script src="/assets/libs/badouadmin/index.js"></script>
<script src="/assets/libs/jstree/jstree.min.js"></script>
<!-- 加载插件模块的css 与 js 文件 -->
<!-- upgrade start -->
<style>
    .upgrade a{
        height: 24px;
        line-height: 24px;
        border-radius: 12px;
        padding: 0 12px;
        cursor: pointer;
        color:#f39c13 !important;
        background-color:rgb(253.8, 245.1, 231.4) ;
        border-color: rgb(252.6, 235.2, 207.8);
        font-size: 12px !important;
        margin:0 15px;
    }
    .pear-admin-dark .layui-header .layui-nav .layui-nav-item.upgrade a{
        color:#f39c13 !important;
    }
</style>
<!-- upgrade end -->
</head>
<body class="badouadmin-theme badouadmin-form-body">
	
<form class="layui-form" method="post">
    <?php echo token_field(); ?>
    <div class="layui-form-item">
        <label class="layui-form-label">名称</label>
        <div class="layui-input-block">
            <input type="text" name="row[name]" value="<?php echo $row['name']; ?>" required  lay-verify="required" placeholder="请输入输入框内容" autocomplete="off" class="layui-input">
        </div>
    </div>
    <div class="layui-form-item">
        <label class="layui-form-label">类型</label>
        <div class="layui-input-block">
            <input type="radio" name="row[type]" value="1" title="单页" <?php if($row['type']==1): ?>checked<?php endif; ?> lay-filter="type">
            <input type="radio" name="row[type]" value="2" title="列表"  <?php if($row['type']==2): ?>checked<?php endif; ?> lay-filter="type">
        </div>
    </div>
    <div class="layui-form-item">
        <label class="layui-form-label">URL名称</label>
        <div class="layui-input-block">
            <input type="text" name="row[urlname]" value="<?php echo $row['urlname']; ?>" placeholder="请输入输入框内容" autocomplete="off" class="layui-input">
        </div>
    </div>
    <div class="layui-form-item">
        <label class="layui-form-label">列表页模板</label>
        <div class="layui-input-block">
            <input type="text" name="row[listtpl]" value="<?php echo $row['listtpl']; ?>" placeholder="请输入输入框内容" autocomplete="off" class="layui-input">
        </div>
    </div>
    <div class="layui-form-item">
        <label class="layui-form-label">内容页模板</label>
        <div class="layui-input-block">
            <input type="text" name="row[contenttpl]" value="<?php echo $row['contenttpl']; ?>" placeholder="请输入输入框内容" autocomplete="off" class="layui-input">
        </div>
    </div>

    <div class="layui-form-item">
        <label class="layui-form-label">状态 </label>
        <div class="layui-input-block">
            <input type="radio" name="row[status]" value="1" title="正常" <?php if($row['status']=='1'): ?>checked<?php endif; ?>>
            <input type="radio" name="row[status]" value="0" title="隐藏" <?php if($row['status']=='0'): ?>checked<?php endif; ?>>
        </div>
    </div>
    <div class="layui-form-item layer-footer hide">
        <div class="layui-input-block">
            <button class="layui-btn pear-btn-primary layui-btn-sm disabled" lay-submit>立即提交</button>
            <button type="reset" class="layui-btn layui-btn-primary layui-btn-sm">重置</button>
        </div>
    </div>
</form>

<script>
    layui.use(['badou'],function () {
        var bdForm = layui.bdForm;
        bdForm.api.bindevent($("form.layui-form"));
    })
</script>
</body>
</html>