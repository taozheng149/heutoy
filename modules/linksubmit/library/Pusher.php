<?php

namespace modules\linksubmit\library;

use app\admin\model\linksubmit\Config;
use modules\linksubmit\library\Driver;

/**
 * Push操作类
 */
class Pusher
{
  /**
   * @var array Push的实例
   */
  public static $instance = [];

  /**
   * @var object 操作句柄
   */
  public static $handler;

  /**
   * 连接Push驱动
   * @access public
   * @param array       $options 配置数组
   * @param bool|string $name    Push连接标识 true 强制重新初始化
   * @return Driver
   */
  public static function connect(array $options = [], $name = false)
  {
    $platform = !empty($options['platform']) ? $options['platform'] : 'baidu';

    $platformConfig = Config::getPushConfig($platform);

    $platform = strtolower($platform);

    $options = array_merge($options, $platformConfig);

    if (false === $name) {
      $name = md5(serialize($options));
    }

    if (true === $name || !isset(self::$instance[$name])) {
      $class = false === strpos($platform, '\\') ?
        '\\modules\\linksubmit\\library\\driver\\' . ucwords($platform) :
        $platform;


      if (true === $name) {
        return new $class($options);
      }

      self::$instance[$name] = new $class($options);
    }

    return self::$instance[$name];
  }

  /**
   * 自动初始化Push
   * @access public
   * @param array $options 配置数组
   * @return Driver
   */
  public static function init(array $options = [])
  {
    if (is_null(self::$handler)) {
      self::$handler = self::connect($options);
    }

    return self::$handler;
  }
}
