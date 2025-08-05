<?php namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * Company
 */
class Company extends BaseController
{
    protected $dbModel;
    protected $companyId;
	
	public function __construct()
	{
        $this->dbModel      =   new \App\Models\CompanyModel();
        $this->companyId    =   session()->get('plc_CompanyId_FK');
    }

    public function index()
    {
        helper('form');
		helper('view');
        
		$result = $this->dbModel->fetch($this->companyId);
		
		$data['pageTitle'] 		= 	lang('General.title.user.titleCompany.index'); 
        $data['pageHeading']    =   'Company'; 
		$data['mainContent']	=	'company/show';
        $data['company'] = $result->data;
        return view('layout/layout',$data);
    }    

    public function goto($companyId='', $CapissoCompanyId = ''){   

        if($companyId){

            
            $Where              =   array('users.Id' => session()->get('plc_adminUserID'), 'users.RecordStatus' => 1 , 'users.IsActive' => 1);
            $Users              =   $this->dbModel->customFetch('users','users.*',$Where)->getRow();
            $params             =   array(
               'COMPANYID'      =>  $CapissoCompanyId, 
               'USER'           =>  $Users->CapissoUserId,
               'USERPASS'       =>  $Users->CapissoPassword,
               'USERTYPE'       =>  'FENERO',
            );
            $CapissoAccessToken             =   $this->dbModel->APICall("generateAccessToken",'post',$params);

            $sessionData    =   [

                'plc_CompanyId_FK'          =>  $companyId,
                'plc_CapissoCompanyId_FK'   =>  $CapissoCompanyId,
                'plc_isLoggedInCheck'       =>  true,
                'plc_userID'                =>  session()->get('plc_adminUserID'),
                'plc_userDisplayName'       =>  session()->get('plc_adminDisplayName'),
                'plc_ImageUrl'              =>  session()->get('plc_adminImageUrl'),
                'plc_userEmail'             =>  session()->get('plc_adminEmail'),
                'accessToken'               =>  $CapissoAccessToken->data,
            ];

            session()->set($sessionData);
            return redirect()->to( base_url('home'));
        }
    }

}