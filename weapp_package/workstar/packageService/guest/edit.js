const app = getApp()
Page({
  /**
   * 页面的初始数据
   */
  data: {   
		skeleton:true,
		is_edit:false,
    user_detail:{},
		types_select:-1,
		types_actions: ['个人','单位','政府'],
		level_select: '',
		level_actions: ['初级客户','中级客户','高级客户','核心客户','战略客户'],
		item:{},
		sign_date:'',
    address:'',
    latitude: '',
		longitude: ''
	},
	//内部变量
	param:{
		guest_id:0,
	},
  //初次渲染
  onLoad(e) {
		this.param.guest_id = parseInt(app.util().isString(e.guest_id)?e.guest_id:0);
		if(this.param.guest_id > 0){
			this.getFind();
		}
	},
	//渲染完成
	onReady(){
		this.setData({
			skeleton:false
		})
	},
	//获取列表
	getFind(){
		app.api().Get('api/v1.0/workstar/guest/find',{id:this.param.guest_id},rel =>{
			if(rel.code == 200){
				this.setData({
					item:rel.data,
					types_select:rel.data.types,
					level_select:rel.data.level,
					sign_date:app.util().dateFormat(rel.data.sign_date,'Y-M-D'),
					user_detail:app.util().isNull(rel.data.user)?{}:rel.data.user,
					is_edit:true
				})
			}
		})
	},
  //表单提交
  formSubmit(e) {
    var param = e.detail.value;
		param.types = this.data.types_select;
		param.level = this.data.level_select;
		param.sign_date = this.data.sign_date;
		param.id = this.param.guest_id;
    if (app.util().isNull(param.title)) {
      app.wxAlert('请填写客户名称');
    }else if (app.util().isNull(param.liaison)) {
      app.wxAlert('请填写联系人');
    } else if (app.util().isNull(param.telphone)) {
      app.wxAlert('请填写联系电话');
    } else if (app.util().isNull(param.address)) {
			app.wxAlert('请填写地址');
		}	else if (app.util().isNull(param.longitude) && app.util().isNull(param.latitude)) {
			app.wxAlert('客户经纬度位置未选择');
    } else if (param.types < 0) {
      app.wxAlert('情选择客户性质');
    } else if (app.util().isNull(param.level)) {
      app.wxAlert('请填写客户级别');
    } else if (app.util().isNull(param.sign_date)) {
      app.wxAlert('请选择签约日期');
    }else {
			if(!app.util().isNull(this.data.user_detail)){
				param.uid = this.data.user_detail.id
			}
      app.api().Post('api/v1.0/workstar/guest/edit',param,rel => {
				app.wxAlert(rel.message,() =>{
					wx.navigateBack()
				})
      })
    }
	},
	//客户性质
  typesSelect(e) {
    this.setData({
      types_select:e.detail.value
    })
	},
	//客户级别
  levelSelect(e) {
    this.setData({
      level_select:this.data.level_actions[e.detail.value]
    })
  },
  //签约时间
  signSelect(e) {
    this.setData({
      sign_date: e.detail.value
    })
  },
  //地图定位
  map:function () {
		app.getMaps((rel) =>{
			this.setData({
				address:rel.address,
				longitude:rel.longitude,
				latitude:rel.latitude
			})
		})
  },
})