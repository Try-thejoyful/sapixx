<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * Mini Program统一接管
 */
declare(strict_types=1);

namespace base\app\tenant\validate;
use think\Validate;

class Apps extends Validate{

    protected $rule = [
        'app_id'        => 'require|integer',
        'apps_id'       => 'require|integer',
        'plugin_id'     => 'require|integer',
        'title'         => 'require',
        'about'         => 'require',
        'safepassword'  => 'require|number|length:6',
        'agree'         => 'require|=:1',
        'appid'         => 'require|alphaNum',
        'token'         => 'require|alphaDash',
        'aes_key'       => 'require|alphaDash',
        'secret'        => 'require|alphaDash',
        'mchid'         => 'require|number',
        'cert'          => 'require',
        'certkey'       => 'require',
        'driver' => 'require|checkDriver',
        'bucket' => 'require',
        'url'    => 'require|url',
    ];

    protected $message = [
        'app_id'               => 'App is not listed in the app store',
        'apps_id'              => 'Your application was not found',
        'plugin_id'            => 'Plugin is not listed in the app store',
        'title'                => 'App name is required',
        'about'                => 'App summary is required',
        'safepassword.require' => 'Security password is required',
        'safepassword.integer' => 'Security password must be numeric',
        'safepassword.length'  => 'Security password must be 6 digits',
        'agree'                => 'You have not agreed to the activation terms',
        'appid'                => 'APPID is required and must be alphanumeric',
        'token'                => 'Token is required and must be alphanumeric',
        'aes_key'              => 'AESKey is required and must be alphanumeric',
        'secret'               => 'secret is required and must be alphanumeric',
        'mchid'                => 'Merchant ID is required and must be numeric',
        'cert'                 => 'App public certificate is required',
        'certkey'              => 'App private key is required',
    ];
    
    protected $scene = [
        'edit'       => ['title','about'],
        'config'     => ['appid','secret','token','aes_key'], //接入配置
        'wechatpay'  => ['appid','mchid','secret'],
        'alipay'     => ['appid','cert','certkey'],
        'onbuy'      => ['app_id','title','about','safepassword','agree'],
        'plugin'     => ['plugin_id','safepassword','agree'],
        'renewal'    => ['apps_id','safepassword','agree'],
        'storage'    => ['driver','aes_key','secret','bucket','url'],
    ];


    // 自定义验证规则
    protected function checkDriver($value,$rule)
    {
        switch ($value) {
            case 'default':
                return true;
                break;
            case 'aliyun':
                return true;
                break;
            case 'qiniu':
                return true;
                break;
            case 'qcloud':
                return true;
                break;
            default:
                return 'Invalid object storage option';
                break;
        }
    }
}