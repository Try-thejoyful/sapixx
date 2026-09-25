/*
 Navicat Premium Data Transfer

 Source Server         : 本地开发
 Source Server Type    : MySQL
 Source Server Version : 50726 (5.7.26)
 Source Host           : localhost:3306
 Source Schema         : sapiv2

 Target Server Type    : MySQL
 Target Server Version : 50726 (5.7.26)
 File Encoding         : 65001

 Date: 06/06/2023 20:30:24
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for ai_workstar_brand
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_brand`;
CREATE TABLE `ai_workstar_brand`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `title` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `sort` int(11) NULL DEFAULT 0,
  `is_delete` tinyint(2) NULL DEFAULT 0,
  `update_time` int(11) NULL DEFAULT NULL,
  `create_time` int(11) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `ID`(`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 0 CHARACTER SET = utf8 COLLATE = utf8_general_ci COMMENT = '产品品牌' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for ai_workstar_category
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_category`;
CREATE TABLE `ai_workstar_category`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `title` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `sort` int(11) NULL DEFAULT 0,
  `update_time` int(11) NULL DEFAULT NULL,
  `create_time` int(11) NULL DEFAULT NULL,
  `is_delete` tinyint(2) NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `ID`(`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 0 CHARACTER SET = utf8 COLLATE = utf8_general_ci COMMENT = '产品分类' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for ai_workstar_code
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_code`;
CREATE TABLE `ai_workstar_code`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `sale_id` int(11) NULL DEFAULT 0 COMMENT '绑定的客户产品ID',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 0 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '一物一码' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for ai_workstar_config
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_config`;
CREATE TABLE `ai_workstar_config`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `memberCode` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `apiKey` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `deviceNo` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `create_time` int(11) NULL DEFAULT NULL,
  `select` tinyint(2) NULL DEFAULT 0,
  `printer` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `ID`(`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 0 CHARACTER SET = utf8 COLLATE = utf8_general_ci COMMENT = '公司名片' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for ai_workstar_engineer
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_engineer`;
CREATE TABLE `ai_workstar_engineer`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `level` tinyint(2) NULL DEFAULT 1,
  `uid` int(11) NULL DEFAULT NULL,
  `title` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `occupation` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `about` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `sort` int(11) NULL DEFAULT 0,
  `is_delete` tinyint(2) NULL DEFAULT 0,
  `update_time` int(11) NULL DEFAULT NULL,
  `create_time` int(11) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `ID`(`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 0 CHARACTER SET = utf8 COLLATE = utf8_general_ci COMMENT = '工程师' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for ai_workstar_fittings
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_fittings`;
CREATE TABLE `ai_workstar_fittings`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `brand_id` int(11) NULL DEFAULT NULL,
  `category_id` int(11) NULL DEFAULT NULL,
  `number` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `model` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `note` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `price` decimal(10, 2) NULL DEFAULT 0.00,
  `sort` int(11) NULL DEFAULT 0,
  `is_lock` tinyint(2) NULL DEFAULT 0,
  `update_time` int(11) NULL DEFAULT NULL,
  `create_time` int(11) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 0 CHARACTER SET = utf8 COLLATE = utf8_general_ci COMMENT = '备件管理' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for ai_workstar_fittings_bill
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_fittings_bill`;
CREATE TABLE `ai_workstar_fittings_bill`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `task_id` int(11) NULL DEFAULT NULL,
  `fittings_id` int(11) NULL DEFAULT NULL,
  `engineer_id` int(11) NULL DEFAULT NULL,
  `guest_id` int(11) NULL DEFAULT NULL,
  `num` int(11) NULL DEFAULT NULL,
  `price` decimal(10, 2) NULL DEFAULT 0.00,
  `amount` decimal(10, 2) NULL DEFAULT 0.00 COMMENT '应该支付',
  `order_cache` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
  `create_time` int(11) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 0 CHARACTER SET = utf8 COLLATE = utf8_general_ci COMMENT = '备件管理' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for ai_workstar_guest
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_guest`;
CREATE TABLE `ai_workstar_guest`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `uid` int(11) NULL DEFAULT 0,
  `is_del` tinyint(2) NULL DEFAULT 0,
  `types` tinyint(2) NULL DEFAULT 0,
  `level` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `sign_date` int(11) NULL DEFAULT NULL,
  `title` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `liaison` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `address` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `telphone` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `notes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `longitude` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `latitude` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `create_time` int(11) NULL DEFAULT NULL,
  `update_time` int(11) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 0 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for ai_workstar_items
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_items`;
CREATE TABLE `ai_workstar_items`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `title` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `price` decimal(10, 2) NULL DEFAULT 0.00,
  `sort` int(11) NULL DEFAULT 0,
  `is_delete` tinyint(2) NULL DEFAULT 0,
  `update_time` int(11) NULL DEFAULT NULL,
  `create_time` int(11) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `ID`(`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 0 CHARACTER SET = utf8 COLLATE = utf8_general_ci COMMENT = '服务项目' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for ai_workstar_method
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_method`;
CREATE TABLE `ai_workstar_method`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `title` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `is_delete` tinyint(2) NULL DEFAULT 0,
  `sort` int(11) NULL DEFAULT 0,
  `update_time` int(11) NULL DEFAULT NULL,
  `create_time` int(11) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `ID`(`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 0 CHARACTER SET = utf8 COLLATE = utf8_general_ci COMMENT = '服务方式' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for ai_workstar_process
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_process`;
CREATE TABLE `ai_workstar_process`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `task_id` int(11) NULL DEFAULT NULL,
  `engineer_id` int(11) NULL DEFAULT NULL,
  `remarks` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `reason` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `create_time` int(11) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `ID`(`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 0 CHARACTER SET = utf8 COLLATE = utf8_general_ci COMMENT = '服务记录' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for ai_workstar_product
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_product`;
CREATE TABLE `ai_workstar_product`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `brand_id` int(11) NULL DEFAULT NULL,
  `category_id` int(11) NULL DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `model` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `number` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `note` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `sort` int(11) NULL DEFAULT 0,
  `is_lock` tinyint(2) NULL DEFAULT 0,
  `update_time` int(11) NULL DEFAULT NULL,
  `create_time` int(11) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 0 CHARACTER SET = utf8 COLLATE = utf8_general_ci COMMENT = '产品管理' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for ai_workstar_sale
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_sale`;
CREATE TABLE `ai_workstar_sale`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `product_id` int(11) NULL DEFAULT NULL,
  `guest_id` int(11) NULL DEFAULT NULL,
  `brand_id` int(11) NULL DEFAULT NULL,
  `category_id` int(11) NULL DEFAULT NULL,
  `sale_date` int(11) NULL DEFAULT NULL,
  `exp_date` int(11) NULL DEFAULT NULL,
  `code` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `model` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `note` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `sort` int(11) NULL DEFAULT 0,
  `update_time` int(11) NULL DEFAULT NULL,
  `create_time` int(11) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 0 CHARACTER SET = utf8 COLLATE = utf8_general_ci COMMENT = '客户产品' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for ai_workstar_setting
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_setting`;
CREATE TABLE `ai_workstar_setting`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `config` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for ai_workstar_task
-- ----------------------------
DROP TABLE IF EXISTS `ai_workstar_task`;
CREATE TABLE `ai_workstar_task`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `apps_id` int(11) NULL DEFAULT NULL,
  `uid` int(11) NULL DEFAULT 0 COMMENT '用户ID',
  `guest_id` int(11) NULL DEFAULT 0 COMMENT '客户ID',
  `engineer_id` int(11) NULL DEFAULT 0 COMMENT '工程师UID',
  `order_no` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `sale_id` int(11) NULL DEFAULT 0 COMMENT '客户产品ID',
  `is_lock` tinyint(1) NULL DEFAULT 0,
  `type` tinyint(1) NULL DEFAULT 0 COMMENT '0待分配1已接单2待结算3待评价4已完成',
  `pay_type` tinyint(1) NULL DEFAULT 0 COMMENT '0待付1线上2现金3代收4其它(keep:记账/免单/欠款/坏账)',
  `keep` tinyint(1) NULL DEFAULT 0 COMMENT '0记账1免单2欠款3坏账4免费',
  `report_type` tinyint(1) NULL DEFAULT 0 COMMENT '0快速1扫码2现砀3到店',
  `accept_type` tinyint(1) NULL DEFAULT 0 COMMENT '0未接1派单2接单',
  `accept_time` int(11) NULL DEFAULT 0 COMMENT '接单时间',
  `code` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `phone` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `product_id` int(11) NULL DEFAULT 0,
  `product_name` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `product_model` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `question` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `images` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL COMMENT '故障图片',
  `longitude` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `latitude` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `level` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT '常规加急紧急特急',
  `is_sign` tinyint(1) NULL DEFAULT 0,
  `sign_time` int(11) NULL DEFAULT NULL COMMENT '签到',
  `sign_longitude` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `sign_latitude` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `items_ids` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT '服务项目',
  `method_id` int(11) NULL DEFAULT 0 COMMENT '服务方式',
  `real_question` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `is_solve` tinyint(2) NULL DEFAULT 0 COMMENT '是否解决',
  `solution` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT '解决方案',
  `fitting` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL COMMENT '备件',
  `fitting_price` decimal(10, 2) NULL DEFAULT 0.00 COMMENT '备件价格',
  `items_price` decimal(10, 2) NULL DEFAULT 0.00 COMMENT '项目',
  `discount_price` decimal(10, 2) NULL DEFAULT 0.00 COMMENT '优惠',
  `price` decimal(10, 2) NULL DEFAULT 0.00 COMMENT '总价',
  `coordination_id` int(11) NULL DEFAULT NULL COMMENT '协同',
  `transaction_id` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT '微信支付单号',
  `wepay_time` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT '微信支付时间',
  `service_time` int(11) NULL DEFAULT NULL COMMENT '预计上门时间',
  `finish_time` int(11) NULL DEFAULT NULL COMMENT '解决完时间',
  `finish_image` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL COMMENT '解决完拍照',
  `rate` tinyint(4) NULL DEFAULT 0 COMMENT '评价打分',
  `minute` int(11) NULL DEFAULT 0 COMMENT '从签到到完成用时',
  `create_time` int(11) NULL DEFAULT NULL,
  `update_time` int(11) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `ID`(`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 0 CHARACTER SET = utf8 COLLATE = utf8_general_ci COMMENT = '工单中心' ROW_FORMAT = Dynamic;

SET FOREIGN_KEY_CHECKS = 1;
