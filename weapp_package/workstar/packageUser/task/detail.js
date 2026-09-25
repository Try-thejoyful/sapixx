const app = getApp()
Page({
  data: {
		skeleton:true,
		active:0,
		disabled:false,
		process:[],
		guest:{},
		sale:{},
	},
	param:{
		id:0,
  },
	//页面加载
  onLoad(e) {
		this.param.id = e.id
		this.getDetail()
	},
	//页面完成
	onReady(){
		this.setData({
			skeleton:false
		})
	},
  //分享
  onShareAppMessage() {
    return {
      title: this.data.data.product_name,
      path: 'packageUser/task/detail?id='+this.param.id
    }
	},
	//点击Tab
	actionTabs(e){
		this.setData({
			active:e.detail.index,
		})
		switch (e.detail.index) {
			case 1:
				this.getProcess();
				break;
			case 2:
				this.getSale();
				break;
			case 3:
				this.getGuest();
				break;
		}
	},
  getDetail() {
		//获取工单
    app.api().Get('api/v1.0/workstar/task/detail', {id: this.param.id},res => {
			var data = res.data;
			if(!app.util().isNull(res.data.images)){
				var images = new Array();
				for (let i in res.data.images) {
					images.push({url:res.data.images[i]})
				}
				data.images = images;
			}
			this.setData({
				data:data
			})
    })
	},
	//获取产品
	getSale() {
    app.api().Get('api/v1.0/workstar/sale/find',{id:this.data.data.sale_id},rel => {
			if(rel.code == 200){
				this.setData({
					sale:rel.data
				})
			}
    })
	},
	//获取客户信息
	getGuest() {
    app.api().Get('api/v1.0/workstar/guest/find',{id:this.data.data.guest_id},rel => {
			if (rel.code == 200) {
				this.setData({
					guest:rel.data
				})
			}
    })
	},	
	//获取进程
	getProcess() {
    app.api().Get('api/v1.0/workstar/task/process',{id:this.param.id},rel => {
			if (rel.code == 200) {
				this.setData({
					process:rel.data
				})
			}
    })
	},
  //拨打电话
  onCall(e) {
    app.callPhone(e)
	},
	//打开位置
	openlocation(e) {
		const latitude = e.currentTarget.dataset.lat,longitude = e.currentTarget.dataset.lng;
		wx.chooseLocation({latitude,longitude})
	},
	//进行支付
	clickShowPay(e){
		wx.showLoading({title: '生成付款码...'})
		app.api().Post('apis/common/weapp/getqrCode',{
			page:'packageUser/dopay',
			scene:{
				id:this.param.id
			}
		}, rel => {
			wx.hideLoading()
			this.setData({
				wxcode:rel.url,
				clickShowPay:true
			})
		})
	},
	clickClosePay(e){
		this.setData({
			clickShowPay:false
		})
	},
	//立即支付
	clickPay(){
		wx.navigateTo({
			url: '/packageUser/dopay?id='+this.param.id,
		})
	}
})