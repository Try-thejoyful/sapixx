const app = getApp()
Page({
  /**
   * 用户登录
   */
  authorLogin: function (e) {
    if (e.detail.errMsg !== 'getUserInfo:ok') {
      return false;
    }
    wx.showLoading({
      title: '正在帐号授权',
    })
    //登录返回上一页
    app.doLogin(e,function (isLogin) {
      wx.switchTab({
        url: '/pages/user/index'
      })
    });
  }
})