<?php /*a:4:{s:68:"D:\system\phpEnv\www\heyue.com\app\admin\view\cms\content\index.html";i:1751504910;s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\layout\default.html";i:1753931706;s:62:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\meta.html";i:1753931706;s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\modules.html";i:1753931716;}*/ ?>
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
<div class="layui-card">
    <div class="layui-card-body">
        <table
            class="layui-hide"
            id="content"
            data-operate-edit="<?php echo $auth->check('cms.content/edit'); ?>"
            data-operate-del="<?php echo $auth->check('cms.content/del'); ?>"></table>
    </div>
</div>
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
        class="layui-btn layui-bg-blue btn-disabled disabled <?php echo $auth->check('cms.content/edit')?'':'hide'; ?>"
        lay-event="edit">
        <i class="fa fa-pencil"></i>
        <?php echo __('Edit'); ?>
    </button>
    <button class="layui-btn layui-bg-red btn-disabled disabled" lay-event="del">
        <i class="fa fa-trash"></i>
        <?php echo __('Del'); ?>
    </button>
    <a
        href="<?php echo url('cms.content/copy',['mcode'=>$mcode]); ?>"
        class="layui-btn btn-copy btn-disabled disabled <?php echo $auth->check('cms.content/copy')?'':'hide'; ?>">
        <i class="fa fa-copy"></i>
        <?php echo __('Copy'); ?>
    </a>
    <a
        href="<?php echo url('cms.content/move',['mcode'=>$mcode]); ?>"
        class="layui-btn btn-move btn-disabled disabled <?php echo $auth->check('cms.content/move')?'':'hide'; ?>">
        <i class="fa fa-magnet"></i>
        <?php echo __('Move'); ?>
    </a>
</script>

<script>
    layui.use(["badou","changeLang"], function () {
        var bdTable = layui.bdTable;
        var table = layui.table;
        var layer = layui.layer;
        var dropdown = layui.dropdown;
        var badou = layui.badou;
        var laytpl = layui.laytpl;
        var form = layui.form;
        var changeLang=layui.changeLang;
        badou.http.config.open.area = ["100%", "100%"];

        bdTable.api.init({
            table: table,
            extend: {
                index_url: "cms.content/index?mcode=<?php echo $mcode; ?>",
                add_url: "cms.content/add?mcode=<?php echo $mcode; ?>",
                edit_url: "cms.content/edit?mcode=<?php echo $mcode; ?>",
                del_url: "cms.content/del?mcode=<?php echo $mcode; ?>",
                multi_url: "cms.content/multi?mcode=<?php echo $mcode; ?>",
                table: "cms_content",
            },
        });
        bdTable.render({
            elem: "#content",
            url: bdTable.extend.index_url,
            pk: "id",
            even: true,
            sortName:'sorting asc,id desc',
            searchFormVisible: true,
            toolbar: "#toolbar",
            page: true,
            cols: [
                [
                    { type: "checkbox" },
                    { field: "id", title: "ID", width: 80, sort: true },
                    { field: "scode", hide: true, title: __("Scode"), width: 90, operate: false },
                    { field: "contentsort.name", title: __("Scode name"), width: 150 },
                    { field: "title", title: __("Title") },
                    { field: "ico", title: __("Ico"), width: 80, templet: bdTable.api.formatter.image, operate: false },
                    {
                        field: "date",
                        title: __("Release time"),
                        width: 180,
                        templet: bdTable.api.formatter.datetime,
                        operate: "RANGE",
                        searchType: "time",
                    },
                    {
                        field: "sorting",
                        title: __("Sorting"),
                        width: 80,
                    },
                    {
                        field: "status",
                        title: __("Status"),
                        width: 80,
                        searchList: { 0: __("Off"), 1: __("On") },
                        templet: bdTable.api.formatter.switch,
                    },
                    {
                        field: "istop",
                        title: __("Istop"),
                        width: 80,
                        searchList: { 0: __("Off"), 1: __("On") },
                        templet: bdTable.api.formatter.switch,
                    },
                    {
                        field: "isrecommend",
                        title: __("Isrecommend"),
                        width: 80,
                        searchList: { 0: __("Off"), 1: __("On") },
                        templet: bdTable.api.formatter.switch,
                    },
                    {
                        field: "isheadline",
                        title: __("Isheadline"),
                        width: 80,
                        searchList: { 0: __("Off"), 1: __("On") },
                        templet: bdTable.api.formatter.switch,
                    },
                    { field: "visits", title: __("Visits"), width: 80 },
                    { title: __("Operate"), align: "center", width: 150, templet: bdTable.api.formatter.operate },
                ],
            ],
            done: function(res, curr, count){
                changeLang({
                    table:bdTable
                });
            }
        });

        // 移动&复制
        $(document).on("click", ".btn-move,.btn-copy", function () {
            var that = this;
            if ($(this).hasClass("disabled")) {
                return false;
            }
            var table = bdTable.initTable;
            var ids = bdTable.api.selectedids();
            if (ids.length === 0) {
                layer.msg(__("Please select at least one item"));
                return false;
            }
            var idarr = [];
            $.each(ids, function (i, v) {
                idarr.push(v[table.config.pk]);
            });
            var url = $(this).attr("href") + "&ids=" + idarr.join(",");
            var title=$(this).text()

            badou.api.open(url, title, {
                area: ["550px", "500px"],
            });
            return false;
        });
    });
</script>


</body>
</html>