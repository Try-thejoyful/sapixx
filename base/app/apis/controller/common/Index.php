<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 全端公共接口
 */
declare(strict_types=1);

namespace base\app\apis\controller\common;
use base\ApiController;
use base\model\SystemUser;
use invite\Invite;

class Index extends ApiController
{
    //不需要登录验证
    protected $aclOff = ['getPhoneSms','getCodeUser'];
    //请求方式
    protected $method = [
        'getPhoneSms' => 'post',
    ];

    /**
     * 获取登录和注册验证码
     */
    public function getPhoneSms()
    {
        $phone = input('phone/d');
        if (empty($phone)) {
            return enjson(403,'Phone number is required');
        }
        $sms = app()->sms->getCode($phone);
        return enjson(200,$sms);
    }

    /**
     * 通过邀请码获取Basic info
     */
    public function getCodeUser()
    {
        $uid = Invite::deCode($this->request->param('ucode/s'));
        if (empty($uid)) {
            return enjson(204);
        }
        $rel = SystemUser::apps()->where(['id' => $uid])->field('face,nickname,phone,invite_code')->append(['as_nickname','as_phone','as_face'])->findOrEmpty();
        return enjson($rel->isEmpty() ? 204 : 200, $rel);
    }

    /**
     * 获取Basic info
     */
    public function getUserProfile()
    {
        $rel = SystemUser::apps()->where(['id' => $this->request->user->id])->field('face,nickname,phone,invite_code')->append(['as_nickname','as_phone','as_face'])->findOrEmpty();
        return enjson($rel->isEmpty() ? 204 : 200, $rel);
    }

    /**
     * 验证是否设置Security password
     * @param  int $uid 用户ID
     * @param  string $safepassword 验证的Security password
     */
    public function checkSafePassword()
    {
        if (IS_POST) {
            $param['safepassword'] = $this->request->param('safepassword/s');
            $this->validate($param, 'User.chickPassword');
            if (password_verify(md5($param['safepassword']), $this->request->user->safe_password)) {
                return enjson(200, 'Validation passed');
            } else {
                return enjson(403, 'Incorrect security password');
            }
        } else {
            if (empty($this->request->user->phone)) {
                return enjson(302, 'Please verify your phone number first');
            }
            if (empty($this->request->user->safe_password)) {
                return enjson(204, 'Security password is not set');
            } else {
                return enjson(200, 'Security password is set');
            }
        }
    }

    /**
     * 设置Security password
     */
    public function setSafePassword()
    {
        if (request()->isPost()) {
            $param = [
                'safepassword' => $this->request->param('safepassword/s'),
                'resafepassword' => $this->request->param('resafepassword/s'),
                'code' => $this->request->param('code/s'),
            ];
            $this->validate($param, 'User.setSafePassword');
            //判断验证码
            if (!app()->sms->isCode($this->request->user->phone, $param['code'])) {
                return enjson(403, 'Invalid verification code');
            }
            $data['safe_password'] = password_hash(md5($param['safepassword']), PASSWORD_DEFAULT);
            $data['id'] = $this->request->user->id;
            $result = SystemUser::update($data);
            if ($result) {
                return enjson(200);
            }
            return enjson(403, 'Update failed');
        }
    }
}