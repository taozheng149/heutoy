layui.use(["badou","changeLang", "dropdown"], function () {
    var bdTable = layui.bdTable;
    var treeTable = layui.treeTable;
    var badou = layui.badou;
    var changeLang = layui.changeLang;
    badou.http.config.open.area = ["100%", "100%"];
    bdTable.api.init({
        table: treeTable,
        extend: {
            index_url: "linksubmit.manual/index",
            table: "cms_content_sort",
        },
    });
    // 通过cookie读取当前平台
    var platform = Config.platform || 'baidu'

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
                { field: "name", title: "栏目名称", operate: "like", templet:function(d){
                  var value = d.name;
                  if(d.content_cnt > 0)
                  {
                    return '<span class="mr-5">'+value+'</span> <span class="layui-badge layui-bg-blue">'+d.content_cnt+'篇</span>';
                  }else {
                    return '<span class="mr-5">'+value+'</span>';
                  }
                } },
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
                {
                    field: "status",
                    title: "状态",
                    width: 100,
                    templet: function (d) {
                        return d.status == 1 ? '<span class="layui-badge layui-bg-green">正常</span>' : '<span class="layui-badge layui-bg-red">停用</span>';
                    },
                },

                { title: "操作", width: 190, align: "center", templet: bdTable.api.formatter.operate,buttons:[
                    {
                        name: 'submit',
                        icon: 'fa fa-paper-plane',
                        text: __('普通'),
                        title: __('普通收录'),
                        url:'linksubmit.manual/submit_sort?scode={scode}&submit_type=normal&platform='+platform,
                        classname: "layui-btn layui-bg-blue layui-btn-sm btn-ajax",
                        confirm:__('是否将栏目中的所有文章普通收录?'),
                        success:function(){
                            $('.btn-refresh').trigger('click');
                        },
                    },
                    {
                        name: 'submit',
                        visible: platform == 'baidu',
                        icon: 'fa fa-paper-plane',
                        text: __('快速'),
                        title: __('快速收录'),
                        url:'linksubmit.manual/submit_sort?scode={scode}&submit_type=daily',
                        classname: "layui-btn layui-bg-orange layui-btn-sm btn-ajax",
                        confirm:__('是否将栏目中的所有文章快速收录?'),
                        success:function(){
                            $('.btn-refresh').trigger('click');
                        },
                    }
                ] },
            ],
        ],
        done: function(res, curr, count){
            changeLang({
                table:bdTable
            });

            // 切换平台
            var dropdown = layui.dropdown;

            dropdown.render({
                elem: '#platform-dropdown',
                data: Config.platformList,
                click: function(obj){
                    this.elem.find('span').text(obj.title);
                    
                    badou.api.ajax({ url: 'linksubmit.manual/changeplatform', data: { platform: obj.id} }, function () {
                        location.reload()
                    })
                }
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
            var expandAllText = __('Expendall');
            btn.html('<i class="fa fa-plus"></i> ' + expandAllText);
        } else {
            treeTable.expandAll("content_sort", true);
            btn.addClass("expanded");
            var collapseAllText = __('Collapseall');
            btn.html('<i class="fa fa-minus"></i> ' + collapseAllText);
        }
    });
});
