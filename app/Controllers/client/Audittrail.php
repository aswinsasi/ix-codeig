<?php namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * AuditTrail
 */
class AuditTrail extends BaseController
{
	protected $dbModel;
	
	public function __construct()
	{
		$this->dbModel = new \App\Models\AuditTrailModel();
    }

    
}