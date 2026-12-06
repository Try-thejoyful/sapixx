<?php

/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * WeChat Pay平台证书下载
 */

declare(strict_types=1);

namespace base\command;

use EasyWeChat\Pay\Application;
use think\console\Command;
use think\console\Input;
use think\console\input\Argument;
use think\console\Output;
use think\facade\Config;
use util\Dir;
use util\Sign;

class WepayCertDownload extends Command
{
    protected function configure()
    {
        $this->setName('cert:wechat')->addArgument('name', Argument::OPTIONAL)->setDescription('WeChat platform certificate download tool; add sp for service-provider certs');
    }

    protected function execute(Input $input, Output $output)
    {
        try {
            $name   = trim($input->getArgument('name') ?? '');
            $config = $name ? Config::get('config.wechat_sp') : Config::get('config.wechat_pay');
            if (strlen($config['secretv3']) != 32) {
                $output->writeln("Invalid ApiV3Key; length must be 32 bytes");
                return;
            }
            if (! file_exists(PATH_STORAGE . $config['certkey'])) {
                $output->writeln("Payment certificate private key must be configured");
                return;
            }
            if (! file_exists(PATH_STORAGE . $config['cert'])) {
                $output->writeln("Payment certificate must be configured");
                return;
            }
            if (! Dir::isDirs(PATH_STORAGE)) {
                $output->writeln("Directory Private is not writable");
                return;
            }
            $storage = PATH_STORAGE . DS . 'base' . DS . ($name ? 'wechatsp' : 'wechatpay') . DS;
            if (! Dir::isDirs($storage)) {
                Dir::mkDirs($storage);
            }
            $setting['mch_id']        = $config['mchid'];
            $setting['secret_key']    = $config['secretv3'];
            $setting['private_key']   = PATH_STORAGE . $config['certkey'];
            $setting['certificate']   = PATH_STORAGE . $config['cert'];
            $setting['http']['throw'] = false;
            $response                 = (new Application($setting))->getClient()->get('v3/certificates');
            /** @var \EasyWeChat\Kernel\HttpClient\Response $response */
            if ($response->isFailed()) {
                $output->writeln($response['message']);
                return;
            }
            if (empty($response['data'][0])) {
                $output->writeln('Failed to download platform certificate');
                return;
            }
            $data       = $response['data'][0];
            $ciphertext = Sign::decryptCiphertext($data, $setting['secret_key']);
            $cert       = $storage . $data['serial_no'] . '.pem';
            if (! Dir::fileBody($cert, $ciphertext)) {
                $output->writeln("Failed to save platform certificate; check write permission on Private");
                return;
            }
            $output->writeln('Certificate name: ' . $data['serial_no'] . '.pem');
            $output->writeln('Effective from: ' . $data['effective_time']);
            $output->writeln('Expires at: ' . $data['expire_time']);
            $output->writeln("WeChat Pay 3.0 platform certificate synced successfully");
        } catch (\Exception $e) {
            $output->writeln($e->getMessage());
        }
    }
}
