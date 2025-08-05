<?php namespace App\Models;
use CodeIgniter\Model;
 
class Crmcompanymodel extends BaseModel
{
	protected $col_prefix;
	public function __construct()
	{
		$this->table			=	'crm_companies';

		$col_prefix				= 	'Company';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$this->primaryKey;//as this is the company table;
		
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}

 }

	