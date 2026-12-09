<?php
namespace addon\furll_home\model;

use think\Model;

/**
 * @title 官网首页首屏视频模型
 * @desc 官网首页首屏视频模型
 * @use addon\furll_home\model\FurllHomeHeroModel
 */
class FurllHomeHeroModel extends Model
{
    protected $name = 'addon_furll_home_hero';

    protected $schema = [
        'id'              => 'int',
        'label'           => 'string',
        'title'           => 'string',
        'subtitle'        => 'string',
        'video'           => 'string',
        'url'             => 'string',
        'button_text'     => 'string',
        'sub_url'         => 'string',
        'sub_button_text' => 'string',
        'sort'            => 'int',
        'hidden'          => 'int',
        'admin_id'        => 'int',
        'create_time'     => 'int',
        'update_time'     => 'int',
    ];

    /**
     * @title 首屏视频列表
     * @param array param - 参数
     * @param string param.app - 前后台 home前台 admin后台
     * @return array list - 首屏视频
     */
    public function furllHomeHeroList($param, $app = '')
    {
        $param['keywords'] = $param['keywords'] ?? '';

        $where = [];
        if (!empty($param['keywords'])) {
            $where[] = ['title', 'like', "%{$param['keywords']}%"];
        }
        if ($app == 'home') {
            $where[] = ['hidden', '=', 0];
        }

        $count = $this->where($where)->count();

        $list = $this->field('id,label,title,subtitle,video,url,button_text,sub_url,sub_button_text,sort,hidden,create_time')
            ->where($where)
            ->order('sort asc,id asc')
            ->page($param['page'] ?? 1, $param['limit'] ?? 1000)
            ->select()
            ->toArray();

        if ($app == 'home') {
            foreach ($list as $key => $value) {
                unset($list[$key]['hidden'], $list[$key]['sort']);
            }
        }

        return ['list' => $list, 'count' => $count];
    }

    /**
     * @title 首屏视频详情
     * @param int id - 首屏视频ID
     */
    public function furllHomeHeroDetail($id)
    {
        $hero = $this->find($id);
        if (empty($hero)) {
            return (object)[];
        }
        return $hero;
    }

    /**
     * @title 添加首屏视频
     */
    public function createFurllHomeHero($param)
    {
        $this->startTrans();
        try {
            $this->create([
                'admin_id'        => get_admin_id(),
                'label'           => $param['label'] ?? '',
                'title'           => $param['title'],
                'subtitle'        => $param['subtitle'] ?? '',
                'video'           => $param['video'] ?? '',
                'url'             => $param['url'] ?? '',
                'button_text'     => $param['button_text'] ?? '',
                'sub_url'         => $param['sub_url'] ?? '',
                'sub_button_text' => $param['sub_button_text'] ?? '',
                'sort'            => (int)($param['sort'] ?? 0),
                'hidden'          => (int)($param['hidden'] ?? 0),
                'create_time'     => time(),
                'update_time'     => time(),
            ]);
            $this->commit();
        } catch (\Exception $e) {
            $this->rollback();
            return ['status' => 400, 'msg' => lang_plugins('create_fail')];
        }
        return ['status' => 200, 'msg' => lang_plugins('create_success')];
    }

    /**
     * @title 修改首屏视频
     */
    public function updateFurllHomeHero($param)
    {
        $hero = $this->find($param['id']);
        if (empty($hero)) {
            return ['status' => 400, 'msg' => lang_plugins('hero_is_not_exist')];
        }

        $this->startTrans();
        try {
            $this->update([
                'admin_id'        => get_admin_id(),
                'label'           => $param['label'] ?? '',
                'title'           => $param['title'],
                'subtitle'        => $param['subtitle'] ?? '',
                'video'           => $param['video'] ?? '',
                'url'             => $param['url'] ?? '',
                'button_text'     => $param['button_text'] ?? '',
                'sub_url'         => $param['sub_url'] ?? '',
                'sub_button_text' => $param['sub_button_text'] ?? '',
                'sort'            => (int)($param['sort'] ?? 0),
                'hidden'          => (int)($param['hidden'] ?? 0),
                'update_time'     => time(),
            ], ['id' => $param['id']]);
            $this->commit();
        } catch (\Exception $e) {
            $this->rollback();
            return ['status' => 400, 'msg' => lang_plugins('update_fail')];
        }
        return ['status' => 200, 'msg' => lang_plugins('update_success')];
    }

    /**
     * @title 删除首屏视频
     */
    public function deleteFurllHomeHero($id)
    {
        $hero = $this->find($id);
        if (empty($hero)) {
            return ['status' => 400, 'msg' => lang_plugins('hero_is_not_exist')];
        }
        $this->where('id', $id)->delete();
        return ['status' => 200, 'msg' => lang_plugins('delete_success')];
    }
}
