<?php namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * BookKeeping
 */
class Bookkeeping extends BaseController
{
    protected $dbModel;
    protected $companyId;
	
	public function __construct()
	{
        $this->dbModel      =   new \App\Models\BookKeepingModel();
        $this->companyId    =   session()->get('plc_CompanyId_FK');
    }

    public function index()
    {
        helper('form');
        helper('view_helper');
        $data['pageHeading']     =     'BOOKKEEPING';
        $data['pageTitle'] 		= 	lang('General.title.admin.titleBook.index'); 
		$data['mainContent']	=	'bookkeeping/index';
		return view('layout/layout',$data);

    }

    public function show($id = null)
    {
        //decode
        if(!is_numeric($id))
            $id=base64_decode($id);
        $result = $this->dbModel->fetch($id);
        if($result->http_code == 404)
        {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        //return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        helper('form');
		helper('view');
		$data['pageHeading']     =     'BOOKKEEPING';
		$data['pageTitle'] 		= 	lang('General.title.admin.titleCompany.index'); 
		$data['mainContent']	=	'bookkeeping/show';
        $data['bookkeeping'] = $result->data;
       return view('layout/layout',$data);
    }

    public function create()
    {
        $formData                               =   $this->request->getPost();
        $formData['BookKeepingCompanyId_FK']    =   $this->companyId;
        $formData['BookKeepingStatus']          =   'pending'; 
        $data                                   =   $this->dbModel->select('COUNT(BookKeepingId) AS CNT')
                                                        ->where('BookKeepingCompanyId_FK',$this->companyId)
                                                        ->where('BookKeepingYear',$this->request->getPost('BookKeepingYear'))
                                                        ->where('BookKeepingMonth',$this->request->getPost('BookKeepingMonth'))
                                                        ->where('RecordStatus',1)
                                                        ->get()->getResult(); 
        if($data[0]->CNT)
            $result = array('status' => 0,'message' => lang('UI.bookkeeping.error.exists'), 'data' =>  '');  
        else
            $result = $this->dbModel->create($formData,1);
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }

    public function update($id = null, $requestData = '')
    {
        $requestData = $this->request->getRawInput();
        $status = $requestData['BookKeepingStatus'];
        if(!empty($status))
        {
           (new \App\Models\InvoiceModel())->set('InvoiceStatus',$status)->where('BookKeepingId_FK',$id)->update(); 
           (new \App\Models\PurchaseModel())->set('PurchaseStatus',$status)->where('BookKeepingId_FK',$id)->update(); 
           (new \App\Models\BankStatementModel())->set('BankStatementStatus',$status)->where('BookKeepingId_FK',$id)->update(); 
           (new \App\Models\CCStatementModel())->set('CCStatementStatus',$status)->where('BookKeepingId_FK',$id)->update(); 
           (new \App\Models\ExpenseModel())->set('ExpenseStatus',$status)->where('BookKeepingId_FK',$id)->update(); 
           (new \App\Models\VATReclaimModel())->set('VatReclaimStatus',$status)->where('BookKeepingId_FK',$id)->update(); 

        }
		return parent::update($id);
        
        
	}
    public function paginate()
    { 
        $request = \Config\Services::request();
        $meta = $request->getPost();
        $datatable = array_merge(array('pagination' => array(), 'sort' => array(), 'query' => array()), $meta);
//plc-77 Payroll & Bookkeeping summary search button is not working 
        $search = isset($datatable['query']['generalSearch']) && is_string($datatable['query']['generalSearch']) ? $datatable['query']['generalSearch'] : '';
        $search             =  strtolower($search);
        $searcharray        = explode(" ",$search);
        $show = $this->getsearch();
        $query = array();
        $sort = isset($meta['sort'])??'';
        if($sort == '' || $meta['sort']['field'] == 'BookKeepingPeriod'){
            $meta['sort']['field'] = 'BookKeepingYear,BookKeepingMonth';
            $meta['sort']['sort'] = ($sort == '')?'DESC':$meta['sort']['sort'];
        }else{
            if($meta['sort']['field'] == 'BookKeepingStatus'){
                $meta['sort']['field'] = "FIELD(BookKeepingStatus,'in-progress','processed','pending','submitted') ".$meta['sort']['sort'];
                $meta['sort']['sort'] = "SPECIAL";
            }
        }
        foreach ($searcharray as $key => $value) {
          
            if (in_array($value,$show['out'])){

                $month   = $show['out1'][$value];
                $query1  = array('BookKeepingMonth' => $month);
                $query   = array_merge($query,$query1);

                $search = str_replace($value,"", $search);
            }
            else if (preg_match("/^(?=(?:.*[0-9]){4})\\w+$/m",$value)){

                $query1  = array('BookKeepingYear' => $value);
                $query   = array_merge($query,$query1);
                $search = str_replace($value,"", $search);
            }
     
          }

        if(isset($meta['query']) && is_array($meta['query'])){
            $meta['query'] =  array_merge($meta['query'],$query);
            $meta['query']['generalSearch'] = ($search == ' ')?'':$search;
        }else{
            $meta['query'] =  $query;
        }
        // print_r($meta['query']);
        // die();
            
        $result = $this->dbModel->fetchPaginated($fields=NULL, $status = 1, $joins= NULL,$meta );
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);     
    
    }//plc-77 Payroll & Bookkeeping summary search button is not working 
     public function getsearch()
    {
     foreach (MONTH_NAMES as $key => $string) {
          if($string == '--Select Month--'){
              $key = null;

          }else{ 
            $string             =       strtolower($string);
            $balance            =        substr($string,3);
            $length             =       strlen($balance);
            
            $base               =    substr($string,0,3);

            $out[]              =    $base;
            $out1[$base]        =     $key;
            for ($i = 0; $i < $length;$i++) {

                $base            =    $base.$balance[$i];
                $out[]           =     $base;
                $out1[$base]     =     $key;
            }           
            }
        }        
       return array('out' => $out,'out1'=>$out1);
     }
}