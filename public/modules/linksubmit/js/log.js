layui.use(["badou","changeLang"], function () {
    var bdTable = layui.bdTable;
    var treeTable = layui.treeTable;
    var badou = layui.badou;
    badou.http.config.open.area = ["70%", "70%"];
    bdTable.api.init({
        table: treeTable,
        extend: {
            index_url: "linksubmit.log",
            del_url: "linksubmit.log/del", //删除数据
            table: "linksubmit_log",
        },
    });
    bdTable.render({
        elem: "#content_sort",
        pk: "id",
        even: true,
        sortName:'id',
        page:true,
        toolbar: "#toolbar",
        commonSearch: false,
        cols: [
            [
                { type: "checkbox" },
                { field: "id", title: "ID", width: 80, sort: true },
                { field: "scode", hide: true, title: __("Scode"), width: 90, operate: false },
                { field: "contentSort.name", title: __("栏目"), width: 150 },
                { 
                    field: "submit_result", 
                    title: "提交结果", 
                    width: 100, 
                    templet: function(d){
                        console.log('r',d.submit_result);
                        return d.submit_result == 1 ? 
                            '<span class="layui-badge layui-bg-green">成功</span>' : 
                            '<span class="layui-badge layui-bg-red">失败</span>';
                    } 
                },
                { field: "platform", title: "提交平台", width: 120 },
                { field: "submit_time", title: "提交时间", width: 180, sort: true,  search: "range" ,  templet: bdTable.api.formatter.datetime,searchType: "daterange"},

                { field: "urls", title: "URL", width: 100},
                { title: "操作", width: 150, align: "center", templet: bdTable.api.formatter.operate,buttons:[
                    {
                        text: "详情",
                        icon:'fa fa-file-text-o',
                        url: "linksubmit.log/detail?id={id}",
                        classname: "btn-dialog layui-btn layui-btn-sm",
                    },
                   
                ] },
            ],
        ],
        
    });

});
