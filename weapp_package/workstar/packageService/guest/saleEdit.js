const app = getApp()
Page({

  /**
   * 页面的初始数据
   */
  data: {
		show:true,
		disabled:false,
		is_edit:false,
		product_detail:{},
		item:{},
		guest:{}
  },
  //内部变量
  param:{
		guest_id:0,
    sale_id:0
  },
  //初次渲染
  onLoad(e) {
		this.param.sale_id  = parseInt(app.util().isString(e.sale_id)?e.sale_id:0);
		this.param.guest_id = parseInt(app.util().isString(e.guest_id)?e.guest_id:0);
		if(this.param.sale_id > 0){
			this.getFind();
		}
		if(this.param.guest_id > 0){
			this.getGuet();
		}
  },
  //渲染完成
  onReady:function(){
    this.setData({
      show:false,
    })
	},
  //获取列表
  getFind(){
    app.api().Get('api/v1.0/workstar/sale/find',{id:this.param.sale_id},rel =>{
      if(rel.code == 200){
        this.setData({
					item:rel.data,
					sale_date:app.util().dateFormat(rel.data.sale_date,'Y-M-D'),
					exp_date:app.util().dateFormat(rel.data.exp_date,'Y-M-D'),
					product_detail:app.util().isObject(rel.data.product)?rel.data.product:{},
					is_edit:true
        })
      }
    })
	},
	//获取列表
	getGuet(){
		app.api().Get('api/v1.0/workstar/guest/find',{id:this.param.guest_id},rel =>{
			if(rel.code == 200){
				this.setData({
					guest:rel.data,
				})
			}
		})
	},
  /**
   * 提交表单
   */
  formSubmit(e) {
		var detail = e.detail.value
    if (!this.data.is_edit && app.util().isNull(this.data.product_detail)) {
      app.wxAlert('请先选择产品库产品');
      return
    }else if (app.util().isNull(detail.title)) {
      app.wxAlert('请输入产品名称');
      return
    } else if (app.util().isNull(detail.model)) {
      app.wxAlert('请输入产品型号');
      return
    } else if (app.util().isNull(this.data.sale_date)) {
      app.wxAlert('请输入签约日期');
      return
    } else if (app.util().isNull(this.data.exp_date)) {
      app.wxAlert('请输入过保日期');
      return
		}
		wx.showLoading({
			title: '提交中',
		})
    var param = {
			id:this.param.sale_id,
      guest_id:this.param.guest_id,
      product_id:this.data.product_detail.id,
      sale_date:this.data.sale_date,
      exp_date:this.data.exp_date,
      title:detail.title,
      model:detail.model,
      note:detail.note
		}
    app.api().Post('api/v1.0/workstar/sale/edit',param,rel => {
      wx.hideLoading();
      if (rel.code == 200) {
        app.wxAlert(rel.message,() =>{
          var pages = getCurrentPages();
          var prevPage = pages[pages.length - 2]; //上一个页面
          prevPage.setData({
            item: rel.data
          })	
          wx.navigateBack()
        })
      }
    })
  },
  //签约日期
  onSale_input(e) {
    this.setData({
      sale_date:e.detail.value
    })
  },
  //过保日期
  onExp_input(e) {
    this.setData({
      exp_date:e.detail.value
    })
  }
})