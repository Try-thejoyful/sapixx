const app = getApp()
Page({
  data: {
		is_guest:false,
		user:{},
		guest_info:{}
  },
  //生命周期函数--监听页面显示
  onShow: function () {
    app.isLogin((state)=>{
      this.setData({
        user:app.globalData.config.user,
			})
			if(state){
				this.getFind();
			}
    })
	},
	//客户信息
	getFind(){
		app.api().Get('api/v1.0/workstar/user/counts',rel =>{
			if(rel.code = 200){
				this.setData({
					userCount:rel.data
				})
			}
		})
		app.api().Get('api/v1.0/workstar/user/guest',rel =>{
			if(rel.code == 200){
				this.setData({
					guest_info:rel.data,
					is_guest:true
				})
			}
		})
	},
	//打开位置
	openlocation(e) {
		const latitude = this.data.guest_info.latitude,longitude = this.data.guest_info.longitude;
		wx.chooseLocation({
			latitude,longitude,
      success: (res) => {
			}
		})
	},
	//电话
	callPhone(e) {
		app.callPhone(e)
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