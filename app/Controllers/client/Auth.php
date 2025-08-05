<?php namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
	protected $dbModel;
	public function __construct()
	{
		$this->dbModel = new UserModel();
	}

	public function login()
	{
		helper('form');
		if ($this->request->getMethod() == 'post')
		{
			$rules = [
				'UserName'		=> 'required',
				'UserPassword' 	=> 'required',
			];

			$excludeAutharray   =   array('thankyou','login');
			$userName 			= 	$this->request->getPost('UserName');
			$userPassword 		= 	$this->request->getPost('UserPassword');
			$rememberMe 		= 	$this->request->getPost('rememberMe');
			
			if (! $this->validate($rules))
			{
				return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
			}
			else
			{
				$validateUser	=   $this->dbModel->validateUserDetails( $userName , $userPassword );
				if($validateUser->status == 1)
				{

					$this->loginLog(1);
					//remove admin related session items
					session()->remove('plc_adminUserID');					
					session()->remove('plc_isAdminLoggedInCheck');
					session()->remove('plc_adminImageUrl');
					session()->remove('plc_adminGivenName');
					session()->remove('plc_adminDisplayName');
					session()->remove('plc_adminEmail');

					$userDetails =	$validateUser->data;
					if( $userDetails->FailedAttempts >= FAILED_ATTEMPTS_MAX )
					{
						return redirect()->back()->withInput()->with('error', lang('Errors.login.AccountBlocked'));					
					}
					else
					{
						
						$this->setUserSession($userDetails);

						if($rememberMe){
							
							return redirect()->to( base_url('home'))
								->setCookie('UserName', $userName, 86500)
								->setCookie('UserPassword', $userPassword, 86500);
						}else
						{
							return redirect()->to( base_url('home'))
								->deleteCookie('UserName')
								->deleteCookie('UserPassword');
							
						}
						
						
					}
					
				}
				else
				{
					$this->loginLog(0);	
					return redirect()->back()->withInput()->with('error', $validateUser->message);
				}
			}
		}
		
		$data['pageTitle'] 		= 	lang('General.title.user.titleLogin.index'); 
		return view('auth/login',$data);
	}

	public function loginLog($loginStatus){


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
			'UserName'				=>	$this->request->getPost('UserName'),
			'Portal'				=>	PORTAL_TYPE_ID_IN_LOGS_TABLE,
			'LoginTime'				=>	date("Y-m-d H:i:s"),
			'IpAddress'				=>	$ip_address,
			'BrowserType'			=>	$agent->getBrowser(),
			'BrowserVersion'		=>	$agent->getVersion(),
			'Mobile'				=>	$mobile,
			'Platform'				=>	$agent->getPlatform(),
			'LoginSuccess'			=>	$loginStatus,
		);

		$this->dbModel->customInsert('logs',$insertData);
	}

	public function logout( $page = 'thankyou' )
	{
		session()->destroy();
		return redirect()->to($page);
	}

	public function thankyou()
	{
		$data['pageTitle'] 	= 	lang('General.title.user.titleLogin.thankyou'); 
		return view('auth/thankyou',$data);
	}


public function forgetpassword()	//forget password by safavana
	{ 

		$data['pageTitle'] 	= 	lang('General.title.user.titleLogin.forgotpassword'); 

		if ($this->request->getMethod() == 'post')
		{			
			$userEmail 			= 	$this->request->getPost('UserEmail');
			$rules = [
				'UserEmail'		=> 'required|valid_email',
				
			];

			if (! $this->validate($rules))
				{
					return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
				}else{
					// print_r($userEmail );
					// die();
					$where			=	array('UserEmail' => $userEmail,'RecordStatus' => 1);
                 	$validateUser	=   $this->dbModel->customFetch('plc_users','*',$where);				
                 	if($validateUser->getResult()){ 
                 	  
                 		foreach($validateUser->getResult() as $row ){

							$id					=	$row->UserId;
							$email				=	$row->UserEmail;
							$displayName		=	$row->UserFirstName.' '.$row->UserLastName;
						}
						$userDetails			=	$validateUser->getRow();
						$change	=	$this->dbModel->forgotPassword($id);
						if($change){
						
							$mail	=	$this->VerificationMail($id,$change,$email,$displayName);
							if($mail){
								// return redirect()->route('login')->withInput()->with('message', 'We emailed a password reset link to '.$userEmail.'.<br/> Please follow the instructions in that email');

								$data['userEmail'] = substr($userEmail, 0, 3).'******'.substr($userEmail, strpos($userEmail, "@"));
								return view('auth/sent-resetpasswd-link',$data);

							}else{
								return redirect()->route('login')->withInput()->with('error', 'Error in sending mail');
							}

						}else{
							return redirect()->back()->withInput()->with('error', 'Error');
						}

					}else{

					return redirect()->back()->withInput()->with('error', lang('Errors.login.EmailNotExist'));
					}

			
		}
	}
		
		return view('auth/forgotpassword',$data);	

}

	private function setUserSession($userDetails)

	{
		$params             =   array(
               'COMPANYID'     	=>  $userDetails->CapissoCompanyId, 
               'USER'     		=>  $userDetails->CapissoUserId,
               'USERPASS'     	=>  $userDetails->UserPassword,
               'USERTYPE'       =>  'CONTRACTOR',
        );
        $CapissoAccessToken             =   $this->dbModel->APICall("generateAccessToken",'post',$params);
		
		$sessionData 	= 	[
			'plc_userID'				=> 	$userDetails->UserId,
			'plc_userDisplayName'		=>	$userDetails->UserFirstName.' '.$userDetails->UserLastName,
			'plc_ImageUrl'				=>	($userDetails->UserImage)?base_url('custom/media/usericon/'.$userDetails->UserImage):base_url('custom/media/usericon/default.jpg'),
			'plc_userEmail'				=> 	$userDetails->UserEmail,
			'plc_CompanyId_FK'			=>	$userDetails->UserCompanyId_FK,
			'plc_CapissoCompanyId_FK'	=>	$userDetails->CapissoCompanyId,
			'plc_isLoggedInCheck' 		=> 	true,
			'accessToken'				=>  $CapissoAccessToken->data,
		];
		session()->set($sessionData);
		
	}
	function VerificationMail($id,$key,$email,$name){

		helper('et');
		$id				=	base64_encode($id);
		$link			= '<a href="'.base_url('resetpassword/'.$id.'/'.$key).'">Click here to reset your password</a>';	
		$subject 		= "Reset your Password";
		$message 		= "Hi ".$name.",<br/><br/>We've received a request to reset your password to your account on myFeneroPSC.&nbsp;You can reset your password using this link.<br /><br/>".$link."<br /><br />If you didn't make the request, you can just ignore this email.<br /><br /><br />Thanks,<br /><b>Fenero PSC Team</b>";	
		$queueData = [
			"MESSAGE_MAIL"	=>	$message,
			"SUBJECT"		=>	$subject,
			"TO_MAIL"		=>	$email
		];
		$response = sendEmailDirect($queueData);
		if($response){
			return true;
		}else{
			return false;
	}
}
public function resetpassword($id,$key){

		$id=base64_decode($id);
		if ($this->request->getMethod() == 'post')
			{			
			$rules = [
				'NewPassword'		=> 'required',
				'ConfirmPassword'	=> 'required'
				
			];
			if (! $this->validate($rules)){

					return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
			}else{	
				    $strength			=	$this->request->getpost('strength_msg');
					$password			=	$this->request->getpost('NewPassword');
					$repeatPassword		=	$this->request->getpost('ConfirmPassword');
					$newpassword 		= 	password_hash($repeatPassword,PASSWORD_DEFAULT);
					// PLC-70 & PLC-71 : Password strength validation while on reset password, Change the success message of Forgot Password
					if($strength	 == 'Too short' || $strength	 == 'Weak'){
						return redirect()->back()->withInput()->with('error', 'Please choose a stong password');
					}
					elseif($password != $repeatPassword){

						return redirect()->back()->withInput()->with('error', 'Password Mismatch');
					}else{

						$reset	=	$this->dbModel->setNewPassword($id,$password,$newpassword);
						if($reset){

							return redirect()->route('login')->withInput()->with('message', 'Password changed successfully');
							
						}else{
							return redirect()->back()->withInput()->with('error', 'Reset Failed');
						}
					}					
			}
		
		}
		if($id != "" && $key != ""){

			$where	=	array('UserId' => $id);
			$result	=	$this->dbModel->customFetch('plc_users','ActivationCode',$where)->getRow();
			$ckey	=	$result->ActivationCode;
			if($key == $ckey){

				$data['id']					=	$id;
				$data['key']				=	$key;
				$data['pageTitle'] 	= 	lang('General.title.user.titleLogin.changepassword'); 
				return view('auth/resetpassword',$data);
	
			}else{
				
				return redirect()->route('login')->withInput()->with('error', 'Invalid url');
			}
		}else{
				return redirect()->route('login')->withInput()->with('error', 'Invalid url');
		}
	}
	
}


