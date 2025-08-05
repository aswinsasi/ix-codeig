<?php namespace App\Models;
use CodeIgniter\Model;

class InvoiceModel extends BaseModel
{
	public function __construct()
	{
		
		$this->table			=	'plc_invoices';
		
		$col_prefix				= 	'Invoice';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';

		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}  

 }

	