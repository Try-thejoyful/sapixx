var api   = require('./utils/request');
var util  = require('./utils/util');
let cache = require('./utils/cache.js');
var siteInfo = require('config.js');
App({
  globalData: {
    isAndroid: false,//是否Android
    loginuser:[],    //登录用户
    appConfig: [],   //应用配置
    ucode:"",//邀请码
    city:[],//所在城市
    gps: [],//城市经纬度
    startBarHeight:20,
    navgationHeight:44
  },
  //生命周期函数--监听小程序初始化
  onLaunch:function (options) {
    this.apiroot = siteInfo.siteroot; //设置api地址
    this.appname = siteInfo.name;     //设置应用名称
    this.updateMiniapp();  //小程序更新
    this.setNavigation();  //工具栏
    this.isAndroid();     //判断操作系统是Android/iOS
    this.getLocation();
    this.getConfig()
  },
  //应用配置
  getConfig: function () {
    //应用配置
    if (util.isNull(wx.getStorageSync('config'))) {
      api.Get('openapi/v1/config',(result) => {
        wx.setStorageSync('config',result.data);
      })
    }
    //获取配置
    if (util.isNull(cache.cacheGet('appConfig'))) {
      api.Get('api/v4/allwin/config/index',(result)=>{
        this.globalData.appConfig = result.data;
        cache.cachePut('appConfig',result.data,432000)
      })
    }else{
      this.globalData.appConfig = cache.cacheGet('appConfig');
    }
    //登录用户信息
    var loginuser = wx.getStorageSync('loginuser');
    if (!util.isNull(loginuser)) {
      this.globalData.loginuser = loginuser;
    }
  },
  //登录状态
  loginState: function (callback) {
    wx.checkSession({
      success(rel) {
        if (util.isNull(wx.getStorageSync('session_id'))) {
          typeof callback == "function" && callback(false)
        }else{
          typeof callback == "function" && callback(true)
        }
      },
      fail(rel) {
        typeof callback == "function" && callback(false)
      }
    })
  },
  //判断是否登录
  isLogin: function (callback) {
    if (util.isNull(wx.getStorageSync('session_id'))) {
      wx.checkSession({
        success(rel) {
          if (util.isNull(wx.getStorageSync('token')) || util.isNull(wx.getStorageSync('loginuser'))){
            wx.navigateTo({
              url: '/pages/helper/login'
            })
          } else {
            typeof callback == "function" && callback(true)
          }
        },fail(rel) {
          wx.navigateTo({
            url: '/pages/helper/login'
          })
        }
      })
    }else{
      typeof callback == "function" && callback(true)
    }
  },
  //微信小程序登录
  doLogin: function (options, callback) {
    let that = this;
    wx.login({
      success: function (res) {
        api.Post('openapi/v1/login', {
          code: res.code,
          user_info: options.detail.rawData,
          encrypted_data: options.detail.encryptedData,
          iv: options.detail.iv,
          signature: options.detail.signature,
          official_uid: wx.getStorageSync('official_uid'),
          invite_code: that.globalData.ucode
        }, function (result) {
          wx.setStorageSync('token', result.data.token);
          wx.setStorageSync('session_id',result.data.session_id);
          wx.setStorageSync('loginuser', result.data);
          that.globalData.loginuser = result.data;
          callback && callback(true);
        })
      },
      fail: function () {
        callback && callback(false);
      }
    });
  },
  //调用微信支付
  doWechatPay: function (data,successCallback, failCallback) {
    var dataMap = {
      timeStamp: data.timestamp,
      nonceStr: data.nonceStr,
      package: data.package,
      signType: data.signType,
      paySign: data.paySign,
      success: successCallback,
      fail: failCallback
    }
    wx.requestPayment(dataMap);
  },
  /**
    * 确认窗口并返回
    */
  wxLayer: function (message, callback) {
    wx.showModal({
      content: message,
      success: (rel) => {
        if (rel.confirm) {
          typeof callback == "function" && callback()
        }
      }
    })
  },
  /**
   * 弹窗提示
   */
  wxAlert: function (message, callback) {
    wx.showModal({
      content: message, showCancel: false,
      success: (rel) => {
        if (rel.confirm) {
          typeof callback == "function" && callback()
        }
      }
    })
  },
  //用全局变量保存邀请码
  getParam: function (options,callback) {
    let that = this;
    if (options.scene) {
      var options = util.strToArray(decodeURIComponent(options.scene));
      if (!util.isNull(options.ucode)) {
        that.globalData.ucode = options.ucode;
      }
    } else {
      if (!util.isNull(options.ucode)) {
        that.globalData.ucode = options.ucode;
      }
    }
    typeof callback == "function" && callback(options)
  },
  /**
   * 更新小程序
   */
  updateMiniapp: function () {
    var that = this;
    if (wx.canIUse('getUpdateManager')) {
      const updateManager = wx.getUpdateManager()
      //判断是否有新的小程序
      updateManager.onCheckForUpdate(function (res) {
        if (res.hasUpdate) {
          updateManager.onUpdateReady(function () {
            wx.clearStorage()    //清理缓存
            that.getLocation();
            wx.showModal({
              showCancel: false,
              title: '更新提示',
              content: '新版本已经升级完成，请重启应用!',
              success: function (res) {
                updateManager.applyUpdate()
              }
            })
          })
          //新的版本下载失败
          updateManager.onUpdateFailed(function () {
            wx.showModal({
              showCancel: false,
              title: '已经有新版本了哟~',
              content: '新版本自动升级失败了~请您删除当前小程序，重新搜索打开哟~',
              success: function (res) {
                updateManager.applyUpdate()
              }
            })
          })
        }
      })
    } else {
      wx.showModal({
        title: '提示',
        content: '当前微信版本过低，无法使用该功能，请升级到最新微信版本后重试。'
      })
    }
  },
  /**
   * Navgation导航的高度
   */
  setNavigation() {
    const  { height }  = wx.getMenuButtonBoundingClientRect();
    wx.getSystemInfo({
      success:(e) => {
        this.globalData.startBarHeight = e.statusBarHeight;
        this.globalData.navgationHeight = height+12;
      }
    })
  },
 /**
 * 拨打电话
 */
  callPhone: function (e) {
    var phone_number = e.currentTarget.dataset.phone,
        config = wx.getStorageSync('config');
    wx.showModal({
      title: '拨打电话:' + phone_number,
      content: '联系我时请说明是在【' + config.app_name + '】看到的，谢谢！',
      success: function (res) {
        if (res.confirm) {
          wx.makePhoneCall({
            phoneNumber: phone_number
          })
        }
      }
    })
  },
  /**
   * 判断操作系统是Android/iOS
   */
  isAndroid: function () {
    let that = this;
    wx.getSystemInfo({
      success: function (res) {
        that.globalData.isAndroid = res.platform == "ios" ? false : true
      }
    })
  },
  /**
   * 获取经纬度
   */
  getLocation: function () {
    var that = this
    wx.authorize({
      scope: 'scope.userLocation',
      success(res) {
        wx.getLocation({
          type: 'wgs84',
          success: function (res) {
            that.globalData.gps['latitude'] = res.latitude;
            that.globalData.gps['longitude'] = res.longitude;
            wx.setStorageSync('gps',that.globalData.gps['latitude'] + '/' + that.globalData.gps['longitude'])
          }
        })
      }
    })
  },
  /**
   * 打开浏览器
   */
  webview:function (url) {
    wx.navigateTo({
      url: '/pages/helper/webview?src=' + url
    })
  },
  //调用API
  api: function () {
    return api;
  },
  //工具集
  util: function () {
    return util;
  }
});