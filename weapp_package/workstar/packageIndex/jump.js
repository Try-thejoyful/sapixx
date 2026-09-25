const app = getApp()

Page({

  /**
   * 生命周期函数--监听页面加载
   */
  onLoad: function (options) {
		wx.showLoading({
			title: '正在验证工单',
		})
		if(app.util().isNull(options.scene)){
			wx.hideLoading()
			app.wxAlert('工单验证失败',() => {
				wx.switchTab({
					url: '/tab/task',
				})
			})
		}else{
			app.api().Post('api/v1.0/workstar/index/scan',{code:options.scene},(rel) => {
				wx.hideLoading()
				wx.redirectTo({
					url:rel.url
				})
			})
			wx.hideLoading()
		}
  },
})