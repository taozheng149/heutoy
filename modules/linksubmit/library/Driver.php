<?php

namespace modules\linksubmit\library;

/**
 * Push基础类
 */
abstract class Driver
{
  protected $options = [];
  protected $error = '';
  protected $data = [
  ];

  /**
   * 推送链接
   * @param array $urls URL链接数组
   * @param string $type 推送类型
   * @return array
   */
  abstract public function push($urls, $type = '');

  /**
   * 获取错误信息
   * @return string
   */
  public function getError()
  {
    return $this->error;
  }

  /**
   * 设置错误信息
   * @param string $msg
   */
  protected function setError($msg)
  {
    $this->error = $msg;
  }

  /**
   * 获取返回的数据
   * @return mixed
   */
  public function getData()
  {
    return $this->data;
  }

  /**
   * 设置返回的数据
   * @param mixed $data
   */
  protected function setData($data)
  {
    $this->data = array_merge($this->data, $data);
  }
}
