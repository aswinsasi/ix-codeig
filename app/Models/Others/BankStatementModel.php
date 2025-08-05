<?php namespace App\Models;
use CodeIgniter\Model;
 
class BankStatementModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'plc_bank_statements';
		$col_prefix				= 	'BankStatement';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}
 }

	