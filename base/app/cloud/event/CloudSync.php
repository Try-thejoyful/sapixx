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

class CloudSync
{
    public $request;

    //默认请求
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    //Event监听
    public function handle()
    {
        return $this->sync();
    }

    /**
     * App同步
     * @return array
     */
    public function sync()
    {
        try {
            if(!$this->request->app->is_cloud) {
                abort(403, 'App is not connected to the account auth system');
            }
            if(empty($this->request->app->cloud_url)) {
                abort(403, 'Notification URL is not configured');
            }
            $license = SystemConfig::where(['title' => 'license'])->field('config,update_time')->find();
            if(empty($license->config['key'])) {
                abort(403, 'Platform app id and auth secret are not enabled');
            }
            $data['cloud_id']       = uuid(4, true, idcode($this->request->apps->id, false, 8));
            $data['cloud_host']     = $this->request->domain();
            $data['cloud_login_id'] = $this->request->tenant->phone_id;
            $data['cloud_expiry']   = $this->request->apps->getData('end_time');
            $data['cloud_apps_id']  = $this->request->app->cloud_id;
            $cloud = Cloud::apps()->find();
            if(!empty($cloud)) {
                $data['terminal_uid'] = $cloud->terminal_uid;
            }
            //读取秘钥
            $cloud_key = $this->request->app->cloud_key ?: $license->config['cloudkey'];
            //生成Token
            $token = str_replace(['+','/','='], ['-','_',''], Code::en(app('jwt')->toUrlParams($data), $cloud_key, 'ENCODE', 300));
            $client = new Client(['timeout' => 2.0,'headers' => ["Content-Type" => "application/json;charset=UTF-8"]]);
            $response = $client->post($this->request->app->cloud_url, ['form_params' => ['token' => $token]]);
            halt($response->getBody()->getContents());
            $body = json_decode($response->getBody()->getContents(), true);
            if(empty($body['code']) && empty($body['message'])) {
                abort(403, 'Response code/message is invalid');
            }
            if($body['code'] == 200) {
                if(empty($cloud)) {
                    if(empty($body['data']['uid'])) {
                        abort(403, 'Failed to open account on the app platform; retry');
                    }
                    //Plugin接口数据
                    $cloud_data = [
                        'apps_id'       => $this->request->apps->id,
                        'terminal_uid'  => $body['data']['uid'],
                    ];
                    if(isset($body['data']['additional'])) {
                        if (!is_array($body['data']['additional'])) {
                            abort(403, 'App platform extension message format is invalid');
                        }
                        $cloud_data['additional'] = $body['data']['additional'];
                    }
                    Cloud::create($cloud_data);
                    //返回的云端AppID,重新生成token
                    $data['terminal_uid'] = $body['data']['uid'];
                    $token = str_replace(['+','/','='], ['-','_',''], Code::en(app('jwt')->toUrlParams($data), $cloud_key, 'ENCODE', 300));
                }
                $return_data['is_parent'] = $body['is_parent']??false;
                $return_data['url']       = $this->request->app->cloud_url.'?token='.$token;
                return ['code' => 200,'message' =>'Success(Success)','data' => $return_data];
            } else {
                abort($body['code'], $body['message']);
            }
        } catch (\Exception $e) {
            return ['code' => 403,'message' => $e->getMessage(),'data' => []];
        }
    }
}
