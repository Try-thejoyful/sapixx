const app = getApp()

Page({

  /**
   * 页面的初始数据
   */
  data: {
    info:{},
    store:{},
    mygroup:[],
    apply:[]
  },
  //生命周期函数--监听页面加载
  onShow:function(){
    app.loginState((rel)=>{
      if(rel){
        app.appConfig((data) => {
          this.setData({info:data})
          if(data.store.is_store == 1){
            this.apiGroup();
          }
        });
      }else{
        app.wxAlert('你还没有登录',()=>{
          wx.navigateBack({
            delta:1
          })
        })
      }
    },false)
  },
  //下拉刷新
  onPullDownRefresh: function () {
    wx.showNavigationBarLoading();
    setTimeout(()=>{
      wx.hideNavigationBarLoading();
      wx.stopPullDownRefresh();
    },1500);
    if(this.data.info.store.is_store == 1){
      this.apiGroup();
    }
  },
  //获取API
  apiGroup: function () {
    app.api().Get('api/v1/ais/gmgroup/index',(result) => {
      if (result.code == 200) {
        this.setData({
          mygroup:result.data.list,
          apply:result.data.apply,
        })
      }
    })
  },
  onApply:function(){
    app.wxAlert('圈主还没有通过申请')
  },
  //点击打开URL
  onUrl:function (e) {
    wx.navigateTo({
      url:e.currentTarget.dataset.url
    }) 
  }
})