const app = getApp()
var common = require('../../utils/common');
Page({

  /**
   * 页面的初始数据
   */
  data: {
    disabled: false,
    countdown: 60,
    isPassword:true,
    sms: '',
  },
  /**
   * 生命周期函数--监听页面显示
   */
  onShow: function () {
    app.loginState((rel) => {
      this.isPassword();
    },true);
  },
  /**
   * 第一次近期检测是否设置了密码
   */
  isPassword: function () {
    app.api().Get('openapi/v1/user/isSafePassword',{types:0},(res) =>{
      if (res.code == 204) {
        this.setData({
          isPassword: false
        })
      }
    })
  },
  /**
   * 读取手机验证码
   */
  getSms: function (e) {
    var detail = e.detail;
    if (detail.errMsg == 'getPhoneNumber:ok') {
      var parms = {
        encryptedData: detail.encryptedData,
        errMsg: detail.errMsg,
        iv: detail.iv
      }
      app.api().Post('openapi/v1/getBindWechatPhoneSms',parms,(rel) =>{
        if (rel.code == 200) {
          wx.setStorageSync('session_id', rel.data.session_id);
          common.settime(this);
          this.setData({
            disabled: true,
            sms: rel.data.sms
          })
        }
      })
    }
  },
  /**
    * 修改密码
    */
  formSubmit: function (e) {
    var data = e.detail.value;
    var isPost = true;
    if (app.util().isNull(data.code)) {
      wx.showModal({
        content: '验证码必须输入'
      })
      isPost = false;
    } else {
      if (!(/^\d{6}$/.test(data.code))) {
        wx.showModal({
          content: '验证码输入错误'
        })
        isPost = false;
      }
    }
    if (data.safepassword != data.resafepassword) {
      wx.showModal({
        content: '两次密码必须一致'
      })
      isPost = false;
    }
    if (app.util().isNull(data.resafepassword)) {
      wx.showModal({
        content: '确认密码必须输入'
      })
      isPost = false;
    }
    if (app.util().isNull(data.safepassword)) {
      wx.showModal({
        content: '密码必须输入'
      })
      isPost = false;
    } else {
      if (!(/^\d{6}$/.test(data.safepassword))) {
        wx.showModal({
          content: '密码只能是6位数字'
        })
        isPost = false;
      }
    }
    //提交数据
    if (isPost == true) {
      wx.showLoading({
        title: '提交申请中',
        mask: true
      })
      app.api().Post('openapi/v1/user/setSafePassword',{
        safepassword: data.safepassword,
        resafepassword: data.resafepassword,
        code: data.code,
      }, (res) => {
        app.wxAlert(res.msg,()=>{
          wx.navigateBack({
            delta: 1
          })
        })
      })
      wx.hideLoading();
    }
  }
})