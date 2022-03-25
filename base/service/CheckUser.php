<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 用户登录Session管理
 */
namespace base\service;
use think\facade\Session;
use think\facade\Request;
use base\model\SystemUser;
use code\Code;

class CheckUser
{

    /**
     * Session名称
     * @var string
     */
    protected $user_session = 'sapixx_user';
    protected $user_key     = 'sapixx_user_key';

    /**
     * 构造方法
     * @access public
     * @param  App  $app  应用对象
     */
    public function __construct()
    {
        $this->user_session = uuid(4,false,Request::host(true)."sapixx_user");
        $this->user_key     = uuid(4,false,Request::host(true)."sapixx_user_key");
    }

    /**
     * ##########################################
     * 判断是否登录
     * @access public
     * @return boolean
     */
    public function getLogin()
    {
        if (Session::has($this->user_session)) {
            $user_id = Code::de(Session::get($this->user_session),$this->user_key);
            if ($user_id) {
                return SystemUser::where(['id' => $user_id, 'is_lock' => 0])->hidden(['password','safe_password'])->find();
            }
        }
        return false;
    }

    /**
     * 登录后台管理Session
     * @access public
     */
    public function setLogin($id)
    {
        Session::set($this->user_session,Code::en($id,$this->user_key));
        Session::save();
    }

    /**
     * 退出后台管理Session
     * @access public
     */
    public function clearLogin()
    {
        Session::delete($this->user_session);
        Session::save();
    }
}
