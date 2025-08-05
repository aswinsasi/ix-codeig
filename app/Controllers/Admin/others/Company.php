<?php namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class Company extends BaseController
{
	protected $dbModel;

	public function __construct()
	{
		$this->dbModel = new \App\Models\CompanyModel();
	}

	public function index()
	{
		helper('form');
		
		$data['managers'] 		=	$this->dbModel->getPortfolioManagers(PLC_SENIOR_MANAGER);
		$data['accManagers'] 	=	$this->dbModel->getPortfolioManagers(PLC_ACCOUNT_MANAGER);
		$data['pageTitle'] 		= 	lang('General.title.admin.titleCompany.index'); 
		$data['mainContent']	=	'admin/company/summary';
		return view('admin/layout/layout',$data);
		
	}

	public function show($id = NULL)
	{
		helper('form');
		helper('view');
		if ($this->request->getMethod() == 'post')
		{
			
		}	

		$company = '';
		$data['RecurringPayrollExists']    =     0;

		if($id){

			$result  = $this->dbModel->fetch($id);	
			$company = $result->data;
			$RecurringPayrollModel          =   new \App\Models\RecurringPayrollModel();
	        $RecurringPayroll               =   $RecurringPayrollModel->select('COUNT(RecurringPaymentId) AS CNT')
	                                            ->where('RecurringPaymentCompanyId_FK',$id)
	                                            ->where('RecordStatus',1)
	                                            ->where('RecordStatus',1)
	                                            ->where('RecurringPaymentStatus',1)
	                                            ->get()->getRow();
	        $data['RecurringPayrollExists'] =   $RecurringPayroll->CNT;
		}	
		// echo "<pre>";
		// print_r($company);
		// die();


		$managers 				= 	$this->dbModel->getPortfolioManagers(PLC_SENIOR_MANAGER);
		$accManagers		 	=	$this->dbModel->getPortfolioManagers(PLC_ACCOUNT_MANAGER);
		$data['pageTitle'] 		= 	lang('General.title.admin.titleCompany.index'); 
		$data['mainContent']	=	'admin/company/show';
		$data['company'] 		= 	$company;
		$data['managers'] 		=	$managers;
		$data['accManagers'] 	=	$accManagers;
		return view('admin/layout/layout',$data);
	}

	public function update($id = null,$requestData = '')
    {
        $requestData = $this->request->getRawInput();

        $joins = [
					['table'=>'crm_companies','condition'=>'plc_companies.CrmCompanyId = crm_companies.CompanyId','jointype' => 'left'],
				 ];

        $where =	array('crm_companies.CompanyEmail' => $requestData['CompanyEmail'],'plc_companies.CompanyId !=' => $id,'plc_companies.RecordStatus'=>1,'plc_companies.CompanyStatus'=>1);  

		$existingEmail			=	$this->dbModel->customFetch('plc_companies','plc_companies.CompanyId',$where,$joins);		
		if(!($existingEmail->getResult())){ 

	        if($id){
				$result  = $this->dbModel->fetch($id)->data;	
				$id 	 = $result->CrmCompanyId;
			}	
	        // echo $id;
	        // print_r($requestData);
	        // die();
	        //return json_encode($requestData);
			return parent::update($id,$requestData);
        }
        else{			
			$data	=	array('status'=> 0);			
			return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);		
		}    

        
	}

	public function create()
    {
        $formData = $this->request->getPost();
        $joins = [
					['table'=>'crm_companies','condition'=>'plc_companies.CrmCompanyId = crm_companies.CompanyId','jointype' => 'left'],
				 ];
        $where					=	array('crm_companies.CompanyEmail' => $formData['CompanyEmail'],'plc_companies.RecordStatus'=>1,'plc_companies.CompanyStatus'=>1);       	
		$existingEmail			=	$this->dbModel->customFetch('plc_companies','plc_companies.CompanyId',$where,$joins);		
		if(!($existingEmail->getResult())){ 

			return parent::create();
		}
		else
		{
			$data	=	array('status'=> 0);			
			return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);	
		}

    }

	public function new(){

		helper('form');
		helper('view');
		$data['RecurringPayrollExists']    =     0;
		$manager 				= 	$this->dbModel->getPortfolioManagers(PLC_SENIOR_MANAGER);
		$accManagers 	=	$this->dbModel->getPortfolioManagers(PLC_ACCOUNT_MANAGER);
		
		$data['pageTitle'] 		= 	lang('General.title.admin.titleCompany.create'); 
		$data['mainContent']	=	'admin/company/show';
		$data['managers']       = 	$manager;
		$data['accManagers']    =   $accManagers;
		$data['company'] 		=	'';
		return view('admin/layout/layout',$data);

	}

	public function getmanager($id = null){

		$managers 	= 	$this->dbModel->getPortfolioManagers($id);	
			 
		if($managers){
			
	        $dropdown = '';//'<option value="">--Select--</option>';
	        foreach ($managers as $value) {
				$dropdown .= '<option value="'.$value->Id.'">'.$value->ListDesc.'</option>';
	        }
	        $data = array(
	            "managers" => $dropdown
	        );
	    }
        return json_encode($data);		 
	}
	

}
