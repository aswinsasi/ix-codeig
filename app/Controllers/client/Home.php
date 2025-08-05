<?php namespace App\Controllers;

class Home extends BaseController
{
	
	public function index()
	{
		helper('form');
		helper('view');
		$data['mainContent']	=	'dashboard/index';
		$data['pageTitle'] 		= 	lang('General.title.user.titleDashboard.index');  
		$data['pageHeading'] 	= 	'Home';  
		/*$enforcer = \Config\Services::enforcer();

		$enforcer->addPolicy('technicial', 'invoice','view');
		$enforcer->addPolicy('technicial', 'invoice','edit');
		$enforcer->addPolicy('technicial', 'invoice','delete');

		$enforcer->addRoleForUser(12, 'technicial');

		if ($enforcer->hasRoleForUser(12, 'technicial')) {
			echo 'permit eve to edit articles <br>';
		} else {
			echo 'deny the request, show an error <br>';
		}

		$roles	=	$enforcer->getAllRoles();
		echo '<pre>';
		print_r($roles); 

		echo '<br> Policy :';
		print_r($enforcer->getPolicy());*/



		return view('layout/layout',$data);
	}

	public function cookie(){
		return view('cookie');
	}


}
