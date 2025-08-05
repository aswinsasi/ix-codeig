<?php namespace App\Models;
use CodeIgniter\Model;
 
class ReminderPresetModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'plc_reminder_preset';
		$this->primaryKey		=	'Id';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}
	public function sendReminder($mailData){
		
		helper('et');
		$monthName 		= date('F', mktime(0, 0, 0, $mailData['Month'], 10));
		if($mailData['Type'] == 1){
			$subject  	=   $monthName.'-'.$mailData['Year'].' Bookkeeping Reminder - '.$mailData['CompanyName'];
			$Type		=	'payroll';
			$message  	= 	'<p>Hello,</p>';
			$message   .=	'<p>We hope you are well. This is just a gentle reminder in relation to your 			   monthly bookkeeping submission for '.$mailData['CompanyName'].'.
							 </p>';
			$message   .=	'<p>Our system indicates that we still have not received your completed 				  bookkeeping submission for '.$monthName.'-'.$mailData['Year'].'. We would 			  appreciate it if you could log into 
							  <a href="'.base_url('login').'" target="_blank">myFeneroPSC</a> and
							  finalise your submission as soon as possible.        
							 </p>';

			$message   .=	'<p>As a reminder, it is important that you submit your full set of 					  bookkeeping records to us no later than 10 days after the end of each 				  month. For example, January bookkeeping should be submitted no later than 			  10th February. This is ensure we are able to process your bookkeeping in a 			   timely manner and, in the relevant months, that we can prepare your VAT 				  workings in sufficient time before the filing deadline with Revenue.
							 </p>';

			$message   .=	'<p>Please be aware that the Revenue Commissioners are actively following up 			   with companies who do not pay and file their company returns on time. When 				your returns are submitted late to Revenue, this can result your company 				  being charged interest and penalties by Revenue or the Revenue Sherriff, as 				well as increasing the risk of your company being selected for audit. 
							 </p>';

			$message   .=	'<p>If you have any queries or need any assistance with your bookkeeping 				  submission or with using 
							  <a href="'.base_url('login').'"target="_blank">myFeneroPSC</a>, please
							  email <a href="mailto:plcsupport@fenero.ie"target="_blank">plcsupport@fenero.ie</a> and we’ll be delighted to help.
							 </p>';
			$message   .=	'<p>Kind regards</p>';
			$message   .=	'<p><b><span>Fenero’s PSC Team</span></b></p>';
			$emailType	=	'PLC_REMINDER_BOOK';
		}else{
			$subject  	=   $monthName.'-'.$mailData['Year'].' Payroll Instruction Reminder - '.$mailData['CompanyName'];
			$Type		=	'payroll';
			$message  	= 	'<p>Hello,</p>';
			$message   .=	'<p>We hope you are well. This is just a gentle reminder in relation to your 			   payroll submission for '.$mailData['CompanyName'].'.
							 </p>';
			$message   .=	'<p>Our system indicates that we have not yet received your payroll 					  instruction for <period> '.$monthName.'-'.$mailData['Year'].'. 
							 </p>';

			$message   .=	'<p>If you would like a payroll to be processed for your company for 
							 '.$monthName.'-'.$mailData['Year'].', please log in to your online account 
							  <a href="'.base_url('login').'"target="_blank">myFeneroPSC</a> and enter 
							  your payroll instruction as soon as you are ready. Just to remind you also 
							  that you can submit your payroll details now and instruct us on the future 
							  date that you will be making the bank transfer for the salary payment. It 
							  is not necessary to delay sending your payroll instruction until closer to 
							  the date that you will be making the transfers.
							 </p>';

			$message   .=	'<p>Please be aware that if we do not receive your payroll instruction at 				  least 24 hours in advance of making your bank transfers, we cannot 
							  guarantee your payroll will be processed and submitted to Revenue in 
							  advance of the payment date. It is important to be aware that under 
							  Revenue rules, companies must report their payroll information to Revenue 
							  <b><span style="text-decoration:underline">before</span></b> making the 
							  salary payments to their employees/Directors. If you 
							  transfer salary payments before we have submitted your payroll information 
							  to Revenue, this is treated as a late submission by Revenue. Multiple late 
							  submissions significantly increasing the chances of being selected for a 
							  Revenue audit. 
							 </p>';

			$message   .=	'<p>Don’t forget that the final date for submitting payroll instructions for 			   '.$monthName.'-'.$mailData['Year'].', and every month, is the 2nd last 
							  working day of the month. This then allows us 24 hours to process your 
							  request and make the submission to Revenue before the final working day of 
							  month. 
							 </p>';
			$message   .=	'<p>If you have any queries or need any assistance with your payroll or with 			   using <a href="'.base_url('login').'"target="_blank">myFeneroPSC</a>, 				  please email 
						      <a href="mailto:plcsupport@fenero.ie">plcsupport@fenero.ie</a> and we’ll 
						      be delighted to help.
							 </p>';
			$message   .=	'<p>Kind regards</p>';
			$message   .=	'<p><b><span>Fenero’s PSC Team</span></b></p>';
			$emailType	=	'PLC_REMINDER_PAY';

		}

		$month     = str_pad($mailData['Month'], 2, '0', STR_PAD_LEFT);
		$periodStr = $mailData['Year'].$month;  
		
		$queueData = array(
			"FROM_EMAIL"	=>	'plcsupport@fenero.ie',
			"TO_MAIL"		=>	$mailData['TO_MAIL'],
			"CC_MAIL"		=>	$mailData['CCMail'],
			"BCC_MAIL"		=>	ARCHIVE_EMAIL_ID.','.$mailData['BccMail'],
			"SUBJECT_MAIL"	=>	$subject,
			"MESSAGE_MAIL"	=>	$message,
			"EMAIL_SOURCE"	=>	"PLC",
			"MAIL_STATUS"	=>	1,
			"MAIL_DATE"		=>  date('Y-m-d : H:i:s'),
			"QUEUED_DATE"	=>	date('Y-m-d : H:i:s'),
			"RE_TRY_COUNT"	=>	0,
			"EMAIL_TYPE"	=>	$emailType,
			"EMAIL_TYPE_ID"	=>	$periodStr
		);
		$response = sendEmail($queueData);
		return (object)$response;
	}
 }

	