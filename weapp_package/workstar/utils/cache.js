var dtime = '_deadtime';
//设置缓存
function cachePut(k, v, t) {
  wx.setStorageSync(k,v)
  var seconds = parseInt(t);
  if (seconds > 0) {
    var timestamp = Date.parse(new Date());
    timestamp = timestamp / 1000 + seconds;
    wx.setStorageSync(k + dtime, timestamp + "")
  } else {
    wx.removeStorageSync(k + dtime)
  }
}
//获取缓存
function cacheGet(k) {
	var token_time = wx.getStorageSync(k + dtime);
	var deadtime = parseInt(token_time?token_time:0)
	if (deadtime && parseInt(deadtime) < Date.parse(new Date()) / 1000) {
		return false;
	}
	var res = wx.getStorageSync(k);
	return res?res:false;
}
//删除指定缓冲
function cacheRem(k) {
  wx.removeStorageSync(k);
  wx.removeStorageSync(k + dtime);
}
//清空所有缓存
function cacheClear() {
  wx.clearStorageSync();
}
module.exports = {cachePut: cachePut,cacheGet: cacheGet,cacheRem: cacheRem,cacheClear: cacheClear}