<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;

/**
 * Workflow
 */
class Workflow extends \App\Controllers\BaseController
{
    protected $dbModel;
    protected $companyId;
	
	public function __construct(){

        $this->dbModel      =   new \App\Models\WorkflowModel();
    }

    public function index(){

        helper('form');
        helper('view_helper');
        
        //$data['managers']        =   (new \App\Models\CompanyModel())->getPortfolioManagers(PLC_SENIOR_MANAGER);
        //$data['accManagers']     =   (new \App\Models\CompanyModel())->getPortfolioManagers(PLC_ACCOUNT_MANAGER);

        //$data['periodYears']        =   $this->dbModel->getPeriodYears();
        //$data['periodMonths']       =   $this->dbModel->getPeriodMonths();

        $StaffModel                     =   new \App\Models\StaffModel();
        $StaffData                      =   $StaffModel->select("Id,CONCAT(FirstName,' ',LastName) as Name")
                                             ->where('RecordStatus',1)
                                             ->where('ItaxUser',1)
                                             ->get()->getResult();
       $data['StaffData']               =   $StaffData;


        $data['pageTitle'] 		    = 	lang('General.title.admin.titleworkflow.index'); 
		$data['mainContent']	    =	'admin/workflow/index';
		return view('admin/layout/layout',$data);

    }

    public function show($id = null){

        //return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        helper('form');
	    helper('view');
        $data['returns']             =   '';
        $data['documentData']             =   '';
        if($id && $id != 'new'){
            if(!is_numeric($id))$id=base64_decode($id);
	       $returns                  =   $this->dbModel->fetch($id);

           if($returns->data->ReturnClientSource == 'UMBRELLA'){
              $contratorID          =   $returns->data->ReturnClientSourceId_FK;
              $where                =   array('ContractorId' => $contratorID,'BankPrimary' => 1, 'RecordStatus' => 1); 
              $BankData             =   $this->dbModel->customFetch('contractorbank','BankIBAN,BankBIC',$where)->getRow();
              $returns->data->ClientIBAN  =  isset($BankData->BankIBAN)?$BankData->BankIBAN:'';
              $returns->data->ClientBIC   =  isset($BankData->BankBIC)?$BankData->BankBIC:'';
            }

            if($returns->data->ReturnClientSource == 'UMBRELLA'){
                $contratorID          =   $returns->data->ReturnClientSourceId_FK;
                $where                =   array('Id' => $contratorID); 
                $ContractorData       =   $this->dbModel->customFetch('contractors','ContractorEmail',$where)->getRow();
                $returns->data->ReturnUserEmail = $ContractorData->ContractorEmail;
            }

            if($returns->data->ReturnClientSource == 'PSC'){
                $Select       =    "crm_companies.CompanyEmail,plc_employees.EmployeeEmail as PLCEmail";
                $whereC       =    " plc_employees.EmployeeId = ".$returns->data->ReturnClientSourceId_FK." and plc_employees.RecordStatus = 1";
                $join         =  [
                                        [
                                            'table'     => 'plc_companies',   
                                            'condition' => 'plc_employees.EmployeeCompanyId_FK = plc_companies.CompanyId',
                                            'jointype'  => 'left'
                                        ],
                                        [
                                            'table'     => 'crm_companies',   
                                            'condition' => 'plc_companies.CrmCompanyId = crm_companies.CompanyId',
                                            'jointype'  => 'left'
                                        ],
                                    ];
                $CompanyData  =  $this->dbModel->customFetch('plc_employees',$Select,$whereC,$join)->getRow();
                $returns->data->ReturnUserEmail  =  !empty($CompanyData->PLCEmail)?$CompanyData->PLCEmail:$CompanyData->CompanyEmail;
            }

            if($returns->data->ReturnClientSource == 'PRACTICE'){
                $Select       =    "Email";
                $where        =    "itax_practice_clients.RecordStatus = 1 and Id = ".$returns->data->ReturnClientSourceId_FK;
                $ClientData =  $this->dbModel->customFetch('itax_practice_clients',$Select,$where)->getRow();
                $returns->data->ReturnUserEmail = $ClientData->Email;
            }


           //echo "<pre>";
           // print_r($returns);
           // die();

            $dmsModel               =   new \App\Models\DmsrepositoryModel();
            $documentData           =   $dmsModel->select('DocumentType,count(Id) as cnt')
                                         ->where('ReturnId',$id)
                                         ->where('RecordStatus',1)
                                         ->groupBy('DocumentType')
                                         ->get()->getResult();
           $data['documentData']    =   $documentData;

           $type                    =   ['TAX_CREDIT_CERTIFICATE','SEARCH_FOR_LESSREPORT','PREPOPULATED_FORM11','LONG_CHECKLIST','SHORT_CHECKLIST','CLIENT_WORKING_PAPERS','CLIENT_ADVICE_LETTER','DRAFT_FORM_11','REVIEWER_NOTES','REVENUE_ACKNOWLEDGEMENT','NET_LIABILITY_STATEMENT','REVENUE_ASSESSMENT','EMPLOYMENT_INCOME_SUMMARY','UPDATED_ROS_FORM_11','SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT','SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE','RENTAL_INCOME_EXPENDITURE_ACCOUNT','RENTAL_CAPITAL_ALLOWANCES_SCHEDULE','AGENT_LINK_FORM','CHARGES_AND_PAYMENTS','SOLE_TRADER_FIXED_ASSET_SCHEDULE'];
                $otherDocData       =   $dmsModel->select('*')
                                        ->whereNotIn('DocumentType', $type) 
                                        ->where('ReturnId',$id)
                                        ->where('RecordStatus',1)
                                        ->get()->getResult();
           $data['otherDocData']    =   $otherDocData;

           $data['returns']         =   $returns->data;
           $data['pageTitle']       =   lang('General.title.admin.titleworkflow.show'); 
           $data['mainContent']     =   'admin/workflow/work';
        }else{
            $data['pageTitle']      =   lang('General.title.admin.titleworkflow.show'); 
            $data['mainContent']    =   'admin/workflow/show';
        }
	    

       return view('admin/layout/layout',$data);
    }

    public function create(){

        $formData               =   $this->request->getPost();
        $where                      =   array('ReturnYear' => $formData['Year'],'ReturnClientSource' => $formData['Type'], 'RecordStatus' => 1);          
        $existingRecords            =   $this->dbModel->customFetch('itax_returns','Id',$where);       
        if(!($existingRecords->getResult())){ 
            
            $data = $this->dbModel->createItaxReturns($formData);
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }else{
            $data['status']         =   0;
            $data['data']           =   '';
            $data['message']        =   'Already exists for the year and type!';         
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
        }

    }
    public function createIndividual(){

        $formData               =   $this->request->getPost();
        // print_r($formData);
        // die();
        
            
            $data = $this->dbModel->createItaxReturnsIndividual($formData);
             //print_r($data);
        //die();
            if($data['result'] == 'exist'){
                $data['status']         =   0;
                $data['data']           =   '';
                $data['message']        =   'User already existing with same Email Id!';         
                return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
            }else{
                return json_encode($data['result'], JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
            }
       

    }

    public function upload(){

        $formData   =   $this->request->getPost();
        // $files      =   $_FILES['files'];
        // print_r($files);
        // print_r($formData);
        // die();
        $dmsModel               =   new \App\Models\DmsrepositoryModel();
        $documentData           =   $dmsModel->select('count(Id) as cnt')
                                         ->where('DocumentType',$formData['DOC_TYPE'])
                                         ->where('ReturnId',$formData['RETURNS_ID'])
                                         ->where('RecordStatus',1)
                                         ->get()->getRow();

        if($documentData->cnt == 0){

            $PATH = 'ITAX/'.$formData['RETURNS_YEAR'].'/'.$formData['RETURNS_ID'];
            $upload = json_decode(parent::fileUpload($formData['DOC_TYPE'],$PATH));
            if($upload->fileUploadStatus == 1){
                helper('auth');
                $isAdminLoggedIn                    =   IsAdminLoggedIn();
                $loggedUser                         =   $isAdminLoggedIn ? session()->get('itax_adminUserID') : ITAX_USERID;
                $fileArray                          =   explode('/',$upload->FULL_PATH);
                $OriginalFileName                   =   end($fileArray);
                $displayName                        =   explode('_',$OriginalFileName);
                $displayName                        =   end($displayName);
                $dmsData['ReturnId']                =   $formData['RETURNS_ID']; 
                $dmsData['DocumentType']            =   $formData['DOC_TYPE']; 
                $dmsData['OriginalFileName']        =   $displayName;
                $dmsData['DocFilePath']             =   $upload->FULL_PATH;
                $dmsData['DocumentReceivedDate']    =   date('Y-m-d H:i:s');        
                $dmsData['CreatedDate']             =   date('Y-m-d H:i:s');        
                $dmsData['CreatedBy']               =   $loggedUser;        
                $dmsData['LastModifiedBy']          =   $loggedUser;        
                $dmsData['ReceiptDate']             =   date('Y-m-d');   

                if($formData['DOC_TYPE'] == 'WORK_COMMENCEMENT_OTHER_DOC' && $formData['WorkCommencementOtherDocType'] == 1){
                    $dmsData['DocumentType']        =   'SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT'; 
                }else if($formData['DOC_TYPE'] == 'WORK_COMMENCEMENT_OTHER_DOC' && $formData['WorkCommencementOtherDocType'] == 2){
                    $dmsData['DocumentType']        =   'SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE';
                }else if($formData['DOC_TYPE'] == 'WORK_COMMENCEMENT_OTHER_DOC' && $formData['WorkCommencementOtherDocType'] == 3){
                    $dmsData['DocumentType']        =   'RENTAL_INCOME_EXPENDITURE_ACCOUNT';
                }else if($formData['DOC_TYPE'] == 'WORK_COMMENCEMENT_OTHER_DOC' && $formData['WorkCommencementOtherDocType'] == 4){
                    $dmsData['DocumentType']        =   'RENTAL_CAPITAL_ALLOWANCES_SCHEDULE';
                }
                else if($formData['DOC_TYPE'] == 'WORK_COMMENCEMENT_OTHER_DOC' && $formData['WorkCommencementOtherDocType'] == 5){
                    $dmsData['DocumentType']        =   'SOLE_TRADER_FIXED_ASSET_SCHEDULE';
                }

                $upload->data                       =   (new \App\Models\DmsrepositoryModel())->create($dmsData,1);
                $upload->data->data->displayName    =   $displayName;
                if($formData['DOC_TYPE'] == 'LONG_CHECKLIST' || $formData['DOC_TYPE'] == 'SHORT_CHECKLIST'){
                    $formData['ReturnStatus']           =   'Checklist Received';
                    $formData['ChecklistReceivedBy']    =   $loggedUser;
                    $formData['ChecklistReceivedAt']    =   date('Y-m-d H:i:s');
                }
                $formData[$formData['DOC_TYPE']]    =   1;
                if($formData['DOC_TYPE'] == 'WORK_COMMENCEMENT_OTHER_DOC'){
                    $formData['WORK_COMMENCEMENT_OTHER_DOC_UploadedBy']    =   $loggedUser;
                    $formData['WORK_COMMENCEMENT_OTHER_DOC_UploadedAt']    =   date('Y-m-d H:i:s');
                    $formData[$formData['DOC_TYPE']]                       =   $formData['WorkCommencementOtherDocType'];
                }

                parent::update($formData['RETURNS_ID'],$formData);
                return json_encode($upload->data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
            }else{
                $data   =   array('status'=> 0);
                return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
            }  
        }else{
            $formData['data'] =  'exists';
            return json_encode($formData, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 
        }
    }

    public function getDocuments(){

        $requestData             =   $this->request->getRawInput();
        // print_r($requestData);
        // die();
        $dmsModel               =   new \App\Models\DmsrepositoryModel();
        
        if($requestData['type'] == 'OTHER_DOC'){
            
            $type                   =   ['TAX_CREDIT_CERTIFICATE','SEARCH_FOR_LESSREPORT','PREPOPULATED_FORM11','LONG_CHECKLIST','SHORT_CHECKLIST','CLIENT_WORKING_PAPERS','CLIENT_ADVICE_LETTER','DRAFT_FORM_11','REVIEWER_NOTES','REVENUE_ACKNOWLEDGEMENT','NET_LIABILITY_STATEMENT','REVENUE_ASSESSMENT','FEES_STATEMENT','EMPLOYMENT_INCOME_SUMMARY','UPDATED_ROS_FORM_11','SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT','SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE','RENTAL_INCOME_EXPENDITURE_ACCOUNT','RENTAL_CAPITAL_ALLOWANCES_SCHEDULE','CHARGES_AND_PAYMENTS','AGENT_LINK_FORM','SOLE_TRADER_FIXED_ASSET_SCHEDULE'];

                $documentData                   =   $dmsModel->select('*')
                                                     ->whereNotIn('DocumentType', $type) 
                                                     ->where('ReturnId',$requestData['RETURNS_ID'])
                                                     ->where('RecordStatus',1)
                                                     ->get()->getResult();
        }
        else if($requestData['type'] == 'ATTACH_DOC'){

            //$type                   =   ['TAX_CREDIT_CERTIFICATE','SEARCH_FOR_LESSREPORT','PREPOPULATED_FORM11','LONG_CHECKLIST','SHORT_CHECKLIST','CLIENT_WORKING_PAPERS','CLIENT_ADVICE_LETTER','DRAFT_FORM_11','REVIEWER_NOTES','REVENUE_ACKNOWLEDGEMENT','NET_LIABILITY_STATEMENT','REVENUE_ASSESSMENT','EMPLOYMENT_INCOME_SUMMARY'];

            $documentData           =   $dmsModel->select('*')
                                                     ->where('ReturnId',$requestData['RETURNS_ID'])
                                                     ->where('RecordStatus',1)
                                                     ->get()->getResult();
        }else{       
            $documentData           =   $dmsModel->select('*')
                                         ->where('DocumentType',$requestData['type'])
                                         ->where('ReturnId',$requestData['RETURNS_ID'])
                                         ->where('RecordStatus',1)
                                         ->get()->getResult();
        }
        return json_encode($documentData, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);     
    }

    public function update($id = null, $requestData = ''){

        $requestData            =   $this->request->getRawInput();
        //  print_r($formData);
        // die();

        $where                      =   array('ReturnYear' => $requestData['Year'],'ReturnClientSource' => $requestData['Type']);          
        $existingRecords            =   $this->dbModel->customFetch('itax_returns','Id',$where);       
        if(!($existingRecords->getResult())){ 
            $result = $this->dbModel->updateData($id,$requestData);
            return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }else{
            $data   =   array('status'=> 0);            
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
        }
	}

    public function deleteDoc(){

        $requestData            =   $this->request->getRawInput();
        $dmsModel                   =   new \App\Models\DmsrepositoryModel();
        //$where                      =   array('Id' => $requestData['DMS_ID'],'ReturnId' => $requestData['RETURNS_ID']);  
        $updateData['RecordStatus']   =   0;        
       
        $result = $dmsModel->updateData($requestData['DMS_ID'],$updateData);
        if($result){
            return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }else{
            $data   =   array('status'=> 0);            
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
        }
    }
    public function updateClientNote(){
        $requestData            =   $this->request->getRawInput();
        $id=$requestData['RETURNS_ID'];
        $updateData['ClientNotes']=$requestData['Note'];
        $result = $this->dbModel->updateData($id,$updateData);
        if($result){
            return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }else{
            $data   =   array('status'=> 0);            
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
        }
    }
    public function updateStatus(){

        $requestData                                =   $this->request->getRawInput();
        // print_r($requestData);die();
        // echo pickerToSql($requestData['ClientConfirmedDate']);
        $isAdminLoggedIn                            =   IsAdminLoggedIn();
        $loggedUser                                 =   $isAdminLoggedIn ? session()->get('itax_adminUserID') : ITAX_USERID;
        $mail = '';
        helper('view');
        $documentsUploaded                          =   $this->checkDocuments($requestData['ReturnStatus'],$requestData['RETURNS_ID']);
        if($requestData['ReturnStatus'] == 'Prep Tasks Completed'){

            $Sepautils = new \App\Libraries\Sepautils();

            if($requestData['ClientIBAN']){  
                $iban = $requestData['ClientIBAN'];                 
                $validIBAN = $Sepautils->ibanValidate($iban);
                if(!$validIBAN){
                    $data  =  array('status'=> 3,'message'=> 'Invalid IBAN');
                    return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);                     
                }
            }

            //print_r($documentsUploaded);die();
            $requestData['ClientConfirmedDate']     =   pickerToSql($requestData['ClientConfirmedDate']);
            $requestData['PrepTasksCompletedBy']    =   $loggedUser;
            $requestData['PrepTasksCompletedAt']    =   date('Y-m-d H:i:s');
            if($requestData['TAX_CREDIT_CERTIFICATE_UNAVAILABLE'] == -1){
                $TAX_CREDIT_CERTIFICATE                 =   true;
                $requestData['TAX_CREDIT_CERTIFICATE']  =   $requestData['TAX_CREDIT_CERTIFICATE_UNAVAILABLE']; 
            }else{
                $TAX_CREDIT_CERTIFICATE                 =   false;
            }
            if($requestData['EMPLOYMENT_INCOME_SUMMARY_UNAVAILABLE'] == -1){
                $EMPLOYMENT_INCOME_SUMMARY                  =   true;
                $requestData['EMPLOYMENT_INCOME_SUMMARY']   =   $requestData['EMPLOYMENT_INCOME_SUMMARY_UNAVAILABLE']; 
            }else{
                $EMPLOYMENT_INCOME_SUMMARY                  =   false;
            }
            if($requestData['SEARCH_FOR_LESSREPORT_UNAVAILABLE'] == -1){
                $SEARCH_FOR_LESSREPORT                  =   true;
                $requestData['SEARCH_FOR_LESSREPORT']   =   $requestData['SEARCH_FOR_LESSREPORT_UNAVAILABLE']; 
            }else{
                $SEARCH_FOR_LESSREPORT                  =   false;
            }
            if($requestData['PREPOPULATED_FORM11_UNAVAILABLE'] == -1){
                $PREPOPULATED_FORM11                    =   true;
                $requestData['PREPOPULATED_FORM11']     =   $requestData['PREPOPULATED_FORM11_UNAVAILABLE']; 
            }else{
                $PREPOPULATED_FORM11                    =   false;
            }
            if($requestData['CHARGES_AND_PAYMENTS_UNAVAILABLE'] == -1){
                $CHARGES_AND_PAYMENTS                  =   true;
                $requestData['CHARGES_AND_PAYMENTS']   =   $requestData['CHARGES_AND_PAYMENTS_UNAVAILABLE']; 
            }else{
                $CHARGES_AND_PAYMENTS                  =   false;
            }
            if(($TAX_CREDIT_CERTIFICATE == true || $documentsUploaded['TAX_CREDIT_CERTIFICATE'] > 0)  && ($EMPLOYMENT_INCOME_SUMMARY == true || $documentsUploaded['EMPLOYMENT_INCOME_SUMMARY'] > 0) && ($SEARCH_FOR_LESSREPORT == true  || $documentsUploaded['SEARCH_FOR_LESSREPORT'] > 0) && ($PREPOPULATED_FORM11 == true ||  $documentsUploaded['PREPOPULATED_FORM11'] > 0) && ($CHARGES_AND_PAYMENTS == true ||  $documentsUploaded['CHARGES_AND_PAYMENTS'] > 0) ){
                $documentsUploaded                              =   true;
            }else{
                $documentsUploaded                              =   'false';
            }
            // print_r($documentsUploaded);die();
        }else if($requestData['ReturnStatus'] == 'Ready for Review'){

            $requestData['CoverEmailTemplate2']             =    $requestData['CoverEmailTemplate'];
            $requestData['PreliminaryTaxApplicable2']       =    $requestData['PreliminaryTaxApplicable'];
            $requestData['ReturnOutcomeAmount2']            =    $requestData['ReturnOutcomeAmount'];
            $requestData['deregistrationfromIncome2']       =    $requestData['deregistrationfromIncome'];
            
            $requestData['PreliminaryTax']                  =    str_replace(",","",$requestData['PreliminaryTax']);
            $requestData['BalanceTaxPayable']               =    str_replace(",","",$requestData['BalanceTaxPayable']);
            $requestData['PreliminaryTaxNext']              =    str_replace(",","",$requestData['PreliminaryTaxNext']);
            $requestData['TotalPaymentDueRevenue']          =    str_replace(",","",$requestData['TotalPaymentDueRevenue']);
            
            $requestData['PreliminaryTaxReview']            =    $requestData['PreliminaryTax'];
            $requestData['BalanceTaxPayableReview']         =    $requestData['BalanceTaxPayable'];
            $requestData['PreliminaryTaxNextReview']        =    $requestData['PreliminaryTaxNext'];
            $requestData['TotalPaymentDueRevenueReview']    =    $requestData['TotalPaymentDueRevenue'];
            $requestData['NetPositionReview']               =    $requestData['NetPosition'];
            $requestData['is_subsequent']                   =    $requestData['IsSubsiquent'];

            if(isset($requestData['CLIENT_ADVICE_LETTER_UNAVAILABLE'])){
                $requestData['CLIENT_ADVICE_LETTER']            =   $requestData['CLIENT_ADVICE_LETTER_UNAVAILABLE']; 
            }
            $requestData['ReadyforReviewBy']                =   $loggedUser;
            $requestData['ReadyforReviewAt']                =   date('Y-m-d H:i:s');
        }else if($requestData['ReturnStatus'] == 'Review Action Points'){
            $requestData['ReviewActionPointsBy']            =   $loggedUser;
            $requestData['ReviewActionPointsAt']            =   date('Y-m-d H:i:s');
        }else if($requestData['ReturnStatus'] == 'Passed Review'){
            $requestData['PassedReviewBy']                  =   $loggedUser;
            $requestData['PassedReviewAt']                  =   date('Y-m-d H:i:s');
        }else if($requestData['ReturnStatus'] == 'Sent to Client'){
            $docID                  =   $requestData['DocID'];
            $docIDs                 =   explode('***',$docID);
            $dmsModel               =   new \App\Models\DmsrepositoryModel();
            $documentData           =   $dmsModel->select('count(id) as DocCount')
                                        ->whereIn('Id',$docIDs)
                                        ->where('ReturnId',$requestData['RETURNS_ID'])
                                        ->where('DocumentType','DRAFT_FORM_11')
                                        ->where('RecordStatus',1)
                                        ->get()->getRow();

            if($documentData->DocCount < 1){
                $documentsUploaded                              =   false;
            }else{
                $documentsUploaded                              =   true;
                $requestData['SenttoClientBy']                  =   $loggedUser;
                $requestData['SenttoClientAt']                  =   date('Y-m-d H:i:s');
                $mail = $this->dbModel->sendMail($requestData);
            }
            
        }else if($requestData['ReturnStatus'] == 'Filed with Revenue'){
            $requestData['FiledwithRevenueBy']              =   $loggedUser;
            $requestData['FiledwithRevenueAt']              =   date('Y-m-d H:i:s');
            $requestData['DateApprovalReceived']            =   pickerToSql($requestData['DateApprovalReceived']);
            $mail = $this->dbModel->sendMail($requestData);
        }else if($requestData['ReturnStatus'] == 'Action reqd from Revenue assement'){
            $requestData['ActionRevenueAssementBy']         =   $loggedUser;
            $requestData['ActionRevenueAssementAt']         =   date('Y-m-d H:i:s');
        }else if($requestData['ReturnStatus'] == 'Post Filing Task Completed'){
            $requestData['PostFilingTaskCompletedBy']       =   $loggedUser;
            $requestData['PostFilingTaskCompletedAt']       =   date('Y-m-d H:i:s');
            $mail = $this->dbModel->sendMail($requestData);
        }else if($requestData['ReturnStatus'] == 'Invoicing complete'){
            $requestData['InvoicingCompleteBy']             =   $loggedUser;
            $requestData['InvoicingCompleteAt']             =   date('Y-m-d H:i:s');
            $requestData['InvoiceIssuedDate']               =   pickerToSql($requestData['InvoiceIssuedDate']);
        }else if($requestData['ReturnStatus'] == 'Outstanding Fees'){
            $requestData['OutstandingFeesBy']               =   $loggedUser;
            $requestData['OutstandingFeesAt']               =   date('Y-m-d H:i:s');
        }else if($requestData['ReturnStatus'] == 'NO_FEE'){
            $requestData['OutstandingFeesBy']               =   $loggedUser;
            $requestData['OutstandingFeesAt']               =   date('Y-m-d H:i:s');
            $returns                                        =   $this->dbModel->fetch($requestData['RETURNS_ID'])->data;
            if($returns->ReturnStatus == 'Outstanding Fees'){
                if($returns->ChecklistReceivedAt != ''){
                    $requestData['ReturnStatus']    = 'Checklist Received';
                }else if($returns->ChecklistSentDate != ''){
                    $requestData['ReturnStatus']    = 'Checklist Outstanding';
                }else {
                    $requestData['ReturnStatus']    = 'No Work Commenced';
                }
            }else{
                unset($requestData['ReturnStatus']);
            }
            // print_r($returns);
            // die();  
        }else if($requestData['ReturnStatus'] == 'Not Required File Return'){
            $requestData['NotRequiredFileReturnBy']               =   $loggedUser;
            $requestData['NotRequiredFileReturnAt']               =   date('Y-m-d H:i:s');
        }
        $requestData['ModifiedBy']                          =   $loggedUser;
        $requestData['ModifiedAt']                          =   date('Y-m-d H:i:s');
        if($mail != ''){
            $requestData['KEY']                             =   $mail;
        }
        if($documentsUploaded == 'true'){
            $result                                         =   $this->dbModel->updateData($requestData['RETURNS_ID'],$requestData);
        }else{
            $data   =   array('status'=> 2);            
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 
        }
        
        if($result){
            return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }else{
            $data   =   array('status'=> 0);            
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
        }
    }
    public function getTemplate(){
        $requestData                                =   $this->request->getRawInput();
        // print_r($requestData);
        // die();
        //category,Type,PreliminaryTax,EmailTemplate
        $template               =   $this->dbModel->getTemplate($requestData);
        $documentData           =   ''; 

        if($requestData['ReturnStatus']=='Sent to Client')
        {
            $dmsModel               =   new \App\Models\DmsrepositoryModel();
            $docID                  =   $requestData['DocID'];
            $docIDs                 =   explode('***',$docID);
            $documentData           =   $dmsModel->select('OriginalFileName as DisplayName')
                                                     ->where('ReturnId',$requestData['RETURNS_ID'])
                                                     ->where('RecordStatus',1)
                                                     ->whereIn('Id',$docIDs)
                                                     ->get()->getResultArray();
            // print_r($documentData);die();
        }
        // $files=$documentData.split('_');
        $template['status']     =   1;
        $template['files']      =   $documentData;
                  
        return json_encode($template, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 
    }

    public function checkDocuments($status = '',$ReturnsId = ''){ 

        $requestData                                =   $this->request->getRawInput();
        if($status == '' || $ReturnsId == ''){
            return false;
        }
        $returns                  =   $this->dbModel->fetch($ReturnsId)->data;
        $docsCount                =   0;
        $docsCount1                =   0;
        $docsCount2                =   0;
        $docsCount3                =   0;
        $docsCount4                =   0;
        $docsCount5                =   0;
        $docsCount6                =   0;
        $docsCount7                =   0;
        if($status == 'Prep Tasks Completed'){
            ($returns->TAX_CREDIT_CERTIFICATE > 0)?$docsCount1++:'';
            ($returns->EMPLOYMENT_INCOME_SUMMARY > 0)?$docsCount2++:'';
            ($returns->SEARCH_FOR_LESSREPORT > 0)?$docsCount3++:'';
            ($returns->PREPOPULATED_FORM11 > 0)?$docsCount4++:'';
            ($returns->LONG_CHECKLIST > 0)?$docsCount5++:'';
            ($returns->SHORT_CHECKLIST > 0)?$docsCount6++:'';
            ($returns->CHARGES_AND_PAYMENTS > 0)?$docsCount7++:'';
            $data['TAX_CREDIT_CERTIFICATE']     =   $docsCount1;
            $data['EMPLOYMENT_INCOME_SUMMARY']  =   $docsCount2;
            $data['SEARCH_FOR_LESSREPORT']      =   $docsCount3;
            $data['PREPOPULATED_FORM11']        =   $docsCount4;
            $data['CHARGES_AND_PAYMENTS']       =   $docsCount7;
            return $data;
        }else if($status == 'Ready for Review'){
            ($returns->CLIENT_WORKING_PAPERS)?$docsCount++:'';
            ( ($returns->CLIENT_ADVICE_LETTER)||( isset($requestData['CLIENT_ADVICE_LETTER_UNAVAILABLE']) && $requestData['CLIENT_ADVICE_LETTER_UNAVAILABLE'] == -1) ) ?$docsCount++:'';
            ($returns->DRAFT_FORM_11)?$docsCount++:'';
            return ($docsCount == 3)?true:false;
        }else if($status == 'Ready for Review'){
            ($returns->CLIENT_WORKING_PAPERS)?$docsCount++:'';
            ($returns->CLIENT_ADVICE_LETTER)?$docsCount++:'';
            ($returns->DRAFT_FORM_11)?$docsCount++:'';
            return ($docsCount == 3)?true:false;
        }else if($status == 'Passed Review With Notes'){
            ($returns->REVIEWER_NOTES)?$docsCount++:'';
            return ($docsCount == 1)?true:false;
        }else if($status == 'Sent to Client'){
            // ($returns->RETURN_DOCUMENTS)?$docsCount++:'';
            // return ($docsCount == 1)?true:false;
            return true;
        }else if($status == 'Filed with Revenue'){
            ($returns->REVENUE_ACKNOWLEDGEMENT)?$docsCount++:'';
            //($returns->NET_LIABILITY_STATEMENT)?$docsCount++:'';
            return ($docsCount == 1)?true:false;
        }else if($status == 'Post Filing Task Completed'){
            ($returns->REVENUE_ASSESSMENT)?$docsCount++:'';
            return ($docsCount == 1)?true:false;
        }else if($status == 'Post Filing Task Completed'){
            ($returns->REVENUE_ASSESSMENT)?$docsCount++:'';
            return ($docsCount == 1)?true:false;
        }else if($status == 'Invoicing complete'){
            return true;
        }else if($status == 'Outstanding Fees'){
            return true;
        }else if($status == 'NO_FEE'){
            return true;
        }else if($status == 'Not Required File Return'){
            return true;
        }else if($status == 'Passed No Review'){
            return true;
        }else if($status == 'Passed Review Without Notes'){
            return true;
        }else if($status == 'Review Action Points'){
            return true;
        }
        // print_r($returns);
        // die();

    }



	public function paginate(){ 

        $request    =   \Config\Services::request();
        $meta       =   $request->getPost();
        // print_r($meta);die();

        if($meta['file'] == 'excel'){
            $meta['pagination']['Nolimit']  =   1;
        }

        $sessionData['ReturnClientSource']          =  isset($meta['ReturnClientSource'])?$meta['ReturnClientSource']:((session()->get('ReturnClientSource') != '')?session()->get('ReturnClientSource'):'');
        $sessionData['ReturnYear']                  =  isset($meta['ReturnYear'])?$meta['ReturnYear']:((session()->get('ReturnYear') != '')?session()->get('ReturnYear'):'');
        $sessionData['ReturnStatus']                =  isset($meta['ReturnStatus'])?$meta['ReturnStatus']:((session()->get('ReturnStatus') != '')?session()->get('ReturnStatus'):'');
        $sessionData['ReturnType']                  =  isset($meta['ReturnType'])?$meta['ReturnType']:((session()->get('ReturnType') != '')?session()->get('ReturnType'):'');
        $sessionData['Assignee']                    =  isset($meta['Assignee'])?$meta['Assignee']:((session()->get('Assignee') != '')?session()->get('Assignee'):'');
        $sessionData['MarkAsUrgent']                =  isset($meta['MarkAsUrgent'])?$meta['MarkAsUrgent']:((session()->get('MarkAsUrgent') != '')?session()->get('MarkAsUrgent'):'');
        session()->set($sessionData);

        if(session()->get('ReturnClientSource') == 'ALL'){
            $query  = array('ReturnYear' => session()->get('ReturnYear'));
        }else{
            $query  = array('ReturnClientSource' => session()->get('ReturnClientSource'),'ReturnYear' => session()->get('ReturnYear'));
        }
        if(session()->get('ReturnStatus') != ''){
            $query['ReturnStatus'] = session()->get('ReturnStatus');
        }
        if(session()->get('ReturnType') != ''){
            $query['ReturnType'] = session()->get('ReturnType');
        }
        if(session()->get('Assignee') != ''){
            $query['Assignee'] = session()->get('Assignee');
        }
        if(session()->get('MarkAsUrgent') == 1){
            $query['MarkAsUrgent'] = 1;
        }
        if(isset($meta['query']) && is_array($meta['query'])){
            $meta['query'] =  array_merge($meta['query'],$query);
        }else{
            $meta['query'] =  $query;
        }

        if(session()->get('ReturnStatus')=='Checklist Received' && !isset($meta['sort']))
        {
            $meta['sort']=array(
                'field' => 'ChecklistReceivedAt',
                'sort'  =>  'asc'
            );
        }
        
        //print_r($meta);die();
       // $fields     = $this->dbModel->getSelectString($this->dbModel->allowedFields, $this->dbModel->table);
        if($meta['file'] == 'excel'){
            $fields      = "itax_returns.Id,ReturnUserFirstName,ReturnUserLastName,ReturnUserEmail,ReturnUserPps,ReturnClientSource,ReturnStatus,ReturnContractorStatus,ReturnType,itax_returns.CompanyName,ChecklistReceivedAt,ClientNotes,ReturnOutcomeAmount,ReturnOutcomeAmount2,CoverEmailTemplate2,itax_returns.ReturnYear,itax_returns.RecordStatus,itax_returns.Assignee,itax_returns.MarkAsUrgent";
        }else{
            $fields     = $this->dbModel->getSelectString($this->dbModel->allowedFields, $this->dbModel->table);
        }
        $fields     .= ",CONCAT(users.FirstName,' ',users.LastName) as AssigneeName";
        //$fields = str_replace("plc_book_keeping.CreatedAt","plc_book_keeping.CreatedAt as DateRecd,plc_companies.PlcSeniorManagerId_FK, plc_companies.PlcJuniorManagerId_FK, list1.ListDesc as SeniorManager,list2.ListDesc as JuniorManager",$fields);
        if($sessionData['ReturnClientSource'] == 'PSC'){
            $fields .=  ',EmployeeSharePercent,EmployeePPS as PlcPPS,EmployeeEmail as PLCEmail,crm_companies.CompanyEmail';  
            $join   =   [
                [
                    'table'     => 'users',   
                    'condition' => 'itax_returns.Assignee = users.Id',
                    'jointype'  => 'left'
                ],
                [
                    'table'     => 'plc_employees',   
                    'condition' => 'itax_returns.ReturnClientSourceId_FK = plc_employees.EmployeeId',
                    'jointype'  => ''
                ],
                [
                    'table'     => 'plc_companies',   
                    'condition' => 'plc_employees.EmployeeCompanyId_FK = plc_companies.CompanyId',
                    'jointype'  => 'left'
                ],
                [
                    'table'     => 'crm_companies',   
                    'condition' => 'plc_companies.CrmCompanyId = crm_companies.CompanyId',
                    'jointype'  => 'left'
                ],
            ];
        }else if($sessionData['ReturnClientSource'] == 'UMBRELLA'){
            $fields .=  ',ContractorPPS as ContractorPPS,ContractorEmail as ContractorEmail';  
            $join   =   [
                [
                    'table'     => 'users',   
                    'condition' => 'itax_returns.Assignee = users.Id',
                    'jointype'  => 'left'
                ],
                [
                    'table'     => 'contractors',   
                    'condition' => 'itax_returns.ReturnClientSourceId_FK = contractors.Id' ,
                    'jointype'  => ''
                ]
            ];
        }else if($sessionData['ReturnClientSource'] == 'PRACTICE'){
            $fields .=  ',PPSNum as PracticePPS,itax_practice_clients.Email as PracticeEmail';  
            $join   =   [
                [
                    'table'     => 'users',   
                    'condition' => 'itax_returns.Assignee = users.Id',
                    'jointype'  => 'left'
                ],
                [
                    'table'     => 'itax_practice_clients',   
                    'condition' => 'itax_returns.ReturnClientSourceId_FK = itax_practice_clients.Id',
                    'jointype'  => ''
                ]
            ];
        }else{
            $fields .=  ',EmployeePPS as PlcPPS,ContractorPPS as ContractorPPS,PPSNum as PracticePPS,plc_employees.EmployeeEmail as PLCEmail,contractors.ContractorEmail as ContractorEmail,itax_practice_clients.Email as PracticeEmail,crm_companies.CompanyEmail';  
            $join   =   [
                [
                    'table'     => 'users',   
                    'condition' => 'itax_returns.Assignee = users.Id',
                    'jointype'  => 'left'
                ],
                [
                    'table'     => 'plc_employees',   
                    'condition' => 'itax_returns.ReturnClientSourceId_FK = plc_employees.EmployeeId',
                    'jointype'  => 'left'
                ],
                [
                    'table'     => 'plc_companies',   
                    'condition' => 'plc_employees.EmployeeCompanyId_FK = plc_companies.CompanyId',
                    'jointype'  => 'left'
                ],
                [
                    'table'     => 'crm_companies',   
                    'condition' => 'plc_companies.CrmCompanyId = crm_companies.CompanyId',
                    'jointype'  => 'left'
                ],
                [
                    'table'     => 'itax_practice_clients',   
                    'condition' => 'itax_returns.ReturnClientSourceId_FK = itax_practice_clients.Id',
                    'jointype'  => 'left'
                ],
                [
                    'table'     => 'contractors',   
                    'condition' => 'itax_returns.ReturnClientSourceId_FK = contractors.Id',
                    'jointype'  => 'left'
                ]
            ];
        }
        $result =   $this->dbModel->fetchPaginated($fields,1,$join,$meta);

             //$db      = \Config\Database::connect();
             //echo $db->getLastQuery();
             //die();
        if($meta['file'] == 'excel'){
            if($result->data == ''){
                $data   =   array('status' => 0);
                return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 
            }
            else{
                $data   =   (new \App\Models\WorkflowModel())->generateExcel($result->data,'WorkFlowSummary');
                return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 
            }
        }else{

            return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 
        }    
    }

    public function clearFilter(){
        $sessionData                            =   [
                                                        'ReturnClientSource'   => '',
                                                        'ReturnYear'           => '',
                                                        'ReturnStatus'         => '',
                                                    ];
        session()->set($sessionData);
        
        $result = array('status' => 1,'message' => 'Successfully Cleared', 'data' =>  '');  
        
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }

    public function assign(){
        $requestData                                =   $this->request->getRawInput();
        
        $itaxIDs            =   explode('^***^',$requestData['itaxID']);
        $data['Assignee']   =   $requestData['id'];
        foreach ($itaxIDs as $key => $id) {
            $result = $this->dbModel->updateData($id,$data);
        }

        if($result){
            $result->message = 'Assigned Successfuly!.';
            return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }else{
            $data   =   array('status'=> 0,'message' => 'Something went wrong. Please try again later.');            
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
        }
    }

    /*public function getfileurl($filekey_b64)
    {
        log_message('error','getfileurl');
        $requestData                =   $this->request->getRawInput();
        $filekey_b64                =   $requestData['fileKey'];
        $fileKey = base64_decode($filekey_b64);
        $s3=new \App\Libraries\S3();
        try 
        {
            $result = $s3->getFileURL($fileKey);
            return json_encode($result);
        } catch (\Exception $e) {
            $error[]=  $e->getMessage();
            return json_encode($error, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }
    }*/
    
    public function getFileURLByType(){

        $requestData                =   $this->request->getRawInput();
        
        $dmsModel               =   new \App\Models\DmsrepositoryModel();
        $documentData           =   $dmsModel->select('*')
                                         ->where('DocumentType',$requestData['type'])
                                         ->where('ReturnId',$requestData['RETURNS_ID'])
                                         ->where('RecordStatus',1)
                                         ->get()->getRow();
                                         
        $fileName = explode("_",$documentData->OriginalFileName);
        $fileName = end($fileName);
        $fileKey = $documentData->DocFilePath;
        $s3=new \App\Libraries\S3();
        try 
        {
            $result = $s3->getFileURL($fileKey);         
            $result['fileName'] = $fileName;
        //     print_r($result);
        // die();
            return json_encode($result);
        } catch (\Exception $e) {
            $error[]=  $e->getMessage();
            return json_encode($error, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }
    }
    
    /*public function approvebyclient($id='',$key=''){
        //log_message('error','approvedbyclient');

        $uri                =   service('uri');
        $id                 =   $uri->getSegment(2);
        $key                =   $uri->getSegment(3);
        if($id != '' && $key != '' ){
            $id                 =   base64_decode($id);
            $where              =   array('Id' => $id,'key' => $key,'ReturnStatus' => 'Sent to Client');  
            //$where            =   array('ReturnId' => $id);  
            $client             =   $this->dbModel->customFetch('itax_returns','Id',$where); 
            // $db      = \Config\Database::connect();
            // echo $db->getLastQuery();
            // die();

            if(($client->getResult())){
                $formData['ReturnStatus']               =   'Approved by Client';
                $formData['KEY']                        =   '';
                $formData['DateApprovalReceived']       =    date('Y-m-d');
                $this->dbModel->updateData($id,$formData);
                $data['pageTitle']          =   'Approval'; 
                $data['error']              =   ''; 
                $data['message']            =   'Approved Successfuly!'; 
                
            } else{
                $data['pageTitle']          =   'Approval'; 
                $data['error']              =   'Unauthorised access!'; 
                $data['message']            =   ''; 
            }  
        }else{
            $data['pageTitle']              =   'Approval';
            $data['error']                  =   'Unauthorised access!'; 
            $data['message']                =   ''; 
        }  

        return view('admin/approved',$data);  
        
    }*/

    public function approvebyclient($id='',$key=''){
        $uri                =   service('uri');
        $id1                =   $uri->getSegment(2);
        $key                =   $uri->getSegment(3);

        $id                 =   base64_decode($id1);
        $where              =   array('Id' => $id,'key' => $key, 'RecordStatus' => 1); 
        $returns            =   $this->dbModel->customFetch('itax_returns','Id,ReturnClientSource,CoverEmailTemplate2,ReturnClientSourceId_FK,ReturnYear, ClientIBAN,ClientBIC,NetPositionReview,PreliminaryTaxReview,BalanceTaxPayableReview,PreliminaryTaxNextReview,TotalPaymentDueRevenueReview,ReturnOutcomeAmount2',$where); 
        $returnData         =   $returns->getRow();
        //print_r($returnData);die();
        $data['pageTitle']  =   'Approval';
        if($id1 != '' && $key != '' ){
            if(isset($returnData)){            
                
                        $fieldsC            = "BankIBAN,BankBIC";

                        $joinC               = [
                                                    [
                                                    'table'     => 'contractorbank',
                                                    'condition' => 'contractorbank.ContractorId = contractors.Id and contractorbank.BankPrimary = 1',
                                                    'jointype'  => 'left' 
                                                    ],
                                               ];
                        $whereC                  =   array('contractors.RecordStatus' =>1 ,  'contractors.Id' => $returnData->ReturnClientSourceId_FK);
                        $result                  =   $this->dbModel->customFetch('contractors',$fieldsC,$whereC,$joinC)->getRow();

                        $data['id']                 =   $id; 
                        $data['key']                =   $key;
                        $data['pageTitle']          =   'Approval';
                        $data['message']            =   'authorised'; 
                        $data['error']              =   ''; 
                        $data['Type']               =   $returnData->ReturnClientSource;
                        $data['OutComeType']        =   $returnData->CoverEmailTemplate2;
                        $data['NetPositionReview']              =   $returnData->NetPositionReview;
                        $data['PreliminaryTaxReview']           =   $returnData->PreliminaryTaxReview;
                        $data['BalanceTaxPayableReview']        =   $returnData->BalanceTaxPayableReview;
                        $data['PreliminaryTaxNextReview']       =   $returnData->PreliminaryTaxNextReview;
                        $data['TotalPaymentDueRevenueReview']   =   $returnData->TotalPaymentDueRevenueReview;
                        $data['ReturnOutcomeAmount2']           =   $returnData->ReturnOutcomeAmount2;
                        

                        if($returnData->ReturnClientSource == 'UMBRELLA'){
                            $IBAN                   =   $result->BankIBAN;
                            $BankBIC                =   $result->BankBIC;                             
                        }else{
                            $IBAN                   =   $returnData->ClientIBAN;
                            $BankBIC                =   $returnData->ClientBIC; 
                        }

                        if(isset($IBAN ) && $IBAN != ''){
                            $IBAN = substr($IBAN, 0, 8) . str_repeat('X', strlen($IBAN) - 11) . substr($IBAN, -3);
                        }else{
                            $IBAN    =  ''; 
                        }
                        $data['BankIBAN']           =   $IBAN;
                        $data['BankBIC']            =   $BankBIC;
                        $data['ReturnYear']         =   $returnData->ReturnYear;

                        return view('admin/ApprovalConfirmation',$data);
                    
                
            }else{
                    $data['pageTitle']          =   'Approval'; 
                    $data['error']              =   'Unauthorised access!'; 
                    $data['message']            =   ''; 
            }
        }else{
            $data['pageTitle']              =   'Approval';
            $data['error']                  =   'Unauthorisedddsd access!'; 
            $data['message']                =   ''; 
        } 
        return view('admin/ApprovalConfirmation',$data);
    }

    public function approvedSuccess(){
        $request      =   \Config\Services::request();
        $meta         =   $request->getPost();
        //print_r($meta);die();
        $id           =   $meta['Id'];
        $key          =   $meta['key'];
        $ApprovalType =   $meta['ApprovalType'];
        $PaymentDate  =   $meta['PaymentDate'];
        $ApprovalType =   isset($ApprovalType)?$ApprovalType:'';
        $PaymentDate  =   (isset($PaymentDate) && $PaymentDate != '')?date('Y-m-d',strtotime($PaymentDate)):null;

        $FileAndPayApprovalType     =   isset($meta['FileAndPayApprovalType'])?$meta['FileAndPayApprovalType']:null;
        $FileAndPayAlternateAmount  =   isset($meta['FileAndPayAlternateAmount'])?$meta['FileAndPayAlternateAmount']:null;
        if($FileAndPayAlternateAmount){
            $FileAndPayAlternateAmount  =   str_replace(',', '', $FileAndPayAlternateAmount);
        }
        
        if($id != '' && $key != '' ){
            $id                 =   $id;
            $where              =   "Id = ".$id." and key ='".$key."' and ReturnStatus in ('Sent to Client','Client Queries')";
            //$where              =   array('Id' => $id,'key' => $key,'ReturnStatus' => 'Sent to Client');  
            //$where            =   array('ReturnId' => $id);  
            $returns            =   $this->dbModel->customFetch('itax_returns','Id,ReturnClientSource,CoverEmailTemplate2,NetPositionReview',$where); 
            // $db      = \Config\Database::connect();
            // echo $db->getLastQuery();
            // die();
            $returnData         =   $returns->getRow();
            if(isset($returnData)){
                
                    $content                                =   '';

                    $formData['ReturnStatus']               =   'Approved by Client';
                    $formData['KEY']                        =   '';
                    $formData['PaymentDateByClient']        =   $PaymentDate;
                    $formData['ApprovalType']               =   $ApprovalType;
                    $formData['DateApprovalReceived']       =   date('Y-m-d');
                    $formData['FileAndPayApprovalType']     =   $FileAndPayApprovalType;
                    $formData['FileAndPayAlternateAmount']  =   $FileAndPayAlternateAmount;                    


                    $this->dbModel->updateData($id,$formData);

                    $data['pageTitle']          =   'Approval'; 
                    $data['error']              =   ''; 
                    $data['message']            =   'Approved Successfuly!';
                    $data['Type']               =   $returnData->ReturnClientSource;
                    $data['OutComeType']        =   $returnData->CoverEmailTemplate2;
                    $data['ApprovalType']       =   $ApprovalType;

                    $OutComeType                =   $returnData->CoverEmailTemplate2;
                    $NetPositionReview          =   $returnData->NetPositionReview;
                    $content                    =   '';                  

                  if((($NetPositionReview != '' && $NetPositionReview == 'Payment Required') || ($NetPositionReview == '' && $OutComeType == 'Liability')) && $ApprovalType == 'File & Pay' ){
                            $content .= '<P class="p28 ft22Black text-center">We have received your request to: File and Pay</P>
                                        <p class="p32 ft22Green text-center">File and Pay Your Tax Return</p>
                                        <P class="p36 ft19 text-center">Our team will now file your return with Revenue and instruct them to debit the liability on the date you indicated. Once this is completed we will send you a Revenue acknowledgement of the submission for your records. If you have any questions, please get in touch with the team on <a href="mailto:incometax@fenero.ie">incometax@fenero.ie</a> or 01 6877400.</P>';
                    }else if((($NetPositionReview != '' && $NetPositionReview == 'Payment Required') || ($NetPositionReview == '' && $OutComeType == 'Liability')) && $ApprovalType == 'File Only'){
                            $content            .=   '<P class="p28 ft22Black text-center">We have received your request to: File Only</P><p class="p32 ft22Green text-center">File Your Tax Return</p>
                                        <P class="p36 ft19 text-center">Our team will now file your return with Revenue. Once this is completed we will send you a Revenue acknowledgement of the submission for your records. <u>IMPORTANT: You must arrange to pay the liability to Revenue on or before 31st October to avoid interest and late fees.</u> If you have any questions, please get in touch with the team on <a href="mailto:incometax@fenero.ie">incometax@fenero.ie</a> or 01 6877400.</P>';
                    }else if(($NetPositionReview != '' && $NetPositionReview == 'Refund Due') || ($NetPositionReview == '' && $OutComeType == 'Refund')){
                            $content            .=   '<P class="p28 ft22Black text-center">We have received your request to</P><p class="p32 ft22Green text-center">File Your Tax Return</p>
                                        <P class="p36 ft19 text-center">Our team will now file your return with Revenue. Once this is completed we will send you a Revenue acknowledgement of the submission for your records. If you have any questions, please get in touch with the team on <a href="mailto:incometax@fenero.ie">incometax@fenero.ie</a> or 01 6877400.</P>';
                    }else if(($NetPositionReview != '' && $NetPositionReview == 'Payment Not Required') || ($NetPositionReview == '' && $OutComeType == 'NoLiRe')){
                            $content            .=   '<P class="p28 ft22Black text-center">We have received your request to</P><p class="p32 ft22Green text-center">File Your Tax Return</p>
                                        <P class="p36 ft19 text-center">Our team will now file your return with Revenue. Once this is completed we will send you a Revenue acknowledgement of the submission for your records. If you have any questions, please get in touch with the team on <a href="mailto:incometax@fenero.ie">incometax@fenero.ie</a> or 01 6877400.</P>';
                    }

                    $result   =   array('status' => 1,
                                        'data'  => $content);
                    return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 

                    
               
            } else{
                $data['pageTitle']          =   'Approval'; 
                $data['error']              =   '<P class="p28 ft17 text-center">Unauthorised access!</p>'; 
                $data['message']            =   ''; 
                $result                     =   array('status' => 0,
                                                      'data'  => $data['error']);
                return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
            }  
        }else{
            $data['pageTitle']              =   'Approval';
            $data['error']                  =   '<P class="p28 ft17 text-center">Unauthorised access!</P>'; 
            $data['message']                =   ''; 
            $result                     =   array('status' => 0,
                                                  'data'  => $data['error']);
            return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        } 
        
    }
    public function clientqueries($id='',$key=''){

        $uri                =   service('uri');
        $id1                 =   $uri->getSegment(2);
        $key                =   $uri->getSegment(3);
        if($id1 != '' && $key != '' ){
            $id                 =   base64_decode($id1);
            $where              =   array('Id' => $id,'key' => $key,'ReturnStatus' => 'Sent to Client');  
            //$where            =   array('ReturnId' => $id);  
            $client             =   $this->dbModel->customFetch('itax_returns','Id',$where); 

            if(($client->getResult())){
                helper('view_helper');
                
                // $this->dbModel->updateData($id,$formData);
                $data['pageTitle']          =   'Query'; 
                $data['error']              =   ''; 
                $data['message']            =   ''; 
                $data['Id']                 =   $id1; 
                $data['key']                =   $key; 
                return view('admin/clientqueries',$data);
            } else{
                $data['pageTitle']          =   'Query'; 
                $data['Id']                 =   ''; 
                $data['key']                =   '';
                $data['message']            =   'Unauthorised Access!'; 
            return view('admin/ClientQueryUnauthorised',$data);
            }  
        }else{
                $data['pageTitle']          =   'Query'; 
                $data['Id']                 =   ''; 
                $data['key']                =   ''; 
                $data['message']            =   'Query Cancelled'; 
            return view('admin/ClientQueryUnauthorised',$data);
        }  

            return view('admin/ClientQueryUnauthorised',$data);
    }

    public function clientquerysubmit(){

        $requestData        =   $this->request->getPost();

        $isAdminLoggedIn    =   IsAdminLoggedIn();
        $loggedUser         =   $isAdminLoggedIn ? session()->get('itax_adminUserID') : ITAX_USERID;
        helper('view');
        if($requestData){
            $id                 =   base64_decode($requestData['RETURNS_ID']);
            $key                =   $requestData['CODE'];
            $where              =   array('Id' => $id,'key' => $key,'ReturnStatus' => 'Sent to Client');  
            //$where            =   array('ReturnId' => $id);  
            $client             =   $this->dbModel->customFetch('itax_returns','Id,ReturnUserEmail,ReturnUserFirstName,ReturnUserLastName,ReturnYear',$where);

            if(($client->getRow())){
                $requestData['ModifiedBy']          =   $loggedUser;
                $requestData['ModifiedAt']          =   date('Y-m-d H:i:s');
                $requestData['ReturnStatus']        =   'Client Queries';
                //$requestData['KEY']                 =   '';
                $result                             =   $this->dbModel->updateData($id,$requestData);
                $uploadedFile = '';
                $uploadStatus = 1;
                if(!empty($_FILES["emailAttachment"]["name"])){
                   
                    $fileName               = basename($_FILES["emailAttachment"]["name"]);
                    $fileType               = pathinfo($fileName,PATHINFO_EXTENSION);
                    $rand                   = md5(date('h'));
                    $uploadedFile           = date('Y').'/'.date('F').'/'.date('j').'/'.$id.'/'.$rand.'/'.$fileName;
                    $file_path              = $_FILES['emailAttachment']['tmp_name']; // temporary upload path of the first file

                    $type = 0;
                    if($fileType == 'png' ||  $fileType =='gif' || $fileType == 'jpg' || $fileType == 'doc' || $fileType == 'pdf'  || $fileType == 'jpeg'  || $fileType == 'docx'|| $fileType == 'xls'|| $fileType == 'xlsx'|| $fileType == 'csv'){
                        $type = 1;
                    }
                    if(($_FILES["emailAttachment"]['size'] > 5242880) || $type != 1){

                        $uploadStatus   = 0;
                        $statusMsg      = "Sorry, only PDF, DOC, JPG, JPEG, & PNG files are allowed to upload.";            
            
                    } 
                   
                    if(!isset($s3)){
                         $s3=new \App\Libraries\S3();
                    }
                    try 
                    {
                        $upload = $s3->uploadFile($uploadedFile,$file_path);
                        
                        $statusCode               =     (int)$upload['@metadata']['statusCode'];      
                        $formData[$prefix.'File'] = $fullFileName;

                        if($upload && $statusCode == 200){
                            $uploadStatus = 1;
                        } 

                    } catch (\Exception $e) {
                        $error[]=  $e->getMessage();
                         
                    }

                }
                if($uploadStatus != 0){
                    helper('et');
                    $row                    =   $client->getRow();   

                    $queueData = array(
                        "FROM_EMAIL"        =>  'info@fenero.ie',
                        "TO_MAIL"           =>  'incometax@fenero.ie',
                        "CC_MAIL"           =>  '',
                        "BCC_MAIL"          =>  '',
                        "SUBJECT_MAIL"      =>  $row->ReturnYear.' Income Tax Return Query - '.$row->ReturnUserFirstName.' '.$row->ReturnUserLastName,
                        "MESSAGE_MAIL"      =>  $requestData['ClientQuery'],           
                        "MAIL_STATUS"       =>  1,
                        "MAIL_DATE"         =>  date('Y-m-d : H:i:s'),
                        "QUEUED_DATE"       =>  date('Y-m-d : H:i:s'),
                        "RE_TRY_COUNT"      =>  0,
                        "EMAIL_TYPE"        =>  'RETURNS_QUERY',
                        "EMAIL_TYPE_ID"     =>  $id,
                        "ATTACHMENTS_S3"    =>  $uploadedFile,
                        "REPLY_TO"          =>  $row->ReturnUserEmail.'^***^'.$row->ReturnUserFirstName.' '.$row->ReturnUserLastName,
                    );
                    $response = sendEmail($queueData);
                }

                if($result && $response){
                    $data['pageTitle']          =   'Query Success'; 
                    $data['Id']                 =   $id; 
                    $data['key']                =   $key; 
                    return view('admin/clientquerySuccess',$data);
                }else{
                    $data['pageTitle']          =   'Query'; 
                    $data['Id']                 =   ''; 
                    $data['key']                =   ''; 
                    $data['message']            =   'Unauthorised Access!'; 
                    return view('admin/ClientQueryUnauthorised',$data);
                }
            }else{
                    $data['pageTitle']          =   'Query'; 
                    $data['Id']                 =   ''; 
                    $data['key']                =   ''; 
                    $data['message']            =   'Unauthorised Access!'; 
                return view('admin/ClientQueryUnauthorised',$data);
            }
        }else{
            $data['pageTitle']          =   'Query'; 
            $data['message']            =   'Query Cancelled!'; 
            return view('admin/ClientQueryUnauthorised',$data);
        }
    }

    public function notusingfenero($id='',$key=''){
        //log_message('error','approvedbyclient');

        $uri                =   service('uri');
        $id                 =   $uri->getSegment(2);
        $key                =   $uri->getSegment(3);
        if($id != '' && $key != '' ){
            $id                             =   base64_decode($id);
            $where                          =   array('Id' => $id);  

            $result                         =   $this->dbModel->customFetch('itax_returns','ReturnClientSource',$where);
            $data['Type']                   =   $result->getRow();
            $data['pageTitle']              =   'Not Using Fenero Service';
            $data['message']                =   'authorised';
            $data['id']                     =   $id;
            $data['key']                    =   $key;
        }else{
            $data['pageTitle']              =   'Not Using Fenero Service';
            $data['error']                  =   'Unauthorised access!'; 
            $data['message']                =   ''; 
        }  

        return view('admin/notusingfenero',$data);  
        
    }


    public function notusingfeneroservice($id='',$key=''){

        //die('here');
        $uri                =   service('uri');
        $id                 =   $uri->getSegment(2);
        $key                =   $uri->getSegment(3);
        $id                 =   base64_decode($id);
        $where              =   array('Id' => $id,'key' => $key,'ReturnStatus' => 'Checklist Outstanding');  
        //$where            =   array('ReturnId' => $id);  
        $client             =   $this->dbModel->customFetch('itax_returns','Id',$where); 
        // $db      = \Config\Database::connect();
        // echo $db->getLastQuery();
        // die();
        // print_r($client->getResult());die();
        $requestData           =   $this->request->getPost();
        if(($client->getResult())){
            $formData['ReturnStatus']               =   'Not Using Fenero Service';
            $formData['KEY']                        =   '';
            $formData['NotUsingFeneroServiceAt']    =    date('Y-m-d H:i:s');
            $formData['NotUsingFeneroReason']       =   isset($requestData['NotUsingFeneroReason'])?$requestData['NotUsingFeneroReason']:'';
            $formData['NotUsingFeneroReasonOther']  =   isset($requestData['NotUsingFeneroReasonOther'])?$requestData['NotUsingFeneroReasonOther']:'';

            $this->dbModel->updateData($id,$formData);
            $data['pageTitle']          =   'Not Using Fenero Service'; 
            $data['error']              =   ''; 
            $data['message']            =   'Updated Successfuly!'; 
            
        } else{
            $data['pageTitle']          =   'Not Using Fenero Service'; 
            $data['error']              =   'Unauthorised access!'; 
            $data['message']            =   ''; 
        }
        $data['id']                     =   $id;
        $data['key']                    =   $key; 
        return view('admin/notusingfenero',$data); 
    } 

    public function notusingfeneroservicecancel(){
        $data['pageTitle']          =   'Not Using Fenero Service'; 
        $data['error']              =   ''; 
        $data['message']            =   'Cancelled'; 
        return view('admin/notusingfenero',$data);
    }



    public function GetList($qry,$type=''){
        
        $query              =   addslashes($qry);
        $like               =   "'%$query%'";
        $paginator          = $this->dbModel->FetchClientLike($like,$type);
        $paginator          = $paginator->getResult();
        $clientsArray    = array();
         if(count($paginator) > 0){ 

             
             reset($clientsArray); 
             if($paginator){
                 foreach ($paginator as $clients) {
                     $clientsArray[]  = array('id' => $clients->Id, 'name' => $clients->name);
                 }
            }
        }
        print_r(json_encode($clientsArray));
        exit;
    }

    public function getClientDetailsAjax(){

        $request    =   \Config\Services::request();
        $meta       =   $request->getPost();
        //print_r($meta);die();
        $Client          = $this->dbModel->FetchClientDetails($meta['id'],$meta['Type']);
        $Client          = $Client->getRow();//print_r($Client);die();
        $content         = '';
         if(isset($Client)){ 
            $content = '<div style="width: 70%;float:left"><table  class="table table-bordered"><tr><thead class="thead-light"><th>First Name</th><th>Last Name</th><th>Email</th><th>PPS Number</th><th>Type</th>';
            $content .= '</thead></tr>';
            $content .= '<td>'.$Client->fisrtName.'</td>';
            $content .= '<td>'.$Client->lastName.'</td>';
            $content .= '<td>'.$Client->email.'</td>';
            $content .= '<td>'.$Client->PPSNo.'</td>';
            $content .= '<td>'.$meta['Type'].'</td>';           
            $content .= '<td rowspan="2"><button class="btn btn-secondary"><a href="javascript:;" onclick="createIndividual('.$Client->Id.',\''.$meta['Type'].'\')">Create</a></button></td>';
            $content .= '</tr><table></div>';
        }else{
            $content = 0;
        }
        return json_encode($content);
        
    }
    public function showClient($type){
       //return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        helper('form');
        helper('view');
        $data['returns']             =   '';
        $data['documentData']             =   '';
        
        $data['pageTitle']      =   lang('General.title.admin.titleworkflow.show'); 
        $data['mainContent']    =   'admin/workflow/show';
        $data['type']           =   $type;

       return view('admin/layout/layout',$data); 
    }
    public function openDocumentPanel(){
       $formData                         =  $this->request->getPost();
       $id                               =  $formData['id']; 
       $data                             =  array();
        if($id){
            if(!is_numeric($id))$id=base64_decode($id);
           
            $dmsModel               =   new \App\Models\DmsrepositoryModel();
            $documentData           =   $dmsModel->select('DocumentType,count(Id) as cnt')
                                         ->where('ReturnId',$id)
                                         ->where('RecordStatus',1)
                                         ->groupBy('DocumentType')
                                         ->get()->getResult();
            $docUploaded                        =   array(
                'TAX_CREDIT_CERTIFICATE'                    =>  0,
                'SEARCH_FOR_LESSREPORT'                     =>  0,
                'PREPOPULATED_FORM11'                       =>  0,
                'LONG_CHECKLIST'                            =>  0,
                'SHORT_CHECKLIST'                           =>  0,
                'CLIENT_WORKING_PAPERS'                     =>  0,
                'CLIENT_ADVICE_LETTER'                      =>  0,
                'DRAFT_FORM_11'                             =>  0,
                'REVIEWER_NOTES'                            =>  0,
                'REVENUE_ACKNOWLEDGEMENT'                   =>  0,
                'NET_LIABILITY_STATEMENT'                   =>  0,
                'REVENUE_ASSESSMENT'                        =>  0,
                'OTHER_DOC'                                 =>  0,
                'FEES_STATEMENT'                            =>  0,
                'EMPLOYMENT_INCOME_SUMMARY'                 =>  0, 
                'UPDATED_ROS_FORM_11'                       =>  0,
                'SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT'   =>  0,            
                'SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE'   =>  0,            
                'RENTAL_INCOME_EXPENDITURE_ACCOUNT'         =>  0,            
                'RENTAL_CAPITAL_ALLOWANCES_SCHEDULE'        =>  0, 
                'AGENT_LINK_FORM'                           =>  0,   
                'CHARGES_AND_PAYMENTS'                      =>  0,
                'SOLE_TRADER_FIXED_ASSET_SCHEDULE'          =>  0               
            );
            if($documentData){
                foreach ($documentData as $document) {
                    if($document->DocumentType != 'TAX_CREDIT_CERTIFICATE' && $document->DocumentType != 'SEARCH_FOR_LESSREPORT' && $document->DocumentType != 'PREPOPULATED_FORM11' && $document->DocumentType != 'LONG_CHECKLIST' && $document->DocumentType != 'SHORT_CHECKLIST' && $document->DocumentType != 'CLIENT_WORKING_PAPERS' && $document->DocumentType != 'CLIENT_ADVICE_LETTER' && $document->DocumentType != 'DRAFT_FORM_11' && $document->DocumentType != 'REVIEWER_NOTES' && $document->DocumentType != 'REVENUE_ACKNOWLEDGEMENT' && $document->DocumentType != 'NET_LIABILITY_STATEMENT' && $document->DocumentType != 'REVENUE_ASSESSMENT' && $document->DocumentType != 'FEES_STATEMENT' && $document->DocumentType != 'EMPLOYMENT_INCOME_SUMMARY' && $document->DocumentType != 'UPDATED_ROS_FORM_11' && $document->DocumentType != 'SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT' && $document->DocumentType != 'SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE' && $document->DocumentType != 'RENTAL_INCOME_EXPENDITURE_ACCOUNT' && $document->DocumentType != 'RENTAL_CAPITAL_ALLOWANCES_SCHEDULE'&& $document->DocumentType != 'AGENT_LINK_FORM'&& $document->DocumentType != 'CHARGES_AND_PAYMENTS' && $document->DocumentType != 'SOLE_TRADER_FIXED_ASSET_SCHEDULE' ){

                        $document->DocumentType = 'OTHER_DOC';
                    }
                    $docUploaded[$document->DocumentType] = $document->cnt;
                }
            }
            for($i=0;$i<=21;$i++) {
                if($i != 13){
                    $data['button'.$i] = '-';
                }
            }
            if($docUploaded['FEES_STATEMENT']){
                $data['button0'] = '<a id="" data-type="FEES_STATEMENT" data-count="'.$docUploaded['FEES_STATEMENT'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button0'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="FEES_STATEMENT" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
                
            }
            if($docUploaded['TAX_CREDIT_CERTIFICATE']){
                $data['button1'] = '<a id="" data-type="TAX_CREDIT_CERTIFICATE" data-count="'.$docUploaded['TAX_CREDIT_CERTIFICATE'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button1'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="TAX_CREDIT_CERTIFICATE" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
                
            }            
            if($docUploaded['SEARCH_FOR_LESSREPORT']){
                $data['button2'] = '<a id="" data-type="SEARCH_FOR_LESSREPORT" data-count="'.$docUploaded['SEARCH_FOR_LESSREPORT'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button2'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="SEARCH_FOR_LESSREPORT" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
            }
            if($docUploaded['PREPOPULATED_FORM11']){
                $data['button3'] = '<a id="" data-type="PREPOPULATED_FORM11" data-count="'.$docUploaded['PREPOPULATED_FORM11'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button3'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="PREPOPULATED_FORM11" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
            }
            if($docUploaded['LONG_CHECKLIST']){
                $data['button4'] = '<a id="" data-type="LONG_CHECKLIST" data-count="'.$docUploaded['LONG_CHECKLIST'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button4'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="LONG_CHECKLIST" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
            }
            if($docUploaded['SHORT_CHECKLIST']){
                $data['button5'] = '<a id="" data-type="SHORT_CHECKLIST" data-count="'.$docUploaded['SHORT_CHECKLIST'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button5'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="SHORT_CHECKLIST" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
            }
            if($docUploaded['CLIENT_WORKING_PAPERS']){
                $data['button6'] = '<a id="" data-type="CLIENT_WORKING_PAPERS" data-count="'.$docUploaded['CLIENT_WORKING_PAPERS'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button6'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="CLIENT_WORKING_PAPERS" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
            }
            if($docUploaded['CLIENT_ADVICE_LETTER']){
                $data['button7'] = '<a id="" data-type="CLIENT_ADVICE_LETTER" data-count="'.$docUploaded['CLIENT_ADVICE_LETTER'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button7'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="CLIENT_ADVICE_LETTER" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
            }
            if($docUploaded['DRAFT_FORM_11']){
                $data['button8'] = '<a id="" data-type="DRAFT_FORM_11" data-count="'.$docUploaded['DRAFT_FORM_11'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button8'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="DRAFT_FORM_11" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
            }
            if($docUploaded['REVIEWER_NOTES']){
                $data['button9'] = '<a id="" data-type="REVIEWER_NOTES" data-count="'.$docUploaded['REVIEWER_NOTES'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button9'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="REVIEWER_NOTES" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
            }
            if($docUploaded['REVENUE_ACKNOWLEDGEMENT']){
                $data['button10'] = '<a id="" data-type="REVENUE_ACKNOWLEDGEMENT" data-count="'.$docUploaded['REVENUE_ACKNOWLEDGEMENT'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button10'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="REVENUE_ACKNOWLEDGEMENT" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
            }
            if($docUploaded['NET_LIABILITY_STATEMENT']){
                $data['button11'] = '<a id="" data-type="NET_LIABILITY_STATEMENT" data-count="'.$docUploaded['NET_LIABILITY_STATEMENT'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button11'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="NET_LIABILITY_STATEMENT" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
            }
            if($docUploaded['REVENUE_ASSESSMENT']){
                $data['button12'] = '<a id="" data-type="REVENUE_ASSESSMENT" data-count="'.$docUploaded['REVENUE_ASSESSMENT'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button12'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="REVENUE_ASSESSMENT" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
            }
            if($docUploaded['EMPLOYMENT_INCOME_SUMMARY']){
                $data['button14'] = '<a id="" data-type="EMPLOYMENT_INCOME_SUMMARY" data-count="'.$docUploaded['EMPLOYMENT_INCOME_SUMMARY'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button14'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="EMPLOYMENT_INCOME_SUMMARY" class="btn btn-icon  btn-hover-danger btn-xs removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
                
            }
            if($docUploaded['UPDATED_ROS_FORM_11']){
                $data['button15'] = '<a id="" data-type="UPDATED_ROS_FORM_11" data-count="'.$docUploaded['UPDATED_ROS_FORM_11'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button15'] .= '<a id="'.$id.'" data-type="UPDATED_ROS_FORM_11" class="btn btn-icon  btn-hover-danger btn-xs removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';            
            }
            if($docUploaded['SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT']){
                $data['button16'] = '<a id="" data-type="SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT" data-count="'.$docUploaded['SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button16'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT" class="btn btn-icon  btn-hover-danger btn-xs removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
                
            }
            if($docUploaded['SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE']){
                $data['button17'] = '<a id="" data-type="SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE" data-count="'.$docUploaded['SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button17'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE" class="btn btn-icon  btn-hover-danger btn-xs removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
                
            }
            if($docUploaded['RENTAL_INCOME_EXPENDITURE_ACCOUNT']){
                $data['button18'] = '<a id="" data-type="RENTAL_INCOME_EXPENDITURE_ACCOUNT" data-count="'.$docUploaded['RENTAL_INCOME_EXPENDITURE_ACCOUNT'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button18'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="RENTAL_INCOME_EXPENDITURE_ACCOUNT" class="btn btn-icon  btn-hover-danger btn-xs removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
                
            }
            if($docUploaded['RENTAL_CAPITAL_ALLOWANCES_SCHEDULE']){
                $data['button19'] = '<a id="" data-type="RENTAL_CAPITAL_ALLOWANCES_SCHEDULE" data-count="'.$docUploaded['RENTAL_CAPITAL_ALLOWANCES_SCHEDULE'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button19'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="RENTAL_CAPITAL_ALLOWANCES_SCHEDULE" class="btn btn-icon  btn-hover-danger btn-xs removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
                
            }
            if($docUploaded['SOLE_TRADER_FIXED_ASSET_SCHEDULE']){
                $data['button22'] = '<a id="" data-type="SOLE_TRADER_FIXED_ASSET_SCHEDULE" data-count="'.$docUploaded['SOLE_TRADER_FIXED_ASSET_SCHEDULE'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button22'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="SOLE_TRADER_FIXED_ASSET_SCHEDULE" class="btn btn-icon  btn-hover-danger btn-xs removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
                
            }
            if($docUploaded['AGENT_LINK_FORM']){
                $data['button20'] = '<a id="" data-type="AGENT_LINK_FORM" data-count="'.$docUploaded['AGENT_LINK_FORM'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button20'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="AGENT_LINK_FORM" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
            }
            if($docUploaded['CHARGES_AND_PAYMENTS']){
                $data['button21'] = '<a id="" data-type="CHARGES_AND_PAYMENTS" data-count="'.$docUploaded['CHARGES_AND_PAYMENTS'].'" href="javascript:;" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs downloadDocPanel"><i class="flaticon-download"></i></a>';
                $data['button21'] .= '&nbsp;&nbsp;&nbsp;<a id="'.$id.'" data-type="CHARGES_AND_PAYMENTS" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a>';
            }
            if($docUploaded['OTHER_DOC']){

                $type                   =   ['TAX_CREDIT_CERTIFICATE','SEARCH_FOR_LESSREPORT','PREPOPULATED_FORM11','LONG_CHECKLIST','SHORT_CHECKLIST','CLIENT_WORKING_PAPERS','CLIENT_ADVICE_LETTER','DRAFT_FORM_11','REVIEWER_NOTES','REVENUE_ACKNOWLEDGEMENT','NET_LIABILITY_STATEMENT','REVENUE_ASSESSMENT','FEES_STATEMENT','EMPLOYMENT_INCOME_SUMMARY','UPDATED_ROS_FORM_11','SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT','SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE','RENTAL_INCOME_EXPENDITURE_ACCOUNT','RENTAL_CAPITAL_ALLOWANCES_SCHEDULE','CHARGES_AND_PAYMENTS','AGENT_LINK_FORM','SOLE_TRADER_FIXED_ASSET_SCHEDULE'];
                $documentData1                   =   $dmsModel->select('*')
                                                     ->whereNotIn('DocumentType', $type) 
                                                     ->where('ReturnId',$id)
                                                     ->where('RecordStatus',1)
                                                     ->get()->getResult();
                $data['OtherDocTable']           = '';
                if($documentData1){
                    foreach ($documentData1 as $document){
                        $str                     = explode("_",$document->OriginalFileName);
                        $i                       = count($str)-1;
                        $document->displayName   = $str[$i];
                        $data['OtherDocTable']  .= '<tr><td>'.$document->ReceiptDate.'</td>';
                        $data['OtherDocTable']  .='<td>'.$document->DocumentType.'</td>';
                        $data['OtherDocTable']  .='<td><a href="#javascript;" id="'.base64_encode($document->DocFilePath).'" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs clsFile" data-toggle="popover" data-placement="top" data-content="'.$document->OriginalFileName.'">
                                <i class="flaticon-download"></td>';
                        $data['OtherDocTable'] .= '<td><input type="checkbox" class="check IsSubsiquent mt-2 checkIssubsequent" name="IsSubsiquent" id="IsSubsiquent' . $document->Id . '" value="' . $document->Id . '"' . ($document->Issubsequent == 1 ? ' checked' : '') . '></td>';
                        $data['OtherDocTable'] .= '<td><a id="'.$id.'" data-type="'.$document->DocumentType.'" class="btn btn-icon  btn-hover-danger btn-xs label-inline removeTypeFile" ><i class="flaticon2-cancel-music"></i></a></td></tr>';
                    }
                }
                
            }
            
           return json_encode($data);
        }
    }
    public function getCoverEmailTemplate(){
        $requestData                                =   $this->request->getRawInput();

        $returns                  =   $this->dbModel->fetch($requestData['RETURNS_ID']);

        $category               =   $returns->data->ReturnClientSource;
        $Type                   =   $requestData['ReturnType'];
        $PreliminaryTax         =   $requestData['PreliminaryTaxApplicable'];
        $EmailTemplate          =   $requestData['CoverEmailTemplate'];

        $CoverTemplateModel     =   new \App\Models\CoverTemplateModel();
        $templateData           =   $CoverTemplateModel->select('*')
                                        ->where('EmailCategory',$category)
                                        ->where('Type',$Type)
                                        ->where('PreliminaryTax',$PreliminaryTax)
                                        ->where('EmailTemplate',$EmailTemplate)
                                        ->where('RecordStatus',1)
                                        ->get()->getRow();
                                        //echo $CoverTemplateModel->getLastQuery();
        return json_encode($templateData, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
    }
    public function UpdateCoverEmailTemplate(){
        $requestData                                =   $this->request->getRawInput();

        $result                                     =   $this->dbModel->updateData($requestData['Id'],$requestData);

        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
    }

    public function getItaxReturnDetails(){
        $requestData                                =   $this->request->getRawInput();
        if($requestData['RETURNS_ID']){
            $returns                =   $this->dbModel->fetch($requestData['RETURNS_ID']);
                        
            return json_encode($returns, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }

    }

     public function DownloadReceivedChecklistPDf(){
        $requestData                                =   $this->request->getRawInput();
        $WorkflowModel      =   new \App\Models\WorkflowModel();
        $Id = $requestData['Id'];
        $where              =   array('Id' => $Id);
        $returns            =   $WorkflowModel->customFetch('itax_returns','*',$where)->getRow(); 
        if($returns){

                $QuestionModel          =   new \App\Models\QuestionareModel();
                $question               =   $QuestionModel->select('*')
                                                 ->where('QuestionYear',$returns->ReturnYear)
                                                 ->where('RecordStatus',1)
                                                 ->get()->getRow();


                $this->ChecklistModel      =   new \App\Models\ChecklistModel();

                $answer                 =   $this->ChecklistModel->select('ChecklistAnswersJson,isCompleted,LastVisitedPage')
                                                 ->where('ChecklistYear',$returns->ReturnYear)
                                                 ->where('ChecklistReturnId_FK',$Id)
                                                 ->where('RecordStatus',1)
                                                 ->get()->getRow();

                if($question){ 

                    $Question   = $question->Question;
                    $answersArr =  isset($answer)?json_decode($answer->ChecklistAnswersJson):'';
                        $answerJson          =   '{"first_name":"'.$returns->ReturnUserFirstName.'","last_name":"'.$returns->ReturnUserLastName.'","email":"'.$returns->ReturnUserEmail.'","ppsn":"'.$returns->ReturnUserPps.'"}';

                    $Answer        =  (isset($answer) && isset($answersArr->first_name))?$answer->ChecklistAnswersJson:$answerJson; 
                    $templateData      = array(
                                        'status'=> 0,
                                        'Question' => $Question,
                                        'Answers'  => $Answer
                                        );


                }else{
                    $templateData = 'Missing Checklist ! Please contact Fenero';
                }
            }else{
                $templateData = 'Unauthorised';
            }

        return json_encode($templateData, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
    }

    public function deleteDocType(){
        $requestData            =   $this->request->getRawInput();

        $dmsModel               =   new \App\Models\DmsrepositoryModel();
        $documentData           =   $dmsModel->select('*')
                                                     ->where('ReturnId',$requestData['RETURNS_ID'])
                                                     ->where('DocumentType',$requestData['DOC_TYPE'])
                                                     ->where('RecordStatus',1)
                                                     ->get()->getResult();

        $updateData['RecordStatus']   =   0;  
        foreach ($documentData as $document) {       
            $result = $dmsModel->updateData($document->Id,$updateData);
        }
        
        if($result){
            return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }else{
            $data   =   array('status'=> 0);            
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
        }
    }

    public function MarkAsUrgentReturn(){
        $requestData                 =   $this->request->getRawInput();
        $isAdminLoggedIn                    =   IsAdminLoggedIn();
        $loggedUser                         =   $isAdminLoggedIn ? session()->get('itax_adminUserID') : ITAX_USERID;
        $upData['MarkAsUrgent']      =   1;
        $upData['ModifiedBy']        =   $loggedUser;
        $upData['ModifiedAt']        =   date('Y-m-d H:i:s');
        $result                      =   $this->dbModel->updateData($requestData['RETURNS_ID'],$upData);

        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }
    public function UpdateReturnStatus(){
        $requestData                 =   $this->request->getRawInput();
        $isAdminLoggedIn                    =   IsAdminLoggedIn();
        $loggedUser                         =   $isAdminLoggedIn ? session()->get('itax_adminUserID') : ITAX_USERID;

        if($requestData['ReturnStatus'] == 'Prep Tasks Completed'){

            $requestData['PrepTasksCompletedBy']    =   $loggedUser;
            $requestData['PrepTasksCompletedAt']    =   date('Y-m-d H:i:s');
            
        }else if($requestData['ReturnStatus'] == 'Ready for Review'){

            $requestData['ReadyforReviewBy']                =   $loggedUser;
            $requestData['ReadyforReviewAt']                =   date('Y-m-d H:i:s');

        }else if($requestData['ReturnStatus'] == 'Review Action Points'){

            $requestData['ReviewActionPointsBy']            =   $loggedUser;
            $requestData['ReviewActionPointsAt']            =   date('Y-m-d H:i:s');

        }else if($requestData['ReturnStatus'] == 'Passed Review'){

            $requestData['PassedReviewBy']                  =   $loggedUser;
            $requestData['PassedReviewAt']                  =   date('Y-m-d H:i:s');

        }else if($requestData['ReturnStatus'] == 'Sent to Client'){

                $requestData['SenttoClientBy']                  =   $loggedUser;
                $requestData['SenttoClientAt']                  =   date('Y-m-d H:i:s');
            
        }else if($requestData['ReturnStatus'] == 'Filed with Revenue'){

            $requestData['FiledwithRevenueBy']              =   $loggedUser;
            $requestData['FiledwithRevenueAt']              =   date('Y-m-d H:i:s');

        }else if($requestData['ReturnStatus'] == 'Action reqd from Revenue assement'){

            $requestData['ActionRevenueAssementBy']         =   $loggedUser;
            $requestData['ActionRevenueAssementAt']         =   date('Y-m-d H:i:s');

        }else if($requestData['ReturnStatus'] == 'Post Filing Task Completed'){

            $requestData['PostFilingTaskCompletedBy']       =   $loggedUser;
            $requestData['PostFilingTaskCompletedAt']       =   date('Y-m-d H:i:s');

        }else if($requestData['ReturnStatus'] == 'Invoicing complete'){

            $requestData['InvoicingCompleteBy']             =   $loggedUser;
            $requestData['InvoicingCompleteAt']             =   date('Y-m-d H:i:s');

        }else if($requestData['ReturnStatus'] == 'Outstanding Fees'){

            $requestData['OutstandingFeesBy']               =   $loggedUser;
            $requestData['OutstandingFeesAt']               =   date('Y-m-d H:i:s');

        }else if($requestData['ReturnStatus'] == 'NO_FEE'){

            $requestData['OutstandingFeesBy']               =   $loggedUser;
            $requestData['OutstandingFeesAt']               =   date('Y-m-d H:i:s');
            $returns                                        =   $this->dbModel->fetch($requestData['RETURNS_ID'])->data;
            if($returns->ReturnStatus == 'Outstanding Fees'){
                if($returns->ChecklistReceivedAt != ''){
                    $requestData['ReturnStatus']    = 'Checklist Received';
                }else if($returns->ChecklistSentDate != ''){
                    $requestData['ReturnStatus']    = 'Checklist Outstanding';
                }else {
                    $requestData['ReturnStatus']    = 'No Work Commenced';
                }
            }else{
                unset($requestData['ReturnStatus']);
            }
            // print_r($returns);
            // die();  
        }else if($requestData['ReturnStatus'] == 'Not Required File Return'){

            $requestData['NotRequiredFileReturnBy']               =   $loggedUser;
            $requestData['NotRequiredFileReturnAt']               =   date('Y-m-d H:i:s');
        }else if($requestData['ReturnStatus'] == 'Approved by Client'){
            $requestData['DateApprovalReceived']                =   date('Y-m-d H:i:s');
        }

        $result                      =   $this->dbModel->updateData($requestData['RETURNS_ID'],$requestData);

        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }

    public function BlockChecklist(){
        $requestData                 =   $this->request->getRawInput();
        $isAdminLoggedIn             =   IsAdminLoggedIn();
        $BlockChecklist              =   $requestData['BlockChecklist'];
        $loggedUser                  =   $isAdminLoggedIn ? session()->get('itax_adminUserID') : ITAX_USERID;
        $upData['BlockChecklist']    =   $BlockChecklist;
        $upData['ModifiedBy']        =   $loggedUser;
        $upData['ModifiedAt']        =   date('Y-m-d H:i:s');
        $upData['BlockChecklistOn']  =   date('Y-m-d H:i:s');
        $upData['BlockChecklistBy']  =   $loggedUser;
        $result                      =   $this->dbModel->updateData($requestData['RETURNS_ID'],$upData);

        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }
    public function Updatesubsequentyear(){

        $dmsModel                    =   new \App\Models\DmsrepositoryModel();
        $requestData                 =   $this->request->getRawInput();
        $DMS_ID                      =   $requestData['DMS_ID'];
        $updateData['Issubsequent']  =   $requestData['Issubsequent'];      
        $result = $dmsModel->updateData($DMS_ID,$updateData);
        if($result){
            return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }else{
            $data   =   array('status'=> 0);            
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
        }

    }
}