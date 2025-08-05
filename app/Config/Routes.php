<?php namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php'))
{
	require SYSTEMPATH . 'Config/Routes.php';
}

/**
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Admin/Auth::login');
$routes->setDefaultMethod('Admin/Auth::login');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/**
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Admin/Auth::login');
$routes->add('login/(.+)', 'Auth::login/$1');
$routes->match(['get', 'post'],'login', 'Auth::login');
$routes->add('forgotpassword', 'Auth::forgetPassword');
$routes->add('resetpassword/(:segment)/(:segment)', 'Auth::resetpassword/$1/$2');

$routes->add('approve/(:segment)/(:segment)', 'Admin/Workflow::approvebyclient');
$routes->add('approvedSuccess', 'Admin/Workflow::approvedSuccess');
$routes->add('query/(:segment)/(:segment)', 'Admin/Workflow::clientqueries');
$routes->add('checklist/(:segment)/(:segment)', 'Checklist::index/$1/$2');
$routes->add('clientquerysubmit', 'Admin/Workflow::clientquerysubmit');
$routes->add('notusingfenero/(:segment)/(:segment)', 'Admin/Workflow::notusingfenero');
$routes->add('notusingfeneroservice/(:segment)/(:segment)', 'Admin/Workflow::notusingfeneroservice');
$routes->add('notusingfeneroservicecancel', 'Admin/Workflow::notusingfeneroservicecancel');


$collection = [];
$collection['logout']    	= 	'Auth::logout';
$collection['thankyou']		= 	'Auth::thankyou';
$routes->map($collection);

$routes->match(['get', 'post'],'admin', 'Admin/Auth::login');

/* route for downloading files */
$routes->add('getfile/(:segment)', 'Home::getfile/$1');
/* route for deleting files */
$routes->add('deletefile/(:segment)', 'Home::deletefile/$1');
$routes->add('goto/(:any)', 'Company::goto/$1/$2');
$routes->post('user/changePassword', 'User::changePassword');//change password button added
$routes->post('bikAdd', 'Benefitinkind::addBIK');

$routes->add('Cookie_Policy', 'Home::cookie');
$routes->add('DirectorPriceList', 'DirectorPriceList::index');



$routes->resource('company',['placeholder' => '(:num)','only' => ['index', 'show','create','update','delete','paginate']]);
$routes->resource('employee',['placeholder' => '(:num)','only' => ['index', 'show','create','update','delete','paginate']]);
$routes->resource('payrun',['placeholder' => '(:any)','only' => ['index', 'show','create','update','delete','paginate']]);
$routes->resource('benefitinkind',['placeholder' => '(:any)','only' => ['index', 'show','create','update','delete','paginate']]);
$routes->resource('payroll',['placeholder' => '(:any)','only' => ['index', 'show','create','update','delete','paginate']]);
$routes->resource('bookkeeping',['placeholder' => '(:any)','only' => ['index', 'show','create','update','delete','paginate']]);
$routes->resource('expenseclaims',['placeholder' => '(:any)','only' => ['index', 'show','create','update','delete','paginate']]);
$routes->resource('review',['placeholder' => '(:any)','only' => ['index', 'show','create','update','delete','paginate']]);
$routes->resource('invoice',['placeholder' => '(:num)','only' => ['index', 'show','create','update','delete','paginate']]);
$routes->resource('purchase',['placeholder' => '(:num)','only' => ['index', 'show','create','update','delete','paginate']]);
$routes->resource('expense',['placeholder' => '(:num)','only' => ['index', 'show','create','update','delete','paginate']]);
$routes->resource('bankstatement',['placeholder' => '(:num)','only' => ['index', 'show','create','update','delete','paginate']]);
$routes->resource('ccstatement',['placeholder' => '(:num)','only' => ['index', 'show','create','update','delete','paginate']]);
$routes->resource('vatreclaim',['placeholder' => '(:num)','only' => ['index', 'show','create','update','delete','paginate']]);	
$routes->resource('recurringpayroll',['placeholder' => '(:any)','only' => ['index', 'show','create','update','delete','paginate']]);

$routes->group('admin',['namespace' => 'App\Controllers\Admin'],function($routes)
{
	$routes->get('logout', 'Auth::logout');
	$routes->get('dashboard', 'Dashboard::index');
    $routes->post('dashboard', 'Dashboard::index');
	$routes->get('thankyou', 'Auth::thankyou');
	$routes->resource('practice',['placeholder' => '(:any)','only' => ['index', 'show','create','update','delete','paginate']]);
    $routes->get('workflow/getFileURL/(:any)', 'Workflow::getFileURL/$1');    
    $routes->get('workflow/GetList/(:any)/(:any)', 'Workflow::GetList/$1/$2'); 
    $routes->get('workflow/getClientDetails/(:any)/(:any)', 'Workflow::getClientDetails/$1/$2');   
    $routes->get('workflow/showClient/(:any)', 'Workflow::showClient/$1');  
    $routes->post('workflow/deleteDoc/(:any)', 'Workflow::deleteDoc/$1');
    $routes->post('workflow/updateStatus/(:any)', 'Workflow::updateStatus/$1');
    $routes->resource('workflow',['placeholder' => '(:any)','only' => ['index', 'show','create','update','delete','paginate']]);
    $routes->resource('bulkemail',['placeholder' => '(:any)','only' => ['index', 'show','create','update','delete','paginate']]);

    $routes->resource('bulkemail',['placeholder' => '(:any)','only' => ['index', 'show','create','update','delete','paginate']]);
    $routes->resource('EmailQueue',['placeholder' => '(:any)','only' => ['index', 'show','create','update','delete','paginate']]);
    $routes->get('Reports/management', 'Reports::management');
    $routes->resource('Reports',['placeholder' => '(:any)','only' => ['index', 'show','create','update','delete','paginate']]);
    $routes->get('Cronejob/ChecklistReminderMailCrone', 'Cronejob::ChecklistReminderMailCrone');
    $routes->get('Cronejob/ApproveReminderMailCrone', 'Cronejob::ApproveReminderMailCrone');
    $routes->resource('Cronejob',['placeholder' => '(:any)','only' => ['index', 'show','create','update','delete','paginate']]);
	 $routes->add('twofactorVerify', 'Auth::twofactorVerify');
     $routes->post('auth/twoFactor', 'Auth::twoFactor');
});

/**
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php'))
{
	require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
