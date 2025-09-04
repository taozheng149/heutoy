<?php
namespace app\admin\controller\linksubmit;

use think\facade\View;
use app\admin\model\linksubmit\Config as ConfigModel;

class Config extends Base
{
  /**
   * Config模型对象
   * @var ConfigModel
   * @phpstan-var ConfigModel
   */
  protected $model;

  public function initialize(): void
  {
    parent::initialize();
    $this->model = new ConfigModel();
  }


  public function index()
  {
    if ($this->request->isPost()) {
      $configMap = $this->request->param('row', []);
      // 将map转成行记录
      foreach ($configMap as $name => $value) {
        $this->model->where('name', $name)->update([
          'value' => $value,
        ]);
      }
      $this->success('保存成功');
    }
    $list = $this->model->select();
    // 转成key-value
    $configMap = array_column($list->toArray(), 'value', 'name');

    return View::fetch('', [
      'config' => $configMap,
    ]);
  }

}
