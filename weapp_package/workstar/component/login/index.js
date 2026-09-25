const app = getApp()

Component({

  properties: {

    loginstate: {
      type: Boolean,
      value: false
    },
    
    loading: {
      type: Boolean,
      value: false
    }
  },
  attached: function () {
    const systemInfo = wx.getSystemInfoSync();
    this.setData({
      systemInfo: {
        width: systemInfo.windowWidth,
        height: systemInfo.windowHeight
      },
    })
  },
  ready: function () {

  },
  methods: {
    //隐藏
    onHideOrder() {
      this.setData({
        loginstate:true
      });
    },
    //用户登录
    authorLogin: function (e) {
      this.setData({
        loading:true
      })
      app.doLogin(rel => {
        this.setData({
          loading:false
        })
        if(rel){
          this.triggerEvent('onState',{state:true} ,{})
          this.onHideOrder()
        }else{
          app.wxAlert('登录授权失败,请重新登录')
        }
      });
    },
    //锁屏
    touchmove: function () {

    }
  },
})