<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;

/**
 * BookKeeping
 */
class Review extends \App\Controllers\BaseController
{
    //protected $dbModel;
    protected $companyId;
	
	public function __construct()
	{
        $this->dbModel      =   new \App\Models\ReviewModel();
        $this->companyId    =   session()->get('plc_CompanyId_FK');

    }

    public function index()
    {
        
        helper('form');
        helper('view');
        $data['managers']       =      (new \App\Models\CompanyModel())->getPortfolioManagersWithJuniors(PLC_SENIOR_MANAGER);
        $data['pageHeading']    =     'Company Review';
        $data['pageTitle']      =      lang('General.title.admin.titleReview.index'); 
        $data['mainContent']    =     'admin/review/summary';        
        return view('admin/layout/layout',$data);
    }
    public function qualityReview()
    {

        helper('form');
        helper('view');
        $CrmCompanyId            =   $this->request->getPost('crmCompanyId');
        $ReviewPeriod            =   $this->request->getPost('reviewPeriod');
        $ReviewPeriodEndDate     =   $this->request->getPost('reviewPeriodEndDate');
        $year                    =   $this->request->getPost('year');
        if($ReviewPeriod == '3months'){
            $ReviewPeriod        =    3;
        }else{
            $ReviewPeriod        =    9;

        }
        $where                   =    array('ReviewCompanyId_FK' => $CrmCompanyId,'ReviewPeriod' => $ReviewPeriod,'RecordStatus' => 1,'ReviewYear' => $year);
        $reviewData              =    $this->dbModel->customFetch('plc_company_reviews','*',$where)->getResult();
        if(count($reviewData) != 0){
            $data['ReviewData']  =    $reviewData;
            $whereDetails        =    array('ReviewId' => $reviewData[0]->ReviewId,'ReviewType' => 1,'plc_company_reviews_details.RecordStatus' => 1);
            $join                =    [[
                                        'table'     => 'users',   
                                        'condition' => 'plc_company_reviews_details.Reviewer = users.Id',
                                        'jointype'  => 'left'
                                       ]];
            $reviewDetailsData   =    (new \App\Models\ReviewDetailModel())->customFetch('plc_company_reviews_details','plc_company_reviews_details.*,CONCAT(users.FirstName," ",users.LastName) as UserName,users.Id as UserId',$whereDetails,$join)->getResult();
            if(count($reviewDetailsData) != 0){
                $data['ReviewDetailsData']  =    $reviewDetailsData;
            }else{
                $data['ReviewDetailsData']  =    '';
            }

        }else{
            $data['ReviewData']         =    '';
            $data['ReviewDetailsData']  =    '';

        }
        $data['pageHeading']            =     'Quality Review';
        $data['showSidebar']            =     'kt-primary-minimize aside-minimize';
        $companyData                    =      (new \App\Models\Crmcompanymodel())->fetch($CrmCompanyId);
        $data['pageTitle']              =      lang('General.title.admin.titleReview.Qualityreview'); 
        $data['companyData']            =      $companyData;
        $data['ReviewPeriod']           =      $ReviewPeriod;
        $data['ReviewPeriodEndDate']    =      $ReviewPeriodEndDate;
        $data['Year']                   =      $year;
        $data['mainContent']            =     'admin/review/qualityReview';        
        return view('admin/layout/layout',$data);
    } 
    public function customerReview()
    {
       helper('form');
        helper('view');
        $CrmCompanyId            =   $this->request->getPost('crmCompanyId');
        $ReviewPeriod            =   $this->request->getPost('reviewPeriod');
        $ReviewPeriodEndDate     =   $this->request->getPost('reviewPeriodEndDate');
        $year                    =   $this->request->getPost('year');
        $whereCompany            =    array('EmployeeCompanyId_FK' => $CrmCompanyId,'EmployeeIsDirector' => 1,'RecordStatus' => 1);
        $employeeData            =    $this->dbModel->customFetch('plc_employees','CONCAT(EmployeeFirstName," ",EmployeeLastName) as directorName',$whereCompany,'','EmployeeIsDirector ASC')->getResult();

       
        if(count($employeeData) != 0)
            $data['directorName']           =      $employeeData[0]->directorName;
        else
            $data['directorName']           =      '';
        $companyData                        =      (new \App\Models\Crmcompanymodel())->fetch($CrmCompanyId);
        $data['companyData']                =      $companyData;
        if($ReviewPeriod == '3months'){
            $ReviewPeriod        =    3;
        }else{
            $ReviewPeriod        =    9;

        }
        $where                   =    array('ReviewCompanyId_FK' => $CrmCompanyId,'ReviewPeriod' => $ReviewPeriod,'RecordStatus' => 1,'ReviewYear' => $year);
        $reviewData              =    $this->dbModel->customFetch('plc_company_reviews','*',$where)->getResult();
        // $db      = \Config\Database::connect();
        //  echo $db->getLastQuery();
        //  die();
        if(count($reviewData) != 0){
            $data['ReviewData']  =    $reviewData;
            $whereDetails        =    array('ReviewId' => $reviewData[0]->ReviewId,'ReviewType' => 2,'plc_company_reviews_details.RecordStatus' => 1);
            $join                =    [[
                                        'table'     => 'users',   
                                        'condition' => 'plc_company_reviews_details.Reviewer = users.Id',
                                        'jointype'  => 'left'
                                       ]];
            $reviewDetailsData   =    (new \App\Models\ReviewDetailModel())->customFetch('plc_company_reviews_details','plc_company_reviews_details.*,CONCAT(users.FirstName," ",users.LastName) as UserName,users.Id as UserId',$whereDetails,$join)->getResult();
            if(count($reviewDetailsData) != 0){
                $data['ReviewDetailsData']  =    $reviewDetailsData;
            }else{
                $data['ReviewDetailsData']  =    '';
            }

        }else{
            $data['ReviewData']         =    '';
            $data['ReviewDetailsData']  =    '';

        }
        $data['pageHeading']            =     'Customer Review';
        $data['showSidebar']            =     'kt-primary-minimize aside-minimize';
        $data['pageTitle']              =      lang('General.title.admin.titleReview.Customerreview'); 
        $data['ReviewPeriod']           =      $ReviewPeriod;
        $data['ReviewPeriodEndDate']    =      $ReviewPeriodEndDate; 
        $data['Year']                   =      $year;   
        $data['mainContent']            =     'admin/review/customerReview';        
        return view('admin/layout/layout',$data);
    }
    public function update($id = null, $requestData = '')
    {

        $requestData                        =      $this->request->getRawInput();

        if($requestData['ReviewQualityStatus'] == 1){
            $updateData                     =      array('ReviewQualityStatus' => 1);
            $res                            =      $this->dbModel->updateData($requestData['ReviewId'],$updateData,1);
        }
        $result                             =      (new \App\Models\ReviewDetailModel())->updateData($id,$requestData,1);
        if($result->status == 1){
            $where                          =      array('ReviewId' => $requestData['ReviewId'],'RecordStatus' => 1);
            $reviewData                     =      $this->dbModel->customFetch('plc_company_reviews','ReviewQualityStatus,ReviewCustomerStatus',$where)->getResult();
            
            // if($reviewData[0]->ReviewQualityStatus == 1){
            //     $whereDetail                =      array('ReviewId' => $requestData['ReviewId'],'ReviewType' => 1,'RecordStatus' => 1);
            //     $QReviewData                =      $this->dbModel->customFetch('plc_company_reviews_details','DebitorBalance,CreditorBalance',$whereDetail)->getResultArray();
            //     $debitorBalance             =      (json_decode($QReviewData[0]['DebitorBalance']));
            //     $creditorBalance            =      (json_decode($QReviewData[0]['CreditorBalance']));
            //     $debitorBalanceTotal        =   0;
            //     for($i = 0; $i < count($debitorBalance); $i++){
            //         $debitorBalanceTotal    +=   $debitorBalance[$i]->Amount;
            //     }
            //     $creditorBalanceTotal       =   0;
            //     for($i = 0; $i < count($creditorBalance); $i++){
            //         $creditorBalanceTotal   +=   $creditorBalance[$i]->Amount;
            //     }
            //     $reviewData[0]->debitorBalanceTotal     =       $debitorBalanceTotal;
            //     $reviewData[0]->creditorBalanceTotal    =       $creditorBalanceTotal;

            // }
            $reviewData[0]->status          =      1;
            $reviewData[0]->data            =      $requestData;

        }
        return json_encode($reviewData, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }
   public function paginate(){ 
            $db             = \Config\Database::connect();
            $tempCompDrop   = "DROP TEMPORARY TABLE IF EXISTS temp_comp";
            $db->query($tempCompDrop);
            $tempComp       = "CREATE TEMPORARY TABLE IF NOT EXISTS temp_comp
                              (
                              CompanyId     int(11), 
                              CrmCompanyId  int(11), 
                              CompanyName   varchar(20),
                              ReviewPeriod  varchar(20),
                              QReviewStatus varchar(20),
                              CReviewStatus varchar(20),                                                     
                            ReviewPeriodEndDate varchar(20),                                                     
                              SeniorManager varchar(20), 
                              JuniorManager varchar(20),
                              PlcSeniorManagerId_FK int(11),
                              year                  varchar(20)                      
                              )";
            $db->query($tempComp);
            $request = \Config\Services::request();
            $meta = $request->getPost();
            $plcCompanyModel    = (new \App\Models\CompanyModel());
            $fields             =    $plcCompanyModel->getSelectString($plcCompanyModel->allowedFields, $plcCompanyModel->table);
            $fields            .= ",CompanyYearEndMonth,CompanyYearEndDay,CompanyName,list1.ListDesc as SeniorManager,list2.ListDesc as JuniorManager,plc_companies.PlcSeniorManagerId_FK";

            $join               = [[
                                    'table'     => 'crm_companies',
                                    'condition' => 'plc_companies.CrmCompanyId = crm_companies.CompanyId ',
                                    'jointype'  => 'left'
                                    ],[
                                    'table'     => 'listmst as list1',
                                    'condition' => 'plc_companies.PlcSeniorManagerId_FK = list1.Id',
                                    'jointype'  => 'left'
                                    ],[
                                    'table'     => 'listmst as list2',
                                    'condition' => 'plc_companies.PlcJuniorManagerId_FK = list2.Id',
                                    'jointype'  => 'left'
                                ],];
            $where                  =   array('plc_companies.RecordStatus' =>1 );
            $result                 =   $plcCompanyModel->customFetch('plc_companies',$fields,$where,$join)->getResult();
            $data                   =  $result; 
            
            foreach ($data as $key => $value){

                $whereNineMonths                 =   array('ReviewCompanyId_FK' => $value->CompanyId,'ReviewPeriod' => '9','RecordStatus' => 1);
                $reviewDataNineMonths            =   $this->dbModel->customFetch('plc_company_reviews','',$whereNineMonths)->getResult();
                $whereThreeMonths                =   array('ReviewCompanyId_FK' => $value->CompanyId,'ReviewPeriod' => '3','RecordStatus' => 1);
                $reviewDataThreeMonths           =   $this->dbModel->customFetch('plc_company_reviews','',$whereThreeMonths)->getResult();
                // $db      = \Config\Database::connect();
                // echo $db->getLastQuery();
                // die();

                if($value->CompanyYearEndMonth == ''){
                    unset($data[$key]);
                    continue;
                }
                $num_month          =   $value->CompanyYearEndMonth;
                $day                =   $value->CompanyYearEndDay;
                $year               =   date('Y');
                $yearEndDay         =   strtotime("$year-$num_month-$day");
                $yearEndDay         =   date("Y-m-t",$yearEndDay);
                $today              =   date('Y-m-d');
                if($yearEndDay < $today){
                    $year               =   date('Y')+1;
                }else{
                    $year               =   date('Y');
                }

                $yearEndDay         =   strtotime("$year-$num_month-01");
                $yearEndDay         =   date("Y-m-d",$yearEndDay);
                $nineMonthPeriod    =   date('Y-m-01', strtotime('-2 month', strtotime($yearEndDay))); 
                $threeMonthPeriod   =   date('Y-m-01', strtotime('-8 month', strtotime($yearEndDay))); 
                $nineMonthPeriodEndDate    =   date('Y-m-t', strtotime('-1 month', strtotime($nineMonthPeriod)));
                $threeMonthPeriodEndDate   =   date('Y-m-t', strtotime('-1 month', strtotime($threeMonthPeriod)));

                if($nineMonthPeriod < $today){
                    $data[$key]->year                =     $year;
                    $data[$key]->ReviewPeriodEndDate =     date("Y-m-t", strtotime($nineMonthPeriodEndDate));
                    if(count($reviewDataNineMonths) == 0){
                        $data[$key]->ReviewPeriod    =    '9months';
                        $data[$key]->QReviewStatus   =    'To Be Completed';
                        $data[$key]->CReviewStatus   =    'To Be Completed';
                    }else{
                        if($reviewDataNineMonths[0]->ReviewQualityStatus == 1 && $reviewDataNineMonths[0]->ReviewCustomerStatus == 1){
                            unset($data[$key]);
                            continue;
                        }else{
                            $data[$key]->ReviewPeriod        =    '9months';
                            if($reviewDataNineMonths[0]->ReviewQualityStatus == 1){
                                $data[$key]->QReviewStatus   =    'Completed';
                            }else{
                                $data[$key]->QReviewStatus   =    'To Be Completed';
                            }
                            if($reviewDataNineMonths[0]->ReviewCustomerStatus == 1){
                                $data[$key]->CReviewStatus   =    'Completed';
                            }else{
                                $data[$key]->CReviewStatus   =    'To Be Completed';
                            }
                        }

                    }
                    $insertData     =   array(
                                            'CompanyId'           => $data[$key]->CompanyId, 
                                            'CrmCompanyId'        => $data[$key]->CrmCompanyId,
                                            'CompanyName'         => $data[$key]->CompanyName,  
                                            'ReviewPeriod'        => $data[$key]->ReviewPeriod,
                                            'QReviewStatus'       => $data[$key]->QReviewStatus,
                                            'CReviewStatus'       => $data[$key]->CReviewStatus,
                                            'ReviewPeriodEndDate' => $data[$key]->ReviewPeriodEndDate,
                                            'SeniorManager'       => $data[$key]->SeniorManager,
                                            'JuniorManager'       => $data[$key]->JuniorManager,
                                            'PlcSeniorManagerId_FK' => $data[$key]->PlcSeniorManagerId_FK,
                                            'year'                 => $data[$key]->year
                                        );
                    $resultTemp     =   (new \App\Models\temp_compModel())->insert($insertData);
                    

                }
                else if($threeMonthPeriod < $today){

                        $data[$key]->year                =     $year;
                        $data[$key]->ReviewPeriodEndDate =     date("Y-m-t", strtotime($threeMonthPeriodEndDate));
                        $data[$key]->ReviewPeriod        =    '3months';
                        if(count($reviewDataThreeMonths) == 0){

                            $data[$key]->ReviewPeriod    =    '3months';
                            $data[$key]->QReviewStatus   =    'To Be Completed';
                            $data[$key]->CReviewStatus   =    'To Be Completed';
                        }
                        else{
                            if($reviewDataThreeMonths[0]->ReviewQualityStatus == 1 && $reviewDataThreeMonths[0]->ReviewCustomerStatus == 1){
                                unset($data[$key]);
                                continue;
                            }else{
                                $data[$key]->ReviewPeriod        =    '3months';
                                if($reviewDataThreeMonths[0]->ReviewQualityStatus == 1){
                                    $data[$key]->QReviewStatus   =    'Completed';
                                }else{
                                    $data[$key]->QReviewStatus   =    'To Be Completed';
                                }
                                if($reviewDataThreeMonths[0]->ReviewCustomerStatus == 1){
                                    $data[$key]->CReviewStatus   =    'Completed';
                                }else{
                                    $data[$key]->CReviewStatus   =    'To Be Completed';
                                }
                               
                            }
                   
                        }
                         $insertData     =   array(
                                                'CompanyId'           => $data[$key]->CompanyId, 
                                                'CrmCompanyId'        => $data[$key]->CrmCompanyId,
                                                'CompanyName'         => $data[$key]->CompanyName,
                                                'ReviewPeriod'        => $data[$key]->ReviewPeriod,    
                                                'QReviewStatus'       => $data[$key]->QReviewStatus,
                                                'CReviewStatus'       => $data[$key]->CReviewStatus,
                                                'ReviewPeriodEndDate' => $data[$key]->ReviewPeriodEndDate,
                                                'SeniorManager'       => $data[$key]->SeniorManager,
                                                'JuniorManager'       => $data[$key]->JuniorManager,
                                                'PlcSeniorManagerId_FK' => $data[$key]->PlcSeniorManagerId_FK,
                                                'year'                 => $data[$key]->year

                                            );
                       
                        $resultTemp     =   (new \App\Models\temp_compModel())->insert($insertData);
                }
                else{
                        unset($data[$key]);
                    }
            }
            $fields          = (new \App\Models\temp_compModel())->getSelectString((new \App\Models\temp_compModel())->allowedFields, (new \App\Models\temp_compModel())->table);
            $result                 =   (new \App\Models\temp_compModel())->fetchPaginated($fields,1);
            return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);    
    }

     public function issueReviewLetter(){

        $formData   = $this->request->getRawInput();
        $res        = $this->dbModel->issueReviewLetterPdf($formData);

            $status     = array('status' => 1);
    
        return json_encode($status, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);    
    }
    
    
}