<?php namespace App\Models;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\Model;
use App\Models\BaseModel;

class StaffModel extends Model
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
		$className = substr(get_class($this), strrpos(get_class($this), '\\') + 1);

		$this->table=MODEL_TABLE_MAP[$className][0];
		$this->primaryKey=MODEL_TABLE_MAP[$className][1];
		$this->allowedFields= db_connect()->getFieldNames($this->table);
	}
		
	/**
	 * fetch details
	 * 
	 * @param  mixed $id
	 * @return object
	 */
	public function fetch($id=null, $status=1){
		
		$fields = getSelectString($this->allowedFields, $this->table);

		$where = $status ? " RecordStatus = $status " : " 1 = 1 "; //by default only return non-deleted record
		$where .= " AND {$this->primaryKey} = $id";
		
		$this
			->select($fields)
			->where($where);
		
		$result = fetchSingleRow($this,$id);
		return $result;
	}
	
	/**
	 * fetch data from db and return Paginated data
	 * only returns data for single page
	 *
	 * @return object
	 */
	public function fetchPaginated($extended=0, $status=1, $meta='')
    {
		$request = \Config\Services::request();
		
		$fields = implode(", ",$this->allowedFields);
		//If join is required, then append to fields and also set Join to $this object. 
		if(empty($meta))
			$meta = $request->getPost();
		$result = paginateData($this,$meta,$fields);
		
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
			'IsActive'		=>	1,
			'RecordStatus'	=>	1,
			'IsFeneroId'	=>  1
		];
		$orderBy		=	'DisplayName';
		$returnObj 		= 	$this
								->select($fields)
								->where('IsActive',1)
								->where('RecordStatus',1)
								->where('IsFeneroId',1)
								->orderBy($orderBy)
								->get();
													
		return (object)$returnObj->getResult();
	}

	public function validateUserDetails($userName, $userPassword = '', $type = 'login')
	{		
		if ($type == 'login' && empty($userPassword))
        {
            return (object)$this->returnArray;
        }
		$fields 	= implode(", ",$this->allowedFields);
					
		$returnObj 		= 	$this
								->select($fields)
								->where('IsActive',1)
								->where('RecordStatus',1);
								
		if(	filter_var( $userName, FILTER_VALIDATE_EMAIL ) )
			$this->where('Email',$userName);
		else
			$this->where('UserName',$userName);
		
		$returnObj = $this->get();

		if( $returnObj )	
		{
			if($returnObj->connID->affected_rows){
				if($type == 'oauth')
				{
					$this->returnArray['status']		=	1;
					$this->returnArray['data']			=	$returnObj->getRow();
				}
				else
				{
					$result = password_verify($userPassword , $returnObj->getRow()->UserPassword);		
					if (! $result)
					{
						$this->returnArray['message']	= 	lang('Errors.login.Forbidden');
					}
					else
					{
						$this->returnArray['status']	=	1;
						$this->returnArray['data']		=	$returnObj->getRow();
					}	
				}				
			}
		}		
		return (object)$this->returnArray;
	}

	public function SendAccessDenialEmail($emailUser){

		helper('et');
		$this->table =	'users';
		$returnObj 	 = 	$this
		->select('users.Id,CONCAT(FirstName, " ", LastName) AS Name,Email,IpAddress,LoginTimestamp')
		->join('logs','users.UserName = logs.UserName','inner')
		->where('users.UserName', $emailUser)
		->where('logs.Portal', 5)
		->where('users.IsActive' ,0)
		->where('users.RecordStatus' ,1)
		->orderBy('logs.LoginTimestamp', 'DESC')
		->limit(1)
		->get()
		->getRow();
		if($returnObj){

			$toEmailArr = ['it@fenero.in'];  
			$ccEmailArr = ['rajeesh@fenero.in','manisha.t@fenero.in','philip@fenero.ie','katelynn@fenero.ie','damien.keenan@fenero.ie'];
			$toEmailStr = implode(',', $toEmailArr);
			$ccEmailStr = implode(',', $ccEmailArr);



			$SUBJECT     =  'Security Alert: Unauthorized Access Attempt';
			$message   	 =  '<p>Hi Team,</p>';
			$message   	.=  '<p>An inactive user attempted to access the Income Tax Mentis Live system. Please investigate this incident and take appropriate action.</p>';
			$message   	.=  '<p> User’s Name  : '.$returnObj->Name.'</p>';
			$message   	.=  '<p> User’s Email : '.$returnObj->Email.'</p>';
			$message   	.=  '<p> System       :  Income Tax Mentis</p>';
			$message   	.=  '<p> Timestamp    : '.$returnObj->LoginTimestamp.'</p>';
			$message  	.=  '<p> IP Address   : '.$returnObj->IpAddress.'</p>';
			$message   	.=  '<p>Kind Regards,</p>';
			$message   	.=  '<p>Mentis Notifications';
			$EMAIL_TYPE	 =	'ITAX_ACCESS_DENIAL';
			$queueData = array(
				"FROM_EMAIL"	=>	ITAX_EMAIL_FROM,
				"TO_MAIL"		=>	'it@fenero.in',
				"CC_MAIL"		=>	$ccEmailStr,
				"BCC_MAIL"		=>	'',
				"SUBJECT_MAIL"	=>	$SUBJECT,
				"MESSAGE_MAIL"	=>	$message,			
				"MAIL_STATUS"	=>	1,
				"MAIL_DATE"		=>  date('Y-m-d : H:i:s'),
				"QUEUED_DATE"	=>	date('Y-m-d : H:i:s'),
				"RE_TRY_COUNT"	=>	0,
				"EMAIL_TYPE"	=>	$EMAIL_TYPE,
				"EMAIL_TYPE_ID"	=>	$returnObj->Id,
			);
			$response = sendEmail($queueData);
			return (object)$response;
		}
		return false;
	}

	public function customInsert($table,$data){

		$db      = \Config\Database::connect();
		$db->table($table)->insert($data);
	}

	public function LogsDetails($username,$TwoFaSuccess=0,$message = '') {
    helper('et');

    $this->table = 'logs';

    // Get the latest log entry for the given username and portal 5
    $returnObj = $this
        ->select('LoginTime')
        ->where('logs.UserName', $username)
        ->where('logs.Portal', 5)
        ->orderBy('logs.LoginTime', 'DESC')
        ->limit(1)
        ->get()
        ->getRow();

    if ($returnObj) {
        // Check if the time difference is within 30 seconds
        $currentTimestamp = time();
        $loginTimestamp = strtotime($returnObj->LoginTime);

        // if (($currentTimestamp - $loginTimestamp) <= 60) {
            // Update TwoFASuccess to 1 if within 30 seconds
            $this->db->table('logs')
                ->where('UserName', $username)
                ->where('LoginTime', $returnObj->LoginTime)
                 ->where('logs.Portal', 5)
                ->update(['TwoFaSuccess' => $TwoFaSuccess , 'ErrorMessage' =>$message ]);
        // }
    }

    return $returnObj;
}


}

	