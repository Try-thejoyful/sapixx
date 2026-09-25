const app = getApp()

Page({
  /**
   * 页面的初始数据
   */
  data: {
		skeleton:true,
		touchIndex:-1,
    list:[],
  },
  param:{
    keyword:'',
    page:0,
  },
  //监听页面初次载入完成
  onLoad(e){
    this.getAPI();
  },
  //监听页面初次载入完成
  onReady(){
    this.setData({
      skeleton:false
    })
  },
  //选择客户
  selectGuest(e){
    var pages = getCurrentPages();
		var prevPage = pages[pages.length - 2];
		var index = e.currentTarget.dataset.index;
    prevPage.setData({
      user_detail: this.data.list[index]
    })
    wx.navigateBack()
  },
  //下拉刷新
  onPullDownRefresh: function () {
    wx.showNavigationBarLoading();
    setTimeout(function () {
      wx.hideNavigationBarLoading();
      wx.stopPullDownRefresh();
		}, 1500);
		this.setData({
			list: [],
			loading:true
    });
    this.param.page = 0
    this.getAPI();
  },
  //上拉加载
  onReachBottom: function () {
    this.setData({
      loading:true,
    });
    this.getAPI();
  },
  //请求
  getAPI(){
		var param = {
			page:this.param.page+1,
			keyword:this.param.keyword,
		}
		app.api().Get('api/v1.0/workstar/index/bindUser',param,res =>{
			if(res.code == 200){
				this.setData({
					list: this.data.list.concat(res.data)
				})
				this.param.page = param.page
			}
			this.setData({
				loading:false
			});
		})
  }, 
  //搜索
  keyword(e){
		this.param.page = 0;
    this.param.keyword = e.detail.keyword;
		this.setData({
			list: [],
			loading:true
		})
    this.getAPI();
	},
	touchstart(e){
		var index = e.currentTarget.dataset.index;
    this.setData({
      touchIndex:index
    })
	}
})