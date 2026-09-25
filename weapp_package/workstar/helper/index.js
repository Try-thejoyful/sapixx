const app = getApp()
Page({
  data: {
    user:{},
  },
  //生命周期函数--监听页面显示
  onShow: function () {
    app.isLogin((state)=>{
      this.setData({
        user:app.globalData.config.user,
      })
    })
  },
	//清空缓存
	clearStorage: function () {
		app.wxLayer('你确认要退出账号?',() => {
			try {
				wx.clearStorageSync()
				wx.switchTab({
					url: '/tab/index',
				})
			} catch(e) {
				app.wxAlert('请退出登录');
			}
		})
	}
})