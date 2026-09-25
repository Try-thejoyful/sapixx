const app = getApp()

Page({

  /**
   * 页面的初始数据
   */
  data: {
    show:true,
		loading:true,
		filterShow:false,
    cate_id:0,
		brand_id:0,
    category:'全部分类',
    category_list:[],
		brand:'全部品牌',
		brand_list:[],
    list:[],
    cate_index:-1,
    brand_index:-1,
  },
  //内部参数
  param:{
    keyword:'',
    page:0
	},
	//页面加载
	onLoad(){
    this.getApi()
	},
	//页面显示
  onShow(){
    this.setData({
			loading:true,
			list:[]
		});
    this.param.page = 0
		this.getIndexApi();;
  },
  //加载完成
  onReady(){
    this.setData({
      show:false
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
  //获取列表
  getApi(){
    app.api().Get('api/v1.0/workstar/product/category',res =>{
      if(res.code == 200){
        this.setData({
          category_list:res.data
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
  //产品列表
  getIndexApi(){
		var param = {
			page: this.param.page+1,
			keyword:this.param.keyword,
			category_id:this.data.cate_id,
			brand_id:this.data.brand_id
		}
		app.api().Get('api/v1.0/workstar/product/index',param,res =>{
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
  // 选择分类
  selected_cate(e) {
    this.setData({
      cate_id: e.target.dataset.id
    })
    this.getIndexApi()
  },
  selected_brand(e) {
    this.setData({
      brand_id: e.target.dataset.id
    })
    this.getIndexApi()
  },
  //开始搜
  onSearch(e) {
    this.param.page = 0
    this.param.keyword = e.detail.keyword;
    this.setData({cate_id:0,brand_id:0,cate_index:-1,brand_index:-1,list:[],loading:true});
    this.getIndexApi()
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
	//筛选层
	showFilter() {
		this.setData({
			filterShow: !this.data.filterShow
		})
	},
  //开始筛选
 	filter(){
    this.param.page 	 = 0;
    this.param.keyword = '';
    this.setData({list:[],loading:true})
		this.getIndexApi();
		this.showFilter()
	},
  //重置筛选
  reset(){
    this.param.page = 0
    this.param.keyword = '';
		this.setData({cate_id:0,brand_id:0,cate_index:-1,brand_index:-1,list:[],loading:true});
    this.getIndexApi();
    this.showFilter()
  },
})