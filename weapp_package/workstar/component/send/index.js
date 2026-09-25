Component({
  properties: {
    icon: {
      type: String,
      value: 'scan'
    },
    name: {
      type:String,
      value: '服务台'
    }, 
     
    url: {
      type:String,
      value: '/packageService/index'
    },

    linkType: {
      type:String,
      value: 'navigateTo'
    } 
  },

  //锁屏
  methods: {
  
  }
})