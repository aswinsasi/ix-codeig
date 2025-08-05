<?php namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class Reports extends BaseController
{
	
	public function index(){
        helper('form');
        helper('view_helper');

		$data['mainContent']	=	'admin/reports/general';
		$data['pageTitle'] 		= 	lang('General.menu.report.report'); 
		return view('admin/layout/layout',$data);
	}
    public function paginate()
    { 
        $request                = \Config\Services::request();
        $meta                   = $request->getPost();
        if($meta['file'] == 'excel'){
            $meta['pagination']['Nolimit']  =   1;
        }
        if($meta['type'] == 'ReturnPreparationTurnaround'){

          $result             =   $this->ReturnPreparationTurnaroundReport($meta);
        }else if($meta['type'] == 'ReturnFilingTurnaround'){
            
            $result             =   $this->ReturnFilingTurnaroundReport($meta);

        }else{

          $result             =   $this->ReturnsReport($meta);

        }            
        if($meta['file'] == 'excel'){
         
                if($result->data == ''){
                    $data   =   array('status' => 0);
                    return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);                
                }else{
                  if($meta['file'] == 'excel' && $meta['type'] == 'InvoicesRaised' || $meta['type'] == 'ReturnsWithoutReview'){
                    $report=array();
                    $Salesreport=array();
                    foreach ($result->data as $data) {
                      $array = (array) $data;
                      $data_arr = array_values($array);
                     
                      $report['FIRST NAME'] 	=		$data_arr[0];
                      $report['LAST NAME'] 		=		$data_arr[1];
                      $report['EMAIL']  		= 		$data_arr[2];
                      $report['CLIENT TYPE']  	= 		$data_arr[3];
                      array_push($Salesreport, $report);
                    }
                    if($meta['type'] == 'InvoicesRaised'){
                    	$data   =   (new \App\Models\WorkflowModel())->generateExcel($Salesreport,'Invoices to be raised');
                    }else if($meta['type'] == 'ReturnsWithoutReview'){
                    	$data   =   (new \App\Models\WorkflowModel())->generateExcel($Salesreport,'ReturnsWithoutReview');
                    }
                  	return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
                }else if($meta['file'] == 'excel' && $meta['type'] == 'ReturnsReadytoReview'){

                    $report=array();
                    $ReturnsReadytoReview=array();
                    foreach ($result->data as $data) {
                      $array = (array) $data;
                      $data_arr = array_values($array);
                     
                      $report['FIRST NAME'] 	=		$data_arr[0];
                      $report['LAST NAME'] 		=		$data_arr[1];
                      $report['EMAIL']  		= 		$data_arr[2];
                      $report['CLIENT TYPE']  	= 		$data_arr[3];
                      if($data_arr[4] == 'NoLiRe'){
	                      $report['OUTCOME TYPE']  	= 		'No Liability / No Refund';
                      }else{
                      	  $report['OUTCOME TYPE']  	= 		$data_arr[4];
                      }
                      array_push($ReturnsReadytoReview, $report);
                    }
                    $data   =   (new \App\Models\WorkflowModel())->generateExcel($ReturnsReadytoReview,$meta['type']);
                    return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
                }else if($meta['file'] == 'excel' && $meta['type'] == 'IncomeTaxPracticeListclients'){
                    $report=array();
                    $IncomeTaxPracticeListclients=array();
                    foreach ($result->data as $data) {
                      $array = (array) $data;
                      $data_arr = array_values($array);
                     
                      $report['FIRST NAME']     =       $data_arr[0];
                      $report['LAST NAME']      =       $data_arr[1];
                      $report['EMAIL']          =       $data_arr[2];
                      $report['RETURN YEAR']    =       $data_arr[5];
                      array_push($IncomeTaxPracticeListclients, $report);
                    }
                    $data   =   (new \App\Models\WorkflowModel())->generateExcel($IncomeTaxPracticeListclients,'IncomeTaxPracticeListclients');
                    return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
                }else if($meta['file'] == 'excel' && $meta['type'] == 'ReturnPreparationTurnaround'){
                
                    $report=array();
                    $ReturnPreparationTurnaround=array();
                    foreach ($result->data as $data) {
                      $array = (array) $data;
                      $data_arr = array_values($array);
                     
                      $report['Client Name']                =       $data_arr[1]. ' '. $data_arr[2];
                      $report['Client Email address']       =       $data_arr[3];
                      $report['Client Type']                =       $data_arr[4];
                      $report['Return Type']                =       $data_arr[5];
                      $report['Date Checklist Sent']        =       ($data_arr[6] == '' || $data_arr[6] == null || $data_arr[6] == '0000-00-00' || $data_arr[6] == '1970-01-01' )?'':date('d/m/Y',strtotime($data_arr[6]));
                      $report['Date Checklist Returned']    =       ($data_arr[7] == '' || $data_arr[7] == null || $data_arr[7] == '0000-00-00' || $data_arr[7] == '1970-01-01' )?'':date('d/m/Y',strtotime($data_arr[7]));
                      $report['Date Tax Return Issued']     =       ($data_arr[8] == '' || $data_arr[8] == null || $data_arr[8] == '0000-00-00' || $data_arr[8] == '1970-01-01' )?'':date('d/m/Y',strtotime($data_arr[8]));
                    $report['Return Turnaround days']       =      $data_arr[9];
                    array_push($ReturnPreparationTurnaround, $report);
                    }                  
                    $data   =   (new \App\Models\WorkflowModel())->generateExcel($ReturnPreparationTurnaround,'ReturnPreparationTurnaround');
                    return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
                }else if($meta['file'] == 'excel' && $meta['type'] == 'ReturnFilingTurnaround'){
                
                    $report=array();
                    $ReturnFilingTurnaroundReport=array();
                    foreach ($result->data as $data) {
                      $array = (array) $data;
                      $data_arr = array_values($array);
                     
                      $report['Client Name']                =       $data_arr[1]. ' '. $data_arr[2];
                      $report['Client Email address']       =       $data_arr[3];
                      $report['Client Type']                =       $data_arr[4];
                      $report['Return Type']                =       $data_arr[5];
                      $report['Date Client Approved Return']        =       ($data_arr[6] == '' || $data_arr[6] == null || $data_arr[6] == '0000-00-00' || $data_arr[6] == '1970-01-01' )?'':date('d/m/Y',strtotime($data_arr[6]));
                      $report['Date Filed with Revenue']    =       ($data_arr[7] == '' || $data_arr[7] == null || $data_arr[7] == '0000-00-00' || $data_arr[7] == '1970-01-01' )?'':date('d/m/Y',strtotime($data_arr[7]));
                    $report['Filing Turnaround days']       =      $data_arr[8];
                    array_push($ReturnFilingTurnaroundReport, $report);
                    }                  
                    $data   =   (new \App\Models\WorkflowModel())->generateExcel($ReturnFilingTurnaroundReport,'ReturnFilingTurnaroundReport');
                    return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
                }else{  
                    $data   =   (new \App\Models\WorkflowModel())->generateExcel($result->data,$meta['type']);
                    return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
                 }
            }
        
	    }else{
	        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK); 

	    }    
 	}
     public function ReturnsReport($meta){

        $fields             =   'ReturnUserFirstName,ReturnUserLastName,ReturnUserEmail,ReturnClientSource,CoverEmailTemplate,GROUP_CONCAT(DISTINCT(ReturnYear) SEPARATOR " ") AS ReturnYears';
        $dbModel            = 	(new \App\Models\WorkflowModel());     
        if($meta['type'] == 'InvoicesRaised'){
        	$meta['where']      =   'itax_returns.RecordStatus = 1 and OutstandingFees = 1';
        }else if($meta['type'] == 'ReturnsWithoutReview'){
        	$meta['where']      =   'itax_returns.RecordStatus = 1 and ReturnStatus = "Passed No Review"';
        }else if($meta['type'] == 'ReturnsReadytoReview'){
        	$meta['where']      =   'itax_returns.RecordStatus = 1 and ReturnStatus = "Ready for Review"';
        }else if($meta['type'] == 'IncomeTaxPracticeListclients'){
          $meta['where']      =   'itax_returns.RecordStatus = 1 and ReturnClientSource = "PRACTICE" and ReturnStatus != "Not Using Fenero Service"';
           if($meta['StartDate']!=''&& $meta['EndDate']!=''){
             $EndDate = date('Y-m-d', strtotime($meta['EndDate']));
             $Startyear = date('Y', strtotime($meta['StartDate'])) - 1;
             $Endyear = date('Y', strtotime($meta['EndDate'])) - 1;
             $meta['where'] .= ' AND itax_returns.ReturnYear BETWEEN ' . $Startyear . ' AND ' . $Endyear;
             $meta['where'] .= " AND date(itax_returns.CreatedAt) <= '" . $EndDate."'";
             $meta['groupBy'] = 'ReturnClientSourceId_FK';
           }  
         }
       return $dbModel->fetchPaginated($fields,1,'',$meta); 
        // $db      = \Config\Database::connect();
        // echo $db->getLastQuery();
        // die();

    }

     public function ReturnPreparationTurnaroundReport($meta){

        $fields = "Id,ReturnUserFirstName,ReturnUserLastName,ReturnUserEmail,ReturnClientSource,ReturnType,ChecklistSentDate,ChecklistReceivedAt,SenttoClientAt,DATEDIFF(SenttoClientAt, ChecklistReceivedAt) + 1 AS ReturnTurnarounddays";

        $dbModel                =   (new \App\Models\WorkflowModel()); 

        $meta['where']          =   "itax_returns.RecordStatus = 1";

          if($meta['StartDate']!=''&& $meta['EndDate']!=''){

            $StartDate   = date('Y-m-d', strtotime($meta['StartDate'])); 
            $EndDate     = date('Y-m-d', strtotime($meta['EndDate']));
             
            $meta['where']      .=  " AND date(itax_returns.ChecklistReceivedAt) >= '" . $StartDate."'";
            $meta['where']      .=  " AND date(itax_returns.ChecklistReceivedAt) <= '" . $EndDate."'";                 
          }
          $meta['groupBy']       = "itax_returns.Id";  
     
        return $dbModel->fetchPaginated($fields,1,'',$meta);     
    }
     public function ReturnFilingTurnaroundReport($meta){

        $fields = "Id,ReturnUserFirstName,ReturnUserLastName,ReturnUserEmail,ReturnClientSource,ReturnType,DateApprovalReceived,FiledwithRevenueAt,
       ABS(DATEDIFF(FiledwithRevenueAt, DateApprovalReceived)) + 1 AS FilingTurnarounddays";

        $dbModel                =   (new \App\Models\WorkflowModel()); 

        $meta['where']          =   "itax_returns.RecordStatus = 1";

          if($meta['StartDate']!=''&& $meta['EndDate']!=''){

            $StartDate   = date('Y-m-d', strtotime($meta['StartDate'])); 
            $EndDate     = date('Y-m-d', strtotime($meta['EndDate']));
             
            $meta['where']      .=  " AND date(itax_returns.DateApprovalReceived) >= '" . $StartDate."'";
            $meta['where']      .=  " AND date(itax_returns.DateApprovalReceived) <= '" . $EndDate."'";                 
          }
          $meta['groupBy']       = "itax_returns.Id";  
     
        return $dbModel->fetchPaginated($fields,1,'',$meta);     
    }



    public function management(){
        helper('form');
        helper('view');

        $data['mainContent']  = 'admin/reports/management';
        $data['pageTitle']    =   lang('General.menu.report.report'); 
        return view('admin/layout/layout',$data);
    }
}
