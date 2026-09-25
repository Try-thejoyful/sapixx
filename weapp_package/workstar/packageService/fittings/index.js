const app = getApp()

Page({

  /**
   * 页面的初始数据
   */
  data: {
    show:true,
    filterShow:false,
    cate_id:0,
    brand_id:0,
    cate_list:[],
    brand_list:[],
    list:[],
    cate_index:-1,
    brand_index:-1,
    keyword:''
  },
  //内部参数
  param:{
    page:0
	},
	//页面加载
	onLoad(){
    this.getApi()
	},
	//页面显示
  onShow(){
    this.param.page = 0
    this.setData({
			list:[]
		})
		this.getIndexApi();
	},
  //加载完成
  onReady(){
    this.setData({
      show:false
    });
  },
  // 下拉刷新
  onPullDownRefresh: function () {
    wx.showNavigationBarLoading();
    setTimeout(function () {
      wx.hideNavigationBarLoading();
      wx.stopPullDownRefresh();
    }, 1500);
    this.setData({
      list: []
    });
    this.param.page = 0
    this.getIndexApi();
  },
  //底部加载更多
  onReachBottom: function () {
    this.getIndexApi();
  },
  //获取列表
  getApi(){
    app.api().Get('api/v1.0/workstar/product/category',res =>{
      if(res.code == 200){
        this.setData({
          cate_list:res.data
        })
      }
    })
    app.api().Get('api/v1.0/workstar/product/brand',res =>{
      if(res.code == 200){
        this.setData({
          brand_list:res.data
        })
      }
    })
  },
  //获取产品列表
  getIndexApi(){
		var param = {
			page: this.param.page+1,
			keyword: this.data.keyword,
			category_id: this.data.cate_id,
			brand_id: this.data.brand_id
		}
		app.api().Get('api/v1.0/workstar/fittings/index',param,res =>{
			if (res.code == 200) {
				var list = this.data.list;
				this.setData({
					list: list.concat(res.data),
				});
				this.param.page = param.page
			}
		})
  },
  // 选择分类
  selected_cate(e) {
    this.setData({
      cate_id: e.target.dataset.id
    })
    this.param.page = 0
    this.getIndexApi()
  },
  selected_brand(e) {
    this.setData({
      brand_id: e.target.dataset.id
    })
    this.param.page = 0
    this.getIndexApi()
  },
  //开始搜
  onSearch(e) {
    this.param.page = 0
    this.setData({
      cate_id:0,
      brand_id:0,
      cate_index:-1,
      brand_index:-1,
      list:[],
      keyword:e.detail.keyword
    });
    this.getIndexApi()
  },
  //分类
  showFilter() {
    this.setData({
      filterShow: true
    })
  },
  //关闭筛选层
  filterClose() {
    this.setData({
      filterShow: false
    })
  },
  //选择分类
  cate_selected(e){
    this.setData({
      cate_id: e.currentTarget.dataset.id,
      cate_index: e.currentTarget.dataset.index
    })
  },
  //选择品牌
  brand_selected(e){
    this.setData({
      brand_id: e.currentTarget.dataset.id,
      brand_index: e.currentTarget.dataset.index
    })
  },
  //重置筛选
  reset(){
    this.param.page = 0
    this.setData({
      cate_id:0,
      brand_id:0,
      cate_index:-1,
      brand_index:-1
    })
  },
  //开始筛选
  filter(){
    this.param.page = 0;
    this.setData({
      list:[],
      keyword:''
    })
    this.getIndexApi();
    this.filterClose()
  }
})