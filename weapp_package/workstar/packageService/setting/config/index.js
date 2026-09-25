const app = getApp()
Page({
  //页面的初始数据
  data: {
		show:true,
		uploader:[],
		config:{}
  },
	//监听页面加载
	onLoad() {
		this.getConfig();
	},
	//生命周期函数--监听页面初次渲染完成
	onReady() {
    this.setData({
      show:false,
    })
	},
	//获取列表
	getConfig(){
		app.api().Get('api/v1.0/workstar/config/index',rel =>{
			if(rel.code == 200){
				this.setData({
					config:rel.data,
					qrcodebg:[{url:rel.data.printer.qrcodebg}]
				})
			}
		})
	},
	/**
	 * 提交表单
	 */
	formSubmit(e) {
		var param = e.detail.value
    if (app.util().isNull(param.member)) {
      app.wxAlert('请填写商户编号');
    }else if (app.util().isNull(param.apikey)) {
      app.wxAlert('请填写API密钥');
    } else if (app.util().isNull(param.deviceno)) {
      app.wxAlert('请填写终端编号');
    }	else if (app.util().isNull(param.width) || app.util().isNull(param.height)) {
			app.wxAlert('请填写纸张宽度和高度');
    } else if (app.util().isNull(param.mx) || app.util().isNull(param.my)) {
      app.wxAlert('请填写X轴和Y轴位置');
    } else if (app.util().isNull(param.degree)) {
      app.wxAlert('请填写旋转角度');
    } else if (app.util().isNull(this.data.qrcodebg)) {
      app.wxAlert('请上传背景图片');
    } else if (app.util().isNull(param.x) || app.util().isNull(param.y)) {
      app.wxAlert('请填写二维码X轴和Y轴位置');
    }else {
			param.qrcodebg = this.data.qrcodebg[0].url
      app.api().Post('api/v1.0/workstar/config/edit',param,rel => {
				app.wxAlert(rel.message,() =>{
					wx.navigateBack()
				})
      })
    }
	},
  //上传选择图片
  afterRead: function (event) {
		const {file} = event.detail;
		app.api().Upload('apis/common/upload/index',file.url,rel => {     
			if (rel.code == 200) {
				this.setData({
					qrcodebg:[{url:rel.url}]
				});
			}
		});
	},
	//删除图片
	deleteImg: function (event) {
		this.setData({
			qrcodebg:[],
		})
	},
	oversize: function () {
		app.wxAlert('文件太大(限3MB)')
	}
})