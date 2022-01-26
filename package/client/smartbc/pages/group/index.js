const app = getApp()

Page({

  /**
   * 页面的初始数据
   */
  data: {
    info:{},
    isstore:false,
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
        });
        this.apiGroup();
      }else{
        app.wxAlert('你还没有登录',()=>{
          wx.navigateBack({
            delta:1
          })
        })
      }
    })
  },
  //下拉刷新
  onPullDownRefresh: function () {
    wx.showNavigationBarLoading();
    setTimeout(()=>{
      wx.hideNavigationBarLoading();
      wx.stopPullDownRefresh();
    },1500);
    this.apiGroup();
  },
  //获取API
  apiGroup: function () {
    app.api().Get('api/v1/smartbc/group/index',(result) => {
      if (result.code == 200) {
        this.setData({
          mygroup:result.data.list,
          apply:result.data.apply,
        })
      }
    })
  },
  onApply:function(){
    app.wxAlert('还没有通过圈主申请')
  },
  //转发
  onShareAppMessage: function (res) {
    return {
      title: '我在'+app.appname+'创建了个商圈,邀请你加入,一起互助',
      path: '/page/index?ucode='+app.globalData.ucode
    }
  }
})