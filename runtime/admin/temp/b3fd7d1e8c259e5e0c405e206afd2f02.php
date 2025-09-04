<?php /*a:5:{s:67:"D:\system\phpEnv\www\heyue.com\app\admin\view\cms\content\edit.html";i:1751510954;s:62:"D:\system\phpEnv\www\heyue.com\app\admin\view\layout\form.html";i:1753931706;s:62:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\meta.html";i:1753931706;s:65:"D:\system\phpEnv\www\heyue.com\app\admin\view\common\modules.html";i:1753931716;s:76:"D:\system\phpEnv\www\heyue.com\app\admin\view\cms\common\builder\fields.html";i:1751592284;}*/ ?>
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
    <div class="layui-row layui-col-space20">
        <div class="layui-col-xs8">
            <div class="layui-form-item">
                <label class="layui-form-label">
                    栏目
                    <span class="layui-font-red">*</span>
                </label>
                <div class="layui-input-block">
                    <input type="hidden" id="c-scode" name="row[scode]" value="<?php echo $row['scode']; ?>" class="layui-input" />
                    <div
                        class="remoteSelect"
                        id="remoteSelect-scode"
                        data-input-id="c-scode"
                        data-primary-key="scode"
                        data-field="name"
                        data-source="cms.contentsort/selectpage"
                        data-is-tree="true"
                        data-pidname="pcode"
                        data-params='{"acode":"<?php echo $acode; ?>","mcode":"<?php echo $mcode; ?>"}'></div>
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">标题</label>
                <div class="layui-input-block">
                    <input
                        type="text"
                        name="row[title]"
                        lay-verify="required"
                        autocomplete="off"
                        value="<?php echo $row['title']; ?>"
                        placeholder="标题"
                        class="layui-input" />
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">缩略图</label>
                <div class="layui-input-block">
                    <div class="layui-input-group" style="width: 100%">
                        <input type="text" id="c-ico" name="row[ico]" class="layui-input" value="<?php echo $row['ico']; ?>" />
                        <div class="layui-input-suffix" style="width: 30%">
                            <button
                                type="button"
                                data-input-id="c-ico"
                                data-preview-id="p-ico"
                                class="layui-btn btn-bdupload">
                                <i class="fa fa-upload"></i>
                                上传
                            </button>
                            <button type="button" data-input-id="c-ico" class="layui-btn layui-bg-green btn-bdchoose">
                                <i class="fa fa-list"></i>
                                选择
                            </button>
                        </div>
                    </div>

                    <div class="layui-upload-list" id="p-ico"></div>
                </div>
            </div>

            <?php foreach($custom_fields as $field): ?>
<div class="layui-form-item">
    <label class="layui-form-label"><?php echo $field['description']; ?></label>
    <div class="layui-input-block">
        <?php switch($field['component']): case "string": ?>
        <input type="text" id="c-<?php echo $field['name']; ?>" name="row[<?php echo $field['name']; ?>]" placeholder="请输入<?php echo $field['description']; ?>" value="<?php echo (isset($row[$field['name']]) && ($row[$field['name']] !== '')?$row[$field['name']]:''); ?>"
            class="layui-input" />
        <?php break; case "checkbox": if(is_array($field['content']) || $field['content'] instanceof \think\Collection || $field['content'] instanceof \think\Paginator): $k = 0; $__LIST__ = $field['content'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$item): $mod = ($k % 2 );++$k;?>
        <input type="checkbox" id="c-<?php echo $field['name']; ?>-<?php echo $k; ?>" name="row[<?php echo $field['name']; ?>][]" title="<?php echo $item; ?>" value="<?php echo $key; ?>" <?php if(in_array(($key), is_array($row[$field['name']]??'')?$row[$field['name']]??'':explode(',',$row[$field['name']]??''))): ?> checked <?php endif; ?> >
        <?php endforeach; endif; else: echo "" ;endif; break; case "radio": if(is_array($field['content']) || $field['content'] instanceof \think\Collection || $field['content'] instanceof \think\Paginator): $k = 0; $__LIST__ = $field['content'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$item): $mod = ($k % 2 );++$k;?>
        <input type="radio" id="c-<?php echo $field['name']; ?>-<?php echo $k; ?>" name="row[<?php echo $field['name']; ?>]" title="<?php echo $item; ?>" value="<?php echo $key; ?>" <?php if(in_array(($key), is_array($row[$field['name']]??'')?$row[$field['name']]??'':explode(',',$row[$field['name']]??''))): ?> checked <?php endif; ?>>
        <?php endforeach; endif; else: echo "" ;endif; break; case "switch": ?>
        <input type="checkbox" id="c-<?php echo $field['name']; ?>" name="row[<?php echo $field['name']; ?>]" <?php if(in_array((1), is_array($row[$field['name']]??'')?$row[$field['name']]??'':explode(',',$row[$field['name']]??''))): ?> checked <?php endif; ?> value="1" lay-skin="switch">
        <?php break; case "image": case "images": ?>
        <div class="layui-input-group" style="width: 100%">
            <input type="text" id="c-<?php echo $field['name']; ?>" name="row[<?php echo $field['name']; ?>]" class="layui-input" value="<?php echo (isset($row[$field['name']]) && ($row[$field['name']] !== '')?$row[$field['name']]:''); ?>" />
            <div class="layui-input-suffix" style="width: 30%">
                <button type="button" data-input-id="c-<?php echo $field['name']; ?>" <?php if($field['component']=='images'): ?>data-multiple="true"<?php endif; ?> data-preview-id="p-<?php echo $field['name']; ?>" class="layui-btn btn-bdupload">
                    <i class="fa fa-upload"></i>
                    上传
                </button>
                <button type="button" data-input-id="c-<?php echo $field['name']; ?>" <?php if($field['component']=='images'): ?>data-multiple="true"<?php endif; ?> class="layui-btn layui-bg-green btn-bdchoose">
                    <i class="fa fa-list"></i>
                    选择
                </button>
            </div>
        </div>
        <div class="layui-upload-list" id="p-<?php echo $field['name']; ?>"></div>
        <?php break; case "file": case "files": ?>
        <div class="layui-input-group" style="width: 100%">
            <input type="text" id="c-<?php echo $field['name']; ?>" name="row[<?php echo $field['name']; ?>]" class="layui-input"
                value="<?php echo (isset($row[$field['name']]) && ($row[$field['name']] !== '')?$row[$field['name']]:''); ?>" />
            <div class="layui-input-suffix" style="width: 30%">
                <button type="button" <?php if($field['component']=='images'): ?>data-multiple="true"<?php endif; ?> data-input-id="c-<?php echo $field['name']; ?>" class="layui-btn btn-bdupload">
                    <i class="fa fa-upload"></i>
                    上传
                </button>
                <button type="button" data-input-id="c-<?php echo $field['name']; ?>" <?php if($field['component']=='files'): ?>data-multiple="true"<?php endif; ?> class="layui-btn layui-bg-green btn-bdchoose">
                    <i class="fa fa-list"></i>
                    选择
                </button>
            </div>
        </div>
        <?php break; case "textarea": ?>
        <textarea class="layui-textarea" name="row[<?php echo $field['name']; ?>]" rows="5"><?php echo (isset($row[$field['name']]) && ($row[$field['name']] !== '')?$row[$field['name']]:''); ?></textarea>
        <?php break; case "editor": ?>
        <textarea class="layui-textarea editor" name="row[<?php echo $field['name']; ?>]" rows="5"><?php echo (isset($row[$field['name']]) && ($row[$field['name']] !== '')?$row[$field['name']]:''); ?></textarea>
        <?php break; case "datetime": ?>
        <input type="text" id="c-<?php echo $field['name']; ?>" name="row[<?php echo $field['name']; ?>]" class="layui-input laydate" value="<?php echo (isset($row[$field['name']]) && ($row[$field['name']] !== '')?$row[$field['name']]:''); ?>" />
        <?php break; case "select": ?>
        <select name="row[<?php echo $field['name']; ?>]" class="layui-select">
            <?php if(is_array($field['content']) || $field['content'] instanceof \think\Collection || $field['content'] instanceof \think\Paginator): $k = 0; $__LIST__ = $field['content'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$item): $mod = ($k % 2 );++$k;?>
            <option value="<?php echo $key; ?>" <?php if(isset($row[$field['name']])&&$row[$field['name']]==$key): ?>selected<?php endif; ?>><?php echo $item; ?></option>
            <?php endforeach; endif; else: echo "" ;endif; ?>
        </select>
        <?php break; ?>

        <?php endswitch; ?>
    </div>
</div>
<?php endforeach; ?>

            <div class="layui-form-item">
                <label class="layui-form-label">内容</label>
                <div class="layui-input-block">
                    <textarea class="layui-textarea editor" name="row[content]" rows="5"><?php echo $row['content']; ?></textarea>
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label">tags</label>
                <div class="layui-input-block">
                    <input
                        type="text"
                        name="row[tags]"
                        placeholder="请输入文章tag，英文逗号隔开"
                        value="<?php echo $row['tags']; ?>"
                        class="layui-input" />
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label">作者</label>
                <div class="layui-input-block">
                    <input
                        type="text"
                        name="row[author]"
                        placeholder="请输入作者"
                        value="<?php echo $row['author']; ?>"
                        class="layui-input" />
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label">来源</label>
                <div class="layui-input-block">
                    <input
                        type="text"
                        name="row[source]"
                        placeholder="请输入来源"
                        value="<?php echo $row['source']; ?>"
                        class="layui-input" />
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">轮播多图</label>
                <div class="layui-input-block">
                    <div class="layui-input-group" style="width: 100%">
                        <input type="text" id="c-pics" name="row[pics]" class="layui-input" value="<?php echo $row['pics']; ?>" />
                        <div class="layui-input-suffix" style="width: 30%">
                            <button
                                type="button"
                                data-input-id="c-pics"
                                data-preview-id="p-pics"
                                data-multiple="true"
                                class="layui-btn btn-bdupload">
                                <i class="fa fa-upload"></i>
                                上传
                            </button>
                            <button
                                type="button"
                                data-input-id="c-pics"
                                data-multiple="true"
                                class="layui-btn layui-bg-green btn-bdchoose">
                                <i class="fa fa-list"></i>
                                选择
                            </button>
                        </div>
                    </div>

                    <div class="layui-upload-list" id="p-pics"></div>
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label">排序</label>
                <div class="layui-input-block">
                    <input
                        type="text"
                        name="row[sorting]"
                        value="<?php echo $row['sorting']; ?>"
                        placeholder="请输入排序"
                        autocomplete="off"
                        class="layui-input" />
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label">状态</label>
                <div class="layui-input-block">
                    <input type="radio" name="row[status]" value="1" title="显示" <?php if($row['status']==1): ?>
                    checked="checked"<?php endif; ?>> <input type="radio" name="row[status]" value="0" title="隐藏"
                    <?php if($row['status']==0): ?> checked="checked"<?php endif; ?>>
                </div>
            </div>
        </div>
        <div class="layui-col-xs4">
            <div class="layui-card layui-bg-gray">
                <div class="layui-card-header">高级内容</div>
                <div class="layui-card-body">
                    <div class="layui-form-item">
                        <label class="layui-form-label">
                            副栏目
                        </label>
                        <div class="layui-input-block">
                            <input
                                type="hidden"
                                id="c-subscode"
                                name="row[subscode]"
                                value="<?php echo $row['subscode']; ?>"
                                class="layui-input" />
                            <div
                                class="remoteSelect"
                                id="remoteSelect-subscode"
                                data-input-id="c-subscode"
                                data-primary-key="scode"
                                data-field="name"
                                data-source="cms.contentsort/selectpage"
                                data-is-tree="true"
                                data-pidname="pcode"
                                data-multiple="true"
                                data-params='{"acode":"<?php echo $acode; ?>","mcode":"<?php echo $mcode; ?>"}'></div>
                        </div>
                    </div>
                    <div class="layui-form-item">
                        <label class="layui-form-label">标题颜色</label>
                        <div class="layui-input-inline">
                            <input
                                type="text"
                                name="row[titlecolor]"
                                value="<?php echo $row['titlecolor']; ?>"
                                placeholder="请选择标题颜色"
                                class="layui-input"
                                id="titlecolor" />
                        </div>
                        <div class="layui-inline" style="left: -11px">
                            <div class="colorpicker" data-input-id="titlecolor"></div>
                        </div>
                    </div>

                    <div class="layui-form-item">
                        <label class="layui-form-label">副标题</label>
                        <div class="layui-input-block">
                            <input
                                type="text"
                                name="row[subtitle]"
                                value="<?php echo $row['subtitle']; ?>"
                                placeholder="请输入副标题"
                                class="layui-input" />
                        </div>
                    </div>

                    <div class="layui-form-item">
                        <label class="layui-form-label">时间</label>
                        <div class="layui-input-block">
                            <input
                                type="text"
                                name="row[date]"
                                value="<?php echo $row['date']; ?>"
                                readonly
                                placeholder="请选择发布时间"
                                class="layui-input laydate" />
                        </div>
                    </div>

                    <div class="layui-form-item">
                        <label class="layui-form-label">附件</label>
                        <div class="layui-input-block">
                            <div class="layui-input-group" style="width: 100%">
                                <input
                                    type="text"
                                    id="c-enclosure"
                                    name="row[enclosure]"
                                    class="layui-input"
                                    value="<?php echo $row['enclosure']; ?>" />
                                <div class="layui-input-suffix" style="width: 50%">
                                    <button type="button" data-input-id="c-enclosure" class="layui-btn btn-bdupload">
                                        <i class="fa fa-upload"></i>
                                        上传
                                    </button>
                                    <button
                                        type="button"
                                        data-input-id="c-enclosure"
                                        class="layui-btn layui-bg-green btn-bdchoose">
                                        <i class="fa fa-list"></i>
                                        选择
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="layui-form-item">
                        <label class="layui-form-label">SEO关键字</label>
                        <div class="layui-input-block">
                            <input
                                type="text"
                                name="row[keywords]"
                                value="<?php echo $row['keywords']; ?>"
                                placeholder="请输入详情页SEO关键字"
                                class="layui-input" />
                        </div>
                    </div>

                    <div class="layui-form-item">
                        <label class="layui-form-label">SEO描述</label>
                        <div class="layui-input-block">
                            <textarea name="row[description]" placeholder="请输入详情页SEO描述" class="layui-textarea">
<?php echo $row['description']; ?></textarea
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="layui-form-item layer-footer hide">
        <div class="layui-input-block">
            <input type="hidden" name="row[id]" value="<?php echo $row['id']; ?>" />
            <button class="layui-btn pear-btn-primary layui-btn-sm disabled" lay-submit>保存</button>
            <button type="reset" class="layui-btn layui-btn-primary layui-btn-sm">重置</button>
        </div>
    </div>
</form>

<script>
    layui.use(["badou"], function () {
        var bdForm = layui.bdForm;

        bdForm.api.bindevent($("form.layui-form"));
    });
</script>

</body>
</html>