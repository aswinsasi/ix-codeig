<?php namespace App\Models;
use CodeIgniter\Model;
 
class VATReclaimModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'plc_vat_reclaims';
		$col_prefix				= 	'VatReclaim';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}
 }

	