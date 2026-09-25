<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 判断是否工程师
 */
namespace app\workstar\middleware;
use app\workstar\model\WorkstarEngineer;
class Engineer
{

    /**
     * @param \think\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle(\think\Request $request, \Closure $next)
    {
        $engineer = WorkstarEngineer::apps()->uid()->field('id,level,title,phone')->find();
        if(!$engineer){
            return exitjson(403,'帐号没有权限');
        }
        $request->engineer = $engineer;
        return $next($request);
    }

    public function end(\think\Response $response)
    {
        // 回调行为
    }
}
