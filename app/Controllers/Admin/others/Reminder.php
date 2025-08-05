<?php namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class Reminder extends BaseController
{
	protected $dbModel;

	public function __construct()
	{
        $this->dbModel          =   new \App\Models\ReminderPresetModel();

	}

	public function index()
	{
		helper('form');
		
		$data['pageTitle'] 		= 	lang('General.title.admin.titleCompany.index'); 
        $data['managers']        =   (new \App\Models\CompanyModel())->getPortfolioManagers(PLC_SENIOR_MANAGER);
        $data['accManagers']    =   (new \App\Models\CompanyModel())->getPortfolioManagers(PLC_ACCOUNT_MANAGER);
		$data['mainContent']	=	'admin/reminder/summary';
		return view('admin/layout/layout',$data);
		
	}
 	public function paginate()
    { 

        $request                =   \Config\Services::request();
        $post                   =    $request->getPost();

        if($post['type'] == 1){ //if bookkeeping

            $reminderTable       = 'plc_book_keeping as B';
            $reminderCondition   = 'plc_companies.CompanyId = B.BookKeepingCompanyId_FK 
                                    and B.RecordStatus = 1 
                                    and B.BookKeepingStatus != "pending" 
                                    and B.BookKeepingYear = '.$post['year'].' 
                                    and B.BookKeepingMonth = '.$post['month'];

        }else{ //if payroll

            $reminderTable       = 'plc_payruns as P';
            $reminderCondition   = 'plc_companies.CompanyId = P.PayrunCompanyId_FK
                                    and P.RecordStatus = 1 
                                    and P.PayrunStatus != "pending"
                                    and P.PayrunYear = '.$post['year'].'
                                    and P.PayrunMonth = '.$post['month'];
        }    
        
        $select                 = 'plc_companies.CompanyId,
                                   plc_companies.CrmCompanyId,
                                   R.CompanyName,
                                   R.CompanyEmail,
                                   L1.ListDesc as SeniorManager,
                                   L2.ListDesc as JuniorManager,
                                   plc_companies.PlcSeniorManagerId_FK,
                                   plc_companies.PlcJuniorManagerId_FK,'.
                                   $post['year'].' as Year,'.
                                   $post['month'].' as Month';


        $join                   = [
                                    [
                                        'table'     => 'crm_companies as R',
                                        'condition' => 'plc_companies.CrmCompanyId = R.CompanyId',
                                        'jointype'  => ''
                                    ],
                                    [
                                        'table'     => 'plc_users as U',
                                        'condition' => 'plc_companies.CompanyId = U.usercompanyid_fk and U.recordstatus = 1 and U.Active = 1 ',
                                        'jointype'  => ''
                                    ],
                                    [
                                        'table'=>$reminderTable,
                                        'condition'=>$reminderCondition,
                                        'jointype' => 'left'
                                    ],
                                    [
                                        'table'=>'listmst as L1',
                                        'condition'=>'plc_companies.PlcSeniorManagerId_FK = L1.Id',
                                        'jointype' => 'left'
                                    ],
                                    [
                                        'table'=>'listmst as L2',
                                        'condition'=>'plc_companies.PlcJuniorManagerId_FK = L2.Id',
                                        'jointype' => 'left'
                                    ]
                                  ];

            $where              =   'plc_companies.RecordStatus   = 1 and plc_companies.CompanyStatus = 1 and plc_companies.Active = 1';
                                        
            if($post['type'] == 1){

                $where .= ' and B.BookKeepingCompanyId_FK is null';
            }else{

                $where .= ' and P.PayrunCompanyId_FK is null';
            }  

            $whereNotIn = array('plc_companies.CompanyId' => implode(',',TEST_COMPANIES)); 
            $groupBy = 'plc_companies.CompanyId';

            $post['where']          =    $where;
            $post['where_not_in']   =    $whereNotIn;
            $post['groupBy']        =    $groupBy;

            $plcCompanyModel   =   (new \App\Models\CompanyModel());
            $data      =   $plcCompanyModel->paginated($select,$join,$post);
            // $db      = \Config\Database::connect();
            // echo $db->getLastQuery();
            // die();       
                 
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);   
  
    }
    public function getTemplate(){
    	$requestData             =    $this->request->getRawInput();
    	$where                   =    array('ReminderCategory' => $requestData['Id']);
        $reminderData            =    $this->dbModel->customFetch('plc_reminder_preset','*',$where)->getRow();
        $result					 =	  array(
        								'data' => $reminderData 								
                                      );
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);    

    } 
    public function sendEmail(){

    	$requestData             =    $this->request->getRawInput();
        $emailTypeId             =    session()->get('plc_adminUserID');
        $companyId               =    explode('^***^',$requestData['companyId']);
        for($i = 0; $i < count($companyId); $i++){
            $fields        =    'CompanyName,CompanyEmail';
            $where         =    array('plc_companies.CompanyId' => $companyId[$i]);
            $join          =    [
                                    [
                                        'table'     => 'crm_companies',
                                        'condition' => 'plc_companies.CrmCompanyId = crm_companies.CompanyId',
                                        'jointype'  => ''

                                    ]
                                ];
            $companyData   =    (new \App\Models\CompanyModel())->customFetch('plc_companies',$fields,$where,$join)->getRow();
            $toMail        =    explode(',', $companyData->CompanyEmail);
            $sendData      =    array(
                                    'Type'         => $requestData['Type'],
                                    'TO_MAIL'      => $toMail[0],
                                    'CCMail'       => $requestData['CCMail'],
                                    'BccMail'      => $requestData['BccMail'],
                                    'CompanyName'  => $companyData->CompanyName,
                                    'Month'        => $requestData['month'],
                                    'Year'         => $requestData['year'],
                                    'EmailTypeId'  => $emailTypeId,
                                );

        $response = $this->dbModel->sendReminder($sendData);
        }
        return (json_encode($response,JSON_NUMERIC_CHECK | JSON_PRETTY_PRINT));

    }
	
}
