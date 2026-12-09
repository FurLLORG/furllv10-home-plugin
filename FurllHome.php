<?php
namespace addon\furll_home;

use app\common\lib\Plugin;
use think\facade\Db;

require_once __DIR__ . '/common.php';

/**
 * FurLL 官网首页配置
 * @desc 配置 FurLLV10 官网首页首屏文案与 Logo、轮播图、推荐产品、合作伙伴 Logo
 * @copyright Copyright (c) 2026 FurLLCN (官网 furll.cn)
 */
class FurllHome extends Plugin
{
    # 插件基本信息
    public $info = array(
        'name'        => 'FurllHome', //插件英文名,作为插件唯一标识
        'title'       => 'FurLL 官网首页配置',
        'description' => '配置 FurLLV10 官网首页：首页样式、首屏文案与 Logo、首屏视频、轮播图、推荐产品、合作伙伴 Logo',
        'author'      => 'FurLLCN',  //开发者
        'version'     => '1.3.0',      // 版本号
    );

    /**
     * 默认配置项。
     * 安装与升级都只补齐缺失项，不覆盖后台已保存的值。
     */
    private function configDefaults()
    {
        return [
            // 首页样式：1 经典首屏 2 视频 Hero（默认）
            'home_style'        => '2',
            // 推荐产品开关
            'recommend_enabled' => '1',
            // Logo：顶栏与首屏独立配置，留空均回退站点 Logo
            'nav_logo'          => '',
            'hero_logo'         => '',
            // 首屏（Hero）
            'hero_title'        => '上云，不必东拼西凑。',
            'hero_subtitle'     => '携手三大公有云，弹性计算、物理服务器、边缘加速一站配齐。按需付费，分钟级交付。',
            // 产品区
            'products_title'    => '提供企业一站式产品与服务',
            'products_desc'     => '携手三大公有云，提供快速、稳定、安全的全方位需求服务，帮助企业获得高效的动能',
            // 卸载插件时是否保留数据：1 保留（默认）0 清空
            'retain_data'       => '1',
        ];
    }

    /** 写入缺失的配置项 */
    private function fillMissingConfigs()
    {
        $now = time();
        $exists = Db::name('addon_furll_home_config')->column('name');
        $rows = [];
        foreach ($this->configDefaults() as $name => $value) {
            if (!in_array($name, $exists, true)) {
                $rows[] = [
                    'name'        => $name,
                    'value'       => $value,
                    'create_time' => $now,
                    'update_time' => $now,
                ];
            }
        }
        if ($rows) {
            Db::name('addon_furll_home_config')->insertAll($rows);
        }
        return count($rows);
    }

    /**
     * 默认轮播图图片路径。
     * 图片放在插件自身静态目录，后台和前台都通过同一地址访问，不依赖 FurLLV10
     * 前端 public/images 是否已经部署，避免后台预览空白、图片 404。
     */
    private function bannerImagePath($index)
    {
        return '/plugins/addon/furll_home/template/admin/img/banners/banner-' . (int)$index . '.png';
    }

    /** 默认轮播图数据（与 FurLLV10 首页内置 BANNERS 保持一致）。 */
    private function bannerDefaults()
    {
        return [
            ['title' => '高性能云服务器', 'label' => '高性能云', 'description' => '优质稳定网络，满血性能释放，高防不惧攻击', 'image' => $this->bannerImagePath(1), 'url' => '', 'button_text' => '立即购买', 'sort' => 0],
            ['title' => '锐驰带宽 轻装上阵', 'label' => '锐驰带宽', 'description' => '提供高性价比的大带宽云服务器解决方案', 'image' => $this->bannerImagePath(2), 'url' => '', 'button_text' => '立即购买', 'sort' => 1],
            ['title' => 'FurLL 易上云', 'label' => '易上云', 'description' => '简单易上手 高性价比的香港云服务器方案', 'image' => $this->bannerImagePath(3), 'url' => '', 'button_text' => '快速上云', 'sort' => 2],
            ['title' => 'AI 智防引擎', 'label' => '智防引擎', 'description' => '提供完善高性价比的安全边缘分发服务', 'image' => $this->bannerImagePath(4), 'url' => '', 'button_text' => '立即体验', 'sort' => 3],
        ];
    }

    /** 默认首屏视频路径：视频放在插件自身静态目录，安装即可访问。 */
    private function heroVideoPath()
    {
        return '/plugins/addon/furll_home/template/admin/video/hero-1.webm';
    }

    /** 默认首屏视频数据（左侧菜单随条目生成，最多显示 5 条）。 */
    private function heroDefaults()
    {
        $video = $this->heroVideoPath();
        $button = ['url' => '/cart/goodsList.htm', 'button_text' => '立即体验', 'sub_url' => '/#products', 'sub_button_text' => '查看详情'];

        return [
            [
                'label'    => '官网焕新',
                'title'    => '官网焕新 · 云上新体验',
                'subtitle' => '产品目录、下单支付、自动开通、账单结算与服务支持统一打通；首页即是控制台的入口，让资源采购和后续管理始终在同一条链路上完成。',
                'video'    => $video,
                'sort'     => 0,
            ] + $button,
            [
                'label'    => '全球互联',
                'title'    => '全球互联 · 加速无边界',
                'subtitle' => '全球节点就近接入，智能调度与边缘加速协同，让每一次访问都更快、更稳。',
                'video'    => $video,
                'sort'     => 1,
            ] + $button,
            [
                'label'    => '安全防护',
                'title'    => '安全防护 · 稳如磐石',
                'subtitle' => '高防清洗、WAF 与全链路监控联动，为业务构建从网络到应用的多层安全防线。',
                'video'    => $video,
                'sort'     => 2,
            ] + $button,
            [
                'label'    => '实惠专区',
                'title'    => '实惠专区 · 高性价比',
                'subtitle' => '精选轻量与特惠套餐，按需付费、弹性扩容，把每一分预算都花在刀刃上。',
                'video'    => $video,
                'sort'     => 3,
            ] + $button,
            [
                'label'    => '企业客服',
                'title'    => '企业客服 · 专人响应',
                'subtitle' => '资深工程师与客户成功团队 7×24 小时在线，为关键业务保驾护航。',
                'video'    => $video,
                'sort'     => 4,
            ] + $button,
        ];
    }

    /** 首屏视频表：安装与升级共用，IF NOT EXISTS 保证保留数据后重装不清空。 */
    private function createHeroTable()
    {
        Db::execute("CREATE TABLE IF NOT EXISTS `idcsmart_addon_furll_home_hero` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT COMMENT '首屏视频ID',
  `label` varchar(100) NOT NULL DEFAULT '' COMMENT '左侧菜单标签',
  `title` varchar(200) NOT NULL DEFAULT '' COMMENT '标题',
  `subtitle` varchar(500) NOT NULL DEFAULT '' COMMENT '副标题',
  `video` varchar(500) NOT NULL DEFAULT '' COMMENT '背景视频',
  `url` varchar(500) NOT NULL DEFAULT '' COMMENT '主按钮链接',
  `button_text` varchar(100) NOT NULL DEFAULT '' COMMENT '主按钮文本',
  `sub_url` varchar(500) NOT NULL DEFAULT '' COMMENT '次按钮链接',
  `sub_button_text` varchar(100) NOT NULL DEFAULT '' COMMENT '次按钮文本',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `hidden` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0:显示1:隐藏',
  `admin_id` int(11) NOT NULL DEFAULT '0' COMMENT '最后操作人',
  `create_time` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `update_time` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `sort` (`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='官网首页首屏视频'");
    }

    /** 空表时写入默认首屏视频，已有数据一律保留。 */
    private function seedDefaultHeroes()
    {
        if (Db::name('addon_furll_home_hero')->count() > 0) {
            return;
        }

        $now = time();
        $heroes = $this->heroDefaults();
        foreach ($heroes as $key => $value) {
            $heroes[$key]['hidden'] = 0;
            $heroes[$key]['admin_id'] = 0;
            $heroes[$key]['create_time'] = $now;
            $heroes[$key]['update_time'] = $now;
        }
        Db::name('addon_furll_home_hero')->insertAll($heroes);
    }

    /** 空表时写入默认轮播图，已有数据一律保留。 */
    private function seedDefaultBanners()
    {
        if (Db::name('addon_furll_home_banner')->count() > 0) {
            return;
        }

        $now = time();
        $banners = $this->bannerDefaults();
        foreach ($banners as $key => $value) {
            $banners[$key]['hidden'] = 0;
            $banners[$key]['admin_id'] = 0;
            $banners[$key]['create_time'] = $now;
            $banners[$key]['update_time'] = $now;
        }
        Db::name('addon_furll_home_banner')->insertAll($banners);
    }

    /**
     * 把旧版本默认轮播图的前端路径迁移到插件内置图片。
     * 旧路径 /images/home/banners/banner-N.png 只存在于 FurLLV10 前端产物中，
     * 后台插件页与尚未部署前端资源的环境会 404。
     */
    private function migrateDefaultBannerImages()
    {
        $now = time();
        for ($i = 1; $i <= 4; $i++) {
            Db::name('addon_furll_home_banner')
                ->where('image', '/images/home/banners/banner-' . $i . '.png')
                ->update(['image' => $this->bannerImagePath($i), 'update_time' => $now]);
        }
    }

    # 插件安装
    public function install()
    {
        // 建表使用 IF NOT EXISTS：卸载时若选择保留数据，重新安装不能清空已有内容
        $sql = [
            "CREATE TABLE IF NOT EXISTS `idcsmart_addon_furll_home_banner` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT COMMENT '轮播图ID',
  `title` varchar(200) NOT NULL DEFAULT '' COMMENT '标题',
  `label` varchar(100) NOT NULL DEFAULT '' COMMENT '导航标签',
  `description` varchar(500) NOT NULL DEFAULT '' COMMENT '介绍',
  `image` varchar(500) NOT NULL DEFAULT '' COMMENT '背景图',
  `url` varchar(500) NOT NULL DEFAULT '' COMMENT '跳转链接',
  `button_text` varchar(100) NOT NULL DEFAULT '' COMMENT '按钮文本',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `hidden` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0:显示1:隐藏',
  `admin_id` int(11) NOT NULL DEFAULT '0' COMMENT '最后操作人',
  `create_time` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `update_time` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `sort` (`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='官网首页轮播图'",
            "CREATE TABLE IF NOT EXISTS `idcsmart_addon_furll_home_recommend` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT COMMENT '推荐产品ID',
  `product_id` int(11) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `name` varchar(200) NOT NULL DEFAULT '' COMMENT '产品名称',
  `description` varchar(500) NOT NULL DEFAULT '' COMMENT '介绍',
  `tag` varchar(100) NOT NULL DEFAULT '' COMMENT '徽章',
  `price` varchar(50) NOT NULL DEFAULT '' COMMENT '价格',
  `unit` varchar(50) NOT NULL DEFAULT '' COMMENT '价格单位',
  `url` varchar(500) NOT NULL DEFAULT '' COMMENT '跳转链接',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `hidden` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0:显示1:隐藏',
  `admin_id` int(11) NOT NULL DEFAULT '0' COMMENT '最后操作人',
  `create_time` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `update_time` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `sort` (`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='官网首页推荐产品'",
            "CREATE TABLE IF NOT EXISTS `idcsmart_addon_furll_home_partner` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT COMMENT '合作伙伴ID',
  `name` varchar(200) NOT NULL DEFAULT '' COMMENT '名称',
  `image` varchar(500) NOT NULL DEFAULT '' COMMENT 'Logo',
  `url` varchar(500) NOT NULL DEFAULT '' COMMENT '跳转链接',
  `wall` tinyint(1) NOT NULL DEFAULT '1' COMMENT '滚动行1/2',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `hidden` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0:显示1:隐藏',
  `admin_id` int(11) NOT NULL DEFAULT '0' COMMENT '最后操作人',
  `create_time` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `update_time` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `wall` (`wall`),
  KEY `sort` (`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='官网首页合作伙伴Logo'",
            "CREATE TABLE IF NOT EXISTS `idcsmart_addon_furll_home_config` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT COMMENT '配置ID',
  `name` varchar(100) NOT NULL DEFAULT '' COMMENT '配置名',
  `value` text NOT NULL COMMENT '配置值',
  `create_time` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `update_time` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='官网首页配置'",
        ];
        foreach ($sql as $v){
            Db::execute($v);
        }
        $this->createHeroTable();

        // 默认配置仅补齐缺失项，避免覆盖后台已保存的值
        $this->fillMissingConfigs();

        $now = time();

        // 以下默认数据仅在空表时写入：保留数据后重装不会覆盖已有配置
        $this->seedDefaultBanners();
        $this->seedDefaultHeroes();

        if (Db::name('addon_furll_home_recommend')->count() == 0) {
            # 默认推荐产品（与 FurLLV10 首页内置 HERO_RECOMMENDS 保持一致）
            $recommends = [
                ['product_id' => 0, 'name' => '海外加速白银版', 'description' => '网站类', 'tag' => '限时推荐', 'price' => '4.20', 'unit' => '/ 月', 'url' => '', 'sort' => 0],
                ['product_id' => 0, 'name' => '高质量云电脑 2核 2GB A型', 'description' => '可选 Windows / Linux', 'tag' => '热卖', 'price' => '3.60', 'unit' => '/ 月', 'url' => '', 'sort' => 1],
                ['product_id' => 0, 'name' => '香港精品CN2 2核 2GB', 'description' => '25Mbps · 双向500G', 'tag' => '', 'price' => '40.00', 'unit' => '/ 月', 'url' => '', 'sort' => 2],
                ['product_id' => 0, 'name' => '美国轻量云服务器 A型', 'description' => '不限流量 · 回国优化', 'tag' => '', 'price' => '16.00', 'unit' => '/ 月', 'url' => '', 'sort' => 3],
            ];
            foreach ($recommends as $key => $value) {
                $recommends[$key]['hidden'] = 0;
                $recommends[$key]['admin_id'] = 0;
                $recommends[$key]['create_time'] = $now;
                $recommends[$key]['update_time'] = $now;
            }
            Db::name('addon_furll_home_recommend')->insertAll($recommends);
        }

        if (Db::name('addon_furll_home_partner')->count() == 0) {
            # 默认合作伙伴 Logo（仅保留 FurLL）
            $partners = [
                ['name' => 'FurLL', 'image' => '/plugins/addon/furll_home/template/admin/img/partners/furll.png', 'url' => '', 'wall' => 1, 'sort' => 0],
            ];
            foreach ($partners as $key => $value) {
                $partners[$key]['hidden'] = 0;
                $partners[$key]['admin_id'] = 0;
                $partners[$key]['create_time'] = $now;
                $partners[$key]['update_time'] = $now;
            }
            Db::name('addon_furll_home_partner')->insertAll($partners);
        }

        return true;
    }

    # 插件卸载
    public function uninstall()
    {
        // 后台「卸载保留数据」开关：retain_data=1 保留（默认），0 清空全部数据表
        $retain = '1';
        try {
            $value = Db::name('addon_furll_home_config')->where('name', 'retain_data')->value('value');
            if ($value !== null && $value !== '') {
                $retain = (string)$value;
            }
        } catch (\Throwable $e) {
            // 配置表不存在时按默认「保留数据」处理
        }

        if ($retain === '0') {
            $sql = [
                "DROP TABLE IF EXISTS `idcsmart_addon_furll_home_banner`",
                "DROP TABLE IF EXISTS `idcsmart_addon_furll_home_hero`",
                "DROP TABLE IF EXISTS `idcsmart_addon_furll_home_recommend`",
                "DROP TABLE IF EXISTS `idcsmart_addon_furll_home_partner`",
                "DROP TABLE IF EXISTS `idcsmart_addon_furll_home_config`",
            ];
            foreach ($sql as $v){
                Db::execute($v);
            }
        }
        return true;
    }

    # 插件升级
    public function upgrade()
    {
        // 旧版本升级后补齐新增配置项（首屏文案、产品区文案、卸载保留数据开关）
        try {
            $this->fillMissingConfigs();
            // 1.3.0 新增首屏视频表与默认数据
            $this->createHeroTable();
            $this->seedDefaultHeroes();
            // 旧版本默认轮播图指向 FurLLV10 前端 /images/...，插件后台预览会 404，升级时迁移到插件内置图片
            $this->migrateDefaultBannerImages();
            // 老版本安装时没有写入默认轮播图，空表时补一份，避免后台列表空白
            $this->seedDefaultBanners();
        } catch (\Throwable $e) {
            // 配置表缺失时按全新安装处理
            return $this->install();
        }
        return true;
    }
}
