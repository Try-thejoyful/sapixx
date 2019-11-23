# SAPI++应用说明

SAPI++应用是基于Thinkphp多应用模式开发、支持单独安装、删除、卸载。为了大家能快速接入自己的应用。我们没有使用相对难的应用开发接入方式。直接使用Thinkphp多应用模式。application下每单个目录都是一个独立应用。
所以应用必须基于SAPI++管理系统使用，官方网站下载 https://www.sapixx.com

### SAPI++应用安装目录

> application/应用目录
public/static/应用目录
public/static/应用目录/logo.png 应用Logo 80x80大小
public/static/应用目录/view.png 应用大图 400x288大小

### 初次安装

1、直接复制 app/应用目录/下 application和public 到SAPI++根目录，如果您的public目录修改了名称,你自行修改并复制进去即可。

> application
public

2、复制进去后登陆后台管理点击安装、应用即按照成功,安装后根据自己的要求配置应用参数。

### 升级方式

1、如果仅代码程序升级，请 app/应用目录/upgrade 下覆盖到对应的应用目录。
2、数据库升级，请把 app/应用目录/upgrade.sql文件复制到应用目录,后台执行升级。

### 注意事项

> 以上升级不支持跨版本升级、如果跨版本升级请找到相应版本一个一个的顺序升级,升级过程中如果出现问题可以到官方社区寻求帮助，我们有专业工程师在线解答。商业用户提供远程桌面、电话等协助升级。

