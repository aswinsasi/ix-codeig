<?php namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * Company
 */
class Expenseclaims extends BaseController
{
    protected $dbModel;
    protected $companyId;
	
	public function __construct()
	{
        $this->dbModel          =   new \App\Models\ExpenseClaimsModel();
        $this->companyId        =   session()->get('plc_CompanyId_FK');
        $this->capissoCompanyId =   session()->get('plc_CapissoCompanyId_FK');
    }

    public function index()
    {

        helper('form');
		helper('view');
		$data['pageTitle'] 		= 	lang('General.title.user.titleExpense.index'); 
        $data['pageHeading']    =   'Expense Claims'; 
		$data['mainContent']	=	'expense/summary';
        return view('layout/layout',$data);
    }    
    public function show($id = null){
        
        helper('form');
        helper('view');
        $data['pageTitle']      =   lang('General.title.user.titleExpense.index'); 
        $data['pageHeading']    =   'Expense Claims'; 
        $data['mainContent']    =   'expense/add';

        if($id != 'show' && !is_numeric($id)){

            $id                 =   base64_decode($id);
        }else{

            $id                 =   '';
        }
        $expenseData            =   $this->dbModel->APICall("getsingleexpense/company/".$this->capissoCompanyId."/id/".$id);
        $data['Expensedata']    =   $expenseData->data;
        return view('layout/layout',$data);

        
    }

    public function delete($id = null){
        $params                 =   array(
                                        'COMPANYID'     =>  $this->capissoCompanyId,
                                        'EXPENSEID'            =>  $id,           
                                    );
        $expenseDelete         =   $this->dbModel->APICall("deleteexpense",'post',$params);
       
        return json_encode($expenseDelete, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 
     }

    public function fetchAllExpense(){

        $params                 =   array(
                                        'COMPANYID'     =>  $this->capissoCompanyId,            
                                    );
        $params                 =   $this->dbModel->setParams($params);
        $expenses               =   $this->dbModel->APICall("getexpense",'post',$params);
        $data                   =   $expenses->data->Expense;
        $result                 =   $this->dbModel->makePaginate($data);
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);     

    }

    
    public function create(){

        $formData                   =   $this->request->getPost();
        $files                      =   $_FILES['files'];
        $fileName                   =   $files['name'][0];
        $tempName                   =   $files['tmp_name'][0];
        $type                       =   $files['type'][0];
        $fileData                   =   new \CURLFile($tempName, $type, $fileName);

        $params                     =   array(
                                              'fileData'        =>  $fileData,
                                              'COMPANYID'       =>  $this->capissoCompanyId,
                                              'EXPENSE_ID'      =>  $formData['ExpenseId'],
                                              'EXPENSE_LINE_ID' =>  $formData['ExpenseLineId'],
                                              'CATEGORY'        =>  48,
                                              'RECEIPT_DATE'    =>  date('Y-m-d'),
                                              'DESCRIPTION'     =>  $formData['Description']
                                        );

        $query                      =   $this->dbModel->APICall('expenseUpload', 'post', $params);
        return json_encode($query, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);     
    }

    public function createExpense(){

        $formData           =   $this->request->getPost();
        // echo "<pre>";
        // print_r($formData);die();
        $deletedIds = '';
        foreach($formData['HIDDEN_ITEM_ID'] as $itemId){

            if(in_array($itemId,$formData['ITEM_ID'])){

                continue;
            }else{

                if($deletedIds == ''){

                    $deletedIds   = $itemId;
                }else{

                    $deletedIds   .=    ','.$itemId;  
                }
            }
        }  
        $params             =   array(

            'COMPANYID'                 =>  $this->capissoCompanyId,
            'EXPENSEID'                 =>  $formData['EXPENSE_ID'],
            'CUSTOMER_ID'               =>  $formData['EMPLOYEE'],
            'EXPENSE_DATE'              =>  $formData['EXPENSE_DATE'],
            'LINE_ITEM_ID'              =>  json_encode($formData['ITEM_ID']),
            'EXPENSE_TYPE_ID'           =>  json_encode($formData['EXPENSE_TYPE']),   
            'TRANS_DATE'                =>  json_encode($formData['PURCHASE_DATE']),
            'NOTES'                     =>  json_encode($formData['PURCHASE_DESCRIPTION']),
            'AMOUNT'                    =>  json_encode($formData['AMOUNT']),
            'FINALISE'                  =>  $formData['FINALIZE'],
            'DELETED_IDS'               =>  $deletedIds,

        );

        $expenses                       =   $this->dbModel->APICall("addexpense",'post',$params);
        // print_r($expenses);die();
         if($expenses->status == 1){
            
            session()->setFlashdata('success',$formData['FINALIZE']);
            return redirect()->to(base_url('expenseclaims'));

        }
      
    }

    public function getExpenseDocuments(){

        $requestData             =   $this->request->getRawInput();
        $documentData            =   $this->dbModel->APICall("getExpDocuments/COMPANYID/".$this->capissoCompanyId."/EXPENSEID/".$requestData['expenseId']."/LINE_ITEM_ID/".$requestData['expenseLineId']);
        return json_encode($documentData->data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);     
    }
   

    public function getCapissoFile(){

        $fileData           =   $this->request->getRawInput();
        $params             =   array(
                                    'dmsid' =>  $fileData['id'],
                                    );
        $expenseDocUrl      =   $this->dbModel->APICall("downloadFile",'post',$params);
        $newfile            =   'temp/expense/'.$fileData['id'].'_'.$fileData['name'];
        file_put_contents($newfile, base64_decode($expenseDocUrl->data));
        $data   =   array('status' => 1);
        return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 
    }

    public function removeTemp(){

        $fname      =   $this->request->getRawInput();
        if(unlink($fname['name'])){
            $data   =   array('status' => 1);
        }else{
            $data   =   array('status' => 0);

        }
        return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 

    }

    public function getExpenseTypeDetails(){

        $data                   =   $this->request->getPost();
        $expenseTypeHelpText    =   $this->dbModel->APICall("getExpenseHelpText/EXPENSE_TYPE_ID/".$data['expenseTypeId']);
        return json_encode($expenseTypeHelpText, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 

    }

    public function deleteExpenseDoc(){

        $formData = $this->request->getRawInput();
        $expenseDocDelete   =   $this->dbModel->APICall("deleteExpDocument/COMPANYID/".$this->capissoCompanyId."/EXPENSE_DOCUMENT_ID/".$formData['dmsid']);
        return json_encode($expenseDocDelete, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 

    }

    public function saveReceiptNote(){

        $formData       =   $this->request->getRawInput();
        $params         =   array(
                            'COMPANYID'        =>  $this->capissoCompanyId,
                            'EXPENSE_LINE_ID'  =>  $formData['expenseLineId'],
                            'NOTE'             =>  $formData['note']
                            );
        $result         =   $this->dbModel->APICall("saveExpenseReceiptNote",'post',$params);
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 

    }

}