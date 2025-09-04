<?php /*a:4:{s:73:"D:\system\phpEnv\www\heyue.com\app\admin\view\cms\content_sort\index.html";i:1751510954;s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\layout\default.html";i:1753931706;s:62:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\meta.html";i:1753931706;s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\modules.html";i:1753931716;}*/ ?>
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
	
<script src="/modules/cms/js/change_lang.js"></script>
<!-- 表格左侧按钮 toolbar  -->
<script type="text/html" id="toolbar">
    <a href="javascript:;" lay-event="refresh" class="layui-btn btn-refresh layui-bg-black">
        <i class="fa fa-refresh"></i>
    </a>
    <button class="layui-btn layui-btn-primary layui-border-black" id="changeLang">
        <span class="lang-title"><?php echo $area_title; ?></span>
        <i class="layui-icon layui-icon-down layui-font-12"></i>
    </button>
    <button class="layui-btn btn-theme-color" lay-event="add">
        <i class="fa fa-plus"></i>
        <?php echo __('Add'); ?>
    </button>
    <button
        class="layui-btn layui-bg-blue btn-disabled disabled <?php echo $auth->check('cms.content_sort/edit')?'':'hide'; ?>"
        lay-event="edit">
        <i class="fa fa-pencil"></i>
        <?php echo __('Edit'); ?>
    </button>
    <button class="layui-btn layui-bg-red btn-disabled disabled" lay-event="del">
        <i class="fa fa-trash"></i>
        <?php echo __('Del'); ?>
    </button>
    <a href="<?php echo url('cms.content_sort/batchadd'); ?>" class="layui-btn layui-bg-green btn-dialog" data-area='["60%","80%"]'>
        <i class="fa fa-plus-square"></i>
        <?php echo __('Batchadd'); ?>
    </a>
    <button class="layui-btn" id="expandAll">
        <i class="fa fa-plus"></i>
        <?php echo __('Expendall'); ?>
    </button>
</script>

<div class="layui-card">
    <div class="layui-card-body">
        <table
            class="layui-hide"
            id="content_sort"
            data-operate-edit="<?php echo $auth->check('cms.content_sort/edit'); ?>"
            data-operate-del="<?php echo $auth->check('cms.content_sort/del'); ?>"></table>
    </div>
</div>

<script>
    layui.use(["badou","changeLang"], function () {
        var bdTable = layui.bdTable;
        var treeTable = layui.treeTable;
        var badou = layui.badou;
        var changeLang = layui.changeLang;
        badou.http.config.open.area = ["100%", "100%"];
        bdTable.api.init({
            table: treeTable,
            extend: {
                index_url: "cms.content_sort/index",
                add_url: "cms.content_sort/add",
                edit_url: "cms.content_sort/edit",
                del_url: "cms.content_sort/del",
                multi_url: "cms.content_sort/multi",
                table: "cms_content_sort",
            },
        });
        bdTable.render({
            elem: "#content_sort",
            pk: "scode",
            even: true,
            sortName:'sorting asc,id desc',
            toolbar: "#toolbar",
            commonSearch: false,
            tree: {
                customName: {
                    children: "childlist",
                    pid: "pcode",
                    id: "scode",
                },
                view: {
                    showIcon: false,
                },
                // 取消联动
                data: {
                    cascade: "none",
                },
            },
            cols: [
                [
                    { type: "checkbox" },
                    { field: "scode", title: "ID", width: 80, sort: true },
                    { field: "name", title: "栏目名称", operate: "like" },
                    { field: "filename", title: "URL名称", width: 150 },
                    {
                        field: "models.name",
                        title: "模型",
                        width: 150,
                        templet: function (d) {
                            var colorArr = ["red", "orange", "green", "blue", "purple", "black"];
                            var colorIndex = d.mcode % colorArr.length;
                            var color = colorArr[colorIndex];
                            if (d.models) {
                                return '<span class="layui-badge layui-bg-' + color + '">' + d.models.name + "</span>";
                            } else {
                                return "-";
                            }
                        },
                    },
                    { field: "listtpl", title: "列表页模板", width: 150 },
                    { field: "contenttpl", title: "详情页模板", width: 150 },
                    { field: "outlink", title: "跳转链接", width: 150 },
                    { field: "sorting", title: "排序", width: 100 },
                    {
                        field: "status",
                        title: "状态",
                        width: 100,
                        templet: bdTable.api.formatter.switch,
                    },
                    { title: "操作", width: 190, align: "center", templet: bdTable.api.formatter.operate },
                ],
            ],
            done: function(res, curr, count){
                changeLang({
                    table:bdTable
                });
            }
        });

        // 展开全部
        $(document).on("click", "#expandAll", function () {
            var btn = $(this);
            var isExpanded = btn.hasClass("expanded");
            if (isExpanded) {
                treeTable.expandAll("content_sort", false);
                btn.removeClass("expanded");
                btn.html('<i class="fa fa-plus"></i> <?php echo __("Expendall"); ?>');
            } else {
                treeTable.expandAll("content_sort", true);
                btn.addClass("expanded");
                btn.html('<i class="fa fa-minus"></i> <?php echo __("Collapseall"); ?>');
            }
        });
    });
</script>




</body>
</html>