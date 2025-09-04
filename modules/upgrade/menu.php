<?php

$menu = [
    [
        'parent_name' => 'user',
        'name'    => 'user.level',
        'title'   => '用户等级',
        'icon'    => 'fa fa-file-text',
        'sublist' => [
            ['name' => 'user.level/index', 'title' => '查看'],
            ['name' => 'user.level/add', 'title' => '添加'],
            ['name' => 'user.level/edit', 'title' => '编辑'],
            ['name' => 'user.level/del', 'title' => '删除'],
            ['name' => 'user.level/muilt', 'title' => '批量更新'],
        ],
    ],
    [
        'parent_name' => 'general',
        'name'    => 'database',
        'title'   => '数据库管理',
        'icon'    => 'fa fa-file-text',
        'sublist' => [
            ['name' => 'database/index', 'title' => '查看'],
            ['name' => 'database/backuplist', 'title' => '备份/还原'],
            ['name' => 'database/backup', 'title' => '备份'],
            ['name' => 'database/backupdel', 'title' => '删除备份'],
            ['name' => 'database/restore', 'title' => '恢复'],
            ['name' => 'database/optimize', 'title' => '优化表'],
            ['name' => 'database/repair', 'title' => '修复表'],
        ],
    ],
];
return $menu;
