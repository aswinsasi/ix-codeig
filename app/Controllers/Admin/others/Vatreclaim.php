<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;

class Vatreclaim extends \App\Controllers\BaseController
{
	protected $dbModel;
	
	public function __construct()
	{
		$this->dbModel = new \App\Models\VATReclaimModel();
    }
}