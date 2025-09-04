<?php

namespace app\admin\model\linksubmit;

use think\facade\Db;
use think\Model;
use app\admin\model\cms\Content as cmsContent;
use app\admin\model\cms\ContentSort;

/**
 * Content
 */
class Content extends cmsContent
{
  // 表名
  protected $name = 'cms_content';

}
