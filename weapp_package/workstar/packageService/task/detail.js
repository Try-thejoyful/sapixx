const app = getApp()
Page({
  data: {
		skeleton:true,
		active:0,
		disabled:false,
    minDate: new Date().getTime(),
    maxDate: new Date(2025, 10, 1).getTime(),
		currentDate: new Date().getTime(),
		items:{},
		itemsIndex:[],
		engineer:{},
		engineer_detail:{},
		fittings_detail:[],
		method: [],
		process:[],
		guest:{},
		sale:{},
		discount_price:0,
		price:0,
		is_solve:true,
		is_signature:false
	},
	param:{
		id:0,
		money:0,
		method_id:0,
		uploadList:'',
		sale_id:0,
  },
	//页面加载
  onLoad(e) {
		this.param.id = e.id
		app.getConfig((rel) => {
			this.setData({
				engineer:rel.engineer,
			})
		})
	},
	//页面显示
  onShow() {
		this.getDetail()
		//备件选择
		var fittings = wx.getStorageSync('fittings');
		if(!app.util().isNull(fittings)){
			wx.removeStorageSync('fittings');
			var fittings_detail = this.data.fittings_detail;
			fittings_detail.push(fittings)
			this.setData({
				fittings_detail:fittings_detail
			})
		}
		this.price();//价格计算
		//签名上传
		if(!app.util().isNull(this.data.signatrueTemp)){
			this.upSignature();
		}
	},
	//页面完成
	onReady(){
		this.setData({
			skeleton:false
		})
	},
  //分享
  onShareAppMessage() {
    return {
      title: this.data.data.product_name,
      path: 'packageUser/task/detail?id='+this.param.id
    }
	},
	//点击Tab
	actionTabs(e){
		this.setData({
			active:e.detail.index,
		})
		switch (e.detail.index) {
			case 1:
				this.getProcess();
				break;
			case 2:
				this.getSale();
				break;
			case 3:
				this.getGuest();
				break;
		}
	},
  getDetail() {
		//获取工单
    app.api().Get('api/v1.0/workstar/task/detail', {id: this.param.id},res => {
			var data = res.data;
			if(!app.util().isNull(res.data.images)){
				var images = new Array();
				for (let i in res.data.images) {
					images.push({url:res.data.images[i]})
				}
				data.images = images;
			}
			this.setData({
				data:data
			})
    })
    //服务项目
    app.api().Get('api/v1.0/workstar/index/items', rel => {
      if (rel.code == 200) {
        this.setData({
          items: rel.data
        })
      }
    })
    //服务方式
    app.api().Get('api/v1.0/workstar/index/method', rel => {
			if(rel.code == 200){
				this.setData({
					method: rel.data
				})
			}
    })
	},
	//获取产品
	getSale() {
    app.api().Get('api/v1.0/workstar/sale/find',{id:this.data.data.sale_id},rel => {
			if(rel.code == 200){
				this.setData({
					sale:rel.data
				})
			}
    })
	},
	//获取客户信息
	getGuest() {
    app.api().Get('api/v1.0/workstar/guest/find',{id:this.data.data.guest_id},rel => {
			if(rel.code == 200){
				this.setData({
					guest:rel.data
				})
			}
    })
	},	
	//获取进程
	getProcess() {
    app.api().Get('api/v1.0/workstar/task/process',{id:this.param.id},rel => {
			if(rel.code == 200){
				this.setData({
					process:rel.data
				})
			}
    })
	},
	//打印二维码
	print() {
		this.setData({disabled:true})
		wx.showLoading({title: '正在打印'})
		app.api().Post('api/v1.0/workstar/index/print', {code: this.data.data.code}, res => {
			wx.hideLoading()
			this.setData({
				disabled:false
			})
			app.wxAlert(res.message)
		})
	},
  //拨打电话
  onCall(e) {
    app.callPhone(e)
	},
	//打开位置
	openlocation(e) {
		const latitude = e.currentTarget.dataset.lat,longitude = e.currentTarget.dataset.lng;
		wx.chooseLocation({latitude,longitude})
	},
	/**
	 * ##############################
	 * 选择服务方式
	 */
	selectMethod(e) {
		let index = parseInt(e.detail.value)
		this.param.method_id = this.data.method[index].id;
		this.setData({
			method_title:this.data.method[index].title
		})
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
	//锁定按钮
	lockButton(){
		this.setData({
			disabled:true
		})
		setTimeout(() => {
			this.setData({
				disabled: false
			})
		},2000)
	},
	//预计完成时间
	serviceTimeShow() {
    this.setData({
      serviceTimeShow:!this.data.serviceTimeShow
    })
	},
	serviceTime(e) {
		this.serviceTimeShow();
		var time = e.detail.toString();
    this.setData({
      serviceTime:time.substr(0,10)
		})
	},
	//主动接单
	showGetTask() {
    this.setData({
      showGetTask: !this.data.showGetTask,
    })
  },
	getTask() {
    if (app.util().isNull(this.data.serviceTime)) {
			app.wxAlert('请选择预计服务时间')
    } else if (this.param.method_id == 0) {
			app.wxAlert('请选择请选择服务方式')
    } else {
			this.lockButton();
      app.api().Post('api/v1.0/workstar/task/getTask', {
        id: this.param.id,
        service_time: this.data.serviceTime,
        method_id: this.param.method_id
      },rel => {
				app.wxAlert(rel.message);
				this.getDetail();
				this.showGetTask();
      })
    }
	},
	//转移工单
	showTransfer() {
    this.setData({
      showTransfer: !this.data.showTransfer
    })
	},
	transferTask() {
		if (app.util().isNull(this.data.engineer_detail)) {
			app.wxAlert('请选择指定的工程师')
    }else if (app.util().isNull(this.data.level_title)) {
			app.wxAlert('请选择工单紧急程度')
    }else if (app.util().isNull(this.data.method_title)) {
			app.wxAlert('请选择服务方式')
    }else if (app.util().isNull(this.data.serviceTime)) {
			app.wxAlert('请选择预计服务时间')
    } else {
			this.lockButton();
      app.api().Post('api/v1.0/workstar/task/transferTask', {
        id: this.param.id,
        engineer_id: this.data.engineer_detail.id,
        level: this.data.level_title,
        service_time: this.data.serviceTime,
				method_id: this.param.method_id,
				reason: this.data.reason
      },rel => {
				app.wxAlert(rel.message);
				this.getDetail();
				this.showTransfer();
      })
    }
	},
	//取消工单
	showCancel() {
    this.setData({
      showCancel: !this.data.showCancel
    })
	},
	cancelTask() {
		if (app.util().isNull(this.data.reason)) {
			app.wxAlert('请输入取消工单的原因')
    }else {
			this.lockButton();
      app.api().Post('api/v1.0/workstar/task/cancelTask',{
        id: this.param.id,
				reason: this.data.reason
      },rel => {
				app.wxAlert(rel.message);
				this.getDetail();
				this.showCancel();
      })
    }
	},
	//工作签到
	clickSign() {
		app.wxLayer('确认已开始提供服务?',()=>{
			app.getLocation((res)=>{
				this.lockButton();
				app.api().Post('api/v1.0/workstar/task/clickSign',{id:this.param.id,longitude:res.longitude,latitude:res.latitude},rel => {
					app.wxAlert(rel.message);
					this.getDetail();
				})
			});
		})
	},
	//完成服务
	showFinish() {
    this.setData({
      showFinish: !this.data.showFinish
    })
	},
	finishTask(){
		var param = {};
		if (app.util().isNull(this.data.real_question)){
			app.wxAlert('真实问题必须填写');return;
		}
		if(this.data.is_solve){
			if (app.util().isNull(this.data.solution)){
				app.wxAlert('解决方案必须填写');return;
			}
			if (app.util().isNull(this.data.method_title)) {
				app.wxAlert('请选择服务方式');return;
			}
			if (app.util().isNull(this.data.itemsIndex)){
				app.wxAlert('请选择服务项目');return;
			}
			if(!app.util().isNull(this.data.engineer_detail)){
				param.coordination_id = this.data.engineer_detail.id
			}
			var items_ids = [],itemsIndex = this.data.itemsIndex;
			if (!app.util().isNull(itemsIndex)){
				var items = this.data.items;
				for (let i in itemsIndex) {
						items_ids.push(items[itemsIndex[i]].id)
				}
			}
			param.method_id = this.param.method_id;
			param.items_ids = JSON.stringify(items_ids);
			param.fitting 	= JSON.stringify(this.data.fittings_detail);
			param.images 	  = this.param.uploadList
			param.discount_price = this.data.discount_price;
		}else{
			if (app.util().isNull(this.data.solution)){
				app.wxAlert('未解决原因必须填写');return;
			}
		}
		param.id = this.param.id,
		param.is_solve = this.data.is_solve?0:1,
		param.real_question = this.data.real_question;
		param.solution = this.data.solution;
		app.api().Post('api/v1.0/workstar/task/finishTask',param,rel => {
			app.wxAlert(rel.message);
			this.getDetail();
			this.showFinish();
		})
	},
	//服务项目
	showItems(){
		this.setData({
			showItems:true
		})
		this.price();
	},
	closeItems(){
		this.setData({
			showItems:false
		})
		this.price();
	},
	selectItems(e) {
		var index = e.currentTarget.dataset.index;
		var itemsIndex = this.data.itemsIndex
		if (itemsIndex.indexOf(index) > -1) {
      itemsIndex.splice(itemsIndex.indexOf(index),1);
    } else {
      itemsIndex.push(index)
		}
		this.setData({
			itemsIndex:itemsIndex
		})
	},
	deleteItems(e) {
		var index = e.currentTarget.dataset.index;
		var itemsIndex = this.data.itemsIndex
		if (itemsIndex.indexOf(index) > -1) {
      itemsIndex.splice(itemsIndex.indexOf(index),1);
    }
		this.setData({
			itemsIndex:itemsIndex
		})
		this.price();
	},
	//备件使用
	selectSpare() {
		var fittings_detail = this.data.fittings_detail;
		if (app.util().isNull(fittings_detail)) {
			wx.navigateTo({
				url: '/packageIndex/selectFittings',
			})
		} else {
			var fittings = new Array();
			for(var i in fittings_detail){
				fittings.push(fittings_detail[i].id)
			}
			wx.navigateTo({
				url: '/packageIndex/selectFittings?fittings='+encodeURIComponent(JSON.stringify(fittings)),
			})
		}
	},
	deleteFittings(e) {
		var index = e.currentTarget.dataset.index
		var fittings_detail = this.data.fittings_detail;fittings_detail.splice(index,1)
		this.setData({
			fittings_detail:fittings_detail
		})
		this.price();
	},
	//备件数量变化价格
	stepperChange(e) {
		var num = e.detail,index = e.currentTarget.dataset.index;
		var fittings = this.data.fittings_detail
		fittings[index].num = num
		this.setData({
			fittings:fittings
		})
		this.price()
	},
	//计算折扣优惠
	getDiscount(e) {
		if(this.param.money < e.detail || e.detail < 0){
			wx.showToast({
				title: '优惠金超额',
				icon:'error'
			})
			this.setData({
				discount_price:this.param.money
			})
		}else{
			this.setData({
				discount_price:e.detail
			})
		}
		this.price()
	},
	blurDiscount(e) {
		if(app.util().isNull(this.data.discount_price)){
			this.setData({
				discount_price:0
			})
			this.price()
		}
	},
	//价格计算
	price(){
		var fittings = this.data.fittings_detail,fittings_price = 0;
		for (let i in fittings) {
			fittings_price = parseFloat(fittings_price) + app.util().accMul(fittings[i].price,fittings[i].num)
		}
		var items = this.data.items,itemsIndex = this.data.itemsIndex,items_price = 0
		for (let i in itemsIndex) {
			items_price = items_price+parseFloat(items[itemsIndex[i]].price)
		}
		this.param.money = fittings_price+items_price
		var price = this.param.money-this.data.discount_price;
		this.setData({
			price:price.toFixed(2)
		})
	},
	//进行支付
	clickShowPay(e){
		this.setData({
			clickShowPay:!this.data.clickShowPay
		})
	},
	clickDoPay(e){
		this.clickShowPay();
		var index = parseInt(e.detail.index)
		switch (index) {
			case 1:
				app.wxLayer('确认已通过其它渠道结算？',()=>{
					app.api().Post('api/v1.0/workstar/task/clickDoPay',{id:this.param.id,pay_type:2},rel => {
						app.wxAlert(rel.message);
						this.getDetail();
					})
				})
				break;
			case 2:
				app.wxLayer('确认你已代到自己帐号？',()=>{
					app.api().Post('api/v1.0/workstar/task/clickDoPay',{id:this.param.id,pay_type:3},rel => {
						app.wxAlert(rel.message);
						this.getDetail();
					})
				})
				break;
			default:
				wx.showLoading({title: '生成付款码...'})
				app.api().Post('apis/common/weapp/getqrCode',{
					page:'packageUser/dopay',
					scene:{
						id:this.param.id
					}
				}, rel => {
					wx.hideLoading()
					this.setData({
						wxcode:rel.url,
						showPay:true
					})
				})
				break;
		}
	},
	clickDoPayHide(e){
		this.setData({
			showPay:false
		})
	},
	//工单审核
	clickShopVerify(e){
		this.setData({
			clickShopVerify:!this.data.clickShopVerify
		})
	},
	clickVerify(e){
		this.clickShopVerify();
		var index = parseInt(e.detail.index)
		app.wxLayer('确认要修改工单的结算状态？',()=>{
			app.api().Post('api/v1.0/workstar/task/clickDoPay',{id:this.param.id,pay_type:4,keep:index},rel => {
				app.wxAlert(rel.message);
				this.getDetail();
			})
		})
	},
	//上传完成图片
  upSignature: function () {
    if(app.util().isNull(this.data.signatrueTemp)){
			app.wxAlert('签名失败')
		}else{
			app.api().Upload('apis/common/upload/index',this.data.signatrueTemp,rel => {     
				if (rel.code == 200) {
					this.setData({
						is_signature:true,
					});
					this.param.uploadList = rel.url;
				}
			});
		}
  },
	//问题是否解决
	onChangeSolve: function (e) {
		this.setData({
      is_solve:e.detail.value,
    });
	},
	oversize: function () {
		app.wxAlert('文件太大(限6MB)')
	}
})