<?php namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class User extends BaseController
{
	protected $dbModel;

	public function __construct()
	{
		$this->dbModel = new \App\Models\UserModel();
	}

	public function index()
	{
		$data['pageTitle'] 		= 	lang('General.title.admin.titleCompany.index'); 
		$data['mainContent']	=	'admin/user/summary';
		return view('admin/layout/layout',$data);	
	}

	public function show($id = NULL)
	{
		helper('form');
		helper('view');
		if ($this->request->getMethod() == 'post')
		{
			
		}	
		$result = $this->dbModel->fetch($id);
		
		$data['pageTitle'] 		= 	lang('General.title.admin.titleUser.index'); 
		$data['mainContent']	=	'admin/user/show';
		$data['user'] 		= 	$result->data;
		return view('admin/layout/layout',$data);
	}

	public function update($id = null,$requestData = ''){   

		$requestData 			= 	$this->request->getRawInput();        
		$where					=	array('UserEmail' => $requestData['UserEmail'],'UserId !=' => $id);       	
		$existingEmail			=	$this->dbModel->customFetch('plc_users','UserId',$where);		
		if(!($existingEmail->getResult())){    			
			return parent::update($id,$requestData);			
		}else{			
			$data	=	array('status'=> 0);			
			return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);		
		}        	
	}

	public function create()
    {
        $formData 					=	$this->request->getPost();
        $userEmail					=	array('UserEmail' => $formData['UserEmail'],'RecordStatus' => 1);
		$existingEmail				=	$this->dbModel->customFetch('plc_users','UserId',$userEmail);			
		if(!($existingEmail->getResult())){
			 $result 				=	$this->dbModel->create($formData);		
			 $result->passwordsent 	= 0;
			 if($result->status==1){

			 $passwordsent = $this->dbModel->resetPassword($result->data->insertID);
			 	if($passwordsent->status==1){

			 	$result->passwordSent = 1;
			 	}
			 }
         	return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
		
		}
			
		else{
			$data	=	array('status'=> 0);
			return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);

		}
		
	}

	public function resetPassword(){
		$request = $this->request->getPost();
		$userId = $request['UserId'];
		$response = $this->dbModel->resetPassword($userId);
		return json_encode($response, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
	}
}
