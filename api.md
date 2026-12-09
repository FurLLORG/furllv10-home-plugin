# FurLL 官网首页配置插件 - API 文档

插件：`FurllHome` v1.3.0
说明：为 FurLLV10 官网首页提供首页样式、首屏文案与 Logo、首屏视频、轮播图、推荐产品、合作伙伴 Logo 的配置，内置账单月度统计与已安装扩展列表接口（原 `rtapi/` 独立接口已融合进本插件），并提供官方 `pc/default` 模板内容渲染接口供 FurLLV10 未适配页面的 iframe 嵌入。

## 通用约定

- 数据表前缀：`idcsmart_`（框架自动拼接，以下 URL 不含前缀）
- 认证：
  - 前台 `/console/v1/**`：`Authorization: Bearer <JWT>`。`home`、`default-cart-goods`、`default-product-detail`、`addons` 接口无需登录；`bill_monthly` 需登录（未登录返回 `{"status":401}`）。
  - 后台 `/admin/v1/**`：`Authorization: Bearer <JWT>`（后台 token，`localStorage.backJwt`），并校验后台权限。
- `hidden` 字段语义：`0` = 显示，`1` = 隐藏（所有资源一致）。
- 返回统一结构：`{"status":200,"msg":"请求成功","data":{...}}`；错误时 `status` 为 `400/401/404` 等，`msg` 为中文提示。
- 上限规则：轮播图、推荐产品「显示状态（hidden=0）」**最多 4 个**，首屏视频**最多 5 个**，超出返回 `{"status":400,"msg":"最多可显示..."}`；合作伙伴无数量限制。

---

## 一、前台接口 `/console/v1`（官网页面渲染）

### 1.1 首页配置

- URL：`GET /console/v1/furll_home/home`
- 认证：无需登录
- 说明：返回首页样式、首屏文案与 Logo、首屏视频、轮播图、推荐产品开关、推荐产品、合作伙伴 Logo。前端 `useFurllHome()` 调用，文案为空时回退内置静态数据。

请求示例：

```
GET /console/v1/furll_home/home
```

响应示例：

```json
{
  "status": 200,
  "msg": "请求成功",
  "data": {
    "nav_logo": "/plugins/addon/furll_home/upload/nav-logo.png",
    "hero_logo": "/plugins/addon/furll_home/upload/hero-logo.png",
    "hero_title": "上云，不必东拼西凑。",
    "hero_subtitle": "携手三大公有云，弹性计算、物理服务器、边缘加速一站配齐。按需付费，分钟级交付。",
    "products_title": "提供企业一站式产品与服务",
    "products_desc": "携手三大公有云，提供快速、稳定、安全的全方位需求服务，帮助企业获得高效的动能",
    "home_style": "2",
    "hero_videos": [
      {
        "id": 1,
        "label": "官网焕新",
        "title": "官网焕新 · 云上新体验",
        "subtitle": "产品目录、下单支付、自动开通、账单结算与服务支持统一打通；首页即是控制台的入口，让资源采购和后续管理始终在同一条链路上完成。",
        "video": "https://your-domain.com/plugins/addon/furll_home/template/admin/video/hero-1.webm",
        "url": "/cart/goodsList.htm",
        "button_text": "立即体验",
        "sub_url": "/#products",
        "sub_button_text": "查看详情",
        "create_time": 1786275400
      }
    ],
    "banners": [
      {
        "id": 1,
        "title": "高性能云服务器",
        "label": "高性能云",
        "description": "优质稳定网络，满血性能释放，高防不惧攻击",
        "image": "https://your-domain.com/plugins/addon/furll_home/template/admin/img/banners/banner-1.png",
        "url": "",
        "button_text": "立即购买",
        "sort": 0,
        "create_time": 1786275400
      }
    ],
    "recommend_enabled": "1",
    "recommends": [
      {
        "id": 1,
        "product_id": 0,
        "name": "海外加速白银版",
        "description": "网站类",
        "tag": "限时推荐",
        "price": "4.20",
        "unit": "/ 月",
        "url": "",
        "create_time": 1786275400
      }
    ],
    "partners": [
      {
        "id": 1,
        "name": "FurTech",
        "image": "https://your-domain.com/plugins/addon/furll_home/template/admin/img/partners/furll.png",
        "url": "",
        "wall": 1,
        "create_time": 1786275400
      }
    ]
  }
}
```

字段说明：
- `nav_logo`：顶栏 Logo 图片地址，空串表示前端回退站点 Logo。
- `hero_logo`：首屏 Logo 图片地址，空串表示前端回退站点 Logo。
- `hero_title`：首屏主标题，空串回退前端内置文案。
- `hero_subtitle`：首屏副标题，空串回退前端内置文案。
- `products_title`：产品区标题，空串回退前端内置文案。
- `products_desc`：产品区描述，空串回退前端内置文案。
- `home_style`：首页样式，`"1"` 经典首屏（含下方轮播图），`"2"` 视频 Hero（默认，首屏视频替换经典首屏与轮播图区块）。
- `hero_videos[]`：首屏视频列表（视频 Hero 使用）。`label` 左侧竖排菜单标签、`title` 标题、`subtitle` 副标题、`video` 背景视频、`url` 主按钮链接、`button_text` 主按钮文本、`sub_url` 次按钮链接、`sub_button_text` 次按钮文本。左侧菜单项与视频条目一一对应。
- `banners[]`：`title` 标题、`label` 导航标签、`description` 介绍、`image` 背景图、`url` 跳转链接、`button_text` 按钮文本、`sort` 排序。
- `recommend_enabled`：推荐产品开关，`"1"` 开启、`"0"` 关闭（字符串）。
- `recommends[]`：`name` 产品名称、`description` 介绍、`tag` 徽章、`price` 价格、`unit` 价格单位、`url` 跳转链接、`product_id` 关联商品 ID。
- `partners[]`：`name` 名称、`image` Logo、`url` 跳转链接、`wall` 滚动行（`1` 第一行 / `2` 第二行）。

> 说明：前台返回的列表中已剔除 `hidden`、`sort` 字段（仅在后台可见）。

---

### 1.2 账单月度统计

- URL：`POST /console/v1/furll_home/bill_monthly`
- 认证：需登录
- 说明：返回当前登录用户最近 12 个月已支付/未支付订单金额按月汇总（原 `rtapi/bill_monthly.php` 融合）。

请求示例：

```
POST /console/v1/furll_home/bill_monthly
Authorization: Bearer <JWT>
```

响应示例：

```json
{
  "status": 200,
  "msg": "请求成功",
  "data": {
    "client_id": 1,
    "months": [
      { "month": "2025-09", "paid": "0.00", "unpaid": "0.00" },
      { "month": "2025-10", "paid": "12.50", "unpaid": "0.00" },
      { "month": "2025-11", "paid": "0.00", "unpaid": "88.00" },
      { "month": "2025-12", "paid": "0.00", "unpaid": "0.00" },
      { "month": "2026-01", "paid": "0.00", "unpaid": "0.00" },
      { "month": "2026-02", "paid": "0.00", "unpaid": "0.00" },
      { "month": "2026-03", "paid": "0.00", "unpaid": "0.00" },
      { "month": "2026-04", "paid": "0.00", "unpaid": "0.00" },
      { "month": "2026-05", "paid": "0.00", "unpaid": "0.00" },
      { "month": "2026-06", "paid": "0.00", "unpaid": "0.00" },
      { "month": "2026-07", "paid": "0.00", "unpaid": "0.00" },
      { "month": "2026-08", "paid": "0.00", "unpaid": "0.00" }
    ]
  }
}
```

字段说明：
- `months[]`：`month` 年月（`YYYY-MM`，按时间倒序，当前月为最后一项）；`paid` 已支付金额；`unpaid` 未支付金额（均保留两位小数字符串）。
- 统计口径：已支付按 `pay_time` 归月、`status=Paid`；未支付按 `create_time` 归月、`status=Unpaid`。

未登录响应：

```json
{ "status": 401, "msg": "未登录或登录已过期" }
```

---

### 1.3 已安装扩展(addon)列表

- URL：`GET /console/v1/furll_home/addons`
- 认证：无需登录
- 说明：返回当前系统已启用（`status=1`、`module=addon`）的插件列表（原 `rtapi/addons.php` 融合）。

请求示例：

```
GET /console/v1/furll_home/addons
```

响应示例：

```json
{
  "status": 200,
  "msg": "请求成功",
  "data": {
    "client_id": 1,
    "addons": [
      { "id": 1, "name": "IdcsmartTicket", "title": "工单系统", "url": "" },
      { "id": 2, "name": "FurllHome", "title": "FurLL 官网首页配置", "url": "" }
    ],
    "count": 2
  }
}
```

字段说明：
- `addons[]`：`id` 插件 ID、`name` 插件英文名（唯一标识）、`title` 显示名称、`url` 跳转地址。

---

### 1.4 官方 default 模板内容渲染

- URL：`GET /console/v1/furll_home/default-cart-goods`、`GET /console/v1/furll_home/default-product-detail`
- 认证：无需登录
- 说明：返回官方 `pc/default` 模板的真实渲染结果，供 FurLLV10 未适配页面的 iframe 嵌入。
  - `default-cart-goods` 渲染 `cart/template/pc/default/goods_iframe.php`（官方自带的 iframe 壳：
    顶栏/侧栏 `v-show="false"`、`goods_iframe.css` 用 `.ifram-hiden` 隐藏模块自带购买按钮）
  - `default-product-detail` 渲染 `clientarea/template/pc/default/productdetail.php`（产品详情/管理页）
  - 商品页仅注入 `<style id="furll-default-content-shell">` 补滚动容器与动态 rem 基准，
    详情页注入同 id 的样式隐藏官方顶栏/侧栏；模块脚本、CSS、语言包来自官方 default 模板，
    与后台配置完全一致。
- **FurLLV10 未适配的产品选配 / 管理页面依赖本接口，插件必须安装；未安装时返回 404。**

请求示例：

```
GET /console/v1/furll_home/default-cart-goods?id=456&change=true&name=我的云主机
GET /console/v1/furll_home/default-product-detail?id=789
```

参数说明：
- `id`（必填）：`default-cart-goods` 为商品 ID（`productId`）；`default-product-detail` 为主机 ID（`hostId`）。
- `change`（可选，仅商品页）：是否编辑模式（官方 goods.htm?change=true）。
- `name`（可选，仅商品页）：商品名称（编辑模式显示用）。

响应：`Content-Type: text/html; charset=utf-8`，`Cache-Control: no-store`，`200` 返回完整 HTML
（含官方 `pc/default` 的 header/footer 壳与对应模块 Vue 脚本）；参数缺失返回 `400`。

---

## 二、后台接口 `/admin/v1`（配置管理）

统一前缀：`/admin/v1/furll_home/`，全部需后台 JWT + 权限认证。

通用校验参数：
- `sort`：整数 `>=0`，可选，默认 `0`
- `hidden`：`0` 显示 / `1` 隐藏，可选，默认 `0`

### 2.1 轮播图 Banner

#### 列表

- URL：`GET /admin/v1/furll_home/banner`
- 参数（Query）：`keywords` 标题关键字（可选）、`page`、`limit`、`sort`/`orderby`

请求示例：

```
GET /admin/v1/furll_home/banner?keywords=&page=1&limit=20
```

响应示例：

```json
{
  "status": 200,
  "msg": "请求成功",
  "data": {
    "list": [
      {
        "id": 1,
        "title": "高性能云服务器",
        "label": "高性能云",
        "description": "优质稳定网络，满血性能释放，高防不惧攻击",
        "image": "/plugins/addon/furll_home/template/admin/img/banners/banner-1.png",
        "url": "",
        "button_text": "立即购买",
        "sort": 0,
        "hidden": 0,
        "create_time": 1786275400
      }
    ],
    "count": 1
  }
}
```

#### 详情

- URL：`GET /admin/v1/furll_home/banner/:id`

响应示例：

```json
{
  "status": 200,
  "msg": "请求成功",
  "data": { "banner": { "id": 1, "title": "高性能云服务器", "hidden": 0 } }
}
```

#### 新增

- URL：`POST /admin/v1/furll_home/banner`
- 必填：`title`（≤200）
- 可选：`label`(≤100)、`description`(≤500)、`image`(≤500)、`url`(≤500)、`button_text`(≤100)、`sort`、`hidden`

请求示例（JSON Body）：

```json
{
  "title": "高性能云服务器",
  "label": "高性能云",
  "description": "优质稳定网络，满血性能释放，高防不惧攻击",
  "image": "/plugins/addon/furll_home/template/admin/img/banners/banner-1.png",
  "url": "",
  "button_text": "立即购买",
  "sort": 0,
  "hidden": 0
}
```

响应示例：

```json
{ "status": 200, "msg": "创建成功", "data": [] }
```

#### 修改

- URL：`PUT /admin/v1/furll_home/banner/:id`
- 必填：`id`、`title`；其余同「新增」

请求示例（JSON Body）：

```json
{ "id": 1, "title": "高性能云服务器", "hidden": 1 }
```

响应示例：

```json
{ "status": 200, "msg": "修改成功", "data": [] }
```

#### 删除

- URL：`DELETE /admin/v1/furll_home/banner/:id`

响应示例：

```json
{ "status": 200, "msg": "删除成功", "data": [] }
```

---

### 2.2 首屏视频 Hero Video

首页样式为视频 Hero 时使用。左侧竖排菜单项与视频条目一一对应，显示状态最多 5 个。

#### 列表

- URL：`GET /admin/v1/furll_home/hero`
- 参数（Query）：`keywords` 标题关键字（可选）、`page`、`limit`

响应示例：

```json
{
  "status": 200,
  "msg": "请求成功",
  "data": {
    "list": [
      {
        "id": 1,
        "label": "官网焕新",
        "title": "官网焕新 · 云上新体验",
        "subtitle": "产品目录、下单支付、自动开通、账单结算与服务支持统一打通；首页即是控制台的入口，让资源采购和后续管理始终在同一条链路上完成。",
        "video": "/plugins/addon/furll_home/template/admin/video/hero-1.webm",
        "url": "/cart/goodsList.htm",
        "button_text": "立即体验",
        "sub_url": "/#products",
        "sub_button_text": "查看详情",
        "sort": 0,
        "hidden": 0,
        "create_time": 1786275400
      }
    ],
    "count": 1
  }
}
```

#### 详情

- URL：`GET /admin/v1/furll_home/hero/:id`

响应示例：

```json
{
  "status": 200,
  "msg": "请求成功",
  "data": { "hero": { "id": 1, "label": "官网焕新", "title": "官网焕新 · 云上新体验", "hidden": 0 } }
}
```

#### 新增

- URL：`POST /admin/v1/furll_home/hero`
- 必填：`title`（≤200）
- 可选：`label`(≤100)、`subtitle`(≤500)、`video`(≤500)、`url`(≤500)、`button_text`(≤100)、`sub_url`(≤500)、`sub_button_text`(≤100)、`sort`、`hidden`

请求示例（JSON Body）：

```json
{
  "label": "官网焕新",
  "title": "官网焕新 · 云上新体验",
  "subtitle": "产品目录、下单支付、自动开通、账单结算与服务支持统一打通。",
  "video": "/plugins/addon/furll_home/template/admin/video/hero-1.webm",
  "url": "/cart/goodsList.htm",
  "button_text": "立即体验",
  "sub_url": "/#products",
  "sub_button_text": "查看详情",
  "sort": 0,
  "hidden": 0
}
```

响应示例：

```json
{ "status": 200, "msg": "创建成功", "data": [] }
```

#### 修改

- URL：`PUT /admin/v1/furll_home/hero/:id`
- 必填：`id`、`title`；其余同「新增」

响应示例：

```json
{ "status": 200, "msg": "修改成功", "data": [] }
```

#### 删除

- URL：`DELETE /admin/v1/furll_home/hero/:id`

响应示例：

```json
{ "status": 200, "msg": "删除成功", "data": [] }
```

#### 上传视频

- URL：`POST /admin/v1/furll_home/hero/upload`
- 表单字段：`file`（multipart/form-data）
- 限制：`mp4` / `webm` / `ogg`，最大 150M
- 说明：视频保存到系统本地上传目录 `public/upload/common/default/`，返回结构与系统上传接口一致，后台表单读取 `data.image_url` 写入 `video` 字段。

响应示例：

```json
{
  "status": 200,
  "msg": "请求成功",
  "data": {
    "save_name": "9f1c...^hero.webm",
    "image_url": "https://your-domain.com/upload/common/default/9f1c...^hero.webm"
  }
}
```

---

### 2.3 推荐产品 Recommend

#### 列表

- URL：`GET /admin/v1/furll_home/recommend`
- 参数（Query）：`keywords` 名称关键字（可选）、`page`、`limit`

响应示例：

```json
{
  "status": 200,
  "msg": "请求成功",
  "data": {
    "list": [
      {
        "id": 1,
        "product_id": 0,
        "name": "海外加速白银版",
        "description": "网站类",
        "tag": "限时推荐",
        "price": "4.20",
        "unit": "/ 月",
        "url": "",
        "sort": 0,
        "hidden": 0,
        "create_time": 1786275400
      }
    ],
    "count": 1
  }
}
```

#### 详情

- URL：`GET /admin/v1/furll_home/recommend/:id`

响应示例：

```json
{
  "status": 200,
  "msg": "请求成功",
  "data": { "recommend": { "id": 1, "name": "海外加速白银版", "hidden": 0 } }
}
```

#### 新增

- URL：`POST /admin/v1/furll_home/recommend`
- 必填：`name`（≤200）
- 可选：`product_id`(整数≥0)、`description`(≤500)、`tag`(≤100)、`price`(≤50)、`unit`(≤50)、`url`(≤500)、`sort`、`hidden`

请求示例（JSON Body）：

```json
{
  "product_id": 0,
  "name": "海外加速白银版",
  "description": "网站类",
  "tag": "限时推荐",
  "price": "4.20",
  "unit": "/ 月",
  "url": "",
  "sort": 0,
  "hidden": 0
}
```

响应示例：

```json
{ "status": 200, "msg": "创建成功", "data": [] }
```

#### 修改

- URL：`PUT /admin/v1/furll_home/recommend/:id`
- 必填：`id`、`name`；其余同「新增」

请求示例：

```json
{ "id": 1, "name": "海外加速白银版", "hidden": 1 }
```

响应示例：

```json
{ "status": 200, "msg": "修改成功", "data": [] }
```

#### 删除

- URL：`DELETE /admin/v1/furll_home/recommend/:id`

响应示例：

```json
{ "status": 200, "msg": "删除成功", "data": [] }
```

---

### 2.4 合作伙伴 Partner

#### 列表

- URL：`GET /admin/v1/furll_home/partner`
- 参数（Query）：`keywords` 名称关键字（可选）、`wall`(1/2，可选)、`page`、`limit`

响应示例：

```json
{
  "status": 200,
  "msg": "请求成功",
  "data": {
    "list": [
      {
        "id": 1,
        "name": "FurTech",
        "image": "/plugins/addon/furll_home/template/admin/img/partners/furll.png",
        "url": "",
        "wall": 1,
        "sort": 0,
        "hidden": 0,
        "create_time": 1786275400
      }
    ],
    "count": 1
  }
}
```

#### 详情

- URL：`GET /admin/v1/furll_home/partner/:id`

响应示例：

```json
{
  "status": 200,
  "msg": "请求成功",
  "data": { "partner": { "id": 1, "name": "FurTech", "wall": 1, "hidden": 0 } }
}
```

#### 新增

- URL：`POST /admin/v1/furll_home/partner`
- 必填：`name`（≤200）
- 可选：`image`(≤500)、`url`(≤500)、`wall`(`1`/`2`，默认 `1`)、`sort`、`hidden`

请求示例（JSON Body）：

```json
{
  "name": "FurTech",
  "image": "/plugins/addon/furll_home/template/admin/img/partners/furll.png",
  "url": "",
  "wall": 1,
  "sort": 0,
  "hidden": 0
}
```

响应示例：

```json
{ "status": 200, "msg": "创建成功", "data": [] }
```

#### 修改

- URL：`PUT /admin/v1/furll_home/partner/:id`
- 必填：`id`、`name`；其余同「新增」

请求示例：

```json
{ "id": 1, "name": "FurTech", "wall": 2, "hidden": 1 }
```

响应示例：

```json
{ "status": 200, "msg": "修改成功", "data": [] }
```

#### 删除

- URL：`DELETE /admin/v1/furll_home/partner/:id`

响应示例：

```json
{ "status": 200, "msg": "删除成功", "data": [] }
```

---

### 2.5 配置 Config

#### 查询配置

- URL：`GET /admin/v1/furll_home/config`

响应示例：

```json
{
  "status": 200,
  "msg": "请求成功",
  "data": {
    "config": {
      "home_style": "2",
      "recommend_enabled": "1",
      "nav_logo": "",
      "hero_logo": "",
      "hero_title": "上云，不必东拼西凑。",
      "hero_subtitle": "携手三大公有云，弹性计算、物理服务器、边缘加速一站配齐。按需付费，分钟级交付。",
      "products_title": "提供企业一站式产品与服务",
      "products_desc": "携手三大公有云，提供快速、稳定、安全的全方位需求服务，帮助企业获得高效的动能",
      "retain_data": "1"
    }
  }
}
```

#### 保存配置

- URL：`PUT /admin/v1/furll_home/config`
- 可选字段：
  - `home_style`（`1` 经典首屏 / `2` 视频 Hero，默认 `2`）
  - `recommend_enabled`（`0` 关闭 / `1` 开启）
  - `nav_logo` 顶栏 Logo 图片地址
  - `hero_logo` 首屏 Logo 图片地址
  - `hero_title` 首屏主标题
  - `hero_subtitle` 首屏副标题
  - `products_title` 产品区标题
  - `products_desc` 产品区描述
  - `retain_data` 卸载插件时是否保留数据（`1` 保留，默认；`0` 清空）

请求示例（JSON Body）：

```json
{
  "home_style": "2",
  "nav_logo": "/plugins/addon/furll_home/upload/nav-logo.png",
  "hero_logo": "/plugins/addon/furll_home/upload/hero-logo.png",
  "hero_title": "上云，不必东拼西凑。",
  "hero_subtitle": "携手三大公有云，弹性计算、物理服务器、边缘加速一站配齐。按需付费，分钟级交付。",
  "products_title": "提供企业一站式产品与服务",
  "products_desc": "携手三大公有云，提供快速、稳定、安全的全方位需求服务，帮助企业获得高效的动能",
  "retain_data": "1"
}
```

响应示例：

```json
{ "status": 200, "msg": "修改成功", "data": [] }
```

说明：文案字段留空时前台回退内置默认文案；`retain_data` 默认 `1`，此时卸载插件保留全部数据表，重新安装不会清空已配置内容（安装时自动 `CREATE TABLE IF NOT EXISTS`，仅在空表时写入默认数据）。设为 `0` 时卸载插件将删除全部数据表。

---

## 三、常见错误

| 场景 | 响应 |
|------|------|
| 未登录访问 `bill_monthly` | `{"status":401,"msg":"未登录或登录已过期"}` |
| 轮播图/推荐产品显示状态已达 4 个再新增或开启 | `{"status":400,"msg":"最多可显示4个轮播图/推荐产品，请先隐藏部分后再新增或开启"}` |
| 首屏视频显示状态已达 5 个再新增或开启 | `{"status":400,"msg":"最多可显示5个首屏视频，请先隐藏部分后再新增或开启"}` |
| 上传非 mp4/webm/ogg 或超过 150M 的视频 | `{"status":400,"msg":"仅支持 mp4、webm、ogg 格式的视频/视频大小不能超过150M"}` |
| 必填字段缺失（如 `title`/`name`） | `{"status":400,"msg":"标题不能为空/名称不能为空"}` |
| 记录不存在 | `{"status":400,"msg":"轮播图不存在/首屏视频不存在/推荐产品不存在/合作伙伴不存在"}` |
| 无后台权限 | `{"status":404,"msg":"无权访问"}` |

---

## 四、图片地址说明

- 默认轮播图与合作伙伴 Logo 存放在插件静态目录 `template/admin/img/banners/`、`template/admin/img/partners/` 下，数据库保存 `/plugins/addon/furll_home/template/admin/img/...` 形式的站内相对路径，插件安装即可访问，不依赖 FurLLV10 前端产物是否已部署。
- 前台 `home` 接口会把站内相对图片补全为当前域名的绝对地址（外部链接原样返回）；后台列表保持相对路径，由后台页面所在域名解析。
- 旧版本默认轮播图使用的 `/images/home/banners/banner-*.png` 会在插件升级时迁移到插件内置图片，读取时也会自动兜底，避免后台预览空白与 404。
- 默认首屏视频存放在插件静态目录 `template/admin/video/hero-1.webm`，默认数据保存 `/plugins/addon/furll_home/template/admin/video/hero-1.webm` 形式的站内相对路径，插件安装即可访问。
- 后台上传的图片由系统上传接口返回绝对地址，按原样保存和展示；首屏视频由插件专用上传接口保存到 `public/upload/common/default/` 并返回绝对地址。
