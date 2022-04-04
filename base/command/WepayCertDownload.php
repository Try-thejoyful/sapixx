<?php
/**
 * @copyright  Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 微信支付平台证书下载
 */
namespace base\command;
use think\console\Command;
use think\console\Input;
use think\console\input\Argument;
use think\console\Output;
use think\facade\Config;
use base\model\SystemAppsConfig;
use base\model\SystemApps;
use EasyWeChat\Pay\Application;
use util\Dir;
use Hashids\Hashids;

class WepayCertDownload extends Command
{
    
    protected function configure()
    {
        $this->setName('WepayCertDownload')
        ->addArgument('name',Argument::OPTIONAL)
        ->addOption('apps_id','i',2,'租户应用ID参数 --apps_id  1 或 -i 1')
        ->setDescription('微信平台正式下载工具');
    }

    protected function execute(Input $input, Output $output)
    {
        try {
            $name = trim($input->getArgument('name'));
            $name = $name ?:'sapixx';
            $output->writeln("微信支付平台证书 -- 开始下载");
            $output->writeln("——————————————————————");
            if($name == 'sapixx'){
                $config = Config::get('config.wechat_pay');
                $storage = PATH_STORAGE.DS.'sapixx'.DS;
            }else{
                if($name != 'wechatpay' && $name != 'wechatsp' ){
                    $output->writeln("参数只能是 sapixx|wechatpay|wechatsp 其一");die; 
                }
                $apps_id = $input->getOption('apps_id');
                if (!$apps_id) {
                    $output->writeln("选项 --apps_id 或 -i 应用ID为整数");die; 
                }
                $appsConfig  = SystemAppsConfig::where(['title' => $name == 'wechatpay'?'wechatpay':'wechatsp'])->field('config,title,apps_id')->apps($apps_id)->find();
                if(empty($appsConfig)){
                    $output->writeln("未找到应用初始配置选项");die; 
                }
                if (strlen($appsConfig->config['secretv3']) != 32) {
                    $output->writeln("无效的ApiV3Key，长度应为32个字节");die; 
                }
                if(is_file($appsConfig->config['certkey'])){
                    $output->writeln("支付证书必须上传");die; 
                }
                if(is_file($appsConfig->config['cert'])){
                    $output->writeln("支付证书秘钥必须上传");die; 
                }
                $config = $appsConfig->config;
                $apps = SystemApps::with('app')->where(['id' => $apps_id])->find();
                $hashids = new Hashids(config('api.jwt_salt'),6,config('api.safeid_meta'));
                $storage = PATH_STORAGE.DS.$apps->app->appname.DS.$hashids->encode($apps_id).DS;
            }
            $setting['mch_id']        = $config['mchid'];
            $setting['secret_key']    = $config['secretv3'];
            $setting['private_key']   = $config['certkey'];
            $setting['certificate']   = $config['cert'];
            $setting['http']['throw'] = false;
            $app = new Application($setting);
            $response = $app->getClient()->get('v3/certificates');
            if ($response->isFailed()) {
                $output->writeln($response);die; 
            }
            if(empty($response['data'][0])){
                $output->writeln('平台证书下载失败');die; 
            }
            $data = $response['data'][0];
            $ciphertext = self::decryptCiphertext($data,$app->getMerchant()->getSecretKey());
            $cert = $storage.$data['serial_no'].'.pem';
            if(!Dir::fileBody($cert,$ciphertext)){
                $output->writeln("平台正式保存失败,请查看runtime是否有写权限");die; 
            }
            if($name == 'wechatpay' || $name == 'wechatsp' ){
                $config['platform_certs'] = str_replace('\\','/',substr($cert,strlen(PATH_STORAGE)));
                $config['serial_no']      = $data['serial_no'];
                $appsConfig->config = $config;
                $appsConfig->save();
            }
            $output->writeln('证书名称：'.$data['serial_no'].'.pem');
            $output->writeln('开始日期：'.$data['effective_time']);
            $output->writeln('结束日期：'.$data['expire_time']);
            $output->writeln("——————————————————————");
            $output->writeln("微信支付平台证书 -- 下载成功");
        } catch (\Exception $e) {
            $output->writeln($e->getMessage());
        }
    }

    /**
     * decryptCiphertext  AEAD_AES_256_GCM 解密加密后的证书内容得到平台证书的明文
     * sodium_crypto_aead_aes256gcm_decrypt >=7.2版本 
     * 去php.ini里面开启下libsodium扩展就可以，之前版本需要安装libsodium扩展，具体查看php.net
     * （ps.使用这个函数对扩展的版本也有要求哦，扩展版本 >=1.08）
     * @param $data
     * @param $key
     * @return string
     */
    public static function decryptCiphertext(array $data,string $aesKey){
        $check_sodium_mod = extension_loaded('sodium'); 
        if($check_sodium_mod === false){ 
            echo '没有安装sodium模块';die; 
        } 
        $check_aes256gcm = sodium_crypto_aead_aes256gcm_is_available(); 
        if($check_aes256gcm === false){ 
            echo '当前不支持AES256GCM';die; 
        }
        if (strlen($aesKey) != 32) {
            echo '无效的ApiV3Key，长度应为32个字节';die; 
        }
        $encryptCertificate = $data['encrypt_certificate'];//证书内容
        $ciphertext         = $encryptCertificate['ciphertext'];//加密后的证书内容;         
        $associated_data    = $encryptCertificate['associated_data'];//加密证书的随机串,固定值:certificate; 
        $nonce              = $encryptCertificate['nonce'];//加密证书的随机串,加密证书的随机串
        return sodium_crypto_aead_aes256gcm_decrypt(base64_decode($ciphertext),$associated_data,$nonce,$aesKey); 
    }
}