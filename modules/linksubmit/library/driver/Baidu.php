<?php

namespace modules\linksubmit\library\driver;

use modules\linksubmit\library\Driver;
use think\Exception;

/**
 * 百度链接提交驱动
 * Class Baidu
 * @package modules\linksubmit\library\driver
 */
class Baidu extends Driver
{
  /**
   * 站点域名
   * @var string
   */
  protected $site;

  /**
   * 百度推送token
   * @var string
   */
  protected $normalToken;
  protected $dailyToken;

  /**
   * 提交类型
   * @var string
   */
  protected $submit_type;

  /**
   * 百度API接口
   * @var string
   */
  protected $apiUrl = 'http://data.zz.baidu.com';

  /**
   * 构造函数
   * @param array $config 配置参数
   */
  public function __construct($config = [])
  {
    if (empty($config['site'])) {
      $this->setError('站点域名不能为空');
      throw new Exception('站点域名不能为空');
    }
    if (empty($config['normal_token']) && empty($config['daily_token'])) {
      $this->setError('百度推送至少设置1个token');
      throw new Exception('百度推送至少设置1个token');
    }
    // site不能包含http/s
    $this->site = str_replace(['http://', 'https://'], '', $config['site'] ?? '');
    $this->normalToken = $config['normal_token'] ?? '';
    $this->dailyToken = $config['daily_token'] ?? '';
    $this->submit_type = isset($config['submit_type']) ? $config['submit_type'] : 'normal';
  }


  /**
   * 提交多个URL
   * @param array $urls URL列表
   * @return bool
   */
  public function push($urls, $type = '')
  {
    // 验证URL列表
    if (!is_array($urls) || empty($urls)) {
      $this->setError('URL列表不能为空');
      return false;
    }

    // 验证URL格式和域名
    foreach ($urls as $url) {
      if (!$this->validateUrl($url)) {
        $this->setError("URL格式无效: {$url}");
        return false;
      }
    }

    $type = $type ?: $this->submit_type;
    // 构建提交URL
    $submitUrl = $this->apiUrl . '/urls?site=' . urlencode($this->site) . '&token=' . ($type == 'daily' ? $this->dailyToken : $this->normalToken);
    if ($type == 'daily') {
      $submitUrl .= '&type=daily';
    }

    // 构建POST数据
    $postData = implode("\n", $urls);

    // 发送请求
    $result = $this->request($submitUrl, $postData);

    if ($result === false) {
      return false;
    }

    // 解析结果
    $data = json_decode($result, true);

    if (!$data) {
      $this->setError('解析百度API返回结果失败: ' . json_last_error_msg());
      return false;
    }

    // 处理API错误
    if (isset($data['error'])) {
      $errorMsg = $this->getApiErrorMsg($data['error']);
      $this->setError("百度API错误({$data['error']}): {$errorMsg}");
      return false;
    }

    // 设置成功数据
    $pushData = [
      'success' => $data['success'] ?? 0,
      'remain' => $data['remain'] ?? 0,
      'not_same_site' => $data['not_same_site'] ?? [],
      'not_valid' => $data['not_valid'] ?? []
    ];
    // 解析数据
    $notSameSite = $pushData['not_same_site'];
    $notValid = $pushData['not_valid'];
    // 处理数据
    $msg = '提交成功';
    if (!empty($notValid)) {
      $msg = '提交部分成功';
    }
    if (!empty($notSameSite)) {
      $msg .= '，以下URL由于不是本站URL而未处理：' . implode(', ', $notSameSite);
    }
    if (!empty($notValid)) {
      $msg .= '，以下URL不合法：' . implode(', ', $notValid);
    }
    $this->setData([
      'push_result' => $pushData,
      'msg' => $msg,
    ]);

    return true;
  }

  /**
   * 验证URL格式和域名
   * @param string $url
   * @return bool
   */
  protected function validateUrl($url)
  {
    // 验证URL格式
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
      return false;
    }

    return true;
  }

  /**
   * 获取百度API错误信息
   * @param int $errorCode
   * @return string
   */
  protected function getApiErrorMsg($errorCode)
  {
    $errorMap = [
      400 => '请求参数错误',
      401 => '未授权或token错误',
      403 => '权限不足或IP被封禁',
      404 => '接口不存在',
      429 => '请求过于频繁，超出配额',
      500 => '服务器内部错误',
      503 => '服务暂时不可用'
    ];

    return $errorMap[$errorCode] ?? '未知错误';
  }

  /**
   * 发送HTTP请求
   * @param string $url 请求URL
   * @param string $postData POST数据
   * @return string
   * @throws Exception
   */
  protected function request($url, $postData)
  {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_NOBODY, 0);
    $result = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // 处理CURL错误
    if ($error) {
      $this->setError('HTTP请求失败: ' . $error);
      return false;
    }

    // 处理HTTP状态码
    if ($httpCode < 200 || $httpCode >= 300) {
      $this->setError("HTTP请求错误: 状态码 {$httpCode}. 响应内容: {$result}");
      return false;
    }

    return $result;
  }
}
