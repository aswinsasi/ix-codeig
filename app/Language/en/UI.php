<?php

return [	
	'login'	=> [
		'plc'		=>	'PLC',
		'portal'	=>	'Portal',
	],
	'thankyou' => [
		'thankyou'	=> "All done, you're logged out"
	],
	'labels' =>[

	],
	'company'	=>	[
		'label'		=>	[
			'company'		=>	'Company',
			'txtedit'		=>	'Please contact us to update your company details.',
			'supportemail'	=>	'Request',
			'txtyearend'	=>	'Under Section 288, Companies Act 2014, the Financial Statements attached to a company’s first full annual return (ie with Financial Statements) must cover the period from incorporation and must not be for a period longer than 18 months',
			'directors'		=>	'Directors',
			'members'		=>	'Register of Members',
			'employees'		=>	'Register of Employees',	
			'users'			=>	'Users',
			'addcompany'	=>  'Create Company'	
		],
		'button'		=>	[
			'create'		=>	'Create Company',
		],
	],
	'user'	=>	[
		'label'		=>	[
			'createuser'		=>	'Create User',
			'changePassword'	=>   'Change Password',
			'changeEmailRequest'=>   'Email Change Request'
			
		]
	],
	'employee' 		=>	[
		'label'		=>	[
			
		],
		'button' =>	[
			'createNew' =>	'Add Employee'
		],
		'forms'	=>	[
			'firstName'			=>	[
				'label'			=>	'First Name',
				'placeholder'	=>	'First Name'
			],
			'lastName'			=>	[
				'label'			=>	'Last Name',
				'placeholder'	=>	'Last Name'
			],
			'nationality'			=>	[
				'label'			=>	'Nationality',
				'placeholder'	=>	'Nationality'
			],
			'address1'			=>	[
				'label'			=>	'Address 1',
				'placeholder'	=>	'Address 1'
			],
			'address2'			=>	[
				'label'			=>	'Address 2',
				'placeholder'	=>	'Address 2'
			],
			'city'			=>	[
				'label'			=>	'City',
				'placeholder'	=>	'City'
			],
			'email'			=>	[
				'label'			=>	'Email',
				'placeholder'	=>	'Email'
			],
			'pps'			=>	[
				'label'			=>	'PPS Number',
				'placeholder'	=>	'PPS Number'
			],
			'IsDirector'			=>	[
				'label'			=>	'Is Director',
				'placeholder'	=>	'Is Director'
			],
			'date-appointed'			=>	[
				'label'			=>	'Date Appointed',
				'placeholder'	=>	'Date Appointed'
			],
			'date-resigned'			=>	[
				'label'			=>	'Date Resigned',
				'placeholder'	=>	'Date Resigned'
			],
			'isShareHolder'			=>	[
				'label'			=>	'Is ShareHolder',
				'placeholder'	=>	'Is ShareHolder'
			],
			'Number-of-shares'			=>	[
				'label'			=>	'Number of shares',
				'placeholder'	=>	'Number of shares'
			],
			'Share-Percent'			=>	[
				'label'			=>	'Share Percent',
				'placeholder'	=>	'Share Percent'
			],
			'date-shares-allocated'			=>	[
				'label'			=>	'Date Shares Allocated',
				'placeholder'	=>	'Date Shares Allocate'
			],
			'date-shares-removed'			=>	[
				'label'			=>	'Date Shares Removed',
				'placeholder'	=>	'Date Shares Removed'
			],
			'isEmployee'			=>	[
				'label'			=>	'Is Employee',
				'placeholder'	=>	'Is Employee'
			],
			'start-date'			=>	[
				'label'			=>	'Start Date',
				'placeholder'	=>	'Start Date'
			],
			'finish-date'			=>	[
				'label'			=>	'Finish Date',
				'placeholder'	=>	'Finish Date'
			],
		]
	],
	'bookkeeping'	=>	[
		'label'	=>	[
			'summary'			=>	'Bookkeeping Summary',
			'summary1'			=>	'BOOKKEEPING SUMMARY',
			'pSummary'			=>	'Historical Bookkeeping',
			'createBookKeeping' => 	'New Submission',
			'selectPeriod'		=>	'Select Period',
		],
		'button' =>	[
			'create' =>	'Create Submission',
			'summary' 	=>	'Bookkeeping Summary',
			'createMobile' => 'CREATE SUBMISSION',
		],
		'error'	=>	[
			'inProgress' => 'BookKeeping has already being processed',
			'exists'		=>	'Bookkeeping already exists for this period',
		],
		'forms'	=>	[
			'company'		=>	[
				'label'			=>	'Company',
				'placeholder'	=>	'Company'
			],
		],
	],
	'payroll'	=>	[
		'label'	=>	[
			'mobilesummary'	=>	'PAYROLL SUMMARY',
			'summary'		=>	'Payroll Summary',
			'uSummary'		=>	'Unprocessed Payroll',
			'pSummary'		=>	'Historical Payroll',
			'details'		=>	'Payroll Details',
			'createPayroll' => 	'Payroll Request',
			'selectPeriod'	=>	'Select Period',
			'nilpaymessage' =>	'Forbidden : This item is marked as NIL Payroll. ',
			'employeename'	=>	'Employee Name',
			'pps'			=>	'PPS Number',
			'payroll'		=>	'Payroll Date',
			'gross'			=>	'Gross Salary (€)',
			'net'			=>	'Net Salary (€)',
			'prsier'		=>	'PRSA Employer Pension Contribution (€)',
			'prsiee'		=>	'PRSA Employee Pension Contribution (€)',
			'payslip'		=>	'Payslip',
			'nil'			=>	'Nil Pay',
			'selectPeriod'	=>	'Select Period',
			'period'		=>	'Period',
			'bik'			=>	'BIK',
			'recurring'		=>	'Recurring Payroll Summary'			
		],
		'button' =>	[
			'create' 		=>	'Create Submission',
			'summary' 		=>	'Payroll Summary',
			'paysummary'	=>	'Download full Payroll Report',
			'upaysummary'	=>	'Upload Summary',
			'processed'		=>	'Mark as Processed',
			'in-progress' 	=> 	'Mark as In Progress',
			'submitted' 	=> 	'Mark as Submitted',
			'pending' 		=> 	'Mark as Pending',
			'draft'			=>	'Mark as Draft',
			'approved'		=>	'Mark as Approved'
		],
		'forms'	=>	[
			'company'		=>	[
				'label'			=>	'Company',
				'placeholder'	=>	'Company'
			],
			'payrollDate'		=>	[
				'label'			=>	'Please set a date for your Payroll payment',
				'placeholder'	=>	'Payroll Date'
			],
		],
		'error'	=>	[
			'alreadyProcessed' 	=> 	'Payroll has already been processed',
			'payrolitemexist'	=>	'Payroll line item exists. Please delete the payrun and try again',
			'payrunexist'		=>	'A record already exists for selected period'
		]
	],
    'bik'	=>	[
		'button'	=>	[
			'benefitAdd'		=>	'+ Add Benefit in Kind',
			'summary'			=>	'Benefit in Kind Summary'

		],
		'label'	=>	[
			'details'			=>	'Benefit in Kind Details',
			'add'				=>	'Add Benefit in Kind',
			'summary'			=>	'Benefit in Kind Summary'

		],
	], 
	'report'	=>	[
		'label'		=>	[
			'summary'			=>	'Report'

		],
	],
	'review'	=>	[
		'label'	=>	[
			'summary'			=>	'Review Summary'

		],
	],
	'utility'	=>	[
		'label'	=>	[
			'reminderSummary'			=>	'Reminder Summary'

		],
	],
	'expense'		=>	[
		'button'		=>	[
			'create'				=>	'Add New Expense Claim',
			'cancel'				=>	'Cancel',
			'confirm'				=>	'Confirm Claim',
			'save'					=>	'Save as Draft',
			'add'					=>	'Add Receipt',

		],
		'label'			=>	[
			'summary'				=>	'Expense Claims Summary',
			'datepurchased'			=>	'DATE PURCHASED',
			'purchasedescription'	=>	'DESCRIPTION OF PURCHASE',
			'expensetype'			=>	'EXPENSE TYPE',
			'amount'				=>	'AMOUNT (INCL. VAT)',
			'reciept'				=>	'RECEIPT',
			'action'				=>	'ACTIONS',

		],
	],
];
