<?php /*a:4:{s:67:"D:\system\phpEnv\www\heyue.com\app\admin\view\cms\models\index.html";i:1751504910;s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\layout\default.html";i:1753931706;s:62:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\meta.html";i:1753931706;s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\modules.html";i:1753931716;}*/ ?>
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
<body class="pear-container badouadmin-theme">
	

<!-- 表格 -->
<div class="layui-card">
    <div class="layui-card-body">
        <table
            class="layui-hide"
            id="models"
            data-operate-edit="<?php echo $auth->check('cms.models/edit'); ?>"
            data-operate-del="<?php echo $auth->check('cms.models/del'); ?>"></table>
    </div>
</div>
<!-- 表格左侧按钮 toolbar  -->
<script type="text/html" id="toolbar">
    <a href="javascript:;" lay-event="refresh" class="layui-btn btn-refresh layui-bg-black	">
        <i class="fa fa-refresh"></i>
    </a>
    <button class="layui-btn layui-bg-green" lay-event="add">
        <i class="fa fa-plus"></i>
        <?php echo __('Add'); ?>
    </button>
    <button
        class="layui-btn layui-bg-blue btn-disabled disabled <?php echo $auth->check('cms.models/edit')?'':'hide'; ?>"
        lay-event="edit">
        <i class="fa fa-pencil"></i>
        <?php echo __('Edit'); ?>
    </button>
    <button class="layui-btn layui-bg-red btn-disabled disabled <?php echo $auth->check('cms.models/del')?'':'hide'; ?>" lay-event="del">
        <i class="fa fa-trash"></i>
        <?php echo __('Del'); ?>
    </button>
    <a href="<?php echo url('cms.extfield/index'); ?>" class="layui-btn btn-dialog layui-bg-orange <?php echo $auth->check('cms.extfield/index')?'':'hide'; ?>" data-area='["100%","100%"]'>
        <i class="fa fa-list-ul"></i>
        <?php echo __('Field management'); ?>
    </a>
</script>
<script>
    layui.use(["badou"], function () {
        var bdTable = layui.bdTable;
        var table = layui.table;
        var layer = layui.layer;
        var dropdown = layui.dropdown;
        bdTable.api.init({
            table: table,
            extend: {
                index_url: "cms.models/index",
                add_url: "cms.models/add",
                edit_url: "cms.models/edit",
                del_url: "cms.models/del",
                multi_url: "cms.models/multi",
                table: "cms_model",
            },
        });
        bdTable.render({
            elem: "#models",
            url: "<?php echo url('cms.models/index'); ?>",
            pk: "id",
            even: true,
            toolbar: "#toolbar",
            page: true,
            cols: [
                [
                    { type: "checkbox" },
                    { field: "id", title: "ID", width: 80, sort: true },
                    { field: "name", title: __("Name"), width: 300, operate: "LIKE" },
                    {
                        field: "type",
                        title: __("Type"),
                        width: 150,
                        templet: bdTable.api.formatter.label,
                        searchList: Config.type_list,
                        custom: { 1: "blue", 2: "green" },
                    },
                    { field: "urlname", title: __("UrlName"), width: 180 },
                    { field: "listtpl", title: __("Listtpl"), width: 180 },
                    { field: "contenttpl", title: __("Contenttpl"), width: 180 },
                    {
                        field: "status",
                        title: __("Status"),
                        width: 100,
                        searchList: { 0: __("Off"), 1: __("On") },
                        templet: bdTable.api.formatter.switch,
                    },
                    {
                        field: "create_time",
                        title: __("Create time"),
                        width: 200,
                        templet: bdTable.api.formatter.datetime,
                        searchType: "time",
                    },
                    { title: __("Operate"), align: "center", templet: bdTable.api.formatter.operate },
                ],
            ],
        });
    });
</script>


</body>
</html>