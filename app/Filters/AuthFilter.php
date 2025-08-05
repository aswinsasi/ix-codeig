<?php namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('auth');
        $uri                =   service('uri');
        $seg1               =   $uri->getSegment(1);

        if($seg1  == 'admin') // Managing admin session 
        {
            $isLoggedIn         =   IsAdminLoggedIn();
            $redirect           =   'admin/';
            $segment            =   $uri->getSegment(2);     

            $excludeAutharray   =   array('','thankyou','logout','approve','query','clientquerysubmit','notusingfenero','notusingfeneroservice','notusingfeneroservicecancel','mailqueue','approvebyclient','approvedSuccess','Cronejob','twofactorVerify'); 

        }
        else
        {
            if(session()->get('itax_adminUserID')){
            //this is for admin side bookkeeping file uploading as it routes to the non-admin controllers
                $isLoggedIn         =   true;
            }else{
                $isLoggedIn         =   IsUserLoggedIn();    
            }    
            
            $redirect           =   '';
            $segment            =   $uri->getSegment(1);
             $excludeAutharray   =   array('login','thankyou','logout','goto','forgotpassword','resetpassword','Cookie_Policy','approve','query','clientquerysubmit','checklist','notusingfenero','notusingfeneroservice','notusingfeneroservicecancel','approvebyclient','approvedSuccess');
        }

        if( $isLoggedIn === true )
        {
            if($segment == '')
            {
                if($seg1  == 'admin') 
                   $redirect .= 'dashboard';
                else
                    $redirect .= 'home';
                
                return redirect()->to(base_url($redirect));
            }        
        }
        else 
        {  
            if( !in_array($segment, $excludeAutharray) )
            {                                    
                if($seg1  == 'admin') 
                    $redirect   = 'admin';
                else
                    $redirect   = 'admin';
                return redirect()->to(base_url($redirect));
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        
    }
}