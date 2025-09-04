<?php

namespace app\admin\model\linksubmit;

use think\Model;

/**
 * Config
 */
class Config extends Model
{
  // 表名
  protected $name = 'linksubmit_config';

  // 自动写入时间戳字段
  protected $autoWriteTimestamp = false;

  /**
   * 获取对应平台推送配置，去掉名称中的平台前缀
   * @param mixed $platform
   * @return array
   */
  public static function getPushConfig($platform = 'baidu')
  {
    $configMap = self::where("name", "site")->whereOr("name", 'like', $platform . '%')->column("value", "name");
    $config = [];
    foreach ($configMap as $key => $value) {
      $key = str_replace($platform . '_', '', $key);
      $config[$key] = $value;
    }
    return $config;
  }
}
