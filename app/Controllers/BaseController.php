<?php
namespace App\Controllers;
/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 *
 * @package CodeIgniter
 */

use CodeIgniter\Controller;

class BaseController extends Controller
{

	/**
	 * An array of helpers to be loaded automatically upon
	 * class instantiation. These helpers will be available
	 * to all other controllers that extend BaseController.
	 *
	 * @var array
	 */
	protected $helpers = [];

	/**
	 * Constructor.
	 */
	public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
	{
		// Do Not Edit This Line
		parent::initController($request, $response, $logger);

		//--------------------------------------------------------------------
		// Preload any models, libraries, etc, here.
		//--------------------------------------------------------------------
		// E.g.:
		// $this->session = \Config\Services::session();
	}

	public function index()
    {
        $result = $this->dbModel->fetchPaginated();
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }

    public function show($id = null)
    {
		if(!is_numeric($id))
			$id=base64_decode($id);
			
        $result = $this->dbModel->fetch($id);
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
	}
	public function details($id = null)
    {
		if(!is_numeric($id))
			$id=base64_decode($id);
			
        $result = $this->dbModel->fetch($id);
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
	}
	
	public function create()
    {
        $formData = $this->request->getPost();
        $result = $this->dbModel->create($formData);
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
	}
		
	/**
	 * createBookKeepingItem
	 * common function used by bookkeeping items (invoice, purchase, etc...)
	 * @param  mixed $prefix
	 * @return void
	 */
	public function createBookKeepingItem($prefix)
    {
        $formData = $this->request->getPost();
       
        $files = $_FILES['files'];

        if(!empty($files))
        {
        	$fileType  = explode('.',$formData['name']);
        	$fileType  = strtolower(end($fileType));
            $file_path = $files['tmp_name'][0]; // temporary upload path of the first file
			$file_name = $_POST['name']; // desired name of the file
			$file_name = preg_replace("/[^a-z0-9\_\-\.\\s]/i", '', $file_name);
			$rand = md5(date('h'));
            $fullFileName = date('Y').'/'.date('F').'/'.date('j').'/'.$prefix.'/'.$formData['BookKeepingId_FK'].'/'.$rand.'/'.$file_name;

            $type = 0;
            if($fileType == 'png' ||  $fileType =='gif' || $fileType == 'jpg' || $fileType == 'doc' || $fileType == 'pdf'  || $fileType == 'jpeg'  || $fileType == 'docx'|| $fileType == 'xls'|| $fileType == 'xlsx'|| $fileType == 'csv'){
            	$type = 1;
            }
            if(($files['size'][0] > 5242880) || $type != 1){

				$formData['fileUploadStatus'] = 0;
				return json_encode($formData, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);           	
	
            } 
           
            if(!isset($s3)){
            	 $s3=new \App\Libraries\S3();
            }
            try 
            {
                $upload = $s3->uploadFile($fullFileName,$file_path);
                $statusCode               =     (int)$upload['@metadata']['statusCode'];      
                $formData[$prefix.'File'] = $fullFileName; 
            } catch (\Exception $e) {
                $error[]=  $e->getMessage();
            }
            if($upload && $statusCode == 200){
            	$BookKeepingId_FK = $formData['BookKeepingId_FK'];
 				$bookkeeping = (new \App\Models\BookKeepingModel())->fetch($BookKeepingId_FK);

				if($bookkeeping->status==1){

					$formData[$prefix.'CompanyId_FK'] = $bookkeeping->data->BookKeepingCompanyId_FK;
					$formData[$prefix.'Status']       = $bookkeeping->data->BookKeepingStatus;
				}

				$result = $this->dbModel->create($formData,1);
				$result->data->fileUploadStatus = 1;
				return json_encode($result->data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);             

            }
            else{
				$formData['fileUploadStatus'] = 0;			
				return json_encode($formData, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);             
            }
           
        }                        	
        	
	}

	public function fileUpload($prefix,$path){

        $formData 			= 	$this->request->getPost();
        $files 				= 	$_FILES['files'];

        if(!empty($files)){

        	$fileType  		= 	explode('.',$formData['name']);
        	$fileType  		= 	strtolower(end($fileType));
            $file_path 		= 	$files['tmp_name'][0]; // temporary upload path of the first file
			$file_name 		= 	$_POST['name']; // desired name of the file
			$file_name 		= 	preg_replace("/[^a-z0-9\_\-\.\\s]/i", '', $file_name);
			$rand 			= 	md5(date('his'));
            $fullFileName 	= 	$path.'/'.$rand.'_'.$file_name;

            $type = 0;
            if($fileType == 'png' ||  $fileType =='gif' || $fileType == 'jpg' || $fileType == 'doc' || $fileType == 'pdf'  || $fileType == 'jpeg'  || $fileType == 'docx'|| $fileType == 'xls'|| $fileType == 'xlsx'|| $fileType == 'csv'|| $fileType == 'f11'){
            	$type = 1;
            }
            if(($files['size'][0] > 10485760) || $type != 1){ 	// 10485760 	=> 	10mb

				$formData['fileUploadStatus'] = 0;
				return json_encode($formData, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);           	
	
            } 
           
            if(!isset($s3)){
            	 $s3=new \App\Libraries\S3();
            }
            try{

                $upload 				  	= 	$s3->uploadFile($fullFileName,$file_path);
                $statusCode               	=   (int)$upload['@metadata']['statusCode'];      
                $formData['FULL_PATH'] 		= 	$fullFileName; 
            } catch (\Exception $e) {
                $error[]=  $e->getMessage();
            }
            if($upload && $statusCode == 200){
				$formData['fileUploadStatus'] = 1;
				return json_encode($formData, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);             
            }else{
				$formData['fileUploadStatus'] = 0;			
				return json_encode($formData, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);             
            }
           
        }                        	
        	
	}
		
	/**
	 * upload
	 * upload a file  to s3 bucket and return the aws filekey
	 * todo: error handling
	 * todo: if field has an existing file, then delete from s3
	 * @param  mixed $id
	 * @return void
	 */
	public function uploadfile($id)
	{
		$files = $_FILES['files'];
		$result;$response;
        if(!empty($files))
        {
            $file_path = $files['tmp_name'][0]; // temporary upload path of the first file
			$file_name = $_POST['name']; // desired name of the file
			$file_name = preg_replace("/[^a-z0-9\_\-\.\\s]/i", '', $file_name);
			$rand = md5(date('h'));
            $fullFileName = date('Y').'/'.date('F').'/'.date('j').'/'.$rand.'/'.$id.'/'.$file_name;
            
            $s3=new \App\Libraries\S3();
            try 
            {
                $upload = $s3->uploadFile($fullFileName,$file_path);
				
				$response = (new \App\Models\BaseModel())->buildResponse();
				$response->FileKey = $fullFileName; 

				$request = $this->request->getPost();
				if(array_key_exists('FileType',$request))
				{
					$FileType = $request['FileType'];
					$FileTypeModel = "\App\Models\\".$FileType."Model"; //need to escape the backslash
					if(array_key_exists('FileField',$request))
					{
						$FileField = $request['FileField'];
						//$id = $request['id'];
						$formdata = [$FileField => $fullFileName];
						$response->data = (new $FileTypeModel())->updateData($id,$formdata);
					}
				}
				
            } catch (\Exception $e) {
                $error[]=  $e->getMessage();
            }
		}
		return json_encode($response, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
	}
	/**
	 * getFileURL
	 * Get presigned url for file and return.
	 * @param  mixed $filekey
	 * @return void
	 */
	public function getFileURL($filekey_b64)
    {
        
        $fileKey = base64_decode($filekey_b64);
        $s3=new \App\Libraries\S3();
        try 
        {
            $result = $s3->getFileURL($fileKey);
            return json_encode($result);
        } catch (\Exception $e) {
            $error[]=  $e->getMessage();
            return json_encode($error, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        }
    }
	
	/**
	 * getfile
	 * 
	 * @param  mixed $filekey_b64
	 * @return void
	 */
	public function getfile($filekey_b64){
		$fileKey = base64_decode($filekey_b64);
		$fileName = pathinfo($fileKey)['basename'];
		
		$s3=new \App\Libraries\S3();
		try 
		{
			$result = $s3->getFile($fileKey);
			header("Content-Type: {$result['ContentType']}");
			header('Content-disposition: filename="'.$fileName.'"');
			echo $result['Body'];
			die();
		} catch (\Exception $e) {
			$error[]=  $e->getMessage();
			return json_encode($error, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
		}
		
	}

	public function deletefile($filekey_b64, $createcopy = 0)
	{
		$response = (new \App\Models\BaseModel())->buildResponse();

		$request = $this->request->getPost();
		if(array_key_exists('FileType',$request))
		{
			$FileType = $request['FileType'];
			$FileTypeModel = "\App\Models\\".$FileType."Model"; //need to escape the backslash
			if(array_key_exists('FileField',$request))
			{
				$FileField = $request['FileField'];
				$id = $request['id'];
				$formdata = [$FileField => ''];
				$response->data = (new $FileTypeModel())->updateData($id,$formdata);
			}
		}
		
		$fileKey = base64_decode($filekey_b64);
		$s3=new \App\Libraries\S3();
		try 
		{
			$result = $s3->deleteFile($fileKey);
			$response->s3 = $result;
		} catch (\Exception $e) {
			$error[]=  $e->getMessage();
			return json_encode($error, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
		}
		$response->meta = $request;
		return json_encode($response);
	}
	
	public function update($id = null,$requestData = '')
    {
		if($requestData == '')
			$requestData = $this->request->getRawInput();
		$result = $this->dbModel->updateData($id,$requestData);
        
        return json_encode($result, JSON_PRETTY_PRINT);     
	}
	
	public function delete($id = null)
    {
		$result = $this->dbModel->delete($id);
		return json_encode($result, JSON_PRETTY_PRINT);       
	}
	
	public function paginate()
    { 
		$result = $this->dbModel->fetchPaginated();
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);     
	}

	
	/**
	 * supportemail
	 * global.js will create support email modal which will then post to this function
	 * @return void
	 */
	public function supportemail(){

		helper('et');
		$request 		= 	$this->request->getPost();
		$category 		= 	isset($request["category"]) ? $request["category"] : "";
		$subject 		= 	$request["subject"];
		$body 			= 	$category. "<br> ";
		$body  			.= 	$request["body"];

		// $queueData = array(
		// 	"FROM_EMAIL"	=>	'plcsupport@fenero.ie',
		// 	"TO_MAIL"		=>	PLC_SUPPORT_EMAIL,
		// 	"BCC_MAIL"		=>	ARCHIVE_EMAIL_ID,
		// 	"SUBJECT_MAIL"	=>	"$subject",
		// 	"MESSAGE_MAIL"	=>	"$body",
		// 	"EMAIL_SOURCE"	=>	"PLC",
		// 	"MAIL_STATUS"	=>	1,
		// 	"MAIL_DATE"		=>  date('Y-m-d : H:i:s'),
		// 	"QUEUED_DATE"	=>	date('Y-m-d : H:i:s'),
		// 	"RE_TRY_COUNT"	=>	0,
		// 	"EMAIL_TYPE"	=>	'PLC_SUPPORT',
		// 	"EMAIL_TYPE_ID"	=>	session()->get('plc_userID')
		// );

		// $response = sendEmail($queueData);
		$email      			=    \Config\Services::email();
		$email->fromEmail 		= 	'info@fenero.ie';		
		$email->fromName 		= 	session()->get('itax_userDisplayName');
		$email->SMTPUser 		= 	INFO_SMTP['username'];
		$email->SMTPPass 		= 	INFO_SMTP['password'];
		 $queueData = array(
			"BCC_MAIL"		=>	ARCHIVE_EMAIL_ID,
			"TO_MAIL"		=>	PLC_SUPPORT_EMAIL,
			"SUBJECT"		=>	"$subject",
			"MESSAGE_MAIL"	=>	"$body",
			'REPLY_TO'		=>	session()->get('itax_userEmail'),
			'REPLY_TO_NAME'	=>  session()->get('itax_userDisplayName')
		);

		$response 	= 	sendEmailDirect($queueData,$email);
		return (json_encode($response,JSON_NUMERIC_CHECK | JSON_PRETTY_PRINT));
	}
	 public function saveNote($id){
        $request = \Config\Services::request();
        $note = $request->getPost('note');
        $note = array('Notes' => $note);
        $result = $this->dbModel->updateData($id,$note);
        if($result->status == 1){
        	$status = 1;
        	return (json_encode($status,JSON_NUMERIC_CHECK | JSON_PRETTY_PRINT));

        }


   }
}
