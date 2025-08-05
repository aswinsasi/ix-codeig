<?php

return [	
	'title'	=> [
		'user' => [
			'titleLogin'      	=> 	[
				'index'		=> 	SITE_NAME.'Login', 
				'thankyou'	=>	SITE_NAME.'Thank You for using PLC',
				'forgotpassword'	=>	SITE_NAME.'Forgot Password',
				'changepassword'	=>	SITE_NAME.'Change Password'
			],
			'titleDashboard'	=>  [
				'index' 	=> 	SITE_NAME.'Home',
				'verification' => SITE_NAME.'Two Factor Authentication',
			],
			'titlePayroll'	=>  [
				'index' 	=> 	SITE_NAME.'Payroll',
				'show' 		=> 	SITE_NAME.'Payroll Details',
			],

			'titleBik'	=>  [
				'index' 	=> 	SITE_NAME.'Benefit in Kind',
				'show' 		=> 	SITE_NAME.'Benefit in Kind Details',
				'add'		=>	SITE_NAME.'Add Benefit in Kind',
			],
			'titleRecurringPayroll' => [
				'index' 	=> 	SITE_NAME.'Recurring Payroll',
				'show' 		=> 	SITE_NAME.'Recurring Payroll Details',

			],
			'titleCompany'		=>  [
				'index' 	=> 	SITE_NAME.'Company',
			],
			'titleReport'		=>  [
				'index' 	=> 	SITE_NAME.'Report',
			],
			'titleExpense'		=>  [
				'index' 	=> 	SITE_NAME.'Expense Claims',
			],
		],
		'admin'	=>	[
			'titleLogin'      	=> 	[
				'index'		=> 	SITE_NAME.'Login', 
				'thankyou'	=>	SITE_NAME.'Thank You for using PLC'
			],
			'titleDashboard'	=>  [
				'index' 	=> 	SITE_NAME.'Dashboard',
			],
			'titleCompany'		=>  [
				'index' 	=> 	SITE_NAME.'Company',
				'create'	=>	SITE_NAME.'Add Company',
			],
			'titlePractice'		=>  [
				'index' 	=> 	SITE_NAME.'Practice Client',
			],
			
			'titleworkflow'		=>  [
				'index' 	=> 	SITE_NAME.'Workflow',
				'show' 		=> 	SITE_NAME.'Workflow',
			],
			'titleUser'		=> 	[
				'index' 	=> 	SITE_NAME.'User',
			],
			'titleReview'		=> 	[
				'index' 		=> 	SITE_NAME.'Company Review',
				'Qualityreview'	=>	SITE_NAME.'Quality Review',
				'Customerreview'=>	SITE_NAME.'Customer Review',
			],
			'titleBulkEmail'		=>  [
				'index' 	=> 	SITE_NAME.'Bulk Email',
			],

		]
	],
	'menu'	=>	[
		'dashboard'	=>	[
			'dashboard'	=>	'Home',
		],
		'company'	=>	[
			'company'	=>	'Company',
			'summary'	=>	'Summary',
			'new'		=>	'New Company',
			'details'	=>	'Details',
			'accounts'	=>	'Accounts',
		],
		'user'	=>	[
			'user'		=>	'Client User',
			'summary'	=>	'Summary',
			'new'		=>	'New User'
		],
		'customer'	=>	[
			'customer'	=>	'Customers',
			'summary'	=>	'Summary',
			'new'		=>	'New Customer'
		],
		'payroll'	=>	[
			'payroll'	=>	'Payroll'
		],
		'bookkeeping'	=>	[
			'bookkeeping'	=>	'Bookkeeping'
		],
		'bik'	=>	[
			'bik'	=>	'Benefit in Kind'
		],
		'utility'	=>	[
			'utility'		=>	'Utility',
			'review'		=>	'Company Review',
			'letters'		=>	'Letters',
			'bulkReminder'	=>	'Bulk Reminder'

		],
		'settings'	=>	[
			'settings'	=>	'Settings',
			'holiday'	=>	'Holidays',

		],
		'expense'	=>	[
			'expense'	=>	'Expenses'
		],
		'vat'	=>	[
			'vatreturns'	=>	'VAT Returns',
		],
		'report'	=>	[
			'report'	=>	'Report',
			'payroll'	=>	'Payroll',
			'systemUsage' => 'System Usage'
		],
		'section'	=>	[
			'workflow'	=>	'Workflows',
		],
	],
	'button' => [
		'signBack'	=> 	'LOG BACK IN',
		'xls'		=> 	'Excel',
		'pdf'		=>	'PDF',
		'csv'		=>	'CSV',
		'export'	=>	'Export',
		'search'	=>	'Search',
		'create'	=>	'Create',
		'cancel'	=>	'Cancel',
		'save'		=>	'Save',
		'submit'	=>	'Submit',
		'save-submit'=>	'Save & Submit',
		'up'		=>	'Up',
		'signInGoogle'	=> 	'Sign in with Google',
		'signIn'	=> 	'LOGIN',
		'signInAgain'	=>	'Sign In Again',
		'next-step'	=>	'Next Step',
	    'update'    =>  'Update',  
	    'SUBMIT'	=> 'SUBMIT',
	    'BACK'		=> 'BACK',
	    'BACK-LOGIN' => 'BACK TO LOGIN',
	    'Verify'        =>   'Verify',
		
	],
	'labels' =>[
		'total'		=>	'Total',
		'search'	=>	'Search',
		'select'	=>	'Select',
	],
	'li'	=>	[
		'chooseoption'	=>	'Choose an option:',
	],
	'headings' =>[
		'dashboard-welcome' => 'Welcome to myFeneroitax.'
	],
	'system'  =>[
		'Deleted' => 'Record Deleted'
	]	

];
