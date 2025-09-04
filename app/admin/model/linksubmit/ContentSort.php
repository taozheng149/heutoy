<?php

namespace app\admin\model\linksubmit;

use app\admin\model\cms\ContentSort as CmsContentSort;

class ContentSort extends CmsContentSort
{
  /**
   * 获取分类下的内容数量
   * @return int
   */
  public function getContentCntAttr()
  {
    $contentModel = new Content();
    return $contentModel->where('scode', $this->scode)->count();
  }
}
