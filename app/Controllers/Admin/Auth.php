<?php namespace App\Controllers\Admin;
use App\Controllers\BaseController;

use App\Models\StaffModel;

class Auth extends BaseController
{
	protected $dbModel;

	public function __construct()
	{
		$this->dbModel = new StaffModel();
	}

	public function login()
	{
		helper('form');
		$excludeAutharray   =   array('thankyou','login','twofactorVerify');
		if ($this->request->getMethod() == 'post')
		{
			$rules = [
				'UserName'		=> 'required',
				'UserPassword' 	=> 'required',
			];

			$userName 			= 	$this->request->getPost('UserName');
			$userPassword 		= 	$this->request->getPost('UserPassword');
			if (! $this->validate($rules))
			{
				return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
			}
			else
			{
				$validateUser	=   $this->dbModel->validateUserDetails( $userName , $userPassword, 'login' );
				if($validateUser->status == 1)
				{					
					$userDetails =	$validateUser->data;
					if( $userDetails->FailedAttempts >= FAILED_ATTEMPTS_MAX )
					{
						$this->loginLog(0,$userName,$userPassword,5,'','Failed Attempts');	
						return redirect()->back()->withInput()->with('error', lang('Errors.login.AccountBlocked'));					
					}
					else if($userDetails->ItaxAccess == 0){
							return redirect()->to( base_url('admin'))->withInput()->with('error', lang('Errors.login.AccessDenied'));	

					}
					else
					{
						$this->setUserSession($userDetails);
						$twoFactor		=	session()->get('ITAX_Two_Factor');
						$DeactivateMFA  =   session()->get('DeactivateMFA');
                        
						if($twoFactor == 1 && $DeactivateMFA==0 ){ 	
							$this->loginLog(1,$userName,$userPassword);
							return redirect()->to( base_url('admin/twofactorVerify'))
							->deleteCookie('UserName')
							->deleteCookie('UserPassword');
						}else{
							$this->loginLog(1,$userName,$userPassword);
							return redirect()->to( base_url('admin/dashboard'))
							->deleteCookie('UserName')
							->deleteCookie('UserPassword');

						}
						// $this->setUserSession($userDetails);
						// return redirect()->to( base_url('admin/dashboard'));
					}
				}
				else
				{
					$Isinactive    = 'INACTIVE';
					$this->loginLog(0,$userName,$userPassword,5,'','',$Isinactive);	
					$AccessDenialEmail 	=   $this->dbModel->SendAccessDenialEmail($userName);
					return redirect()->back()->withInput()->with('error', lang('Errors.login.Deactivated'));
				}
			}
		}

		$googleClient 	=	$this->initialiseOAuth();
		$code 			=	$this->request->getVar('code');
		if( $code )
		{			
			try 
			{
				$googleClient->authenticate($code);    
				$accessToken 		= 	$googleClient->getAccessToken();  

				if( isset($accessToken) )
				{

					parse_str(service('uri')->getQuery(),$queryparams);					
					if($queryparams['state'])
					{
						$redirect	=	explode(':',$queryparams['state'])[1];
					}			
					
			      	$oauth2 		= 	new \Google_Service_Oauth2($googleClient);
			      	$userinfo 		= 	$oauth2->userinfo->get();       
					$userEmail 		= 	$userinfo->getEmail(); 
					$LoggedInGmail  = 1;
					
					$validateUser	=   $this->dbModel->validateUserDetails( $userEmail, '', 'oauth');
					if(in_array($redirect,$excludeAutharray))
					{
						$redirect	=	'admin/dashboard';
					}

					if($validateUser->status == 1)
					{						
						$userDetails =	$validateUser->data;
						if( $userDetails->FailedAttempts >= FAILED_ATTEMPTS_MAX )
						{
							$this->loginLog(0,$userEmail,'',5,$LoggedInGmail,'Failed Attempts');
							return redirect()->back()->withInput()->with('error', lang('Errors.login.AccountBlocked'));									
						}
						else if($userDetails->ItaxAccess == 0){
							return redirect()->to( base_url('admin'))->withInput()->with('error', lang('Errors.login.AccessDenied'));	

						}
						else
						{
							$file_name	=	'custom/media/usericon/uIcon_'.$userDetails->Id.'.jpg';
							if(!file_exists($file_name))
								file_put_contents( $file_name,file_get_contents($userinfo->getPicture()));
							
							$this->setUserSession($userDetails, $userinfo, $accessToken);
							
							$twoFactor      =   session()->get('ITAX_Two_Factor');
                            $DeactivateMFA  =   session()->get('DeactivateMFA');
                           

                            if($twoFactor == 1 && $DeactivateMFA==0 ){ 
                                $this->loginLog(1,$userEmail,'',5,$LoggedInGmail);    
                                return redirect()->to( base_url('admin/twofactorVerify'))
                                ->deleteCookie('UserName')
                                ->deleteCookie('UserPassword');
                            }else{
                            	  $this->loginLog(1,$userEmail,'',5,$LoggedInGmail); 
                                return redirect()->to( base_url('admin/dashboard'))
                                ->deleteCookie('UserName')
                                ->deleteCookie('UserPassword');

                            }
						}
					}
					else
					{
						$LoggedInGmail = 1;
						$Isinactive    = 'INACTIVE';
                        $this->loginLog(0,$userEmail,'',5,$LoggedInGmail,'',$Isinactive); 	
						$AccessDenialEmail 	=   $this->dbModel->SendAccessDenialEmail($userEmail);
						return redirect()->back()->withInput()->with('error', lang('Errors.login.Deactivated'));
					}
				}
				else
				{
					return redirect()->back()->withInput()->with('error', lang('Errors.login.AccessDenied'));
				}				
			}
			catch (\Exception $e)
			{
				return redirect()->back()->withInput()->with('error', lang('Errors.general.CatchException'));
			}
		}
		
		
		$data['authUrl']		=	$googleClient->createAuthUrl();
		$data['pageTitle'] 		= 	lang('General.title.admin.titleLogin.index'); 
		return view('admin/auth/login',$data);
	}

	public function logout( $page = 'admin/thankyou' )
	{
		session()->destroy();
		return redirect()->to($page);
	}

	public function thankyou()
	{
		$googleClient 		=	$this->initialiseOAuth();
		$data['authUrl']	=	$googleClient->createAuthUrl();
		$data['pageTitle'] 	= 	lang('General.title.admin.titleLogin.thankyou'); 
		return view('auth/thankyou',$data);
	}

	private function setUserSession($userDetails, $userinfo = '', $accessToken = '')
	{
		//$roles 							=	(new \App\Models\RoleModel())->fetch($userDetails->Id);
		$roleModel       				=   new \App\Models\RoleModel();
        $roles         					=   $roleModel->select('role.roleId')
												->where('users_roles.UserId',$userDetails->Id)
												->join('role', 'users_roles.RoleId = role.id', 'left')
												->get()->getResult();
		$userRoles 						= 	array_column($roles,'roleId');												
		$sessionData 					= 	[
			'itax_adminUserID'			=> 	$userDetails->Id,
			'itax_adminImageUrl'  		=> 	$userinfo != '' ? $userinfo->getPicture() : base_url('custom/media/usericon/default.jpg'),
			'itax_adminGivenName'  		=> 	$userinfo != '' ? $userinfo->getGivenName() : '',
			'itax_adminDisplayName'		=>	$userDetails->DisplayName,
			'itax_adminEmail'			=> 	$userDetails->Email,
			'itax_userRoles'			=> 	$userRoles,
			'itax_accessToken'			=>	$accessToken,
			'itax_adminIsFeneroId'		=>	$userDetails->IsFeneroId,
			'itax_isAdminLoggedInCheck' 	=> 	true,
			'ITAX_Two_Factor' 	        =>  $userDetails->ITAX_Two_Factor,
			'ITAX_Two_Factor_Secret'	=>  $userDetails->ITAX_Two_Factor_Secret,
			'DeactivateMFA'             =>	$userDetails->DeactivateMFA,
			'ITAX_MFAReset'             =>	$userDetails->ITAX_MFAReset,
			'Deactivate_Reset'          =>	$userDetails->Deactivate_Reset,
			'itax_UserName'  		    => 	$userDetails->UserName,

		];
		session()->set($sessionData);
	}

	protected function initialiseOAuth()
	{
		require_once APPPATH.'Libraries/vendor/autoload.php';

		$redirect 	= str_replace('login/','',join('/',service('uri')->getSegments()));
		
		$google = config('Google');
		$varGoogleClientId 		=	$google->clientid;
		$varGoogleClientSecret 	=	$google->clientsecret;
		
		$googleClient	=	new \Google_Client();
		$googleClient->setClientId($varGoogleClientId);
		$googleClient->setClientSecret($varGoogleClientSecret);
		
		$googleClient->setRedirectUri(base_url('admin'));
		
		$googleClient->setState("redirect:$redirect"); //$googleClient->setState('redirect:contact/2');

		$googleClient->addScope('email');
		$googleClient->addScope('profile');
		
		return $googleClient;
	}
	
	function extendSession(){

		helper('auth');
		$isLoggedIn         =   IsAdminLoggedIn();
		if(!$isLoggedIn){
			$data                   =   array(
	            'status'            =>  0,
	            'message'           =>  'timeout',
	            'data'              =>  '',
	        );
		}else{
			$data                   =   array(
	            'status'            =>  1,
	            'message'           =>  'extended',
	            'data'              =>  '',
	        );

		}
        return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
	}


	public function twoFactor(){
		
		$UserName            =  $this->request->getPost('UserName');
		$GoogleAuthenticator =  new \App\Libraries\GoogleAuthenticator();
		$secret              =  $GoogleAuthenticator->createSecret();
		$data['qrCodeUrl'] 	 = 	$GoogleAuthenticator->getQRCodeGoogleUrl('Income Tax Mentis',$UserName, $secret);
		$data['secret'] 	 = $secret;
		return json_encode($data); 
	}


	public function EnabletwoFactor($event = 0){

		$GoogleAuthenticator =  new \App\Libraries\GoogleAuthenticator();
		$Secret              =  $this->request->getPost('secret');
		$Inputcode 		     =	$this->request->getPost('Code');
	    $Code                =  str_replace(' ', '', $Inputcode);
		// $Code                =  $this->request->getPost('Code');		    			
		$checkResult 	     = 	$GoogleAuthenticator->verifyCode($Secret, $Code, 2); // 2 = 2*30sec clock tolerance
		if ($checkResult) {
			$event = 1;
			$updateData = array(
				'ITAX_Two_Factor'		    =>	$event,	
				'ITAX_Two_Factor_Secret'	=>	$Secret,	
				'DeactivateMFA'	            =>  0,
				'ITAX_MFAReset'	            =>  0
			);

			 	// $id  =	session()->get('itax_adminUserID');
			 	// $this->dbModel->updateData($id,$updateData);
	
			$id['Id'] = session()->get('itax_adminUserID');
			(db_connect())->table('users')->update($updateData,$id);				
			// $result	=	$this->dbModel->EnabletwoFactor($updateData);								
			$sessionData 	= 	[
				'ITAX_Two_Factor'	        => 	$event,
				'ITAX_Two_Factor_Secret'	=>	$Secret,
				'DeactivateMFA'	            =>  0,
				'ITAX_MFAReset'	            =>  0
			];
		    session()->set($sessionData);
			$data 						= 	array(
				'message' 			=> 	"You have successfully enrolled for 2-Step Verification.",
				'status' 			=> 	1
			);
				
		} else {
			$data 						= 	array(
			'message' 			=> 	"You entered an unrecognised code. Please try again or contact the team for help.",
			'status' 			=> 	0
			);				
		}

		return json_encode($data); 
	}
		public function twofactorVerify(){
	
		if ($this->request->getMethod() == 'post')
		{		
			
			$Inputcode 		           =	$this->request->getPost('Authentication');
	        $VerifyCode                =    str_replace(' ', '', $Inputcode);

			$rules = [
				'Authentication '		=> 'required',
				
			];

			if (! $this->validate($rules))
				{	
					$session = session();      
					$session->set('itax_isAdminLoggedInCheck',false);
					return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
				}else{
					$GoogleAuthenticator =  new \App\Libraries\GoogleAuthenticator();
					$VerifyCode          =  $VerifyCode;
			
					$secret		         =	session()->get('ITAX_Two_Factor_Secret');
					$checkResult 	     = 	$GoogleAuthenticator->verifyCode($secret,$VerifyCode,2);								
					if ($checkResult) {	
						$session = session();
		                $session->set('itax_isAdminLoggedInCheck',true);
                        $this->dbModel->LogsDetails($session->get('itax_UserName'),1);
						return  redirect()->to( base_url('admin/dashboard'));
					}else{
						$session = session();
		                $session->set('itax_isAdminLoggedInCheck',false);
                         $this->dbModel->LogsDetails($session->get('itax_UserName'),0,'Mismatch in Authentication code');
						return redirect()->back()->withInput()->with('error', 'Mismatch in Authentication code');				
						
					}
				}	
	 	}
		helper('form');
		helper('view');			
		$session = session();      
		$session->set('itax_isAdminLoggedInCheck',false);
		$data['pageTitle'] 		= 	lang('General.title.user.titleDashboard.verification');  
		$data['pageHeading'] 	= 	'Two Factor Authentication';
		return view('admin/dashboard/twofactorVerify',$data);		
    }
	public function loginLog($loginStatus,$userName,$userPassword='',$portal = 5,$LoggedInGmail='',$ErrorMessage  = '',$Isinactive = ''){


        $session = session();      
	
		$newpassword  = !empty($userPassword) ? password_hash($userPassword, PASSWORD_DEFAULT) : null;
		if($loginStatus == 1){
			$userName 				= 	$userName;
			$loginSuccess 			=	1;

			$updateData 			= 	array(
				'LastLogin'			=>	date("Y-m-d H:i:s"),
				'FailedAttempts'	=>	0,		
			);	
			
			$this->dbModel->where('Id', $session->get('itax_adminUserID'));
			$insert	 				= 	$this->dbModel->update('users',$updateData);
		}else{	
			$userName 				= 	$userName;
			$loginSuccess 			=	0;
			if($Isinactive != ''){
				$LoginTimestamp    = date('Y-m-d H:i:s');
				$Userpassword = $newpassword;
				$ErrorMessage = 'Your account has been deactivated';

			}
		}	
		$agent = $this->request->getUserAgent();
		if (!empty($_SERVER['HTTP_CLIENT_IP'])){
			//whether ip is from share internet
			$ip_address = $_SERVER['HTTP_CLIENT_IP'];
		}elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
			//whether ip is from proxy
			$ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
		}else{
			//whether ip is from remote address
			$ip_address = $_SERVER['REMOTE_ADDR'];
		}

		$mobile 				= 	'';
		if($agent->isMobile()){

			$mobile = $agent->getMobile();
		}

			
		
		
		$insertData 				= 	array(
			'UserName'				=>	$userName,
			'Portal'				=>	$portal,
			'LoginTime'				=>	date("Y-m-d H:i:s"),
			'IpAddress'				=>	$ip_address,
			'BrowserType'			=>	$agent->getBrowser(),
			'BrowserVersion'		=>	$agent->getVersion(),
			'Mobile'				=>	isset($mobile) ? $mobile : '',
			'Platform'				=>	$agent->getPlatform(),
			'LoginSuccess'			=>	$loginSuccess,
			'UserPassword'          =>  isset($newpassword) ? $newpassword : '',
			'ErrorMessage'          =>  isset($ErrorMessage) ? $ErrorMessage : '',
			'LoginTimestamp'        =>  date('Y-m-d H:i:s'),
			'LoggedInGmail'         => !empty($LoggedInGmail) ? 1 : 0,
		);

		$this->dbModel->customInsert('logs',$insertData);


	}

	
}
