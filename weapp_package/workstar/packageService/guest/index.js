const app = getApp()
Page({
	data: {
		skeleton: true,
		loading: true,
		active: 0,
		list: [],
	},
	param: {
		keyword: '',
		page: 0
	},
  /**
   * 生命周期函数--监听页面显示
   */
	onShow() {
		this.param.page 	 = 0;
		this.data.list 	   = []
		this.data.loading  = true
		this.getAPI();
	},
	/*
	* 生命周期函数--监听页面载完
	*/
	onReady() {
		this.setData({
			skeleton: false
		})
	},
	// 下拉刷新
	onPullDownRefresh: function () {
		wx.showNavigationBarLoading();
		setTimeout(function () {
			wx.hideNavigationBarLoading();
			wx.stopPullDownRefresh();
		}, 1500);
		this.setData({
			list:[]
		})
		this.data.loading  = true
		this.param.page    = 0
		this.getAPI();
	},
	//上拉加载
	onReachBottom: function () {
		this.setData({
			loading: true,
		});
		this.getAPI();
	},
	// 请求
	getAPI() {
		var params = {
			page: this.param.page + 1,
			keyword:this.param.keyword,
		}
		app.api().Get('api/v1.0/workstar/guest/index', params, res => {
			if (res.code == 200) {
				this.setData({
					list: this.data.list.concat(res.data)
				})
				this.param.page = params.page
			}
			this.setData({
				loading: false
			})
		})
	},
	//搜索
	search(e){
		this.param.keyword = e.detail.keyword
		this.param.page     = 0
		this.setData({
			list:[],
			loading: true
		})
		this.getAPI();
	}
})