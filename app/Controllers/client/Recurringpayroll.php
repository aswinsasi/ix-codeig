<?php namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * Payrollrecurring
 */
class Recurringpayroll extends BaseController
{
    protected $dbModel;
    protected $companyId;
    
    public function __construct()
    {
        $this->dbModel      =   new \App\Models\RecurringPayrollModel();
        $this->companyId    =   session()->get('plc_CompanyId_FK');
    }

    public function index()
    {
        helper('form');
        helper('view_helper');

        $RecurringPayroll               =  $this->dbModel->select('COUNT(RecurringPaymentId) AS CNT')
                                                ->where('RecurringPaymentCompanyId_FK',$this->companyId)
                                                ->where('RecurringPaymentStatus',1)
                                                ->where('RecordStatus',1)
                                                ->get()->getRow(); 
        $data['RecurringPayrollExists']    =     $RecurringPayroll->CNT;
        $data['pageHeading']    =     'PAYROLL RECURRING';
        $data['pageTitle']      =   lang('General.title.user.titleRecurringPayroll.index'); 
        $data['mainContent']    =   'payrun/recurringSummary';
        return view('layout/layout',$data);
    }

    public function show($id = null)
    {
        helper('form');
        helper('view');
       
        $empModel           =   new \App\Models\EmployeeModel();
        $payrollModel       =   new \App\Models\PayrollModel();
        $payrunModel        =   new \App\Models\PayrunModel();
        if($id != 'show'){

            if(!is_numeric($id))
                $id=base64_decode($id);

            $where          =   array('PayrunRecurringPaymentId' => $id);
            $PayrunId       =   $this->dbModel->customFetch('plc_payruns','PayrunId,PayrunNetSalarySubmission', $where)->getRow();
            $payrunId       =   $PayrunId->PayrunId;
            $data['PayrunNetSalarySubmission']  =    $PayrunId->PayrunNetSalarySubmission;
            $recurringData  =   $this->dbModel->fetch($id);
            $result         =   $payrollModel->select('*')
                                         ->where('plc_payroll.RecordStatus',1)
                                         ->where('plc_payroll.PayrunId_FK',$payrunId)
                                         ->where('plc_payroll.PayrollCompanyId_FK',$this->companyId)
                                         ->join('plc_employees', 'plc_payroll.PayrollEmployeeId_FK = plc_employees.EmployeeId AND plc_employees.RecordStatus = 1 AND plc_employees.EmployeeIsEmployee = 1','left')
                                         ->get()->getResult();
            $data['recurringData']  =     $recurringData;   

        }
        else{
            $data['PayrunNetSalarySubmission']  =    0;
            $result         =   $empModel->select('*')
                                         ->where('plc_employees.EmployeeCompanyId_FK',$this->companyId)
                                         ->where('plc_employees.RecordStatus',1)
                                         ->where('plc_employees.EmployeeIsEmployee',1)
                                         ->get()->getResult(); 
        }
                           
        $data['pageHeading']    =     'PAYROLL';   
        $data['pageTitle']      =   lang('General.title.user.titlePayroll.show'); 
        $data['mainContent']    =   'payrun/recurringShow';
        $data['employeesData']  =   $result;
        //$data['payrunData']     =   $this->dbModel->fetch($id);
        return view('layout/layout',$data);
    }

    public function create(){

        helper('view');
        $formData                                    =   $this->request->getPost();
        $PaymentMonth                                =   $this->request->getPost('PaymentDateMonth'); 
        $PaymentDateYear                             =   $this->request->getPost('PaymentDateYear');  
        $PaymentDateDay                              =   $this->request->getPost('PaymentDateDay'); 

        $RecurringPaymentDate                        =   $PaymentDateDay."-".$PaymentMonth."-".$PaymentDateYear;
        $formData['RecurringPaymentDate']            =   pickerToSql($RecurringPaymentDate);
        $formData['RecurringPaymentEffectiveFrom']   =   pickerToSql($RecurringPaymentDate);
        $formData['PayrunCompanyId_FK']              =   $this->companyId;
        $where                                       =   "(RecurringPaymentCreatedCount < RecurringPaymentFreequency OR RecurringPaymentFreequency = 0)";
        $recurringData                               =   $this->dbModel->select('COUNT(RecurringPaymentId) AS CNT')
                                                            ->where('RecurringPaymentCompanyId_FK',$this->companyId)
                                                            ->where($where)
                                                            ->where('RecordStatus',1)
                                                            ->where('RecurringPaymentStatus',1)
                                                            ->get()->getResult(); 
        //echo $this->dbModel->getLastQuery();
        //die();                                                            
        if($recurringData[0]->CNT){
            $result = array('status' => 0,'message' => 'An active Recurring Payment exists!', 'data' =>  '');  
        }else{

            $formData['PayrunStatus']                    =   'pending'; 
            
            $formData['PayrunYear']                      =   $PaymentDateYear; 
            $formData['PayrunMonth']                     =   $PaymentMonth; 
            $formData['PayrunIsRecurringPayment']        =   1; 
            //$formData['PayrunRecurringPaymentId']        =   1; 
            $payrunModel                                 =   new \App\Models\PayrunModel();
            $payrunData                                  =   $payrunModel->select('COUNT(PayrunId) AS CNT')
                                                                ->where('PayrunCompanyId_FK',$this->companyId)
                                                                ->where('PayrunYear',$PaymentDateYear)
                                                                ->where('PayrunMonth',$PaymentMonth)
                                                                ->where('RecordStatus',1)
                                                                ->get()->getResult(); 
            if($payrunData[0]->CNT){
                $result = array('status' => 0,'message' => lang('UI.payroll.error.payrunexist'), 'data' =>  '');  
            }else{
                $result = $payrunModel->create($formData,1);
                
                if($result->status){
                    $payrollModel                       =   new \App\Models\PayrollModel();

                    $formData['PayrollCompanyId_FK']    =   $this->companyId;
                    $formData['PayrollStatus']          =   'submitted'; 
                    $formData['PayrunId_FK']            =   $result->data->PayrunId;
                    //$payrunData                         =   (new \App\Models\PayrunModel())->fetch($formData['PayrunId_FK']);
                    $payrunData                         =   $result->data;

                    //$formData['PayrollDate']            =   $payrunData->data->PayrunYear.'-'.$payrunData->data->PayrunMonth.'-01';
                    $formData['PayrollDate']            =  $formData['RecurringPaymentDate'];
                    $itemCount                          =   $this->request->getPost('itemCount');
                    $result                             =   array('status' => 0,'message' => lang('Validation.payroll.numeric'), 'data' =>  array('PayrunId_FK' => $payrunData->PayrunId));
                    $payrunStatus                       =   strtolower($payrunData->PayrunStatus);
                    if($payrunStatus == 'pending' || $payrunStatus == 'submitted'){
                        $flag = 1;
                        for($i = 1;$i <= $itemCount; $i++){
                            // echo $i;
                            // print_r($formData);
                            // die();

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
                            
                            if($PayrollId){
                                $result = $this->dbModel->updateData($PayrollId,$formData,1);
                            }else if($nilPay || $createFlag){
                                $result = $payrollModel->create($formData,1); 
                                if(!$result->status){
                                    $flag = 0;
                                }                
                            }else{
                                $flag = 2;
                            }
                        }   
                        if($flag == 1){
                            
                            $formData['RecurringPaymentCompanyId_FK']            =  $this->companyId;
                            $result = $this->dbModel->create($formData,1);
                            //update payrun status
                            $updatePayrunData =['PayrunStatus' => 'submitted','PayrunRecurringPaymentId' => $result->data->RecurringPaymentId,'PayrunNetSalarySubmission' => $formData['IsNetSalary']];
                            (new \App\Models\PayrunModel())->updateData($formData['PayrunId_FK'],$updatePayrunData);

                        }else if($flag == 2){
                            $result = array('status' => 0,'message' => 'Something went wrong! Please try again later', 'data' =>  $result);
                        }else{
                            $result = array('status' => 0,'message' => 'Failed to create payroll detail! Please try again later', 'data' =>  $result);
                        } 
                        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
                    }else{
                        $result = array('status' => 0,'message' => lang('UI.payroll.error.alreadyProcessed'), 'data' =>  array('PayrunId_FK' => $payrunData->data->PayrunId));
                    }
                }else{
                    $result = array('status' => 0,'message' => 'Failed to create payroll! Please try again later', 'data' =>  $result);
                }
            }
        }
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }

    public function delete($id = null)
    {

        
            $data       =   ['RecordStatus'=>0];
            $result     =   $this->dbModel->update($id, $data);
            if($result){
                $result = array('status' => 1,'message' => 'Deleted Successfully!', 'data' =>  $id);
            }else{
                $result = array('status' => 0,'message' => 'Failed', 'data' =>  '');
            }
            return json_encode($result, JSON_PRETTY_PRINT);

         
    }
    public function update($id = null,$requestData = '')
    {

        if($requestData == 1){
            $RecurringPayroll               =  $this->dbModel->select('COUNT(RecurringPaymentId) AS CNT')
                                                ->where('RecurringPaymentCompanyId_FK',$this->companyId)
                                                ->where('RecurringPaymentStatus',1)
                                                ->where('RecordStatus',1)
                                                ->get()->getRow(); 
            if($RecurringPayroll->CNT > 0){
                $result = array('status' => 0,'message' => 'Failed! <br/>An active recurring payroll exist!', 'data' =>  '');
                return json_encode($result, JSON_PRETTY_PRINT); 
            }
        }

        $data       =   ['RecurringPaymentStatus'=>$requestData];
        $result     =   $this->dbModel->update($id, $data);
        // echo $this->dbModel->getLastQuery();
        // die('aaaa');
        $paymentDate    =   $this->dbModel->select('PayrollDate,plc_payroll.PayrunId_FK as PayrunId')
                                ->where('plc_recurring_payroll.RecordStatus',1)
                                ->where('plc_recurring_payroll.RecurringPaymentCompanyId_FK',$this->companyId)
                                ->where('plc_payruns.PayrunRecurringPaymentId',$id)
                                ->join('plc_payruns', 'plc_payruns.PayrunRecurringPaymentId = plc_recurring_payroll.RecurringPaymentId AND plc_payruns.RecordStatus = 1','left')
                                ->join('plc_payroll', 'plc_payroll.PayrunId_FK = plc_payruns.PayrunId AND plc_payroll.RecordStatus = 1','left')
                                ->orderBy('PayrollDate','desc')
                                ->limit(1)
                                ->get()->getResult(); 
        
        if(count($paymentDate) != 0){
            if($paymentDate[0]->PayrollDate > date("Y-m-d")){
                if($requestData == 0){
                    $status       =   ['PayrunStatus'=> 'pending'];
                }else{
                    $status       =   ['PayrunStatus'=> 'submitted'];
                }
                $payrunModelUpdate     =   (new \App\Models\PayrunModel())->updateData($paymentDate[0]->PayrunId, $status);
            } 
        }
        if($result){
            $result = array('status' => 1,'message' => 'Status Updated Successfully!', 'data' =>  $id);
        }else{
            $result = array('status' => 0,'message' => 'Failed', 'data' =>  '');
        }
        return json_encode($result, JSON_PRETTY_PRINT); 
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
        // if($sort == '' || $meta['sort']['field'] == 'PayrunPeriod'){
        //     $meta['sort']['field'] = 'PayrunYear,PayrunMonth';
        //     $meta['sort']['sort'] = ($sort == '')?'DESC':$meta['sort']['sort'];
        // }else{
        //     if($meta['sort']['field'] == 'PayrunStatus'){
        //         $meta['sort']['field'] = "FIELD(PayrunStatus,'in-progress','processed','pending','submitted') ".$meta['sort']['sort'];
        //         $meta['sort']['sort'] = "SPECIAL";
        //     }
        // }
        // foreach ($searcharray as $key => $value) {
          
        //     if (in_array($value,$show['out'])){
        //          $month  = $show['out1'][$value];
        //          $query1  = array('PayrunMonth' => $month);
        //          $query   = array_merge($query,$query1);

        //          $search = str_replace($value,"", $search);

        //     }else if (preg_match("/^(?=(?:.*[0-9]){4})\\w+$/m",$value)){

        //         $query1  = array('PayrunYear' => $value);
        //         $query   = array_merge($query,$query1);
        //         $search = str_replace($value,"", $search);
        //     }    
        // }
         
         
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


    
}