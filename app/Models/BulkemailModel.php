<?php namespace App\Models;
use CodeIgniter\Model;
 
class BulkemailModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'itax_returns';
		$this->primaryKey		=	'Id';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}
	public function sendReminder($mailData){
		
		helper('et');
		$currentYear 	=		date('Y');
		//$fields        	=    	'EmailSubject,EmailText';
        //$where         	=    	array('emailcategory' => $mailData['Type'] , 'emailtemplate' => $mailData['EmailTemplate']);
            	

        //$itaxData      	=    	$this->customFetch('itax_email_preset',$fields,$where,'')->getRow();
	
		
		$message 			=	$mailData['EmailBody'];
		if($mailData['EmailTemplate'] == 'Checklist Email'){
			// $header 	=		'<table style="width:800px; margin-left: 150px; margin-right:400px; text-align: center;">
			// 					<tr><td>
			// 					    <div style="padding-bottom: 20px !important;padding-top: 10px !important;">
			// 					        <a href="#" style="text-align: center !important; width:100px !important; height: 100px !important;  " >
			// 					                        <img src="https://psc.myfenero.ie/custom/media/logo.png" alt="" width:100px !important; height: 110px !important; />
			// 					        </a>
			// 					    </div>
			// 					</td></tr>
			// 					<tr><td>
			// 					    <div style="background-color: #0B2240; border-top-color: #18A850;  border-top: 5px solid #00a850;  height:250px ;  padding-top: 40px;" >
			// 					        <p style="font: bold 47px Arial;color: #00a850;line-height: 47px;text-align: left;padding-left: 150px;margin-top: 0px;margin-bottom: 0px;">is it that time already?</p><br>
			// 					        <p style="font: bold 27px Arial;color: #ffffff;line-height: 32px;text-align: left;padding-left: 190px;margin-top: 5px;margin-bottom: 0px;">your [TAX_YEAR] Income Tax Return...</p>
			// 					    </div>
			// 					</td></tr></table>';

			// $footer 	=		'<table style="width:800px; margin-left: 150px; margin-right:400px; text-align: center;">

			// 					<tr><td>
			// 					<div  style="border:none;margin: 0px 50px 0px 50px;padding: 0px;border:none;overflow: hidden;">
			// 					<P class="p10 ft10" style="text-align: left;padding-left: 3px;margin-top: 50px;margin-bottom: 0px; font: bold 21px Verdana;color: #18a850;line-height: 25px;">FAQs</P>
			// 					</div>
			// 					<div style="margin: 20px 50px 0px 50px;/* padding: 0px; */border: 3px solid #00a850;overflow: hidden;padding-left: 25px;padding-right: 25px;padding-bottom: 50px;">
			// 					<P class="p11 ft7" style="text-align: left;padding-left: 28px;margin-top: 56px;margin-bottom: 0px; font: bold 14px Verdana;color: #18a850;line-height: 18px;">Q. Is there a fees for doing my Tax Return?</P>
			// 					<P class="p12 ft5" style="text-align: left;padding-left: 28px;margin-top: 7px;margin-bottom: 20px; font: 14px Verdana;color: #666C93;line-height: 26px;">A. We are happy to prepare and submit your basic return (employment income only) free of charge, provided a fully completed checklist is submitted before 30th June [CURRENT_YEAR].</P>
			// 					<P class="p13 ft6" style="text-align: left;padding-left: 29px;padding-top: 20px;margin-bottom: 0px; font: bold 14px Verdana;color: #18a850;line-height: 26px; border-top: 3px solid #F2F3F5;">Q. What happens if I submit my checklist after the 30th June [CURRENT_YEAR]?</P>
			// 					<P class="p14 ft3" style="text-align: left;padding-left: 29px;margin-top: 2px;margin-bottom: 20px; font: 14px Verdana;color: #666C93;line-height: 26px;">A. If the checklist is submitted after the 30th June [CURRENT_YEAR], we can still assist you however an administration fee will apply. For further</P>
			// 					<P class="p15 ft7" style="text-align: left;padding-left: 26px;padding-top: 20px;margin-bottom: 0px; font: bold 14px Verdana;color: #18a850;line-height: 18px; border-top: 3px solid #F2F3F5;">Q. What if I\'ve an additional Sources of Income?</P>
			// 					<P class="p16 ft3" style="text-align: left;padding-left: 26px;margin-top: 4px;margin-bottom: 20px; font: 14px Verdana;color: #666C93;line-height: 26px;">A. If you had any additional sources of income in [TAX_YEAR], such as rental property income or a sole trade business, we can include this in your return. Please note an additional fee will apply, however where we are completing an income tax return for your Director Umbrella Company income along with other sources of income, a discount of €225 (ex VAT) will apply from the list prices. For further information on fees, please see above the link to our [TAX_YEAR] Income</P>
			// 					<P class="p17 ft6" style="text-align: left;padding-left: 26px;padding-top: 20px;margin-bottom: 0px; font: bold 14px Verdana;color: #18a850;line-height: 26px; border-top: 3px solid #F2F3F5;">Q. What happens if I submit my checklist after the 30th June [CURRENT_YEAR]?</P>
			// 					<P class="p18 ft3" style="text-align: left;padding-left: 26px;margin-top: 1px;margin-bottom: 0px; font: 14px Verdana;color: #666C93;line-height: 26px;">A. If the checklist is submitted after the 30th June [CURRENT_YEAR], we can still assist you however an administration fee will apply. For further</P>
			// 					</div>
			// 					</td></tr>
			// 					<tr><td>
			// 					<div style="background-color: #00a850;height: 380px;margin-top: 40px;padding-top: 25px;padding-left: 50px;padding-right: 50px;">
			// 					<P class="p19 ft11" style="text-align: left; font: bold 21px Verdana;color: #ffffff;line-height: 25px;">Next Steps...</P>
			// 					<P class="p20 ft12" style="text-align: left;margin-top: 25px; font: 14px Verdana;color: #ffffff;line-height: 22px;">Once you have submitted your checklist our dedicated tax team can commence working on your [TAX_YEAR] Income Tax Return.</P>
			// 					<P class="p21 ft12" style="text-align: left;margin-top: 20px;margin-bottom: 0px; font: 14px Verdana;color: #ffffff;line-height: 22px;">All tax returns will be reviewed and prepared in the order that our team receives completed checklists. If you require your [TAX_YEAR] Income Tax Return to be completed sooner rather than later, we strongly encourage you to prioritise completing your checklist and ensure it is with our team as soon as possible.</P>
			// 					<P class="p22 ft13" style="text-align: left;margin-top: 18px;margin-bottom: 0px; font: 14px Verdana;color: #ffffff;line-height: 22px;">Once your [TAX_YEAR] Income Tax Return is prepared, our team will reach out to you to explain your [TAX_YEAR] Income Tax Return. Once approved by you, our team will then submit the Income Tax Return to Revenue. Please note that any outstanding fees must be paid before our team can submit your Income</P>
			// 					</div>
			// 					<div style="background-color: #0B2240;height:150px;padding-top: 20px;padding-right: 50px;padding-left: 50px;">
			// 					<P class="p23 ft11" style="text-align: left; font: bold 21px Verdana;color: #ffffff;line-height: 25px;">Any Questions on your Tax Return?</P>
			// 					<P class="p24 ft15" style="text-align: left;margin-top: 24px;margin-bottom: 0px; font: 14px Verdana;color: #ffffff;line-height: 23px;">Just drop us an email <a href="mailto:incometax@fenero.ie" target="_blank" style="color: #FFFFFF !important;text-decoration: none;font: bold 16px Verdana;">incometax@fenero.ie</a> and we will get back to you as quickly as possible.</P>
			// 					</div>
			// 					</td></tr>

			// 					<tr><td>
			// 					<div id="id1_2" style="border:none;margin: 85px 0px 0px 0px;padding: 0px;border:none;overflow: hidden;">
			// 					<P class="p25 ft16" style="text-align: center;margin-top: 0px;margin-bottom: 0px; font: 12px Verdana;color: #858FA1;line-height: 14px;">© <NOBR>2001-[CURRENT_YEAR]</NOBR> Fenero, All Rights Reserved.</P>
			// 					<P class="p26 ft16" style="text-align: center;margin-top: 5px;margin-bottom: 0px; font: 12px Verdana;color: #858FA1;line-height: 14px;">Fenero, Block D, Tyrrelstown Plaza, Dublin 15, D15 K4PY.</P>
			// 					</div>
			// 					</td></tr>
			// 					</table>';

			// $message	=		$header.$message.$footer;	
		}
		
		$message 	   	=    	str_replace("[CONTRACTOR_NAME]",$mailData['ContractorName'],$message);
		$message 	   	=    	str_replace("[CLIENT_FIRST_NAME]",$mailData['FirstName'],$message);
		$message 	   	=    	str_replace("[CLIENT_FULL_NAME]",$mailData['ContractorName'],$message);
		$message 	   	=    	str_replace("[CURRENT_YEAR]",$currentYear,$message);
		$type 			=		ucfirst(strtolower($mailData['Type']));
		$Subject 		=		str_replace("[CLIENT_FULL_NAME]",$mailData['ContractorName'],$mailData['EmailSubject']);
		$returnType     =       $mailData['Type'];
		$outComeType    = 		$mailData['ReturnOutcomeType'];

		
		$EMAIL_TYPE						=	'';
		if($mailData['EmailTemplate'] == 'Checklist Email' || $mailData['EmailTemplate'] == 'Reminder to Complete Checklist'){
			$code 							=	$this->code();
        	$codeString 					=	base64_encode($mailData['ItaxID']).'/'.$code;
        	$link							=	'<a href="'.base_url('checklist/'.$codeString).'" target="_blank" style="font-size: 18px; font-family: Helvetica, Arial, sans-serif; color: #ffffff; font-weight: bold; text-decoration: none; border-radius: 20px; background-color: #18A850; border-top: 12px solid #18A850; border-bottom: 12px solid #18A850; border-right: 18px solid #18A850; border-left: 18px solid #18A850; display: inline-block;padding: 0px 30px">COMPLETE TAX RETURN CHECKLIST</a></br>';
			$message 	   					=    str_replace("[CHECKLIST_LINK]",$link,$message);

			$link2							=	'<a href="'.base_url('notusingfenero/'.$codeString).'" target="_blank" style="font-size: 18px; font-family: Helvetica, Arial, sans-serif; color: #A3A7C4; font-weight: bold; text-decoration: none; border-radius: 20px; background-color: #FFFFFF; border-top: 3px solid #A3A7C4; border-bottom: 3px solid #A3A7C4; border-right: 3px solid #A3A7C4; border-left: 3px solid #A3A7C4; display: inline-block;padding: 10px 30px" >DON\'T PREPARE MY TAX RETURN</a></br>';
			$pdfLink						=	'<a href="'.base_url('downloads/'.$mailData['Year']."/Income_Tax_".$type."_Price_List.pdf").'" target="_blank"  >list prices</a>';
												
			$message 	   					=    str_replace("[DONT_PREPARE_TAX_RETURN]",$link2,$message);
			$message 	   					=    str_replace("[NOT_USING_LINK]",$link2,$message);
			$message 	   					=    str_replace("[INCOME_TAX_PRICING_YEAR_PDF]",$pdfLink,$message);
			if($mailData['EmailTemplate'] == 'Checklist Email'){
				$EMAIL_TYPE						=	'ITAX_CHECKLIST_EMAIL';
			}else{
				$EMAIL_TYPE						=	'ITAX_REMINDER_CHECKLIST';
			}
			
		}
		else if($mailData['EmailTemplate'] == 'Reminder to Approve' ){
			$code 						=	$this->code();
			$codeString 				=	base64_encode($mailData['ItaxID']).'/'.$code;
        	$approvalLink				=	'<a href="'.base_url('approve/'.$codeString).'" target="_blank" style="font-size: 18px; font-family: Helvetica, Arial, sans-serif; color: #ffffff; font-weight: bold; text-decoration: none; border-radius: 25px; background-color: #018E0C; border-top: 10px solid #018E0C; border-bottom: 10px solid #018E0C; border-right: 28px solid #018E0C; border-left: 28px solid #018E0C; display: inline-block;padding: 0px 30px;margin-left:-35% !important;">APPROVE YOUR RETURN</a></br>';
			$message 	   				=    str_replace("[APPROVE_LINK]",$approvalLink,$message);

        	$QueryLink					=	'<a href="'.base_url('query/'.$codeString).'" target="_blank" style="font-size: 18px; font-family: Helvetica, Arial, sans-serif; color: #ffffff; font-weight: bold; text-decoration: none; border-radius: 25px; background-color: #FC9835; border-top: 10px solid #FC9835; border-bottom: 10px solid #FC9835; border-right: 28px solid #FC9835; border-left: 28px solid #FC9835; display: inline-block;padding: 0px 30px;margin-left:-35% !important;">QUERY THIS RETURN</a>';

			$message 	   				=    str_replace("[QUERY_LINK]",$QueryLink,$message);
			$EMAIL_TYPE					=	'ITAX_REMINDER_APPROVE';
		}
		$message 	   					=	 str_replace("[TAX_YEAR]",$mailData['Year'],$message);
		$Subject 						=	 str_replace("[TAX_YEAR]",$mailData['Year'],$Subject);
		$nxtyear 						=	 $mailData['Year']+1;
		$message 	   					=	 str_replace("[TAX_YEAR+1]",$nxtyear,$message);
		$ReturnOutcomeAmount 			=	 number_format($mailData['ReturnOutcomeAmount'],2);
		$message 	   					=	 str_replace("[RETURN_OUTCOME_AMOUNT]",$ReturnOutcomeAmount,$message);

		$queueData = array(
			"FROM_EMAIL"	=>	ITAX_EMAIL_FROM,
			"TO_MAIL"		=>	$mailData['TO_MAIL'],
			"CC_MAIL"		=>	$mailData['CCMail'],
			"BCC_MAIL"		=>	ARCHIVE_EMAIL_ID.','.$mailData['BccMail'],
			"SUBJECT_MAIL"	=>	$Subject,
			"MESSAGE_MAIL"	=>	$message,			
			"MAIL_STATUS"	=>	1,
			"MAIL_DATE"		=>  date('Y-m-d : H:i:s'),
			"QUEUED_DATE"	=>	date('Y-m-d : H:i:s'),
			"RE_TRY_COUNT"	=>	0,
			"EMAIL_TYPE"	=>	$EMAIL_TYPE,
			"EMAIL_TYPE_ID"	=>	$mailData['ItaxID'],
		);
		$response = sendEmail($queueData);
		//print_r($response);die();
		if($response){
			if($mailData['EmailTemplate'] == 'Checklist Email' || $mailData['EmailTemplate'] == 'Reminder to Complete Checklist'){
				$requestData            				=   array();
				$requestData['ReturnStatus']            =   'Checklist Outstanding';
				$requestData['ChecklistSentDate']       =   date('Y-m-d : H:i:s');
				$requestData['KEY']       				=   $code;
				$result = $this->updateData($mailData['ItaxID'],$requestData); 
			}
			if($mailData['EmailTemplate'] == 'Reminder to Approve'){
				$requestData            				=   array();
				$requestData['ReturnStatus']            =   'Sent to Client';
				$requestData['ChecklistSentDate']       =   date('Y-m-d : H:i:s');
				$requestData['KEY']       				=   $code;
				$result = $this->updateData($mailData['ItaxID'],$requestData); 
			}
		}
		return (object)$response;
	}

	public function fetchPaginated($fields=NULL, $status = 1, $joins= NULL,$meta=NULL)
    {
		$request = \Config\Services::request();
		
        if($meta == NULL){
        	$meta = $request->getPost();
        }
        

        // print_r($meta);
        // die();

		if(empty($fields))
			$fields = $this->getSelectString($this->allowedFields, $this->table);
		
		$datatable = array_merge(array('pagination' => array(), 'sort' => array(), 'query' => array()), $meta);
		
		$filter = isset($datatable['query']['generalSearch']) && is_string($datatable['query']['generalSearch']) ? $datatable['query']['generalSearch'] : '';
        
		$fieldNames = array_map('trim', explode(',', $fields));
		$cleanFieldNames = array_unique(preg_replace('[^.+\.]','',$fieldNames)); //remove duplicates from joined tables
		helper('auth');
		$isAdminLoggedIn         =   IsAdminLoggedIn();
		$uri                	 =   service('uri');
        $seg1               	 =   $uri->getSegment(1);
		$whereStr      =  "";
		//Generic search term. Build where string with search term applied against all fields in select
        if (!empty($filter)) 
        {
            $whereParts =   array(); 
            foreach($fieldNames as $field)
            {
				if(strpos($field, 'CONCAT(itax_returns.ReturnUserFirstName') !== false){
            		$field 		= 		"itax_returns.ReturnUserFirstName";
				}
				if($field === '\' \'') {
            		continue;
            	}
            	if(strpos($field, 'itax_returns.ReturnUserLastName) as ContractorName') !== false){
            		$field 		= 		"CONCAT(itax_returns.ReturnUserFirstName,' ',itax_returns.ReturnUserLastName)";
            	}
            	if (strpos($field, ' as ') !== false) {
					$field = explode(' as ', $field)[0];
				}
                $whereParts[] = $field.' like "%'.$filter.'%"';
            }
            $whereStr .= implode(' OR ', $whereParts);
			unset($datatable['query']['generalSearch']); //remove 'generalSearch' from the array
			$whereStr = !empty($whereStr) ? "($whereStr)" : '';
			
		}

		//security check to ensure clients can only access their company
		if(session()->get('itax_adminUserID') == session()->get('itax_userID')){//if Admin access portal 

			if($seg1  != 'admin'){

				if($whereStr != ""){
					$whereStr .= ' AND';
				}		
			}

		}else{
				if( $isAdminLoggedIn !== true ){

					if($whereStr != ""){
						$whereStr .= ' AND';
					}
				}
		}
		
		$query = isset($datatable['query']) && is_array($datatable['query']) ? $datatable['query'] : null;
        $andStr='';
		$andParts = array();

		$orStr='';
		$orParts = array();
		
		//print_r($query);die();
		if (is_array($query)) 
        {
			//use preg_replace('[^.+\.]','',$fieldNames) to remove tablename. prefixes from fieldnames. i.e crm_activities.ActivityId
			foreach ($query as $key => $value) 
			{
				if(!in_array($key,$cleanFieldNames) && !in_array($key,$fieldNames))
					continue;

				/**
				 * process values with multiple values
				 * OR will be ||, AND &&
				 */
				if(strpos($value,'||')){
					$valArray = explode('||', $value);
					foreach ($valArray as $or_value) {
						$orParts[] = " $key = '$or_value'";
					}
					$orStr = implode(' OR ', $orParts);
				}else{
					switch ($value) {
						case 'none':
							$andParts[] =  " ($key is NULL or $key < 1) ";
							break;
						case 'all':
							//do nothing. This field is not needed for querying.
							break;
						default:
							$andParts[] = " $key = '$value'";
							break;
					}
				}
				
			}
			
			$andParts = array_filter($andParts);
			
            $andStr = implode(' AND ', $andParts);
            //$andStr = !empty($andStr) ? "($andStr)" : '';
		}
		
		if(!empty($orStr)){
			$whereStr = empty($whereStr) ? "($orStr)" : " $whereStr AND ($orStr) " ;
		}
		if(!empty($andStr))
            $whereStr = empty($whereStr) ? $andStr : " $whereStr AND $andStr ";

		//add RecordStatus check
		if(in_array("{$this->table}.RecordStatus",$fieldNames) || in_array("RecordStatus",$cleanFieldNames))
		{
			if(empty($whereStr))
			{
				$whereStr = "{$this->table}.RecordStatus = $status ";
			}
			else 
			{
				$whereStr .= " AND {$this->table}.RecordStatus = $status ";
			}
		}
		if(isset($meta['where_not_in'])){

			if(is_array($meta['where_not_in'])){
				foreach ($meta['where_not_in'] as $key => $value) {
					if(empty($whereStr))
					{
						$whereStr = $key.' not IN ('.$value.')';
					}
					else 
					{
						$whereStr .= 'AND '.$key.' not IN ('.$value.')';
					}
				}
				
			}
		}
		if(isset($meta['where'])){
			if(empty($whereStr))
			{
				$whereStr 	= $meta['where'];
			}
			else 
			{
				$whereStr .= ' AND '. $meta['where'];
			}	
		}

		//count the total rows for the search criteria.
		$this->select($fields);
		
		if (is_array($joins) && count($joins) > 0)
		{
			foreach($joins as $k => $v)
			{	
				$this->join($v['table'], $v['condition'], $v['jointype']);
			}
		}

		if(!empty($whereStr))
			$this->where($whereStr);
        if(isset($meta['groupBy'])){
			$this->groupBy($meta['groupBy']);
		}
		
		$total = $this->countAllResults(false);
		$fieldNamesException = array('PayrunYear,PayrunMonth','BookKeepingYear,BookKeepingMonth',"FIELD(PayrunStatus,'in-progress','processed','pending','submitted') asc","FIELD(PayrunStatus,'in-progress','processed','pending','submitted') desc","FIELD(BookKeepingStatus,'in-progress','processed','pending','submitted') asc","FIELD(BookKeepingStatus,'in-progress','processed','pending','submitted') desc");
		$sort = !empty($datatable['sort']['sort']) ? $datatable['sort']['sort'] : 'asc';
		$field = !empty($datatable['sort']['field']) ? $datatable['sort']['field'] : null;
		$field = (in_array($field,$cleanFieldNames) || in_array($field,$fieldNamesException)) ? $field : $fieldNames[0];
		
        $meta = array();
        $page = !empty($datatable['pagination']['page']) ? (int)$datatable['pagination']['page'] : 1;
        $perpage = !empty($datatable['pagination']['perpage']) ? (int)$datatable['pagination']['perpage'] : 10;

        $pages = 1;
        $data = '';
 
        if ($perpage > 0) {
            $pages = ceil($total / $perpage); // calculate total pages
            $page = max($page, 1); // get 1 page when $_REQUEST['page'] <= 0
			$page = min($page, $pages); // get last page when $_REQUEST['page'] > $totalPages
			
            $offset = ($page - 1) * $perpage;
            if ($offset < 0) {
                $offset = 0;
			}
			// echo $field;
			// echo $sort;
			// die();

			$noLimit = !empty($datatable['pagination']['Nolimit']) ? (int)$datatable['pagination']['Nolimit'] : '';
		    if($noLimit == ''){
				$this->limit($perpage,$offset);
			}

		}
			if($sort == "SPECIAL"){
				$this->orderBy($field);
			}else{
				$this->orderBy($field, $sort);
			}
			
			$data = $this->get()->getResult();			

			

			//check for null and replace with ""
			foreach ($data as &$item) {
				foreach ($item as $key => $value){
					if (is_null($value)) {
						$item->$key = "";
					}
				}
				
			}			
		
		//print_r($this->getLastQuery());die();
		$meta = array(
            'page' => $page,
            'pages' => $pages,
            'perpage' => $perpage,
			'total' => $total,
			'sort'	=>	$sort,
			'field'	=>	$field
        );
       
		if($data){
			$response['status'] 		=	1;
			$response['message'] 		=	'';
			$response['http_code'] 		=	200;
			$response['meta']			=	$meta;
			$response['data'] 			=	$data;
		}
		else 
		{
			$response['status'] 		=	0;
			$response['message'] 		=	'';
			$response['http_code'] 		=	200;
			$response['meta']			=	$meta;
			$response['data']='';
		}
		//print_r($response);die();
		return (object)$response;

	}
 }

	