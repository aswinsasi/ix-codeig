<?php namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class EmailQueue extends BaseController
{
	protected $dbModel;

	public function __construct()
	{
		$this->dbModel = new \App\Models\MailqueueModel();
	}

	public function index()
	{

		helper('form');
	   $data['pageTitle']      =   lang('General.title.admin.titleBulkEmail.index'); 
	    $data['mainContent']   =   'admin/emailqueue/summary';
		return view('admin/layout/layout',$data);
		
	}

	  public function getMailData(){

        $request                = \Config\Services::request();
        $meta                   = $request->getPost();

        $fields 			= "EMAIL_QUEUE_ID_PK,TO_MAIL,CC_MAIL,BCC_MAIL,SUBJECT_MAIL,MESSAGE_MAIL,MAIL_STATUS";

        $Where                      =   array(
            'EMAIL_QUEUE_ID_PK'     =>  $meta['EMAIL_QUEUE_ID'],
        );
        $emaildata		 =	$this->dbModel->customFetch('itax_emailqueue',$fields,$Where)->getResult();
        // print_r( $emaildata);
        // die();

        $emailqueue        	=   array(
                                'EMAIL_QUEUE_ID_PK'         =>  $emaildata[0]->EMAIL_QUEUE_ID_PK,
                                'TO_MAIL'     				=>  $emaildata[0]->TO_MAIL,
                                'CC_MAIL'     				=>  $emaildata[0]->CC_MAIL,
                                'BCC_MAIL'     				=>  $emaildata[0]->BCC_MAIL,
                                'SUBJECT_MAIL'     			=>  $emaildata[0]->SUBJECT_MAIL,
                                'MESSAGE_MAIL'     			=>  $emaildata[0]->MESSAGE_MAIL,
                                'MAIL_STATUS'     			=>  $emaildata[0]->MAIL_STATUS,
                               
                                
                            );       
    
        $data                   =   array(
            'status'            =>  1,
            'message'           =>  '',
            'Emaildata'         =>  $emailqueue,
        );
        print_r(json_encode($data));
    }

    public function SendMail(){



        $request                = \Config\Services::request();
        $meta                   = $request->getPost();
        helper('et');
        $email                  =    \Config\Services::email();

        $queueId                    =   $meta['queueId'];

        $MODE                       =   ($meta['MODE'])?$meta['MODE']:'';
        $CURRENT_MAIL_STATUS        =   ($meta['MAIL_STATUS'])?$meta['MAIL_STATUS']:'';
        $Where                      =   array(
            'EMAIL_QUEUE_ID_PK'     =>  $queueId,
        );
        $fields             = "*";

        $emailqueue      =  $this->dbModel->customFetch('itax_emailqueue',$fields,$Where)->getResult();
        

        if ($MODE == 'SEND_MAIL') {
            if ($CURRENT_MAIL_STATUS != $emailqueue[0]->MAIL_STATUS) {
                $data                   =   array(
                    'status'            =>  0,
                    'message'           =>  'The mail you have selected is already in processsing',
                    'data'              =>  ''
                );
                print_r(json_encode($data));
                die();
            } else {                
                $updateData     = array(
                'MAIL_STATUS'   =>  5, 
                'MAIL_DATE'     =>  date("Y-m-d H:i:s"),    
                );
                $result = $this->dbModel->updateData($queueId,$updateData);
            }
        }        

       
        //$Mailqueuelib=new \App\Libraries\Mailqueuelib();

           
        if(count($emailqueue)){
           
            $smtp       =   $this->dbModel->getSMTPAccount();
            $smtp       =   $smtp->getrow();

            
            if(isset($smtp->SMTP_PK)){
                                           
                $Result = $this->dbModel->sendMails($emailqueue,$smtp);
                if($Result == "SEND"){

                    $updateData     = array(
                        'MAIL_STATUS'   =>  3, 
                        'MAIL_DATE'     =>  date("Y-m-d H:i:s"),    
                    );
                    $result = $this->dbModel->updateData($queueId,$updateData);

                    $data                   =   array(
                    'status'            =>  1,
                    'message'           =>  'The mail has been sent successfully',
                    'data'              =>  ''
                    );
                   return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
                    
                }else{
                    $data                   =   array(
                    'status'            =>  0,
                    'message'           =>  'Unable To Send Email',
                    'data'              =>  ''
                    );
                     return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
                }
                
               
             }else{
                $data                   =   array(
                    'status'            =>  0,
                    'message'           =>  'SMTP NOT FOUND',
                    'data'              =>  ''
                );
                return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);                               
            }
        }else{
            $data                   =   array(
                    'status'            =>  0,
                    'message'           =>  'MAILS NOT FOUND',
                    'data'              =>  ''
            );
            return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);                       
        }
        
    }
 

   
}