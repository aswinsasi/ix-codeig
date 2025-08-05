<?php namespace App\Models;
use CodeIgniter\Model;
 
class ReviewDetailModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'plc_company_reviews_details';
		$this->primaryKey		=	'ReviewDetailsId';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}
 }

	