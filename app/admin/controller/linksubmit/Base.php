<?php
namespace app\admin\controller\linksubmit;

use app\common\controller\Backend;
use app\admin\model\cms\Area;

class Base extends Backend
{
  /**
   * 验证规则 (因为多语言的原因，规则需要在控制器中进行设置)
   * @var array
   */
  protected array $rules = [];

  public function initialize()
  {
    parent::initialize();
    $areaModel = new Area();
    $areaList = $areaModel->areaList();
    $acode = get_backend_lang();
    $this->assign('acode', $acode);
    $this->assign('alist', $areaList);

    $currentArea = array_filter($areaList, function ($item) use ($acode) {
      return $item['acode'] == $acode;
    });
    $currentArea = reset($currentArea);
    if (!$currentArea) {
      $currentArea = $areaModel->defaultArea();
      set_backend_lang($currentArea['acode']);
    }
    $this->assign('area_title', $currentArea['name']);
    $this->assignconfig('acode', $acode);
    $this->assignconfig('alist', $areaList);
  }

}
