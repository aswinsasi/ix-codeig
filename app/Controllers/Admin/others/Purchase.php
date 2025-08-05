<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;

class Purchase extends \App\Controllers\BaseController
{
	protected $dbModel;
	
	public function __construct()
	{
		$this->dbModel = new \App\Models\PurchaseModel();
    }
}