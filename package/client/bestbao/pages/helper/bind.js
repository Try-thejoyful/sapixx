const app = getApp()
Page({
  /**
   * 用户登录
   */
  authorLogin: function (e) {
    let that = this;
    if (e.detail.errMsg !== 'getUserInfo:ok') {
      return false;
    }
    wx.showLoading({
      title: '正在帐号授权',
    })
    //登录返回上一页
    app.doLogin(e,(rel) => {
      wx.redirectTo({
        url: '/pages/user/index',
      })
    });
  }
})