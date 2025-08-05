<?php namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class Holiday extends BaseController
{
	protected $dbModel;

	public function __construct()
	{
		$this->dbModel = new \App\Models\HolidayModel();
	}

	public function index()
	{
		helper('form');
		$data['pageTitle'] 		= lang('General.title.user.titlePayroll.index');
		$data['mainContent']	=	'admin/settings/holidays/summary';
		return view('admin/layout/layout',$data);
		
	}
}