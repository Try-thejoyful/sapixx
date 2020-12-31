var api   = require('../../utils/request');

Component({

  properties: {

    isPassword: {
      type: Boolean,
      value: true
    },
    
    showType: {
      type: String,
      value: 'number'
    },
    
    isFocus: {
      type: Boolean,
      value: true
    },

    dataSource: {
      type: Array,
      value: [{initValue:''},{initValue:''}, {initValue:''},{initValue:''},{initValue:''},{initValue:''}]
    },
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

    /**
     * 用户tap假的Input,focus到隐藏的input
     */
    onTapFocus: function () {
      this.setData({
        isFocus:true
      });
    },
    
    /**
     * 移动端键入
     * 注意:在pc端无法显示键盘，移动端下编译、预览正常
     */
    mobileInput: function (e) {
      let dataSource = this.data.dataSource;
      let curInpArr = e.detail.value.split('');
      let curInpArrLength = curInpArr.length;
      if (curInpArr.length != this.data.dataSource.length)
        for (let i = 0; i < dataSource.length - curInpArrLength; i++)
          curInpArr.push('');
      for (let i = 0; i < this.data.dataSource.length; i++) {
        let initValue = 'dataSource[' + i + '].initValue';
        this.setData({
          [initValue]: curInpArr[i]
        });
      }
      if (6 == curInpArrLength){
        var checkPassword = curInpArr.join("");
        this.checkPassword(checkPassword);
      }
    },
    /**
     * 验证密码是否正确
     */
    checkPassword: function (safepassword) {
      if (safepassword.length == 6){
        api.Post('openapi/v1/user/checksafepassword',{safepassword:safepassword},(res) => {
          if (res.code == 200) {
            this.setData({
              isPassword:false
            })
            this.triggerEvent('safe',{safepassword:safepassword},{})
          }
        })
      }
    },
    //锁屏
    touchmove: function () {

    }
  },
})
