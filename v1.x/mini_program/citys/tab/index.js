const app = getApp()
Page({
  data: {
    uid:0,
    loading: true,
    show_follow:true,
    onLike:false,
    info: [],
    page: 0,
  },
  //载入
  onLoad: function (options) {
    app.getParam(options,(param) => {
      if (!app.util().isNull(param.ucode) && !app.util().isNull(param.id)) {
        wx.navigateTo({
          url: '/package/info/details?ucode=' + param.ucode + '&id=' + param.id
        })
      }
      this.getInfo();
    });
  },
  //登录的UID
  onShow:function(){
    if(!app.util().isNull(app.globalData.loginuser)){
      this.setData({
        uid:app.globalData.loginuser.uid,
      });
    }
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
      info: []
    });
    this.getInfo();
  },
  //上拉加载
  onReachBottom: function () {
    this.setData({
      loading:true
    });
    this.getInfo();
  },
  //获取首页接口
  getInfo: function () {
    if (this.data.loading) {
      var param = {
        page: this.data.page + 1,
      }
      app.api().Get('api/v1/citys/index/index',param,(result)=>{
        if (result.code == 200) {
          var info = this.data.info;
          for (let i in result.data) {
            info.push(result.data[i]);
          }
          this.setData({
            info: info,
          });
          this.data.page = param.page
        }
        this.setData({
          loading: false,
        });
      })
    }
  },
  //点赞
  onLike:function(e){
    let key = e.currentTarget.dataset.key,id = e.currentTarget.dataset.id;
    var info = this.data.info;
    if (info[key].is_like == 0){
      app.api().Post("api/v1/citys/send/onLike",{id:id},(rel) => {
        info[key].is_like = 1;
        info[key].like    = info[key].like+1;
        this.setData({
          info:info,
          onLike:true
        })
        setTimeout(()=>{
          this.setData({
            onLike:false
          })
        },600)
      })
    }
  },
  //关注与取消
  onFollow:function (e) {
    var key = e.currentTarget.dataset.key;
    var info = this.data.info;
    if (info[key].is_follow == 0){
      app.api().Post("api/v1/citys/send/onFollow",{uid:info[key].uid,state:1},(rel) => {
        info[key].is_follow = 1;
        this.setData({
          info:info,
        })
      })
    }
  },
  //拨打电话
  callPhone:function (e) {
    app.callPhone(e);
  },
  //图片预览
  previewImage: function (e) {
    var key = e.target.dataset.key;
    wx.previewImage({
      current: this.data.info[key].img,
      urls: this.data.info[key].images
    })
  },
  //分享按钮
  onShareAppMessage: function (e) {
    return {
      title: app.globalData.appConfig.shore_text,
      imageUrl:app.globalData.appConfig.shore_img,
      path: '/tab/index?ucode=' + app.globalData.loginuser.ucode
    }
  },
  //去发信息
  send:function () {
    wx.navigateTo({
      url: '/package/info/send',
    })
  }
})