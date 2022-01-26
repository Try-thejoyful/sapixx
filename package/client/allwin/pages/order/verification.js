const app = getApp()
Page({
  //页面的初始数据
  data: {
    loading:false,
    order:[]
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
    var param = {
      signkey: app.util().getRandom(12),
      id: this.data.id
    }
    app.api().Get('api/v4/allwin/shoporder/orderVer',param,(result) => {
      this.setData({
        order: result.data,
        loading : true
      });
    })
  },
  //订单重新支付
  doVer(){
    app.wxLayer('确定要核销这个订单？',() => {
      var param = {
        signkey:app.util().getRandom(12),
        id:this.data.id
      }
      wx.showLoading({
        title:'加载中'
      })
      app.api().Post('api/v4/allwin/shoporder/orderVer',param,() => {})
    })
  }
})