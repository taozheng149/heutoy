-- ----------------------------
-- Table structure for __PREFIX__user_level
-- ----------------------------
DROP TABLE IF EXISTS `__PREFIX__user_level`;
CREATE TABLE `__PREFIX__user_level` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `gcode` int(11) NOT NULL COMMENT '等级ID',
  `gname` varchar(100) NOT NULL COMMENT '等级名称',
  `description` varchar(200) NOT NULL COMMENT '描述',
  `status` varchar(1) NOT NULL COMMENT '状态',
  `lscore` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '积分下限',
  `uscore` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '积分上限\n',
  `create_time` datetime NOT NULL,
  `update_time` datetime NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `user_level_gcode` (`gcode`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC COMMENT='会员等级';

-- ----------------------------
-- Records of __PREFIX__user_level
-- ----------------------------
BEGIN;
INSERT INTO `__PREFIX__user_level` (`id`, `gcode`, `gname`, `description`, `status`, `lscore`, `uscore`, `create_time`, `update_time`) VALUES (1, 1, '初级会员', '初级会员具备基本的权限', '1', 0, 999, '2020-06-25 00:00:00', '2025-07-11 16:40:07');
INSERT INTO `__PREFIX__user_level` (`id`, `gcode`, `gname`, `description`, `status`, `lscore`, `uscore`, `create_time`, `update_time`) VALUES (2, 2, '中级会员', '中级会员具备部分特殊权限', '1', 1000, 9999, '2020-06-25 00:00:00', '2020-06-25 00:00:00');
INSERT INTO `__PREFIX__user_level` (`id`, `gcode`, `gname`, `description`, `status`, `lscore`, `uscore`, `create_time`, `update_time`) VALUES (3, 3, '高级会员', '高级会员具备全部特殊权限', '1', 10000, 4294967295, '2020-06-25 00:00:00', '2025-07-11 11:18:41');
COMMIT;


-- 2.0.6--

INSERT INTO `__PREFIX__config` (`id`, `name`, `group`, `title`, `tip`, `type`, `value`, `content`, `rule`, `extend`, `allow_del`, `weigh`) VALUES (39, 'close_site', 'basics', '网站状态', '', 'radio', '1', '[\"\\u5173\\u95ed\",\"\\u5f00\\u542f\"]', '', '', 1, 991);
INSERT INTO `__PREFIX__config` (`id`, `name`, `group`, `title`, `tip`, `type`, `value`, `content`, `rule`, `extend`, `allow_del`, `weigh`) VALUES (40, 'close_site_note', 'basics', '关站提示', '', 'textarea', '', '', '', '', 1, 990);