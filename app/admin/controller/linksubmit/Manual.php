<?php
namespace app\admin\controller\linksubmit;

use Throwable;
use think\facade\View;
use badou\Tree;
use app\admin\model\linksubmit\Config;
use app\admin\model\UserLevel;
use app\admin\model\cms\Models;
use app\admin\model\linksubmit\ContentSort as ContentSortModel;
use app\admin\model\linksubmit\Content as ContentModel;



class Manual extends Base
{
  /**
   * ContentSort模型对象
   * @var ContentSortModel
   * @phpstan-var ContentSortModel
   */
  protected $model;
  protected $withJoinTable = ['models'];
  protected $pk = 'scode';
  protected $modelValidate = true;
  /**
   *
   * @var \badou\Tree
   */
  protected object $tree;
  public function initialize(): void
  {
    parent::initialize();
    $this->tree = Tree::instance();
    $this->model = new ContentSortModel();
    $modelsModel = new Models();

    $res = $modelsModel->where('status', 1)
      ->order('id', 'desc')
      ->select();

    $this->assign('models', $res);
  }


  public function index(
  ) {
    if (!$this->request->isAjax()) {
      $platform = cookie('linksubmit_platform') ?? 'baidu';

      $platform_title = __($platform);
      $this->assign('platform_title', $platform_title);
      $this->assignconfig('platform', $platform);
      $this->assignconfig('platformList', [
        [
          'title' => __('baidu'),
          'id' => 'baidu',
        ],
        [
          'title' => __('bing'),
          'id' => 'bing',
        ],
      ]);
      return View::fetch();
    }
    list($where, $sort, $order, $offset, $limit, $page, $alias, $bind) = $this->buildparams();

    $where[] = [
      'acode',
      '=',
      get_backend_lang()
    ];

    $res = $this->model
      ->withJoin($this->withJoinTable, $this->withJoinType)
      ->alias($alias)
      ->where($where)
      ->append(['content_cnt'])
      ->order($sort, $order)
      ->select()->toArray();

    /**
     * 树状表格必看注释一
     * 1. 获取表格数据（没有分页，所以简化了以上的数据查询代码）
     * 2. 递归的根据指定字段组装 children 数组，此时直接给前端，表格就可以正常的渲染为树状了，一个方法搞定
     */
    $list = $this->tree->init($res, 'pcode', null, 'scode')->multipleChild();

    return $this->result('', $list);
  }
  public function submit_sort()
  {
    $scode = $this->request->param('scode');
    $submit_type = $this->request->param('submit_type', 'normal');
    $platform = $this->request->param('platform', 'baidu');

    // 获取当前分类下的所有内容
    $contentModel = new ContentModel();
    $contentList = $contentModel->where('scode', $scode)
      ->append([
        "view_url"
      ])->select();
    $links = [];
    // 获取当前站点域名
    // $siteModel = new \app\admin\model\cms\Site();
    // $domain = $siteModel->where('acode', get_backend_lang())->value('domain');
    $domain = (new Config())->where('name', 'site')->value('value');

    foreach ($contentList as $content) {
      $links[] = $domain . $content['view_url'];
    }
    // 创建提交记录日志
    $logModel = new \app\admin\model\linksubmit\Log();
    $log = [
      'scode' => $scode,
      'platform' => $platform,
      'submit_config' => json_encode([
        'submit_type' => $submit_type,
      ]),
      'submit_time' => time(),
      'submit_result' => 0,
      'urls' => implode(',', $links),
    ];
    try {
      $pusher = (new \modules\linksubmit\library\Pusher())->init([
        'platform' => $platform,
        'submit_type' => $submit_type,
      ]);

      $pusher->push($links);
    } catch (Throwable $e) {
      $errMsg = $e->getMessage();
      $log['result_message'] = json_encode([
        'msg' => $errMsg,
      ]);
      $logModel->save($log);
      return $this->error('提交失败：' . $errMsg);
    }

    if ($pusher->getError()) {
      $errMsg = $pusher->getError();
      $log['result_message'] = json_encode([
        'msg' => $errMsg,
      ]);
      $logModel->save($log);

      return $this->error('提交失败：' . $pusher->getError());
    }
    $pushData = $pusher->getData();

    $log['submit_result'] = 1;
    $log['result_message'] = json_encode([
      'msg' => $pushData['msg'],
      'push_result' => $pushData['push_result'],
    ]);
    $logModel->save($log);

    return $this->result($pushData['msg'], [
      'urls' => $links,
    ]);
  }
  public function changeplatform()
  {
    $platform = $this->request->param('platform');
    cookie('linksubmit_platform', $platform);
    return $this->result('');
  }
}
