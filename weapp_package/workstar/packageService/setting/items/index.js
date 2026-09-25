const app = getApp()
Page({
  data: {
		show:false,
		sort:0,
		list:[]
	},
	param:{
		id:0,
		page:1
	},
	//监听页面加载
	onLoad() {
		this.getApi();
	},
	//监听页面初次渲染完成
	onReady() {
    this.setData({
      show:false,
    })
	},
	//下拉刷新
	onPullDownRefresh: function () {
		wx.showNavigationBarLoading();
		setTimeout(function () {
			wx.hideNavigationBarLoading();
			wx.stopPullDownRefresh();
		}, 1500);
		this.setData({
			list: []
		});
		this.param.page = 1
		this.getApi();
	},
	//底部加载更多
	onReachBottom: function () {
		this.getApi();
	},
	//获取列表
	getApi(){
		app.api().Get('api/v1.0/workstar/items/index',{page:this.param.page},res =>{
			if (res.code == 200) {
				var list = this.data.list;
				this.setData({
					list: list.concat(res.data),
				});
				this.param.page = this.param.page+1
			}
		})
	},
	//获取单个
	getFind(){
		app.api().Get('api/v1.0/workstar/items/find',{id:this.param.id},res =>{
			if (res.code == 200) {
				this.setData({
					title:res.data.title,
					price:res.data.price,
					sort:res.data.sort
				});
			}
		})
	},
	//删除回复
	actFind(type){
		app.api().Get('api/v1.0/workstar/items/act',{id:this.param.id,type:type},res =>{
			if (res.code == 200) {
				this.setData({
					list:[],
					onShowEdit:false,
				});
				this.param.page = 1
				this.getApi()
			}
		})
	},
	//显示菜单
	onSelect(e) {
		switch (e.detail.index) {
			case 0:
				this.setData({show:false,onShowEdit:true})	
				this.getFind();
				break;
			case 1:
				this.onCloseAction()
				this.actFind(1);
				break;
			default:
				this.onCloseAction()
				this.actFind(0);
				break;
		}
	},
	onShowAction(e) {
    this.setData({
      show:true,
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
    })
	},
	onSaveEdit() {
    if (app.util().isNull(this.data.title)) {
      app.wxAlert('请填写栏目排序');
    }else {
      app.api().Post('api/v1.0/workstar/items/edit',{
				id:this.param.id,
				title:this.data.title,
				price:this.data.price,
				sort:this.data.sort
			},rel => {
				app.wxAlert(rel.message,() =>{
					this.setData({
						list: [],
						title:'',
						onShowEdit:false,
						sort:0
					});
					this.param.page = 1
					this.getApi()
				})
      })
    }
	},
})