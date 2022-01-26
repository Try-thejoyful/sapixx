const app = getApp()
Page({
  /**
   * 页面的初始数据
   */
  data: {
    loading: true,
    activeIndex: 0,
    page: 0,
    coupon:[],
  },
  //生命周期函数--监听页面加载
  onShow: function (options) {
    let that = this;
    app.isLogin(function () {
      that.getApi();
    });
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
      coupon: []
    });
    this.getApi();
  },
  //下拉
  onReachBottom: function () {
    this.setData({
      loading: true,
    });
    this.getApi();
  },
  /**
   * 我的出售API
   */
  getApi() {
    if (this.data.loading) {
      var param = {
        signkey:app.util().getRandom(12),
        page:this.data.page + 1,
        types:this.data.activeIndex
      }
      app.api().Get('api/v4/allwin/couponuser/index',param,(result)=>{
        if (result.code == 200) {
          var coupon = this.data.coupon;
          for (let i in result.data) {
            coupon.push(result.data[i]);
          }
          this.setData({
            coupon: coupon,
            page: param.page,
          });
        }
        this.setData({
          loading: false,
        });
      })
    }
  },
  //点击Tab切换
  onChange(e) {
    this.setData({
      page: 0,
      loading: true,
      activeIndex: e.detail.index,
      coupon: [],
    });
    this.getApi();
  }
})