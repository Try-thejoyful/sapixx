const app = getApp()

Page({

  /**
   * 页面的初始数据
   */
  data: {
    skeleton:true,
    loading:true,
		filterShow:false,
		is_engineer:false,
		cate_index:-1,
		brand_index:-1,
    category:[],
    brand:[],
		list:[],
		cate_id:0,
		brand_id:0,
		touchIndex:-1,
  },
  //内部参数
  param:{
    keyword:'',
    page:0,
	},
	//监听页面初次载入完成
	onLoad: function () {
    this.getApi();
	},
	//页面显示
  onShow(){
		this.param.page = 0;
    this.setData({
      loading: true,
      list: []
		});
		this.getIndexApi();
  },
  //加载完成
  onReady(){
		app.getConfig((rel) => {
			this.setData({
				is_engineer:rel.is_engineer,
				skeleton:false
			})
		})
  },
  //底部加载更多
  onReachBottom: function () {
    this.setData({
      loading:true
    });
    this.getIndexApi();
  },
  //选择产品
  selectProduct(e){
    var pages = getCurrentPages();
		var prevPage = pages[pages.length - 2];
		var index = e.currentTarget.dataset.index;
    prevPage.setData({
			product_detail:this.data.list[index],
			sale_detail:{}
		})
  	wx.navigateBack()
  },
  //获取列表
  getApi(){
    app.api().Get('api/v1.0/workstar/product/category',res =>{
      if(res.code == 200){
        this.setData({
          category:res.data
        })
      }
    })
    app.api().Get('api/v1.0/workstar/product/brand',res =>{
      if(res.code == 200){
        this.setData({
          brand:res.data
        })
      }
    })
  },
  //获取产品列表
  getIndexApi(){
		var param = {
			page: this.param.page+1,
			keyword: this.param.keyword,
			category_id: this.data.cate_id,
			brand_id: this.data.brand_id
		}
		app.api().Get('api/v1.0/workstar/product/index',param,res =>{
			if (res.code == 200) {
				var list = this.data.list;
				this.setData({
					list: list.concat(res.data),
				});
				this.param.page = param.page
			}
		})
		this.setData({
			loading: false,
		});
  },
  //开始搜
  keyword(e) {
    this.param.page = 0
    this.param.keyword = e.detail.keyword
    this.setData({
      cate_id:0,
      brand_id:0,
      loading: true,
      list:[],
    });
    this.getIndexApi();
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
			brand_index:-1,
			list:[],
      loading:true,
		})
    this.getIndexApi();
    this.filterClose()
  },
  //开始筛选
  type_search(){
    this.param.page = 0;
    this.param.keyword = '';
    this.setData({
      list:[],
      loading:true,
    })
    this.getIndexApi();
    this.filterClose()
	},
	touchstart(e){
		var index = e.currentTarget.dataset.index;
    this.setData({
      touchIndex:index
    })
	}
})