<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;

class Ccstatement extends \App\Controllers\BaseController
{
	protected $dbModel;
	
	public function __construct()
	{
		$this->dbModel = new \App\Models\CCStatementModel();
    }
}