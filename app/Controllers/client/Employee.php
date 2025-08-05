<?php namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * Employee
 */
class Employee extends BaseController
{
	protected $dbModel;
	
	public function __construct()
	{
		$this->dbModel = new \App\Models\EmployeeModel();
    }
}