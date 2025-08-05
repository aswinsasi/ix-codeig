<?php

//--------------------------------------------------------------------
// App Namespace
//--------------------------------------------------------------------
// This defines the default Namespace that is used throughout
// CodeIgniter to refer to the Application directory. Change
// this constant to change the namespace that all application
// classes should use.
//
// NOTE: changing this will require manually modifying the
// existing namespaces of App\* namespaced-classes.
//
defined('APP_NAMESPACE') || define('APP_NAMESPACE', 'App');

/*
|--------------------------------------------------------------------------
| Composer Path
|--------------------------------------------------------------------------
|
| The path that Composer's autoload file is expected to live. By default,
| the vendor folder is in the Root directory, but you can customize that here.
*/
defined('COMPOSER_PATH') || define('COMPOSER_PATH', ROOTPATH . 'vendor/autoload.php');

/*
|--------------------------------------------------------------------------
| Timing Constants
|--------------------------------------------------------------------------
|
| Provide simple ways to work with the myriad of PHP functions that
| require information to be in seconds.
*/
defined('SECOND') || define('SECOND', 1);
defined('MINUTE') || define('MINUTE', 60);
defined('HOUR')   || define('HOUR', 3600);
defined('DAY')    || define('DAY', 86400);
defined('WEEK')   || define('WEEK', 604800);
defined('MONTH')  || define('MONTH', 2592000);
defined('YEAR')   || define('YEAR', 31536000);
defined('DECADE') || define('DECADE', 315360000);

/*
|--------------------------------------------------------------------------
| Exit Status Codes
|--------------------------------------------------------------------------
|
| Used to indicate the conditions under which the script is exit()ing.
| While there is no universal standard for error codes, there are some
| broad conventions.  Three such conventions are mentioned below, for
| those who wish to make use of them.  The CodeIgniter defaults were
| chosen for the least overlap with these conventions, while still
| leaving room for others to be defined in future versions and user
| applications.
|
| The three main conventions used for determining exit status codes
| are as follows:
|
|    Standard C/C++ Library (stdlibc):
|       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
|       (This link also contains other GNU-specific conventions)
|    BSD sysexits.h:
|       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
|    Bash scripting:
|       http://tldp.org/LDP/abs/html/exitcodes.html
|
*/
defined('EXIT_SUCCESS')        || define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR')          || define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG')         || define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE')   || define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS')  || define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') || define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT')     || define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE')       || define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN')      || define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX')      || define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code

defined('SITE_NAME')	       || define('SITE_NAME', 'Fenero Itax | '); //Site Name
defined('FAILED_ATTEMPTS_MAX') || define('FAILED_ATTEMPTS_MAX', 5);

defined('DATE_FORMAT')         || define('DATE_FORMAT', 'd-m-Y');

$modelTableMap          =   [
    'StaffModel'        =>  ['users','Id'],
    'UserModel'         =>  ['plc_users','UserId']
];
defined('MODEL_TABLE_MAP')      || define('MODEL_TABLE_MAP', $modelTableMap);

/*
 To be used for statuses of Bookkeeping workflows and Payroll 
*/

$yesNo     =   [
    '1'    =>  'Yes',
    '0'    =>  'No'
];
defined('YES_NO')  || define('YES_NO', $yesNo);

$workStatus         =   [
    'pending'       =>  'My Draft',
    'in-progress'   =>  'Being Processed',
    'processed'     =>  'Processed',
    'submitted'     =>  'Submitted'
];
defined('WORK_STATUS')  || define('WORK_STATUS', $workStatus);

$workStatusBik      =   [
    'pending'       =>  'My Draft',
    'processed'     =>  'Approved',
];
defined('WORK_STATUS_BIK')  || define('WORK_STATUS_BIK', $workStatusBik);

$reviewstatus       =   [
    'To be completed'  =>  'To be completed',
    'Completed'        =>  'Completed',
   
];
defined('REVIEW_STATUS')  || define('REVIEW_STATUS', $reviewstatus);

$benefitStatus         =   [
    'Vehicle'       =>  'Company Vehicle',
    'Medical'       =>  'Medical Insurance',
    'Other'         =>  'Other'
];
defined('BENEFIT_STATUS')  || define('BENEFIT_STATUS', $benefitStatus);

defined('DEFAULT_WORK_STATUS')  || define('DEFAULT_WORK_STATUS', 'pending');

$statusColor        =   [    
    'Outstanding Fees'                      =>  'grey',
    'No Work Commenced'                     =>  'grey',
    'Checklist Outstanding'                 =>  'info',
    'Checklist Received'                    =>  'success',
    'Prep Tasks Completed'                  =>  'danger',
    'Ready for Review'                      =>  'primary',
            
    'Review Action Points'                  =>  'grey',
    'Sent to Client'                        =>  'success',
    'Approved by Client'                    =>  'danger',
    'Client Queries'                        =>  'primary',
            
    'Filed with Revenue'                    =>  'grey',
    'Post Filing Task Completed'            =>  'info',
    'Action reqd from Revenue assement'     =>  'success',
    'Invoicing complete'                    =>  'success',
    'Not Required File Return'              =>  'danger',
    'Outstanding Fees'                      =>  'danger',
    'Passed Review With Notes'              =>  'danger',
    'Passed Review Without Notes'           =>  'danger',
    'Passed No Review'                      =>  'danger',
    'Not Using Fenero Service'              =>  'danger',

];
defined('STATUS_COLOR')  || define('STATUS_COLOR', $statusColor);

$VATBasis         =   [
    ''              =>  '--Select--',
    'cash-receipts' =>  'Cash Receipts',
    'invoice'       =>  'Invoice'
];
defined('VAT_BASIS_OPTION')  || define('VAT_BASIS_OPTION', $VATBasis);

$VATFrequency         =   [
    ''              =>  '--Select--',
    'bi-monthly'    =>  'Bi-Monthly',
    '4-monthly'     =>  '4 Monthly',
    '6-monthly'     =>  '6 Monthly',
    'annual'        =>  'Annual',
];
defined('VAT_FREQUENCY_OPTION')  || define('VAT_FREQUENCY_OPTION', $VATFrequency);

$VATRegistration    =   [
    ''              =>  '--Select--',
    'domestic'      =>  'Domestic',
    'international' =>  'International',
];
defined('VAT_REG_OPTION')  || define('VAT_REG_OPTION', $VATRegistration);

$monthNames =   [
    ''   =>  '--Select Month--',
    1    =>  'January',
    2    =>  'February',
    3    =>  'March',
    4    =>  'April',
    5    =>  'May',
    6    =>  'June',
    7    =>  'July',
    8    =>  'August',
    9    =>  'September',
    10   =>  'October',
    11   =>  'November',
    12   =>  'December',
];
defined('MONTH_NAMES')  || define('MONTH_NAMES', $monthNames);

$carbon =   [
    ''   =>  '--Select--',
    'A'    =>  'A (0 to 120)',
    'B'    =>  'B (> 121 to 140)',    
    'C'    =>  'C (> 141 to 155)',    
    'D'    =>  'D (> 156 to 170)',    
    'E'    =>  'E (> 171 to 190)',    
    'F'    =>  'F (> 191 to 225)',    
    'G'    =>  'G (> 226)'        
];
defined('CARBON')  || define('CARBON', $carbon);
 
$days = [
    ''   =>  '--Select Day--',
    1    =>  '1',
    2    =>  '2',
    3    =>  '3',
    4    =>  '4',
    5    =>  '5',
    6    =>  '6',
    7    =>  '7',
    8    =>  '8',
    9    =>  '9',
    10   =>  '10',
    11   =>  '11',
    12   =>  '12',
    13   =>  '13',
    14   =>  '14',
    15   =>  '15',
    16   =>  '16',
    17   =>  '17',
    18   =>  '18',
    19   =>  '19',
    20   =>  '20',
    21   =>  '21',
    22   =>  '22',
    23   =>  '23',
    24   =>  '24',
    25   =>  '25',
    26   =>  '26',
    27   =>  '27',
    28   =>  '28',
    29   =>  '29',
    30   =>  '30',
    31   =>  '31'   
];

defined('DAYS')  || define('DAYS', $days);

$nameTitles =   [
    'dr'        =>  'Dr.',
    'mr'        =>  'Mr.',
    'mrs'       =>  'Mrs',
    'ms'        =>  'Miss',
    'prof'      =>  'Prof',
    'other'     =>  'Other',
];
defined('NAME_TITLES')  || define('NAME_TITLES', $nameTitles);

$supportCategories = [
    'general'       =>  'General', 
    'payroll'       =>  'Payroll', 
    'bookkeeping'   =>  'BookKeeping'
];
defined('SUPPORT_CATEGORIES')  || define('SUPPORT_CATEGORIES', $supportCategories);

$supportCompanyCategories = [
    'company'       =>  'Company', 
    'directors'     =>  'Directors', 
    'members'       =>  'Shareholders',
    'employees'     =>  'Employees'
];
defined('SUPPORT_COMPANY_CATEGORIES')  || define('SUPPORT_COMPANY_CATEGORIES', $supportCompanyCategories);
defined('SUPPORT_COMPANY_DEFAULT_CATEGORY')  || define('SUPPORT_COMPANY_DEFAULT_CATEGORY', 'company');

defined('BASE_URL')  || define('BASE_URL', isset($_SERVER['BASE_URL'])?$_SERVER['BASE_URL']:'');
defined('RDS_HOSTNAME')  || define('RDS_HOSTNAME', isset($_SERVER['RDS_HOSTNAME'])?$_SERVER['RDS_HOSTNAME']:'');
defined('RDS_USERNAME')  || define('RDS_USERNAME', isset($_SERVER['RDS_USERNAME'])?$_SERVER['RDS_USERNAME']:'');
defined('RDS_PASSWORD')  || define('RDS_PASSWORD', isset($_SERVER['RDS_PASSWORD'])?$_SERVER['RDS_PASSWORD']:'');
defined('RDS_DB_NAME')  || define('RDS_DB_NAME', isset($_SERVER['RDS_DB_NAME'])?$_SERVER['RDS_DB_NAME']:'');
defined('GOOGLE_CLIENT_ID')  || define('GOOGLE_CLIENT_ID', isset($_SERVER['GOOGLE_CLIENT_ID'])?$_SERVER['GOOGLE_CLIENT_ID']:'');
defined('GOOGLE_CLIENT_SECRET')  || define('GOOGLE_CLIENT_SECRET', isset($_SERVER['GOOGLE_CLIENT_SECRET'])?$_SERVER['GOOGLE_CLIENT_SECRET']:'');

defined('SUPPORT_EMAIL')  || define('SUPPORT_EMAIL', isset($_SERVER['SUPPORT_EMAIL'])?$_SERVER['SUPPORT_EMAIL']:'support@fenero.ie');

defined('PLC_SUPPORT_EMAIL')  || define('PLC_SUPPORT_EMAIL', isset($_SERVER['PLC_SUPPORT_EMAIL'])?$_SERVER['PLC_SUPPORT_EMAIL']:'plcsupport@fenero.ie');//- Contact form email should be sending to plcsupport@fenero.ie by vipin


defined('PLC_SENIOR_MANAGER')  || define('PLC_SENIOR_MANAGER', 58);
defined('PLC_ACCOUNT_MANAGER')  || define('PLC_ACCOUNT_MANAGER', 67);

defined('ARCHIVE_EMAIL_ID')  || define('ARCHIVE_EMAIL_ID', 'archive@fenero.ie');
$infoSmtp          =   array(    
    'username'     => $_SERVER['EMAIL_INFO'] ?? '',
    'password'     => $_SERVER['EMAIL_INFO_PASS'] ?? ''

);
defined('INFO_SMTP') OR define('INFO_SMTP',$infoSmtp);

defined('PSC_USERID') OR define('PSC_USERID',116);

defined('PORTAL_TYPE_ID_IN_LOGS_TABLE') OR define('PORTAL_TYPE_ID_IN_LOGS_TABLE',3);

$RecurringPaymentFreequency    =   [
    '0'     =>  'Indefinite',
    '2'     =>  '2 Months',
    '3'     =>  '3 Months',
    '4'     =>  '4 Months',
    '5'     =>  '5 Months',
    '6'     =>  '6 Months',
    '7'     =>  '7 Months',
    '8'     =>  '8 Months',
    '9'     =>  '9 Months',
    '10'    =>  '10 Months',
    '11'    =>  '11 Months',
    '12'    =>  '12 Months',
    
];
defined('RECURRING_PAYMENT_FREEQUENCY')  || define('RECURRING_PAYMENT_FREEQUENCY', $RecurringPaymentFreequency);


$companyStatus    =   [
    '1'     =>  'Actively Trading',
    '2'     =>  'Dormant',
    '3'     =>  'Applying for Strike-Off',
    '4'     =>  'Struck Off',
    '5'     =>  'Switched Provider',
];
defined('COMPANY_STATUS')  || define('COMPANY_STATUS', $companyStatus);

$testCompanies    =   [1,2,4];
defined('TEST_COMPANIES')  || define('TEST_COMPANIES', $testCompanies);

$date_parsing_excluded_fields = array('');
defined('DATE_PARSING_EXCLUDED_FIELDS') OR define('DATE_PARSING_EXCLUDED_FIELDS',serialize($date_parsing_excluded_fields));

defined('API_URI')  || define('API_URI','http://localhost/REPO/capisso/restapi/');
defined('APIKEY')  ||  define('APIKEY',"6C2AD0D825B2E8B5A79DD8D750549C85");

$expenseStatus         =   [

    'FULLY PAID'    =>  'PAID',
    'FINALIZED'     =>  'FINALIZED',
    'DRAFT'         =>  'DRAFT',
];
defined('EXPENSE_STATUS')  || define('EXPENSE_STATUS', $expenseStatus);

$expenseStatusColor        =   [ 
   
    'FULLY PAID'    =>  'success',
    'FINALIZED'     =>  'primary',
    'DRAFT'         =>  'grey',
];
defined('EXPENSE_STATUS_COLOR')  || define('EXPENSE_STATUS_COLOR', $expenseStatusColor);
//Income Tax contants
defined('ITAX_USERID') OR define('ITAX_USERID',140); //CHECK******
defined('ITAX_EMAIL_FROM') OR define('ITAX_EMAIL_FROM',$_SERVER['EMAIL_INCOME_TAX'] ?? '');//CHANGE******
defined('EMAIL_QUEUE_TABLE') || define('EMAIL_QUEUE_TABLE', 'itax_emailqueue');
defined('SMTP_TABLE') OR define('SMTP_TABLE','itax_emailsmtp');
defined('MAIL_QUEUE_HASH')   OR  define('MAIL_QUEUE_HASH','SALOE');
defined('MAIL_FETCH_LIMIT')  OR  define('MAIL_FETCH_LIMIT',35);

$email                              =   array(
    'backupemail'                   =>  'archive@fenero.ie',
    'adminemail'                    =>  'sinead@fenero.ie',  
    'umbrellacontractreminderemail' =>  'rajeesh@fenero.in',
    'failedNotification'            =>  'rajeesh@fenero.in',
    'tester3'                       =>  'rajeesh@fenero.in',
    'tester2'                       =>  'shilpitha.k@fenero.in',
    'tester1'                       =>  'rajeesh@fenero.in'
);
defined('EMAIL') OR define('EMAIL',serialize($email));

$mail             =   array(
    'fromemail'       =>  $_SERVER['EMAIL_INCOME_TAX'] ?? '', //CHANGE******
    'fromname'        =>  'Fenero Team',
    'welcomeemailsubject'   =>  'Info - Mail',
);
defined('MAIL') OR define('MAIL',serialize($mail));

defined('EMAIL_INCOME_TAX') OR define('EMAIL_INCOME_TAX', $_SERVER['EMAIL_INCOME_TAX'] ?? '');

defined('EMAIL_INCOME_TAX_PASS') OR define('EMAIL_INCOME_TAX_PASS', $_SERVER['EMAIL_INCOME_TAX_PASS'] ?? '');

defined('EMAIL_INFO') OR define('EMAIL_INFO', $_SERVER['EMAIL_INFO'] ?? '');

defined('EMAIL_INFO_PASS') OR define('EMAIL_INFO_PASS', $_SERVER['EMAIL_INFO_PASS'] ?? '');

defined('TWOFA_LaunchDate')  OR define('TWOFA_LaunchDate', '03-03-2025');








