<?php namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * BookKeeping
 */
class Review extends BaseController
{
    protected $dbModel;
    protected $companyId;
	
	public function __construct()
	{
        $this->dbModel      =   new \App\Models\ReviewModel();
        $this->companyId    =   session()->get('plc_CompanyId_FK');
    }

    public function index()
    {
        helper('form');
        helper('view_helper');
        $data['pageHeading']     =     'Review Letters';
        $data['pageTitle'] 		= 	lang('General.title.admin.titleReview.index'); 
		$data['mainContent']	=	'review/summary';
		return view('layout/layout',$data);

    }
     public function paginate()
    { 
        $request                            =   \Config\Services::request();
        $meta                               =    $request->getPost();
        $query                              =    array('ReviewQualityStatus' => 1, 'ReviewCustomerStatus' => 1, 'ReviewCompanyId_FK' => $this->companyId);
        if(isset($meta['query']) && is_array($meta['query'])){
            $meta['query']                  =   array_merge($meta['query'],$query);
        }else{
            $meta['query']                  =   $query;
        }
        $result = $this->dbModel->fetchPaginated($fields=NULL, $status = 1, $joins= NULL,$meta );
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }
}