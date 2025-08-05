<?php namespace App\Models;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\Model;

use PhpOffice\PhpSpreadsheet\Spreadsheet;

use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
/**
 * ContactModel
 * https://codeigniter4.github.io/userguide/models/model.html
 */
class BaseModel extends Model
{
	protected $table;
	protected $primaryKey;
	protected $allowedFields;
	protected $returnArray	=	[
		'status' 	=>	0,
		'data'		=> 	'',
		'message'	=> 	''
	];
	
	public function buildResponse($status = 1, $message = NULL, $http_code = 200 )
	{
		$response['status'] 		=	$status;
		$response['message'] 		=	$message;
		$response['http_code'] 		=	$http_code;

		return (object) $response;
	}
	public function returnUnAuthorised()
	{
		return $this->buildResponse (0, lang('errors.database.UnAuthorised'), 401);
	}

	public function returnNotFound()
	{
		return $this->buildResponse (0, lang('errors.database.NotFound'), 404);
	}
		

    public function getSelectString($selectArray,$table)
	{
		foreach ($selectArray as $key => &$value) {
			$value = "$table.$value";
		}
		return implode(", ",$selectArray);
    }
	
	public function fetchData($id = NULL, $builder= NULL)
	{
		if(!$id)
		{
			$response['status'] 		=	0;
			$response['message'] 		=	lang('errors.database.IdMissing');
			$response['http_code'] 		=	400;

			return (object) $response;
		}

		if(empty($builder))
			$builder = $this;

		$result = $builder->get();
		
		if( $result )	
		{
			if($result->connID->affected_rows){
				$response['status']			=	1;
				if($result->connID->affected_rows > 1)
				{
					$response['data']			=	$result->getResult();
					
				}
				else
				{
					$response['data']			=	$result->getRow();
				}
				
				
				$response['message']		=	lang('Errors.database.Success');
				$response['http_code'] 		=	200;
			}
			else
			{
				$response['status']			=	0;
				$response['data']			=	'';
				$response['message']		=	lang('Errors.database.NotFound');
				$response['http_code'] 		=	404;
			}
		}
		else 
		{
			$response['status']			=	0;
			$response['data']			=	'';
			$response['message']		=	lang('errors.general.Error');
			$response['http_code'] 	    =	500;
		}
        return (object)$response;
	}

	public function fetch($id = null, $status = 1){
		$fields = $this->getSelectString($this->allowedFields, $this->table);

		// $where = $status ? " RecordStatus = $status " : " 1 = 1 "; //by default only return non-deleted record
		// $where .= " AND {$this->primaryKey} = $id";
		
		$where = [
			'RecordStatus >=' => $status ? 1 : 0,
			$this->primaryKey => $id, 
		];
		helper('auth');
		$isAdminLoggedIn         =   IsAdminLoggedIn();
		$this->select($fields);
		$this->where($where);
		
		return $this->fetchData($id, $this);
		
        
	}
	
	public function fetchAll($status = 1, $condition = null){
		//$where = $status ? " RecordStatus = $status " : " 1 = 1 ";
		$where = [
			'RecordStatus >=' => $status ? 1 : 0,
			$this->primaryKey => $id, 
		];

		if(!empty($where))
			$where .= ' AND ' . $condition;

		$fields = implode(", ",$this->allowedFields);
		
		$this
			->select($fields)
			->where($where);
		
		return $this->fetchData($id='all', $this);  
	}

	/**
	 * fetch data from db and return Paginated data
	 * only returns data for single page
	 *
	 * @return object
	 */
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
		if(in_array('itax_returns.ReturnUserFirstName',$fieldNames) && in_array('itax_returns.ReturnUserLastName',$fieldNames)){
			$fieldNames[] = 'CONCAT(itax_returns.ReturnUserFirstName," ",itax_returns.ReturnUserLastName)';
		}    
		if (!empty($filter)) 
        {
            $whereParts =   array(); 
            foreach($fieldNames as $field)
            {
            	if(strpos($field, 'GROUP_CONCAT(DISTINCT(ReturnYear) SEPARATOR " ") AS ReturnYears') !== false) {
            		continue;
            	}
            	if (strpos($field, ' as ') !== false) {
					$field = explode(' as ', $field)[0];
			}
                $whereParts[] = "$field like '%$filter%'";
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

			if($sort == "SPECIAL"){
				$this->orderBy($field);
			}else{
				$this->orderBy($field, $sort);
			}
			if($noLimit == ''){
				$this->limit($perpage,$offset);
			}
			$data = $this->get()->getResult();			

			//print_r($this->getLastQuery());die();

			//check for null and replace with ""
			foreach ($data as &$item) {
				foreach ($item as $key => $value){
					if (is_null($value)) {
						$item->$key = "";
					}
				}
				
			}			
		}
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
	
	/**
	 * create
	 *
	 * @param  array $data
	 * @param  mixed $returnType The type of response object
	 * @return mixed
	 */
	public function create($data,$returnType=0)
	{
		if(!$data)
		{
			$response['status'] 		=	0;
			$response['message'] 		=	lang('Errors.database.DataMissing');
			$response['http_code'] 		=	400;

			return $response;
		}

		helper('auth');
		$isAdminLoggedIn         =   IsAdminLoggedIn();
		
		$loggedUser = $isAdminLoggedIn ? session()->get('itax_adminUserID') : ITAX_USERID;

		$data['CreatedBy']  = $loggedUser;
		$data['ModifiedBy'] = $loggedUser;
		
		foreach ($data as $key => $value) {
			if($value=='')
			{
				$data[$key] = NULL;
			}
		}
		
		$result = $this->insert($data);
		
		if( $result )	
		{
			$response['status']			=	1;
			$response['message'] 		= 	lang('Errors.database.Created');
		}
		else 
		{
			$response['status']			=	0;
			$response['data']			=	'';
			$response['message'] 		= 	lang('Errors.database.NoCreate');
			return (object)$response;
		}
		
		switch($returnType)
		{
			case 0:
				$response['data']		=	(object)['insertID'=>$this->insertID()];
				break;
			case 1:
				$id=$this->insertID();
				$response['data']		=	$this->fetch($id)->data;			
				$response['data']->insertID = $id;
				break;
		}
		return (object)$response;	
	}
		
	/**
	 * updateData
	 *
	 * @param  mixed $id
	 * @param  mixed $data
	 * @return object
	 */
	public function updateData($id = NULL, $data= NULL, $returnData = 0) : object
	{
		helper('auth');
		$isAdminLoggedIn         =   IsAdminLoggedIn();
		
		$modifiedBy = $isAdminLoggedIn ? session()->get('itax_adminUserID') : ITAX_USERID;

		$where = [
			$this->primaryKey => $id, 
		];

		$beforeUpdate = 	$this
								->select('*')
								->where($where)
								->get()
								->getRowArray();
		// helper('et');
		// print_r(getLastQuery());die();
		
		if(empty($beforeUpdate))
		{
			$response['status'] 		=	0;
			$response['message'] 		=	lang('Errors.database.Error');
			$response['http_code'] 		=	200;
			$response['data'] 			=	'';
			return (object)$response;
		}
		$updateData 	=	$data;
		$newData = array();
		
		// Use only fields that exist in table and are different.
		foreach ($updateData as $key => $value)
		{
			if(array_key_exists($key,$beforeUpdate))
			{
				if($value != $beforeUpdate[$key])
					$newData[$key] = $value;
			}
		}
		
		$auditData	=	[];
		foreach($newData as $key => $value)
		{
			$auditData[]    =  [
				'UserId'             =>  $modifiedBy,
				'TableName'          =>  $this->table,
				'PrimaryKey'         =>  $id,
				'ColumnName'         =>  $key,
				'OldValue'           =>  $beforeUpdate[$key],
				'NewValue'           =>  $value,
				'LastModifiedDate'   =>  date('Y-m-d H:i:s'),
			];
		}
		
		if(empty($auditData))
		{
			
			$response['status'] 		=	1;
			$response['message'] 		=	lang('Errors.database.NoUpdate');
			$response['http_code'] 		=	200;
			$response['data'] 			=	'';

			if($returnData)
			{
				$response['data'] = $this->fetch($id)->data;
			}
			return (object)$response;
		}
		else
		{
			
			foreach ($newData as $key => $value) {
				if($value=='')
				{
					$newData[$key] = NULL;
				}
			}
			$newData['ModifiedBy']	=	$modifiedBy;
			
			if($this->update($id,$newData))
			{
				(new \App\Models\AuditTrailModel())->create($auditData);
				$response['status'] 		=	1;
				$response['message'] 		=	lang('Errors.database.Updated');
				$response['http_code'] 		=	200;
				$response['data'] 			=	$newData;

				if($returnData)
				{
					$response['data'] = $this->fetch($id)->data;
				}
				return (object)$response;
			}
			else 
			{
				$response['status'] 		=	0;
				$response['message'] 		=	lang('Errors.database.Error');
				$response['http_code'] 		=	500;
				$response['data'] 			=	'';

				if($returnData)
				{
					$response['data'] = $this->fetch($id)->data;
				}
				
				return (object)$response;
			}
		}
	}
	
	/**
	 * delete
	 *
	 * @param  mixed $id
	 * @param  mixed $purge
	 * @return void
	 */
	public function delete($id = null, bool $purge = false)
    {
		$data	=	['RecordStatus'=>0];
		$result = $this->updateData($id, $data);
		
		if($result->status==1)
		{
			$result->message = lang('Errors.database.Deleted');
		}
		else
		{
			$result->message = lang('Errors.database.CantDelete');
		}

		return $result;
	}
	//Custom fetch function
	public function customFetch($table,$select='*',$where='',$joins='',$orderBy = '',$groupBy = '',$whereNotIn = ''){

		$db      = \Config\Database::connect();
		$builder = $db->table($table);
		$builder->select($select);
		$builder->where($where);
		if($whereNotIn != ''){
			foreach ($whereNotIn as $key => $value) {
				$builder->whereNotIn($key, $value);
			}
		}
		if (is_array($joins) && count($joins) > 0){
			foreach($joins as $k => $v){	
				$builder->join($v['table'], $v['condition'], $v['jointype']);
			}
		}
		if ($groupBy !=''){
			$builder->groupBy($groupBy);
		}
		if ($orderBy !=''){
			$builder->orderBy($orderBy);
		}
		   	 //echo $db->getLastQuery();
   			 //die();
		return $builder->get();
	}

	//custom table insert
	public function customInsert($table,$data){

		$db      = \Config\Database::connect();
		$db->table($table)->insert($data);
	}

	public function Code(){
		/* list all possible characters, similar looking characters and vowels have been removed */
		$possibleCharacters = '23456789ABDEFGHLMNQRTbcdfghjkmnpqrstvwxyz';
		$code 	= '';
		$i 		= 0;
		while ($i < 10) { 
			$code .= substr($possibleCharacters, mt_rand(0, strlen($possibleCharacters)-1), 1);
			$i++;
		}
		return $code;
	}
	function checkHolidaysWeekend($result,$type=''){
		// print_r($result);
		// print_r('after');
        foreach ($result as $key => $row) {

            $date1 					 =	date('Y-m-d H:i:s',strtotime($row->CreatedAt));            	
            $date2 					 =	date('Y-m-d');
	        $Where					 =	array('Holiday>=' => date('Y-m-d',strtotime($date1)),'Holiday<=' => $date2);
            $holidaysList            = 	$this->customFetch('holidaylist','Holiday',$Where)->getResultArray();
			// $db      = \Config\Database::connect();
   			// echo $db->getLastQuery();
   			// die();
            $holidays 				 = 	array_column($holidaysList, 'Holiday');
            $weekendHolidayCount 	 = 	$this->getWeekendHolidayCount($date1,$date2,$holidays);
            $diff 					 = 	$row->datediff - ($weekendHolidayCount*24);           	
            $weekEndHolidaySubmitHrs =	$this->isWeekendOrHoliday($date1);
            if($weekEndHolidaySubmitHrs > 0){
                $diff 				 = 	$diff+$weekEndHolidaySubmitHrs;
            }
            if($type == 24){
	            if($diff < 24){
	                unset($result[$key]);
	            }
	        }else{
	        	if($diff < 72){
	                unset($result[$key]);
	            }
	        }    
        }
        $result = array_values($result);
        return $result;  
    }
    function getWeekendHolidayCount($FromDate,$ToDate,$holidays){

        $ToDate     =   date('Y-m-d',strtotime($ToDate.'+1 day'));
        $no         =   0;
        $start      =   new \DateTime($FromDate);
        $end        =   new \DateTime($ToDate);
        $interval   =   \DateInterval::createFromDateString('1 day');
        $period     =   new \DatePeriod($start, $interval, $end);
    
        foreach ($period as $dt){
            if ($dt->format('N') == 7 || $dt->format('N') == 6){
                $no++;
            }
            if(in_array($dt->format('Y-m-d'), $holidays)){
                $no++;
            }
        }
        return $no;

    }
    function isWeekendOrHoliday($date) {

        if(date('N', strtotime($date)) >= 6){
            return date('H', strtotime($date));
        }
        $Where 			= array('Holiday' => date('Y-m-d',strtotime($date)));
        $holiday 		= $this->customFetch('holidaylist','',$Where)->getResultArray();
        if(count($holiday) > 0){
            return date('H', strtotime($date));
        }
        return 0;
    }

	
	function makePaginate($data = ''){
   
		$request    = \Config\Services::request();
        $meta       = $request->getPost();
        
		$datatable  = array_merge(array('pagination' => array(), 'sort' => array(), 'query' => array()), $meta);
		$page       = !empty($datatable['pagination']['page']) ? (int)$datatable['pagination']['page'] : 1;
        $perpage    = !empty($datatable['pagination']['perpage']) ? (int)$datatable['pagination']['perpage'] : 10;

        $pages = 1;
        $total = !empty($data)?$data->totalRows:0;
        if ($perpage > 0) {
            $pages = ceil($total / $perpage); // calculate total pages
            $page = max($page, 1); // get 1 page when $_REQUEST['page'] <= 0
			$page = min($page, $pages); // get last page when $_REQUEST['page'] > $totalPages
		}
        $sort  = isset($meta['sort'])?$meta['sort']['sort']:'';
        $field  = isset($meta['sort'])?$meta['sort']['field']:'';
		$meta  = array(
            'page' => $page,
            'pages' => $pages,
            'perpage' => $perpage,
            'total' => $total,
            'sort'  =>  $sort,
            'field' =>  $field
        );
       
        if($data){
            $response['status']         =   1;
            $response['message']        =   '';
            $response['http_code']      =   200;
            $response['meta']           =   $meta;
            $response['data']           =   $data->results;
        }
        else 
        {
            $response['status']         =   0;
            $response['message']        =   '';
            $response['http_code']      =   200;
            $response['meta']           =   $meta;
            $response['data']='';
        }

        return (object)$response;

	}
	function setParams($params='')
	{
		$request    = \Config\Services::request();
        $meta       = $request->getPost();


        
        $datatable  = array_merge(array('pagination' => array(), 'sort' => array(), 'query' => array()), $meta);
        // print_r($datatable);
        //  die();
        $search     = isset($datatable['query']['generalSearch']) && is_string($datatable['query']['generalSearch']) ? $datatable['query']['generalSearch'] : '';
        if (strtotime($search)) {
			$date 	= strtotime($search);
			$search = date('d-m-Y', $date);
		}
		$filter     = ((isset($datatable['query']) && is_array($datatable['query'])) && count($datatable['query']) )?json_encode($datatable['query']):'';

		$sort       = isset($meta['sort'])?$meta['sort']['sort']:'';
        
        $order      = '';
        if(isset($meta['sort'])){
            $order     = json_encode( array(
                             
                                    'column' => $meta['sort']['field'],
                                    'dir'    => $meta['sort']['sort'],
                            
                           ));
        }

        $page       = !empty($datatable['pagination']['page']) ? (int)$datatable['pagination']['page'] : 1;
        $perpage    = !empty($datatable['pagination']['perpage']) ? (int)$datatable['pagination']['perpage'] : 10;
        $offset     = ($page - 1) * $perpage;
        if ($offset < 0) {
            $offset = 0;
        }

        $params['start']     =  $offset;
        $params['length']    =  $perpage;
        $params['search']    =  $search;
        $params['order']     =  $order;
        if($filter!=''){
        	$params['filter']    =  $filter;
        }
        
        return $params; 
	}
	
	//Curl call to Rest API
	function APICall($url= '',$method ='get',$userData=array()){   
		//create a new cURL resource
		$ch 		= 	curl_init(API_URI.$url);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
		$headers 	= 	array(
			'X-Api-Key:'.APIKEY,
			'Accesstoken:'.session()->get('accessToken'),
		); 
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		//curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
		if($method =='post'){
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS,$userData);
		}
		$exec 			= 	curl_exec($ch);
		$http_status 	= 	curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$result 		= 	json_decode($exec);

		if(!$result){
			$result 			= 	new \stdClass();
			$result->status 	=	0;
			$result->message 	=	"Sorry!, Something went wrong please try again.If you keep seeing this message, please contact administrator to report the issue";
			log_message('error', "Something went wrong please contact administrator(Rest response is not an object)");
		}
		//result may contains strange message, so check status key bcoz every responds should contains status key except following reason
		if($http_status > 200){ 
		//------------something went wrong-------------
			if($http_status==500){
				//die('500');
				$messageLog 	= 	"INTERNAL SERVER ERROR";
				$result 		=	(object)array(
					"status"	=>	500,
					"message"	=>	'Server not available right now.Please try later.'
				);

			}else if($http_status==400){
				//die('404');
				$messageLog		=	"BAD REQUEST";
				$result 		=	(object)array(
					"status"	=>	400,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==401){
				//die('404');
				$messageLog		=	"UNAUTHORIZED";
				if(!in_array($url, array('login','forgotPassword','generatePassword','welcome'))){
					return $this->validateResponse($result);
				}
			}else if($http_status==402){
				//die('404');
				$messageLog		=	"PAYMENT REQUIRED";
				$result 		=	(object)array(
					"status"	=>	402,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==403){
				//die('404');
				$messageLog		=	"FORBIDDEN";
				$result 		=	(object)array(
					"status"	=>	403,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==404){
				//die('404');
				$messageLog		=	"WEBPAGE NOT FOUND";
			}else if($http_status==405){
				//die('404');
				$messageLog		=	"METHOD NOT ALLOWED";
				$result 		=	(object)array(
					"status"	=>	405,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==406){
				//die('404');
				$messageLog		=	"NOT ACCEPTABLE";
				$result 		=	(object)array(
					"status"	=>	406,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==407){
				//die('404');
				$messageLog		=	"PROXY AUTHENTICATION REQUIRED";
				$result 		=	(object)array(
					"status"	=>	407,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==408){
				//die('404');
				$messageLog		=	"REQUEST TIMEOUT";
				$result 		=	(object)array(
					"status"	=>	408,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==409){
				//die('404');
				$messageLog		=	"CONFLICT";
				$result 		=	(object)array(
					"status"	=>	409,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==410){
				//die('404');
				$messageLog		=	"GONE";
				$result 		=	(object)array(
					"status"	=>	410,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==411){
				//die('404');
				$messageLog		=	"LENGTH REQUIRED";
				$result 		=	(object)array(
					"status"	=>	411,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==412){
				//die('404');
				$messageLog		=	"PRECONDITION FAILED";
				$result 		=	(object)array(
					"status"	=>	412,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==413){
				//die('404');
				$messageLog		=	"REQUEST ENTITY TOO LARGE";
				$result 		=	(object)array(
					"status"	=>	413,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==414){
				//die('404');
				$messageLog		=	"REQUEST URI TOO LONG";
				$result 		=	(object)array(
					"status"	=>	414,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==415){
				//die('404');
				$messageLog		=	"UNSUPPORTED MEDIA TYPE";
				$result 		=	(object)array(
					"status"	=>	415,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==416){
				//die('404');
				$messageLog		=	"REQUESTED RANGE NOT SATISFIABLE";
				$result 		=	(object)array(
					"status"	=>	416,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==417){
				//die('404');
				$messageLog		=	"EXPECTATION FAILED";
				$result 		=	(object)array(
					"status"	=>	417,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==418){
				//die('404');
				$messageLog		=	"I AM A TEAPOT";
				$result 		=	(object)array(
					"status"	=>	418,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==422){
				//die('404');
				$messageLog		=	"UNPROCESSABLE ENTITY";
				$result 		=	(object)array(
					"status"	=>	422,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==423){
				//die('404');
				$messageLog		=	"LOCKED";
				$result 		=	(object)array(
					"status"	=>	423,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==424){
				//die('404');
				$messageLog		=	"FAILED DEPENDENCY";
				$result 		=	(object)array(
					"status"	=>	424,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==425){
				//die('404');
				$messageLog		=	"RESERVED FOR WEBDAV ADVANCED COLLECTIONS EXPIRED PROPOSAL";
				$result 		=	(object)array(
					"status"	=>	425,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==426){
				//die('404');
				$messageLog		=	"UPGRADE REQUIRED";
				$result 		=	(object)array(
					"status"	=>	426,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==428){
				//die('404');
				$messageLog		=	"PRECONDITION REQUIRED";
				$result 		=	(object)array(
					"status"	=>	428,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==429){
				//die('404');
				$messageLog		=	"TOO MANY REQUESTS";
				$result 		=	(object)array(
					"status"	=>	429,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==431){
				//die('404');
				$messageLog		=	"REQUEST HEADER FIELDS TOO LARGE";
				$result 		=	(object)array(
					"status"	=>	431,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==501){
				//die('404');
				$messageLog		=	"NOT IMPLEMENTED";
				$result 		=	(object)array(
					"status"	=>	501,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==502){
				//die('404');
				$messageLog		=	"BAD GATEWAY";
				$result 		=	(object)array(
					"status"	=>	502,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==503){
				//die('404');
				$messageLog		=	"SERVICE UNAVAILABLE";
				$result 		=	(object)array(
					"status"	=>	503,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==504){
				//die('404');
				$messageLog		=	"GATEWAY TIMEOUT";
				$result 		=	(object)array(
					"status"	=>	504,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==505){
				//die('404');
				$messageLog		=	"VERSION NOT SUPPORTED";
				$result 		=	(object)array(
					"status"	=>	505,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==506){
				//die('404');
				$messageLog		=	"VARIANT ALSO NEGOTIATES EXPERIMENTAL";
				$result 		=	(object)array(
					"status"	=>	506,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==507){
				//die('404');
				$messageLog		=	"INSUFFICIENT STORAGE";
				$result 		=	(object)array(
					"status"	=>	507,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==508){
				//die('404');
				$messageLog		=	"LOOP DETECTED";
				$result 		=	(object)array(
					"status"	=>	508,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==510){
				//die('404');
				$messageLog		=	"NOT EXTENDED";
				$result 		=	(object)array(
					"status"	=>	510,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if($http_status==511){

				$messageLog		=	"NETWORK AUTHENTICATION REQUIRED";
				$result 		=	(object)array(
					"status"	=>	511,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if(in_array($http_status,array(204,205,206,207,208,226))){

				$messageLog		=	"204,205,206,207,208,226 -> NO CONTENT,RESET CONTENT,PARTIAL CONTENT,MULTI STATUS,ALREADY REPORTED,IM USED";
				$result 		=	(object)array(
					"status"	=>	$http_status,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if(in_array($http_status,array(300,301,302,303))){

				$messageLog		=	"300,301,302,303 -> MULTIPLE CHOICES,MOVED PERMANENTLY,FOUND,SEE OTHER";
				$result 		=	(object)array(
					"status"	=>	$http_status,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else if(in_array($http_status,array(304,305,306,307,308))){

				$messageLog		=	"304,305,306,307,308 -> NOT MODIFIED,USE PROXY,RESERVED,TEMPORARY REDIRECT,PERMANENTLY REDIRECT";
				$result 		=	(object)array(
					"status"	=>	$http_status,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}else{
				//die('UK');
				$messageLog 	=	"Unknown error";
				$result 		=	(object)array(
					"status"	=>	$http_status,
					"message"	=>	'Server not available right now.Please try later.'
				);
			}
			curl_close($ch);
			// print_r($http_status);
			// print_r($messageLog);
			// print_r($url);
			// print_r($method);
			// print_r($userData);
			//$this->writeErrorLogs($http_status,$messageLog,$url,$method,$userData);
			return $result;
		}
		//this will be normal flow
		//$result = json_decode($exec);
		//close cURL resource
		curl_close($ch);
		return $this->validateResponse($result);               
	}
	function validateResponse($response){

		// if($response->message == 'Un Authorized'){
		// 	//$this->session->set_userdata(array('error'=>'Unauthorised'));
		// 	//$this->session->set_userdata(array('errorMsg'=>'Unauthorised'));
		// 	log_message('error','CUSTOM ERROR (DatabaseModel validateResponse): UN AUTHORIZED, DATA'.json_encode($response));
		// 	redirect('auth/logout/UA');
		// }
		return $response;
	}
	function writeErrorLogs($status, $errmsg="", $apiUrl="",$method="",$userdata=''){

		$fileName 	=	date('d-m-Y').".log";
		$path 		=	"\writable\logs\\rest-api-errors\ ";
		$logfile 	=	fopen($path.$fileName, "a+") or die("Unable to open file!");
		$userdata 	=	($userdata != '')?json_encode($userdata):'';

		$msg 		= 	"\r\n Error Description\r\n
		Time: ".date('h:i:s a', time())."\r\n
		Error status: $status \r\n
		Error message: $errmsg\r\n
		Error api $apiUrl \r\n
		Error method $method \r\n
		Error data $userdata \r\n";

		$w 			=	fwrite($logfile, $msg);
		fclose($logfile);
	}

	public function generateExcel($data = '',$type){
  		$spreadsheet    =   new Spreadsheet();
        $sheet          =   $spreadsheet->getActiveSheet();
		$titles         =   array_keys((array)$data[0]); //if objects comes type cast to array
		$rowCount		=	1;
        $cols = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z','AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP', 'AQ', 'AR', 'AS', 'AT', 'AU', 'AV', 'AW', 'AX', 'AY', 'AZ','BA','BB','BC','BD','BE','BF','BG','BH');
        
        $removeItems 	=  [];
        if($type == 'WorkFlowSummary'){
        	$removeItems 	= 	['Id','ReturnUserId_FK','ReturnClientSourceId_FK','ReturnYear','OutstandingFees','FeeAmount','FEES_STATEMENT','OutstandingFeesBy','OutstandingFeesAt','TAX_CREDIT_CERTIFICATE','SEARCH_FOR_LESSREPORT','PREPOPULATED_FORM11','LONG_CHECKLIST','SHORT_CHECKLIST','ClientConfirmedDate','ChecklistReceivedBy','ChecklistSentDate','PrepTasksCompletedBy','PrepTasksNotes','PrepTasksCompletedAt','CLIENT_WORKING_PAPERS','CLIENT_ADVICE_LETTER','DRAFT_FORM_11','ReadyforReviewBy','ReadyforReviewAt','REVIEWER_NOTES','ReviewActionPointsBy','ReviewActionPointsAt','ActionRevenueAssementBY','ActionRevenueAssementAt','InvoiceType','InvoiceIssuedDate','FeeCharged','InvoicingCompleteBy','InvoicingCompleteAt','PassedReviewBy','PassedReviewAt','CoverEmailTemplate','RETURN_DOCUMENTS','SenttoClientBy','SenttoClientAt','DateApprovalReceived','REVENUE_ACKNOWLEDGEMENT','NET_LIABILITY_STATEMENT','FiledwithRevenueBy','FiledwithRevenueAt','REVENUE_ASSESSMENT','filedForm11','PostFilingTaskCompletedBy','PostFilingTaskCompletedAt','KEY','ClientQuery','CreatedBy','CreatedAt','ModifiedBy','ModifiedAt','RecordStatus','NotRequiredFileReturnBy','NotRequiredFileReturnAt','NotUsingFeneroServiceAt','ActionRevenueAssementBy',' OutstandingFeesBy','UpdatedEmailText','ReturnUserPps','EMPLOYMENT_INCOME_SUMMARY','ReturnUserLastName','MarkAsUrgent','Assignee'];
        }else if($type == 'IncomeTaxPracticeListclients'){
              $removeItems 	= 	['LAST NAME','CLIENT TYPE'];
           
        }
        // $removeItems    =   array('ContractorReferenceNo','Id','Portal');
        if(count($removeItems)){
            foreach ($removeItems as $rm) {
                if (($key = array_search($rm, $titles)) !== false) {
                    unset($titles[$key]);
                }
            }
        }

        $titles              =    array_values($titles);
        

        foreach($titles as $key => $title){

        	if($type == 'WorkFlowSummary'){
	            if($title == 'ReturnUserEmail'){
	            	$title 	= 'Email';
	            }else if($title == 'ReturnClientSource'){
	            	$title 	= 'Client Source';		
	            }else if($title == 'PlcPPS'){
	            	$title 	= 'PPS-PSC';		
	            }else if($title == 'ContractorPPS'){
	            	$title 	= 'PPS-Umbrella';		
	            }else if($title == 'PracticePPS'){
	            	$title 	= 'PPS-Practice';		
	            }else if($title == 'ReturnStatus'){
	            	$title 	= 'Status';		
	            }else if($title == 'ChecklistReceivedAt'){
	            	$title 	= 'Checklist Received';		
	            	
	            }else if($title == 'ReturnUserFirstName'){
	            	$title 	= 'Name';		
	            }else if($title == 'ReturnOutcomeAmount2'){
	            	$title 	= 'Return Outcome Amount 2';		
	            }
	        }

        	$title		=	preg_replace('/(?<!\ )[A-Z]/', ' $0', $title);
        	$sheet->setCellValue($cols[$key].$rowCount, $title);
        	$sheet->getStyle($cols[$key].$rowCount)->getFont()->setBold(true);
        	$sheet->getStyle($cols[$key].$rowCount)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('ACB5C2');        	
        }
		$rowCount = $rowCount+2;
        foreach($data as $key => $list) {
            $list = (array)$list; //if objects comes convert to array

            foreach ($titles as $kettitle => $title) {
            	$dispValue  = (!empty($list[$title]) ? $list[$title] : '');
            	//if date columns change the format to dd/mm/yyyy
            	if(!is_numeric($dispValue)){
            		$datetime = \DateTime::createFromFormat('Y-m-d H:i:s', $dispValue);
                    $dateOnly = \DateTime::createFromFormat('Y-m-d', $dispValue);
                     if($datetime !== false || $dateOnly !== false){
                      $dispValue = $this->Exceldateformat($dispValue,$title);
                  }
                }

            	if($type == 'InvitationNotSentCompanies'){
            		if($title == 'CompanyStatus'){
            			if($list[$title] == 1){
            				$dispValue	=	'Actively Trading';
            			}else if($list[$title] == 2){
            				$dispValue	=	'Dormant';
            			}else if($list[$title] == 3){
            				$dispValue	=	'Applying for Strike-Off';
            			}else if($list[$title] == 4){
            				$dispValue	=	'Struck Off';
            			}else if($list[$title] == 5){
            				$dispValue	=	'Switched Provider';
            			}
            		}
            	}

            	if($type == 'WorkFlowSummary'){
            		if($title == 'ChecklistReceivedAt'){
						$processedDate	=	$list[$title];
						$DatePay3 		=  	explode(" ",$processedDate);
						$dispValue		=	!empty($processedDate)?$DatePay3[0].' & '.$DatePay3[1]:'';						
					}
					if($title == 'ReturnUserFirstName'){
						
						$dispValue		= $list['ReturnUserFirstName'].' '.$list['ReturnUserLastName']		;			
					}
					if($title == 'ReturnOutcomeAmount'){
						
						$dispValue = number_format($list['ReturnOutcomeAmount'], 2); 
						$sheet->getStyle($cols[$kettitle] . $rowCount)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

					}
					if($title == 'ReturnOutcomeAmount2'){
						
						$dispValue = number_format($list['ReturnOutcomeAmount2'], 2); 
						$sheet->getStyle($cols[$kettitle] . $rowCount)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

					}
					if($title == 'ReturnUserPps'){
						
						$sheet->getStyle($cols[$kettitle] . $rowCount)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

					}
					if($title == 'PlcPPS'){
						
						$sheet->getStyle($cols[$kettitle] . $rowCount)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

					}
					if($title == 'ContractorPPS'){
						
						$sheet->getStyle($cols[$kettitle] . $rowCount)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

					}
					if($title == 'PracticePPS'){
						
						$sheet->getStyle($cols[$kettitle] . $rowCount)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

					}
					if($title == 'EmployeeSharePercent'){
						
						$sheet->getStyle($cols[$kettitle] . $rowCount)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

					}
            	}
                $sheet->setCellValue($cols[$kettitle].$rowCount,$dispValue);
                $sheet->getColumnDimension($cols[$kettitle])->setWidth(40,'pc');
            }
            $rowCount++;
        }

        $writer 		=   new Xlsx($spreadsheet);
        $fileName		=	'Reports/'.$type.'.xlsx';
        $writer->save($fileName);
        $fileContents   =   base64_encode(file_get_contents($fileName));  
        $response       =   array(
        	'status'		=>  1,
            'fileName'      =>  $type.'.xlsx',
            'data'          =>  $fileContents
        );

        if(file_exists($fileName)){
            unlink($fileName);
        }
        return $response;
       
	}

	function Exceldateformat($dispValue='',$column=''){
        
        $excludedFields = unserialize(DATE_PARSING_EXCLUDED_FIELDS);
         
        if(in_array($column, $excludedFields)){

        	$newValue = $dispValue;//don't process the date formatting if the field is in the excluded list

        }else if($dispValue == "0000-00-00" || $dispValue == "1970-01-01" || $dispValue == "" ){ 

            $newValue  = "";

        }else{

	          $len = strlen($dispValue);
	          if($len >= 11){//if datetime

	            $newValue  =  date("d/m/Y", strtotime($dispValue))." ".date("h:i:s A",strtotime($dispValue));
	            // print_r($newValue);
	            // die();
	          }else{

	              $newValue  =  date("d/m/Y", strtotime($dispValue));
	          } 

        }      
    	return $newValue; 

   }
   
	function createTempTable($tempTable,$table,$select,$where,$groupBy){
	  	//Creating Temporary tables
	  	$db                 	= \Config\Database::connect(); 
	  	$tempPayrollDrop      	=   "DROP TEMPORARY TABLE IF EXISTS $tempTable";
	  	$db->query($tempPayrollDrop);
	  	$tempPayrollsInsert   	=   "CREATE TEMPORARY TABLE IF NOT EXISTS $tempTable (SELECT $select FROM $table WHERE $where GROUP BY $groupBy)";  	
	  	
	  	$db ->query($tempPayrollsInsert);
	  	return true;
	}
	
	 public function doUpload($files,$invoiceId,$companyId){

        //$id may be invoice or expense
            $allowedTypes      					=   explode(',', ALLOWED_TYPES);
            $totalfileSize      				=   0;
            $total_size_errors  				=   0;
            if(is_array($files)){
                foreach ($files as $index => $file) {
                    $totalfileSize  			+=  (int)$file->getSize();
                }
            }

            if ($totalfileSize > 10485760) { // 10 MB file size restricted
                log_message('error', 'total size not supported : '.$totalfileSize);
                return array('status' => 2, 'message' => " Total file size should not be greater than 10 MB");
            }
            if(is_array($files)) {
                foreach ($files as $index => $file) {

            		$ext               			=   $file->guessExtension();
            		$fileName          			=   $file->getName();
            		$validation_errors          =   [];
                    //check is supported extension
                    if (!in_array(strtolower($ext), $allowedTypes)) {
                        $validation_errors[] 	=	$fileName;
                        log_message('error', 'Extension Not supported : '.$fileName);
                        continue;
                    }

            		$fileSize           		=	(int)$file->getSize();

                    if ($fileSize == 0) {
                        $size_zero_errors[] 	= $fileName;
                        log_message('error', 'File Size is Zero : '.$fileName."; Size: ".$fileSize);
                        continue;
                    }
                    if ($fileSize > MAX_FILE_SIZE) {
                        $size_errors[] 			= 	$fileName;
                        log_message('error', 'File Size is greater than '.MAX_FILE_SIZE_WORDS.' : '.$fileName."; size: ".$fileSize);
                        continue;
                    }
                    $tempName          			=   $file->getTempName();
            		$type              			=   $file->getMimeType();
                    $fileData       			=   new \CURLFile($tempName, $type, $fileName);
                    $params     				=   array('fileData' => $fileData,'COMPANYID' => $companyId,'invoiceId'=>$invoiceId,'CATEGORY' => 54,'RECEIPT_DATE' => date('Y-m-d'));
                    $query      				=   $this->APICall('invoiceUpload', 'post', $params);
                    // print_r($query);die();
                    $err		=	'';
                    if ($query->status <> 1) {
                        if($query->message == 'FAILED_TO_UPLOAD'){
                            $err    =   'File faiiled to upload due to Server error : ';
                            log_message('error', 'SERVER: S3 upload issue'.$fileName);
                        }
                        if($query->message == 'FILE_SIZE_ERROR'){
                            log_message('error', 'SERVER: File Size is greater than '.MAX_FILE_SIZE_WORDS.': '.$fileName.';Check Server log for size');
                            $err    =   'Invalid file size. The file you attached is greater than '.MAX_FILE_SIZE_WORDS.'. Please delete the file using the bin icon and attach a file that is less than '.MAX_FILE_SIZE_WORDS.' in size: ';
                        }
                        if($query->message == 'FILE_SIZE_ZERO_ERROR'){
                            log_message('error', 'SERVER: File Size is Zero : '.$fileName.';Check Server log for size');
                            $err    =   'Invalid file size. The file you attached is Zero Please delete the file using the bin icon and attach a file that is less than '.MAX_FILE_SIZE_WORDS.' in size: ';
                        }
                        if($query->message == 'NOT_A_VALID_FILE'){
                            $err    =   'Invalid file type : ';
                            log_message('error', 'SERVER: Extension Not supported'.$fileName);
                        }
                        $upload_error[] = $err.$fileName;
                    }
                }//loop
            }
            //The status = 2 indicates the file related errors
            if (!empty($validation_errors)) {
                return array('status' => 2, 'message' => 'Invalid file type : '.implode(",",$validation_errors));
            }else if (!empty($size_zero_errors)) {
                return array('status' => 2, 'message' => 'Invalid file size. The file you attached is Zero in Size. Expense has been created as Draft without the attachment(s) ('.implode(",",$size_zero_errors).' )');
            }else if (!empty($size_errors)) {
                return array('status' => 2, 'message' => 'Invalid file size. The file you attached is greater than '.MAX_FILE_SIZE_WORDS.'. Expense has been created as Draft without the attachment(s) ('.implode(",",$size_errors).' )');
            }else if(!empty($upload_error)){
                return array('status' => 2, 'message' => 'The files ('.implode(",",$upload_error).') failed to upload');
            }else{
                return array('status' => 1, 'message' => "");
            }
        
        return true;
    }  	
 }
