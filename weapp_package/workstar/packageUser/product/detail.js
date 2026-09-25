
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
  //页面加载
  onLoad: function (e) {
		this.param.id = e.sale_id
    this.getApi();
  },
  //加载完成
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
	//打开位置
	openlocation(e) {
		const latitude = this.data.item.guest.latitude,longitude = this.data.item.guest.longitude;
		wx.chooseLocation({latitude,longitude})
	},
	//电话
	call(e) {
		app.callPhone(e)
	}
})