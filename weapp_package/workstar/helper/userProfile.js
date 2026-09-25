const app = getApp()

Page({
 
  data: {
		nickname:'',
		avatarUrl:'/tab/img/nickname.png',
		loading:false
  },

	param:{
		avatarUrl:'',
		avatar:false
	},

	/**
	 * 生命周期函数 -- 监听页面初次载入完成
	 */
  onLoad: function () {
		app.loginState((state)=>{
			this.setData({
				avatarUrl:app.globalData.config.user.face,
				nickname:app.globalData.config.user.nickname
			})
		},true)
	},
	
	/**
	 * 选择头像
	 * @param object e 
	 */
  onChooseAvatar(e) {
		const { avatarUrl } = e.detail 
    this.setData({
      avatarUrl
		})
		this.param.avatar = true
	},
  //新版本
  setUserInfo() {
		if(this.param.avatar){
			app.api().Upload("apis/common/upload",this.data.avatarUrl,(res) => {
				if(res.code = 200){
					this.param.avatarUrl = res.data.url
					this.saveForm()
				}else{
					this.param.avatar = false
				}
			})
		}else{
			this.saveForm()
		}
	},
	
	//保存表单
	saveForm() {
		var param = {}
		if(this.param.avatar == true){
			param.face = this.param.avatarUrl
		}
		if(this.data.nickname != '匿名用户'){
			param.nickname = this.data.nickname
		}
		this.setData({
			loading:true
		})
		app.api().Post("apis/common/weapp/setUserProfile",param,(rel) => {
			app.getConfig();
			this.setData({
				loading:false
			})
			wx.showToast({
				title: '修改成功',
				duration:2000,
				mask:true,
				success:()=>{
					setTimeout(()=>{
						this.notlogin();
					},1000)
				}
			})
		})
	},
  //返回页面
  notlogin() {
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