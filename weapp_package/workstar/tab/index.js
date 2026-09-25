const app = getApp();

Page({
  data: {
		loginstate:false,
		is_engineer:false,
		is_guest:false,
		is_any:false,
	},
	param: {
		bindPhone:false,
	},
	//页面显示
	onShow:function () {
		this.loginstate();
 },
	//初始化
	loginstate(){
		app.getConfig((rel) => {
			this.param.bindPhone = rel.user.is_bindphone
			this.setData({
				loginstate:rel.is_login,
				is_engineer:rel.is_engineer,
				is_guest:rel.is_guest,
				is_any:rel.is_any
			})
		})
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
  //扫码识别
  scanCode: function () {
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
			return;
		}
		wx.scanCode({
			onlyFromCamera: true,
			success (res) {
				if(res.errMsg == 'scanCode:ok'){
					wx.redirectTo({
						url: '../'+res.path,
					})
				}else{
					wx.showToast({title:'扫码失败',icon:'none',duration: 2000})
				}
			},fail() {
				wx.showToast({title:'取消扫码',icon:'none',duration: 2000})
			}
		})
	},
  //链接
  onUrl:function (e) {
    if(this.data.loginstate){ 
			if(this.param.bindPhone){
				if(!this.data.is_any && !this.data.is_guest){
					app.wxAlert('非客户禁止创建工单')
					return
				}
				wx.navigateTo({url:e.currentTarget.dataset.url})
			}else{
				app.wxLayer('请先绑定手机号',() =>{
					wx.navigateTo({url:'/helper/bindphone'})
				})
			}
		}else{
			this.onLogin();
		}
	},
	//工程师
	onEngineer:function (e) {
    if(this.data.loginstate){ 
			if(this.data.is_engineer){
				wx.navigateTo({url:e.currentTarget.dataset.url})
			}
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
  onLogin:function () {
    this.setData({
      loginstate:false,
    })
	},
	//无任何反应
	onAlert:function (e) {
		app.wxAlert(e.currentTarget.dataset.text)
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