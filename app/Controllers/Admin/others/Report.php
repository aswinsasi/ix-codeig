<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;


/**
 * BookKeeping
 */
class Report extends \App\Controllers\BaseController
{
    protected $dbModel;
    protected $companyId;
    
    public function __construct()
    {
        // $this->dbModel      =   new \App\Models\ReportModel();
    }

    public function index()
    {
        helper('form');
        helper('view');
        $data['pageHeading']    =     'Report';
        $data['pageTitle']      =      lang('General.title.user.titleReport.index'); 
        $data['mainContent']    =     'admin/report/summary';        
        return view('admin/layout/layout',$data);
    }

    public function paginate()
    { 
        $request                = \Config\Services::request();
        $meta                   = $request->getPost();
        if($meta['file'] == 'excel'){
            $meta['pagination']['Nolimit']  =   1;
        }
        if($meta['type'] == 'InvitationSentCompanies'){
            
            $result             =   $this->InvitationSentCompanies($meta);

        }else if($meta['type'] == 'InvitationNotSentCompanies'){

            $result             =   $this->InvitationNotSentCompanies($meta);

         }
            //else if($meta['type'] == 'PortalUsedCompanies'){
        //     $fields             =   'crm_companies.CompanyName,max(LoginTime) as Last_Logged,,list1.ListDesc as SeniorManager,list2.ListDesc as JuniorManager,plc_companies.PlcSeniorManagerId_FK';
        //     $result             =   $this->PortalUsedCompanies($meta,$fields);

        // }else if($meta['type'] == 'PortalNotUsedCompanies'){
        //     $fields             =   'plc_companies.CompanyId';
        //     $portalUsedIds      =   $this->PortalUsedCompanies($meta,$fields)->data;
        //     $testCompanies      =   TEST_COMPANIES;
        //     if(is_array($portalUsedIds)){
        //         foreach($portalUsedIds as $portalUsedId){
        //             $testCompanies[]    =   $portalUsedId->CompanyId;
        //         } 
        //     }        
        //     $meta['where_in']   =   array('plc_companies.CompanyId' => implode(',',$testCompanies));
        //     $result =   $this->PortalNotUsedCompanies($meta);
        // }
        
        // $db      = \Config\Database::connect();
        // echo $db->getLastQuery();
        // die();
        if($meta['file'] == 'excel'){
            if($result->data == ''){
                $data   =   array('status' => 0);
                return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 
            }
            else{
                $data   =   (new \App\Models\CompanyModel())->generateExcel($result->data,$meta['type']);
                return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 
            }
        }else{
            return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 

        }    
    }

    public function InvitationSentCompanies($meta){
        $select             =   'Id,UserName,MIN(DATE(LoginTime)) as DateFirstLogin';
        $where              =   'Portal = 3';
        $groupBy            =   'UserName';   
        $TEMP_LOGS          =   (new \App\Models\CompanyModel())->createTempTable('TEMP_LOGS','logs',$select,$where,$groupBy);
        $fields             =   "crm_companies.CompanyName,crm_companies.CompanyEmail,list1.ListDesc as PortfolioManager,list2.ListDesc as AccountManager,GROUP_CONCAT(DISTINCT(DATE(plc_users.CreatedAt)) SEPARATOR ',')as DateInviteIssued,DateFirstLogin";
        $meta['groupBy']    =   'plc_companies.CompanyId';
        $meta['where_not_in']   =   array('plc_companies.CompanyId' => implode(',',TEST_COMPANIES));
        $dbModel            = (new \App\Models\CompanyModel());

        $join               =   [[
                'table'     => 'crm_companies',   
                'condition' => 'crm_companies.CompanyId = plc_companies.CrmCompanyId and crm_companies.RecordStatus = 1',
                'jointype'  => ''
        ],[
                'table'     => 'plc_users',   
                'condition' => 'plc_users.usercompanyid_fk = plc_companies.CompanyId and plc_users.RecordStatus = 1 and plc_users.Active = 1 ',
                'jointype'  => ''
          ],[
                'table'     => 'listmst as list1',
                'condition' => 'plc_companies.PlcSeniorManagerId_FK = list1.Id',
                'jointype'  => 'left'
          ],[     
                'table'     => 'listmst as list2',
                'condition' => 'plc_companies.PlcJuniorManagerId_FK = list2.Id',
                'jointype'  => 'left'
            ],[
                'table'     => 'TEMP_LOGS',   
                'condition' => 'plc_users.UserEmail = TEMP_LOGS.UserName',
                'jointype'  => 'LEFT'
          ],
      ];
        
        $meta['where']      =   'plc_companies.RecordStatus = 1 and plc_companies.CompanyStatus = 1';

        return $dbModel->paginated($fields,$join,$meta);
        //  $dbModel->paginated($fields,$join,$meta);
        //  $db      = \Config\Database::connect();
        // echo $db->getLastQuery();
        // die();

        
    }
    public function InvitationNotSentCompanies($meta){
        $fields             =   'crm_companies.CompanyName,crm_companies.CompanyEmail,list1.ListDesc as PortfolioManager,list2.ListDesc as AccountManager,CompanyStatus';
        $meta['where_not_in']   =   array('plc_companies.CompanyId' => implode(',',TEST_COMPANIES));
        $meta['groupBy']    =   'plc_companies.CompanyId';
        $dbModel            = (new \App\Models\CompanyModel());

        $join               =   [[
                'table'     => 'crm_companies',   
                'condition' => 'crm_companies.CompanyId = plc_companies.CrmCompanyId',
                'jointype'  => 'left'
        ],[
                'table'     => 'plc_users',   
                'condition' => 'plc_users.usercompanyid_fk = plc_companies.CompanyId',
                'jointype'  => 'LEFT'
          ],[
                    'table'=>'listmst as list1',
                    'condition'=>'plc_companies.PlcSeniorManagerId_FK = list1.Id',
                    'jointype' => 'left'
          ],[     'table'=>'listmst as list2',
                    'condition'=>'plc_companies.PlcJuniorManagerId_FK = list2.Id',
                    'jointype' => 'left'
          ],
        ];
        $meta['where']      =   'crm_companies.RecordStatus = 1 AND plc_companies.RecordStatus = 1 AND plc_companies.CompanyStatus = 1 AND plc_users.UserCompanyId_FK IS NULL';

        return $dbModel->paginated($fields,$join,$meta);
    }
    // public function PortalUsedCompanies($meta,$fields){
    //     $meta['where_in']   =   array('plc_companies.CompanyId' => implode(',',TEST_COMPANIES));
    //     $meta['groupBy']    =   'plc_users.UserCompanyId_FK';
    //     $dbModel            = (new \App\Models\UserModel());

    //     $join               =   [[
    //             'table'     => 'plc_companies',   
    //             'condition' => 'plc_companies.CompanyId = plc_users.usercompanyid_fk',
    //             'jointype'  => ''
    //     ],[
    //             'table'     => 'crm_companies',   
    //             'condition' => 'crm_companies.CompanyId = plc_companies.CrmCompanyId',
    //             'jointype'  => ''
    //     ],[
    //             'table'     => 'logs',   
    //             'condition' => 'plc_users.UserEmail = logs.UserName',
    //             'jointype'  => ''
    //       ],
    //   ];
    //   $meta['where']        =   ' and plc_companies.RecordStatus = 1 and plc_users.RecordStatus = 1 and crm_companies.RecordStatus = 1 and plc_companies.CompanyStatus = 1 and logs.Portal = 3';

    //     return $dbModel->paginated($fields,$join,$meta);
    // }

    // public function PortalNotUsedCompanies($meta){
    //     $fields             =   'crm_companies.CompanyName,crm_companies.CompanyEmail';
    //     $meta['groupBy']    =   'plc_users.UserCompanyId_FK';
    //     $dbModel            = (new \App\Models\UserModel());

    //     $join               =   [[
    //             'table'     => 'plc_companies',   
    //             'condition' => 'plc_companies.CompanyId = plc_users.usercompanyid_fk',
    //             'jointype'  => ''
    //     ],[
    //             'table'     => 'crm_companies',   
    //             'condition' => 'crm_companies.CompanyId = plc_companies.CrmCompanyId',
    //             'jointype'  => ''
    //     ],[
    //             'table'     => 'logs',   
    //             'condition' => 'plc_users.UserEmail = logs.UserName',
    //             'jointype'  => 'LEFT'
    //       ],
    //   ];
    //   $meta['where']        =   ' and plc_companies.RecordStatus = 1 and plc_users.RecordStatus = 1 and crm_companies.RecordStatus = 1 and plc_companies.CompanyStatus = 1 and logs.Id IS NULL';

    //     return $dbModel->paginated($fields,$join,$meta);
    // }

}