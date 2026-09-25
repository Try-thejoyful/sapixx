const app = getApp()
Page({

  /**
   * 页面的初始数据
   */
  data: {
		loginstate:false,
		loading:true,
		active:0,
		userface:'/tab/img/nickname.png',
		list:[]
	},
  param:{
    type:0,
    page:0,
	},
	//页面显示
	onShow:function () {
		this.loginstate();
	},
	//获取接口
	loginstate(){
		app.getConfig((rel) => {
			this.param.bindPhone = rel.user.is_bindphone
			this.setData({
				loginstate:rel.is_login,
				userface:rel.user.face
			})
			if(rel.is_login){
				this.getlist();
			}else{
				this.setData({
					loading:false
				})
			}
		})
	},
	//下拉刷新
	onPullDownRefresh: function () {
		wx.showNavigationBarLoading();
		setTimeout(function () {
			wx.hideNavigationBarLoading();
			wx.stopPullDownRefresh();
		},1000);
		this.param.page = 0,
		this.data.list = [],
		this.loginstate();
	},
  //上拉加载
  onReachBottom: function () {
    this.getlist();
	},
  //产品列表
  getlist(){
		var param = {
			page:this.param.page+1,
			type:this.param.type,
		}
		app.api().Get('api/v1.0/workstar/user/index',param,res =>{
			if (res.code == 200) {
				this.setData({
					list:this.data.list.concat(res.data),
				});
				this.param.page = param.page
			}
		})
		this.setData({
			loading:false
		})
  },
  //切换Tab
  tabsChange(e){
		if(this.data.loginstate == false){
			this.onLogin();
		}else{
			this.setData({
				active:e.detail.index,
				list:[]
			})
			this.param.page = 0
			this.param.type = e.detail.index
			this.getlist();
		}
	},
  //登录状态
  onLoginState: function (e) {
    if(e.detail.state == true){
      this.loginstate();
    }
  },
  //登录
  onLogin: function () {
    this.setData({
      loginstate:false,
    })
  },
  //链接
  onUrl:function (e) {
    if(this.data.loginstate){
      wx.navigateTo({
        url:e.currentTarget.dataset.url
      })
    }else{
      this.onLogin();
    }
	},
	//开始搜搜
	onSearch(e){
		if(this.data.loginstate){
			wx.navigateTo({
				url: '/tab/search?keyword='+e.detail.keyword
			})
		}else{
			this.onLogin();
		}
	}
})