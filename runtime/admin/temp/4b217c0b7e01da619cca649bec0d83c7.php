<?php /*a:4:{s:74:"D:\system\phpEnv\www\heyue.com\app\admin\view\linksubmit\config\index.html";i:1753931715;s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\layout\default.html";i:1753931706;s:62:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\meta.html";i:1753931706;s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\modules.html";i:1753931716;}*/ ?>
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
    <div class="layui-tabs layui-tabs-card" lay-options="{index: 0}">
      <ul class="layui-tabs-header">
        <li class>常规配置</li>
        <li class>百度配置</li>
        <li class>必应配置</li>
      </ul>
      <div class="layui-tabs-body">

        <div class="layui-tabs-item">
          <form class="layui-form" action="<?php echo url('linksubmit.config/index'); ?>"
            method="post">
            <?php echo token_field(); ?>
            <div class="layui-form-item">
              <label class="layui-form-label">提交域名</label>
              <div class="layui-input-block">
                <input
                  type="text"
                  name="row[site]"
                  value="<?php echo $config['site']; ?>"
                  placeholder="请输入提交域名（例如：www.baidu.com）"
                  autocomplete="off"
                  class="layui-input" />
              </div>
            </div>

            <div class="layui-form-item">
              <div class="layui-input-block">
                <button class="layui-btn btn-theme-color" lay-submit>保存</button>
                <button type="reset"
                  class="layui-btn layui-btn-primary">重置</button>
              </div>
            </div>
          </form>
        </div>
        <!-- baidu -->
        <div class="layui-tabs-item">
          <form class="layui-form" action="<?php echo url('linksubmit.config/index'); ?>"
            method="post">
            <?php echo token_field(); ?>

            <div class="layui-form-item">
              <label class="layui-form-label">普通收录token</label>
              <div class="layui-input-block">
                <input
                  type="text"
                  name="row[baidu_normal_token]"
                  value="<?php echo $config['baidu_normal_token']; ?>"
                  placeholder="请输入普通收录token"
                  autocomplete="off"
                  class="layui-input" />
              </div>
            </div>

            <div class="layui-form-item">
              <label class="layui-form-label">快速收录token</label>
              <div class="layui-input-block">
                <input
                  type="text"
                  name="row[baidu_daily_token]"
                  value="<?php echo $config['baidu_daily_token']; ?>"
                  placeholder="请输入快速收录token"
                  autocomplete="off"
                  class="layui-input" />
              </div>
            </div>

            <div class="layui-form-item">
              <div class="layui-input-block">
                <button class="layui-btn btn-theme-color" lay-submit>保存</button>
                <button type="reset"
                  class="layui-btn layui-btn-primary">重置</button>
              </div>
            </div>
          </form>
        </div>

        <!-- bing -->
        <div class="layui-tabs-item">
          <form class="layui-form" action="<?php echo url('linksubmit.config/index'); ?>"
            method="post">
            <?php echo token_field(); ?>

            <div class="layui-form-item">
              <label class="layui-form-label">API密钥</label>
              <div class="layui-input-block">
                <input
                  type="text"
                  name="row[bing_token]"
                  value="<?php echo $config['bing_token']; ?>"
                  placeholder="请输入token"
                  autocomplete="off"
                  class="layui-input" />
              </div>
            </div>

            <div class="layui-form-item">
              <div class="layui-input-block">
                <button class="layui-btn btn-theme-color" lay-submit>保存</button>
                <button type="reset"
                  class="layui-btn layui-btn-primary">重置</button>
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