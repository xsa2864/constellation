<?php

namespace app\api\controller;

use app\common\controller\Api;
use think\Validate; 
use think\Db;

/**
 * 星座接口
 * @ApiWeigh   (34)
 */
class Constellation extends Api
{
    protected $noNeedLogin = '*';
    protected $noNeedRight = '*';

    public function _initialize()
    {
        parent::_initialize();
    }

    /**
     * 获取列表
     *
     * @ApiMethod (GET)
     * @ApiParams   (name="page", type="integer", description="页码")
     * @ApiParams   (name="per_page", type="integer", description="数量")
     *  
     */
    public function getList()
    {
        $list = Db::name("m_constellation")->alias('p') 
                    ->order("weigh desc")
                    ->select();
        $datas = [];
        if($list){
            foreach ($list as $key => $value) {
                $data = [];
                $status = "paused"; 
                $nextUpdate = 0;
                $countdown = '00:00:00';

                if($value['status']==1)
                { 
                    $status = "active";
                    $nextUpdate = $value['start_time'] * 1000;
                    $countdown = date("H:i:s", $value['start_time']); 
                }

                $data['name'] = $value['name'];
                $data['status'] = $status;
                $data['number'] = $value['number'];
                $data['currentZodiac'] = 99;
                $data['nextUpdate'] = $nextUpdate;
                $data['countdown'] = $countdown;
                $datas[] = $data;
            }
        }

        $this->success('', $datas);
    }

    /**
     * 获取单个详情
     *
     * @ApiMethod (GET)
     * @ApiParams   (name="id", type="integer", description="ID") 
     * 
     * @ApiReturnParams   (name="title", type="integer", description="名称")
     * @ApiReturnParams   (name="images", type="string", description="图片")          
     * @ApiReturnParams   (name="content", type="string", description="商品内容")     
     * @ApiReturnParams   (name="create_time_str", type="string", description="商品发布时间")    
     */
    public function getDetail()
    {
        $id = $this->request->get("id","");  
        $wh = [];
        $wh['id']=$id;
        $wh['status']=1; 
        $info = Db::name("m_news")->field("*")->where($wh)->find();
        if(!empty($info)){ 
            $info['images'] = cdnurl($info['images'],true);
            $info['create_time_str']=date("m/d/Y",$info['create_time']); 
        }
        $this->success('',$info);
    } 
 
  
}