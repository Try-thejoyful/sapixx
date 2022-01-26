<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 管理首页
 */
namespace app\ais\controller\Manage;
use app\ais\controller\Common;
use app\ais\model\Bank as ModelBank;
use app\ais\model\BankBill;
use app\ais\model\BankCash;
use app\ais\model\Card;
use app\ais\model\CardUser;
use app\ais\model\CardUserOrder;
use app\ais\model\Coupon;
use app\ais\model\CouponUser;
use app\ais\model\Fund;
use app\ais\model\CouponSubsidize;
use app\ais\model\MchIdQueen;
use app\ais\model\Store;
use app\ais\model\Order;
use app\ais\model\Vip;
use app\common\model\SystemUser;
use think\facade\Request;
use think\helper\Time;

class Index extends Common{

    public function initialize() {
        parent::initialize();
        $this->assign('pathMaps', [['name'=>'管理首页','url'=>'javascript:;']]);
    }

    /**
     * 应用管理首页
     * @access public
     */
    public function Index(){
        $this->redirect(url('store.index/index'));
    }    
}