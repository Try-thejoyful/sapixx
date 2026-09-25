const app = getApp()
Page({
  data: {
		skeleton:true,
    loading: false,
    end:app.util().dateFormat(Date.now(),'Y-M-D'),
    list: [],
  },
  param: {
		active: 0,
		page:0,
		start_date: '',
		keyword: '',
	},
	//页面初载
  onShow() {
    this.getTaskApi();
	},
	//页面完成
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
		var param = {
			page: this.param.page+1,
			type: this.param.active,
			starttime: this.param.start_date,
			keyword: this.param.keyword,
		}
		app.api().Get('api/v1.0/workstar/task/engineer', param, res => {
			if (res.code == 200) {
				this.setData({
					list: this.data.list.concat(res.data)
				})
				this.param.page = param.page
			}
			this.setData({
				loading: false
			})
		})
	},
  //Tab切换
  tabChange(e) {
    this.setData({
      list: []
		});
		this.param.active = e.detail.index;
		this.param.page = 0;
    this.getTaskApi();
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