const app = getApp()
Page({
  //页面的初始数据
  data: {
		skeleton:true,
    laoding:false,
    mon_active:2,
    keyword:'',
    list:[],
  },
  param:{
    page:0,
  },
  //监听页面加载
  onLoad(){
		this.monthAgo();
		this.getApi()
	},
	onReady(){
		this.setData({
			skeleton:false
		})
	},
  // 下拉刷新
  onPullDownRefresh: function () {
    wx.showNavigationBarLoading();
    setTimeout(function () {
      wx.hideNavigationBarLoading();
      wx.stopPullDownRefresh();
    }, 1500);
    this.setData({
      loading: true,
      list: []
    });
    this.param.page = 0
    this.getApi();
  },
  //底部加载更多
  onReachBottom: function () {
    this.setData({
      loading:true
    });
    this.getApi();
  },
  searchShow(){
    this.setData({
			searchShow:!this.data.searchShow
		})
  },
  getApi(){
		this.setData({
      loading:true,
    })
		var param = {
			time:this.data.date,
			page: this.param.page+1,
			keyword:this.data.keyword
		}
		app.api().Get('api/v1.0/workstar/kpi/achievements',param,res =>{
			if(res.code == 200){
				this.setData({
					list:this.data.list.concat(res.data)
				})
				this.param.page = param.page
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
	},
  //开始搜搜
  onSearch(e){
    this.param.page = 0
    this.setData({
      keyword:e.detail.keyword,
      list:[]
    })
    this.getApi();
  }
})