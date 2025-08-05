<?php 

namespace App\Models;
use CodeIgniter\Model;


class MailqueueModel extends BaseModel
{
	protected $table;
	protected $primaryKey;
	protected $allowedFields;
	protected $returnArray	=	[
		'status' 	=>	0,
		'data'		=> 	'',
		'message'	=> 	''
	];
	//...........................................
	private $tblSmtp            =   SMTP_TABLE;
    private $limit              =   MAIL_FETCH_LIMIT;
    private $bufferCount        =   MAIL_FETCH_LIMIT+10;
    private $fromMail           =   '';
    private $toMail             =   array();
    private $ccMail             =   array();
    private $bccMail            =   array();
    private $subjectMail        =   '';
    private $messageMail        =   '';
    // Status (1 - pending, 2 - sending,3 - sent, 4 - failed)
    private $mailStatus         =   '';
    private $mailDate           =   '';
    private $attachmentsMail    =   array();
    private $attachmentsMailS3  =   array();
    private $reTryCount         =   0;
    private $emailType          =   '';
    private $emailTypeId        =   '';
    private $replyTo            =   '';
	
	public function __construct()
	{	
        parent:: __construct();
		$this->table          =	EMAIL_QUEUE_TABLE;
		$this->primaryKey     =	'EMAIL_QUEUE_ID_PK';
		$this->allowedFields  = db_connect()->getFieldNames($this->table);		
	}		
	
	public function set_status($status){
        $this->mailStatus = $status;
        return $this;
    }

    public function set_to($to) {
        if(!is_array($to)){
           $to = explode(',', $to);
        }
        if( ($this->toMail == '') || (!count($this->toMail)) ){
            $this->toMail = $to;
        }else{
            array_merge($this->toMail,$to);
        }
        return;
    }

    public function set_cc($cc){
        if(!is_array($cc)){
           $cc = explode(',', $cc);
        }
        if( ($this->ccMail == '') || (!count($this->ccMail)) ){
            $this->ccMail = $cc;
        }else{
            array_merge($this->ccMail,$cc);
        }
        return;
    }

    public function set_bcc($bcc){
        if(!is_array($bcc)){
           $bcc = explode(',', $bcc);
        }
        if( ($this->bccMail == '') || (!count($this->bccMail)) ){
            $this->bccMail = $bcc;
        }else{
            array_merge($this->bccMail,$bcc);
        }
        return;
    }

    public function set_from($from){
        $this->fromMail = $from;
        return;
    }

    public function set_subject($subject){
        $this->subjectMail = $subject;
        return;
    }

    public function set_message($message){
        $this->messageMail = $message;
        return;
    }

    public function set_attach($attach,$s3 = ''){
        if(!is_array($attach)){
           $attach = explode(',', $attach);
        }
        if($s3  == 'Y'){

            if( ($this->attachmentsMailS3 == '') || (!count($this->attachmentsMailS3)) ){
                $this->attachmentsMailS3 = $attach;
            }else{
                array_merge($this->attachmentsMailS3,$attach);
            }

        }else{
            if( ($this->attachmentsMail == '') || (!count($this->attachmentsMail)) ){
                $this->attachmentsMail = $attach;
            }else{
                array_merge($this->attachmentsMail,$attach);
            }
        }
        return;
    }

    public function set_type_id($type,$id){
        $this->emailType    =   $type;
        $this->emailTypeId  =   $id;
        return $this;
    }

    public function set_reply_To($replyTo){
        $this->replyTo      =   $replyTo;
    }

    

     /**
     * Get
     *
     * Get queue emails.
     * @return  mixed
     */
    public function getMail($where = NULL, $limit = NULL, $offset = NULL){
        
        if($limit){

            return $this->where($where)->get($limit,$offset);
        }else{

            return $this->where($where)->get();
        }        
    }


    /**
     * Send queue
     *
     * Send queue emails.
     * @return  void
     */
    public function sendMailsQueue(){

        $this->set_status(1);
        
        $where      =   array('MAIL_STATUS' => $this->mailStatus);
        $emails     =   $this->getMail($where,$this->limit,0);

        if($emails->connID->affected_rows){
            
            $emails     =   $emails->getResult();            
            $smtp       =   $this->getSMTPAccount();

            if($smtp->connID->affected_rows){
                $smtp   =   $smtp->getRow();
                $this->setMailStatus($this->mailStatus,2);
                $this->sendMails($emails,$smtp);
            }else{
                return "SMTP NOT FOUND";
                log_message('error', 'No smtp details for email sending');                
            }

        }else{
            return "MAILS NOT FOUND";                       
        }
    }

    public function getSMTPAccount(){

        $db      = db_connect();
        $builder = $db->table(SMTP_TABLE);
        $where   = "SMTP_DAILY_LIMIT >= (SMTP_MAIL_SENT+$this->bufferCount) AND SMTP_FAILED < 10";
        $builder->where($where);
        $builder->orderBy('SMTP_PK', 'DESC');        
        
        $smtp    =   $builder->get(1,0);
        return $smtp;
    }

    public function sendMails($emails,$smtp){

        $EMAIL          =   unserialize(EMAIL);
        $MAIL           =   unserialize(MAIL);

        foreach ($emails as $email){
                        
            $email_CI      =    \Config\Services::email();
            if($email->EMAIL_TYPE == 'RETURNS_QUERY'){
                $emailConfig              =     new \Config\EmailInfo();
                $emailConfig              =     get_object_vars($emailConfig);
            }else{
                $emailConfig              =     new \Config\Email();
            }
            $email_CI->initialize($emailConfig);
            $email_CI->clear(true);     

            // Replace line breaks with commas and clean up extra spaces and commas
            $to  = str_replace(["\r\n", "\r", "\n"], ',', $email->TO_MAIL);
            $cc  = str_replace(["\r\n", "\r", "\n"], ',', $email->CC_MAIL);
            $bcc = str_replace(["\r\n", "\r", "\n"], ',', $email->BCC_MAIL);

           // Remove extra spaces around commas and trim leading/trailing commas
            $to  = trim(preg_replace('/\s*,\s*/', ',', $to), ',');
            $cc  = trim(preg_replace('/\s*,\s*/', ',', $cc), ',');
            $bcc = trim(preg_replace('/\s*,\s*/', ',', $bcc), ',');
            
            if(getenv('CI_ENVIRONMENT') == 'production'){

                $email_CI->setTo($to);
                $email_CI->setCC($cc);
                $email_CI->setBCC($bcc);

            }else{

                $email_CI->setTo($to);
                $email_CI->setCC('philip@fenero.ie,jabeena.r@fenero.in');
                $email_CI->setBCC('jabeena.r@fenero.in');
            }
            
            if($email->FROM_EMAIL != ''){
                $email_CI->setFrom($email->FROM_EMAIL,$MAIL['fromname']);
            }else{
                $email_CI->setFrom($MAIL['fromemail'],$MAIL['fromname']);                
            }           

            if($email->REPLY_TO != ''){

                $replyTo    =   explode('^***^',$email->REPLY_TO);
                $email_CI->setReplyTo($replyTo[0],$replyTo[1]);
            }else{
                
                $email_CI->setReplyTo($MAIL['fromemail'], $MAIL['fromname']);
            }                        

            $email_CI->setSubject($email->SUBJECT_MAIL);
            $email_CI->setMessage($email->MESSAGE_MAIL);

            $attachments = '';
            $attachmentsS3 = '';
            if($email->ATTACHMENTS_MAIL){
                $attachments = explode(',', $email->ATTACHMENTS_MAIL);
            }
            if($email->ATTACHMENTS_S3){
                $attachmentsS3 = explode(',', $email->ATTACHMENTS_S3);
            }

            //file from directory
            if($attachments != ''){
                foreach ($attachments as $value) {

                    $filenameArr        =   explode('/', $value);
                    $filename           =   end($filenameArr);
                    $displayFilename    =   str_replace('_', ' ',$filename);

                    if(file_exists($value)){
                       $email_CI->attach($value,'attachment',$displayFilename);
                    }                    
                }
            }
            //file from S3
            if($attachmentsS3 != ''){
                foreach ($attachmentsS3 as $value) {

                    $filenameArr        =   explode('/', $value);
                    $filename           =   end($filenameArr);     
                    $displayFilename    =   str_replace('_', ' ',substr($filename, strpos($filename, "_") + 1));

                    if($value){

                        $s3   = new \App\Libraries\S3();
                        $down = $s3->getFile($value);                        
                        
                        if($down['Body']){
                            $fileContents       =   $down['Body'];
                            $newfile            =   'temps3/'.$filename;
                            file_put_contents($newfile, $fileContents);
                        }else{
                            log_message('error','CUSTOM ERROR-WS(DocumentDownload): DOCUMENT DOWNLOAD FAILED, FILE PATH : '.$filepath);   
                        }
                    }
                    $email_CI->attach($newfile,'attachment',$displayFilename);
                }
            }

            try { 

                    $mailSend   =   $email_CI->send();
                    if($mailSend){
                        $Result =  "SEND";
                        $status = 3;    //sent
                        
                        if($attachmentsS3 != ''){
                            foreach ($attachmentsS3 as $value) {

                                $filenameArr        =   explode('/', $value);    
                                $filename           =   'temps3/'.end($filenameArr);
                                @unlink($filename);
                            }
                        }
                        $this->updateCounterSMTP($smtp->SMTP_PK);
                    }else{
                        $Result = "FAILED";
                        log_message('error', "Mail Queue email item - {$email->EMAIL_QUEUE_ID_PK} failed to send\n".$email_CI->printDebugger(['headers']));
                        $status = 4;    //failed
                        //retry bit set to one
                        $this->updateCounterRETRY($email->EMAIL_QUEUE_ID_PK);
                    }

            } catch (Exception $e) {
                //alert the user.
                // echo "FAILED";
                $Result = "FAILED";
                log_message('error', "Mail Queue email item - {$email->EMAIL_QUEUE_ID_PK} failed to send".$e->getMessage());
                $status = 4;    //failed
                $this->updateCounterRETRY($email->EMAIL_QUEUE_ID_PK);               
                $this->updateCounterSMTP($smtp->SMTP_PK,'SMTP_FAILED');//smtp failed bit increment by one
            }

            $this->where('EMAIL_QUEUE_ID_PK', $email->EMAIL_QUEUE_ID_PK);
            $this->set('MAIL_STATUS', $status);
            $this->set('MAIL_DATE', date("Y-m-d H:i:s"));
            $this->update();                       

        }//loop ends here        
        
        return $Result;
    }

    public function setMailStatus($fromStatus,$toStatus){

        $this->where('MAIL_STATUS',$fromStatus);
        $this->set('MAIL_STATUS', $toStatus);
        $this->set('MAIL_DATE', date("Y-m-d H:i:s"));
        $this->limit($this->limit,0);
        $this->update();
    }

    public function updateCounterSMTP($SMTP_PK,$field ='SMTP_MAIL_SENT'){

        $db      = db_connect();
        $builder = $db->table(SMTP_TABLE);

        $builder->where('SMTP_PK', $SMTP_PK);
        if($field == 'SMTP_MAIL_SENT'){
            $builder->set('SMTP_MAIL_SENT', "SMTP_MAIL_SENT+1",FALSE);
        }else if($field == 'SMTP_FAILED'){
            $builder->set('SMTP_FAILED', "SMTP_FAILED+1",FALSE);
        }
        $builder->update();
    }


    public function updateCounterRETRY($SMTP_PK){

      $reTryCount = $this->select('RE_TRY_COUNT')->where('EMAIL_QUEUE_ID_PK', $SMTP_PK)->get()->getRow()->RE_TRY_COUNT;

      $this->where('EMAIL_QUEUE_ID_PK', $SMTP_PK);
      $this->set('RE_TRY_COUNT', $reTryCount+1);
      $this->set('MAIL_DATE', date("Y-m-d H:i:s"));
      $this->update();
      // return $this->getLastQuery();
    }



    /**
     * Retry failed emails
     * Resend failed or expired emails
     * @return void
     */
    public function retryMailsQueue(){

        $this->resetSMTPCounters();

        $this->set_status(4);
        $where      =   array('MAIL_STATUS' => $this->mailStatus);
        $emails     =   $this->getMail($where,$this->limit,0);

        if($emails->connID->affected_rows){

            $emails     =   $emails->getResult(); 
            $smtp       =   $this->getSMTPAccount();

            if($smtp->connID->affected_rows){
                $smtp   =   $smtp->getRow();
                $this->sendMails($emails,$smtp);
            }else{
                echo "SMTP NOT FOUND"; 
                log_message('error', 'No smtp details for email sending');
                return;
            }
        }else{
            echo "MAILS NOT FOUND";
            return;
        }
    }


    public function resetSMTPCounters(){

        $db      = db_connect();
        $builder = $db->table(SMTP_TABLE);

        $builder->where('DATE(SMTP_DATE_USED) !=',date('Y-m-d'));
        $builder->set('SMTP_MAIL_SENT',0);
        $builder->set('SMTP_FAILED',0);
        $builder->set('SMTP_DATE_USED', date("Y-m-d H:i:s"));
        $builder->update();        
    }


    public function failedNotificationMail(){
        
        $where                      =   array('MAIL_STATUS' => 4,'RE_TRY_COUNT>' => 10);
        $emails                     =   $this->getMail($where);
        
        if($emails->connID->affected_rows){

            $emails                 =   $emails->getResult();            
            $toSend                 =   $this->setNotificationMailContent($emails);   

        }else{
            echo "MAILS NOT FOUND";
            return;
        }
    }


    public function setNotificationMailContent($emails){

        $EMAIL            =   unserialize(EMAIL);
        
        $to               =   $EMAIL['failedNotification'];
        $cc               =   $EMAIL['tester2'];
        $bcc              =   $EMAIL['tester1'];

        $SUBJECT_MAIL     =   "Mail Sending failed permanently";
        $MESSAGE_MAIL     =   "Hi Admin,<br/>The following mail failed for more than 10 times<br/><br/>";
        $MESSAGE_MAIL    .=   '<table border = "1"><tr>';
        $MESSAGE_MAIL    .=   "<th>SN</th>";
        $MESSAGE_MAIL    .=   "<th>TO MAIL</th>";
        $MESSAGE_MAIL    .=   "<th>SUBJECT MAIL</th>";
        $MESSAGE_MAIL    .=   "<th>QUEUED DATE</th>";
        $MESSAGE_MAIL    .=   "<th>RE TRY COUNT</th>";
        $MESSAGE_MAIL    .=   "</tr>";
        

        foreach ($emails   as $key => $mailFailed) {
            $MESSAGE_MAIL    .=   "<tr>";
            $MESSAGE_MAIL    .=   "<td>".($key+1)."</td>";
            $MESSAGE_MAIL    .=   "<td>".$mailFailed->TO_MAIL."</td>";
            $MESSAGE_MAIL    .=   "<td>".$mailFailed->SUBJECT_MAIL."</td>";
            $MESSAGE_MAIL    .=   "<td>".date('d-m-Y',strtotime($mailFailed->QUEUED_DATE))."</td>";
            $MESSAGE_MAIL    .=   "<td>".$mailFailed->RE_TRY_COUNT."</td>";
            $MESSAGE_MAIL    .=   "</tr>";
        }
        $MESSAGE_MAIL    .=   "</table>";

        $email_CI      =    \Config\Services::email();
        $email_CI->clear(true); 
        $email_CI->setTo($to);
        // $email_CI->setCC('');
        $email_CI->setSubject($SUBJECT_MAIL);
        $email_CI->setMessage($MESSAGE_MAIL);
        $mailSend   =   $email_CI->send();

    }




}

	