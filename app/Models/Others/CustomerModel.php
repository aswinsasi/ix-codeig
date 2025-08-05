<?php namespace App\Models;
use CodeIgniter\Model;
 
class CustomerModel extends BaseModel
{
	protected $col_prefix;
	public function __construct()
	{
		$this->table			=	'plc_customers';
		$col_prefix				= 	'Customer';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$this->primaryKey;//$col_prefix.'CompanyId_FK';
		
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
	}

	    

	public function updateData($id = NULL, $data= NULL, $returnData = 0) : object
	{
		$crm = (new \App\Models\Crmcompanymodel())->updateData($id, $data);
		if($crm->status==0) return $crm;

		return parent::updateData($id, $data);
	}

 }

	