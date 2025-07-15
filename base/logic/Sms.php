<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 短信验证码服务
 */

namespace base\logic;

use think\Request;
use think\facade\Session;
use base\model\SystemTenant;
use base\model\SystemTenantBill;
use Overtrue\EasySms\EasySms;
use Overtrue\EasySms\Strategies\OrderStrategy;
use Overtrue\EasySms\Exceptions\NoGatewayAvailableException;

class Sms
{
    protected $sms_session_name = 'sapixx#com/smscode';  //SESSION值
    protected $request;
    protected $expire = 120;

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->sms_session_name = uuid(5, false, $this->request->host(true) . "sapixx#com/smscode");
    }
    /**
     * 发送短信
     * @param bool $is_buy 是否购买短信
     */
    public function loadSmsService(bool $is_buy = false, $config = [])
    {
        if (empty($config) || empty($config['default']) || empty($config['gateways'])) {
            exitjson(403, '短信服务网关未配置');
        }
        if ($is_buy && $this->request->tenant) {
            if (money($this->request->tenant->money + $this->request->tenant->lock_money) < money($config['price'])) {
                abort(403, '帐号余额不足,请联系应用服务商');
            }
            SystemTenantBill::create(['money' => -$config['price'], 'state' => 1, 'tenant_id' => $this->request->tenant->id, 'order_sn' => uuid(), 'message' => '发送短信']);
            SystemTenant::moneyDec($this->request->tenant->id, $config['price']);
        }
        return new EasySms([
            'timeout' => 5.0,
            'default' => [
                'strategy' => OrderStrategy::class,
                'gateways' => $config['default']
            ],
            'gateways' => $config['gateways']
        ]);
    }

    /**
     * 短信验证码发送
     * @param integer $phone_id  接受手机号
     * @param integer $tenant_id 用户ID
     * @param string  $tpl_name 签名
     * @return array
     */
    public function getCode(int $phone_id, int $is_buy = 0)
    {
        $data['phone_id'] = $phone_id;
        $data['code'] = getcode(4);
        if (!IS_DEBUG) {
            try {
                $config = config('config.sms', []);
                $this->loadSmsService($is_buy ? true : false, $config)->send($phone_id, [
                    'content' => '您的验证码为:' . $data['code'],
                    'template' => $config['templateId'] ?? '',
                    'data' => [
                        'code' => $data['code']
                    ],
                ]);
            } catch (NoGatewayAvailableException $e) {
                $errors = [];
                foreach ($e->getExceptions() as $channel => $exception) {
                    $errors[] = "短信通道 [{$channel}] 发送失败";
                }
                abort(403, "短信通道 [" . implode(",", $errors) . "] 发送失败");
            } catch (\Exception $e) {
                abort(403, $e->getMessage());
            }
        }
        self::setCode($data);
        return IS_DEBUG ? $data : [];
    }

    /**
     * 发送短信
     * @param int $phone 接受手机号
     * @param array $data 短信内容 
     * @param bool $is_buy 是否需要付费
     */
    public function sendSms(int $phone, array $data, bool $is_buy = false)
    {
        try {
            $config = config('config.sms', []);
            return $this->loadSmsService($is_buy ? true : false, $config)->send($phone, $data);
        } catch (NoGatewayAvailableException $e) {
            $errors = [];
            foreach ($e->getExceptions() as $channel => $exception) {
                $errors[] = "短信通道 [{$channel}] 发送失败";
            }
            abort(403, "短信通道 [".implode(",", $errors)."] 发送失败");
        } catch (\Exception $e) {
            abort(403, $e->getMessage());
        }
    }

    /**
     * 设置验证码
     * @param  string $phone_id 验证手机号
     * @param  string $sms_code 验证码验证码
     */
    public function setCode(array $data)
    {
        Session::set($this->sms_session_name, $data);
        Session::save();
    }

    /**
     * 判断验证码
     * @param  string $phone_id 验证手机号
     * @param  string $sms_code 验证码验证码
     */
    public function isCode($phone_id, $sms_code)
    {
        if (!Session::has($this->sms_session_name)) {
            return false;
        }
        $smscode = Session::pull($this->sms_session_name);
        if ($smscode['phone_id'] != $phone_id || $smscode['code'] != $sms_code) {
            return false;
        }
        return true;
    }
}
