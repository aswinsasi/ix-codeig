<?php namespace App\Models;
use CodeIgniter\Model;
 
class CCStatementModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'plc_cc_statements';
		$col_prefix				= 	'CCStatement';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}
 }

	