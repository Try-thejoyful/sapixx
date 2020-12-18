const app = getApp()
Page({
  /**
   * 页面的初始数据
   */
  data:{
    inicon: []
  },
  //载入
  onLoad: function() {
    this.getCate()
  },
  //显示
  onShow: function() {
    var param = {
      signkey:app.util().getRandom(12)
    }
    app.api().Get('api/v4/allwin/infosend/isRegMp',param,(result)=>{
     if(result.code != 200){
        wx.redirectTo({
          url: 'edit',
        })
     }
    }) 
  },
  //获取分类
  getCate: function () {
    var param = {
      signkey:app.util().getRandom(12)
    }
    app.api().Get('api/v4/allwin/info/cate',param,(result)=>{
      this.setData({
        inicon: result.data
      });
    })
  }
})