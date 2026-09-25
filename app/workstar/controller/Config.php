<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 配置
 */
namespace app\workstar\controller;
use app\workstar\model\WorkstarConfig;
use app\workstar\model\WorkstarSetting;

class Config extends Common
{
    /**
     * 打印机配置
     * @return void
     */
    public function index()
    {
        if (IS_POST) {
            $data = [
                'memberCode' => $this->request->param('memberCode/s'),
                'apiKey'     => $this->request->param('apiKey/s'),
                'deviceNo'   => $this->request->param('deviceNo/s'),
                'select'     => $this->request->param('size/d', 0),
                'printer'    => $this->request->param('printer/a'),
            ];
            $this->validate($data, 'Config.edit');
            $config = WorkstarConfig::apps()->find();
            if ($config) {
                WorkstarConfig::where(['apps_id' => $this->request->apps->id])->update($data);
            } else {
                $data['apps_id'] = $this->request->apps->id;
                WorkstarConfig::create($data);
            }
            return enjson(200);
        } else {
            $view['info']    = WorkstarConfig::apps()->find();
            $view['printer'] = config('config.printer');
            return view()->assign($view);
        }
    }

    /**
     * 配置文件
     * @return void
     */
    public function setting()
    {
        if (IS_POST) {
            $param['show_type']    = $this->request->param('show_type/d', 0);
            $param['is_any']       = $this->request->param('is_any/d', 0);
            $param['is_multiple']  = $this->request->param('is_multiple/d', 0);
            $param['overtime']     = $this->request->param('overtime/d', 0);
            $param['timespan']     = $this->request->param('timespan/d', 0);
            $param['notice_type']  = $this->request->param('notice_type/a', []);
            $param['notice']       = $this->request->param('notice/a',[]);
            $this->validate($param,'config.setting');
            $setting = WorkstarSetting::apps()->find();
            $data['config'] = $param;
            if ($setting){
                WorkstarSetting::where(['apps_id' => $this->request->apps->id])->update($data);
            } else {
                $data['apps_id'] = $this->request->apps->id;
                WorkstarSetting::create($data);
            }
            return enjson(200);
        } else {
            $view['setting'] = WorkstarSetting::setting();
            return view()->assign($view);
        }
    }
}
