<?php namespace App\Models;
use CodeIgniter\Model;
 
class PayrunModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'plc_payruns';
		
		$col_prefix				= 	'Payrun';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';

		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}

	public function delete($id = null, bool $purge = false)
    {
		// if(!$this->checkCompanyAccess($id)){
		// 	return $this->returnUnAuthorised();
		// }
	
		$record = $this->fetch($id);
		if($record->status == 0)
		{
			return $this->returnNotFound();
		}
		$isAdminLoggedIn         =   IsAdminLoggedIn();
		if( $isAdminLoggedIn !== true ){
			if( $record->data->{$this->companyKey} != session()->get('plc_CompanyId_FK'))
			{
				return $this->returnUnAuthorised();
			}
		}

		//check bookkeeping status
		if(strtolower($record->data->PayrunStatus) != 'processed'){
			$data	=	['RecordStatus'=>0];
			$where 	= 	['PayrunId' => $id];
			$result = $this->updateData($id, $data);
		}
		else{
			return $this->buildResponse(0, lang('UI.payroll.error.alreadyProcessed'));
		}
		if($result->status==1)
		{
			$where 	= 	['PayrunId_FK' => $id];
			(new \App\Models\PayrollModel())->set($data)->where($where)->update(); 
			$result->message = lang('Errors.database.Deleted');
		}
		else
		{
			$result->message = lang('Errors.database.CantDelete');
		}
		return $result;
	}

	public function getPeriods(){

		$where 	  	= 	array('plc_payruns.RecordStatus' =>1);
		$select 	= 	"distinct greatest(`PayrunYear`, `PayrunMonth`) as Year, least(`PayrunYear`, `PayrunMonth`) as Month";
		$orderBy 	= 	'Year DESC';
		$periods 	= 	parent::customFetch('plc_payruns',$select,$where,'',$orderBy);
		return ($periods->getResult());
	}
	public function getPortfolioManagers($id = ''){

		if($id){
			$where 	  = array('ParentId' =>$id);
			$managers = parent::customFetch('listmst','Id,ListDesc',$where);
			return ($managers->getResult());
		}
		return false;
	}

	public function sendProcessedMail($id){
		helper('et');
		$companyData 		 = 	$this->fetchMailDetails($id)->data;
		$message 			 = 	'<p>Hi '.$companyData->CompanyName.',<br></p>';
		$message 			.= 	'<p>Thank you for submitting your payroll request.</p>';
		$message 			.= 	'<p>The requested payroll has been processed and the payroll documents (payslips, payroll summary) are now available to view via your MyFenero portal.</p>';
		$message 			.= 	'<p>The payroll submission has been submitted to Revenue as your company declaration for the period. The taxes due will be debited from your company bank account on or shortly after the 23rd of the month following the payroll period, assuming your company is signed up to the Revenue Variable Direct Debit Scheme.The net salaries can be transferred from your company bank account at your convenience.</p>';
		$message 			.= 	'<p>If you have any questions, please let us know and we will assist you.</p><br>';
		$message 			.= 	'<p>Regards,</p><p>Fenero PSC Team</p>.<br><br>';
		$period 			= 	MONTH_NAMES[$companyData->PayrunMonth].", ".$companyData->PayrunYear;

		$queueData 			= 	array(
			"FROM_EMAIL"	=>	'plcsupport@fenero.ie',
			"TO_MAIL"		=>	$companyData->CompanyEmail,
			"BCC_MAIL"		=>	ARCHIVE_EMAIL_ID,
			"SUBJECT_MAIL"	=>	$companyData->CompanyName." - ".$period." - Payroll",
			"MESSAGE_MAIL"	=>	$message,
			"EMAIL_SOURCE"	=>	"PLC",
			"MAIL_STATUS"	=>	1,
			"MAIL_DATE"		=>  date('Y-m-d : H:i:s'),
			"QUEUED_DATE"	=>	date('Y-m-d : H:i:s'),
			"RE_TRY_COUNT"	=>	0,
			"EMAIL_TYPE"	=>	'PLC_PAYRUN',
			"EMAIL_TYPE_ID"	=>	$id
		);
		// print_r($queueData);
		// die();
		
		$response = sendEmail($queueData);
		return (object)$response;
	}


	public function fetchMailDetails($id = null, $status = 1){
		$fields 	= 	"crm_companies.CompanyEmail,crm_companies.CompanyName,PayrunYear,PayrunMonth";
		$where 		= 	$status ? " $this->table.RecordStatus = $status " : ""; //by default only return non-deleted record
		$where 		.= 	" AND $this->table.$this->primaryKey = $id";
		
		$this->select($fields);
		$this->join('plc_companies', $this->table.".PayrunCompanyId_FK  = plc_companies.CompanyId", "left");
		$this->join("crm_companies", "plc_companies.CrmCompanyId = crm_companies.CompanyId", "left");
		$this->where($where);
		
		return BaseModel::fetchData($id,$this);
        
	}
	
 }

	