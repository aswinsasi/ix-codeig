<?php namespace App\Models;
use CodeIgniter\Model;
 
class BenefitInKindModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'plc_bik';
		
		$col_prefix				= 	'Bik';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';

		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}

}