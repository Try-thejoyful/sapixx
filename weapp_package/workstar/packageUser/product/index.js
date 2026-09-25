const app = getApp()

Page({

  /**
   * 页面的初始数据
   */
  data: {
    skeleton:true,
		loading:true,
    list:[],
  },
  //内部参数
  param:{
    keyword:'',
    page:0
	},
	//页面加载
	onLoad(){
    this.getIndexApi();
	},
  //加载完成
  onReady(){
    this.setData({
      skeleton:false
    });
  },
  //下拉刷新
  onPullDownRefresh: function () {
    wx.showNavigationBarLoading();
    setTimeout(function () {
      wx.hideNavigationBarLoading();
      wx.stopPullDownRefresh();
    }, 1500);
    this.setData({
      loading: true,
      list: []
		});
		this.param.keyword = '';
    this.param.page		 = 0
    this.getIndexApi();
  },
  //底部加载更多
  onReachBottom: function () {
    this.setData({
      loading:true
    });
    this.getIndexApi();
  },
  //产品列表
  getIndexApi(){
		var param = {
			page:this.param.page+1,
			keyword:this.param.keyword
		}
		app.api().Get('api/v1.0/workstar/sale/index',param,res =>{
			if (res.code == 200) {
				this.setData({
					list: this.data.list.concat(res.data),
				});
				this.param.page = param.page
			}
		})
		this.setData({
			loading: false,
		});
	},
  //开始搜
  onSearch(e) {
    this.param.page = 0
    this.param.keyword = e.detail.keyword;
    this.setData({
			list:[],
			loading:true
		});
    this.getIndexApi()
  }
})