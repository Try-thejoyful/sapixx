const app = getApp()
Page({
  //页面的初始数据
  data: {
		show:true,
		is_edit:false,
    cateShow: false,
		brandShow: false,
		cate_index:-1,
		brand_index:-1,
    cate_title:'',
		brand_title:'',
    category: [],
		brand: [],
		item:{}
  },
  param:{
		id:0,
    cate_id: 0,
    brand_id: 0,
	},
 	//监听页面加载
  onLoad: function (e) {
		this.param.id  = parseInt(app.util().isString(e.id)?e.id:0);
		if(this.param.id > 0){
			this.getFind();
		}
    this.getApi();
	},
  onReady:function(){
    this.setData({
      show:false,
    })
	},
  //获取列表
  getFind(){
    app.api().Get('api/v1.0/workstar/fittings/find',{id:this.param.id},rel =>{
      if(rel.code == 200){
				this.param.cate_id  = rel.data.category_id
				this.param.brand_id	= rel.data.brand_id
        this.setData({
					item:rel.data,
					cate_title:rel.data.category.title,
					brand_title:rel.data.brand.title,
					is_edit:true
        })
      }
    })
	},
  /**
   * 提交表单
   */
  formSubmit(e) {
    var param = e.detail.value
    if (app.util().isNull(param.cate_title)) {
      app.wxAlert('请选择备件分类');
    } else if (app.util().isNull(param.brand_title)) {
      app.wxAlert('请选择备件品牌');
		} else if (app.util().isNull(param.title)) {
			app.wxAlert('请输入备件名称');
		}else if(app.util().isNull(param.number)) {
				app.wxAlert('请输入备件编号');
    }else if (app.util().isNull(param.model)) {
      app.wxAlert('请输入备件型号');
		}else if (app.util().isNull(param.price)) {
      app.wxAlert('请输入备件价格');
      return
    }else{
			wx.showLoading({title: '保存中...'})
			param.id				 = this.param.id
			param.category_id = this.param.cate_id
			param.brand_id 		= this.param.brand_id
			app.api().Post('api/v1.0/workstar/fittings/edit',param,res => {
				wx.hideLoading();
				if (res.code == 200) {
					app.wxAlert(res.message,() =>{
						wx.navigateBack()
					})
				}
			})
		}
	},
  //获取列表
  getApi() {
    app.api().Get('api/v1.0/workstar/product/category', res => {
      if (res.code == 200) {
        this.setData({
          category: res.data
        })
      }
    })
    app.api().Get('api/v1.0/workstar/product/brand', res => {
      if (res.code == 200) {
        this.setData({
          brand: res.data
        })
      }
    })
	},
	//栏目筛选层
	cateShow() {
		this.setData({
			cateShow: !this.data.cateShow
		})
	},
	//品牌筛选层
	brandShow() {
		this.setData({
			brandShow: !this.data.brandShow
		})
	},
  //选择分类
  cate_selected(e){
		let index = e.currentTarget.dataset.index;
    this.setData({
			cate_index: index,
			cate_title:this.data.category[index].title,
			cateShow:false
		})
		this.param.cate_id = e.currentTarget.dataset.id
  },
  //选择品牌
  brand_selected(e){
		let index = e.currentTarget.dataset.index;
    this.setData({
			brand_index:index,
			brand_title:this.data.brand[index].title,
			brandShow:false,
		})
		this.param.brand_id = e.currentTarget.dataset.id
	}
})