<?php namespace App\Models;
use CodeIgniter\Model;
 
class CompanyModel extends BaseModel
{
	protected $col_prefix;
	public function __construct()
	{
		$this->table			=	'plc_companies';
		$col_prefix				= 	'Company';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->foreignKey		=	'CrmCompanyId';
		$this->companyKey		=	$this->primaryKey;//$col_prefix.'CompanyId_FK';
		
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
		$this->crm_table 		= 	"crm_companies";
		
	}

	    
    /**
     * fetchPaginated - overridden from BaseModel
     *
     * @param  mixed $fields
     * @param  mixed $status
     * @param  mixed $joins
     * @return void
     */
    public function paginated($Field =  null,$joins,$meta){
		$fields    =	$this->getSelectString($this->allowedFields, $this->table);
		if($Field != null){
			$fields    =	$Field;
		}    	
		return parent::fetchPaginated($fields,1,$joins,$meta);
    }
    public function fetchPaginated($fields=NULL, $status = 1, $joins = null,$meta = null)
    {
		$fields = BaseModel::getSelectString(db_connect()->getFieldNames($this->crm_table), $this->crm_table);
		$fields .= ",".$this->getSelectString($this->allowedFields, $this->table);
		$fields .= ",list1.ListDesc as SeniorManager,list2.ListDesc as JuniorManager,$this->table.CompanyId as PlcCompanyId";
	
		$joins = [
			['table'=>'crm_companies','condition'=>'plc_companies.CrmCompanyId = crm_companies.CompanyId','jointype' => 'left'],
			['table'=>'listmst as list1','condition'=>'plc_companies.PlcSeniorManagerId_FK = list1.Id','jointype' => 'left'],
			['table'=>'listmst as list2','condition'=>'plc_companies.PlcJuniorManagerId_FK = list2.Id','jointype' => 'left'],
		];
       //plc-77 Payroll & Bookkeeping summary search button is not working 
		$result = parent::fetchPaginated($fields,1,$joins,$meta);
		
		//add DisplayName field for remote select2
		if($result->status==1){
			foreach( $result->data as &$row) {
				$row->DisplayName = $row->CompanyName;
			}
		}
		
        return $result;
    }    

		
	/**
	 * fetch - Override from basemodel
	 *
	 * @param  mixed $id
	 * @param  mixed $status
	 * @return void
	 */
	public function fetch($id = null, $status = 1){
		$fields = BaseModel::getSelectString(db_connect()->getFieldNames($this->crm_table), $this->crm_table);

		$fields .= ",". $this->getSelectString($this->allowedFields, $this->table);
		$fields .= ", concat(userSenior.ListDesc) as PlcSeniorManager ";
		$fields .= ", concat(userJunior.ListDesc) as PlcJuniorManager ";

		$where = $status ? " $this->table.RecordStatus = $status " : " 1 = 1 "; //by default only return non-deleted record
		$where .= " AND $this->table.$this->primaryKey = $id";
		
		$this->select($fields);
		$this->join($this->crm_table, $this->table.".".$this->foreignKey . " = " . $this->crm_table.".".$this->primaryKey, "left");
		$this->join("listmst as userSenior", "PlcSeniorManagerId_FK = userSenior.Id", "left");
		$this->join("listmst as userJunior", "PlcJuniorManagerId_FK = userJunior.Id", "left");
		$this->where($where);
		
		$response = BaseModel::fetchData($id,$this);
		
        return $response;
        
	}

	public function updateData($id = NULL, $data= NULL, $returnData = 0) : object
	{	
		$data['CompanyType'] = 'PLC';
		if($id){
			$result  = $this->fetch($id)->data;	
			$crmId 	 = $result->CrmCompanyId;
		}	
		$crm = (new \App\Models\Crmcompanymodel())->updateData($crmId, $data);
		if($crm->status==0) return $crm;

		return parent::updateData($id, $data);
	}

	public function create($data,$returnType=0){

		$data['CompanyType'] = 'PLC';
		$company = (new \App\Models\Crmcompanymodel())->create($data); 
		if($company->status == 1){ //if Crm Company is created
			
			$plc = array('CrmCompanyId' => $company->data->insertID,
						'PlcSeniorManagerId_FK' => $data['PlcSeniorManagerId_FK'],
						'PlcJuniorManagerId_FK' => $data['PlcJuniorManagerId_FK']
						);
			return parent::create($plc,$returnType=0);
		}

		return $company;
	}

	public function getPortfolioManagers($id = ''){

		if($id){
			$where 	  = array('ParentId' =>$id);
			$managers = parent::customFetch('listmst','Id,ListDesc',$where);
			return ($managers->getResult());
		}
		return false;
	}
	public function getPortfolioManagersWithJuniors($id = ''){

		if($id){
			$where 	  = array('listmst.ParentId' =>$id);
			$joins = [
				['table'=>'listmst as list2','condition'=>'listmst.Id = list2.ParentId','jointype' => 'left'],
			];
			$managers = parent::customFetch('listmst','listmst.Id,listmst.ListDesc,list2.ListDesc as Junior',$where,$joins);
			return ($managers->getResult());
		}
		return false;
	}


 }

	