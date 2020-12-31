/*
Navicat MySQL Data Transfer

Source Server         : 本地开发
Source Server Version : 50731
Source Host           : localhost:3306
Source Database       : t6wechat

Target Server Type    : MYSQL
Target Server Version : 50731
File Encoding         : 65001

Date: 2020-12-31 15:15:19
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for ai_system_admin
-- ----------------------------
DROP TABLE IF EXISTS `ai_system_admin`;
CREATE TABLE `ai_system_admin` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '用户id',
  `locks` tinyint(1) DEFAULT '0',
  `username` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `about` tinytext,
  `last_login_time` int(12) unsigned NOT NULL DEFAULT '0',
  `last_login_ip` varchar(15) DEFAULT '0',
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='管理员';

INSERT INTO `ai_system_admin` VALUES ('1', '0', 'admin', '$2y$10$Q2t9C6q3XsVSsQXTLqCTAOcCaLzOcbVrQ3f3INaEr9sHHfzaK39Me', '管理员', '1608966737', '127.0.0.1', '1516258124', '1608966737');

-- ----------------------------
-- Table structure for ai_system_agent
-- ----------------------------
DROP TABLE IF EXISTS `ai_system_agent`;
CREATE TABLE `ai_system_agent` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `ids` varchar(255) DEFAULT NULL,
  `money` decimal(10,2) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `money_app` int(10) DEFAULT NULL,
  `renew_money` decimal(10,2) DEFAULT NULL,
  `renew_price` decimal(10,2) DEFAULT NULL,
  `renew_app` int(10) DEFAULT NULL,
  `discount` int(6) DEFAULT NULL,
  `is_reg` tinyint(2) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Table structure for ai_system_member
-- ----------------------------
DROP TABLE IF EXISTS `ai_system_member`;
CREATE TABLE `ai_system_member` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `agent_id` int(11) DEFAULT '0',
  `parent_id` bigint(20) DEFAULT '0',
  `phone_id` bigint(15) DEFAULT NULL,
  `open_id` varchar(250) DEFAULT NULL,
  `money` decimal(10,2) DEFAULT '0.00' COMMENT '帐号余额',
  `lock_money` decimal(10,2) DEFAULT '0.00' COMMENT '锁定金额',
  `free_app` int(11) DEFAULT '0',
  `password` varchar(255) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `safe_password` varchar(255) DEFAULT NULL,
  `is_lock` int(11) DEFAULT '0',
  `lock_config` tinyint(2) DEFAULT '0',
  `login_ip` varchar(20) DEFAULT NULL,
  `login_time` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `ticket` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COMMENT='小程序成员管理';

-- ----------------------------
-- Table structure for ai_system_member_bill
-- ----------------------------
DROP TABLE IF EXISTS `ai_system_member_bill`;
CREATE TABLE `ai_system_member_bill` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `member_id` int(11) DEFAULT '0',
  `money` decimal(10,2) DEFAULT '0.00',
  `message` tinytext,
  `update_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `id_2` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 COMMENT='财务变动记录';

-- ----------------------------
-- Table structure for ai_system_member_manage
-- ----------------------------
DROP TABLE IF EXISTS `ai_system_member_manage`;
CREATE TABLE `ai_system_member_manage` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `member_miniapp_id` int(11) DEFAULT '0',
  `member_id` int(11) DEFAULT NULL,
  `auth` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='小程序成员管理';

-- ----------------------------
-- Table structure for ai_system_member_miniapp
-- ----------------------------
DROP TABLE IF EXISTS `ai_system_member_miniapp`;
CREATE TABLE `ai_system_member_miniapp` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uid` bigint(20) DEFAULT '0' COMMENT '前台管理员ID',
  `service_id` varchar(200) DEFAULT NULL,
  `secret_key` varchar(200) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `miniapp_id` int(11) DEFAULT '0',
  `appname` varchar(100) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `start_time` int(11) DEFAULT NULL COMMENT '0',
  `end_time` int(11) DEFAULT '0',
  `is_lock` tinyint(1) DEFAULT '0' COMMENT '0正常 1锁定',
  `is_open` tinyint(1) DEFAULT '0' COMMENT '0自助应用 1开放平台应用',
  `is_psp` tinyint(1) DEFAULT '0',
  `psp_appid` varchar(32) DEFAULT NULL,
  `version` varchar(10) DEFAULT NULL,
  `update_var` int(11) DEFAULT '0' COMMENT '是否需要升级,0不需要1需要',
  `head_img` varchar(255) DEFAULT NULL,
  `qrcode_url` varchar(255) DEFAULT NULL,
  `miniapp_appid` char(50) DEFAULT NULL,
  `miniapp_secret` varchar(255) DEFAULT NULL,
  `miniapp_qrcode_url` varchar(255) DEFAULT NULL,
  `navbar_color` varchar(50) DEFAULT NULL,
  `navbar_style` varchar(50) DEFAULT NULL,
  `mp_appid` varchar(30) DEFAULT NULL,
  `mp_qrcode_url` varchar(255) DEFAULT NULL,
  `mp_secret` varchar(50) DEFAULT NULL,
  `mp_token` varchar(50) DEFAULT NULL,
  `mp_aes_key` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ai_system_member_miniapp_code
-- ----------------------------
DROP TABLE IF EXISTS `ai_system_member_miniapp_code`;
CREATE TABLE `ai_system_member_miniapp_code` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` int(11) DEFAULT NULL,
  `member_miniapp_id` int(11) DEFAULT NULL,
  `is_commit` tinyint(1) DEFAULT NULL COMMENT '1、信息设置2、上传代码3、提交审核4、发布小程序',
  `state` tinyint(1) DEFAULT '0',
  `trial_qrcode` varchar(255) DEFAULT NULL,
  `auditid` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ai_system_member_miniapp_token
-- ----------------------------
DROP TABLE IF EXISTS `ai_system_member_miniapp_token`;
CREATE TABLE `ai_system_member_miniapp_token` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `member_miniapp_id` int(11) DEFAULT NULL,
  `authorizer_appid` varchar(255) DEFAULT NULL,
  `authorizer_access_token` varchar(255) DEFAULT NULL,
  `authorizer_refresh_token` varchar(255) DEFAULT NULL,
  `expires_in` varchar(255) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ai_system_member_payment
-- ----------------------------
DROP TABLE IF EXISTS `ai_system_member_payment`;
CREATE TABLE `ai_system_member_payment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_miniapp_id` int(11) DEFAULT NULL,
  `config` text,
  `update_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ai_system_member_recharge
-- ----------------------------
DROP TABLE IF EXISTS `ai_system_member_recharge`;
CREATE TABLE `ai_system_member_recharge` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` int(11) DEFAULT NULL,
  `order_sn` varchar(255) DEFAULT NULL,
  `money` decimal(10,2) DEFAULT NULL,
  `state` tinyint(1) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=479 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ai_system_miniapp
-- ----------------------------
DROP TABLE IF EXISTS `ai_system_miniapp`;
CREATE TABLE `ai_system_miniapp` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `style_pic` text,
  `version` varchar(255) DEFAULT NULL,
  `expire_day` varchar(255) DEFAULT NULL,
  `price` text,
  `miniapp_dir` varchar(255) DEFAULT NULL,
  `describe` text,
  `content` text,
  `sort` int(11) DEFAULT '0',
  `types` char(20) DEFAULT NULL,
  `is_lock` tinyint(1) DEFAULT '0',
  `is_manage` tinyint(1) DEFAULT '0' COMMENT '平台管理',
  `is_wechat_pay` tinyint(1) DEFAULT '0' COMMENT '0关闭支付1开启支付',
  `is_alipay_pay` tinyint(1) DEFAULT NULL,
  `is_openapp` tinyint(1) DEFAULT NULL,
  `is_diyapp` tinyint(1) DEFAULT '0',
  `template_id` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ai_system_user
-- ----------------------------
DROP TABLE IF EXISTS `ai_system_user`;
CREATE TABLE `ai_system_user` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `invite_code` varchar(50) DEFAULT NULL,
  `member_miniapp_id` int(11) DEFAULT '0',
  `is_lock` tinyint(1) DEFAULT '0',
  `is_delete` tinyint(1) DEFAULT '0',
  `nickname` varchar(50) DEFAULT NULL,
  `face` varchar(255) DEFAULT NULL,
  `sex` varchar(10) DEFAULT NULL,
  `phone_uid` varchar(20) DEFAULT NULL,
  `wechat_uid` varchar(50) DEFAULT NULL,
  `miniapp_uid` varchar(50) DEFAULT NULL,
  `official_uid` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `safe_password` varchar(255) DEFAULT NULL,
  `session_key` varchar(255) DEFAULT NULL,
  `login_ip` varchar(20) DEFAULT NULL,
  `login_time` int(11) DEFAULT NULL,
  `create_time` int(11) DEFAULT NULL,
  `update_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `CODE` (`invite_code`),
  KEY `MINIAPP_ID` (`member_miniapp_id`),
  KEY `WECHAT_ID` (`miniapp_uid`),
  KEY `OPEN_ID` (`official_uid`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8 COMMENT='用户基础ID';
SET FOREIGN_KEY_CHECKS=1;
