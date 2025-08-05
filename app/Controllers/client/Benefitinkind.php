<?php namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * BookKeeping
 */
class Benefitinkind extends BaseController
{
    protected $dbModel;
    protected $companyId;
    
    public function __construct()
    {
        $this->dbModel      =   new \App\Models\BenefitInKindModel();
        $this->companyId    =   session()->get('plc_CompanyId_FK');
    }

    public function index()
    {
        helper('form');
        helper('view');
        $data['pageHeading']    =      'Benefit in Kind';
        $employeeData           =    (new \App\Models\EmployeeModel())
                                       ->select('EmployeeFirstName,EmployeeLastName,EmployeeId')
                                       ->where('EmployeeCompanyId_FK',$this->companyId)
                                       ->where('EmployeeIsEmployee',1)
                                       ->where('RecordStatus',1)
                                       ->get()->getResult(); 
        $data['employeeData']   =      $employeeData;     
        $data['pageTitle']      =      lang('General.title.user.titleBik.index'); 
        $data['mainContent']    =     'benefitinkind/summary';        
        return view('layout/layout',$data);
    }

    public function show($id = null)
    {   
        helper('form');
        helper('view');
        if(!is_numeric($id))
            $id=base64_decode($id);
        $result                 =      $this->dbModel->fetch($id);
        $data['pageHeading']    =     'Benefit in Kind';
        $data['pageTitle']      =      lang('General.title.user.titleBik.show'); 
        $data['mainContent']    =     'benefitinkind/add';  
        $data['bikData']        =      $result;
        return view('layout/layout',$data);                
    }

    public function create()
    {
        $formData                       =   $this->request->getPost();
        if($formData['BikStartDate'] != '' && $formData['BikEndDate'] != ''){
            $formData['BikStartDate']       =   date("Y-m-d", strtotime($formData['BikStartDate']));
            $formData['BikEndDate']         =   date("Y-m-d", strtotime($formData['BikEndDate']));  
        }else{
            $formData['BikStartDate']       =   date("Y-m-d", strtotime($formData['BikStartDate']));
            $formData['BikEndDate']         =   '';  
 
        }
        $formData['BikCompanyId_FK']    =   $this->companyId;
        $result                         =   $this->dbModel->create($formData,1);
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }
     public function addBIK(){

        helper('form');
        helper('view');
        $formData               =   $this->request->getPost();
        $data['bikEmployeeId']  =    $formData['BikEmployeeId']; 
        $data['BikType']        =    $formData['BikType']; 
        $data['pageHeading']    =    'Benefit in Kind';
        $data['pageTitle']      =    lang('General.title.user.titleBik.add'); 
        $data['mainContent']    =    'benefitinkind/add';        
        return view('layout/layout',$data);     
       
     }
    public function update($id = null, $requestData = '')
    {
        $requestData                           =    $this->request->getRawInput();

        if(!isset($requestData['Isactive'])){ //normal updation from detail page

            if(isset($requestData['BikStartDate'])){
                $requestData['BikStartDate']       =   date("Y-m-d", strtotime($requestData['BikStartDate']));
            }
            else{
                $requestData['BikStartDate']       =    '';

            }

            if(isset($requestData['BikEndDate'])){
                $requestData['BikEndDate']         =   date("Y-m-d", strtotime($requestData['BikEndDate']));   
            }
            else{
                $requestData['BikEndDate']         =    '';
            }
        }

        return parent::update($id,$requestData);

    }
    public function paginate()
    { 
        $fields = $this->dbModel->getSelectString($this->dbModel->allowedFields, $this->dbModel->table);
        $EmployeeModel      =    (new \App\Models\EmployeeModel());
        $fields            .=    ", " . $EmployeeModel->getSelectString($EmployeeModel->allowedFields, $EmployeeModel->table);
        $fields = str_replace("plc_employees.EmployeeFirstName","CONCAT(plc_employees.EmployeeFirstName ,' ',plc_employees.EmployeeLastName) as EmployeeName",$fields);
        $join   =   [[
                'table'     => 'plc_employees',   
                'condition' => 'plc_bik.BikEmployeeId = plc_employees.EmployeeId',
                'jointype'  => 'left'
        ]
      ];
        $result =   $this->dbModel->fetchPaginated($fields,1,$join); 
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);     
    }


}