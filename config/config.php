<?php
return [
    /**
     * 站点信息根据需要自行扩展
     */
    'site' => [
        'title'    => '撒皮|Sapi++', //站点名称
        'subtitle' => '简约的SaaS应用管理引擎', //站点副标题
        'logo'     => '/common/img/logo.png', //站点Logo,基于public目录
        'url'      => 'https://www.sapixx.com', //网址
        'safe_ip'  => '127.0.0.1',  ///安全IP,设置后只有指定IP可以进入后台（无授权的不提示默认跳转的首页）
        'icp'      => '工信部ICP备10000000号', //站点ICP备案号
    ],

    /**
     * 微信开发平台
     * 授权事件接收   https://www.*.com/wechatopen/ticket.html
     * 消息与事件接收 https://www.*.com/wechatopen/$APPID$/message
     */
    'we_open' => [
        'app_id'  => '', //开发平台APPID
        'secret'  => '',
        'token'   => '',    //32位长度
        'aes_key' => '',  //消息加解密Key43位长度
    ],

    /**
     * 微信支付
     * 购买应用的收款商户号
     */
    'we_pay' => [
        'app_id' => '',  //发起微信支付的APPID
        'mch_id' => '', //收款商户号
        'key'    => '', //API密钥
    ],

    /**
     * 管理端认证服务号
     * 用户扫码关注并登录租户端(限服务号)
     * 服务器地址(URL) https://www.*.com/apis/wechat/scanLogon
     */
    'we_account' => [
        'account' => false,//是否开启扫码关注登录
        'app_id'  => '', //APPID
        'secret'  => '',
        'token'   => '',  //如不填写则默认为“TOKEN”
        'aes_key' => '', 
    ],

   /**
     * QQ地图定位服务
     */
    'we_lbs' => [
        'key' => '',
    ],

    /**
     * 阿里云市场接口服务
     */
    'aliyun_market_api' => [
        'appkey'    => '',
        'appsecret' => '',
        'appcode'   => '',
        'price'     => 0.45  //应用调用扣除价格
    ],

    /**
     * API接入服务
     * topthink.com API市场https://market.topthink.com/api
     */
    'topthink_api' => [
        'appcode'    => '',
        'signId'     => 1,   //签名id，在我的服务->短信服务->签名管理里面查看
        'templateId' => 2,     //模板id，在我的服务->短信服务->模板管理里面查看
        'price'      => 0.05,  //每次请求扣除租户多少钱(最小到分)
    ]
];
