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
		lists:[],
		item:{}
  },
  param:{
		level:0,
    keyword:'',
		page: 0,
  },
  //页面初载
  onLoad: function (e) {
		this.setData({
			uid:app.globalData.uid
		})
    this.getList();
  },
  //加载完成
  onReady:function (event) {
    this.setData({
			skeleton: false
    });
  },
  //开始搜索
  onSearch(e) {
    this.param.page 	 = 0
    this.param.keyword = e.detail.keyword;
    this.setData({
      loading: true,
      lists:[],
    });
    this.getList()
	},
	//下拉刷新
	onPullDownRefresh: function () {
		wx.showNavigationBarLoading();
		setTimeout(function () {
			wx.hideNavigationBarLoading();
			wx.stopPullDownRefresh();
		}, 1500);
		this.setData({
			lists: []
		});
		this.param.page = 0
		this.getList();
	},
  //上拉加载
  onReachBottom: function () {
    this.setData({
      loading: true,
    });
    this.getList();
  },
  //工程师
  getList(){
		var parms = {
			page: this.param.page + 1,
			keyword:  this.param.keyword,
		}
		app.api().Get('api/v1.0/workstar/engineer/lists',parms,res =>{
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
	getEngineer(){
		app.api().Get('api/v1.0/workstar/engineer/find',{id:this.param.id},res =>{
			if (res.code == 200) {
				this.setData({
					item:res.data,
					level_title:res.data.leveltext,
					user_detail:res.data.user
					
				});
				this.param.level = res.data.level
			}
		})
	},
	//删除回复
	actEngineer(type){
		app.api().Get('api/v1.0/workstar/engineer/act',{id:this.param.id,type:type},res =>{
			if (res.code == 200) {
				this.setData({
					lists:[],
					onShowEdit:false,
				});
				this.param.page = 0
				this.getList()
			}
		})
	},
	//选择紧急程度
	selectLevel(e) {
		var level_title = '工程师'
		switch (parseInt(e.detail.value)) {
			case 1:
				this.param.level = 1;
				level_title = '派单员';
				break;
			case 2:
				this.param.level = 2;
				level_title = '审单员';
				break;
			case 3:
				this.param.level = 3;
				level_title = '管理员';
				break;
			default:
				this.param.level = 0;
				break;
		}
		this.setData({
			level_title:level_title
		})
	},
	//显示菜单
	onSelect(e) {
		switch (e.detail.index) {
			case 0:
				this.setData({show:false,onShowEdit:true})	
				this.getEngineer();
				break;
			case 1:
				this.onCloseAction()
				this.actEngineer(1);
				break;
			default:
				this.onCloseAction()
				this.actEngineer(0);
				break;
		}
	},
	onShowAction(e) {
    this.setData({
      show:true
		})
		this.param.id = e.currentTarget.dataset.id;
	},
	onCloseAction() {
    this.setData({
      show:false,
    })
	},
	//显示编辑器
	onShowEdit() {
		this.param.id = 0
    this.setData({
			onShowEdit:!this.data.onShowEdit,
			item:{},
			user_detail:{}
    })
	},
	onSaveEdit(e) {
		let param = e.detail.value;
    if (app.util().isNull(this.data.user_detail)) {
      app.wxAlert('请选择要绑定微信ID');
    }else if (app.util().isNull(param.title)) {
      app.wxAlert('请填写姓名');
    }else if (app.util().isNull(param.phone)) {
      app.wxAlert('请填写联系电话');
    }else if (app.util().isNull(param.occupation)) {
      app.wxAlert('请填写职位');
    }else if (app.util().isNull(param.about)) {
      app.wxAlert('请填写专业能力');
    }else if (app.util().isNull(this.data.level_title)) {
      app.wxAlert('请选择工程师等级');
    }else {
			param.uid = this.data.user_detail.id
			param.id = this.param.id
			param.level = this.param.level
      app.api().Post('api/v1.0/workstar/engineer/edit',param,rel => {
				app.wxAlert(rel.message,() =>{
					this.setData({
						lists: [],
						onShowEdit:false,
					});
					this.param.page = 0
					this.getList()
				})
      })
    }
	},
})