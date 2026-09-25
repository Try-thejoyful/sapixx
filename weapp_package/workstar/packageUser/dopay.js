const app = getApp()
Page({
  /**
   * 页面的初始数据
   */
  data: {
		skeleton:true,
		disabled:false,
		showRate:false,
		rate:3,
		item:{},
		id:0
  },
  onLoad(event) {
		if(app.util().isNull(event.id)){
			wx.switchTab({
				url: '/tab/index',
			})
		}else{
			this.data.id = event.id;
			this.getDetail()
		}

	},
	onReady(){
		this.setData({
			skeleton:false
		})
	},
	//获取工单信息
  getDetail(e) {
    app.api().Get('api/v1.0/workstar/user/detail',{id:this.data.id},rel => {
			this.setData({
				item:rel.data
			})
    })
	},
	//发起支付
	dopay() {
		this.setData({
			disabled:true
		})
		wx.showLoading({
			title: '支付中...',
		})
    app.api().Post('api/v1.0/workstar/user/payment',{id:this.data.id},(rel)=>{
			wx.hideLoading();
			if(rel.code == 200){
				app.doPay(rel.data,(res) => {
					this.setData({showRate:true})
				},(res) => {
					this.setData({disabled:false})
					app.wxAlert(res.message)
				});
			}else{
				this.setData({disabled:false})
				app.wxAlert(rel.message)
			}
    },(rel) =>{
			wx.hideLoading();
			app.wxAlert(rel.message)
		})
	},
	//确认评价
	onRateChange(e){
		this.data.rate = e.detail;
		this.onClickRate()
	},
	onClickRate(){
		var rate = this.data.rate
    app.api().Post('api/v1.0/workstar/user/rate',{id:this.data.id,rate:rate},(rel)=> {
			wx.navigateBack({
				delta:1
			})
			this.setData({
				showRate:false
			})
    })
	}
})