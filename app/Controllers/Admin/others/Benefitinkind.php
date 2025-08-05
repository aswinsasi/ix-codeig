<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;

/**
 * BookKeeping
 */
class Benefitinkind extends \App\Controllers\BaseController
{
    protected $dbModel;
    protected $companyId;
	
	public function __construct()
	{
        $this->dbModel      =   new \App\Models\BenefitInKindModel();
    }

    public function index()
    {
        helper('form');
        helper('view');
        $data['pageHeading']    =     'Benefit in Kind';
        $data['pageTitle']      =      lang('General.title.user.titleBik.index'); 
        $data['mainContent']    =     'admin/benefitinkind/summary';        
        return view('admin/layout/layout',$data);
    }

    public function show($id = null)
    {   
        helper('form');
        helper('view');
        if(!is_numeric($id))
            $id=base64_decode($id);
        $data['pageHeading']    =     'Benefit in Kind';
        $result = $this->dbModel->fetch($id);
        $data['pageTitle']      =      lang('General.title.user.titleBik.show');
        $companyData            =   (new \App\Models\CompanyModel())->fetch($result->data->BikCompanyId_FK); 
        $data['mainContent']    =     'admin/benefitinkind/add'; 
        $data['companyData']    =   $companyData; 
        $data['bikData']        =   $this->dbModel->fetch($id);  
        return view('admin/layout/layout',$data);
       
    }

    public function create()
    {
        $formData                       =   $this->request->getPost();
        if($formData['BikStartDate'] != '' && $formData['BikEndDate'] != ''){
            $formData['BikStartDate']   =   date("Y-m-d", strtotime($formData['BikStartDate']));
            $formData['BikEndDate']     =   date("Y-m-d", strtotime($formData['BikEndDate']));  
        }else{
            $formData['BikStartDate']   =   '';
            $formData['BikEndDate']     =   '';  
        }
        $result                         =   $this->dbModel->create($formData,1);
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }
     public function addBIK($company,$bikStatus){
        helper('form');
        helper('view');
        $companyData                =   (new \App\Models\CompanyModel())->fetch($company);
        $data['pageHeading']        =     'Benefit in Kind';
        $data['company']            =      $company;
        $data['bikStatus_create']   =      $bikStatus;
        $data['companyData']        =      $companyData;
        $data['pageTitle']          =      lang('General.title.user.titleBik.add'); 
        $data['mainContent']        =     'admin/benefitinkind/add';        
        return view('admin/layout/layout',$data);
       
     }
    public function update($id = null, $requestData = '')
    {
        $requestData                        =    $this->request->getRawInput();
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
             return parent::update($id,$requestData);
    }

    public function paginate()
    { //portfolio manager payroll bookkeeping
        $fields = $this->dbModel->getSelectString($this->dbModel->allowedFields, $this->dbModel->table);
        $crmCompanyModel = (new \App\Models\Crmcompanymodel());
        $fields .= ", " . $crmCompanyModel->getSelectString($crmCompanyModel->allowedFields, $crmCompanyModel->table);

        $join   =   [
                        [
                            'table' => 'plc_companies',
                            'condition' => 'plc_bik.BikCompanyId_FK = plc_companies.CompanyId',
                            'jointype' => 'left'
                        ],
                        [
                            'table' => 'crm_companies',
                            'condition' => 'plc_companies.CrmCompanyId = crm_companies.CompanyId',
                            'jointype' => 'left'
                        ],
                    ];
    

        $result =   $this->dbModel->fetchPaginated($fields,1,$join);
        
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);     
    }

}