<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;

/**
 * Employee
 */
class Employee extends \App\Controllers\BaseController
{
	protected $dbModel;
	
	public function __construct()
	{
		$this->dbModel = new \App\Models\EmployeeModel();
    }

    public function index()
    {
        helper('form');
	    // $data['mainContent']	=	'contact/index';
        // $data['pageTitle'] 		= 	lang('Titles.titleDashboard.index');  

        // return view('layout/layout',$data);

        //$result = $this->dbModel->fetchAll();
        $result = $this->dbModel->fetchPaginated();
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }
    public function create()
    {

        $EmployeeCompanyId              = $this->request->getPost('EmployeeCompanyId_FK');
        $RecurringPayrollModel          =   new \App\Models\RecurringPayrollModel();
        $RecurringPayroll               =   $RecurringPayrollModel->select('COUNT(RecurringPaymentId) AS CNT')
                                                ->where('RecurringPaymentCompanyId_FK',$EmployeeCompanyId)
                                                ->where('RecordStatus',1)
                                                ->where('RecordStatus',1)
                                                ->where('RecurringPaymentStatus',1)
                                                ->get()->getRow();

        $RecurringPayrollExists =   $RecurringPayroll->CNT;
        if($RecurringPayrollExists == 1){
            $result = array('status' => 0);
            return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
         }else{
            return parent::create();
         }
    }
    public function show($id = null)
    {
        $result = $this->dbModel->fetch($id);
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }
}