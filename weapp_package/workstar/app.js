const api = require('./utils/request'),util = require('./utils/util'),cache = require('./utils/cache')

App({
  /**
   * 全局变量
   */
  globalData: {
		uid:0,
		config:{},
		lbs:{}
  },
  /**
   * 生命周期函数--监听小程序初始化
   */
  onLaunch: function () {
		this.updateMiniapp();
		if (cache.cacheGet('token')) {
			this.globalData.uid = cache.cacheGet('token').uid;
		}
	},
	/**
	 * 应用配置
	 */
	getConfig:function (callback,reset) {
		if(reset && util.isNull(this.globalData.config) == false){
			typeof callback == "function" && callback(this.globalData.config)
		}else{
			cache.cacheRem('config'); 	//删除原来的配置
			api.Get('api/v1.0/workstar/user/config',(result) => {
				this.globalData.config = result.data;
				cache.cachePut('config',result.data,432000)
				typeof callback == "function" && callback(result.data)
			})
		}
	},
	//判断是否登录
	isLogin: function (callback) {
		this.loginState(callback,true)
	},
	//登录状态
	loginState:function (callback,islogin) {
		if (cache.cacheGet('token')) {
			typeof callback == "function" && callback(cache.cacheGet('token'))
		} else {
			islogin?wx.navigateTo({url:"/helper/login"}):(typeof callback == "function" && callback(false))
		}
	},
	//微信小程序登录
	doLogin:function (callback) {
		wx.login({
			success:(res)=>{
				api.Post('apis/service/login/weapp', {code: res.code},(result)=>{
					if (result.code == 200) {
						cache.cachePut('token',result.data,604800)
						this.globalData.uid = result.data.uid;
						callback && callback(true);
						if (!result.data.is_getUserProfile) {
							wx.navigateTo({
								url: '/helper/userProfile',
							})
						}
					} else {
						callback && callback(false);
					}
				})
			},
			fail:()=>{
				callback && callback(false);
			}
		});
	},
  //自动获取经纬度
  getLocation: function (callback) {
    var that = this;
    wx.getSetting({
      success(rel) {
        if (rel.authSetting['scope.userLocation']) {
          wx.getLocation({type: 'wgs84',success:function(res){
            that.globalData.lbs = {lng:res.longitude,lat:res.latitude}
            typeof callback == "function" && callback(res)
          }}) 
        }else{
          wx.authorize({scope: 'scope.userLocation',success(rel) {
            wx.getLocation({type: 'wgs84',success:function(res) {
              that.globalData.lbs = {lng:res.longitude,lat:res.latitude}
              typeof callback == "function" && callback(res)
            }})
          }})
        }
      }
    }) 
  },
  //手动选择位置并返回坐标
  getMaps:function (callback) {
    wx.chooseLocation({
      success: (res) => {
        typeof callback == "function" && callback(res)
      },
      fail:() => {
        wx.getSetting({
          success:(res) => {
            var statu = res.authSetting;
            if (!statu['scope.userLocation']) {
              wx.showModal({
                title: '授权位置服务',
                content: '为提供更好服务,需获取您的位置信息,请确认授权',
                success: (tip) => {
                  if (tip.confirm) {
                    wx.openSetting({
                      success: (data)=>{
                        if (data.authSetting["scope.userLocation"] === true) {
                          wx.chooseLocation({
                            success:(res) => {
                              typeof callback == "function" && callback(res)
                            },
                          })
                        } else {
                          wx.showToast({title: '位置服务授权失败',duration: 1000})
                        }
                      }
                    })
                  }
                }
              })
            }
          },
          fail:(res) => {
            wx.showToast({title: '位置服务授权失败',duration: 1000})
          }
        })
      }
    })
  },
	/**
	 * 调用微信支付
	 * @param {*} data 
	 * @param {*} successCallback 
	 * @param {*} failCallback 
	 */
 doPay:function (data, successCallback, failCallback) {
	wx.requestPayment({
		timeStamp: data.timeStamp,
		nonceStr: data.nonceStr,
		package: data.package,
		signType: data.signType,
		paySign: data.paySign,
		success: successCallback,
		fail: failCallback
	});
	},
  //确认窗口并返回
  wxLayer: function (message, callback) {
    wx.showModal({
      content: message,
      success:(rel)=>{
        if (rel.confirm) {
          typeof callback == "function" && callback()
        }
      }
    })
  },
  //弹窗提示
  wxAlert: function (message,callback) {
    wx.showModal({
      content: message,showCancel: false,
      success: (rel) => {
        if (rel.confirm) {
          typeof callback == "function" && callback()
        }
      }
    })
  },
	//拨打电话
	callPhone: function (e) {
		var phone_number = e.currentTarget.dataset.phone;
		wx.showModal({
			title: '拨打电话:' + phone_number,
			content: '点击确认立即电话联系我,谢谢!',
			success: function (res) {
				if (res.confirm) {
					wx.makePhoneCall({
						phoneNumber: phone_number
					})
				}
			}
		})
	},
	//判断操作系统是Android/iOS
	isAndroid: function () {
		let that = this;
		wx.getSystemInfo({
			success: function (res) {
				that.globalData.isAndroid = res.platform == "ios" ? false : true
			}
		})
	},
	//更新小程序
	updateMiniapp: function () {
		var that = this;
		if (wx.canIUse('getUpdateManager')) {
			const updateManager = wx.getUpdateManager()
			if (updateManager) {
				//判断是否有新的小程序
				updateManager.onCheckForUpdate(function (res) {
					if (res.hasUpdate) {
						updateManager.onUpdateReady(function () {
							wx.clearStorage() //清理缓存
							that.wxAlert('新版本已经升级完成，请重启应用!', () => {
								updateManager.applyUpdate()
							})
						})
						//新的版本下载失败
						updateManager.onUpdateFailed(function () {
							wx.clearStorage() //清理缓存
							that.wxAlert('新版本自动升级失败了~请您删除当前小程序，重新搜索打开哟~', () => {
								updateManager.applyUpdate()
							})
						})
					}
				})
			}
		} else {
			this.wxAlert('当前微信版本过低，无法使用该功能，请升级到最新微信版本后重试。')
		}
	},
  //调用API
  api:function(){
    return api;
  },
  util: function () {
    return util;
  }
});