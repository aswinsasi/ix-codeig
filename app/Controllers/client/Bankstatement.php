<?php namespace App\Controllers;

use CodeIgniter\Controller;


class Bankstatement extends BaseController
{
    protected $dbModel;
    protected $companyId;
	
	public function __construct()
	{
        $this->dbModel      =   new \App\Models\BankStatementModel();
        $this->companyId    =   session()->get('plc_CompanyId_FK');
    }

    public function index()
    {
        helper('form');
	    // $data['mainContent']	=	'contact/index';
        // $data['pageTitle'] 		= 	lang('Titles.titleDashboard.index');  

        // return view('layout/layout',$data);

        //$result = $this->dbModel->fetchAll();
        $result = $this->dbModel->fetchPaginated();
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }

    public function show($id = null)
    {
        $result = $this->dbModel->fetch($id);
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }

    public function create()
    {
        return parent::createBookKeepingItem("BankStatement");
	}
    
}