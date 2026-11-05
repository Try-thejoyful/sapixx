<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * 租户端
 */
declare(strict_types=1);


namespace base\app\cloud\controller;

use base\TenantController;
use base\app\cloud\model\Cloud;

class Tenant extends TenantController
{
    protected $method = ['actApp' => 'post'];

    /**
     * 首页
     */
    public function index()
    {
        $this->bread([['name' => '应用面板']]);
        $view['cloud'] = Cloud::apps()->find();
        return view()->assign($view);
    }

    /**
     * 初始化
     */
    public function actApp()
    {
        try {
            $rel = event('CloudSync')[0];
            return enjson($rel['code'], $rel['message'], $rel['data']);
        } catch (\Exception $e) {
            return enjson(403, '云应用配置不正确');
        }
    }
}
