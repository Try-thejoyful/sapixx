const app = getApp()
Page({
  data: {
		skeleton:true,
		loading: false,
		is_engineer:false,
    end:app.util().dateFormat(Date.now(),'Y-M-D'),
    list: [],
  },
  param: {
		page:0,
		start_date: '',
		keyword: '',
	},
	//页面初载
  onLoad() {
		app.getConfig((rel) => {
			this.setData({
				is_engineer:rel.is_engineer
			})
			this.getTaskApi();
		})	
	},
  //监听页面初次载入完成
  onReady(){
		this.setData({
			skeleton:false
		})
  },
  // 下拉刷新
  onPullDownRefresh() {
    wx.showNavigationBarLoading();
    setTimeout(() => {
      wx.hideNavigationBarLoading();
      wx.stopPullDownRefresh();
		}, 1000)
		this.setData({
			list: [],
		})
		this.param.keyword = ''
		this.param.page = 0
    this.getTaskApi();
  },
  //上拉加载
  onReachBottom: function () {
    this.getTaskApi();
  },
	//请求API
	getTaskApi() {
		this.setData({
			loading: true
		})
		var page = this.param.page+1;
		app.api().Get('api/v1.0/workstar/'+(this.data.is_engineer?'task/index':'user/index'),{
			type:5,
			page:page,
			starttime: this.param.start_date,
			keyword: this.param.keyword
		}, rel => {
			if (rel.code == 200) {
				this.setData({
					list: this.data.list.concat(rel.data)
				})
				this.param.page = page
			}
			this.setData({
				loading: false
			})
		})
	},
  //搜索
  onSearch(e) {
    this.setData({
      list: []
		})
		this.param.keyword = e.detail.keyword
		this.param.page = 0
    this.getTaskApi();
	},
  //日历筛选器
  bindPickerChange(e) {
		this.setData({
      list: [],
		})
		this.param.start_date = e.detail.value;
		this.param.page 		  = 0;
		this.getTaskApi();
	},
	//取消
	bindPickerCancel(e) {
		this.setData({
      list: [],
		})
		this.param.start_date = '';
		this.param.page 		  = 0;
		this.getTaskApi();
	}
})