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
		touchIndex:-1,
		cate_index:-1,
		brand_index:-1,
    category:[],
    brand:[],
		list:[],
		cate_id:0,
		brand_id:0,
		fittings:[]
  },
  //内部参数
  param:{
    keyword:'',
    page:0,
	},
	//监听页面初次载入完成
	onLoad: function (e) {
		if(!app.util().isNull(e.fittings)){
			this.setData({
				fittings:JSON.parse(decodeURIComponent(e.fittings))
			})
		}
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
		app.api().Get('api/v1.0/workstar/fittings/index',param,res =>{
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
 	/**
   * 选择产品
   */
  selectProduct(e){
		var item = this.data.list[e.currentTarget.dataset.index];
		var fittings = this.data.fittings;
		if(app.util().isNull(fittings)){
			var spare_item = {id:item.id,name:item.title,price:item.price,num:1}
		}else{
			for(var i in fittings){
				if(item.id == fittings[i]){
					app.wxAlert('请勿重复选择相同备件')
					return
				}
			}
			var spare_item = {id:item.id,name:item.title,price:item.price,num:1}
		}
		wx.setStorageSync('fittings',spare_item)
    wx.navigateBack()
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
  //显示筛选层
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
  onSelect(){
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