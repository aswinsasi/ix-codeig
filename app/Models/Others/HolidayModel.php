<?php namespace App\Models;
use CodeIgniter\Model;
 
class HolidayModel extends BaseModel
{
  
	public function __construct()
	{
		$this->table			=	'holidaylist';
		$this->primaryKey		=	'Id';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}
}