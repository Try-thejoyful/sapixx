<?php

/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 短信验证码服务
 */

declare(strict_types=1);

namespace base\logic;

use base\model\SystemTenant;
use base\model\SystemTenantBill;
use Overtrue\EasySms\EasySms;
use Overtrue\EasySms\Exceptions\NoGatewayAvailableException;
use Overtrue\EasySms\Strategies\OrderStrategy;
use think\facade\Session;
use think\Request;

class Sms
{
    protected string $sms_session_name = 'sapixx#com/smscode'; //SESSION值
    protected Request $request;
    protected int $expire = 120;

    public function __construct(Request $request)
    {
        $this->request          = $request;
        $this->sms_session_name = uuid(5, false, $this->request->host(true) . "sapixx#com/smscode");
    }

    /**
     * Send SMS
     * @param bool $is_buy 是否购买短信
     */
    public function loadSmsService(bool $is_buy = false, $config = [])
    {
        if (empty($config) || empty($config['default']) || empty($config['gateways'])) {
            exitjson(403, 'SMS gateway is not configured');
        }
        if ($is_buy && $this->request->tenant) {
            if (money($this->request->tenant->money + $this->request->tenant->lock_money) < money($config['price'])) {
                exitjson(403, 'Insufficient balance; contact your service provider');
            }
            SystemTenantBill::create(['money' => -$config['price'], 'state' => 1, 'tenant_id' => $this->request->tenant->id, 'order_sn' => uuid(), 'message' => 'Send SMS']);
            SystemTenant::moneyDec($this->request->tenant->id, $config['price']);
        }
        return new EasySms([
            'timeout'  => 5.0,
            'default'  => [
                'strategy' => OrderStrategy::class,
                'gateways' => $config['default'],
            ],
            'gateways' => $config['gateways'],
        ]);
    }

    /**
     * Send SMS
     * @param string $phone 接受手机号
     * @param array $data 短信内容 .
     * @param array $config 短信配置
     * @param bool $is_buy 是否需要付费
     */
    public function sendSms(string $phone, array $data, array $config = [], bool $is_buy = false)
    {
        try {
            $config = array_merge(config('config.sms', []), $config);
            return $this->loadSmsService($is_buy ? true : false, $config)->send($phone, $data);
        } catch (NoGatewayAvailableException $e) {
            $errorDetails = [];
            foreach ($e->getExceptions() as $channel => $exception) {
                $errorDetails[] = "[" . $channel . "]: " . $exception->getMessage();
            }
            abort(403, "SMS channel " . implode(",", $errorDetails));
        } catch (\Exception $e) {
            exitjson(403, $e->getMessage());
        }
    }

    /**
     * 短信验证码发送
     * @param bool $is_buy 是否需要付费
     * @param string $phone_id  接受手机号
     * @return array
     */
    public function getCode(string $phone_id, bool $is_buy = false)
    {
        $smsCode = getcode(4);
        if (! IS_DEBUG) {
            try {
                $config = config('config.sms', []);
                if (isset($config['default'][0]) == false) {
                    abort(403, "SMS service is not configured");
                }
                $sms = [];
                if ($config['default'][0] == 'aliyun') {
                    $sms['content'] = 'Your verification code is: ' . $smsCode;
                    $sms['data']    = ['code' => $smsCode];
                } else if ($config['default'][0] == 'qcloud') {
                    $sms['data'] = [$smsCode];
                } else {
                    abort(403, "Default verification codes only support Aliyun and Tencent Cloud");
                }
                $sms['template'] = $config['templateId'] ?? '';
                $this->loadSmsService($is_buy ? true : false, $config)->send($phone_id, $sms);
            } catch (NoGatewayAvailableException $e) {
                $errors = [];
                foreach ($e->getExceptions() as $channel => $exception) {
                    $errors[] = $channel . ': ' . $exception->getMessage();
                }
                exitjson(403, "SMS channel [" . implode(",", $errors) . "] error");
            } catch (\Exception $e) {
                exitjson(403, $e->getMessage());
            }
        }
        $data['phone']  = $phone_id;
        $data['code']   = getcode(4);
        $data['smskey'] = self::setCode($data);
        return IS_DEBUG ? $data : ['smskey' => $data['smskey']];
    }

    /**
     * 设置验证码,session模式
     * @param  array $data 验证码验证码数组
     */
    public function setCode(array $data)
    {
        Session::set($this->sms_session_name, $data);
        Session::save();
        //设置验证token,3分钟有效期
        $phone_sms = implode('#', $data);
        return app()->jwt->enToken($phone_sms, 60 * 3, $phone_sms);
    }

    /**
     * 判断验证码,session模式
     * @param  string $phone_id 验证手机号
     * @param  string $sms_code 验证码验证码
     */
    public function isCode($phone_id, $sms_code)
    {
        if (! Session::has($this->sms_session_name)) {
            return false;
        }
        $smscode = Session::pull($this->sms_session_name);
        if ($smscode['phone_id'] != $phone_id || $smscode['code'] != $sms_code) {
            return false;
        }
        return true;
    }

    /**
     * 判断验证码,token模式
     * @param  string $phone_id 验证手机号
     * @param  string $sms_code 验证码验证码
     * @param  string $smskey 验证token
     */
    public function isCodeToken($phone_id, $sms_code, $smskey)
    {
        $phone_sms = $phone_id . '#' . $sms_code;
        $smscode   = app()->jwt->deToken($smskey, $phone_sms);
        return $smscode === false ? false : true;
    }
}
