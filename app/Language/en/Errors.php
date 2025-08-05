<?php

return [
    'general'  =>  [
        'Error'                 =>  'Oops! Something went wrong',
        'CatchException'        =>  'Something went wrong', 
        'FileTooBig'            =>  'Filesize above limit',
    ],
    'form'    =>   [
        'EmailMissing'          =>  'You must submit an email address',
        'URLMissing'            =>  'You must submit a URL',
        'UsernameMissing'       =>  'You must submit a username',
    ],
    'login'    =>  [
        'AccountBlocked'        =>  'Your account has been blocked! Please contact administrator to unblock account',
        'Forbidden'             =>  'This username is not recognised. Please try again with the correct username or contact itaxsupport@fenero.ie for help.',
        'PasswordIncorrect'     =>  'The password you entered is incorrect. If you forgot your password, please use the “Forgot Password?” link below.',
        'EmailNotExist'         =>  'This username is not recognised. Please try again with the correct username or contact itaxsupport@fenero.ie for help.',
        'Deactivated'           =>  'Your account has been deactivated. Please contact IT@Fenero.in for further assistance.',
        'AccessDenied'           =>  'You don\'t have access to this system. Please contact IT@Fenero.in for further assistance.'        
    ],    
    'database'       =>  [
        'Error'                 =>  'Oops! Something went wrong',
        'AuditParamMissing'     =>  'Parameters are Missing. Please try again',  
        'AuditUpdateFailed'     =>  'Failed Updating the information.. Please try again..',
        'IdMissing'             =>  'Please provide valid Id',
        'DataMissing'           =>  'Please provide valid data',
        'NotFound'              =>  'Requested resource not found',
        'NoUpdate'              =>  'Nothing to Update',
        'NoCreate'              =>  'Cannot Create',
        'Created'		        =>	'Record Created',
		'Updated'		        =>	'Record Updated',
		'Deleted'		        =>	'Record Deleted',
        'CantDelete'	        =>	'Record cannot be Deleted',
        'CantUpdate'	        =>	'Record cannot be Updated',
        'Success'               =>  'Success',
        'UnAuthorised'          =>  'Unauthorised',
    ],
    'api'      =>  [
        'AuthenticationError'   =>  'Please correct your Authentication Tokens',
        'Forbidden'             =>  'Your account does not have access to CRM Solution! Please contact administrator',        
    ],    
];
