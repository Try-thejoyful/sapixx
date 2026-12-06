<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 微信App配置
 */
declare(strict_types=1);


namespace base\app\tenant\controller;

use base\model\SystemAppsClient;
use base\model\SystemAppsRelease;
use base\model\SystemApps;
use EasyWeChat\Kernel\Form\File;
use EasyWeChat\Kernel\Form\Form;

class Wechat extends Common
{
    protected $middlewares = ['base\app\tenant\middleware\Manage'];

    /**
     * 微信Mini Program
     */
    public function wechatapp()
    {
        $view['info'] = $this->request->client['wechatapp']??[];
        $view['send'] = [];
        if(isset($this->request->client['wechatapp'])) {
            $view['send'] = SystemAppsRelease::where(['client_id' => $this->request->client['wechatapp']['id']])->apps()->find();
        }
        $this->bread([['name' =>'About app','url'=>(string)url('apps/index')],['name' =>'Mini Program']]);
        return view()->assign($view);
    }

    /**
     * WeChat Official Account
     */
    public function wechatmp()
    {
        $view['info'] = $this->request->client['wechatmp']??[];
        $this->bread([['name' =>'About app','url'=>(string)url('apps/index')],['name' =>'Official Account']]);
        return view()->assign($view);
    }

    /**
     * Sync Mini Program messages
     */
    public function updateSetting()
    {
        if(IS_POST) {
            if(empty($this->request->client['wechatapp']) || empty($this->request->client['wechatapp']['appid'])) {
                return enjson(0, 'Unauthorized; cannot sync Mini Program messages');
            }
            try {
                $app = app('wechat')->openPlatform();
                $data['json'] = [
                    'component_access_token' => $app->getComponentAccessToken()->getToken(),
                    'component_appid'        => $app->getAccount()->getAppId(),
                    'authorizer_appid'       => $this->request->client['wechatapp']['appid']
                ];
                $response = $app->getClient()->post('cgi-bin/component/api_get_authorizer_info', $data);
                if(($response['errcode']??0) != 0) {
                    return enjson(0, $response['errmsg']);
                }
            } catch (\Exception $e) {
                return enjson(500, $e->getMessage());
            }
            SystemApps::where(['id' => $this->request->apps->id])->update(
                [
                'title'      => $response['authorizer_info']['nick_name'],
                'logo'       => $response['authorizer_info']['head_img'],
                'qrcode_url' => $response['authorizer_info']['qrcode_url'],
                'about'      => $response['authorizer_info']['signature']]
            );
            return enjson(200, 'Mini Program message sync succeeded');
        }
        return enjson(10004);
    }

    /**
     * 设置Mini Program安全域名
     */
    public function setDomain()
    {
        if(IS_POST) {
            if(empty($this->request->client['wechatapp'])) {
                return enjson(0, 'Mini Program client info not found');
            }
            $app = app('wechat')->client('wechatapp');
            $app->data(array_merge(['action' => 'set'], config('config.wechat_open.domain')))->postJson('wxa/modify_domain');
            $response = $app->data(['action' => 'set','webviewdomain' => config('config.wechat_open.webview')])->postJson('wxa/setwebviewdomain');
            if(($response['errcode']??0) != 0) {
                return enjson(0, $response['errmsg']);
            }
            $rel = SystemAppsRelease::where(['client_id' => $this->request->client['wechatapp']['id']])->apps()->find();
            if(empty($rel)) {
                $data['apps_id']   = $this->request->apps->id;
                $data['client_id'] = $this->request->client['wechatapp']['id'];
                $data['is_commit'] = 0;
                $data['state']     = 0;
                SystemAppsRelease::create($data);
            }
            return enjson(200, 'Server domain settings saved');
        }
        return enjson(10004);
    }

    /**
     * 上传Mini Program代码
     */
    public function updataCode()
    {
        if(IS_POST) {
            if(empty($this->request->client['wechatapp'])) {
                return enjson(0, 'Mini Program client info not found');
            }
            $rel = SystemAppsRelease::where(['client_id' => $this->request->client['wechatapp']['id']])->apps()->find();
            if(empty($rel)) {
                return enjson(403, 'Please set domains first');
            }
            $data['template_id']  = (string)$this->request->app['config']['open_wechat_tpl_id'];
            $data['user_version'] = (string)$this->request->app['config']['var'];
            $data['user_desc']    = 'App publish or upgrade';
            $data['ext_json']     = json_encode([
                'extAppid' => (string)$this->request->client['wechatapp']['appid'],
                'ext' => [
                    "name" => (string)$this->request->apps->title,
                    "attr" => [
                        'host'       => (string)(config('api.api_sub_domain') ?: 'https://'.$this->request->host()),
                        'api_id'     => (string)$this->request->client['wechatapp']['api_id'],
                        'api_secret' => (string)$this->request->client['wechatapp']['api_secret'],
                    ]
                ]
            ], JSON_UNESCAPED_UNICODE);
            //提交审核
            $response = app('wechat')->client('wechatapp')->data($data)->postJson('wxa/commit');
            if(($response['errcode']??0) != 0) {
                return enjson(0, $response['errmsg']);
            }
            //有Under review的Mini Program,不修正状态
            if($rel->is_commit < 2) {
                $rel->is_commit = 1;
                $rel->save();
            }
            return enjson(200, 'Latest code uploaded successfully');
        }
        return enjson(10004);
    }

    /**
     * 获取Mini Program体验码
     */
    public function getQrcode()
    {
        if(empty($this->request->client['wechatapp'])) {
            return enjson(403, 'Mini Program client info not found');
        }
        $rel = SystemAppsRelease::where(['client_id' => $this->request->client['wechatapp']['id']])->apps()->find();
        if(empty($rel)) {
            return enjson(403, 'Please set domains first');
        }
        $response = app('wechat')->client('wechatapp')->data()->get('wxa/get_qrcode');
        return response($response->getContent())->contentType('image/jpg');
    }

    /**
    * 提交Mini Program微信审核
    */
    public function submitWechat()
    {
        if(empty($this->request->client['wechatapp'])) {
            $this->error('Mini Program client info not found');
        }
        $release  = SystemAppsRelease::where(['client_id' => $this->request->client['wechatapp']['id']])->apps()->find();
        if(empty($release)) {
            $this->error('Please set domains first');
        }
        if($release->is_commit >= 2 && $release->state == 1) {
            $this->error('Do not submit review repeatedly');
        }
        if(IS_POST) {
            $param = [
                'category'         => $this->request->param('category/d', 0),
                'feedback_info'    => $this->request->param('feedback_info/s'),
                'feedback_stuff'   => $this->request->param('feedback_stuff/a', []),
                'scene'            => $this->request->param('scene/a'),
                'method'           => $this->request->param('method/a'),
                'has_audit_team'   => $this->request->param('has_audit_team/d'),
                'audit_desc'       => $this->request->param('audit_desc/s'),
            ];
            $this->validate($param, 'wechat.submitWechat');
            if($param['scene'][0] == 0 && ($param['scene'][1]??0) >=1) {
                return enjson(0, 'UGC scene "Not involved" cannot be selected with others');
            }
            $app = app('wechat')->client('wechatapp');
            $data = [];
            //读取选择的类目
            $category = $app->data()->get('wxa/get_category');
            $data['item_list'] = [$category['category_list'][$param['category']]];
            //UGC场景
            if($param['scene'][0] >= 1) {
                $data['ugc_declare'] = [];
                $data['ugc_declare']['scene']          = $param['scene'];
                $data['ugc_declare']['method']         = $param['method'];
                $data['ugc_declare']['has_audit_team'] = $param['has_audit_team'];
                if(empty($param['audit_desc'])) {
                    return enjson(0, 'UGC content moderation description is required');
                }
                $data['ugc_declare']['audit_desc']     = $param['audit_desc'];
            }
            //反馈内容
            if(!empty($release->reason) && !empty($param['feedback_info'])) {
                $data['feedback_info'] = $param['feedback_info'];
            }
            //Mini Program截图
            if(!empty($release->reason) && !empty($param['feedback_stuff'])) {
                $feedback_stuff = [];
                foreach ($param['feedback_stuff'] as $value) {
                    if (0 === strpos($value, '/')) {
                        $value = substr($value, 1);
                    }
                    $file = str_replace(DS, '/', PATH_PUBLIC.$value);
                    if(is_file($file)) {
                        $upload = $app->data(Form::create(['media' => File::fromPath($file)])->toArray())->post('cgi-bin/media/upload?type=image');
                        $feedback_stuff[] = $upload['media_id'];
                    }
                }
                if(!empty($feedback_stuff)) {
                    $data['feedback_stuff'] = implode('|', $feedback_stuff);
                }
            }
            //Submitted successfully
            $response = app('wechat')->client('wechatapp')->data($data)->postJson('wxa/submit_audit');
            if(($response['errcode']??null) != 0) {
                return enjson(0, $response['errmsg']);
            }
            $release->auditid   = $response['auditid'];
            $release->is_commit = 2;
            $release->state     = 1;
            $release->save();
            return enjson(200, 'Submitted for review successfully');
        } else {
            $app = app('wechat')->client('wechatapp');
            $response = $app->data()->get('wxa/get_category');
            $category = [];
            foreach ($response['category_list'] as $key => $value) {
                $category[$key]['name'] = empty($value['third_class']) ? $value['first_class'].' > '.$value['second_class'] : $value['first_class'].'>'.$value['second_class'].'>'.$value['third_class'];
                $category[$key]['id']   = empty($value['third_id']) ? $value['first_id'].' > '.$value['second_id'] : $value['first_id'].'>'.$value['second_id'].'>'.$value['third_id'];
            }
            $view['category'] = $category;
            $view['release']  = $release;
            return view()->assign($view);
        }
    }

    /**
    * 撤销审核 succeeded
    */
    public function undocodeaudit()
    {
        if(IS_POST) {
            if(empty($this->request->client['wechatapp'])) {
                return enjson(403, 'Mini Program client info not found');
            }
            $response = app('wechat')->client('wechatapp')->data()->get('wxa/undocodeaudit');
            if(($response['errcode']??null) != 0) {
                return enjson(0, $response['errmsg']);
            }
            $rel = SystemAppsRelease::where(['client_id' => $this->request->client['wechatapp']['id']])->apps()->find();
            $rel->is_commit = 0;
            $rel->state     = 0;
            $rel->save();
            return enjson(200, 'Mini Program review canceled successfully');
        }
    }

    /**
     * 查询审核状态
     */
    public function auditstatus()
    {
        if(IS_POST) {
            if(empty($this->request->client['wechatapp'])) {
                return enjson(403, 'Mini Program client info not found');
            }
            $release = SystemAppsRelease::where(['client_id' => $this->request->client['wechatapp']['id']])->apps()->find();
            if(empty($release)) {
                return enjson(403, 'Mini Program review info not found');
            }
            if($release->is_commit == 2) {
                if(empty($release->auditid)) {
                    return enjson(403, 'Review audit id from submission was not found');
                }
                $response = app('wechat')->client('wechatapp')->data(['auditid' => $release->auditid])->postJson('wxa/get_auditstatus');
                if(($response['errcode']??null) != 0) {
                    return enjson(0, $response['errmsg']);
                }
                switch ($response['status']) {
                    case 0:
                        $release->state     = 0;
                        $release->is_commit = 3;
                        break;
                    case 1:
                        $release->is_commit = 0;
                        $release->state     = 0;
                        $release->reason    = $response['reason'];
                        break;
                    case 4:
                        $release->reason    = $response['reason'];
                        break;
                }
                $release->save();
                return enjson(200, $response['status'] ? 'Under review' : 'Approved');
            }
            return enjson(200, 'Submit for review before querying');
        }
    }

    /**
     * 发布Approved的Mini Program
     */
    public function release()
    {
        if(IS_POST) {
            if(empty($this->request->client['wechatapp'])) {
                return enjson(403, 'Mini Program client info not found');
            }
            $rel = SystemAppsRelease::where(['client_id' => $this->request->client['wechatapp']['id']])->apps()->find();
            if(empty($rel)) {
                return enjson(403, 'Please click [Server Domain] first');
            }
            if($rel->is_commit == 2 && $rel->state == 0) {
                $response = app('wechat')->client('wechatapp')->data()->postJson('wxa/release');
                if(($response['errcode']??null) != 0) {
                    return enjson(0, $response['errmsg']);
                }
                $rel->is_commit = 3;
                $rel->state     = 0;
                $rel->save();
            } else {
                return enjson(403, 'Review not approved; publishing is blocked');
            }
        }
    }

    /**
     * 微信开放平台授权
     */
    public function authorize()
    {
        $type = $this->paramInt('type', 1);
        try {
            $app = app('wechat')->openPlatform();
            $queries = [
                'component_appid' => $app->getAccount()->getAppId(),
                'pre_auth_code'   => $app->createPreAuthorizationCode()['pre_auth_code'],
                'redirect_uri'    => apis('service/tenant/redirect', ['type' => $type== 1 ? 1 : 2]),
                'auth_type'       => $type== 1 ? 1 : 2,
            ];
            return redirect(urldecode('https://mp.weixin.qq.com/cgi-bin/componentloginpage?'.http_build_query($queries)));
        } catch (\Exception $e) {
            $this->error($e->getMessage());
        }
    }

    /**
     * 授权回调处理
     */
    public function getAuth()
    {
        $type = $this->paramInt('type', 1);
        try {
            switch ($type) {
                case 1:
                    $title = 'wechatmp';
                    break;
                case 2:
                    $title = 'wechatapp';
                    break;
                default:
                    $this->error('App authorization failed');
                    break;
            }
            $auth_code = $this->request->param('auth_code');
            if(empty($auth_code)) {
                $this->error('Failed to get auth code; please authorize again!');
            }
            $response = app('wechat')->openPlatform()->getAuthorization($auth_code);
            $param = [
                'title'   => $title,
                'appid'   => $response['authorization_info']['authorizer_appid'],
                'app_id'  => $this->request->apps->app_id,
                'apps_id' => $this->request->apps->id,
                'config'  => [
                    'authorizer_appid'         => $response['authorization_info']['authorizer_appid'],
                    'authorizer_access_token'  => $response['authorization_info']['authorizer_access_token'],
                    'authorizer_refresh_token' => $response['authorization_info']['authorizer_refresh_token'],
                    'expires_in'               => $response['authorization_info']['expires_in'],
                    'auth_code'                => $auth_code
                ]
            ];
            $client = SystemAppsClient::edit($param);
            //如果两次授权变更,将会清空发布状态
            $rel = SystemAppsRelease::where(['client_id' => $client->id])->apps()->find();
            if(!empty($rel) && $client->appid != $param['appid']) {
                $rel->is_commit = 0;
                $rel->tpl_id    = 0;
                $rel->state     = 0;
                $rel->auditid   = null;
                $rel->reason    = null;
                $rel->save();
            }
            return redirect((string)url('apps/index'));
        } catch (\Exception $e) {
            $this->error($e->getMessage());
        }
    }
}
