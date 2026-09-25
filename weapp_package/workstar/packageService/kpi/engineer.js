const app = getApp()
Page({
  //页面的初始数据
  data: {
		skeleton:true,
    laoding:false,
    mon_active:2,
    item:{},
  },
  param:{
		engineer_id:0
  },
  //监听页面加载
  onLoad: function (options) {
  	this.param.engineer_id = options.id
		this.monthAgo();
    this.getApi();
	},
	onReady(){
		this.setData({
			skeleton:false
		})
	},
  getApi(){
		this.setData({
			laoding:true
		})
		app.api().Get('api/v1.0/workstar/kpi/achievementsDetail',{
			time:this.data.date,
			id:this.param.engineer_id
		},res =>{
			if(res.code == 200){
				this.setData({
					item:res.data
				})
			}
			this.setData({
				loading: false,
			});
		})
  },
  //一个月前
  monthAgo(){
		var date = new Date(Date.parse(new Date()));
		var Y = date.getFullYear();
		var M = (date.getMonth() + 1 < 10 ? '0' + (date.getMonth() + 1) : date.getMonth() + 1);
		this.param.date = Y+'-'+M;
		this.setData({
			date:this.param.date
		});
	},
	//月份切换
  bindPickerChange(event){
    this.param.page = 0;
    this.setData({
			date:event.detail.value,
			list:[]
		});
    this.getApi();
  },
  //上下月切换
  mon_active(event){
    this.setData({
			mon_active:event.currentTarget.dataset.num
		})
    if(event.currentTarget.dataset.num == 1){
      var date = this.param.date.split('-'), mon=date[1]-1,year = date[0]
      if(mon <= 0){
				mon = 12;
				year = year-1
			}
      this.setData({
				date:year + '-' + mon
			})
    }else{
      this.setData({
				date:this.param.date
			})
    }
		this.param.page = 0;
		this.setData({
			list:[]
		});
    this.getApi();
	}
})