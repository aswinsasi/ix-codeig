<?php namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * BookKeeping
 */
class Payrun extends BaseController
{
    protected $dbModel;
    protected $companyId;
	
	public function __construct()
	{
        $this->dbModel      =   new \App\Models\PayrunModel();
        $this->companyId    =   session()->get('plc_CompanyId_FK');
    }

    public function index()
    {
        helper('form');
        helper('view_helper');

        $RecurringPayrollModel          =   new \App\Models\RecurringPayrollModel();
        $RecurringPayroll               =   $RecurringPayrollModel->select('COUNT(RecurringPaymentId) AS CNT')
                                                ->where('RecurringPaymentCompanyId_FK',$this->companyId)
                                                ->where('RecurringPaymentStatus',1)
                                                ->where('RecordStatus',1)
                                                ->get()->getRow(); 
        $data['RecurringPayrollExists']    =     $RecurringPayroll->CNT;
        $data['pageHeading']    =     'PAYROLL';
        $data['pageTitle'] 		= 	lang('General.title.user.titlePayroll.index'); 
		    $data['mainContent']	=	'payrun/summary';
		    return view('layout/layout',$data);
    }

    public function show($id = null)
    {
        helper('form');
		helper('view');
        if(!is_numeric($id))
            $id=base64_decode($id);
        $empModel       =   new \App\Models\EmployeeModel();
        $result         =   $empModel->select('*')
						                 ->where('plc_employees.EmployeeCompanyId_FK',$this->companyId)
                                         ->where('plc_employees.RecordStatus',1)
                                         ->where('plc_employees.EmployeeIsEmployee',1)
                                         ->join('plc_payroll', 'plc_employees.EmployeeId = plc_payroll.PayrollEmployeeId_FK AND plc_payroll.PayrollCompanyId_FK = '.$this->companyId.' AND plc_payroll.RecordStatus = 1 AND plc_payroll.PayrunId_FK = '.$id, 'left')
                                         ->join('plc_bik','plc_bik.BikEmployeeId = plc_employees.EmployeeId AND plc_bik.RecordStatus = 1 AND plc_bik.BikStatus = \'processed\''  , 'left')
                                         ->groupBy('plc_employees.EmployeeId')
                                         ->get()->getResult();
                                         
        $data['pageHeading']    =     'PAYROLL';   
        $data['pageTitle'] 		= 	lang('General.title.user.titlePayroll.show'); 
		    $data['mainContent']	=	'payrun/show';
        $data['employeesData']  =   $result;
        $data['payrunData']     =   $this->dbModel->fetch($id);
        return view('layout/layout',$data);
    }

    public function create()
    {
        $formData                       =   $this->request->getPost();
        $formData['PayrunCompanyId_FK'] =   $this->companyId;
        $formData['PayrunStatus']       =   'pending'; 
        $payrunData                     =   $this->dbModel->select('COUNT(PayrunId) AS CNT')
                                                ->where('PayrunCompanyId_FK',$this->companyId)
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

    public function delete($id = null)
    {
        $payrunData =   $this->dbModel->fetch($id);
        if($payrunData->data->PayrunStatus == 'pending'){
            $data	    =	['RecordStatus'=>0];
            $result     =   $this->update($id, $data);
            (new \App\Models\PayrollModel())->set('RecordStatus',0)->where('PayrunId_FK',$id)->update(); 
        }
        else{  
            $result = array('status' => 0,'message' => lang('UI.payroll.error.alreadyProcessed'), 'data' =>  '');     
            $result = json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }
        return $result;
    }
   public function paginate()
    { 
        $request = \Config\Services::request();//plc-77 Payroll & Bookkeeping summary search button is not working 
        $meta = $request->getPost();
        $datatable = array_merge(array('pagination' => array(), 'sort' => array(), 'query' => array()), $meta);

        $search = isset($datatable['query']['generalSearch']) && is_string($datatable['query']['generalSearch']) ? $datatable['query']['generalSearch'] : '';
        $search             =  strtolower($search);
        $searcharray        = explode(" ",$search);
        $show = $this->getsearch();
        $query = array();
        $sort = isset($meta['sort'])??'';
        if($sort == '' || $meta['sort']['field'] == 'PayrunPeriod'){
            $meta['sort']['field'] = 'PayrunYear,PayrunMonth';
            $meta['sort']['sort'] = ($sort == '')?'DESC':$meta['sort']['sort'];
        }else{
            if($meta['sort']['field'] == 'PayrunStatus'){
                $meta['sort']['field'] = "FIELD(PayrunStatus,'in-progress','processed','pending','submitted') ".$meta['sort']['sort'];
                $meta['sort']['sort'] = "SPECIAL";
            }
        }
        foreach ($searcharray as $key => $value) {
          
            if (in_array($value,$show['out'])){
                 $month  = $show['out1'][$value];
                 $query1  = array('PayrunMonth' => $month);
                 $query   = array_merge($query,$query1);

                 $search = str_replace($value,"", $search);

            }else if (preg_match("/^(?=(?:.*[0-9]){4})\\w+$/m",$value)){

                $query1  = array('PayrunYear' => $value);
                $query   = array_merge($query,$query1);
                $search = str_replace($value,"", $search);
            }    
        }
         
         
        if(isset($meta['query']) && is_array($meta['query'])){
            $meta['query'] =  array_merge($meta['query'],$query);
            $meta['query']['generalSearch'] = ($search == ' ')?'':$search;
        }else{
            $meta['query'] =  $query;
        }
          
        $result = $this->dbModel->fetchPaginated($fields=NULL, $status = 1, $joins= NULL,$meta );
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);     
    
}//plc-77 Payroll & Bookkeeping summary search button is not working by vipin
     public function getsearch()
     {
          foreach (MONTH_NAMES as $key => $string) {
                if($string == '--Select Month--'){
                    $key = null;

                }else{ 
                  $string             =       strtolower($string);
                  $balance            =       substr($string,3);
                  $length             =       strlen($balance);           
                  $base               =       substr($string,0,3);
                  $out[]              =       $base;
                  $out1[$base]        =       $key;
                  for ($i = 0; $i < $length;$i++) {

                      $base             =    $base.$balance[$i];
                      $out[]            =     $base;
                      $out1[$base]      =     $key;
                  }        
                  }
          }
          return array('out' => $out,'out1'=>$out1);
     }
     // public function getcheckperiod(){

     //    $payrunData                     =   $this->dbModel->select('COUNT(PayrunId) AS CNT')
     //                                            ->where('PayrunCompanyId_FK',$this->companyId)
     //                                            ->where('PayrunYear',$this->request->getPost('PayrunYear'))
     //                                            ->where('PayrunMonth',$this->request->getPost('PayrunMonth'))
     //                                            ->where('RecordStatus',1)
     //                                            ->get()->getResult(); 
                                              
     //    if($payrunData[0]->CNT)
     //        $result = array('status' => 0);  
     //    else
     //         $result = array('status' => 1);
     //    return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);

     // }

    
}