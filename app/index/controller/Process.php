<?php
declare (strict_types = 1);
namespace app\index\controller;
use app\common\model\ErpProcess;
use app\index\logic\ErpOrderProduceProcessLogic;

class Process extends Base
{
	protected $middleware = ['\app\index\middleware\LoginCheck'];
	
	public function list(){
		$data 		= ErpOrderProduceProcessLogic::getProcess($this->request->param('produce_sn'),$this->request->userId);
		$type 		= [1=>'已完成',2=>'缺料中',3=>'检验不良'];
		$material	= ErpOrderProduceProcessLogic::getOneMaterial($this->request->param('material_sn'));
		return  $this->getJson(['code'=>200,'data'=>['list'=>$data,'type'=>$type,'material'=>$material,'check_type'=>array_column(array_values(get_dict_data('produce_check_poor')),'name')]]);
	}
	
	public function follow(){
		return  $this->getJson(ErpOrderProduceProcessLogic::getFollow($this->request->param('produce_sn'),$this->request->param('process_id'),$this->request->userId));
	}	
	
	//提交异常
    public function errorAdd(){
		return $this->getJson(ErpOrderProduceProcessLogic::goErrorAdd($this->request->param(),$this->request->userInfo));
    }
	
	// 完成工序
    public function add(){
		return $this->getJson(ErpOrderProduceProcessLogic::goAdd($this->request->param(),$this->request->userInfo));
    }
	
	// 保存随工单
    public function followAdd(){
		return $this->getJson(ErpOrderProduceProcessLogic::goFollowAdd($this->request->param('data/a'),$this->request->userInfo));
    }
	
}
