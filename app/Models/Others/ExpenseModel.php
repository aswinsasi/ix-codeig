<?php namespace App\Models;
use CodeIgniter\Model;
 
class ExpenseModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'plc_expenses';
		
		$col_prefix				= 	'Expense';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}
 }

	