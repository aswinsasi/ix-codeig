<?php namespace App\Models;
use CodeIgniter\Model;


class RecurringPayrollModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'plc_recurring_payroll';
		
		$col_prefix				= 	'RecurringPayment';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';

		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}

 }

	