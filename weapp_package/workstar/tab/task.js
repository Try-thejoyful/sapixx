const app = getApp()
Page({
  /**
   * 页面的初始数据
   */
  data: {
    is_engineer:false,
		loginstate:false,
		level:0,
		list:[]
	},
	param:{
		bindPhone:false,
    page:0,
	},
	//页面显示
	onShow:function(){
		this.loginstate();
	},
	//获取接口
	loginstate(){
		app.getConfig((rel) => {
			this.param.bindPhone = rel.user.is_bindphone
			this.setData({
				loginstate:rel.is_login,
			})
			if(rel.is_login){
				if(rel.is_engineer){
					this.setData({
						is_engineer:rel.is_engineer,
						level:rel.engineer.level
					})
					this.getApi();
				}else{
					this.getTask();
					this.getTaskList();
				}
			}
		});
	},
	//下拉刷新
	onPullDownRefresh: function () {
		wx.showNavigationBarLoading();
		setTimeout(function () {
			wx.hideNavigationBarLoading();
			wx.stopPullDownRefresh();
		},1000);
		this.loginstate();
	},
	//获取统计数据
  getApi(){
    app.api().Get('api/v1.0/workstar/task/taskCount',res =>{
			if(res.code = 200){
				this.setData({
					taskCount:res.data
				})
			}
		})
    app.api().Get('api/v1.0/workstar/task/keepCount',res =>{
			if(res.code = 200){
				this.setData({
					keepCount:res.data
				})
			}
		})		
    app.api().Get('api/v1.0/workstar/task/userCount',res =>{
			if(res.code = 200){
				this.setData({
					userCount:res.data
				})
			}
    })
    app.api().Get('api/v1.0/workstar/task/fittingCount',res =>{
			if(res.code = 200){
				this.setData({
					fittingCount:res.data
				})
			}
    })
	},
 	//上拉加载
 	onReachBottom: function () {
		if(this.data.loginstate && !this.data.is_engineer){
			this.getTaskList();
		}
	},
	//获取产品统计
	getTask(){
		app.api().Get('api/v1.0/workstar/user/counts',rel =>{
			if(rel.code = 200){
				this.setData({
					userCount:rel.data
				})
			}
		})
	},
	//获取产品列表
	getTaskList(){
		var param = {type:6,page:this.param.page+1}
		app.api().Get('api/v1.0/workstar/user/index',param,res =>{
			if (res.code == 200) {
				this.setData({
					list:this.data.list.concat(res.data),
				});
				this.param.page = param.page
			}
		})
	},
	//跳转网址
  onUrl(e){
    if(this.data.loginstate){
      wx.navigateTo({
        url:e.currentTarget.dataset.url
      })
    }else{
      this.onLogin();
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
	//创建工单
	createUrl:function (e) {
		if(!this.data.loginstate){ 
			this.onLogin();
			return;
		}  
		if(!this.param.bindPhone){
			app.wxLayer('创建工单必须绑定手机号',() =>{
				wx.navigateTo({
					url: '/helper/bindphone',
				})
			})
		}else{
			wx.navigateTo({
				url:e.currentTarget.dataset.url
			})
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