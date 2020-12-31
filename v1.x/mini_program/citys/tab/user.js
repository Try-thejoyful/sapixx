const app = getApp()
Page({

  data: {
    uid:0,
    loading: true,
    showbar:false,
    on_mp:false,
    mp_uid:182,
    page: 0,
    mp:{},
    info: []
  },
  //生命周期函数--监听页面加载
  onShow: function () {
    this.setData({
      navgationHeight: app.globalData.navgationHeight+app.globalData.startBarHeight
    });
    app.loginState((state)=>{
      this.setData({
        loginstate:state,
        ucode:app.globalData.loginuser.ucode,
        uid:app.globalData.loginuser.uid
      })
      if(state){
        this.infoMp();
      }else{
        this.getInfo();
      }
    },false)
  },
  onReady: function (options) {
    setTimeout(()=>{
      this.setData({
        skeleton:false
      })
    },1000)
  },
  // 下拉刷新
  onPullDownRefresh: function (res) {
    console.log(res)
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
    if(this.data.loginstate){
      this.infoMp();
    }else{
      this.getInfo();
    }
  },
  //上拉加载
  onReachBottom: function () {
    this.setData({
      loading: true,
    });
    if(this.data.on_mp){
      this.getMpInfo();
    }else{
      this.getInfo();
    }
  },
  //获取城市号信息
  infoMp: function () {
    app.api().Get('api/v1/citys/user/mp',(result)=>{
      if(result.code == 200){
        this.setData({
          mp: result.data,
          on_mp: true,
        })
        this.getMpInfo();
      }else{
        this.getInfo();
      }
    })
  },
  //城市号信息
  getMpInfo: function () {
    if (this.data.loading) {
      var param = {
        page: this.data.page + 1,
        uid:this.data.mp_uid,
        mid:0,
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
  //获取首页接口
  getInfo: function () {
    if (this.data.loading) {
      var param = {cate_id:0,page:this.data.page + 1}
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
  //去发信息
  send:function () {
    wx.navigateTo({
      url: this.data.on_mp?'/package/info/send':'/package/info/edit',
    })
  },
  //分享按钮
  onShareAppMessage: function (e) {
    return {
      title:this.data.mp.title,
      path: '/package/info/me?uid=' + this.data.mp_uid+'&mid='+this.data.mp_mid
    }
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
  },
  onLoginState: function (e) {
    if(e.detail.state == true){
      this.setData({
        loginstate:true,
      });
      this.infoMp();
    }
  },
  onLogin: function () {
    this.setData({
      loginstate:false,
    });
  },
  //拨打电话
  callPhone:function (e) {
    app.callPhone(e);
  },
  //开通会员
  onUrl:function (e) {
    if(this.data.loginstate){
      wx.navigateTo({
        url:e.currentTarget.dataset.url
      }) 
    }else{
      wx.navigateTo({
        url:'/package/helper/login',
      })
    }
  },
})