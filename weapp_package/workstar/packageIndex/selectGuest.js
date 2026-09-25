const app = getApp()

Page({
  /**
   * 页面的初始数据
   */
  data: {
    skeleton:true,
		loading:true,
		is_engineer:false,
		level:0,
		touchIndex:-1,
    list:[],
  },
  param:{
    keyword:'',
    page:0,
    state:''
	},
	//页面显示
  onShow(){
    this.setData({
      loading:true,
      list:[]
    });
    this.param.page=0
    this.getAPI();
  },
  //监听页面初次载入完成
  onReady(){
		app.getConfig((rel) => {
			this.setData({
				is_engineer:rel.is_engineer,
				level:rel.engineer.level,
				skeleton:false
			})
		})
  },
  //选择客户
  selectGuest(e){
    var pages = getCurrentPages();
    var prevPage = pages[pages.length - 2];
		let index = e.currentTarget.dataset.index;
    prevPage.setData({
			guest_detail: this.data.list[index],
			sale_detail:{}
    })
    wx.navigateBack()
  },
  // 下拉刷新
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
  // 请求
  getAPI(){
    if(this.data.loading){
      var params = {
        page:this.param.page+1,
        keyword:this.param.keyword,
      }
      app.api().Get('api/v1.0/workstar/guest/index',params,res =>{
        var list = this.data.list
        if(res.code == 200){
          this.setData({
            list: list.concat(res.data)
          })
          this.param.page = params.page
        }
        this.setData({
          loading:false
        })
      })
    }
  }, 
  //搜索
  keyword(e){
    this.setData({
      loading:true,
      list:[]
    })
    this.param.page = 0;
    this.param.keyword = e.detail.keyword;
    this.getAPI();
	},
	//打开位置
	openlocation(e) {
		let index = e.currentTarget.dataset.index;
		let list  = this.data.list;
		let latitude = list[index].latitude,longitude = list[index].longitude
		wx.chooseLocation({latitude,longitude})
	},
	//电话
	callPhone(e) {
		app.callPhone(e)
	},
	touchstart(e){
		var index = e.currentTarget.dataset.index;
    this.setData({
      touchIndex:index
    })
	}
})