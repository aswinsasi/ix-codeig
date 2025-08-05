<?php namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * BookKeeping
 */
class Payroll extends BaseController
{
    protected $dbModel;
    protected $companyId;
	
	public function __construct()
	{
        $this->dbModel      =   new \App\Models\PayrollModel();
        $this->companyId    =   session()->get('plc_CompanyId_FK');
    }

    public function index()
    {
        helper('form');
        helper('view_helper');
        
        $data['pageTitle'] 		= 	lang('General.title.user.titlePayroll.index'); 
		$data['mainContent']	=	'payroll/summary';
		return view('layout/layout',$data);
    }

    public function show($id = null)
    {
        
    }

    public function create()
    {

        helper('view');
        $IsNetSalary                        =   $this->request->getPost('IsNetSalary');
        $formData['PayrollCompanyId_FK']    =   $this->companyId;
        $formData['PayrollStatus']          =   'submitted'; 
        $formData['PayrunId_FK']            =   $this->request->getPost('PayrunId_FK');
        $payrunData                         =   (new \App\Models\PayrunModel())->fetch($formData['PayrunId_FK']);

        //$formData['PayrollDate']            =   $payrunData->data->PayrunYear.'-'.$payrunData->data->PayrunMonth.'-01';
        $formData['PayrollDate']            =   pickerToSql($this->request->getPost('payrollDate'));
        $itemCount                          =   $this->request->getPost('itemCount');
        $result                             =   array('status' => 0,'message' => lang('Validation.payroll.numeric'), 'data' =>  array('PayrunId_FK' => $payrunData->data->PayrunId));
        $payrunStatus                       =   strtolower($payrunData->data->PayrunStatus);
        if($payrunStatus == 'pending' || $payrunStatus == 'submitted')
        {
            for($i = 1;$i <= $itemCount; $i++)
            {
                $formData['PayrollEmployeeId_FK']   =   $this->request->getPost('PayrollEmployeeId_FK'.$i);
                $formData['PayrollGrossSalary']     =   str_replace(',','', $this->request->getPost('PayrollGrossSalary'.$i));
                $formData['PayrollPensionEE']       =   str_replace(',','', $this->request->getPost('PayrollPensionEE'.$i));
                $formData['PayrollPensionER']       =   str_replace(',','', $this->request->getPost('PayrollPensionER'.$i));
                $PayrollId                          =   $this->request->getPost('PayrollId'.$i);
                $nilPay                             =   $this->request->getPost('nilPay'.$i);

                $createFlag = 0;
                if($nilPay)
                    $formData['PayrollIsNull']      =   1;
                if(is_numeric($formData['PayrollGrossSalary']) || is_numeric($formData['PayrollPensionEE']) || is_numeric($formData['PayrollPensionER'])){
                    $createFlag = 1;
                    $formData['PayrollIsNull']      =   'NULL';
                }                
                
                if($PayrollId)
                    $result = $this->dbModel->updateData($PayrollId,$formData,1);
                else if($nilPay || $createFlag)  
                    $result = $this->dbModel->create($formData,1);                 
            }
            //update payrun status
            $updatePayrunData['PayrunStatus'] = 'submitted'; 
            $updatePayrunData['PayrunNetSalarySubmission'] =  $IsNetSalary;
            (new \App\Models\PayrunModel())->updateData($this->request->getPost('PayrunId_FK'),$updatePayrunData);
        }
        else{
            $result = array('status' => 0,'message' => lang('UI.payroll.error.alreadyProcessed'), 'data' =>  array('PayrunId_FK' => $payrunData->data->PayrunId));
        }
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }
}