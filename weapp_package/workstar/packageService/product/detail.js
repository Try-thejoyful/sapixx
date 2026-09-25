
const app = getApp()

Page({

  /**
   * 页面的初始数据
   */
  data: {
    show:true,
    id:0,
    item:{}
  },
  //监听页面加载
  onLoad:function(options) {
		this.data.id = options.id
	},
	onShow:function(){
    this.getApi();
	},
  onReady:function(){
    this.setData({
      show:false,
    })
  },
  //获取列表
  getApi(){
    app.api().Get('api/v1.0/workstar/product/find',{id:this.data.id},res =>{
      if(res.code == 200){
        this.setData({
          item:res.data
        })
      }
    })
  }
})