const app = getApp();
Page({
  data: {
		skeleton:true,
		disabled:false,
		is_any:false,
		product_detail: {},
		sale_detail: {},
		guest_detail:{},
		user_detail:{},
		fileList: [],
		longitude:'',
		latitude:''
  },
  param:{
    uploadList:[],
	},
  //监听页面初次载入完成
  onLoad: function (param) {
		//定位
		app.getLocation((res) => {
			this.setData({
				longitude:res.longitude,
				latitude:res.latitude,
				uid:app.globalData.uid
			})
		})
		//配置
		app.getConfig((rel) => {
			this.setData({
				is_any:rel.is_any,
				user_detail:rel.user
			})
		},true)
		//产品
		if(!app.util().isNull(param.sale_id)) {
			this.param.sale_id = param.sale_id;
			this.getSale();
		}
	},
	//页面显示
	onShow: function (param) {
		app.isLogin()
	},
	//加载完成
	onReady: function () {
		this.setData({
			skeleton: false,
		})
	},
	//获取销售产品详情
	getSale: function () {
		app.api().Get('api/v1.0/workstar/sale/find',{id:this.param.sale_id},(result) => {
			if (result.code == 200) {
				this.setData({
					sale_detail:result.data,
					guest_detail:result.data.guest
				})
			}
		})
	},
  // 提交绑定
  formSubmit(e) {
		let param = e.detail.value;
    //选择产品是什么
		if(app.util().isNull(this.data.product_detail) && app.util().isNull(this.data.sale_detail)){
			app.wxAlert('你要提供服务的产品必须选择')
		}else	if (app.util().isNull(param.name)) {
      app.wxAlert('联系人必须填写')
    } else if (app.util().isNull(param.address)) {
      app.wxAlert('联系地址必须填写')
    } else if (app.util().isNull(param.phone)) {
      app.wxAlert('联系电话必须填写')
    }else if (app.util().isNull(this.data.level_title)) {
			app.wxAlert('请选择工单紧急程度')
    }else if (app.util().isNull(param.question)) {
      app.wxAlert('必须输入故障描述')
    }else if (app.util().isNull(this.data.longitude) && app.util().isNull(this.data.latitude)) {
      app.wxAlert('位置选择未经过选择');
    } else {
			if(!app.util().isNull(this.data.sale_detail)) {
					param.sale_id				 = this.data.sale_detail.id
					param.product_name   = this.data.sale_detail.title
					param.product_model  = this.data.sale_detail.model
			}
			if(!app.util().isNull(this.data.product_detail)) {
				param.product_id     = this.data.product_detail.id
				param.product_name   = this.data.product_detail.title
				param.product_model  = this.data.product_detail.model
			}
			param.images  	= this.param.uploadList
			param.longitude = this.data.longitude
			param.latitude  = this.data.latitude
			param.level  		= this.data.level_title
			param.report_type = 0
			this.setData({disabled:true})
			setTimeout(()=>{this.setData({disabled:false})},2000)
      app.api().Post('api/v1.0/workstar/user/userCreate',param)    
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
  //获取地址
  getMapsAddress: function () {
		app.getMaps((rel) =>{
			this.setData({
				'guest_detail.address':rel.address,
				longitude:rel.longitude,
				latitude:rel.latitude
			})
		})
  },
	oversize: function () {
		app.wxAlert('文件太大(限6MB)')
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
	}
})