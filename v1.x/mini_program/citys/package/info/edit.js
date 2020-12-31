const app = getApp();
Page({

  /**
   * 页面的初始数据
   */
  data: {
    islogin:false,
    isreg:true,
    uid:0,
    startBarHeight:0,
    navgationHeight:0,
    checked:false,
    logo:'',
    skin:'',
    phone_uid:'',
    title:'城市号名称',
    note:'城市号简介',
    mp:{fans: 0,like:0,views:0}
  },

  /**
   * 生命周期函数--监听页面加载
   */
  onLoad: function () {
    this.setData({
      navgationHeight: app.globalData.navgationHeight+app.globalData.startBarHeight,
    });
    app.loginState((rel) => {
      app.api().Get('openapi/v1/user/getUserInfo',(res) => {
        if (res.code == 200) {
          this.setData({
            phone_uid: res.data.phone_uid,
            uid:app.globalData.loginuser.uid
          })
          this.infoMp();
        }
      })
    },true);
  },
  //获取城市号信息
  infoMp: function () {
    app.api().Get('api/v1/citys/info/mp',{uid:this.data.uid,mid:0},(result)=>{
      if(result.code == 200){
        this.setData({
          mp: result.data
        })
      }
    })
  },
  //提交数据
  formSubmit:function(e){
    var data = e.detail.value;
    if (app.util().isNull(data.title)) {
      app.wxAlert('请输入城市号名称');
      return;
    }
    if (app.util().isNull(data.note)){
      app.wxAlert('请输入城市号简介');
      return;
    }
    if (app.util().isNull(data.telphone)) {
      app.wxAlert('请输入手机号');
      return;
    }
    if(this.data.checked){
      if (app.util().isNull(data.vip_title) || app.util().isNull(data.vip_about)) {
        app.wxAlert('认证信息必须填写');
        return;
      }
    }
    var parms = {
      logo: this.data.logo,
      skin: this.data.skin,
      title: data.title,
      note: data.note,
      telphone: data.telphone,
      vip_title: data.vip_title,
      vip_about: data.vip_about,
      checked:this.data.checked ? 1 : 0,
    }
    app.api().Post('api/v1/citys/send/editMp',parms,(rel) => {
      app.wxAlert(rel.msg,() => {
        wx.navigateBack({
          delta:1,
        })
      })
    })
  },
  //名称
  onTitle: function (e) {
    this.setData({
      title:app.util().isNull(e.detail)?'城市号名称':e.detail
    })
  },
  //简介
  onNote: function (e) {
    this.setData({
      note:app.util().isNull(e.detail)?'城市号简介':e.detail
    })
  },
  //计划电话
  onPhone: function (e) {
    wx.navigateTo({
      url: '/package/helper/bindphone',
    })
  },
  /*上传头像 */
  upFace: function () {
    let that = this;
    wx.chooseImage({ 
      count: 1,sizeType: ['original', 'compressed'],sourceType: ['album', 'camera'],
      success (res) {
        app.api().upload('openapi/v1/upload',res.tempFilePaths[0],(rel)=>{
          that.setData({
            logo:rel.data
          })
        })
      }
    })
  },
  /*上传头像 */
  upSkin: function () {
    let that = this;
    wx.chooseImage({ 
      count: 1,sizeType: ['original', 'compressed'],sourceType: ['album', 'camera'],
      success (res) {
        app.api().upload('openapi/v1/upload',res.tempFilePaths[0],(rel)=>{
          that.setData({
            skin:rel.data
          })
        })
      }
    })
  },
  //提交认证信息
  onChange: function (e) {
    this.setData({
      checked: !this.data.checked
    })
  }
})