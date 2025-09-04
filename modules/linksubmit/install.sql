--
-- 表的结构 `__PREFIX__linksubmit_config`
--

CREATE TABLE `__PREFIX__linksubmit_config` (
  `id` int(11) NOT NULL COMMENT 'id',
  `name` varchar(255) DEFAULT NULL COMMENT '配置名',
  `value` varchar(255) DEFAULT NULL COMMENT '配置值'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='网址提交配置表';

--
-- 转存表中的数据 `__PREFIX__linksubmit_config`
--

INSERT INTO `__PREFIX__linksubmit_config` (`id`, `name`, `value`) VALUES
(1, 'site', ''),
(2, 'baidu_normal_token', ''),
(3, 'baidu_daily_token', ''),
(4, 'bing_token', '');

--
-- 转储表的索引
--

--
-- 表的索引 `__PREFIX__linksubmit_config`
--
ALTER TABLE `__PREFIX__linksubmit_config`
  ADD PRIMARY KEY (`id`);

--
-- 在导出的表使用AUTO_INCREMENT
--

--
-- 使用表AUTO_INCREMENT `__PREFIX__linksubmit_config`
--
ALTER TABLE `__PREFIX__linksubmit_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id', AUTO_INCREMENT=5;




-- --------------------------------------------------------

--
-- 表的结构 `__PREFIX__linksubmit_log`
--

CREATE TABLE `__PREFIX__linksubmit_log` (
  `id` int(11) NOT NULL COMMENT '主键ID',
  `scode` int(11) DEFAULT NULL COMMENT '分类ID',
  `urls` text NOT NULL COMMENT '内容URL',
  `submit_time` bigint(20) NOT NULL COMMENT '提交时间',
  `submit_result` tinyint(1) NOT NULL COMMENT '提交结果(0-失败,1-成功)',
  `result_message` text COMMENT '结果描述信息',
  `platform` varchar(50) DEFAULT NULL COMMENT '提交平台(如百度/谷歌等)',
  `submit_config` text COMMENT '提交配置'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='站点收录提交日志表';

-- 转储表的索引
--

--
-- 表的索引 `__PREFIX__linksubmit_log`
--
ALTER TABLE `__PREFIX__linksubmit_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_submit_time` (`submit_time`),
  ADD KEY `idx_sort_id` (`scode`),
  ADD KEY `idx_url` (`urls`(191));

--
-- 在导出的表使用AUTO_INCREMENT
--

--
-- 使用表AUTO_INCREMENT `__PREFIX__linksubmit_log`
--
ALTER TABLE `__PREFIX__linksubmit_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '主键ID', AUTO_INCREMENT=28;
COMMIT;
