const app = getApp()

Page({

  /**
   * 页面的初始数据
   */
  data: {
    skeleton:true,
		loading: true,
		touchIndex:-1,
		type:true,
		uid:0,
    lists:[]
  },
  param:{
    keyword:'',
		page: 0,
  },
  //页面初载
  onLoad: function (e) {
		this.setData({
			type:app.util().isNull(e.type)?true:false,
			uid:app.globalData.uid
		})
    this.getEngineer();
  },
  //加载完成
  onReady:function (event) {
    this.setData({
			skeleton: false
    });
  },
  //选择工程师
  selectEngineers(e){
    var pages = getCurrentPages();
    var prevPage = pages[pages.length - 2];
		let index = e.currentTarget.dataset.index;
    prevPage.setData({
      engineer_detail: this.data.lists[index]
    })
    wx.navigateBack()
	},
  //开始搜索
  onSearch(e) {
    this.param.page 	 = 0
    this.param.keyword = e.detail.keyword;
    this.setData({
      loading: true,
      lists:[],
    });
    this.getEngineer()
  },
  //上拉加载
  onReachBottom: function () {
    this.setData({
      loading: true,
    });
    this.getEngineer();
  },
  //工程师
  getEngineer(){
		var parms = {
			page: this.param.page + 1,
			keyword:  this.param.keyword,
		}
		app.api().Get('api/v1.0/workstar/engineer/index',parms,res =>{
			if(res.code == 200){
				this.setData({
					lists:this.data.lists.concat(res.data),
				});
				this.param.page = parms.page
			}
			this.setData({
				loading: false,
			});
		})
	},
	touchstart(e){
		var index = e.currentTarget.dataset.index;
    this.setData({
      touchIndex:index
    })
	}
})