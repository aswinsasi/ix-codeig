<?php namespace App\Models;
use CodeIgniter\Model;

class PracticeModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'itax_practice_clients';
		
		$col_prefix 			= 	'';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}

	/**
	 * delete
	 *
	 * @param  mixed $id
	 * @param  mixed $purge
	 * @return void
	 */
	
	
 }

	