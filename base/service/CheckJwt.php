<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * jwt认证与加密解密工具
 */

declare(strict_types=1);

namespace base\service;
use code\Code;
use Firebase\JWT\JWT as JwtClass;
use Firebase\JWT\Key;
use think\facade\Config;
use think\Request;

/**
 * jwt加解密
 */
class CheckJwt
{
    /**
     * @var Request
     */
    protected $request;

    /**
     * JWT的配置信息
     * @var array
     */
    protected static $config;

    public function __construct(Request $request)
    {
        self::$config  = Config::get('api');
        $this->request = $request;
    }

    /** 加密
     * @param mixed $jwt 要加密的Data对象
     * @return mixed 已编码的json token字符串
     * @throws \think\Exception 读取配置失败时
     */
    public static function enJwt($jwt)
    {
        try {
            return JwtClass::encode([
                'data' => self::enToken($jwt),
                'iat'  => time(),
                'exp'  => time() + self::$config['jwt_logout_time'] ?? 604800, //604800 = 7天
                'nbf'  => time() - self::$config['jwt_logout_time'] ?? 604800,
            ], self::$config['jwt_secret_key'], self::$config['jwt_algorithm']);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * @param mixed $jwt 已编码的json web token字符串
     * @return mixed 签名认证通过时，代表JWT加密的Data的对象;解码或签名认证失败时false
     * @throws \think\Exception 读取配置失败时
     */
    public static function deJwt($jwt)
    {
        try {
            $jwt = (array) JwtClass::decode($jwt, new Key(self::$config['jwt_secret_key'], self::$config['jwt_algorithm']));
            return self::deToken($jwt['data']);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 加密
     * @param  string  $string 加密字符串
     * @param  integer $expiry 失效时间
     * @param  string  $jwt_salt jwt密钥
     * @return mixed
     */
    public static function enToken($string, $expiry = 0, $jwt_salt = '')
    {
        $jwt_logout_time = $expiry ? $expiry : self::$config['jwt_logout_time'] ?? 604800; //604800 = 7天;
        return Code::en($string, self::$config['jwt_salt'] . $jwt_salt, 'ENCODE', $jwt_logout_time);
    }

    /**
     * 解密
     * @param  string $string 加密字符串
     * @param  string  $jwt_salt jwt密钥
     * @return mixed
     */
    public static function deToken($string, $jwt_salt = '')
    {
        try {
            return Code::de($string, self::$config['jwt_salt'] . $jwt_salt);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * makeSign 生成签名
     * @param array $data 数据数组
     * @param string $signType 签名类型
     * @param string $key 密钥
     * @return string
     */
    public static function makeSign(array $data, $key, $signType = 'HMAC-SHA256')
    {
        ksort($data);
        $string = self::toUrlParams($data) . "&key=" . $key;
        if ($signType == 'md5') {
            $string = md5($string);
        } else {
            $string = hash_hmac("sha256", $string, $key);
        }
        return strtoupper($string);
    }

    /**
     * ToUrlParams格式化参数格式化并删除空值,生成url参数
     * @param $data
     * @return string
     */
    public static function toUrlParams(array $data)
    {
        $buff = "";
        foreach ($data as $k => $v) {
            if ($k != "sign" && $v !== "null" && $v !== "" && ! is_null($v) && ! is_array($v)) {
                $buff .= $k . "=" . $v . "&";
            }
        }
        $buff = trim($buff, "&");
        return $buff;
    }
}
