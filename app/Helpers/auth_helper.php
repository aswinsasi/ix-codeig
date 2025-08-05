<?php

if ( ! function_exists('IsUserLoggedIn'))
{    
    /**
     * sqlToDate
     * @return string
     */
    function IsUserLoggedIn()
    {
        if(session()->get('itax_isLoggedInCheck') && session()->get('itax_userID'))
            return true;
        else
            return false;
    }   
}

if ( ! function_exists('IsAdminLoggedIn'))
{    
    /**
     * sqlToDate
     * @return string
     */
    function IsAdminLoggedIn()
    {
        if(session()->get('itax_isAdminLoggedInCheck') && session()->get('itax_adminUserID'))
            return true;
        else
            return false;
    }   
}

?>