<?php namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * Checklist
 */
class Checklist extends BaseController
{
    protected $dbModel;
    protected $companyId;
	
	public function __construct()
	{
         $this->dbModel      =   new \App\Models\ChecklistModel();
        // $this->companyId    =   session()->get('plc_CompanyId_FK');
    }

    public function index($id='',$key=''){

        helper('form');
		helper('view');
        // echo $id.$key;die();
        
        $data['QuestionYear']   =   '';
        $data['QuestionId']     =   '';
        $data['ReturnId']       =   '';
        $data['Question']       =   '';
        $data['error']          =   '';
        $data['answers']        =   '';
        $data['pageNo']         =   '';
        $data['isCompleted']    =   '';
        $checkListYr            =   '';
        if(session()->get('itax_isAdminLoggedInCheck') && session()->get('itax_adminUserID')){
            $key = 1; 
        }
        if($id != '' && $key != ''){

		    $id                 =   base64_decode($id);
            if(session()->get('itax_isAdminLoggedInCheck') && session()->get('itax_adminUserID')){
                $where              =   array('Id' => $id);
            }else{
                $where              =   array('Id' => $id,'key' => $key,'ReturnStatus' => 'Checklist Outstanding');
                // $where              =   array('Id' => $id,'key' => $key);
            }  
            $WorkflowModel      =   new \App\Models\WorkflowModel();
            $returns            =   $WorkflowModel->customFetch('itax_returns','*',$where)->getRow(); 
            if($returns){
        		
                $QuestionModel          =   new \App\Models\QuestionareModel();
                $question               =   $QuestionModel->select('*')
                                                 ->where('QuestionYear',$returns->ReturnYear)
                                                 ->where('RecordStatus',1)
                                                 ->get()->getRow();
                                                 //echo "<pre>";
                                                  //print_r($QuestionModel->getLastQuery());die();

                $answer                 =   $this->dbModel->select('ChecklistAnswersJson,isCompleted,LastVisitedPage')
                                                 ->where('ChecklistYear',$returns->ReturnYear)
                                                 ->where('ChecklistReturnId_FK',$id)
                                                 ->where('RecordStatus',1)
                                                 ->get()->getRow();
                                                  //echo "<pre>";
                                                  //print_r($this->dbModel->getLastQuery());die();


                $checkListYr            =   $returns->ReturnYear;

                if($question){ 

                    $data['Question']               =   $question->Question;
                    $data['QuestionYear']           =   $question->QuestionYear;
                    $data['QuestionId']             =   $question->Id;
                    $data['ReturnId']               =   $id;

                    $answersArr =  isset($answer)?json_decode($answer->ChecklistAnswersJson):'';
                    //if(!$answer || !isset($answersArr->first_name)){
                        $answerJson          =   '{"first_name":"'.$returns->ReturnUserFirstName.'","last_name":"'.$returns->ReturnUserLastName.'","email":"'.$returns->ReturnUserEmail.'","ppsn":"'.$returns->ReturnUserPps.'"}';
                    //}

                    $data['answers']        =  (isset($answer) && isset($answersArr->first_name))?$answer->ChecklistAnswersJson:$answerJson;                    
                    $data['isCompleted']    =   isset($answer)?$answer->isCompleted:'';
                    $data['pageNo']         =   isset($answer)?$answer->LastVisitedPage:0;

                }else{
                    $data['error'] = 'Missing Checklist ! Please contact Fenero';
                }
                if($returns->BlockChecklist == 1){
                    $data['error'] = 'Access to this checklist has been blocked! Please contact Fenero via email on incometax@fenero.ie or phone the team on 01 6877400.';
                }
            }else{
                $data['error'] = 'Unauthorised';
            }
        }else{
            $data['error'] = 'invalid';
        }
        $data['pageTitle']      =   'Fenero '.$checkListYr.' Income Tax Checklist';
        $data['pageHeading']    =   'Fenero '.$checkListYr.' Income Tax Checklist'; 
        $data['mainContent']    =   'checklist/checklist.php';
       return view('checklist/checklist.php',$data); 
    } 

    public function saveData(){

        $requestData                =   $this->request->getRawInput();
        $WorkflowModel              =   new \App\Models\WorkflowModel();
        $PracticeModel              =   new \App\Models\PracticeModel();


        $where                      =   array('ChecklistYear' => $requestData['ChecklistYear'],'ChecklistReturnId_FK' => $requestData['ChecklistReturnId_FK'],'RecordStatus' => 1); 
        $existingRecords            =   $this->dbModel->customFetch('itax_checklist','Id',$where)->getRow(); 
        $answerId                   =   isset($existingRecords)?$existingRecords->Id:'';      
        if(!($existingRecords)){ 
            $result                     =   $this->dbModel->create($requestData,1);
        }else{
            $result                     =   $this->dbModel->updateData($answerId,$requestData);
            // $data['status']         =   0;
            // $data['data']           =   '';
            // $data['message']        =   'Checklist Already exists for the year!';         
            // return json_encode($data, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);  
        }

        //echo "<pre>";
        $answers =  isset($requestData['ChecklistAnswersJson'])?json_decode($requestData['ChecklistAnswersJson']):'';
        // print_r($answers);die();
        $Returnwhere                                      =   array('Id' => $requestData['ChecklistReturnId_FK'],'RecordStatus' => 1); 
        $ReturnData                                 =   $WorkflowModel->customFetch('itax_returns','ReturnClientSource,ReturnClientSourceId_FK',$Returnwhere)->getRow(); 
        // print_r($ReturnData);die;
        if( (isset($answers) && $ReturnData->ReturnClientSource == 'PRACTICE') && (isset($answers->ppsn)) ){
            $updateData['ReturnUserPps']        =   $answers->ppsn;
            $updatePps['PPSNum']                =   $answers->ppsn;   
            $PPSUpdate = $PracticeModel->updateData($ReturnData->ReturnClientSourceId_FK,$updatePps);
        }

        if($result->status == 1 && $requestData['isCompleted'] == 1){

            if($answers->agreement == 'No' && $answers->NoCheck[0] == 1){
                $updateData['ReturnStatus']               =   'Not Using Fenero Service';
                $updateData['KEY']                        =   '';
                $updateData['NotUsingFeneroServiceAt']    =    date('Y-m-d H:i:s');
                $updateData['NotUsingFeneroReason']       =   $answers->no_need_reason;
                $updateData['NotUsingFeneroReasonOther']  =   isset($answers->reason_other)?$answers->reason_other:'';
            }else{

                if(isset($answers->any_other_income_outside_PAYE_system) && $answers->any_other_income_outside_PAYE_system == 'NO'){
                    $type = 'PAYE';
                }else if(isset($answers->confirm_type_of_income_received) && in_array("Income_from_a_sole_trade", $answers->confirm_type_of_income_received)){
                    $type = 'SOLE TRADE';  
                }else if(isset($answers->confirm_type_of_income_received) && in_array("Rental_income", $answers->confirm_type_of_income_received)){
                    $type = 'RENTAL';  
                }else{
                    $type = 'OTHER'; 
                }

                $updateData['ReturnStatus']                 =   'Checklist Received';
                $updateData['ReturnType']                   =   $type;//should be updated as per the value of check list field PAYE,RENTAL,SOLE TRADE,OTHER

                $updateData['KEY']                          =   '';
                $updateData['ChecklistReceivedAt']          =   date('Y-m-d H:i:s');
                $updateData['ChecklistReceivedBy']          =   ITAX_USERID;
            }
            $statusUpdate = $WorkflowModel->updateData($requestData['ChecklistReturnId_FK'],$updateData);

        }
        return json_encode($result, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    }
    

}