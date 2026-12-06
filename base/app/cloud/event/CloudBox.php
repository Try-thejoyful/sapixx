<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * AppEvent
 */
declare(strict_types=1);


namespace base\app\cloud\event;

use base\model\SystemConfig;
use base\app\cloud\model\Cloud;
use GuzzleHttp\Client;
use code\Code;
use think\Request;

class CloudBox
{
    public $request;
    public $apps;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    //Event监听
    public function handle($apps)
    {
        $this->apps = $apps;
        return $this->sync();
    }

    /**
     * App同步(不返回数据,遇错跳过不处理)
     * @return array
     */
    public function sync()
    {
        try {
            if(empty($this->apps->app->is_cloud) || empty($this->apps->app->cloud_url)) {
                return;
            }
            $license = SystemConfig::where(['title' => 'license'])->field('config,update_time')->find();
            if(empty($license->config['key'])) {
                return;
            }
            $data['cloud_id']       = uuid(4, true, idcode($this->apps->id, false, 8));
            $data['cloud_host']     = $this->request->domain();
            $data['cloud_login_id'] = $this->request->tenant->phone_id;
            $data['cloud_expiry']   = $this->apps->getData('end_time');
            $data['cloud_apps_id']  = $this->request->app->cloud_id;
            $cloud = Cloud::apps($this->apps->id)->find();
            if(!empty($cloud)) {
                $data['terminal_uid'] = $cloud->terminal_uid;
            }
            //读取秘钥
            $cloud_key = $this->request->app->cloud_key??$license->config['cloudkey'];
            //同步主机
            $token = str_replace(['+','/','='], ['-','_',''], Code::en(app('jwt')->toUrlParams($data), $cloud_key, 'ENCODE', 300));
            $client = new Client(['timeout' => 2.0]);
            $client->post($this->request->app->cloud_url, ['form_params' => ['token' => $token]]);
        } catch (\Exception $e) {
            return;
        }
    }
}
