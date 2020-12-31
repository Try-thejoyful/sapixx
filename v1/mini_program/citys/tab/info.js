const app = getApp()
Page({
  data: {
    uid:0,
    loading: true,
    show_follow:true,
    onLike:false,
    cate_id:0,
    info: [],
    page: 0
  },
  //载入
  onLoad: function (options) {
    app.getParam(options,(param) => {
      this.getApi();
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
  //获取城市云信息统计
  getApi: function () {
    app.api().Get('api/v1/citys/index/cate',(result)=> {
      var cate = [{id:0, name:"热门"}];
      this.setData({
        cate:cate.concat(result.data)
      });
      this.getInfo();
    })
  },
  //获取首页接口
  getInfo: function () {
    if (this.data.loading) {
      var param = {cate_id:this.data.cate_id,page: this.data.page + 1}
      app.api().Get('api/v1/citys/index/info',param,(result)=>{
        if (result.code == 200) {
          var info = this.data.info;
          this.data.page = param.page
          this.setData({
            info:info.concat(result.data)
          });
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
  //点击加载更多
  onChange: function (event) {
    this.setData({
      loading: true,
      page: 0,
      info: [],
    });
    this.data.cate_id = event.detail.name;
    this.getInfo();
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
  //去发信息
  send:function () {
    wx.navigateTo({
      url:'/package/info/send',
    })
  },
  //搜索
  onSearch: function (e) {
    wx.navigateTo({
      url: '/package/info/search?keyword='+e.detail,
    })
  },
  //分享按钮
  onShareAppMessage: function (e) {
    return {
      title: app.globalData.appConfig.shore_text,
      imageUrl:app.globalData.appConfig.shore_img,
      path: '/tab/info/?ucode=' + app.globalData.loginuser.ucode
    }
  }
})