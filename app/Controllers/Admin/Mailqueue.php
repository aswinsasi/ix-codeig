<?php namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\MailqueueModel;

class Mailqueue extends BaseController
{

	protected $dbModel;	
	
	public function __construct(){		
		
		$this->dbModel = new MailqueueModel();
	} 

	public function index(){
		show_404();		
	}

	public function sendmail($hash){ 
		if(MAIL_QUEUE_HASH == $hash){
			$this->dbModel->sendMailsQueue();
		}
	}
	public function retrymail($hash){
		if(MAIL_QUEUE_HASH == $hash){
			$this->dbModel->retryMailsQueue();
		}
	}
	public function failedNotificationMail($hash){
		if(MAIL_QUEUE_HASH == $hash){
			$this->dbModel->failedNotificationMail();
		}
	}




	
}
