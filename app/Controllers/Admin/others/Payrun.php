<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;

/**
 * Payrun
 */
class Payrun extends \App\Controllers\BaseController
{
	protected $dbModel;
	
	public function __construct()
	{
        $this->dbModel      =   new \App\Models\PayrunModel();
    }

    public function index()
    {
        helper('form');
        helper('view_helper');

        $data['periods']        =   $this->dbModel->getPeriods();
        // $db      = \Config\Database::connect();
        // echo $db->getLastQuery();
        // die();
       $data['managers']        =   (new \App\Models\CompanyModel())->getPortfolioManagers(PLC_SENIOR_MANAGER);
        $data['accManagers']    =   (new \App\Models\CompanyModel())->getPortfolioManagers(PLC_ACCOUNT_MANAGER);
        $data['pageTitle'] 		= 	lang('General.title.user.titlePayroll.index'); 
		$data['mainContent']	=	'admin/payrun/summary';
		return view('admin/layout/layout',$data);
    }

    
    public function show($id = null)
    {
        helper('form');
		helper('view');
        if(!is_numeric($id))
            $id=base64_decode($id);
        $payrunData     =   $this->dbModel->fetch($id);
        $empModel       =   new \App\Models\EmployeeModel();
        $empData         =   $empModel->select('*')
						                 ->where('plc_employees.EmployeeCompanyId_FK',$payrunData->data->PayrunCompanyId_FK)
                                         ->where('plc_employees.RecordStatus',1)
                                         ->where('plc_employees.EmployeeIsEmployee',1)
                                         ->join('plc_payroll', 'plc_employees.EmployeeId = plc_payroll.PayrollEmployeeId_FK AND plc_payroll.PayrollCompanyId_FK = '.$payrunData->data->PayrunCompanyId_FK.' AND plc_payroll.RecordStatus = 1 AND plc_payroll.PayrunId_FK = '.$id, 'left')
                                          ->join('plc_bik','plc_bik.BikEmployeeId = plc_employees.EmployeeId AND plc_bik.RecordStatus = 1', 'left')
                                         ->get()->getResult();
        $companyData    =   (new \App\Models\CompanyModel())->fetch($payrunData->data->PayrunCompanyId_FK);


                                          
        $data['pageTitle'] 		= 	lang('General.title.user.titlePayroll.show'); 
		$data['mainContent']	=	'admin/payrun/show';
        $data['employeesData']  =   $empData;
        $data['companyData']    =   $companyData;
        $data['payrunData']     =   $payrunData;
        return view('admin/layout/layout',$data);
    }

    public function create()
    {
        $formData                       =   $this->request->getPost();
        $formData['PayrunStatus']       =   'in-progress'; 
        $payrunData                     =   $this->dbModel->select('COUNT(PayrunId) AS CNT')
                                                ->where('PayrunCompanyId_FK',$this->request->getPost('PayrunCompanyId_FK'))
                                                ->where('PayrunYear',$this->request->getPost('PayrunYear'))
                                                ->where('PayrunMonth',$this->request->getPost('PayrunMonth'))
                                                ->where('RecordStatus',1)
                                                ->get()->getResult(); 
        if($payrunData[0]->CNT)
            $result = array('status' => 0,'message' => lang('UI.payroll.error.payrunexist'), 'data' =>  '');  
        else
            $result = $this->dbModel->create($formData,1);
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }

    public function paginate()
    { 
      //portfolio manager payroll bookkeeping
            $fields = $this->dbModel->getSelectString($this->dbModel->allowedFields, $this->dbModel->table);

            $crmCompanyModel = (new \App\Models\Crmcompanymodel());
            $fields .= ", " . $crmCompanyModel->getSelectString($crmCompanyModel->allowedFields, $crmCompanyModel->table);
            $fields .= ",list1.ListDesc as SeniorManager,list2.ListDesc as JuniorManager,plc_companies.PlcSeniorManagerId_FK, plc_companies.PlcJuniorManagerId_FK";

            $fields = str_replace("plc_payruns.CreatedAt","plc_payruns.CreatedAt as DateRecd",$fields);

            $join = [[
                    'table' => 'plc_companies',
                    'condition' => 'plc_payruns.PayrunCompanyId_FK = plc_companies.CompanyId',
                    'jointype' => 'left'
            ],
            [
                    'table' => 'crm_companies',
                    'condition' => 'plc_companies.CrmCompanyId = crm_companies.CompanyId',
                    'jointype' => 'left'
            ],
            [
                    'table'=>'listmst as list1',
                    'condition'=>'plc_companies.PlcSeniorManagerId_FK = list1.Id',
                    'jointype' => 'left'
            ],
            [     'table'=>'listmst as list2',
                    'condition'=>'plc_companies.PlcJuniorManagerId_FK = list2.Id',
                    'jointype' => 'left'
            ],];
    $result = $this->dbModel->fetchPaginated($fields,1,$join);

    return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);    
    }

    public function update($id = null, $requestData = ''){
        $requestData = $this->request->getRawInput();
        $result = $this->dbModel->updateData($id,$requestData);
        if($result->status && $requestData['PayrunStatus'] == 'processed' && $requestData['Email'] == 1){
          //send a mail
          $result = $this->dbModel->sendProcessedMail($id);
        }
          //$update = parent::update($id); 
      // print_r($result);
      // die();
     return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }
    
}