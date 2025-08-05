<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;

/**
 * Cronejob
 */
class Cronejob extends \App\Controllers\BaseController
{
    protected $dbModel;
    
    public function __construct(){

        $this->dbModel      =   new \App\Models\CroneJobModel();
    }
    public function index (){
        echo 'hai';
    }
    public function ChecklistReminderMailCrone()
    {   
        $this->dbModel->ChecklistReminderMailCrone();
    } 
    public function ApproveReminderMailCrone()
    {   
        $this->dbModel->ApproveReminderMailCrone();
    } 

}   
