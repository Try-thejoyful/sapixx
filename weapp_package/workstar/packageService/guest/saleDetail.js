
const app = getApp()

Page({

  /**
   * 页面的初始数据
   */
  data: {
    show:true,
    item:{}
	},
	param:{
		id:0
	},
  /**
   * 生命周期函数--监听页面加载
   */
  onLoad: function (e) {
		this.param.id = e.sale_id
    this.getApi();
  },
  /**
   * 生命周期函数--监听页面加载完成
   */
  onReady:function(){
    this.setData({
      show:false,
    })
  },
  //获取列表
  getApi(){
    app.api().Get('api/v1.0/workstar/sale/find',{id:this.param.id},res =>{
      if(res.code == 200){
        this.setData({
          item:res.data
        })
      }
    })
	},
	//打印二维码
	print() {
		this.setData({disabled:true})
		wx.showLoading({title: '正在打印'})
		app.api().Post('api/v1.0/workstar/index/print', {code: this.data.item.code}, res => {
			wx.hideLoading()
			this.setData({
				disabled:false
			})
			app.wxAlert(res.message)
		})
	},
	//编辑修改
	editSale(){
    wx.navigateTo({
      url: 'saleEdit?sale_id='+this.param.id+'&guest_id='+this.data.item.guest_id,
    })
  },
  //到店工单
  storeCreate(){
    wx.navigateTo({
      url: '/packageCreate/storeCreate?sale_id='+this.param.id,
    })
  },
  //现场工单
  sceneCreate(){
    wx.navigateTo({
      url: '/packageCreate/sceneCreate?sale_id='+this.param.id,
    })
	},
	//打开位置
	openlocation(e) {
		const latitude = this.data.item.guest.latitude,longitude = this.data.item.guest.longitude;
		wx.chooseLocation({
			latitude,longitude,
      success: (res) => {
			}
		})
	},
	//电话
	onCall(e) {
		app.callPhone(e)
	}
})