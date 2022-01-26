const app = getApp()
var upload = require('../../utils/upload');
Page({
  /**
   * 页面的初始数据
   */
  data: {
    checked: true,
    width: 130,
    tempFilePaths: [],
    tempFileNum:0,
  },
  //打开载入
  onLoad: function () {
    this.getWidghHeight();
  },
  /**
  * 生命周期函数--监听页面显示
  */
  onShow: function () {
    app.isLogin();
  },
  /**
  * 修改安全状态
  */
  onChange(event) {
    this.setData({ checked: event.detail });
  },
  /**
   * 提交绑定
   */
  formSubmit: function (e) {
    let that = this;
    var data = e.detail.value;
    var isPost = false;
    var msg = '';
    if(that.data.city_id == 0) {
       msg = '所在城市必须填写'
    }else if (app.util().isNull(data.name)) {
      msg = '好店名称必须填写'
    } else if (app.util().isNull(data.work_time)) {
      msg = '营业时间必须填写'
    } else if (app.util().isNull(data.address)) {
      msg = '好店地址必须填写'
    } else if (app.util().isNull(data.telphone)) {
      msg = '联系电话必须填写'
    } else if (app.util().isNull(data.tips)) {
      msg = '广告短语必须填写'
    }else {
      isPost = true;
      wx.showLoading({ title: '提交中', mask: true })
      that.postFile(function (res) {
        if (res.isUpload) {
          var parms = {
            state: that.data.checked,
            city_id: that.data.city_id,
            name: data.name,
            work_time: data.work_time,
            address: data.address,
            telphone: data.telphone,
            tips: data.tips,
            tags: data.tags,
            imgs: res.filePaths
          }
          app.api().Post('api/v4/allwin/store/regstore', parms, function (res) {
            wx.hideLoading();
            app.wxAlert(res.msg);
          })
        }
      })
    }
    if (!isPost) {
      wx.showModal({
        content: msg
      })
    }
  },
  /**
 * 获取图片宽高
 */
  getWidghHeight: function () {
    let that = this;
    const query = wx.createSelectorQuery()
    query.select('.select_img').boundingClientRect(function (res) {
      that.setData({
        width: parseInt(res.width)
      })
    }).exec();
  },
  /**
    * 图片上传
    */
  postFile: function (callback) {
    let that = this;
    var tempImg = that.data.tempFilePaths;
    var imgs = new Array();
    var count = app.util().count(tempImg);
    if (count == 0) {
      callback && callback({
        isUpload: true,
        filePaths: imgs
      });
    } else {
      var isUpload = false;
      for (var i = 0; i < count; i++) {
        upload.Upload('api/v4/allwin/store/upimg', {
          tempPath: tempImg[i]
        }, function (res) {
          if (res.code == 200) {
            imgs.push(res.data);
          } else {
            count = count - 1;
          }
          if (count == imgs.length) {
            callback && callback({
              isUpload: true,
              filePaths: imgs
            });
          }
        }, function (res) {
          console.log(res.progress);
        });
      }
    }
  },
  /**
   * 选择图片
   */
  selectImg: function () {
    let that = this;
    var tempFileNum = that.data.tempFileNum,img = that.data.tempFilePaths;
    if (tempFileNum >= 9) {
      wx.showModal({
        showCancel: false,
        content: '最多上传9张图片'
      })
    } else {
        wx.chooseImage({ 
        count:1,sizeType: ['compressed'],
        success: function (res) {
          var src = res.tempFilePaths;
          var serlen = src.length;
          for (var i = 0; i < serlen; i++) {
            img.push(src[i]);
          }
          that.setData({
            tempFileNum: tempFileNum+1,
            tempFilePaths: img,
            isUpload: false
          })
        }
      })
    }
  },
  /**
   * 删除上传图片
   */
  delUpImg: function (res) {
    let that = this;
    var array = this.data.tempFilePaths,index = res.target.id, tempFileNum = parseInt(that.data.tempFileNum);
    if (index > -1) {
      array.splice(index, 1);
      tempFileNum = tempFileNum - 1;
      if (tempFileNum < 0) {
        tempFileNum = 0;
      }
    }
    that.setData({
      tempFilePaths: array,
      tempFileNum: tempFileNum
    })
  },
 /**
 * 打开和关闭一级分类
 */
  onSheet: function () {
    this.setData({
      sheet: !this.data.sheet
    });
  },
  /**
   * 选择所在城市
   */
  onSelect: function (e = {}) {
    this.setData({
      sheet: !this.data.sheet,
      city_id:e.detail.id,
      cityname: e.detail.name
    });
  }
})