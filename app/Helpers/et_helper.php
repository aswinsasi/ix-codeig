<?php

if ( ! function_exists('getLastQuery'))
{    
    /**
     * sqlToDate
     * @return string
     */
    function getLastQuery()
    {
        $db =  \Config\Database::connect();
        return $db->getLastQuery();
    }   
}

if ( ! function_exists('sendEmail'))
{    
    /**
     * sendEmail
     * @return string
     */
    function sendEmail($queueData='')
    {
        try{
            
            if((new \App\Models\MailqueueModel())->insert($queueData)){

                $result = (new \App\Models\BaseModel())->buildResponse();

            }else{

                $result = (new \App\Models\BaseModel())->buildResponse(0,'Unable to send email');
            }

        }catch (\Throwable $th) {
           
            $result = (new \App\Models\BaseModel())->buildResponse(0,'Error: Unable to send email');
        }

        return $result;                  
    }   


    function sendEmailDirect($queueData,$email = ''){
            
        if($email == ''){
            $email      =    \Config\Services::email();
        }
        $subject    =    $queueData["SUBJECT"]; 
        $message    =    $queueData["MESSAGE_MAIL"];
        $to_mail    =    $queueData["TO_MAIL"];
        
        
        $email->setSubject($subject);
        $email->setMessage($message);

        if(getenv('CI_ENVIRONMENT') == 'production'){
            $email->setTo($to_mail);
            //if(isset($queueData["BCC_MAIL"])){
                $email->setBCC(ARCHIVE_EMAIL_ID);
            //}
            if(isset($queueData["REPLY_TO"])){
                $email->setReplyTo($queueData["REPLY_TO"],$queueData["REPLY_TO_NAME"]);
            }  
        }else{
            $testMail = (session()->get('itax_adminEmail'))??session()->get('itax_userEmail');
            if(!$testMail){

            	$testMail = 'rajeesh@fenero.in';
            }
            $email->setTo($testMail);
        }



        if ($email->send()) { 
            return true;
        } else { 
            return false;
        }             
    } 

        
}

?>