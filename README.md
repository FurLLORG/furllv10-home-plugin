# furllv10-home-plugin

FurLLV10的官网首页配置插件，后台维护首页样式、顶栏Logo、首屏文案与Logo、首屏视频、轮播图、推荐产品与合作伙伴Logo（Logo留空默认使用站点Logo），并提供会员中心首页统计与官方模板渲染接口。

## 环境

- 魔方业务系统V10（ThinkPHP 6.0.12LTS）
- PHP 7.2.5+，需ionCube与fileinfo扩展
- MySQL 5.6+

## 安装

把`furll_home`目录放到：

```
public/plugins/addon/furll_home/
```

后台插件管理安装「FurLL官网首页配置」，安装时自动建表并写入默认数据。后台页面为`/admin/plugin/furll_home/index.htm`。

## 数据表

| 表 | 说明 |
| --- | --- |
| `addon_furll_home_banner` | 轮播图 |
| `addon_furll_home_hero` | 首屏视频（视频 Hero） |
| `addon_furll_home_recommend` | 推荐产品 |
| `addon_furll_home_partner` | 合作伙伴Logo |
| `addon_furll_home_config` | 全局配置 |

## 接口

| 方法 | 路径 | 说明 |
| --- | --- | --- |
| GET | `/console/v1/furll_home/home` | 首页样式、首屏视频、轮播、推荐与合作伙伴 |
| GET | `/console/v1/furll_home/default-cart-goods` | 官方商品配置页内容（`goods_iframe.php`） |
| GET | `/console/v1/furll_home/default-product-detail` | 官方产品详情页内容 |
| POST | `/console/v1/furll_home/bill_monthly` | 最近12个月账单统计，需登录 |
| GET | `/console/v1/furll_home/addons` | 已启用插件列表 |

后台`/admin/v1/furll_home`提供首页样式、首屏文案与Logo、首屏视频、轮播图、推荐产品、合作伙伴的增删改查与配置修改。首屏视频支持 mp4/webm/ogg 上传，默认使用插件内置`template/admin/video/hero-1.webm`。完整请求响应见`api.md`。

## 说明

卸载插件默认保留全部数据表，重新安装不会清空已有配置；后台「首页内容 → 卸载保留数据」关闭后，卸载插件会删除全部相关数据表。FurLLV10未适配的产品选配与管理页面依赖`default-cart-goods`与`default-product-detail`接口。

## License

MIT，见`LICENSE`。
