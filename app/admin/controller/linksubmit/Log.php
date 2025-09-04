<?php
namespace app\admin\controller\linksubmit;

use think\facade\View;
use Throwable;
use app\admin\model\linksubmit\Log as LogModel;
use app\admin\model\linksubmit\ContentSort as ContentSortModel;

class Log extends Base
{
    /**
     * Log模型对象
     * @var LogModel
     */
    protected $model;

    public function initialize(): void
    {
        parent::initialize();
        $this->model = new LogModel();
    }


    public function index(
    ) {
        if ($this->request->isAjax()) {
            list($where, $sort, $order, $offset, $limit, $page, $alias, $bind) = $this->buildparams();

            $list = $this->model
                ->where($where)
                ->order($sort, $order)
                ->with(['contentSort'])
                ->select()->toArray();

            return $this->result('', $list);

        }
        $sortList = ContentSortModel::select()->toArray();
        $sortList = array_column($sortList, 'name', 'scode');
        $this->assignconfig('sortList', $sortList);
        return View::fetch();
    }

    /**
     * 详情
     */
    public function detail($id)
    {
        $row = $this->model->find($id);
        if (!$row) {
            $this->error('记录未找到');
        }
        $row = $row->toArray();
        $row['urls'] = implode('<br/>', explode(',', $row['urls']));
        $row['scode'] = (new ContentSortModel())->where('scode', $row['scode'])->value('name');
        $row['submit_result'] = $row['submit_result'] ? '成功' : '失败';
        $platformMap = [
            'baidu' => '百度',
            'bing' => '必应',
        ];
        $platform = $row['platform'];
        $row['platform'] = $platformMap[$row['platform']];

        $resultMsg = json_decode($row['result_message'], true);
        $row['result_message'] = '';
        if (isset($resultMsg['msg'])) {
            $row['result_message'] = $resultMsg['msg'];
        }

        $pushResult = isset($resultMsg['push_result']) ? $resultMsg['push_result'] : [];
        if ($platform == 'baidu' && $row['submit_result'] == '成功' && !empty($pushResult)) {
            $row['result_message'] .= '<br/>成功推送：' . $pushResult['success'] . '条';
            $row['result_message'] .= '，剩余可推送额度：' . $pushResult['remain'] . '条';

            if (!empty($pushResult['not_same_site'])) {
                $row['result_message'] .= '<br/>未处理的url：' . implode(',', $pushResult['not_same_site']);
            }
            if (!empty($pushResult['not_valid'])) {
                $row['result_message'] .= '<br/>不合法的url：' . implode(',', $pushResult['not_valid']);
            }
        } else if ($platform == 'bing') {
            $row['result_message'] = json_encode($resultMsg, JSON_UNESCAPED_UNICODE);
        }

        $submitCfg = json_decode($row['submit_config'], true);
        $row['submit_config'] = '';
        $typeMap = [
            'normal' => '普通提交',
            'daily' => '快速提交',
        ];
        if (isset($submitCfg['submit_type'])) {
            $row['submit_config'] .= '提交类型：' . $typeMap[$submitCfg['submit_type']] . '<br/>';
        }
        $this->assign("row", $row);
        return $this->fetch();
    }
}
