<?php
return [
    /**
     * 站点信息根据需要自行扩展
    */
    'site' => [
        'safe_ip'  => '127.0.0.1',  ///安全IP,设置后只有指定IP可以进入后台（无授权的不提示默认跳转的首页）
        'logo'     => '/static/logo.png', //站点Logo，基于Public目录下为Logo访问目录
        'title'    => '', //站点名称
        'subtitle' => '', //站点副标题
        'icp'      => '', //站点ICP备案号
        'contacts' => '',  //联系方式
        'address'  => '',  //联系地址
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
     */
    'we_pay' => [
        'app_id'      => '',  //发起微信支付的APPID
        'mch_id'      => '', //收款商户号
        'key'         => '',//API密钥
        'api_v3'      => '',//APIv3密钥
        'cert_path'   => '',  //支付证书
        'key_path'    => '',//证书密钥
    ],

    /**
     * 用户扫码关注登录张哈(限服务号)
     * 服务器地址(URL) https://www.*.com/openapi/v1/member/scanLogon
     */
    'we_account' => [
        'account' => true,  //是否开启公众号服务
        'app_id'  => '', //服务号的APPID
        'secret'  => '',  //限32位(AppSecret)
        'token'   => '',  //必须为英文或数字，长度为3-32字符。如不填写则默认为“TOKEN”
        'aes_key' => '', //EncodingAESKey 公众号消息加密密钥由43位字符组成，可随机修改，字符范围为A-Z，a-z，0-9。
    ],

    /**
     * 腾讯云市场
     * 授权回调域 你的平台网址
     */
    'we_cloud_market_app' => [
        'app_id'     => '',  //腾讯云市场提供的APPID
        'secret_key' => '', //SecretKey
        'secret_id'  => '', //SecretId
        'encry_key'  => '', //限43位
        'Token'       => '',     //Token
    ],

    /**
     * 阿里云市场接口服务
     */
    'aliyun_market_api' => [
        'appkey'=> '',
        'appsecret'=> '',
        'appcode'=> '', 
        'price'    => 0.45  //应用调用扣除价格
    ],

    /**
     * 阿里云短信
     */
    'aliyun_sms' => [
        'access_key'    => '',
        'access_secret' => '',
        'product'       => "",   //默认短信签名
        'template_code' => "",  //模版CODE,仅支持${code}一个变量
        'price'         => 0.045,   //应用每次请求短信价格
    ],

    /**
     * QQ地图定位服务
     */
    'qq_lbs' => [
        'key' => '',
    ]
];
