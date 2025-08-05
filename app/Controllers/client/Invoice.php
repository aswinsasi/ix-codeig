<?php namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * Invoice
 */
class Invoice extends BaseController
{
    protected $dbModel;
    protected $companyId;
	
	public function __construct()
	{
        $this->dbModel      =   new \App\Models\InvoiceModel();
        $this->companyId    =   session()->get('plc_CompanyId_FK');
    }

    public function index()
    {
        helper('form');
	    // $data['mainContent']	=	'contact/index';
        // $data['pageTitle'] 		= 	lang('Titles.titleDashboard.index');  

        // return view('layout/layout',$data);

        //$result = $this->dbModel->fetchAll();
        print_r('expression');die();
        $result = $this->dbModel->fetchPaginated();
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }

    public function create()
    {
        return parent::createBookKeepingItem("Invoice");
    }
   
    // enable this function to rename/delete the s3 file. However its better to write a cleanup routine that will do this recursively for all deleted items in db.
    // public function delete($id = null)
    // {
    //     $fileKey = $this->dbModel->select('InvoiceFile')->getWhere(['InvoiceId' => $id])->getRow()->InvoiceFile;
        
    //     $result = $this->dbModel->delete($id);
    //     if($result->status == 1 && !empty($fileKey))
    //     {
    //         $s3=new \App\Libraries\S3();
    //         $s3->deleteFile($fileKey);
    //     }
	// 	return json_encode($result, JSON_PRETTY_PRINT);       
	// }
}