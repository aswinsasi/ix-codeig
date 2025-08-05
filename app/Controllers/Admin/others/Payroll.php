<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;

class Payroll extends \App\Controllers\BaseController
{
	protected $dbModel;
	
	public function __construct()
	{
		$this->dbModel = new \App\Models\PayrollModel();
	}
	
	public function create()
    {
        helper('view');
        //$formData['PayrollStatus']          =   'pending'; 
        $formData['PayrunId_FK']            =   $this->request->getPost('PayrunId_FK');
        $itemCount                          =   $this->request->getPost('itemCount');       

        $payrunData                         =   (new \App\Models\PayrunModel())->fetch($formData['PayrunId_FK']);
        $formData['PayrollDate']            =   pickerToSql($this->request->getPost('payrollDate'));
        $formData['PayrollCompanyId_FK']    =   $payrunData->data->PayrunCompanyId_FK;
        
        $result                             =   array('status' => 0,'message' => lang('Validation.payroll.numeric'), 'data' =>  array('PayrunId_FK' => $payrunData->data->PayrunId));
        //if(strtolower($payrunData->data->PayrunStatus) == 'pending')
        {
            for($i = 1;$i <= $itemCount; $i++)
            {
                $formData['PayrollEmployeeId_FK']   =   $this->request->getPost('PayrollEmployeeId_FK'.$i);
                $formData['PayrollGrossSalary']     =   str_replace(',','', $this->request->getPost('PayrollGrossSalary'.$i));
                $formData['PayrollPensionEE']       =   str_replace(',','', $this->request->getPost('PayrollPensionEE'.$i));
                $formData['PayrollPensionER']       =   str_replace(',','', $this->request->getPost('PayrollPensionER'.$i));
                $PayrollId                          =   $this->request->getPost('PayrollId'.$i);
                $nilPay                             =   $this->request->getPost('nilPay'.$i);
                if($nilPay)
                    $formData['PayrollIsNull']      =   1;
                if($PayrollId)
                    $result = $this->dbModel->updateData($PayrollId,$formData,1);
                else if(is_numeric($formData['PayrollGrossSalary']) || is_numeric($formData['PayrollPensionEE']) || is_numeric($formData['PayrollPensionER']) || $nilPay){
                    $formData['PayrollStatus']          =   'pending';
                    $result = $this->dbModel->create($formData,1);
                }
                    
            }
        }
        /*else{
            $result = array('status' => 0,'message' => lang('UI.payroll.error.alreadyProcessed'), 'data' =>  array('PayrunId_FK' => $payrunData->data->PayrunId));
        }*/
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }
}
