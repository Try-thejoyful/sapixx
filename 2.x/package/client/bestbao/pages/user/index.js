const app = getApp()
Page({
  data: {
    islogin: false,
  },
  //监听页面初次载入完成
  onLoad: function (event) {
    this.getApi();
  },
  /**
   * 生命周期函数--监听页面显示
   */
  onShow: function() {
    this.setData({
      islogin:!app.util().isNull(app.globalData.loginuser),
    })
  },
  //清空缓存
  clearStorage: function () {
    wx.showModal({
      content: '请确认要退出登录?',
      success: function (res) {
        if (res.confirm) {
          wx.clearStorage({
            success: function () {
              app.globalData.loginuser = {}
              wx.switchTab({
                url: '../index',
              })
            },
          })
        }
      }
    })
  },
  /**
   * 绑定公众号帐号
   */
  pubOffice: function () {
    wx.showModal({
      content: '确定要绑定同主体公众号帐号吗？',
      success: function (res) {
        if (res.confirm) {
          wx.navigateTo({ url: '../helper/startup' })
        }
      }
    })
  },
  /**
   *地址 
   */
  address: function () {
    let that = this;
    //获取用户权限
    wx.getSetting({
      success(res) {
        if (res.authSetting['scope.address'] == false) {
          wx.openSetting({
            success: (res) => {
              res.authSetting = {
                "scope.address": true,
              }
            }
          })
        } else {
          wx.chooseAddress({})
        }
      }
    })
  },
  //获取分类
  getApi: function () {
    var that = this;
    var parms = {
      signkey: 'statis',
    }
    app.api().Get('api/v1/bestbao/order/statis', parms, function (result) {
      if (result.code == 200) {
        that.setData({
          num: result.data,
        });
      }
    })
  },
  /**
   * 绑定公众号帐号
   */
  pubOffice: function () {
    wx.showModal({
      content: '确定要绑定同主体公众号帐号吗？',
      success: function (res) {
        if (res.confirm) {
          wx.navigateTo({ url: '../helper/startup' })
        }
      }
    })
  },
})