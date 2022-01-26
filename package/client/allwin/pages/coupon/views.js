const app = getApp()
Page({
  data: {
    id: 0,
    index:0,
    item: [],
  },
  /**
   * 载入
   */
  onLoad: function (options) {
    app.getParam(options, (rel) => {
      this.setData({
        id: rel.id,
      })
      this.getCoupon(rel.id);
    });
  },
  //获取优惠券
  getCoupon: function (id) {
    var param = {
      signkey: app.util().getRandom(12),
      id: id,
    }
    app.api().Get('api/v4/allwin/coupon/getCoupon', param, (result) => {
      if (result.code == 200) {
        this.setData({
          item: result.data,
        });
      }
    })
  },
  //获取首页接口
  getStore: function (store_id) {
    app.api().Get('api/v4/allwin/store/getView', { 'store_id': store_id }, (result) => {
      wx.setNavigationBarTitle({
        title: result.data.name
      })
      this.setData({
        store: result.data
      });
    })
    this.getShop();
    this.getCoupon();
  },
 //领取优惠券
  onCoupon: function (e) {
    var coupon_id = e.currentTarget.id;
    wx.showLoading({
      title: '加载中',
      mask: true
    });
    var parms = {
      signkey: app.util().getRandom(12),
      coupon_id: coupon_id
    }
    app.api().Post('api/v4/allwin/coupon/buyCoupon', parms, (rel) => {
      var item = this.data.item;
      if (rel.data.isbuy == 0) {
        app.doWechatPay(rel.data.pay,(res) => {
          item['state'] = 1;
          this.setData({
            item: item,
          })
        },(res) => {
          wx.showToast({ title: '领取失败', icon: 'none' })
        });
      } else {
        wx.showToast({ title:'领取成功',icon: 'success'})
        item['state'] = 1;
        this.setData({
          item: item,
        })
      }
      wx.hideLoading();
    })
  },
  //分享按钮
  onShareAppMessage: function (res) {
    var coupon = this.data.item;
    return {
      title: '我领取了【' + coupon.tips + '】的优惠券,快来抢!',
      imageUrl: coupon.img,
      path: '/pages/coupon/views?ucode=' + app.globalData.loginuser.ucode + '&id=' + this.data.id
    }
  }
});