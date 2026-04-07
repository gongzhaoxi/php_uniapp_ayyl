<?php
declare (strict_types = 1);
namespace app\index\controller;
use app\common\model\ErpProcess;
use app\index\logic\ErpOrderShippingLogic;

class Shipping extends Base
{
	protected $middleware = ['\app\index\middleware\LoginCheck'];
	
	public function pdoduce(){
		$data 	= ErpOrderShippingLogic::getProduce($this->request->param('shipping_sn'),$this->request->userId);
		return  $this->getJson(['code'=>200,'data'=>$data]);
	}
	
    public function confirm(){
		return $this->getJson(ErpOrderShippingLogic::goConfirm($this->request->only(['shipping_sn','shipping_num','shipping_photo']),$this->request->userId));
    }
	
}
