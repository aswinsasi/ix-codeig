<?php namespace App\Models;
use CodeIgniter\Model;
 
class DmsrepositoryModel extends BaseModel
{
	protected $col_prefix;
	public function __construct()
	{
		$this->table			=	'dmsrepository';

		$col_prefix				= 	'';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$this->primaryKey;//as this is the company table;
		
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}

 }

	