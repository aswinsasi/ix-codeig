<?php namespace App\Models;
use CodeIgniter\Model;


class temp_compModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'temp_comp';
		
		$this->primaryKey		=	'Id';

		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}

 }

	