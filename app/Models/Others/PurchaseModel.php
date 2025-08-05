<?php namespace App\Models;
use CodeIgniter\Model;
 
class PurchaseModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'plc_purchases';
		
		$col_prefix				= 	'Purchase';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';

		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}
 }

	