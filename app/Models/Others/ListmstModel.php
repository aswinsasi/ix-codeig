<?php namespace App\Models;
use CodeIgniter\Model;
 
class ListmstModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'listmst';
		$col_prefix				= 	'';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
	}
	
}

	