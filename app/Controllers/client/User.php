<?php namespace App\Controllers;
use App\Controllers\BaseController;

class User extends BaseController
{
	protected $dbModel;

	public function __construct()
	{
		$this->dbModel = new \App\Models\UserModel();
	}

	public function resetPassword(){
		

		$request = $this->request->getPost();
		$userId = session()->get('plc_userID');
		$response = $this->dbModel->resetPassword($userId);
		return (json_encode($response,JSON_NUMERIC_CHECK | JSON_PRETTY_PRINT));
	}
	/*change password button added */
	
	public function changePassword(){

       $requestData 	= 	$this->request->getRawInput();
       $username 		= 	session()->get('plc_userEmail');
       $Currentpassword = 	$requestData['Currentpassword'];
       $newpassword 	=  	$requestData['Newpassword'];
       $validateUser	=   $this->dbModel->validateUserDetails( $username , $Currentpassword );

       if($validateUser->status == 1){

			$id 			=	session()->get('plc_userID'); 
			$newpassword 	= 	password_hash($newpassword,PASSWORD_DEFAULT);
			$response 		= 	$this->dbModel->changePassword($id,$newpassword);
			if($response){
				$data = array("status" => 1);
				return (json_encode($data,JSON_NUMERIC_CHECK | JSON_PRETTY_PRINT));						 	 	       			
			}				
		}
		else{
 			$data = array("status" => 0);	
 			return (json_encode($data,JSON_NUMERIC_CHECK | JSON_PRETTY_PRINT));							 	  
		}

	
	}
	
	public function changeProfilePicture(){   

		 $valid = $this->validate([
            'profilePicture' => [
                'uploaded[profilePicture]',
                'mime_in[profilePicture,image/jpg,image/jpeg,image/png]',
            ]
        ]);
		if (!$valid) {
            $data = array("status" => 0,'Message' => 'Choose a valid file');	
 			return (json_encode($data,JSON_NUMERIC_CHECK | JSON_PRETTY_PRINT));	
        }else{
        	$files 			= 	$this->request->getFile('profilePicture');
        	$response 		= 	$this->dbModel->uploadFile($files);
        	if($response){
        		$data = array("status" => 1,'data' => $response);	
 				return (json_encode($data,JSON_NUMERIC_CHECK | JSON_PRETTY_PRINT));
        	}else{
        		$data = array("status" => 0,'Message' => 'Failed to upload');	
 				return (json_encode($data,JSON_NUMERIC_CHECK | JSON_PRETTY_PRINT));	
        	}
        }
	}
}