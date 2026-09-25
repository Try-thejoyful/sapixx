const app = getApp()

Page({

  //页面的初始数据
  data: {
		active:0,
		taskindex:0,
    skeleton:true,
    guest_id:0,
    guest_info:{},
    product:[],
    order:[],
  },

  param:{
    sale:0,
    order:0
  },

  //初载
  onLoad(e){
    this.setData({
      guest_id:e.id
		})
    this.getFind();
	},
	//显示
	onShow(){
		if(this.data.active == 2){
			this.data.product = [];
			this.param.sale	= 0;
			this.getSale();
		}
	},
  //渲染完成
  onReady(){
    this.setData({
      skeleton:false
    })
  },
  //上拉加载
  onReachBottom: function () {
    switch (this.data.active) {
      case 2:
        this.getSale();
        break;
      case 3:
        this.getOrder();
        break;
    }
  },
  //点击 
  actionTabs(e){
		this.setData({
			active:e.detail.index,
		});
    switch (e.detail.index) {
      case 1:
        this.getCount();
				break;
			case 2:
				this.getSale();
				break;
      case 3:
				this.selectComponent('#tasktabs').resize();
        this.getOrder();
        break;
    }
  },
	//客户信息
	getFind(){
		app.api().Get('api/v1.0/workstar/guest/find',{id:this.data.guest_id},res =>{
			if(res.code == 200){
				this.setData({
					guest_info:res.data,
				})
			}
		})
	},
  //客户数据
  getCount(){
    app.api().Get('api/v1.0/workstar/guest/counts',{id:this.data.guest_id},res =>{
      if(res.code == 200){
        this.setData({
          guest_count:res.data,
        })
      }
    })
  },
  //获取客户产品
  getSale(){
		var params = {
			id:this.data.guest_id,
			page:this.param.sale+1
		}
		app.api().Get("api/v1.0/workstar/sale/index",params,res =>{
			if(res.code == 200){
				var product = this.data.product
				this.setData({
					product: product.concat(res.data)
				})
				this.param.sale = params.page
			}
		})
  },
  //用户工单
  getOrder() {
		var params = {
			id: this.data.guest_id,
			page: this.param.order+1,
			type: this.data.taskindex,
		}
		app.api().Get("api/v1.0/workstar/guest/task", params, res => {
			if (res.code == 200) {
				var order = this.data.order
				this.setData({
					order: order.concat(res.data)
				})
				this.param.order = params.page
			}
		})
  },
  //工单Tabs
  tabsChange(e) {
		this.setData({
			taskindex: e.detail.index,
			order:[],
		})
    this.param.order = 0;
    this.getOrder();
	},
	//打开位置
	openlocation(e) {
		const latitude = this.data.guest_info.latitude,longitude = this.data.guest_info.longitude;
		wx.chooseLocation({
			latitude,longitude,
      success: (res) => {
			}
		})
	},
	//电话
	callPhone(e) {
		app.callPhone(e)
	}
})