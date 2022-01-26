const app = getApp();
Page({
  data: {
    url: app.apiroot,
    loading: true,
    list: [],
    today: 0,
    page: 0,
    types: 0
  },
  /**
   * 生命周期函数--监听页面显示
   */
  onShow: function () {
    var that = this;
    app.isLogin(function () {
      that.getList();
    });
  },
  // 下拉刷新
  onPullDownRefresh: function () {
    var that = this;
    that.setData({
      page: 0,
      loading: true,
      list: []
    });
    wx.showNavigationBarLoading();
    setTimeout(function () {
      wx.hideNavigationBarLoading();
      wx.stopPullDownRefresh();
    }, 1500);
  },
  //上拉加载更多
  onReachBottom: function () {
    var that = this;
    that.setData({
      loading: true,
    });
    this.getList();
  },
  /**
   * 点击切换
   */
  onChange(event) {
    var that = this;
    that.setData({
      page: 0,
      loading: true,
      list: [],
      types: event.detail.index
    });
    this.getList();
  },
  /**
   * 获取帐号明细
   */
  getList: function () {
    let that = this;
    if (that.data.loading) {
      wx.showLoading({ title: '正在加载', mask: true});
      var page = that.data.page + 1;
      var types = that.data.types;
      app.api().Get("api/v1/allwin-store-bill", { today: types, page: page }, function (result) {
        if (result.code == 200) {
          var list = that.data.list;
          for (let i in result.data) {
            list.push(result.data[i]);
          }
          that.setData({
            list: list,
            page: page,
          });
        }
      })
      that.setData({
        loading: false,
      });
      wx.hideLoading();
    }
  }
})