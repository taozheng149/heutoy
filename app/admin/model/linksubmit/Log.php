<?php
namespace app\admin\model\linksubmit;

use think\Model;

class Log extends Model
{
    /**
     * 数据表名
     * @var string
     */
    protected $table = 'bd_linksubmit_log';

    /**
     * 主键
     * @var string
     */
    protected $pk = 'id';

    /**
     * 时间戳字段名
     * @var array
     */
    protected $createTime = 'submit_time';

    /**
     * 分类关联
     */
    public function contentSort()
    {
        return $this->belongsTo('ContentSort', 'scode', 'scode');
    }
}
