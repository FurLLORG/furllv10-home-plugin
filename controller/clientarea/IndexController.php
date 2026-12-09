<?php
namespace addon\furll_home\controller\clientarea;

use app\event\controller\PluginBaseController;
use addon\furll_home\model\FurllHomeBannerModel;
use addon\furll_home\model\FurllHomeHeroModel;
use addon\furll_home\model\FurllHomeRecommendModel;
use addon\furll_home\model\FurllHomePartnerModel;
use addon\furll_home\model\FurllHomeConfigModel;
use app\admin\model\PluginModel;
use think\facade\Db;
use think\facade\View;

/**
 * @title FurLL 官网首页配置(前台)
 * @desc FurLL 官网首页配置(前台)
 * @use addon\furll_home\controller\clientarea\IndexController
 */
class IndexController extends PluginBaseController
{
    /**
     * 官方 productdetail 模板内容区的隔离样式。
     *
     * iframe 保留官方页面与模块的真实 HTML/CSS/JS；仅隐藏已由 FurLLV10 提供的
     * 顶栏和侧栏，避免双重导航。组件仍挂载，官方 productdetail.js 的生命周期
     * 与依赖保持不变。
     */
    private function productDetailShellStyle(): string
    {
        return <<<'CSS'
<style id="furll-default-content-shell">
html, body { height: 100%; margin: 0; overflow: hidden; }
.product_detail, .product_detail > .el-container,
.product_detail > .el-container > .el-container { height: 100%; }
.product_detail > .el-container > .el-container > .el-main { height: 100%; margin: 0; padding: 0; border-radius: 0; }
/* Vue 挂载后 aside-menu/top-menu 分别替换为 .el-aside 与 .el-header。 */
.product_detail > .el-container > .el-aside,
.product_detail > .el-container > .el-container > div:first-child { display: none !important; }
.product_detail > .el-container > .el-container { margin-left: 0 !important; width: 100% !important; }
.product_detail .config-box { height: 100%; }
.product_detail .content { min-height: 100%; }
/* 游客态会剥离 aside-menu/top-menu（见 renderDefaultContent），product_detail 因此成为
   body 首个子元素，命中官方 common.css 的 .template:first-child{display:none}，整个内容区
   被隐藏、iframe 全白。这里显式恢复；登录态下不是首子元素，规则不生效。 */
.product_detail.template:first-child { display: block; }
</style>
CSS;
    }

    /**
     * 官方 iframe 壳在 FurLLV10 内的补充样式。
     *
     * 导航与购买按钮的隐藏已由官方壳自己完成（goods_iframe.php 用 v-show="false" 隐藏
     * aside-menu/top-menu，goods_iframe.css 用 .ifram-hiden 隐藏模块自带购买按钮），
     * 这里只补两点：
     * - goods_iframe.php 没有 el-main 滚动容器，配置区需要自己滚动；
     * - goods_iframe.css 把根字号锁死 100px（官方后台 iframe 场景），前台 iframe 宽度随
     *   窗口变化，需恢复 common.js 的动态 rem 基准，否则手机端模块样式按 PC 基准计算而失效。
     */
    private function iframeShellStyle(): string
    {
        return <<<'CSS'
<style id="furll-default-content-shell">
html, body { height: 100%; margin: 0; overflow: hidden; }
.goods, .goods > .el-container, .goods > .el-container > .el-container { height: 100%; }
.goods .config-box { height: 100%; overflow-x: hidden; overflow-y: auto; }
.goods .content { min-height: 100%; }
html { font-size: calc(100vw / 19.2) !important; }
@media (max-width: 750px) { html { font-size: calc(100vw / 7.5) !important; } }
</style>
CSS;
    }

    /**
     * @title 官方默认商品配置内容
     * @desc 返回官方 pc/default goods_iframe.php 的实际渲染结果，供 FurLLV10 iframe 嵌入
     * @url /console/v1/furll_home/default-cart-goods
     * @method GET
     */
    public function defaultCartGoods()
    {
        return $this->renderDefaultContent('goods_iframe', true);
    }

    /**
     * @title 官方默认产品详情内容
     * @desc 返回官方 pc/default productdetail.php 的实际渲染结果，移除重复导航供 FurLLV10 iframe 嵌入
     * @url /console/v1/furll_home/default-product-detail
     * @method GET
     */
    public function defaultProductDetail()
    {
        return $this->renderDefaultContent('productdetail', false);
    }

    /** 渲染官方 pc/default 的完整模板（header + 页面 + footer）。 */
    private function renderDefaultContent(string $page, bool $isCart)
    {
        $defaultTheme = 'pc/default';
        $data = [
            'title'                    => '',
            'description'              => '',
            'template_catalog'         => 'clientarea',
            'themes'                   => $defaultTheme,
            'public_themes'            => $defaultTheme,
            'clientarea_theme_color'   => 'default',
            'system_version'           => configuration('system_version'),
            // 官方 header.php 需要该变量输出 window.__NO_LOGIN_PAGES__，
            // 与系统 ViewClientController 一致，用免登录页面逻辑生成。
            'home_no_login_pages_json' => class_exists(\app\common\logic\ClientareaGuestPageLogic::class)
                ? (new \app\common\logic\ClientareaGuestPageLogic())->templateJson()
                : '[]',
        ];

        $PluginModel = new PluginModel();
        $addons = $PluginModel->plugins('addon');
        $data['addons'] = $addons['list'];
        $data = assign_clientarea_lang_config($data);

        if ($isCart) {
            $cartTheme = 'pc/default';
            // 购物车页面模板与 header/footer 共用一套变量，额外补 cart 目录键
            $pageData = $data + [
                'template_catalog_cart' => 'cart',
                'themes_cart'           => $cartTheme,
            ];
            View::config([
                'view_path' => '../public/cart/template/' . $cartTheme . '/',
            ]);
        } else {
            $pageData = $data;
            View::config([
                'view_path' => '../public/clientarea/template/' . $defaultTheme . '/',
            ]);
        }

        // 两个官方页面结构不同：
        // - goods_iframe.php 是内容片段，自身没有 header/footer，需要壳包裹；
        // - productdetail.php 是完整页面，自带 {include file="header"} 与 {include file="footer"}，
        //   再包裹一次会输出两份 <!DOCTYPE html><html><head>，Vue/Element 及各组件脚本被加载两遍，
        //   控制台报 Identifier 'url' / 'asideMenu' has already been declared，body 结构也随之错乱。
        if ($isCart) {
            $content = View::fetch(
                IDCSMART_ROOT . 'public/clientarea/template/' . $defaultTheme . '/header.php',
                $data
            ) . View::fetch('/' . $page, $pageData) . View::fetch(
                IDCSMART_ROOT . 'public/clientarea/template/' . $defaultTheme . '/footer.php',
                $data
            );
        } else {
            $content = View::fetch('/' . $page, $pageData);
        }

        // 游客态剥离顶栏/侧栏组件：其 created() 钩子会请求需登录接口 /index，
        // 返回 401 后官方 utils/request.js 会把 iframe 重定向到登录页（iframe 地址
        // default-cart-goods / default-product-detail 不在其 noNeedJwtUrlArr 免登录白名单内），
        // 导致内容区嵌入登录页。剥离后 Vue 不再挂载这两个组件，也不会触发需登录请求，
        // 游客可正常浏览配置表单。
        if (empty(get_client_id())) {
            $content = preg_replace(
                '#<(/)?(?:aside-menu|top-menu)(?:\s[^>]*)?>#i',
                '',
                $content
            );
        }

        $style = $isCart ? $this->iframeShellStyle() : $this->productDetailShellStyle();

        return response(str_replace('</head>', $style . '</head>', $content), 200, [
            'Content-Type'  => 'text/html; charset=utf-8',
            'Cache-Control' => 'no-store',
        ]);
    }

    /**
     * @title 官网首页配置
     * @desc 返回 FurLLV10 官网首页渲染所需的首页样式、首屏视频、轮播图、推荐产品、合作伙伴 Logo 配置
     * @url /console/v1/furll_home/home
     * @method GET
     * @return array banners - desc:轮播图列表
     * @return int banners[].id - desc:轮播图ID
     * @return string banners[].title - desc:标题
     * @return string banners[].label - desc:导航标签
     * @return string banners[].description - desc:介绍
     * @return string banners[].image - desc:背景图
     * @return string banners[].url - desc:跳转链接
     * @return string banners[].button_text - desc:按钮文本
     * @return string home_style - desc:首页样式 1经典首屏2视频Hero
     * @return array hero_videos - desc:首屏视频列表
     * @return int hero_videos[].id - desc:首屏视频ID
     * @return string hero_videos[].label - desc:左侧菜单标签
     * @return string hero_videos[].title - desc:标题
     * @return string hero_videos[].subtitle - desc:副标题
     * @return string hero_videos[].video - desc:背景视频
     * @return string hero_videos[].url - desc:主按钮链接
     * @return string hero_videos[].button_text - desc:主按钮文本
     * @return string hero_videos[].sub_url - desc:次按钮链接
     * @return string hero_videos[].sub_button_text - desc:次按钮文本
     * @return string recommend_enabled - desc:推荐产品开关 0关闭1开启
     * @return string nav_logo - desc:顶栏Logo图片地址
     * @return string hero_logo - desc:首屏Logo图片地址
     * @return string hero_title - desc:首屏标题
     * @return string hero_subtitle - desc:首屏副标题
     * @return string products_title - desc:产品区标题
     * @return string products_desc - desc:产品区描述
     * @return array recommends - desc:推荐产品列表
     * @return int recommends[].id - desc:推荐产品ID
     * @return int recommends[].product_id - desc:商品ID
     * @return string recommends[].name - desc:产品名称
     * @return string recommends[].description - desc:介绍
     * @return string recommends[].tag - desc:徽章
     * @return string recommends[].price - desc:价格
     * @return string recommends[].unit - desc:价格单位
     * @return string recommends[].url - desc:跳转链接
     * @return array partners - desc:合作伙伴Logo列表
     * @return int partners[].id - desc:合作伙伴ID
     * @return string partners[].name - desc:名称
     * @return string partners[].image - desc:Logo
     * @return string partners[].url - desc:跳转链接
     * @return int partners[].wall - desc:滚动行1/2
     */
    public function home()
    {
        $FurllHomeBannerModel = new FurllHomeBannerModel();
        $FurllHomeHeroModel = new FurllHomeHeroModel();
        $FurllHomeRecommendModel = new FurllHomeRecommendModel();
        $FurllHomePartnerModel = new FurllHomePartnerModel();
        $FurllHomeConfigModel = new FurllHomeConfigModel();

        $param = ['page' => 1, 'limit' => 1000];

        $banners = $FurllHomeBannerModel->furllHomeBannerList($param, 'home');
        $heroVideos = $FurllHomeHeroModel->furllHomeHeroList($param, 'home');
        $recommends = $FurllHomeRecommendModel->furllHomeRecommendList($param, 'home');
        $partners = $FurllHomePartnerModel->furllHomePartnerList($param, 'home');
        $recommendEnabled = $FurllHomeConfigModel->getConfigValue('recommend_enabled', '1');

        // 图片/视频统一返回绝对地址：官网前端可能在独立域名下运行，站内相对路径会落到错误域名导致 404
        foreach ($banners['list'] as $key => $value) {
            $banners['list'][$key]['image'] = $this->absoluteImageUrl($value['image'] ?? '');
        }
        foreach ($heroVideos['list'] as $key => $value) {
            $heroVideos['list'][$key]['video'] = $this->absoluteImageUrl($value['video'] ?? '');
        }
        foreach ($partners['list'] as $key => $value) {
            $partners['list'][$key]['image'] = $this->absoluteImageUrl($value['image'] ?? '');
        }

        $result = [
            'status' => 200,
            'msg' => lang_plugins('success_message'),
            'data' => [
                'home_style'        => (string)$FurllHomeConfigModel->getConfigValue('home_style', '2'),
                'hero_videos'       => $heroVideos['list'],
                'banners'           => $banners['list'],
                'recommend_enabled' => (string)$recommendEnabled,
                'recommends'        => $recommends['list'],
                'partners'          => $partners['list'],
                // 顶栏与首屏 Logo（后台独立配置，空值回退站点 Logo）
                'nav_logo'          => $this->absoluteImageUrl($FurllHomeConfigModel->getConfigValue('nav_logo', '')),
                // 首屏与产品区文案（后台可配置，空值由官网前端回退默认文案）
                'hero_logo'         => $this->absoluteImageUrl($FurllHomeConfigModel->getConfigValue('hero_logo', '')),
                'hero_title'        => (string)$FurllHomeConfigModel->getConfigValue('hero_title', '上云，不必东拼西凑。'),
                'hero_subtitle'     => (string)$FurllHomeConfigModel->getConfigValue('hero_subtitle', '携手三大公有云，弹性计算、物理服务器、边缘加速一站配齐。按需付费，分钟级交付。'),
                'products_title'    => (string)$FurllHomeConfigModel->getConfigValue('products_title', '提供企业一站式产品与服务'),
                'products_desc'     => (string)$FurllHomeConfigModel->getConfigValue('products_desc', '携手三大公有云，提供快速、稳定、安全的全方位需求服务，帮助企业获得高效的动能'),
            ]
        ];
        return json($result);
    }

    /**
     * 站内相对图片补全为当前请求域名的绝对地址。
     * 外部链接、协议相对地址（//cdn...）与空值原样返回。
     */
    private function absoluteImageUrl($url)
    {
        $url = trim((string)$url);
        if ($url === '' || substr($url, 0, 1) !== '/' || substr($url, 0, 2) === '//') {
            return $url;
        }
        return request()->domain() . $url;
    }

    /**
     * @title 账单月度统计
     * @desc 最近12个月已支付/未支付订单金额按月汇总（原 rtapi/bill_monthly.php 融合）
     * @url /console/v1/furll_home/bill_monthly
     * @method POST
     * @return array months - desc:最近12个月统计(month/paid/unpaid)
     */
    public function billMonthly()
    {
        $clientId = get_client_id();
        if (empty($clientId)){
            return json(['status' => 401, 'msg' => lang_plugins('not_logged_in')]);
        }

        $startTimestamp = strtotime(date('Y-m-01 00:00:00', strtotime('-12 months')));

        // 已支付：按 pay_time 分组
        // 不能用 column('total_amount', 'month')：column() 会丢弃 field() 定义的别名，
        // 改写为 SELECT `month`,`total_amount`，MySQL报Unknown column导致接口500。
        $paid = array_column(
            Db::name('order')
                ->field("DATE_FORMAT(FROM_UNIXTIME(pay_time), '%Y-%m') AS month, SUM(amount) AS total_amount")
                ->where('client_id', $clientId)
                ->where('status', 'Paid')
                ->where('pay_time', '>=', $startTimestamp)
                ->group('month')
                ->select()
                ->toArray(),
            'total_amount',
            'month'
        );

        // 未支付：按 create_time 分组
        $unpaid = array_column(
            Db::name('order')
                ->field("DATE_FORMAT(FROM_UNIXTIME(create_time), '%Y-%m') AS month, SUM(amount) AS total_amount")
                ->where('client_id', $clientId)
                ->where('status', 'Unpaid')
                ->where('create_time', '>=', $startTimestamp)
                ->group('month')
                ->select()
                ->toArray(),
            'total_amount',
            'month'
        );

        // 构建完整12个月数据
        $result = [];
        for ($i = 11; $i >= 0; $i--) {
            $monthKey = date('Y-m', strtotime("-{$i} months"));
            $result[] = [
                'month'  => $monthKey,
                'paid'   => number_format((float)($paid[$monthKey] ?? 0), 2, '.', ''),
                'unpaid' => number_format((float)($unpaid[$monthKey] ?? 0), 2, '.', ''),
            ];
        }

        return json([
            'status' => 200,
            'msg'    => lang_plugins('success_message'),
            'data'   => [
                'client_id' => $clientId,
                'months'    => $result,
            ],
        ]);
    }

    /**
     * @title 已安装扩展(addon)列表
     * @desc 返回已启用 addon 插件列表（原 rtapi/addons.php 融合）
     * @url /console/v1/furll_home/addons
     * @method GET
     * @return array addons - desc:已启用插件(id/name/title/url)
     */
    public function addons()
    {
        $clientId = get_client_id();

        $list = Db::name('plugin')
            ->field('id,name,title,url')
            ->where('module', 'addon')
            ->where('status', 1)
            ->orderRaw('`order` ASC, `id` ASC')
            ->select()
            ->toArray();

        return json([
            'status' => 200,
            'msg'    => lang_plugins('success_message'),
            'data'   => [
                'client_id' => $clientId,
                'addons'    => $list,
                'count'     => count($list),
            ],
        ]);
    }
}
