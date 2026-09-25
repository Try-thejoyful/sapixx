Component({

	properties: {
    
    keyword: {
      type: String
		},
		
   	scan: {
      type: Boolean,
      value: false
		}, 
		   
    tip: {
      value:'请输入关键词',
      type: String
		},
    
   },

   //锁屏
   methods: {
     
    onSearch() {
      wx.vibrateShort({})
      this.triggerEvent('search',{keyword:this.data.keyword})
    },

    onInput() {
      this.triggerEvent('input',{keyword:this.data.keyword})
		},
		onScan() {
			wx.scanCode({
				onlyFromCamera: true,
				success (res) {
					if(res.errMsg == 'scanCode:ok'){
						wx.showToast({title:'扫码成功',mask:true})
						wx.navigateTo({
							url: '/'+res.path,
							fail:function(res) {
								wx.showToast({title:'扫码失败',icon:'error',mask:true})
							}
						})
					}else{
						wx.showToast({title:'扫码失败',icon:'error',mask:true})
					}
				},fail() {
					wx.showToast({title:'取消扫码',icon:'error',mask:true})
				}
			})
		}
  }
})