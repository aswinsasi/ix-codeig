<?php namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class Dashboard extends BaseController
{
	
	public function index(){
        helper('form');

        $formData               =   $this->request->getPost();
        if($formData){
        	$year                   =   $formData['Year'];
        }
		$year					= 	isset($year) ? $year : date('Y')-1;

		$itaxModel              =   new \App\Models\WorkflowModel();
        $data['UmbrellaStatusCount']      =  $itaxModel->select('ReturnStatus,count(Id) as cnt')
		                                     ->where('RecordStatus',1)
		                                     ->where('ReturnClientSource','UMBRELLA')
		                                     ->where('ReturnYear',$year)
		                                     ->groupBy('ReturnStatus')
		                                     ->get()->getResult();
        $data['PscStatusCount']           =   $itaxModel->select('ReturnStatus,count(Id) as cnt')
		                                     ->where('RecordStatus',1)
		                                     ->where('ReturnClientSource','PSC')
		                                     ->where('ReturnYear',$year)
		                                     ->groupBy('ReturnStatus')
		                                     ->get()->getResult();
       	$data['PracticeStatusCount']      =   $itaxModel->select('ReturnStatus,count(Id) as cnt')
		                                     ->where('RecordStatus',1)
		                                     ->where('ReturnClientSource','PRACTICE')
		                                     ->where('ReturnYear',$year)
		                                     ->groupBy('ReturnStatus')
		                                     ->get()->getResult();

		$data['CYear']			=	$year;
		$data['mainContent']	=	'admin/dashboard/index';
		$data['pageTitle'] 		= 	lang('General.title.admin.titleDashboard.index');  
		return view('admin/layout/layout',$data);
	}

	
}
