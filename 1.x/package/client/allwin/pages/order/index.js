const app = getApp()

Page({

  //页面的初始数据
  data: {
    loading: true,
    active:'0',
    page:0,
    item:[]
  },
  //监听页面加载
  onLoad: function (options) {
    this.setData({
      active:app.util().isNull(options.active)?0:options.active
    })
  },
  //监听页面显示
  onShow: function (options) {
    this.getApi();
  },
  // 下拉刷新
  onPullDownRefresh: function () {
    wx.showNavigationBarLoading();
    setTimeout(function () {
      wx.hideNavigationBarLoading();
      wx.stopPullDownRefresh();
    }, 1500);
    this.setData({
      page: 0,
      loading: true,
      item: []
    });
    this.getApi();
  },
  //上拉加载
  onReachBottom: function () {
    this.setData({
      loading: true,
    });
    this.getApi();
  },
  //读取我的订单
  getApi: function() {
    if (this.data.loading) {
      var param = {
        signkey: app.util().getRandom(12),
        page: this.data.page + 1,
        active: this.data.active
      }
      app.api().Get('api/v4/allwin/shoporder/index',param,(result) => {
        if (result.code == 200) {
          var item = this.data.item;
          for (let i in result.data) {
            item.push(result.data[i]);
          }
          this.setData({
            item: item,
          });
          this.data.page = param.page
        }
        this.setData({
          loading: false,
        });
      })
    }
  },
  //订单重新支付
  doPayment(event){
    var param = {
      signkey: app.util().getRandom(12),
      shop_id: event.currentTarget.dataset.shopid
    }
    wx.showLoading({
      title:'加载中'
    })
    app.api().Post('api/v4/allwin/shopdopay/index',param,(res) => {
      if (res.code == 200) {
        wx.hideLoading()
        app.doWechatPay(res.data,()=>{
          wx.navigateTo({
            url: 'viewOrder?id='+ event.currentTarget.id
          })
        },()=>{
          app.wxAlert('你取消了支付')
        })
      }
    })
  },
  //订单预览
  onViews(event){
    wx.navigateTo({
      url:'viewOrder?id='+event.currentTarget.id
    })
  },
  //订单核销
  onVar(event){
    wx.navigateTo({
      url:'viewOrder?var=1&id='+event.currentTarget.id
    })
  },
  //状态更改
  finished(event) {
    var order = this.data.item;
    order[event.currentTarget.dataset.id].is_del = 1;
    this.setData({
      item:order
    })
  },
  //Tab状态
  onChange(event) {
    this.setData({
      active:event.detail.name,
      loading: true,
      page:0,
      item:[],
    })
    this.getApi();
  }
})