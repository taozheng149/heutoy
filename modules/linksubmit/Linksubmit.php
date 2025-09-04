<?php

namespace modules\linksubmit;

use app\common\library\Menu;
use think\facade\Log;

class Linksubmit
{
    /**
     * 应用初始化时调用
     * 可以在这里引入公共函数文件、绑定服务、注册事件监听等
     * @return array
     */
    public function AppInit()
    {
        // 示例: 注册事件监听
        // \think\facade\Event::listen('app_init', function(){
        //     // 您的初始化逻辑
        // });

        return [];
    }

    /**
     * 插件安装时调用
     * 创建菜单、执行数据库安装、文件拷贝等操作
     * @return bool
     */
    public function install()
    {
        try {
            // 定义插件的菜单结构
            $menuList = [
                [
                    'name' => 'linksubmit',
                    'title' => '网址推送',
                    'icon' => 'fa fa-plug',
                    'type' => 0,
                    'status' => 'normal',
                    'weigh' => 0,
                    'ismenu' => 1,
                    'sublist' => [
                        [
                            'name' => 'linksubmit.manual',
                            'title' => '手动推送',
                            'icon' => 'fa fa-list',
                            'type' => 1,
                            'status' => 'normal',
                            'weigh' => 0,
                            'ismenu' => 0,
                        ],
                        [
                            'name' => 'linksubmit.config',
                            'title' => '推送配置',
                            'icon' => 'fa fa-list',
                            'type' => 1,
                            'status' => 'normal',
                            'weigh' => 0,
                            'ismenu' => 0,
                        ],
                        [
                            'name' => 'linksubmit.log',
                            'title' => '推送日志',
                            'icon' => 'fa fa-list',
                            'type' => 1,
                            'status' => 'normal',
                            'weigh' => 0,
                            'ismenu' => 0,
                        ],
                        // ... 更多子菜单或权限规则
                    ]
                ]
            ];

            // 调用 Menu::create 方法创建菜单
            Menu::create($menuList);

            return true; // 安装成功返回true，失败返回false
        } catch (\Exception $e) {
            Log::error('插件安装失败: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * 插件卸载时调用
     * 删除菜单、执行数据库清理、文件删除等操作
     * @return bool
     */
    public function uninstall()
    {
        try {
            // 调用 Menu::delete 方法删除插件相关的所有菜单和权限规则
            // 传入插件的顶级菜单 name，这样可以批量操作该插件下的所有菜单。
            Menu::delete('linksubmit');
            return true; // 卸载成功返回true，失败返回false
        } catch (\Exception $e) {
            Log::error('插件卸载失败: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * 插件启用时调用
     * 开启菜单
     * @return bool
     */
    public function enable()
    {

        try {
            // 调用 Menu::enable 方法启用插件相关的所有菜单和权限规则
            // 传入插件的顶级菜单 name，这样可以批量操作该插件下的所有菜单。
            Menu::enable('linksubmit');
            return true;
        } catch (\Exception $e) {
            Log::error('插件启用失败: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * 插件禁用时调用
     * 关闭菜单
     * @return bool
     */
    public function disable()
    {
        try {
            // 调用 Menu::disable 方法禁用插件相关的所有菜单和权限规则
            // 传入插件的顶级菜单 name，这样可以批量操作该插件下的所有菜单。
            Menu::disable('linksubmit');
            return true;
        } catch (\Exception $e) {
            Log::error('插件禁用失败: ' . $e->getMessage());
            return false;
        }
    }
}
