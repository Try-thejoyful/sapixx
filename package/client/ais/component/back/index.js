Component({
	properties: {
    
    border: {
      type: Boolean,
      value: false
    },

   },
  //锁屏
  methods: {
    //返回页面
    onClickLeft() {
      var pages = getCurrentPages();
      if(pages.length == 2){
        wx.navigateBack({
          delta:1,
        })
      }else{
        wx.switchTab({
          url: '/tab/index',
        })
      }
    },
    //返回首页
    onClickHome() {
      wx.switchTab({
        url: '/tab/index',
      })
    }
  }
})