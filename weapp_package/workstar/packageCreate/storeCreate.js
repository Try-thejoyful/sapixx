const app = getApp();
Page({
  data: {
		skeleton:true,
		disabled: false,
		is_sale:false,
		guest_detail:{},
		engineer_detail:{},
		sale_detail: {},
		fileList: []
  },
  param:{
		longitude:'',
		latitude:'',
		uploadList: [],
		sale_id:0,
  },
  //监听页面初次载入完成
  onLoad: function (param) {
		app.getLocation((res) => {
			this.param.longitude = res.longitude,
			this.param.latitude  = res.latitude
		});
		if(!app.util().isNull(param.sale_id)) {
			this.param.sale_id = param.sale_id;
			this.getSale();
		}
		if (app.util().isNull(param.sale_id)) {
			wx.navigateTo({
				url: '/packageIndex/selectGuest',
			})
		}else{
			this.param.sale_id = param.sale_id;
			this.getSale();
		}
	},
	onReady(){
		this.setData({
			skeleton:false
		})
  },
  //获取销售产品详情
  getSale: function () {
    app.api().Get('api/v1.0/workstar/sale/find',{id:this.param.sale_id},(result) => {
      if (result.code == 200) {
        this.setData({
					sale_detail:result.data,
					guest_detail:result.data.guest,
					is_sale:true
        })
      }
    })
	},
	// 提交绑定
	formSubmit(e) {
		let param = e.detail.value;
	  if(app.util().isNull(this.data.guest_detail)){
			app.wxAlert('客户必须选择')
		}	else if(app.util().isNull(this.data.sale_detail)){
			app.wxAlert('报修产品必须选择')
		}else if(app.util().isNull(this.data.engineer_detail) && app.util().isNull(this.data.engineer_detail.id)){
			app.wxAlert('服务工程师必须选择')
		}else if (app.util().isNull(param.name)) {
			app.wxAlert('联系人必须填写')
		} else if (app.util().isNull(param.address)) {
			app.wxAlert('联系地址必须填写')
		} else if (app.util().isNull(param.phone)) {
			app.wxAlert('联系电话必须填写')
		}else if (app.util().isNull(this.data.level_title)) {
			app.wxAlert('请选择工单紧急程度')
    }else if (app.util().isNull(param.question)) {
			app.wxAlert('必须输入故障描述')
		}else if (app.util().isNull(this.param.longitude) && app.util().isNull(this.param.latitude)) {
			app.wxAlert('定位位置失败');
		} else {
			param.level 	 			 = this.data.level_title
			param.images 				 = this.param.uploadList
			param.longitude 		 = this.param.longitude
			param.latitude 		   = this.param.latitude
			param.guest_id 			 = this.data.guest_detail.id
			param.sale_id 			 = this.data.sale_detail.id
			param.engineer_id 	 = this.data.engineer_detail.id
			param.product_name   = this.data.sale_detail.title
			param.product_model  = this.data.sale_detail.model
			param.report_type 	 = 3
			this.setData({disabled:true})
			setTimeout(()=>{this.setData({disabled:false})},2000)
			app.api().Post('api/v1.0/workstar/user/engineerCreate',param)    
		}
	},
	//上传选择图片
	afterRead: function (event) {
		const {file} = event.detail;
		for (let i in file){
			app.api().Upload('apis/common/upload/index',file[i].url,rel => {     
				var fileList  = this.data.fileList,uploadList = this.param.uploadList
				if (rel.code == 200) {
					fileList.push({url:rel.url});
					uploadList.push(rel.url);
					this.setData({
						fileList: fileList,
					});
					this.param.uploadList = uploadList;
				}
			});
		}
	},
	//删除图片
	deleteItem: function (event) {
		var index = event.detail.index,fileList = this.data.fileList,uploadList = this.param.uploadList
		if (index > -1) {
			fileList.splice(index,1);
			uploadList.splice(index,1);
			this.setData({
				fileList: fileList,
			})
			this.data.uploadList = uploadList;
		}
	},
	//选择紧急程度
	selectLevel(e) {
		var level_title = '常规'
		switch (parseInt(e.detail.value)) {
			case 1:
				level_title = '加急';
				break;
			case 2:
				level_title = '紧急';
				break;
			case 3:
				level_title = '特急';
				break;
		}
		this.setData({
			level_title:level_title
		})
	},
	oversize: function () {
		app.wxAlert('文件太大(限6MB)')
	}
})