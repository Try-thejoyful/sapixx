const app = getApp()
Page({
  //页面的初始数据
  data: {
    loading:false,
    item:{}
  },
  //监听页面显示
  onLoad: function (options) {
    app.getParam(options,(param) => {
      this.setData({
        id:param.id
      })
    })
  },
  onShow:function(){
    this.getApi();
  },
  //读取我的订单
  getApi: function() {
    app.api().Get('api/v1/ais/shoporder/orderVer',{id: this.data.id},(result) => {
      this.setData({
        item: result.data,
        loading : true
      });
    })
  },
  //订单重新支付
  doVer(){
    app.wxLayer('确定要核销这个订单？',() => {
      wx.showLoading({
        title:'加载中'
      })
      app.api().Post('api/v1/ais/shoporder/orderVer',{id: this.data.id},() => {
        wx.hideLoading()
      })
    })
  }
})