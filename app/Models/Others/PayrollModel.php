<?php namespace App\Models;
use CodeIgniter\Model;


class PayrollModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'plc_payroll';
		
		$col_prefix				= 	'Payroll';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';

		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}

 }

	