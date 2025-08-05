<?php namespace App\Models;
use CodeIgniter\Model;


class ReminderCompanyModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'ReminderCompany';

		$this->primaryKey		=	'Id';

		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}

 }

	