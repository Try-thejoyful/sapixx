const formatNumber = n => {
  n = n.toString()
  return n[1] ? n : '0' + n
}
/** 
 * 时间戳转化为年 月 日 时 分 秒 
 * number: 传入时间戳 
 * format：返回格式，支持自定义，但参数必须与formateArr里保持一致 
*/
const dateFormat = (number,format)=>{
  var number = number.toString().substr(0,10);
  var formateArr = ['Y', 'M', 'D', 'h', 'm', 's'];
  var returnArr = [];
  var date = new Date(number * 1000);
  returnArr.push(date.getFullYear());
  returnArr.push(formatNumber(date.getMonth()+1));
  returnArr.push(formatNumber(date.getDate()));
  returnArr.push(formatNumber(date.getHours()));
  returnArr.push(formatNumber(date.getMinutes()));
  returnArr.push(formatNumber(date.getSeconds()));
  for (var i in returnArr) {
      format = format.replace(formateArr[i], returnArr[i]);
  }
  return format;
}
//判断是否字符串
const isString = (value)=> {
  return value != null && value != undefined && value.constructor == String
}
//判断是否数组
const isArray = (value) => {
  return value != null && value != undefined && value.constructor == Array
}
//判断对象对象
const isObject = (value) => {
  return value != null && value != undefined && value.constructor == Object
}
//自动判断类型并判断类型是否为空
const isNull = (value) => {
		if((value == null || value == undefined) || (!value && typeof value == 'undefined')){
			return true
		}
		switch (value.constructor) {
			case String:
				if (value.trim().length) return false
				break;
			case Number:
				if (!isNaN(value)) return false
				break;
			case Array:
				if (value.length) return false
				break;
			case Object:
				if (Object.keys(value).length) return false
				break;
		}
		return true
}
//精确的乘法结果
const accMul = (arg1, arg2) => {
  var m = 0, s1 = arg1.toString(), s2 = arg2.toString();
  try { m += s1.split(".")[1].length } catch (e) { }
  try { m += s2.split(".")[1].length } catch (e) { }
  return Number(s1.replace(".", "")) * Number(s2.replace(".", "")) / Math.pow(10, m)
}
//统计长度和数量
const count = (obj) => {
  var objType = typeof obj;
  if (objType == "string") {
    return obj.length;
  } else if (objType == "object") {
    var objLen = 0;
    for (var i in obj) {
      objLen++;
    }
    return objLen;
  }
  return false;
}
//删除空数组
const clearArray = (array) => {
  for (var i = 0; i < array.length; i++) {
    if (array[i] == "" || typeof (array[i]) == "undefined") {
      array.splice(i, 1);
      i = i - 1;
    }
  }
  return array;
}
//get参数转换数组
const strToArray = (str) => {
  var arr = str.split('&');
  var newArray = new Object();
  for (let i in arr) {
    var kye = arr[i].split("=")[0]
    var value = arr[i].split("=")[1]
    newArray[kye] = value
  }
  return newArray;
}
//判断是否有某个值
const inArray = (arr, value) => {
  if (arr.indexOf && typeof (arr.indexOf) == 'function') {
    var index = arr.indexOf(value);
    if (index >= 0) {
      return true;
    }
  }
  return false;
}
//去除字符串左右两端的空格
const trim = (str) => {
  var str = str.toString();
  return str.replace(/(^\s*)|(\s*$)/g, "");
}
//随机数
module.exports = {
	dateFormat: dateFormat,
  isNull: isNull,
  isString: isString,
  isArray: isArray,
  isObject: isObject,
  count: count,
  accMul: accMul,
  clearArray: clearArray,
  strToArray: strToArray,
  inArray: inArray,
  trim: trim
}