<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * jwt认证与加密解密工具
 */
declare(strict_types=1);

namespace base\service;
use think\Request;
use think\facade\Config;
use Firebase\JWT\JWT;
use code\Code;

/**
 * jwt加解密
 */
class CheckJwt
{

    /** 
     * @var Request 
     */
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }


 
    /**
     * 接口鉴权
     */
    public function checkToken(): bool
    {
        if (!IS_DEBUG) {
            $sign      = $this->request->param('sign/s');      //获取签名
            $timestamp = $this->request->param('timestamp/s'); //获取时间戳 
            if (empty($sign) && empty($timestamp)) {
                exitjson(403, '缺少sign或timestamp参数');
            } else {
                $secret_id  = $this->request->apps->service_id;
                $secret_key = $this->request->apps->secret_key;
                if (empty($secret_id) && empty($secret_key)) {
                    exitjson(403, '缺少secret_id或secret_key钥匙');
                } else {
                    $param['sign']       = $sign;
                    $param['timestamp']  = $timestamp;
                    $param['secret_key'] = $secret_key;
                    if (time() - $timestamp > 300) { //大于5分钟
                        exitjson(403, '接口请求超时');
                    }
                    if (app('sign')->makeSign($param, $secret_id, 'md5') == $sign) {
                        return FALSE;
                    } else {
                        exitjson(403, '请求参数签名不正确');
                    }
                }
            }
        }
        return TRUE;
    }

    /**
     * 生成接口Token
     * @param $openid
     * @return string
     */
    public function createToken(int $uid)
    {
        $data['service_id'] = $this->request->apps->service_id;
        $data['id']         = $uid;
        return app('strcode')->enCode(json_encode($data), $this->request->apps->secret_key);
    }

    /** 加密
     * @param $jwt object|array $payload 代表JWT's payload的对象或数组
     * @return mixed 已编码的json web token字符串
     * @throws \think\Exception 读取配置失败时
     */
    public static function enJwt($jwt)
    {
        // 读取配置
        $secretKey = Config::get('api.jwt_secret_key');
        $algorithm = Config::get('api.jwt_algorithm');
        if (!$secretKey || !$algorithm) {
            return exitjson(10003);
        }
        //使用JWT解码并返回
        return self::enToken(Jwt::encode($jwt, $secretKey,$algorithm), Config::get('api.jwt_logout_time'));
    }

    /**
     * @param $jwt 已编码的json web token字符串
     * @return bool object|boolean 签名认证通过时，代表JWT加密的Data的对象;解码或签名认证失败时false
     * @throws \think\Exception 读取配置失败时
     */
    public static function deJwt($jwt)
    {
        // 读取配置
        $secretKey = Config::get('api.jwt_secret_key');
        $algorithm = Config::get('api.jwt_algorithm');
        if (!$secretKey || !$algorithm) {
            return exitjson(10003);
        }
        //使用JWT解码
        try {
            $decode = Jwt::decode(self::deToken($jwt), $secretKey, [$algorithm]);
            if ($decode) {
                return $decode;
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 加密
     * @param  string  $string 加密字符串
     * @param  integer $expiry 失效时间
     * @return mixed
     */
    public static function enToken($string, $expiry = 0)
    {
        return Code::en($string, Config::get('api.jwt_salt'), 'ENCODE', $expiry);
    }

    /**
     * 解密
     * @param  string $string 加密字符串
     * @return mixed
     */
    public static function deToken($string)
    {
        return Code::de($string, Config::get('api.jwt_salt'), 'DECODE');
    }
}
