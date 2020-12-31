const app = getApp()
Page({
  data: {
    loading: true,
    islogin:false,
    show_follow:false,
    showbar:false,
    mp_uid:0,
    mp_mid:0,
    uid:0,
    page: 0,
    mp:{},
    info: [],
  },
  //生命周期函数--监听页面加载
  onLoad: function (options) {
    this.setData({
      navgationHeight: app.globalData.navgationHeight+app.globalData.startBarHeight
    });
    app.getParam(options,(param)=>{
      if(!app.util().isNull(param.uid)){
        this.setData({
          mp_uid:parseInt(options.uid),
        });
      }else{
        this.setData({
          mp_mid:parseInt(options.mid),
        });
      }
      this.infoMp();
      this.infoApi();
    })
  },
  //登录的UID
  onShow:function(){
    if(!app.util().isNull(app.globalData.loginuser)){
      this.setData({
        islogin:true,
        uid:app.globalData.loginuser.uid,
      });
    }
  },
  //上拉加载
  onReachBottom: function () {
    this.setData({
      loading: true,
    });
    this.infoApi();
  },
  //获取城市号信息
  infoMp: function () {
    app.api().Get('api/v1/citys/info/mp',{uid:this.data.mp_uid,mid:this.data.mp_mid},(result)=>{
      this.setData({
        mp: result.data,
      })
    })
  },
  //点击新闻
  infoApi: function () {
    if (this.data.loading) {
      var param = {
        page: this.data.page + 1,
        uid:this.data.mp_uid,
        mid:this.data.mp_mid,
      }
      app.api().Get('api/v1/citys/info/me',param,(result)=>{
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
  //点击请求数据
  getStore: function () {
    if (this.data.loading && this.data.mp.is_store) {
      var param = {
        store_id: this.data.mp.store.id,
        page: this.data.shop_page + 1,
        types:0,
      }
      app.api().Get('api/v1/citys/shop/goods', param, (result) => {
        if (result.code == 200) {
          var shop = this.data.shop;
          for (let i in result.data) {
            shop.push(result.data[i]);
          }
          this.setData({
            shop: shop,
            shop_page: param.page,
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
  //去发信息
  send:function () {
    wx.navigateTo({
      url: 'send',
    })
  },
  //返回上一页
  onClickLeft:function(){
    wx.navigateBack({
      delta: 0,
    })
  },
  //分享按钮
  onShareAppMessage: function (e) {
    return {
      title:this.data.mp.title,
      path: '/package/info/me?uid=' + this.data.mp_uid+'&mid='+this.data.mp_mid
    }
  },
  //拨打电话
  callPhone: function (e) {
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
  //滚动
  onPageScroll(res) {
    let scrollTop = res.scrollTop;
    this.setData({
      showbar:60 <= scrollTop ? true : false
    })
    wx.setNavigationBarColor({
      frontColor:60 <= scrollTop ? '#000000' :'#ffffff',
      backgroundColor: '#ffffff'
    })
  }
})