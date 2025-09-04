<?php /*a:4:{s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\cms\site\index.html";i:1751504910;s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\layout\default.html";i:1753931706;s:62:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\meta.html";i:1753931706;s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\modules.html";i:1753931716;}*/ ?>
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
<style>
    .layui-form-label {
        width: 120px;
    }
    .layui-input-block {
        margin-left: 150px;
    }
</style>
<div class="layui-card">
    <div class="layui-card-body">
        <div class="layui-btn-container">
            <a href="javascript:;" class="layui-btn btn-refresh layui-bg-black">
                <i class="fa fa-refresh"></i>
            </a>
            <button class="layui-btn layui-btn-primary layui-border-black" id="changeLang">
                <span class="lang-title"><?php echo $area_title; ?></span>
                <i class="layui-icon layui-icon-down layui-font-12"></i>
            </button>
        </div>
        <div class="layui-tabs layui-tabs-card" lay-options="{index: 0}">
            <ul class="layui-tabs-header">
                <li class="layui-font-bule">站点配置</li>
            </ul>
            <div class="layui-tabs-body">
                <div class="layui-tabs-item">
                    <form class="layui-form" action="<?php echo url('cms.site/edit'); ?>" method="post">
                        <?php echo token_field(); ?>
                        <div class="layui-form-item">
                            <label class="layui-form-label">站点标题</label>
                            <div class="layui-input-block">
                                <input
                                    type="text"
                                    name="row[title]"
                                    value="<?php echo $row['title']; ?>"
                                    placeholder="请输入站点标题"
                                    autocomplete="off"
                                    class="layui-input" />
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">站点副标题</label>
                            <div class="layui-input-block">
                                <input
                                    type="text"
                                    name="row[subtitle]"
                                    value="<?php echo $row['subtitle']; ?>"
                                    placeholder="请输入站点副标题"
                                    autocomplete="off"
                                    class="layui-input" />
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">站点地址</label>
                            <div class="layui-input-block">
                                <input
                                    type="text"
                                    name="row[domain]"
                                    value="<?php echo $row['domain']; ?>"
                                    placeholder="请输入站点地址"
                                    autocomplete="off"
                                    class="layui-input" />
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">站点LOGO地址</label>
                            <div class="layui-input-block">
                                <input
                                    type="text"
                                    id="c-logo"
                                    name="row[logo]"
                                    class="layui-input"
                                    value="<?php echo $row['logo']; ?>" />
                                <div class="layui-input-suffix" style="width: 30%">
                                    <button
                                        type="button"
                                        data-input-id="c-logo"
                                        data-preview-id="p-logo"
                                        class="layui-btn btn-bdupload">
                                        <i class="fa fa-upload"></i>
                                        上传
                                    </button>
                                    <button
                                        type="button"
                                        data-input-id="c-logo"
                                        class="layui-btn layui-bg-green btn-bdchoose">
                                        <i class="fa fa-list"></i>
                                        选择
                                    </button>
                                </div>
                                <div class="layui-upload-list" id="p-logo"></div>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">站点关键字</label>
                            <div class="layui-input-block">
                                <input
                                    type="text"
                                    name="row[keywords]"
                                    value="<?php echo $row['keywords']; ?>"
                                    placeholder="请输入站点关键字"
                                    autocomplete="off"
                                    class="layui-input" />
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">站点描述</label>
                            <div class="layui-input-block">
                                <textarea name="row[description]" class="layui-textarea" id="c-description">
<?php echo $row['description']; ?></textarea
                                >
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">站点备案</label>
                            <div class="layui-input-block">
                                <input
                                    type="text"
                                    name="row[icp]"
                                    value="<?php echo $row['icp']; ?>"
                                    placeholder="请输入站点备案"
                                    autocomplete="off"
                                    class="layui-input" />
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">站点主题</label>
                            <div class="layui-input-block">
                                <input
                                    type="text"
                                    name="row[theme]"
                                    value="<?php echo $row['theme']; ?>"
                                    placeholder="请输入站点主题"
                                    autocomplete="off"
                                    class="layui-input" />
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">站点统计码</label>
                            <div class="layui-input-block">
                                <input
                                    type="text"
                                    name="row[statistical]"
                                    value="<?php echo $row['statistical']; ?>"
                                    placeholder="请输入站点统计码"
                                    autocomplete="off"
                                    class="layui-input" />
                            </div>
                        </div>

                        <div class="layui-form-item">
                            <label class="layui-form-label">版权信息</label>
                            <div class="layui-input-block">
                                <input
                                    type="text"
                                    name="row[copyright]"
                                    value="<?php echo $row['copyright']; ?>"
                                    placeholder="请输入版权信息"
                                    autocomplete="off"
                                    class="layui-input" />
                            </div>
                        </div>

                        <div class="layui-form-item">
                            <div class="layui-input-block">
                                <button class="layui-btn btn-theme-color" lay-submit>保存</button>
                                <button type="reset" class="layui-btn layui-btn-primary">重置</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    layui.use(["badou", "changeLang"], function () {
        var bdForm = layui.bdForm;
        var changeLang = layui.changeLang;
        changeLang({
            click: function (obj) {
                top.$(".refresh").trigger("click");
            },
        });
        $(".btn-refresh").on("click", function () {
            top.$(".refresh").trigger("click");
        });
        bdForm.api.bindevent($("form.layui-form"));
    });
</script>


</body>
</html>