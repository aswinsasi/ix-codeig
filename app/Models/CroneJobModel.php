<?php namespace App\Models;
use CodeIgniter\Model;
 
class CroneJobModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'itax_returns';
		
		$col_prefix 			= 	'';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
	}
	function ChecklistReminderMailCrone()
    {
    	$currentYear        =   date('Y');
    	$TaxYear            =   $currentYear-1;
        $select             = 	"itax_returns.Id,CONCAT(itax_returns.ReturnUserFirstName,' ',
        						itax_returns.ReturnUserLastName) as  ContractorName,
        						itax_returns.ReturnUserFirstName as ContractorFirstName,
                                itax_returns.ReturnUserPps,itax_returns.CompanyName,ReturnClientSource,
                                crm_companies.CompanyEmail,plc_employees.EmployeeEmail as PLCEmail,
                                ContractorEmail,
                                itax_returns.ChecklistReminderFlag,        
                                itax_returns.ChecklistSentDate,";        

        $where              =   'itax_returns.RecordStatus   = 1 and (itax_returns.ReturnClientSource =  "UMBRELLA" 
        						OR itax_returns.ReturnClientSource =  "PSC" ) 
                                and itax_returns.ReturnStatus = "Checklist Outstanding"
                                and itax_returns.ReturnYear = '.$TaxYear.
                                ' and itax_returns.ChecklistReminderFlag != 5';
        $join               =  [
                        [
                            'table'     => 'plc_employees',   
                            'condition' => 'itax_returns.ReturnClientSourceId_FK = plc_employees.EmployeeId',
                            'jointype'  => ''
                        ],
                        [
                            'table'     => 'plc_companies',   
                            'condition' => 'plc_employees.EmployeeCompanyId_FK = plc_companies.CompanyId',
                            'jointype'  => 'left'
                        ],
                        [
                            'table'     => 'crm_companies',   
                            'condition' => 'plc_companies.CrmCompanyId = crm_companies.CompanyId',
                            'jointype'  => 'left'
                        ],
                        [
                            'table'     => 'contractors',   
                            'condition' => 'itax_returns.ReturnClientSourceId_FK = contractors.Id',
                            'jointype'  => 'left'
                        ],
                    ];

        $groupBy 			= 		'itax_returns.Id';
        $itaxData      		=    	$this->customFetch('itax_returns',$select,$where,$join,'',$groupBy)->getresult();
		// $db      = \Config\Database::connect();
   		// echo $db->getLastQuery();
        foreach ($itaxData as $key => $value) {
        	$ChecklistSentDate 	= 	$value->ChecklistSentDate;
        	$ChecklistSentDate 	= 	new \datetime($ChecklistSentDate);
        	$currentDate 		=	date('Y-m-d');
        	if($value->ChecklistReminderFlag == 0){
        		$ChecklistSentDate 	= 	$ChecklistSentDate->format('Y-m-d');
        		$Twoweeksdate 	= 	strtotime($ChecklistSentDate . ' + 14 days');
        		$TwoweeksdateFormatted = date('Y-m-d', $Twoweeksdate);
        		if($currentDate == $TwoweeksdateFormatted){
        			$sendmail 	=	$this->SendMail($value,'ChecklistReminder');
        			if($sendmail){
        				$requestData['ChecklistReminderFlag'] 	= 	2;
						$result = $this->updateData($value->Id,$requestData); 
        			}
        		}
        	}else if($value->ChecklistReminderFlag == 2){
        		$ChecklistSentDate 	= 	$ChecklistSentDate->format('Y-m-d');
        		$Sixweeksdate 	= 	strtotime($ChecklistSentDate . ' + 42 days');
        		$SixweeksdateFormatted = date('Y-m-d', $Sixweeksdate);
        		if($currentDate == $SixweeksdateFormatted){
        			$sendmail 	=	$this->SendMail($value,'ChecklistReminder');
        			if($sendmail){
        				$requestData['ChecklistReminderFlag'] 	= 	6;
						$result = $this->updateData($value->Id,$requestData); 
        			}
        		}

        	}else if($value->ChecklistReminderFlag == 6){
        		$ThreeMonthsDate 	=  	$ChecklistSentDate->modify('+3 months');
				$ThreeMonthsDate 	= 	$ThreeMonthsDate->format('Y-m-d');
        		if($currentDate == $ThreeMonthsDate){
        			$sendmail 	=	$this->SendMail($value,'ChecklistReminder');
        			if($sendmail){
        				$requestData['ChecklistReminderFlag'] 	= 	3;
						$result = $this->updateData($value->Id,$requestData); 
        			}
        		}

        	}else if($value->ChecklistReminderFlag == 3){
        		$FiveMonthsDate 	=  	$ChecklistSentDate->modify('+5 months');
				$FiveMonthsDate 	= 	$FiveMonthsDate->format('Y-m-d');
        		if($currentDate == $FiveMonthsDate){
        			$sendmail 	=	$this->SendMail($value,'ChecklistReminder');
        			if($sendmail){
        				$requestData['ChecklistReminderFlag'] 	= 	5;
						$result = $this->updateData($value->Id,$requestData); 
        			}
        		}
        	}

        }
    } 
	function ApproveReminderMailCrone()
    {
    	$currentYear        =   date('Y');
    	$TaxYear            =   $currentYear-1;
        $select             = 	"itax_returns.Id,CONCAT(itax_returns.ReturnUserFirstName,' ',
        						itax_returns.ReturnUserLastName) as  ContractorName,
        						itax_returns.ReturnUserFirstName as ContractorFirstName,
                                itax_returns.ReturnUserPps,itax_returns.CompanyName,ReturnClientSource,
                                crm_companies.CompanyEmail,plc_employees.EmployeeEmail as PLCEmail,
                                ContractorEmail,
                                itax_returns.ApproveReminderFlag,        
                                itax_returns.SenttoClientAt,";        

        $where              =   'itax_returns.RecordStatus   = 1 and (itax_returns.ReturnClientSource =  "UMBRELLA" 
        						OR itax_returns.ReturnClientSource =  "PSC" ) 
                                and itax_returns.ReturnStatus = "Sent to Client"
                                and itax_returns.ReturnYear = '.$TaxYear.
                                ' and itax_returns.ApproveReminderFlag != 5';
        $join               =  [
                        [
                            'table'     => 'plc_employees',   
                            'condition' => 'itax_returns.ReturnClientSourceId_FK = plc_employees.EmployeeId',
                            'jointype'  => ''
                        ],
                        [
                            'table'     => 'plc_companies',   
                            'condition' => 'plc_employees.EmployeeCompanyId_FK = plc_companies.CompanyId',
                            'jointype'  => 'left'
                        ],
                        [
                            'table'     => 'crm_companies',   
                            'condition' => 'plc_companies.CrmCompanyId = crm_companies.CompanyId',
                            'jointype'  => 'left'
                        ],
                        [
                            'table'     => 'contractors',   
                            'condition' => 'itax_returns.ReturnClientSourceId_FK = contractors.Id',
                            'jointype'  => 'left'
                        ],
                    ];

        $groupBy 			= 		'itax_returns.Id';
        $itaxData      		=    	$this->customFetch('itax_returns',$select,$where,$join,'',$groupBy)->getresult();
		// $db      = \Config\Database::connect();
  //  		echo $db->getLastQuery();
        foreach ($itaxData as $key => $value) {
        	$SenttoClientAt 	= 	$value->SenttoClientAt;
        	$SenttoClientAt 	= 	new \datetime($SenttoClientAt);
        	$currentDate 		=	date('Y-m-d');
        	if($value->ApproveReminderFlag == 0){
        		$SenttoClientAt = 	$SenttoClientAt->format('Y-m-d');
        		$Twoweeksdate 	= 	strtotime($SenttoClientAt . ' + 14 days');
        		$TwoweeksdateFormatted = date('Y-m-d', $Twoweeksdate);
        		if($currentDate == $TwoweeksdateFormatted){
        			$sendmail 	=	$this->SendMail($value,'ApproveReminder');
        			if($sendmail){
        				$requestData['ApproveReminderFlag'] 	= 	2;
						$result = $this->updateData($value->Id,$requestData); 
        			}
        		}
        	}else if($value->ApproveReminderFlag == 2){
        		$SenttoClientAt = 	$SenttoClientAt->format('Y-m-d');
        		$Sixweeksdate 	= 	strtotime($SenttoClientAt . ' + 42 days');
        		$SixweeksdateFormatted = date('Y-m-d', $Sixweeksdate);
        		if($currentDate == $SixweeksdateFormatted){
        			$sendmail 	=	$this->SendMail($value,'ApproveReminder');
        			if($sendmail){
        				$requestData['ApproveReminderFlag'] 	= 	6;
						$result = $this->updateData($value->Id,$requestData); 
        			}
        		}

        	}else if($value->ApproveReminderFlag == 6){
        		$ThreeMonthsDate 	=  	$SenttoClientAt->modify('+3 months');
				$ThreeMonthsDate 	= 	$ThreeMonthsDate->format('Y-m-d');
        		if($currentDate == $ThreeMonthsDate){
        			$sendmail 	=	$this->SendMail($value,'ApproveReminder');
        			if($sendmail){
        				$requestData['ApproveReminderFlag'] 	= 	3;
						$result = $this->updateData($value->Id,$requestData); 
        			}
        		}

        	}else if($value->ApproveReminderFlag == 3){
        		$FiveMonthsDate 	=  	$SenttoClientAt->modify('+5 months');
				$FiveMonthsDate 	= 	$FiveMonthsDate->format('Y-m-d');
        		if($currentDate == $FiveMonthsDate){
        			$sendmail 	=	$this->SendMail($value,'ApproveReminder');
        			if($sendmail){
        				$requestData['ApproveReminderFlag'] 	= 	5;
						$result = $this->updateData($value->Id,$requestData); 
        			}
        		}
        	}

        }
    } 
    function SendMail($value,$ReminderType){
		helper('et');
    	$currentYear        	 =   date('Y');
    	$TaxYear            	 =   $currentYear-1;
    	if($ReminderType == 'ChecklistReminder'){
    		$emailtemplate 		 = 	  'Reminder to Complete Checklist';
    	}else if($ReminderType == 'ApproveReminder'){
    		$emailtemplate 		 = 	  'Reminder to Approve';
    	}
        $where                   =    array('emailcategory' => $value->ReturnClientSource , 'emailtemplate' => $emailtemplate, 'RecordStatus' => 1);
        $reminderData            =    $this->customFetch('itax_email_preset','*',$where)->getRow();
        $EmailSubject 			 = 	  $reminderData->EmailSubject;
        $EmailText 			     = 	  $reminderData->EmailText;
		$code 					 =	$this->code();
	    $codeString 			 =	base64_encode($value->Id).'/'.$code;
        if($ReminderType == 'ChecklistReminder'){
	        $link				=	'<a href="'.base_url('checklist/'.$codeString).'" target="_blank" style="font-size: 18px; font-family: Helvetica, Arial, sans-serif; color: #ffffff; font-weight: bold; text-decoration: none; border-radius: 20px; background-color: #18A850; border-top: 12px solid #18A850; border-bottom: 12px solid #18A850; border-right: 18px solid #18A850; border-left: 18px solid #18A850; display: inline-block;padding: 0px 30px">COMPLETE TAX RETURN CHECKLIST</a></br>';
			$EmailText 	   		=    str_replace("[CHECKLIST_LINK]",$link,$EmailText);

			$link2				=	'<a href="'.base_url('notusingfenero/'.$codeString).'" target="_blank" style="font-size: 18px; font-family: Helvetica, Arial, sans-serif; color: #A3A7C4; font-weight: bold; text-decoration: none; border-radius: 20px; background-color: #FFFFFF; border-top: 3px solid #A3A7C4; border-bottom: 3px solid #A3A7C4; border-right: 3px solid #A3A7C4; border-left: 3px solid #A3A7C4; display: inline-block;padding: 10px 30px" >DON\'T PREPARE MY TAX RETURN</a></br>';
			$pdfLink			=	'<a href="'.base_url('downloads/'.$TaxYear."/Income_Tax_".$value->ReturnClientSource."_Price_List.pdf").'" target="_blank"  >list prices</a>';
			$EmailText 	   		=    str_replace("[NOT_USING_LINK]",$link2,$EmailText);
			$EmailText 	   		=    str_replace("[INCOME_TAX_PRICING_YEAR_PDF]",$pdfLink,$EmailText);
			$EMAIL_TYPE			=	'ITAX_REMINDER_CHECKLIST_CRONE';
        }else if($ReminderType == 'ApproveReminder'){
        	$approvalLink		=	'<a href="'.base_url('approve/'.$codeString).'" target="_blank" style="font-size: 18px; font-family: Helvetica, Arial, sans-serif; color: #ffffff; font-weight: bold; text-decoration: none; border-radius: 25px; background-color: #018E0C; border-top: 10px solid #018E0C; border-bottom: 10px solid #018E0C; border-right: 28px solid #018E0C; border-left: 28px solid #018E0C; display: inline-block;padding: 0px 30px;margin-left:-35% !important;">APPROVE YOUR RETURN</a></br>';
			$EmailText 	   		=    str_replace("[APPROVE_LINK]",$approvalLink,$EmailText);

        	$QueryLink			=	'<a href="'.base_url('query/'.$codeString).'" target="_blank" style="font-size: 18px; font-family: Helvetica, Arial, sans-serif; color: #ffffff; font-weight: bold; text-decoration: none; border-radius: 25px; background-color: #FC9835; border-top: 10px solid #FC9835; border-bottom: 10px solid #FC9835; border-right: 28px solid #FC9835; border-left: 28px solid #FC9835; display: inline-block;padding: 0px 30px;margin-left:-35% !important;">QUERY THIS RETURN</a>';

			$EmailText 	   		=    str_replace("[QUERY_LINK]",$QueryLink,$EmailText);
			$EMAIL_TYPE			=	'ITAX_REMINDER_APPROVE_CRONE';
        }
		$EmailText 	   			=    str_replace("[CLIENT_FIRST_NAME]",$value->ContractorFirstName,$EmailText);
		$EmailText 	   			=    str_replace("[CLIENT_FULL_NAME]",$value->ContractorName,$EmailText);
		$EmailText 	   			=    str_replace("[TAX_YEAR]",$TaxYear,$EmailText);
		$EmailText 	   			=    str_replace("[TAX_YEAR+1]",$currentYear,$EmailText);
		$EmailText 	   			=    str_replace("[CURRENT_YEAR]",$currentYear,$EmailText);
		$EmailSubject 			=	 str_replace("[CLIENT_FULL_NAME]",$value->ContractorName,$EmailSubject);
        $EmailSubject           =    str_replace("[TAX_YEAR]",$TaxYear,$EmailSubject);
		if($value->ReturnClientSource == 'UMBRELLA'){
			$Tomail 			= 	$value->ContractorEmail;
		}else if($value->ReturnClientSource == 'PSC'){
			$Tomail             =  !empty($value->PLCEmail)?$value->PLCEmail:$value->CompanyEmail;		
		}
		$queueData = array(
			"FROM_EMAIL"	=>	ITAX_EMAIL_FROM,
			"TO_MAIL"		=>	$Tomail,
			"CC_MAIL"		=>	'',
			"BCC_MAIL"		=>	ARCHIVE_EMAIL_ID,
			"SUBJECT_MAIL"	=>	$EmailSubject,
			"MESSAGE_MAIL"	=>	$EmailText,			
			"MAIL_STATUS"	=>	1,
			"MAIL_DATE"		=>  date('Y-m-d : H:i:s'),
			"QUEUED_DATE"	=>	date('Y-m-d : H:i:s'),
			"RE_TRY_COUNT"	=>	0,
			"EMAIL_TYPE"	=>	$EMAIL_TYPE,
			"EMAIL_TYPE_ID"	=>	$value->Id,
		);
		$response = sendEmail($queueData);
        if($response && ($ReminderType == 'ApproveReminder' || $ReminderType == 'ChecklistReminder')){
            $Updatedata['KEY']  =   $code;
            $result             =   $this->updateData($value->Id,$Updatedata); 
        }
		return $response;
    }

} 