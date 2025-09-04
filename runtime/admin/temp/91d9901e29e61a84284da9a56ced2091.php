<?php /*a:4:{s:66:"D:\system\phpEnv\www\heyue.com\app\admin\view\cms\slide\index.html";i:1751504910;s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\layout\default.html";i:1751426320;s:62:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\meta.html";i:1751426320;s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\modules.html";i:1751595520;}*/ ?>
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
<link rel="stylesheet" href="/assets/libs/pear/css/pear.css" />
<link rel="stylesheet" href="/assets/libs/pear/css/loader.css" />
<link rel="stylesheet" href="/assets/libs/font-awesome/css/font-awesome.min.css" />
<link rel="stylesheet" href="/assets/css/admin.css" />
<link rel="stylesheet" href="/assets/css/admin.dark.css" />
<!-- <link rel="stylesheet" href="/assets/css/variables.css" /> -->
<!-- <link rel="stylesheet" href="/assets/css/reset.css" /> -->
<link rel="stylesheet" href="/assets/css/badouadmin.css" />
<link rel="stylesheet" href="/assets/libs/jstree/themes/default/style.min.css" />
<script type="text/javascript">
	var Config = <?php echo json_encode($config); ?>;
</script>
<!-- 依 赖 脚 本 -->
<script src="/assets/libs/jquery.min.js"></script>
<script src="/assets/libs/layui/layui.js"></script>
<script src="/assets/libs/pear/pear.js"></script>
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
</style>
<script>
    layui.use(['badou','toast','layer','laytpl'],function(){
        var toast=layui.toast;
        var laytpl=layui.laytpl;
        var layer=layui.layer;
        var badou=layui.badou

        $(document).on("click", ".btn-frame-upgrade", function () {
            var conflicttpl = document.getElementById('conflicttpl').innerHTML;
            badou.api.ajax({
                url: 'upgrade/upgrade',
            },function(data,res){
                layer.closeAll();
                toast.success({
                    message:res.msg,
                    onClosing:function(){
                        location.reload();
                    }
                })
                return false;
            },function(data,res){
                if(res.code==-1){
                    var conflictlist= laytpl(conflicttpl,{tagStyle:"modern"}).render({conflictlist:data.conflictFiles})
                    layer.confirm(conflictlist, {
                        title: __("Warning"),
                        area:['600px','400px'],
                        btn: [__('Force Update'), __('Cancel')],
                    }, function (index, layero) {
                        badou.api.ajax({
                            url: 'upgrade/upgrade',
                            data:{force:1}
                        },function(res){
                            layer.closeAll();
                            toast.success({
                                message:res.msg,
                                onClosing:function(){
                                    location.reload();
                                }
                            })
                            return false;
                        });
                    });
                    return false;
                }
            });
        });
    })
</script>
<!-- upgrade end -->
</head>
<body class="pear-container badouadmin-theme">
	
<script src="/modules/cms/js/change_lang.js"></script>

<!-- 表格 -->
<div class="layui-card">
    <div class="layui-card-body">
        <table
            class="layui-hide"
            id="slide"
            data-operate-edit="<?php echo $auth->check('cms.slide/edit'); ?>"
            data-operate-del="<?php echo $auth->check('cms.slide/del'); ?>"></table>
    </div>
</div>
<!-- 表格左侧按钮 toolbar  -->
<script type="text/html" id="toolbar">
    <a href="javascript:;" lay-event="refresh" class="layui-btn btn-refresh layui-bg-black	">
        <i class="fa fa-refresh"></i>
    </a>
    <button class="layui-btn layui-btn-primary layui-border-black" id="changeLang">
        <span class="lang-title"><?php echo htmlentities((string) $area_title); ?></span>
        <i class="layui-icon layui-icon-down layui-font-12"></i>
    </button>
    <button class="layui-btn layui-bg-green" lay-event="add">
        <i class="fa fa-plus"></i>
        <?php echo __('Add'); ?>
    </button>
    <button
        class="layui-btn layui-bg-blue btn-disabled disabled <?php echo $auth->check('cms.slide/edit')?'':'hide'; ?>"
        lay-event="edit">
        <i class="fa fa-pencil"></i>
        <?php echo __('Edit'); ?>
    </button>
    <button class="layui-btn layui-bg-red btn-disabled disabled <?php echo $auth->check('cms.slide/del')?'':'hide'; ?>" lay-event="del">
        <i class="fa fa-trash"></i>
        <?php echo __('Del'); ?>
    </button>
</script>
<script>
    layui.use(["badou","changeLang"], function () {
        var bdTable = layui.bdTable;
        var table = layui.table;
        var layer = layui.layer;
        var dropdown = layui.dropdown;
        var changeLang=layui.changeLang;
        bdTable.api.init({
            table: table,
            extend: {
                index_url: "cms.slide/index",
                add_url: "cms.slide/add",
                edit_url: "cms.slide/edit",
                del_url: "cms.slide/del",
                multi_url: "cms.slide/multi",
                table: "cms_slide",
            },
        });
        bdTable.render({
            elem: "#slide",
            url: "<?php echo url('cms.slide/index'); ?>",
            pk: "id",
            even: true,
            toolbar: "#toolbar",
            page: true,
            cols: [
                [
                    { type: "checkbox" },
                    { field: "id", title: "ID", width: 80, sort: true },
                    { field: "gid", title: __("Gid"), width: 80},
                    {
                        field: "pic",
                        title: __("Pic"),
                        width: 150,
                        templet: bdTable.api.formatter.image,
                    },
                    { field: "link", title: __("Link"), width: 250 },
                    { field: "title", title: __("Title")},
                    { field: "subtitle", title: __("Subtitle"), width: 250},
                    { field: "create_user", title: __("Create user"), width: 180 },
                    {
                        field: "sorting",
                        title: __("Sorting"),
                        width: 100,
                    },
                    { title: __("Operate"), align: "center", templet: bdTable.api.formatter.operate },
                ],
            ],
            done: function(res, curr, count){
                changeLang({
                    table:bdTable
                });
            }
        });
    });
</script>

</body>
</html>