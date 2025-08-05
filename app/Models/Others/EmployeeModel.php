<?php namespace App\Models;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\Model;
 
//const CONTACT_TABLE = "plc_contacts";
class EmployeeModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'plc_employees';
		
		$col_prefix				= 	'Employee';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';

		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}   
	public function fetchPaginated($fields=NULL, $status = 1, $joins = null,$meta=NULL)
    {
		$fields = $this->getSelectString($this->allowedFields, $this->table);
		$fields .= ", CompanyName";
	
		$joins = [
		 	['table'=>'plc_companies','condition'=>'plc_employees.EmployeeCompanyId_FK = plc_companies.CompanyId','jointype' => 'left'],
		 	['table'=>'crm_companies','condition'=>'plc_companies.CrmCompanyId = crm_companies.CompanyId','jointype' => 'left'],
		];

		$result = parent::fetchPaginated($fields,1,$joins);
		// $db      = \Config\Database::connect();
  //       echo $db->getLastQuery();
  //       die();
		//add DisplayName field for remote select2
		if($result->status==1){
			foreach( $result->data as &$row) {
				$row->DisplayName = $row->EmployeeFirstName . ' ' . $row->EmployeeLastName;
			}
		}
		
        return $result;
	}


 }

	