const app = getApp()
Page({
  //用户登录
  getuserinfo: function (e) {
    if (e.detail.errMsg !== 'getUserProfile:ok') {
      return false;
		}
    wx.showLoading({
      title: '正在登录',
    })
    app.doLogin(rel => {
      wx.hideLoading()
			this.loginback();
    });
  },
  //返回页面
  loginback() {
    var pages = getCurrentPages();
    if(pages.length >= 2){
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