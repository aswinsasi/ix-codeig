<?php namespace App\Models;
use CodeIgniter\Model;

class WorkflowModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'itax_returns';
		
		$col_prefix 			= 	'';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}

	function createItaxReturns($formData){
		$contractors = $this->getContractorsForTheYear($formData);

		if($contractors->countAllResults(false)){
			$contractors 	=	$contractors->get()->getResult();

			foreach ($contractors as $key => $contractor) {

				if($formData['Type'] == 'PSC' && $contractor->EmployeeDirectorResignedDate!=''){
					$resigned =  explode("-",$contractor->EmployeeDirectorResignedDate);
					if($resigned[0] < $formData['Year']){
						continue;
					}
				}
				$data['ReturnUserFirstName']    =   $contractor->contractorfirstname;
				$data['ReturnUserLastName']    	=   $contractor->contractorlastname;
				$data['ReturnUserEmail']    	=   $contractor->ContractorEmail;
				$data['ReturnUserPps']   	=   $contractor->ContractorPPS;
				$data['CompanyName']   		=   $contractor->CompanyName;
				$data['ReturnYear']    		=   $formData['Year'];
				$data['ReturnClientSource']    	=   $formData['Type'];

				$data['ReturnClientSourceId_FK']=   $contractor->Id;
				$data['ReturnStatus']    	=   'No Work Commenced';
				$data['ReturnContractorStatus'] =   $contractor->ContractorStatus;
				// print_r($data);
				// die();
            	$result = $this->create($data,1);
            	

				$where                      =   array('ReturnYear' => $formData['Year']-1,'ReturnClientSource' => $formData['Type'],'ReturnUserEmail' => $contractor->ContractorEmail , 'RecordStatus' => 1);          
				$itaxReturns            =   $this->customFetch('itax_returns','Id',$where)->getRow();


				if ($itaxReturns != null ){

					$dmsModel   =   new \App\Models\DmsrepositoryModel();
					$documents  =   $dmsModel->select('*')
					->where('Issubsequent',1) 
					->where('ReturnId',$itaxReturns->Id)
					->where('RecordStatus',1)
					->get()->getResultArray();	


					if (count($documents) > 0) {

						$insertedID = $result->data->insertID;
						$insertResults = [];
						foreach ($documents as $document) {
							$isAdminLoggedIn = IsAdminLoggedIn();
							$loggedUser = $isAdminLoggedIn ? session()->get('itax_adminUserID') : ITAX_USERID;

							$newDocument = [
								'ContractorId' => $document['ContractorId'],
								'ContractId' => $document['ContractId'],
								'CompanyId' => $document['CompanyId'],
								'AgencyId' => $document['AgencyId'],
								'ExpenseId' => $document['ExpenseId'],
								'InvoiceId' => $document['InvoiceId'],
								'InvoiceLineId' => $document['InvoiceLineId'],
								'JustifyId' => $document['JustifyId'],
								'PensionId' => $document['PensionId'],
								'ExtContractId' => $document['ExtContractId'],
								'PlcInvoiceId' => $document['PlcInvoiceId'],
								'PlcExpenseId' => $document['PlcExpenseId'],
								'PlcVatId' => $document['PlcVatId'],
								'PlcBankStatementId' => $document['PlcBankStatementId'],
								'PayrollId' => $document['PayrollId'],
								'ReceiptDate' => $document['ReceiptDate'],
								'DocumentType' => $document['DocumentType'],
								'OriginalFileName' => $document['OriginalFileName'],
								'DocFilePath' => $document['DocFilePath'],
								'DocumentReceivedDate' => $document['DocumentReceivedDate'],
								'DocumentDescription' => $document['DocumentDescription'],
								'CouchDBId' => $document['CouchDBId'],
								'CouchDBRev' => $document['CouchDBRev'],
								'CreatedDate' => date('Y-m-d H:i:s'),
								'CreatedBy' => $loggedUser,
								'LastModifiedDate' => date('Y-m-d H:i:s'),
								'LastModifiedBy' => $loggedUser,
								'RecordStatus' => 1,
								'ReturnId' => $insertedID,
								'CroppedImage' => $document['CroppedImage'],
								'CxtrackerId' => $document['CxtrackerId'],
								'agencyFileType' => $document['agencyFileType'],
								'Issubsequent'   => $document['Issubsequent']
							];

							$insertResults[] = $dmsModel->create($newDocument, 1);
						}
					}

				}
			}
			return $result;
		}else{
			$response['status']			=	0;
			$response['data']			=	'';
			$response['message'] 		= 	'No data found!';
			return (object)$response;
		}
	}

	function createItaxReturnsIndividual($formData){
		$Client          = $this->FetchClientDetails($formData['id'],$formData['type']);
		$Client          = $Client->getRow();//print_r($Client);die();

		$where                      =   array('ReturnYear' => $formData['year'],'ReturnClientSource' => $formData['type'],'ReturnUserEmail' => $Client->email , 'RecordStatus' => 1);          
		$existingRecords            =   $this->customFetch('itax_returns','Id',$where);       
		if(!($existingRecords->getResult())){ 
			// Add other data
			$data['ReturnUserFirstName'] = $Client->fisrtName;
			$data['ReturnUserLastName'] = $Client->lastName;
			$data['ReturnUserEmail'] = $Client->email;
			$data['ReturnUserPps'] = $Client->PPSNo;
			$data['CompanyName'] = $Client->CompanyName;
			$data['ReturnYear'] = $formData['year'];
			$data['ReturnClientSource'] = $formData['type'];
			$data['ReturnClientSourceId_FK'] = $Client->Id;
			$data['ReturnStatus'] = 'No Work Commenced';
			$data['ReturnContractorStatus'] = $Client->ContractorStatus;

			$data['result'] = $this->create($data, 1);
			$where                      =   array('ReturnYear' => $formData['year']-1,'ReturnClientSource' => $formData['type'],'ReturnUserEmail' => $Client->email , 'RecordStatus' => 1);          
			$itaxReturns            =   $this->customFetch('itax_returns','Id',$where)->getRow();


			if ($itaxReturns != null ){
				$dmsModel   =   new \App\Models\DmsrepositoryModel();
				$documents  =   $dmsModel->select('*')
				->where('Issubsequent',1) 
				->where('ReturnId',$itaxReturns->Id)
				->where('RecordStatus',1)
				->get()->getResultArray();	
				
				if (count($documents) > 0) {

					$insertedID = $data['result']->data->insertID;
					$insertResults = [];
					foreach ($documents as $document) {
						$isAdminLoggedIn = IsAdminLoggedIn();
						$loggedUser = $isAdminLoggedIn ? session()->get('itax_adminUserID') : ITAX_USERID;

						$newDocument = [
							'ContractorId' => $document['ContractorId'],
							'ContractId' => $document['ContractId'],
							'CompanyId' => $document['CompanyId'],
							'AgencyId' => $document['AgencyId'],
							'ExpenseId' => $document['ExpenseId'],
							'InvoiceId' => $document['InvoiceId'],
							'InvoiceLineId' => $document['InvoiceLineId'],
							'JustifyId' => $document['JustifyId'],
							'PensionId' => $document['PensionId'],
							'ExtContractId' => $document['ExtContractId'],
							'PlcInvoiceId' => $document['PlcInvoiceId'],
							'PlcExpenseId' => $document['PlcExpenseId'],
							'PlcVatId' => $document['PlcVatId'],
							'PlcBankStatementId' => $document['PlcBankStatementId'],
							'PayrollId' => $document['PayrollId'],
							'ReceiptDate' => $document['ReceiptDate'],
							'DocumentType' => $document['DocumentType'],
							'OriginalFileName' => $document['OriginalFileName'],
							'DocFilePath' => $document['DocFilePath'],
							'DocumentReceivedDate' => $document['DocumentReceivedDate'],
							'DocumentDescription' => $document['DocumentDescription'],
							'CouchDBId' => $document['CouchDBId'],
							'CouchDBRev' => $document['CouchDBRev'],
							'CreatedDate' => date('Y-m-d H:i:s'),
							'CreatedBy' => $loggedUser,
							'LastModifiedDate' => date('Y-m-d H:i:s'),
							'LastModifiedBy' => $loggedUser,
							'RecordStatus' => 1,
							'ReturnId' => $insertedID,
							'CroppedImage' => $document['CroppedImage'],
							'CxtrackerId' => $document['CxtrackerId'],
							'agencyFileType' => $document['agencyFileType'],
							'Issubsequent'   => $document['Issubsequent']
						];

						$insertResults[] = $dmsModel->create($newDocument, 1);
					}
	                
	            }

			}
            return $data; // Return the array

		}else{
			$data['result']         =   'exist';
			return $data;
		}
	}

	function getContractorsForTheYear($formData){

		$db      		= \Config\Database::connect();
		if($formData['Type'] == 'UMBRELLA'){

			$builder 		= $db->table('payrolls P');
			$builder->select("R.Id,R.contractorfirstname,R.contractorlastname,R.ContractorEmail,R.ContractorPPS,concat(R.contractorfirstname,' ',R.contractorlastname) as Name,ContractorStatus,P.PayrollCompanyName as CompanyName");
			$builder->join('contractors R','P.contractorid = R.Id','');
			$builder->where("P.recordstatus = 1 and P.PayrollAuthorised = 1 and P.PayrollApproved = 1 and P.PayrollPayslipSent = 1 and year(P.PayrollDate) = ".$formData['Year']." and P.PayrollContractorType = 'director'");
			$builder->groupBy('P.contractorid');
		}else if($formData['Type'] == 'PSC'){

			// $builder 		= $db->table('plc_payroll P');
			// $builder->select("E.EmployeeId as Id,E.EmployeeFirstName as contractorfirstname,E.EmployeeLastName as contractorlastname,E.EmployeeEmail as ContractorEmail,E.EmployeePPS as ContractorPPS,");
			// $builder->join('plc_employees E','P.PayrollEmployeeId_FK = E.EmployeeId','');
			// $builder->join('plc_payruns R','P.PayrunId_FK = R.PayrunId','');
			// $builder->where("P.recordstatus = 1 and year(P.PayrollDate) = ".$formData['Year']." and P.IsDirector = 1 and R.PayrunStatus = 'processed'");
			// $builder->groupBy('P.PayrollEmployeeId_FK');

			$builder 		= $db->table('plc_employees E');
			$builder->select("E.EmployeeId as Id,E.EmployeeFirstName as contractorfirstname,E.EmployeeLastName as contractorlastname,
				IF( ( (E.EmployeeEmail='') OR (E.EmployeeEmail is NULL) ),CR.CompanyEmail,E.EmployeeEmail) as ContractorEmail,E.EmployeePPS as ContractorPPS,E.EmployeeDirectorResignedDate,IF(E.Active=1, 'Active', 'Inactive') as ContractorStatus,CR.CompanyName as CompanyName");
			$builder->join('plc_companies C','E.EmployeeCompanyId_FK = C.CompanyId','');
			$builder->join('crm_companies CR','C.CrmCompanyId = CR.CompanyId','');
			$builder->where("C.RecordStatus = 1 and E.recordstatus = 1 and E.EmployeeIsDirector = 1 and year(E.EmployeeDirectorAppointedDate) <= ".$formData['Year']." and (year(EmployeeDirectorResignedDate) >= ".$formData['Year']." or EmployeeDirectorResignedDate is null) and E.EmployeeIsShareHolder = 1 and E.EmployeeSharePercent > 15");
			
		}else if($formData['Type'] == 'PRACTICE'){

			$builder 		= $db->table('itax_practice_clients P');
			$builder->select("P.Id,P.FirstName as contractorfirstname,P.LastName as contractorlastname,P.Email as ContractorEmail,P.PPSNum as ContractorPPS,IF(Active=1, 'Active', 'Inactive') as ContractorStatus, ClientCompany as CompanyName");
			$builder->where("P.recordstatus = 1 and P.Active = 1");
		}
		return $builder;
	}

	public function sendMail($requestData){
        

        // print_r($requestData);
        // die();
        if($requestData['ReturnStatus'] == 'Sent to Client'){

        	$type 					=	$requestData['CoverEmailTemplate'];
        	$docID 					=	$requestData['DocID'];
        	$docIDs 				=	explode('***',$docID);
        	$dmsModel               =   new \App\Models\DmsrepositoryModel();
        	$documentData           =   $dmsModel->select('DocFilePath')
        								->groupStart()
                                        	->whereIn('Id',$docIDs)
                                        ->groupEnd()
                                        ->where('ReturnId',$requestData['RETURNS_ID'])
                                        ->where('RecordStatus',1)
                                        ->get()->getResult();
                                        
      		// $db      = \Config\Database::connect();
   			// echo $db->getLastQuery();
   			//	die();

        }else if($requestData['ReturnStatus'] == 'Filed with Revenue'){
        	$type 					=	'FILED_WITH_REVENUE';
        	$dmsModel               =   new \App\Models\DmsrepositoryModel();
        	$documentData           =   $dmsModel->select('DocFilePath')
        								->groupStart()
                                        	->where('DocumentType','REVENUE_ACKNOWLEDGEMENT')
                                        	->orWhere('DocumentType','NET_LIABILITY_STATEMENT')
                                        ->groupEnd()
                                        ->where('ReturnId',$requestData['RETURNS_ID'])
                                        ->where('RecordStatus',1)
                                        ->get()->getResult();
                                        
        }else if($requestData['ReturnStatus'] == 'Post Filing Task Completed'){
        	$type 					=	'POST_FILING_TASK_COMPLETED';
        	$dmsModel               =   new \App\Models\DmsrepositoryModel();
        	$documentData           =   $dmsModel->select('DocFilePath')
                                        ->where('DocumentType','REVENUE_ASSESSMENT')
                                        ->where('ReturnId',$requestData['RETURNS_ID'])
                                        ->where('RecordStatus',1)
                                        ->get()->getResult();
                                        
        }

        $attachments = '';
        if($documentData){
        	foreach($documentData as $document){
        		if($attachments != ''){
        			$attachments .= ',';
        		}
        		$attachments .= $document->DocFilePath;
        	}
        }

        //$template 					= 	$this->getTemplate($type,$requestData['RETURNS_ID']);
        //$returns                  	=   $this->fetch($requestData['RETURNS_ID'])->data;
        //$email 						= 	$returns->ReturnUserEmail;
        
        //$name 						= $returns->ReturnUserFirstName;


        helper('et');
        $message 				=    $requestData['mailBody'];
        $message 	   			=    str_replace('[<span style="color:red">USER_INSERTS_JUSTIFICATION_AND_PENSION_PARAGRAPH_IF_RELEVANT_HERE</span>]','',$message);
	//print_r($message);die;
		$queueData = array(
			"FROM_EMAIL"		=>	ITAX_EMAIL_FROM,
			"TO_MAIL"		=>	$requestData['to_mail'],
			"CC_MAIL"		=>	$requestData['cc_mail'],
			"BCC_MAIL"		=>	ARCHIVE_EMAIL_ID.','.$requestData['bcc_mail'],
			"SUBJECT_MAIL"		=>	$requestData['subject'],
			"MESSAGE_MAIL"		=>	$message,			
			"MAIL_STATUS"		=>	1,
			"MAIL_DATE"		=>  	date('Y-m-d : H:i:s'),
			"QUEUED_DATE"		=>	date('Y-m-d : H:i:s'),
			"RE_TRY_COUNT"		=>	0,
			"EMAIL_TYPE"		=>	'ITAX_ISSUE_CLIENT',
			"EMAIL_TYPE_ID"		=>	$requestData['RETURNS_ID'],
			"ATTACHMENTS_S3"	=>	$attachments,

		);
		$response = sendEmail($queueData);

		return $requestData['key'];
    }

    public function getTemplate($requestData=''){

    	// print_r($requestData);
    	// die();
    	$category 				=	(isset($requestData['ReturnClientSource']))?$requestData['ReturnClientSource']:'';
    	$Type 					=	(isset($requestData['ReturnType']))?$requestData['ReturnType']:'';
    	$PreliminaryTax 			=	(isset($requestData['PreliminaryTax']))?$requestData['PreliminaryTax']:'';
    	$EmailTemplate 				=	(isset($requestData['CoverEmailTemplate']))?$requestData['CoverEmailTemplate']:'';
    	$returnsId 				=	(isset($requestData['RETURNS_ID']))?$requestData['RETURNS_ID']:'';
    	$RETURNS_YEAR 				=	(isset($requestData['RETURNS_YEAR']))?$requestData['RETURNS_YEAR']:'';
    	$FirstName 				=	(isset($requestData['FirstName']))?$requestData['FirstName']:'';
    	$LastName 				=	(isset($requestData['LastName']))?$requestData['LastName']:'';
    	$FullName 				=	$FirstName." ".$LastName;
    	$ReturnOutcomeAmount 			=	(isset($requestData['ReturnOutcomeAmount']))?$requestData['ReturnOutcomeAmount']:'';

    	$RETURNS_ID 				=	$requestData['RETURNS_ID'];
        $returns                  		=   	$this->fetch($RETURNS_ID)->data;
       if($RETURNS_YEAR){
        	$Nextyear 			= 	$RETURNS_YEAR+1;
       }else{
       	        $Nextyear 			= 	'';

       }

        $CoverTemplateModel     =   new \App\Models\CoverTemplateModel();
        if($requestData['ReturnStatus'] == 'Sent to Client'){
        	if(in_array('', array($category,$Type,$PreliminaryTax,$EmailTemplate,$returnsId))){
	            return false;
	        }
	    	$templateData           =   $CoverTemplateModel->select('*')
	                                    ->where('EmailCategory',$category)
	                                    ->where('Type',$Type)
	                                    ->where('PreliminaryTax',$PreliminaryTax)
	                                    ->where('EmailTemplate',$EmailTemplate)
	                                    ->where('RecordStatus',1)
	                                    ->get()->getRow();
	}else if($requestData['ReturnStatus'] == 'Filed with Revenue'){
	    	if(in_array('', array($EmailTemplate,$returnsId))){
	            return false;
	        }
	    	$templateData           =   $CoverTemplateModel->select('*')
	                                    ->where('EmailTemplate',$EmailTemplate)
	                                    ->where('RecordStatus',1)
	                                    ->get()->getRow();

	}else if($requestData['ReturnStatus'] == 'Post Filing Task Completed'){
	    	if(in_array('', array($EmailTemplate,$returnsId))){
	            return false;
	        }
	    	$templateData           =   $CoverTemplateModel->select('*')
	                                    ->where('EmailTemplate',$EmailTemplate)
	                                    ->where('RecordStatus',1)
	                                    ->get()->getRow();

	}                               

        $tempSubject 						= 	$templateData->EmailSubject;
        if($returns->UpdatedEmailText && $requestData['ReturnStatus'] == 'Sent to Client'){
        	$tempTemplate 					= 	$returns->UpdatedEmailText;
        }else{
        	$tempTemplate 					= 	$templateData->EmailText;
        }
        $ccemail 						= 	$templateData->CcEmail;
        $bccemail 						= 	$templateData->BccEmail;
       
        $code 							=	$this->code();
        $codeString 						=	base64_encode($returnsId).'/'.$code;
	$approvalLink					=	'<a href="'.base_url('approve/'.$codeString).'" target="_blank" style="font-size: 18px; font-family: Helvetica, Arial, sans-serif; color: #ffffff; font-weight: bold; text-decoration: none; border-radius: 25px; background-color: #018E0C; border-top: 10px solid #018E0C; border-bottom: 10px solid #018E0C; border-right: 28px solid #018E0C; border-left: 28px solid #018E0C; display: inline-block;padding: 0px 30px;margin-left:-35% !important;">APPROVE YOUR RETURN</a></br>';
	$QueryLink					=	'<a href="'.base_url('query/'.$codeString).'" target="_blank" style="font-size: 18px; font-family: Helvetica, Arial, sans-serif; color: #ffffff; font-weight: bold; text-decoration: none; border-radius: 25px; background-color: #FC9835; border-top: 10px solid #FC9835; border-bottom: 10px solid #FC9835; border-right: 28px solid #FC9835; border-left: 28px solid #FC9835; display: inline-block;padding: 0px 30px;margin-left:-35% !important;">QUERY THIS RETURN</a>';
        
        $subject 						= 	str_replace("[CLIENT_FULL_NAME]",$FullName,$tempSubject);
        $subject 						= 	str_replace("[YEAR]",$RETURNS_YEAR,$subject);
        $body 							= 	str_replace("[CLIENT_FIRST_NAME]",$FirstName,$tempTemplate);
        $body 							= 	str_replace("[AMOUNT]",$ReturnOutcomeAmount,$body);
        $body 							= 	str_replace("[YEAR]",$RETURNS_YEAR,$body);
        $body 							= 	str_replace("[TAX_YEAR]",$RETURNS_YEAR,$body);
        $body 							= 	str_replace("[YEAR+1]",$Nextyear,$body);	
        $body 							= 	str_replace("[APPROVAL_LINK]",$approvalLink,$body);
	$body 							= 	str_replace("[QUERY_LINK]",$QueryLink,$body);

        // if($EmailTemplate == 'NoLiRe'){
        // 	$body 	   			=    str_replace('[<span style="color:red">USER_INSERTS_JUSTIFICATION_AND_PENSION_PARAGRAPH_IF_RELEVANT_HERE</span>]','',$body);
        // }

        if($EmailTemplate == 'Liability'){
        	
			$where     	=   array('Id' => $returnsId);
			$select     =   'PreliminaryTaxApplicable2,
							ReturnOutcomeAmount2,
							PreliminaryTaxReview,
							BalanceTaxPayableReview,
							PreliminaryTaxNextReview,
							TotalPaymentDueRevenueReview';          
	        $itaxRecord	=   $this->customFetch('itax_returns',$select,$where)->getRow();

	        if($itaxRecord->PreliminaryTaxApplicable2 == 'YES'){

	        	$PRELIMINARY_TAX_BASED_LIABILITY_TEXT 	= 	'your liability for the '.$RETURNS_YEAR.' period is as follows: </p>
	        	<p>'.$RETURNS_YEAR.' tax liability - €'.number_format($itaxRecord->ReturnOutcomeAmount2,2).' </p>
	        	<p>'.$RETURNS_YEAR.' preliminary tax paid – €'.number_format($itaxRecord->PreliminaryTaxReview,2).'</p>
	        	<p>'.$Nextyear.' prelimianry tax due - €'.number_format($itaxRecord->PreliminaryTaxNextReview,2).'</p>
	        	<p>Total amount payable - €'.number_format($itaxRecord->TotalPaymentDueRevenueReview,2).'</p>';
	        	
	        }else if($itaxRecord->PreliminaryTaxApplicable2 == 'NO'){

	        	$PRELIMINARY_TAX_BASED_LIABILITY_TEXT 	= 	'a liability of '.$ReturnOutcomeAmount.' arises for the '.$RETURNS_YEAR.' tax year. ';
	        }   

			$body 	   	= 	str_replace("[PRELIMINARY_TAX_BASED_LIABILITY_TEXT]",$PRELIMINARY_TAX_BASED_LIABILITY_TEXT,$body);
        }

        return array('body' => $body,'subject' => $subject,'ccemail' => $ccemail,'bccemail' => $bccemail,'key' => $code);

    }




	/**
	 * delete
	 *
	 * @param  mixed $id
	 * @param  mixed $purge
	 * @return void
	 */

	public function FetchClientLike($like = '',$type = ''){
		$db      = \Config\Database::connect();
		if($type == 'UMBRELLA'){
			$builder = $db->table('contractors');
			$select = "contractors.Id as Id,concat(contractors.ContractorFirstName,' ',contractors.ContractorLastName) as name";
			$builder->select($select);
			if($like !=''){		  
				$builder->where( "contractors.RecordStatus = 1 and ( CONCAT(TRIM(ContractorFirstName), ' ',TRIM(ContractorLastName)) LIKE $like OR CONCAT(TRIM(ContractorLastName), ' ',TRIM(ContractorFirstName)) LIKE $like )");
		    }
		    $builder->groupBy('contractors.Id');
		}else if($type == 'PSC'){
			$builder = $db->table('plc_employees');
			$select = "plc_employees.EmployeeId as Id,concat(plc_employees.EmployeeFirstName,' ',plc_employees.EmployeeLastName) as name";
			$builder->select($select);
			if($like !=''){		  
				$builder->where( "plc_employees.RecordStatus = 1 and ( CONCAT(TRIM(EmployeeFirstName), ' ',TRIM(EmployeeLastName)) LIKE $like OR CONCAT(TRIM(EmployeeLastName), ' ',TRIM(EmployeeFirstName)) LIKE $like )");
		    }
		    $builder->groupBy('plc_employees.EmployeeId');
		}else if($type == 'PRACTICE'){
			$builder = $db->table('itax_practice_clients');
			$select = "itax_practice_clients.Id,concat(itax_practice_clients.FirstName,' ',itax_practice_clients.LastName) as name";
			$builder->select($select);
			if($like !=''){		  
				$builder->where( "itax_practice_clients.RecordStatus = 1 and ( CONCAT(TRIM(FirstName), ' ',TRIM(LastName)) LIKE $like OR CONCAT(TRIM(LastName), ' ',TRIM(FirstName)) LIKE $like )");
		    }
		    $builder->groupBy('itax_practice_clients.Id');
		}

		return $builder->get();
	}

	public function FetchClientDetails($id = '',$type = ''){
		
		$db      = \Config\Database::connect();
		if($type == 'UMBRELLA'){
			$builder = $db->table('contractors');
			$select = "contractors.Id as Id,concat(contractors.ContractorFirstName,' ',contractors.ContractorLastName) as name, ContractorFirstName as fisrtName, ContractorLastName as lastName, ContractorEmail as email,ContractorPPS as PPSNo,ContractorStatus,C.CompanyName";
			$builder->join('contracts T','contractors.Id = T.ContractorId and T.RecordStatus = 1','');
			$builder->join('companies C','T.CompanyId = C.Id','');
			$builder->select($select);
					  
			$builder->where( "contractors.RecordStatus = 1 and contractors.Id = ".$id);
			$builder->limit(1);
		    
		    $builder->groupBy('contractors.Id');
		}else if($type == 'PSC'){
			$builder = $db->table('plc_employees');
			$select = "plc_employees.EmployeeId as Id,concat(plc_employees.EmployeeFirstName,' ',plc_employees.EmployeeLastName) as name,EmployeeFirstName as fisrtName, EmployeeLastName as lastName, IF(( (EmployeeEmail='') OR (EmployeeEmail is NULL) ),CR.CompanyEmail,EmployeeEmail) as email, EmployeePPS as PPSNo,IF(plc_employees.Active=1, 'Active', 'Inactive') as ContractorStatus, CR.CompanyName as CompanyName";
			$builder->join('plc_companies C','plc_employees.EmployeeCompanyId_FK = C.CompanyId','');
			$builder->join('crm_companies CR','C.CrmCompanyId = CR.CompanyId','');
			$builder->select($select);
				  
			$builder->where( "C.RecordStatus = 1 and plc_employees.RecordStatus = 1 and EmployeeId = ".$id);
		    
		    $builder->groupBy('plc_employees.EmployeeId');
		}else if($type == 'PRACTICE'){
			$builder = $db->table('itax_practice_clients');
			$select = "itax_practice_clients.Id,concat(itax_practice_clients.FirstName,' ',itax_practice_clients.LastName) as name,FirstName as fisrtName ,LastName as lastName,Email as email, PPSNum as PPSNo,IF(Active=1, 'Active', 'Inactive') as ContractorStatus, ClientCompany as CompanyName";
			$builder->select($select);
				  
			$builder->where( "itax_practice_clients.RecordStatus = 1 and Id = ".$id);
		    
		    $builder->groupBy('itax_practice_clients.Id');
		}

		return $builder->get();
	
	}
	
 }

	