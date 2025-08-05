<?php namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class Bulkemail extends BaseController
{
	protected $dbModel;

	public function __construct()
	{
        $this->dbModel          =   new \App\Models\BulkemailModel();

	}

	public function index()
	{
		helper('form');
		
		$data['pageTitle'] 		= 	lang('General.title.admin.titleBulkEmail.index'); 
        $where      =   array('RecordStatus' => 1);
        $select     =   "distinct (`emailtemplate`) as emailtemplate";
        $orderBy    =   'displayOrder ASC';
        
        $TemplateList           =    $this->dbModel->customFetch('itax_email_preset',$select,$where,'',$orderBy)->getResult();

        $whereC     =   array('RecordStatus' => 1);
        $selectC    =   "distinct (CompanyName) as CompanyName";
        $orderByC   =   'CompanyName ASC';
        $CompanyList            =    $this->dbModel->customFetch('itax_returns',$selectC,$whereC,'',$orderByC)->getResult();

        $data['templateList']   =    $TemplateList;
        $data['CompanyList']    =    $CompanyList;
		$data['mainContent']	=	'admin/bulkemail/summary';
		return view('admin/layout/layout',$data);
		
	}
 	public function paginate()
    { 

        $request                =   \Config\Services::request();
        $post                   =    $request->getPost();
        
        $select                 = "itax_returns.Id,CONCAT(itax_returns.ReturnUserFirstName,' ',itax_returns.ReturnUserLastName) as ContractorName,
                                   itax_returns.ReturnUserEmail,
                                   itax_returns.ReturnUserPps,itax_returns.CompanyName,ReturnClientSource";        

            $where              =   'itax_returns.RecordStatus   = 1 ';
                                        
            if($post['ReminderType']){
                $where .= " and itax_returns.ReturnClientSource = '".$post['ReminderType']."'";
                if($post['ReminderType'] == 'PSC'){
                    $select      .= ",crm_companies.CompanyEmail,plc_employees.EmployeeEmail as PLCEmail"; 
                    $join         =  [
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
                }else if($post['ReminderType'] == 'UMBRELLA'){
                    $select      .= ",ContractorEmail"; 
                    $join         =  [
                        [
                            'table'     => 'contractors',   
                            'condition' => 'itax_returns.ReturnClientSourceId_FK = contractors.Id',
                            'jointype'  => ''
                        ],
                    ];
                }else if($post['ReminderType'] == 'PRACTICE'){
                    $select      .= ",Email"; 
                    $join         =  [
                        [
                            'table'     => 'itax_practice_clients',   
                            'condition' => 'itax_returns.ReturnClientSourceId_FK = itax_practice_clients.Id',
                            'jointype'  => ''
                        ],
                    ];
                }else{
                    $join       =   ''; 
                }
            } 

            if($post['ItaxStatus']){

                $where .= " and itax_returns.ReturnStatus = '".$post['ItaxStatus']."'";
            }

            if($post['PendingYear']){

                $where .= " and itax_returns.ReturnYear = '".$post['PendingYear']."'";
            }
            if($post['ContractorStatus']){
                $where .= " and itax_returns.ReturnContractorStatus = '".$post['ContractorStatus']."'";
            }
            if($post['OutComeType']){
                $where .= " and itax_returns.CoverEmailTemplate2 = '".$post['OutComeType']."'";
            }


            $groupBy = 'itax_returns.Id';

            $post['where']          =    $where;
            $post['groupBy']        =    $groupBy;

            $BulkemailModel     =   (new \App\Models\BulkemailModel());
            $data               =   $BulkemailModel->fetchPaginated($select,1,$join,$post);
             // $db      = \Config\Database::connect();
             // echo $db->getLastQuery();
             // die();       
                 
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);   
  
    }
    public function getTemplate(){
    	$requestData             =    $this->request->getRawInput();
        if($requestData['temp'] == 'Reminder to Approve' && $requestData['Type'] == 'UMBRELLA'){
            if($requestData['OutComeType'] == 'Refund'){
                $emailtemplate       =    'Approval Reminder Refund';
            }else if($requestData['OutComeType'] == 'NoLiRe'){
                $emailtemplate       =    'Approval Reminder NoLiRe';
            }else{
                $emailtemplate       =    'Approval Reminder Liability';
            }

            $where                   =    array('EmailCategory' => $requestData['Type'] , 'emailtemplate' => $emailtemplate , 'RecordStatus' => 1);
            $reminderData            =    $this->dbModel->customFetch('itax_cover_email_preset','*',$where)->getRow();
        }else if($requestData['temp'] == 'Reminder to Approve' && $requestData['Type'] == 'PSC'){
            if($requestData['OutComeType'] == 'Refund'){
                $emailtemplate       =    'Approval Reminder Refund';
            }else if($requestData['OutComeType'] == 'NoLiRe'){
                $emailtemplate       =    'Approval Reminder NoLiRe';
            }else{
                $emailtemplate       =    'Approval Reminder Liability';
            }

            $where                   =    array('EmailCategory' => $requestData['Type'] , 'emailtemplate' => $emailtemplate , 'RecordStatus' => 1);
            $reminderData            =    $this->dbModel->customFetch('itax_cover_email_preset','*',$where)->getRow();
        }else if($requestData['temp'] == 'Reminder to Approve' && $requestData['Type'] == 'PRACTICE'){
            if($requestData['OutComeType'] == 'Refund'){
                $emailtemplate       =    'Approval Reminder Refund';
            }else if($requestData['OutComeType'] == 'NoLiRe'){
                $emailtemplate       =    'Approval Reminder NoLiRe';
            }else{
                $emailtemplate       =    'Approval Reminder Liability';
            }

            $where                   =    array('EmailCategory' => $requestData['Type'] , 'emailtemplate' => $emailtemplate , 'RecordStatus' => 1);
            $reminderData            =    $this->dbModel->customFetch('itax_cover_email_preset','*',$where)->getRow();
             // $db      = \Config\Database::connect();
             // echo $db->getLastQuery();
             // die();       
            
        }else {
        	$where                   =    array('emailcategory' => $requestData['Type'] , 'emailtemplate' => $requestData['temp'] , 'RecordStatus' => 1);
            $reminderData            =    $this->dbModel->customFetch('itax_email_preset','*',$where)->getRow();
        }
        $result					 =	  array(
        								'data' => $reminderData 								
                                      );
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);    

    } 
    public function sendEmail(){

    	$requestData             =    $this->request->getRawInput();
        // print_r($requestData);
        // die();
        $emailTypeId             =    session()->get('plc_adminUserID');
        $itaxID                  =    explode('^***^',$requestData['itaxID']);
        for($i = 0; $i < count($itaxID); $i++){

            $fields        =    "itax_returns.Id,itax_returns.ReturnUserFirstName,CONCAT(itax_returns.ReturnUserFirstName,' ',itax_returns.ReturnUserLastName) as ContractorName,itax_returns.ReturnUserEmail,ReturnOutcomeAmount,CoverEmailTemplate ,ReturnClientSourceId_FK,ReturnOutcomeAmount2,CoverEmailTemplate2";

            $where         =    array('itax_returns.Id' => $itaxID[$i]);
            
            $itaxData      =    (new \App\Models\BulkemailModel())->customFetch('itax_returns',$fields,$where,'')->getRow();
            $toMail        =    explode(',', $itaxData->ReturnUserEmail);
            $toMailAdd     =    $toMail[0];
            if($requestData['Type'] == 'UMBRELLA'){
                $Select       =    "ContractorEmail";
                $where        =    "contractors.RecordStatus = 1 and contractors.Id = ".$itaxData->ReturnClientSourceId_FK;
                $ContractorData =  $this->dbModel->customFetch('contractors',$Select,$where)->getRow();
                $toMailAdd    = $ContractorData->ContractorEmail;
            }else if($requestData['Type'] == 'PSC'){
                $Select       =    "crm_companies.CompanyEmail,plc_employees.EmployeeEmail as PLCEmail";
                $whereC       =    " plc_employees.EmployeeId = ".$itaxData->ReturnClientSourceId_FK." and plc_employees.RecordStatus = 1";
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
                $toMailAdd    =  !empty($CompanyData->PLCEmail)?$CompanyData->PLCEmail:$CompanyData->CompanyEmail;
            }else if($requestData['Type'] == 'PRACTICE'){
                $Select       =    "Email";
                $where        =    "itax_practice_clients.RecordStatus = 1 and Id = ".$itaxData->ReturnClientSourceId_FK;
                $ClientData =  $this->dbModel->customFetch('itax_practice_clients',$Select,$where)->getRow();
                $toMailAdd    = $ClientData->Email;
            }
            $sendData      =    array(
                                    'Type'              => $requestData['Type'],
                                    'TO_MAIL'           => $toMailAdd,
                                    'CCMail'            => $requestData['CCMail'],
                                    'BccMail'           => $requestData['BccMail'],
                                    'ContractorName'    => $itaxData->ContractorName,
                                    'Year'              => $requestData['year'],
                                    'EmailTypeId'       => $emailTypeId,
                                    'ItaxID'            => $itaxID[$i],
                                    'EmailTemplate'     => $requestData['EmailTemplate'],
                                    'FirstName'         => $itaxData->ReturnUserFirstName,
                                    'EmailBody'         => $requestData['EmailBody'],
                                    'EmailSubject'      => $requestData['EmailSubject'],
                                    'ReturnOutcomeAmount' => $itaxData->ReturnOutcomeAmount2,
                                    'ReturnOutcomeType' => $itaxData->CoverEmailTemplate2,
                                );

        $response = $this->dbModel->sendReminder($sendData);
        }
        return (json_encode($response,JSON_NUMERIC_CHECK | JSON_PRETTY_PRINT));

    }
	
}
