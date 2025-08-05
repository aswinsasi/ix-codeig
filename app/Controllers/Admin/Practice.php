<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;

/**
 * BookKeeping
 */
class Practice extends \App\Controllers\BaseController
{
    protected $dbModel;
    protected $companyId;
	
	public function __construct()
	{
        $this->dbModel      =   new \App\Models\PracticeModel();
    }

    public function index()
    {
        helper('form');
        helper('view_helper');
        
        //$data['managers']        =   (new \App\Models\CompanyModel())->getPortfolioManagers(PLC_SENIOR_MANAGER);
        //$data['accManagers']     =   (new \App\Models\CompanyModel())->getPortfolioManagers(PLC_ACCOUNT_MANAGER);

        //$data['periodYears']        =   $this->dbModel->getPeriodYears();
        //$data['periodMonths']       =   $this->dbModel->getPeriodMonths();
        $data['pageTitle'] 		    = 	lang('General.title.admin.titlePractice.index'); 
		$data['mainContent']	    =	'admin/practice/index';
		return view('admin/layout/layout',$data);

    }

    public function show($id = null)
    {
       
        //return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        helper('form');
	    helper('view');
        $data['practice']       =   '';
        if($id){
            if(!is_numeric($id))$id=base64_decode($id);
	       $practice               =   $this->dbModel->fetch($id);
           // echo "<pre>";
           // print_r($practice);
           $data['practice']       =   $practice->data;
        }
        //     $db      = \Config\Database::connect();
        //     echo $db->getLastQuery();
        //     die();
        // print_r($data['practice']);
        // die();
	    $data['pageTitle'] 		= 	lang('General.title.admin.titlePractice.index'); 
	    $data['mainContent']	=	'admin/practice/show';

       return view('admin/layout/layout',$data);
    }

    public function create(){

        $formData               =   $this->request->getPost();
        $where                  =   array('Email' => $formData['Email'],'RecordStatus'=>1,'Active'=>1);          
        $existingEmail          =   $this->dbModel->customFetch('itax_practice_clients','Id',$where);       
        if(!($existingEmail->getResult())){ 
            $formData['Active'] = 1;
            $formData['CreatedDate'] = date('Y-m-d : H:i:s');
            $result = $this->dbModel->create($formData,1);
            return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }else{
            $data   =   array('status'=> 0);            
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
        }

    }

    public function update($id = null, $requestData = ''){
        $requestData            =   $this->request->getRawInput();
        $where                  =   array('Id!=' => $id,'Email' => $requestData['Email'],'RecordStatus'=>1,'Active'=>1);          
        $existingEmail          =   $this->dbModel->customFetch('itax_practice_clients','Id',$where);       
        if(!($existingEmail->getResult())){ 
            $result = $this->dbModel->updateData($id,$requestData);
            return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }else{
            $data   =   array('status'=> 0);            
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
        }
	}

	// public function paginate()
 //    { //portfolio manager payroll bookkeeping
 //        $fields = $this->dbModel->getSelectString($this->dbModel->allowedFields, $this->dbModel->table);
 //        $crmCompanyModel = (new \App\Models\Crmcompanymodel());
 //        $fields .= ", " . $crmCompanyModel->getSelectString($crmCompanyModel->allowedFields, $crmCompanyModel->table);

 //        $fields = str_replace("plc_book_keeping.CreatedAt","plc_book_keeping.CreatedAt as DateRecd,plc_companies.PlcSeniorManagerId_FK, plc_companies.PlcJuniorManagerId_FK, list1.ListDesc as SeniorManager,list2.ListDesc as JuniorManager",$fields);
 //        $join   =   [
 //            [
 //                'table' => 'plc_companies',
 //                'condition' => 'plc_book_keeping.BookKeepingCompanyId_FK = plc_companies.CompanyId',
 //                'jointype' => 'left'
 //           ],

 //           [
 //                    'table' => 'crm_companies',
 //                    'condition' => 'plc_companies.CrmCompanyId = crm_companies.CompanyId',
 //                    'jointype' => 'left'
 //           ],         
 //           [  
 //               'table'=>'listmst as list1',
 //               'condition'=>'plc_companies.PlcSeniorManagerId_FK = list1.Id',
 //               'jointype' => 'left'
 //           ],
 //           [
 //              'table'=>'listmst as list2',
 //              'condition'=>'plc_companies.PlcJuniorManagerId_FK = list2.Id',
 //              'jointype' => 'left'
 //           ],];
    

 //        $result =   $this->dbModel->fetchPaginated($fields,1,$join);
        
 //        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);     
 //    }
}