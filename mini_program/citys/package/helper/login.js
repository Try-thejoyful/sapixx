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
      title: '正在登录',
    })
    app.doLogin(e,rel => {
      wx.hideLoading()
      if(rel){
        this.notlogin();
      }else{
        app.wxAlert('登录授权失败,请重新登录')
      }
    });
  },

  //返回页面
  notlogin() {
    var pages = getCurrentPages();
    if(pages.length == 2){
      wx.navigateBack({
        delta:1,
      })
    }else{
      wx.switchTab({
        url: '/tab/index',
      })
    }
  }
})