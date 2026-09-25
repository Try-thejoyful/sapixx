const app = getApp()

Page({
  //页面的初始数据
  data: {
    loading:false,
    phone:'',
  },
  onShow:function(){
    app.isLogin((rel)=>{
			this.isUsrInfo();
    })
  },
  //获取用户信息检测是否绑定手机号
  isUsrInfo: function () {
    app.api().Get('apis/common/index/getUserProfile',(res) => {
      if (res.code == 200) {
        this.setData({
          phone: res.data.phone
        })
      }
    })
  },
  //设置输入手机号
  getPhoneNumber: function (e) {
    var detail = e.detail;
		if (detail.errMsg == 'getPhoneNumber:ok'){
				app.api().Post('apis/common/weapp/bindPhone',{code:e.detail.code},(rel) => {
					if (rel.code == 200) {
						this.setData({
							phone: rel.data.phone
						})
						app.getConfig();
						app.wxAlert(rel.message)
					}
				})
		}
  }
})
