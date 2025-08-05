<?php namespace App\Models;
use CodeIgniter\Model;
 
class LogsModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'logs';
		$col_prefix				= 	'';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
	}
	
}

	