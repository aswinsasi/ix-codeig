<?php namespace App\Models;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\Model;
use App\Models\BaseModel;

class UserModel extends BaseModel
{
	protected $table;
	protected $primaryKey;
	protected $allowedFields;
	protected $returnArray	=	[
		'status' 	=>	0,
		'data'		=> 	'',
		'message'	=> 	''
	];
	public function __construct()
	{
		$this->table			=	'plc_users';
		
		$col_prefix				= 	'User';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';

		$this->allowedFields= db_connect()->getFieldNames($this->table);
	}

	/**
	 * fetch data from db and return Paginated data
	 * only returns data for single page
	 *
	 * @return object
	 */
	public function paginated($Field =  null,$joins,$meta){
		$fields    =	$this->getSelectString($this->allowedFields, $this->table);
		if($Field != null){
			$fields    =	$Field;
		}    	
		return parent::fetchPaginated($fields,1,$joins,$meta);
    }
	public function fetchPaginated($fields=NULL, $status = 1, $joins = null,$meta=NULL)
    {
		$fields = $this->getSelectString($this->allowedFields, $this->table);
		$fields .= ", CompanyName";
	
		$joins = [
		 	['table'=>'plc_companies','condition'=>'plc_users.UserCompanyId_FK = plc_companies.CompanyId','jointype' => 'left'],
		 	['table'=>'crm_companies','condition'=>'plc_companies.CrmCompanyId = crm_companies.CompanyId','jointype' => 'left'],
		];

		$result = parent::fetchPaginated($fields,1,$joins);
		
		//add DisplayName field for remote select2
		if($result->status==1){
			foreach( $result->data as &$row) {
				$row->DisplayName = $row->UserFirstName . ' ' . $row->UserLastName;
			}
		}
		
        return $result;
	}

	public function fetchAllBy($where='')
	{
		$fields = implode(", ",$this->allowedFields);
		
		return $this
				->select($fields)
				->get()
				->getResult();
		
	}

	public function getUsersList()
	{
		
		$fields = implode(", ",$this->allowedFields);
		
		$where		=	[
			'Active'		=>	1,
			'RecordStatus'	=>	1
		];
		$orderBy		=	'DisplayName';
		$returnObj 		= 	$this
								->select($fields)
								->where('Active',1)
								->where('RecordStatus',1)
								->orderBy($orderBy)
								->get();
													
		return (object)$returnObj->getResult();
	}

	public function validateUserDetails($userName , $userPassword)
	{		
		
		if (empty($userPassword))
        {
            return (object)$this->returnArray;
        }
		$fields 	=	parent::getSelectString($this->allowedFields, $this->table);
	    $returnObj 	= 	$this
						->select($fields.',plc_companies.CapissoCompanyId')
						->join('plc_companies','plc_companies.CompanyId = plc_users.UserCompanyId_FK and plc_companies.RecordStatus = 1')
						->where('plc_users.Active',1)
						->where('plc_users.RecordStatus',1)
						->where('plc_users.UserEmail',$userName)
						->get();	
        
		if( $returnObj )	
		{
			if($returnObj->connID->affected_rows)
			{
				$result = password_verify($userPassword , $returnObj->getRow()->UserPassword);		
				if (! $result)
				{
					$this->returnArray['message']	= 	lang('Errors.login.PasswordIncorrect');
				}
				else
				{
					$this->returnArray['status']	=	1;
					$this->returnArray['data']		=	$returnObj->getRow();
				}	
							
			}else{
				$this->returnArray['message']	= 	lang('Errors.login.Forbidden');
			}

		}else{

			$this->returnArray['message']	= 	lang('Errors.login.Forbidden');
		}
		return (object)$this->returnArray;
	}

	public function resetPassword($userId){
		helper('et');
		
		$userData 		= 	$this->fetch($userId)->data;
		$bytes 			= 	openssl_random_pseudo_bytes(8, $strong);
		$password 		= 	substr(preg_replace("/[^a-zA-Z0-9]/", "", base64_encode($bytes)),0,7);
		$requestData 	= 	array('UserPassword'=>  password_hash($password,PASSWORD_DEFAULT));
		parent::updateData($userId,$requestData, $returnData = 0);

		$message  = '<p>Hi '.$userData->UserFirstName.',</p>';
		$message .= '<p>Here is the link to the Fenero PSC portal:&nbsp;<a href="'.base_url().'">Fenero - PSC Portal</a></p>';
		$message .= '<p>Your username is your email address.</p>';
		$message .= '<p>Your new password is : '.$password.'</p>';
		$message .= '<p>If you have any trouble logging in, please contact plcsupport@fenero.ie or call the office on 01 6877400 and one of the team will be delighted to assist you.</p>';
		$message .= '<p>Regards,</p><p>Fenero PSC Team</p>.<br><br>';

		$queueData = array(
			"FROM_EMAIL"	=>	ITAX_EMAIL_FROM,
			"TO_MAIL"		=>	"$userData->UserEmail",
			"BCC_MAIL"		=>	ARCHIVE_EMAIL_ID,
			"SUBJECT_MAIL"	=>	"Your PSC Portal Access - Credentials",
			"MESSAGE_MAIL"	=>	$message,			
			"MAIL_STATUS"	=>	1,
			"MAIL_DATE"		=>  date('Y-m-d : H:i:s'),
			"QUEUED_DATE"	=>	date('Y-m-d : H:i:s'),
			"RE_TRY_COUNT"	=>	0,
			"EMAIL_TYPE"	=>	'PLC_USER',
			"EMAIL_TYPE_ID"	=>	$userId
		);
		$response = sendEmail($queueData);
		return (object)$response;
	}
	// change password button added
	public function changePassword($id,$newpassword){
		$requestData 		= array('UserPassword'=> $newpassword);
	   	$update 			= parent::updateData($id,$requestData, $returnData = 0);
	   	$updateCappisso  	= $this->capissoUserUpdate($id,'update');
	   	return $update;
	}
	public function forgotPassword($id){// plc 63 forget password by safavna
		$key	=	parent::Code();
		// print_r($id );
		// 			 die();
		$requestData 	= 	['ActivationCode'=> $key ];
		$result		=	$this->updatePassword($id,$requestData);
  		if($result){
  			return $key;
  		}else{
  			return false;
  		}  		       			
	}

	public function setNewPassword($id,$password,$newpassword){
		
		$requestData =	['UserPassword'=> $newpassword ];
		return $this->updatePassword($id,$requestData, $returnData = 0);
			
	}

	public function updatePassword($id,$requestData){
		$update = $this->update($id,$requestData);
		$updateCappisso  = $this->capissoUserUpdate($id,'update');
		return $update;
	}

	public function uploadFile($file){

		$id 					=		session()->get('itax_userID');
		$path 					=		'custom/media/usericon/';
		$fileName 				= 		$file->getName();;
		$fileArr 				= 		explode(".", $fileName);
		$uploadFileName 		= 		$id.'_'.$fileName;
		
		if ($file->isValid() && !$file->hasMoved()){
			if (!$file->move($path,$uploadFileName)) {
				return false;
			}
			session()->set('itax_ImageUrl', base_url($path.$uploadFileName));
			$requestData = array('UserImage'=> $uploadFileName);
	   		return parent::updateData($id,$requestData, $returnData = 0);

		}else{
			throw new \RuntimeException($file->getErrorString().'('.$file->getError().')');
		}
		return $path.$uploadFileName;
	}

	public function capissoUserUpdate($id,$mode = ''){
	
		$joins = [
					['table'=>'plc_companies','condition'=>'plc_companies.CompanyId = plc_users.UserCompanyId_FK','jointype' => ''],
				 ];
		$Where              =   array('plc_users.UserId' => $id , 'plc_users.recordstatus' => 1 , 'plc_users.Active' => 1);
		$Users				=	parent::customFetch('plc_users','plc_users.*,plc_companies.CapissoCompanyId',$Where,$joins)->getResult();
		
		if($mode == 'add'){

			$params 			= 	array(
				'Users' 	    => 	json_encode($Users),       
			);
			$capissoIds          		=   parent::APICall("getCapissoUserLink",'post',$params);
			$cappisso 					=	$capissoIds->data[0];		
			$newData['CapissoUserId'] 	= 	$cappisso->capissoUserId;
			$Capissoid['UserId'] 		= 	$cappisso->UserId;
			return parent::update($Capissoid,$newData);
		}else if($mode == 'update'){			

			$params 			= 	array(
				'Users' 	    => 	json_encode($Users),       
			);
			$capissoIds          		=   parent::APICall("capissoUserUpdate",'post',$params);			
			return $capissoIds;
		}
	}
}

	