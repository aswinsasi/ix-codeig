<?php namespace App\Models;
use CodeIgniter\Model;
 
class RoleModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'users_roles';
		$col_prefix				= 	'';
		$this->primaryKey		=	$col_prefix.'id';
		$this->UserKey			=	$col_prefix.'UserId';
		$this->RoleKey			=	$col_prefix.'RoleId';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}
 }

	