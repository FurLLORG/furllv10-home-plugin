<?php
namespace addon\furll_home\controller;

use app\event\controller\PluginAdminBaseController;
use addon\furll_home\model\FurllHomeBannerModel;
use addon\furll_home\model\FurllHomeHeroModel;
use addon\furll_home\model\FurllHomeRecommendModel;
use addon\furll_home\model\FurllHomePartnerModel;
use addon\furll_home\model\FurllHomeConfigModel;
use addon\furll_home\validate\FurllHomeValidate;

/**
 * @title FurLL 官网首页配置(后台)
 * @desc FurLL 官网首页配置(后台)
 * @use addon\furll_home\controller\AdminIndexController
 */
class AdminIndexController extends PluginAdminBaseController
{
    public function initialize()
    {
        parent::initialize();
        $this->validate = new FurllHomeValidate();
    }

    /**
     * @title 轮播图列表
     * @desc 轮播图列表
     * @author FurLLCN
     * @version v1
     * @url /admin/v1/furll_home/banner
     * @method GET
     * @param string keywords - desc:关键字,搜索范围:标题 validate:optional
     * @return array list - desc:轮播图
     */
    public function bannerList()
    {
        $param = array_merge($this->request->param(), ['page' => $this->request->page, 'limit' => $this->request->limit, 'sort' => $this->request->sort]);

        $FurllHomeBannerModel = new FurllHomeBannerModel();
        $data = $FurllHomeBannerModel->furllHomeBannerList($param, 'admin');

        $result = [
            'status' => 200,
            'msg' => lang_plugins('success_message'),
            'data' => $data
        ];
        return json($result);
    }

    /**
     * @title 轮播图详情
     * @desc 轮播图详情
     * @url /admin/v1/furll_home/banner/:id
     * @method GET
     * @param int id - desc:轮播图ID validate:required
     */
    public function bannerDetail()
    {
        $param = $this->request->param();

        $FurllHomeBannerModel = new FurllHomeBannerModel();
        $banner = $FurllHomeBannerModel->furllHomeBannerDetail($param['id']);

        $result = [
            'status' => 200,
            'msg' => lang_plugins('success_message'),
            'data' => [
                'banner' => $banner
            ]
        ];
        return json($result);
    }

    /**
     * @title 添加轮播图
     * @desc 添加轮播图
     * @url /admin/v1/furll_home/banner
     * @method POST
     * @param string title - desc:标题 validate:required
     * @param string label - desc:导航标签 validate:optional
     * @param string description - desc:介绍 validate:optional
     * @param string image - desc:背景图 validate:optional
     * @param string url - desc:跳转链接 validate:optional
     * @param string button_text - desc:按钮文本 validate:optional
     * @param int sort - desc:排序 validate:optional
     * @param int hidden - desc:0显示1隐藏 validate:optional
     */
    public function createBanner()
    {
        $param = $this->request->param();

        if (!$this->validate->scene('create_banner')->check($param)){
            return json(['status' => 400, 'msg' => lang_plugins($this->validate->getError())]);
        }

        // 显示状态的轮播图最多4个
        if (($param['hidden'] ?? 0) == 0){
            $visibleCount = (new FurllHomeBannerModel())->where('hidden', 0)->count();
            if ($visibleCount >= 4){
                return json(['status' => 400, 'msg' => lang_plugins('banner_max_tip')]);
            }
        }

        $FurllHomeBannerModel = new FurllHomeBannerModel();
        $result = $FurllHomeBannerModel->createFurllHomeBanner($param);

        return json($result);
    }

    /**
     * @title 修改轮播图
     * @desc 修改轮播图
     * @url /admin/v1/furll_home/banner/:id
     * @method PUT
     * @param int id - desc:轮播图ID validate:required
     * @param string title - desc:标题 validate:required
     * @param string label - desc:导航标签 validate:optional
     * @param string description - desc:介绍 validate:optional
     * @param string image - desc:背景图 validate:optional
     * @param string url - desc:跳转链接 validate:optional
     * @param string button_text - desc:按钮文本 validate:optional
     * @param int sort - desc:排序 validate:optional
     * @param int hidden - desc:0显示1隐藏 validate:optional
     */
    public function updateBanner()
    {
        $param = $this->request->param();

        if (!$this->validate->scene('update_banner')->check($param)){
            return json(['status' => 400, 'msg' => lang_plugins($this->validate->getError())]);
        }

        // 显示状态的轮播图最多4个（排除当前记录）
        $banner = (new FurllHomeBannerModel())->find($param['id']);
        $newHidden = isset($param['hidden']) ? $param['hidden'] : ($banner['hidden'] ?? 0);
        if ($newHidden == 0){
            $visibleCount = (new FurllHomeBannerModel())->where('hidden', 0)->where('id', '<>', $param['id'])->count();
            if ($visibleCount >= 4){
                return json(['status' => 400, 'msg' => lang_plugins('banner_max_tip')]);
            }
        }

        $FurllHomeBannerModel = new FurllHomeBannerModel();
        $result = $FurllHomeBannerModel->updateFurllHomeBanner($param);

        return json($result);
    }

    /**
     * @title 删除轮播图
     * @desc 删除轮播图
     * @url /admin/v1/furll_home/banner/:id
     * @method DELETE
     * @param int id - desc:轮播图ID validate:required
     */
    public function deleteBanner()
    {
        $param = $this->request->param();

        if (!$this->validate->scene('delete')->check($param)){
            return json(['status' => 400, 'msg' => lang_plugins($this->validate->getError())]);
        }

        $FurllHomeBannerModel = new FurllHomeBannerModel();
        $result = $FurllHomeBannerModel->deleteFurllHomeBanner($param['id']);

        return json($result);
    }

    /**
     * @title 首屏视频列表
     * @desc 首屏视频列表
     * @author FurLLCN
     * @version v1
     * @url /admin/v1/furll_home/hero
     * @method GET
     * @param string keywords - desc:关键字,搜索范围:标题 validate:optional
     * @return array list - desc:首屏视频
     */
    public function heroList()
    {
        $param = array_merge($this->request->param(), ['page' => $this->request->page, 'limit' => $this->request->limit, 'sort' => $this->request->sort]);

        $FurllHomeHeroModel = new FurllHomeHeroModel();
        $data = $FurllHomeHeroModel->furllHomeHeroList($param, 'admin');

        $result = [
            'status' => 200,
            'msg' => lang_plugins('success_message'),
            'data' => $data
        ];
        return json($result);
    }

    /**
     * @title 首屏视频详情
     * @desc 首屏视频详情
     * @url /admin/v1/furll_home/hero/:id
     * @method GET
     * @param int id - desc:首屏视频ID validate:required
     */
    public function heroDetail()
    {
        $param = $this->request->param();

        $FurllHomeHeroModel = new FurllHomeHeroModel();
        $hero = $FurllHomeHeroModel->furllHomeHeroDetail($param['id']);

        $result = [
            'status' => 200,
            'msg' => lang_plugins('success_message'),
            'data' => [
                'hero' => $hero
            ]
        ];
        return json($result);
    }

    /**
     * @title 添加首屏视频
     * @desc 添加首屏视频
     * @url /admin/v1/furll_home/hero
     * @method POST
     * @param string title - desc:标题 validate:required
     * @param string label - desc:左侧菜单标签 validate:optional
     * @param string subtitle - desc:副标题 validate:optional
     * @param string video - desc:背景视频地址 validate:optional
     * @param string url - desc:主按钮链接 validate:optional
     * @param string button_text - desc:主按钮文本 validate:optional
     * @param string sub_url - desc:次按钮链接 validate:optional
     * @param string sub_button_text - desc:次按钮文本 validate:optional
     * @param int sort - desc:排序 validate:optional
     * @param int hidden - desc:0显示1隐藏 validate:optional
     */
    public function createHero()
    {
        $param = $this->request->param();

        if (!$this->validate->scene('create_hero')->check($param)){
            return json(['status' => 400, 'msg' => lang_plugins($this->validate->getError())]);
        }

        // 显示状态的首屏视频最多5个（与官网左侧菜单项数一致）
        if (($param['hidden'] ?? 0) == 0){
            $visibleCount = (new FurllHomeHeroModel())->where('hidden', 0)->count();
            if ($visibleCount >= 5){
                return json(['status' => 400, 'msg' => lang_plugins('hero_max_tip')]);
            }
        }

        $FurllHomeHeroModel = new FurllHomeHeroModel();
        $result = $FurllHomeHeroModel->createFurllHomeHero($param);

        return json($result);
    }

    /**
     * @title 修改首屏视频
     * @desc 修改首屏视频
     * @url /admin/v1/furll_home/hero/:id
     * @method PUT
     * @param int id - desc:首屏视频ID validate:required
     * @param string title - desc:标题 validate:required
     * @param string label - desc:左侧菜单标签 validate:optional
     * @param string subtitle - desc:副标题 validate:optional
     * @param string video - desc:背景视频地址 validate:optional
     * @param string url - desc:主按钮链接 validate:optional
     * @param string button_text - desc:主按钮文本 validate:optional
     * @param string sub_url - desc:次按钮链接 validate:optional
     * @param string sub_button_text - desc:次按钮文本 validate:optional
     * @param int sort - desc:排序 validate:optional
     * @param int hidden - desc:0显示1隐藏 validate:optional
     */
    public function updateHero()
    {
        $param = $this->request->param();

        if (!$this->validate->scene('update_hero')->check($param)){
            return json(['status' => 400, 'msg' => lang_plugins($this->validate->getError())]);
        }

        // 显示状态的首屏视频最多5个（排除当前记录）
        $hero = (new FurllHomeHeroModel())->find($param['id']);
        $newHidden = isset($param['hidden']) ? $param['hidden'] : ($hero['hidden'] ?? 0);
        if ($newHidden == 0){
            $visibleCount = (new FurllHomeHeroModel())->where('hidden', 0)->where('id', '<>', $param['id'])->count();
            if ($visibleCount >= 5){
                return json(['status' => 400, 'msg' => lang_plugins('hero_max_tip')]);
            }
        }

        $FurllHomeHeroModel = new FurllHomeHeroModel();
        $result = $FurllHomeHeroModel->updateFurllHomeHero($param);

        return json($result);
    }

    /**
     * @title 删除首屏视频
     * @desc 删除首屏视频
     * @url /admin/v1/furll_home/hero/:id
     * @method DELETE
     * @param int id - desc:首屏视频ID validate:required
     */
    public function deleteHero()
    {
        $param = $this->request->param();

        if (!$this->validate->scene('delete')->check($param)){
            return json(['status' => 400, 'msg' => lang_plugins($this->validate->getError())]);
        }

        $FurllHomeHeroModel = new FurllHomeHeroModel();
        $result = $FurllHomeHeroModel->deleteFurllHomeHero($param['id']);

        return json($result);
    }

    /**
     * @title 上传首屏视频
     * @desc 上传首屏视频（mp4/webm/ogg，最大150M）
     * @url /admin/v1/furll_home/hero/upload
     * @method POST
     * @param resource file - desc:视频文件 validate:required
     * @return string save_name - desc:文件名
     * @return string image_url - desc:视频地址
     */
    public function heroVideoUpload()
    {
        $file = $this->request->file('file');
        if (empty($file)) {
            return json(['status' => 400, 'msg' => lang_plugins('param_error')]);
        }

        $ext = strtolower((string)$file->getOriginalExtension());
        if (!in_array($ext, ['mp4', 'webm', 'ogg'], true)) {
            return json(['status' => 400, 'msg' => lang_plugins('hero_video_ext_error')]);
        }
        if ($file->getSize() > 150 * 1024 * 1024) {
            return json(['status' => 400, 'msg' => lang_plugins('hero_video_size_error')]);
        }

        $dir = WEB_ROOT . 'upload/common/default/';
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
            return json(['status' => 400, 'msg' => lang_plugins('upload_fail')]);
        }

        try {
            $saveName = md5(uniqid()) . time() . '.' . $ext;
            $info = $file->move($dir, $saveName);
        } catch (\Throwable $e) {
            return json(['status' => 400, 'msg' => lang_plugins('upload_fail')]);
        }
        if (empty($info)) {
            return json(['status' => 400, 'msg' => lang_plugins('upload_fail')]);
        }

        return json([
            'status' => 200,
            'msg'    => lang_plugins('success_message'),
            'data'   => [
                'save_name' => $saveName,
                'image_url' => request()->domain() . '/upload/common/default/' . $saveName,
            ],
        ]);
    }

    /**
     * @title 推荐产品列表
     * @desc 推荐产品列表
     * @url /admin/v1/furll_home/recommend
     * @method GET
     * @param string keywords - desc:关键字,搜索范围:名称 validate:optional
     * @return array list - desc:推荐产品
     */
    public function recommendList()
    {
        $param = array_merge($this->request->param(), ['page' => $this->request->page, 'limit' => $this->request->limit, 'sort' => $this->request->sort]);

        $FurllHomeRecommendModel = new FurllHomeRecommendModel();
        $data = $FurllHomeRecommendModel->furllHomeRecommendList($param, 'admin');

        $result = [
            'status' => 200,
            'msg' => lang_plugins('success_message'),
            'data' => $data
        ];
        return json($result);
    }

    /**
     * @title 推荐产品详情
     * @desc 推荐产品详情
     * @url /admin/v1/furll_home/recommend/:id
     * @method GET
     * @param int id - desc:推荐产品ID validate:required
     */
    public function recommendDetail()
    {
        $param = $this->request->param();

        $FurllHomeRecommendModel = new FurllHomeRecommendModel();
        $recommend = $FurllHomeRecommendModel->furllHomeRecommendDetail($param['id']);

        $result = [
            'status' => 200,
            'msg' => lang_plugins('success_message'),
            'data' => [
                'recommend' => $recommend
            ]
        ];
        return json($result);
    }

    /**
     * @title 添加推荐产品
     * @desc 添加推荐产品
     * @url /admin/v1/furll_home/recommend
     * @method POST
     * @param int product_id - desc:商品ID validate:optional
     * @param string name - desc:产品名称 validate:required
     * @param string description - desc:介绍 validate:optional
     * @param string tag - desc:徽章 validate:optional
     * @param string price - desc:价格 validate:optional
     * @param string unit - desc:价格单位 validate:optional
     * @param string url - desc:跳转链接 validate:optional
     * @param int sort - desc:排序 validate:optional
     * @param int hidden - desc:0显示1隐藏 validate:optional
     */
    public function createRecommend()
    {
        $param = $this->request->param();

        if (!$this->validate->scene('create_recommend')->check($param)){
            return json(['status' => 400, 'msg' => lang_plugins($this->validate->getError())]);
        }

        // 显示状态的推荐产品最多4个
        if (($param['hidden'] ?? 0) == 0){
            $visibleCount = (new FurllHomeRecommendModel())->where('hidden', 0)->count();
            if ($visibleCount >= 4){
                return json(['status' => 400, 'msg' => lang_plugins('recommend_max_tip')]);
            }
        }

        $FurllHomeRecommendModel = new FurllHomeRecommendModel();
        $result = $FurllHomeRecommendModel->createFurllHomeRecommend($param);

        return json($result);
    }

    /**
     * @title 修改推荐产品
     * @desc 修改推荐产品
     * @url /admin/v1/furll_home/recommend/:id
     * @method PUT
     * @param int id - desc:推荐产品ID validate:required
     * @param int product_id - desc:商品ID validate:optional
     * @param string name - desc:产品名称 validate:required
     * @param string description - desc:介绍 validate:optional
     * @param string tag - desc:徽章 validate:optional
     * @param string price - desc:价格 validate:optional
     * @param string unit - desc:价格单位 validate:optional
     * @param string url - desc:跳转链接 validate:optional
     * @param int sort - desc:排序 validate:optional
     * @param int hidden - desc:0显示1隐藏 validate:optional
     */
    public function updateRecommend()
    {
        $param = $this->request->param();

        if (!$this->validate->scene('update_recommend')->check($param)){
            return json(['status' => 400, 'msg' => lang_plugins($this->validate->getError())]);
        }

        // 显示状态的推荐产品最多4个（排除当前记录）
        $recommend = (new FurllHomeRecommendModel())->find($param['id']);
        $newHidden = isset($param['hidden']) ? $param['hidden'] : ($recommend['hidden'] ?? 0);
        if ($newHidden == 0){
            $visibleCount = (new FurllHomeRecommendModel())->where('hidden', 0)->where('id', '<>', $param['id'])->count();
            if ($visibleCount >= 4){
                return json(['status' => 400, 'msg' => lang_plugins('recommend_max_tip')]);
            }
        }

        $FurllHomeRecommendModel = new FurllHomeRecommendModel();
        $result = $FurllHomeRecommendModel->updateFurllHomeRecommend($param);

        return json($result);
    }

    /**
     * @title 删除推荐产品
     * @desc 删除推荐产品
     * @url /admin/v1/furll_home/recommend/:id
     * @method DELETE
     * @param int id - desc:推荐产品ID validate:required
     */
    public function deleteRecommend()
    {
        $param = $this->request->param();

        if (!$this->validate->scene('delete')->check($param)){
            return json(['status' => 400, 'msg' => lang_plugins($this->validate->getError())]);
        }

        $FurllHomeRecommendModel = new FurllHomeRecommendModel();
        $result = $FurllHomeRecommendModel->deleteFurllHomeRecommend($param['id']);

        return json($result);
    }

    /**
     * @title 合作伙伴列表
     * @desc 合作伙伴列表
     * @url /admin/v1/furll_home/partner
     * @method GET
     * @param string keywords - desc:关键字,搜索范围:名称 validate:optional
     * @param int wall - desc:滚动行1/2 validate:optional
     * @return array list - desc:合作伙伴
     */
    public function partnerList()
    {
        $param = array_merge($this->request->param(), ['page' => $this->request->page, 'limit' => $this->request->limit, 'sort' => $this->request->sort]);

        $FurllHomePartnerModel = new FurllHomePartnerModel();
        $data = $FurllHomePartnerModel->furllHomePartnerList($param, 'admin');

        $result = [
            'status' => 200,
            'msg' => lang_plugins('success_message'),
            'data' => $data
        ];
        return json($result);
    }

    /**
     * @title 合作伙伴详情
     * @desc 合作伙伴详情
     * @url /admin/v1/furll_home/partner/:id
     * @method GET
     * @param int id - desc:合作伙伴ID validate:required
     */
    public function partnerDetail()
    {
        $param = $this->request->param();

        $FurllHomePartnerModel = new FurllHomePartnerModel();
        $partner = $FurllHomePartnerModel->furllHomePartnerDetail($param['id']);

        $result = [
            'status' => 200,
            'msg' => lang_plugins('success_message'),
            'data' => [
                'partner' => $partner
            ]
        ];
        return json($result);
    }

    /**
     * @title 添加合作伙伴
     * @desc 添加合作伙伴
     * @url /admin/v1/furll_home/partner
     * @method POST
     * @param string name - desc:名称 validate:required
     * @param string image - desc:Logo validate:optional
     * @param string url - desc:跳转链接 validate:optional
     * @param int wall - desc:滚动行1/2 validate:optional
     * @param int sort - desc:排序 validate:optional
     * @param int hidden - desc:0显示1隐藏 validate:optional
     */
    public function createPartner()
    {
        $param = $this->request->param();

        if (!$this->validate->scene('create_partner')->check($param)){
            return json(['status' => 400, 'msg' => lang_plugins($this->validate->getError())]);
        }

        $FurllHomePartnerModel = new FurllHomePartnerModel();
        $result = $FurllHomePartnerModel->createFurllHomePartner($param);

        return json($result);
    }

    /**
     * @title 修改合作伙伴
     * @desc 修改合作伙伴
     * @url /admin/v1/furll_home/partner/:id
     * @method PUT
     * @param int id - desc:合作伙伴ID validate:required
     * @param string name - desc:名称 validate:required
     * @param string image - desc:Logo validate:optional
     * @param string url - desc:跳转链接 validate:optional
     * @param int wall - desc:滚动行1/2 validate:optional
     * @param int sort - desc:排序 validate:optional
     * @param int hidden - desc:0显示1隐藏 validate:optional
     */
    public function updatePartner()
    {
        $param = $this->request->param();

        if (!$this->validate->scene('update_partner')->check($param)){
            return json(['status' => 400, 'msg' => lang_plugins($this->validate->getError())]);
        }

        $FurllHomePartnerModel = new FurllHomePartnerModel();
        $result = $FurllHomePartnerModel->updateFurllHomePartner($param);

        return json($result);
    }

    /**
     * @title 删除合作伙伴
     * @desc 删除合作伙伴
     * @url /admin/v1/furll_home/partner/:id
     * @method DELETE
     * @param int id - desc:合作伙伴ID validate:required
     */
    public function deletePartner()
    {
        $param = $this->request->param();

        if (!$this->validate->scene('delete')->check($param)){
            return json(['status' => 400, 'msg' => lang_plugins($this->validate->getError())]);
        }

        $FurllHomePartnerModel = new FurllHomePartnerModel();
        $result = $FurllHomePartnerModel->deleteFurllHomePartner($param['id']);

        return json($result);
    }

    /**
     * @title 获取配置
     * @desc 获取配置
     * @url /admin/v1/furll_home/config
     * @method GET
     * @return string home_style - desc:首页样式 1经典首屏2视频Hero
     * @return string recommend_enabled - desc:推荐产品开关 0关闭1开启
     */
    public function configDetail()
    {
        $FurllHomeConfigModel = new FurllHomeConfigModel();
        $config = $FurllHomeConfigModel->getConfigList();

        $result = [
            'status' => 200,
            'msg' => lang_plugins('success_message'),
            'data' => [
                'config' => $config
            ]
        ];
        return json($result);
    }

    /**
     * @title 保存配置
     * @desc 保存配置
     * @url /admin/v1/furll_home/config
     * @method PUT
     * @param int home_style - desc:首页样式 1经典首屏2视频Hero validate:optional
     * @param int recommend_enabled - desc:推荐产品开关 0关闭1开启 validate:optional
     * @param string nav_logo - desc:顶栏Logo图片地址 validate:optional
     * @param string hero_logo - desc:首屏Logo图片地址 validate:optional
     * @param string hero_title - desc:首屏标题 validate:optional
     * @param string hero_subtitle - desc:首屏副标题 validate:optional
     * @param string products_title - desc:产品区标题 validate:optional
     * @param string products_desc - desc:产品区描述 validate:optional
     * @param int retain_data - desc:卸载插件时保留数据 0清空1保留 validate:optional
     */
    public function configUpdate()
    {
        $param = $this->request->param();

        $FurllHomeConfigModel = new FurllHomeConfigModel();

        // 首页样式：1 经典首屏 2 视频 Hero（默认）
        if (isset($param['home_style'])){
            $homeStyle = (string)$param['home_style'] === '1' ? '1' : '2';
            $FurllHomeConfigModel->setConfigValue('home_style', $homeStyle);
        }

        if (isset($param['recommend_enabled'])){
            $FurllHomeConfigModel->setConfigValue('recommend_enabled', (string)$param['recommend_enabled']);
        }

        // 顶栏与首屏 Logo 独立配置，以及首屏与产品区文案：官网首页展示内容由后台配置
        $textKeys = ['nav_logo', 'hero_logo', 'hero_title', 'hero_subtitle', 'products_title', 'products_desc'];
        foreach ($textKeys as $key) {
            if (isset($param[$key])) {
                $FurllHomeConfigModel->setConfigValue($key, (string)$param[$key]);
            }
        }

        // 卸载插件时是否保留数据，默认保留
        if (isset($param['retain_data'])){
            $retain = (string)$param['retain_data'] === '0' ? '0' : '1';
            $FurllHomeConfigModel->setConfigValue('retain_data', $retain);
        }

        return json(['status' => 200, 'msg' => lang_plugins('update_success')]);
    }
}
