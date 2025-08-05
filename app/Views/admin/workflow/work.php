<?php
// print_r($otherDocData);die();
       
    $TO_EMAIL = array(
          'name'          => 'TO_EMAIL',
          'id'            => 'TO_EMAIL',
          'class'         => 'form-control',
          'value'         =>  '',
          'readonly'      =>  'readonly',
    );
     
    $CC_MAIL = array(
          'name'          => 'CC_MAIL',
          'id'            => 'CC_MAIL',
          'class'         => 'form-control',
          'value'         =>  '',
    );

    $BCC_MAIL = array(
            'name'          => 'BCC_MAIL',
            'id'            => 'BCC_MAIL',
            'class'         => 'form-control',
            'value'         => '',
    );
    $SUBJECT = array(
            'name'          => 'SUBJECT',
            'id'            => 'SUBJECT',
            'class'         => 'form-control',
            'value'         =>  '',
            'readonly'      =>  'readonly',
    );

    $TO_EMAIL1 = array(
          'name'          => 'TO_EMAIL1',
          'id'            => 'TO_EMAIL1',
          'class'         => 'form-control',
          'value'         =>  '',
          'readonly'      =>  'readonly',
    );
     
    $CC_MAIL1 = array(
          'name'          => 'CC_MAIL1',
          'id'            => 'CC_MAIL1',
          'class'         => 'form-control',
          'value'         =>  '',
    );

    $BCC_MAIL1 = array(
            'name'          => 'BCC_MAIL1',
            'id'            => 'BCC_MAIL1',
            'class'         => 'form-control',
            'value'         => '',
    );
    $SUBJECT1 = array(
            'name'          => 'SUBJECT1',
            'id'            => 'SUBJECT1',
            'class'         => 'form-control',
            'value'         =>  '',
            'readonly'      =>  'readonly',
    );

    $TO_EMAIL2 = array(
          'name'          => 'TO_EMAIL2',
          'id'            => 'TO_EMAIL2',
          'class'         => 'form-control',
          'value'         =>  '',
          'readonly'      =>  'readonly',
    );
     
    $CC_MAIL2 = array(
          'name'          => 'CC_MAIL2',
          'id'            => 'CC_MAIL2',
          'class'         => 'form-control',
          'value'         =>  '',
    );

    $BCC_MAIL2 = array(
            'name'          => 'BCC_MAIL2',
            'id'            => 'BCC_MAIL2',
            'class'         => 'form-control',
            'value'         => '',
    );
    $SUBJECT2 = array(
            'name'          => 'SUBJECT2',
            'id'            => 'SUBJECT2',
            'class'         => 'form-control',
            'value'         =>  '',
            'readonly'      =>  'readonly',
    );

    $filedForm11Attr= [
        'id'        => 'filedForm11',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];

    $coverEmailTemplateAttr= [
        'id'        => 'CoverEmailTemplate',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $coverEmailTemplateAttr2= [
        'id'        => 'CoverEmailTemplate2',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $ReturnTypeAttr= [
        'id'        => 'ReturnType',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $ReturnOutcomeAttr= [
        'id'        => 'ReturnOutcome',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $ReturnOutcomeAttr2= [
        'id'        => 'ReturnOutcome2',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $PreliminaryTaxApplicableAttr= [
        'id'        => 'PreliminaryTaxApplicable',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $PreliminaryTaxApplicableAttr2= [
        'id'        => 'PreliminaryTaxApplicable2',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];

    $deregistrationfromIncomeAttr= [
        'id'        => 'deregistrationfromIncome',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $deregistrationfromIncomeAttr2= [
        'id'        => 'deregistrationfromIncome2',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];

    $outstandingfeesAttr= [
        'id'        => 'OutstandingFees',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $OtherDocTypeAttr= [
        'id'        => 'OtherDocumentType',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];

    $StatusAttribute= [
        'id'        => 'Status',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];

    $yesorno['']        =   '--Select--';
    $yesorno['YES']     =   'YES';
    $yesorno['NO']      =   'NO';

    $yesornoin['']        =   '--Select--';
    $yesornoin['Yes']     =   'Yes';
    $yesornoin['No']      =   'No';

    $yesornobit['']        =   '--Select--';
    $yesornobit['1']     =   'YES';
    $yesornobit['0']      =   'NO';

    $coverEmailTemplatedd['']               =   '--Select--';
    $coverEmailTemplatedd['Liability']      =   'Liability';
    $coverEmailTemplatedd['Refund']         =   'Refund';
    $coverEmailTemplatedd['NoLiRe']         =   'No Liability / No Refund';

    $ReturnTypedd['']                       =   '--Select--';
    $ReturnTypedd['PAYE']                   =   'PAYE';
    $ReturnTypedd['RENTAL']                 =   'RENTAL';
    $ReturnTypedd['SOLE TRADE']             =   'SOLE TRADE';
    $ReturnTypedd['OTHER']                  =   'OTHER';

    $OtherDocTypedd['']      =   '--Select Document Type--';
    $OtherDocTypedd[1]       =   'Sole Trader Income and Expenditure Account';
    $OtherDocTypedd[2]       =   'Sole Trader Capital Allowances Schedule';
    $OtherDocTypedd[3]       =   'Rental Income and Expenditure Account';
    $OtherDocTypedd[4]       =   'Rental Capital Allowances Schedule';
    $OtherDocTypedd[5]       =   'Sole Trader Fixed Asset Schedule';


    $ItaxStatusVal    =    [
                        ''                                      => '--Select Status--',
                        'No Work Commenced'                     => 'No Work Commenced',
                        'Checklist Outstanding'                        => 'Checklist Outstanding',
                        'Checklist Received'                    => 'Checklist Received',
                        'Prep Tasks Completed'                  => 'Prep Tasks Completed',
                        'Ready for Review'                      => 'Ready for Review',
                        'Review Action Points'                  => 'Review Action Points',
                        'Sent to Client'                        => 'Sent to Client',
                        'Approved by Client'                    => 'Approved by Client',
                        'Client Queries'                        => 'Client Queries',
                        'Filed with Revenue'                    => 'Filed with Revenue',
                        'Post Filing Task Completed'            => 'Post Filing Task Completed',
                        'Action reqd from Revenue assement'     => 'Action reqd from Revenue assement',
                        'Invoicing complete'                    => 'Invoicing complete',
                        'Not Required File Return'              =>  'Not Required File Return',  
                        'Outstanding Fees'                      =>  'Outstanding Fees',   
                        'Passed Review With Notes'              =>  'Passed Review With Notes',  
                        'Passed Review Without Notes'           =>  'Passed Review Without Notes',
                        'Passed No Review'                      =>  'Passed No Review',        
                        'Not Using Fenero Service'              =>  'Not Using Fenero Service',        
                        ];

    $TypeAttribute= [
        'id'        => 'InvoiceType',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];

    $Type['']               =   '--Select--';
    $Type['UMBRELLA']       =   'UMBRELLA COMPANY';
    $Type['CLIENT']         =   'CLIENT';

    $uppy = '
    <div class="uppy">
        <div class="uppy-drag"></div>
        <div class="uppy-progress"></div>
        <div class="uppy-informer mx-n10"></div>
    </div>
    ';

    $preReturnTasks                     =   0;
    $workCommencement                   =   0;
    $Review                             =   0;
    $issueToClient                      =   0;
    $clientApproval                     =   0;
    $postFilingTasks                    =   0;

    if($returns == ''){ 

        $pageHeading                    =   lang('UI.company.label.addcompany');
        $Id                             =   '';
        $ReturnUserFirstName            =   '';
        //$companyIncorporationDate     =   '';
        $ReturnUserLastName             =   '';
        $ReturnUserEmail                =   '';
        $ReturnUserPps                  =   '';
        $ReturnClientSource             =   '';
        $ReturnClientSourceId_FK        =   '';
        $ReturnYear                     =   '';
        $ReturnStatus                   =   '';
        $ChecklistSentDate              =   '';
        $TAX_CREDIT_CERTIFICATE         =   '';
        $SEARCH_FOR_LESSREPORT          =   '';
        $PREPOPULATED_FORM11            =   '';
        $LONG_CHECKLIST                 =   '';
        $SHORT_CHECKLIST                =   '';
        $ClientConfirmedDate            =   '';
        $CLIENT_WORKING_PAPERS          =   '';
        $CLIENT_ADVICE_LETTER           =   '';
        $DRAFT_FORM_11                  =   '';
        $REVIEWER_NOTES                 =   '';
        $RETURN_DOCUMENTS               =   '';
        $CoverEmailTemplate             =   '';
        $CoverEmailTemplate2            =   '';
        $REVENUE_ACKNOWLEDGEMENT        =   '';
        $NET_LIABILITY_STATEMENT        =   '';
        $DateApprovalReceived           =   '';
        $REVENUE_ASSESSMENT             =   '';
        $filedForm11                    =   '';
        $FeeCharged                     =   '';
        $InvoiceIssuedDate              =   '';
        $InvoiceType                    =   '';
        $OutstandingFees                =   '';
        $FeeAmount                      =   '';
        $FEES_STATEMENT                 =   '';
        $overridefee                    =   '';
        $ReturnType                     =   '';
        $PreliminaryTaxApplicable       =   '';
        $PreliminaryTaxApplicable2      =   '';
        $deregistrationfromIncome       =   '';
        $deregistrationfromIncome2      =   '';
        $ReturnOutcomeAmount            =   '';
        $ReturnOutcomeAmount2           =   '';
        $ChecklistReceivedAt            =   '';
        $FeeReturn                      =   '';
        $EMPLOYMENT_INCOME_SUMMARY      =   '';
        $WORK_COMMENCEMENT_OTHER_DOC    =   '';
        $MarkAsUrgent                   =   '';
        $UPDATED_ROS_FORM_11            =   '';
        $ClientNotes                    =   '';
        $PreliminaryTax                 =   '';
        $BalanceTaxPayable              =   '';
        $PreliminaryTaxNext             =   '';
        $TotalPaymentDueRevenue         =   '';
        $NetPosition                    =   '';
        $PreliminaryTaxReview           =   '';
        $BalanceTaxPayableReview        =   '';
        $PreliminaryTaxNextReview       =   '';
        $TotalPaymentDueRevenueReview   =   '';
        $NetPositionReview              =   '';
        $CHARGES_AND_PAYMENTS           =   '';
    }else{  

        $pageHeading                    =   lang('UI.company.label.company');
        $Id                             =   $returns->Id;
        $ReturnUserFirstName            =   $returns->ReturnUserFirstName??'';
        //$companyIncorporationDate     =   sqlToDate($returns->CompanyIncorporationDate)??'';
        $ReturnUserLastName             =   $returns->ReturnUserLastName;
        $ReturnUserEmail                =   $returns->ReturnUserEmail;
        $ReturnUserPps                  =   $returns->ReturnUserPps??'';
        $ReturnClientSource             =   $returns->ReturnClientSource??'';        
        $ReturnClientSourceId_FK        =   $returns->ReturnClientSourceId_FK??'';
        $ReturnYear                     =   $returns->ReturnYear??'';
        $ReturnStatus                   =   $returns->ReturnStatus??'';
        $ChecklistSentDate              =   sqlToDate($returns->ChecklistSentDate)??'';
        $TAX_CREDIT_CERTIFICATE         =   $returns->TAX_CREDIT_CERTIFICATE??'';
        $SEARCH_FOR_LESSREPORT          =   $returns->SEARCH_FOR_LESSREPORT??'';
        $PREPOPULATED_FORM11            =   $returns->PREPOPULATED_FORM11??'';
        $SHORT_CHECKLIST                =   $returns->LONG_CHECKLIST??'';
        $LONG_CHECKLIST                 =   $returns->SHORT_CHECKLIST??'';
        $ClientConfirmedDate            =   sqlToDate($returns->ClientConfirmedDate)??'';
        $CLIENT_WORKING_PAPERS          =   $returns->CLIENT_WORKING_PAPERS??'';
        $CLIENT_ADVICE_LETTER           =   $returns->CLIENT_ADVICE_LETTER??'';
        $DRAFT_FORM_11                  =   $returns->DRAFT_FORM_11??'';
        $REVIEWER_NOTES                 =   $returns->REVIEWER_NOTES??'';
        $RETURN_DOCUMENTS               =   $returns->RETURN_DOCUMENTS??'';
        $CoverEmailTemplate             =   $returns->CoverEmailTemplate??'';
        $CoverEmailTemplate2            =   $returns->CoverEmailTemplate2??'';
        $REVENUE_ACKNOWLEDGEMENT        =   $returns->REVENUE_ACKNOWLEDGEMENT??'';
        $NET_LIABILITY_STATEMENT        =   $returns->NET_LIABILITY_STATEMENT??'';
        $DateApprovalReceived           =   sqlToDate($returns->DateApprovalReceived)??'';
        $REVENUE_ASSESSMENT             =   $returns->REVENUE_ASSESSMENT??'';
        $filedForm11                    =   $returns->filedForm11??'';
        $FeeCharged                     =   number_format($returns->FeeCharged,2)??'';
        $InvoiceIssuedDate              =   sqlToDate($returns->InvoiceIssuedDate)??'';
        $InvoiceType                    =   $returns->InvoiceType??'';
        $overridefee                    =   ($returns->OutstandingFees == 2)?'1':'0';
        $OutstandingFees                =   ($returns->OutstandingFees != 0)?'1':'0';
        $FeeAmount                      =   $returns->FeeAmount?number_format($returns->FeeAmount,2):'';
        $FEES_STATEMENT                 =   $returns->FEES_STATEMENT??'';
        $ReturnType                     =   $returns->ReturnType??'';
        $PreliminaryTaxApplicable       =   $returns->PreliminaryTaxApplicable??'';
        $PreliminaryTaxApplicable2      =   $returns->PreliminaryTaxApplicable2??'';
        $deregistrationfromIncome       =   $returns->deregistrationfromIncome??'';
        $deregistrationfromIncome2      =   $returns->deregistrationfromIncome2??'';
        $ReturnOutcomeAmount            =   $returns->ReturnOutcomeAmount?number_format($returns->ReturnOutcomeAmount,2):'';
        $ReturnOutcomeAmount2           =   $returns->ReturnOutcomeAmount2?number_format($returns->ReturnOutcomeAmount2,2):'';
        $ChecklistReceivedAt            =   sqlToDate($returns->ChecklistReceivedAt)??'';
        $FeeReturn                      =   ($returns->FeeCharged != 0)?number_format($returns->FeeCharged,2):'';
        $EMPLOYMENT_INCOME_SUMMARY      =   $returns->EMPLOYMENT_INCOME_SUMMARY??'';
        $ClientIBAN                     =   $returns->ClientIBAN??'';                  
        $ClientBIC                      =   $returns->ClientBIC??'';
        $WORK_COMMENCEMENT_OTHER_DOC    =   $returns->WORK_COMMENCEMENT_OTHER_DOC;
        $MarkAsUrgent                   =   $returns->MarkAsUrgent??0;
        $UPDATED_ROS_FORM_11            =   $returns->UPDATED_ROS_FORM_11??'';
        $ApprovalType                   =   $returns->ApprovalType??'';
        $PaymentDateByClient            =   sqlToDate($returns->PaymentDateByClient)??'';
        $ClientNotes                    =   $returns->ClientNotes;
        $PreliminaryTax                 =   $returns->PreliminaryTax?number_format($returns->PreliminaryTax,2):'';
        $BalanceTaxPayable              =   $returns->BalanceTaxPayable?number_format($returns->BalanceTaxPayable,2):'';
        $PreliminaryTaxNext             =   $returns->PreliminaryTaxNext?number_format($returns->PreliminaryTaxNext,2):'';
        $TotalPaymentDueRevenue         =   $returns->TotalPaymentDueRevenue?number_format($returns->TotalPaymentDueRevenue,2):'';
        $NetPosition                    =   $returns->NetPosition;
        $PreliminaryTaxReview           =   $returns->PreliminaryTaxReview?number_format($returns->PreliminaryTaxReview,2):'';
        $BalanceTaxPayableReview        =   $returns->BalanceTaxPayableReview?number_format($returns->BalanceTaxPayableReview,2):'';
        $PreliminaryTaxNextReview       =   $returns->PreliminaryTaxNextReview?number_format($returns->PreliminaryTaxNextReview,2):'';
        $TotalPaymentDueRevenueReview   =   $returns->TotalPaymentDueRevenueReview?number_format($returns->TotalPaymentDueRevenueReview,2):'';
        $NetPositionReview              =   $returns->NetPositionReview;
        $FileAndPayApprovalType         =   $returns->FileAndPayApprovalType;
        $FileAndPayAlternateAmount      =   $returns->FileAndPayAlternateAmount?number_format($returns->FileAndPayAlternateAmount,2):'';;
        $BlockChecklist                 =   $returns->BlockChecklist;
        $AGENT_LINK_FORM                =   $returns->AGENT_LINK_FORM??'';
        $CHARGES_AND_PAYMENTS           =   $returns->CHARGES_AND_PAYMENTS??'';
        $IsSubsiquent                   =   $returns->is_subsequent??'';
    }
    
    $docUploaded                        =   array(
        'TAX_CREDIT_CERTIFICATE'        =>  0,
        'SEARCH_FOR_LESSREPORT'         =>  0,
        'PREPOPULATED_FORM11'           =>  0,
        'LONG_CHECKLIST'                =>  0,
        'SHORT_CHECKLIST'               =>  0,
        'CLIENT_WORKING_PAPERS'         =>  0,
        'CLIENT_ADVICE_LETTER'          =>  0,
        'DRAFT_FORM_11'                 =>  0,
        'REVIEWER_NOTES'                =>  0,
        'REVENUE_ACKNOWLEDGEMENT'       =>  0,
        'NET_LIABILITY_STATEMENT'       =>  0,
        'REVENUE_ASSESSMENT'            =>  0,
        'FEES_STATEMENT'                =>  0,
        'EMPLOYMENT_INCOME_SUMMARY'     =>  0,
        'UPDATED_ROS_FORM_11'           =>  0,
        'CHARGES_AND_PAYMENTS'          =>  0,
        'AGENT_LINK_FORM'               =>  0
    );
    if($documentData != ''){
        foreach ($documentData as $document) {
            $docUploaded[$document->DocumentType] = $document->cnt;
        }
    }

    $hideBody = 'style="display: none; overflow: hidden; padding-top: 0px; padding-bottom: 0px;"';

    $roles = (session()->get('itax_userRoles'));

    $ITAX_PRIVILEGED_USER = 0;
    if(in_array('ITAX_PRIVILEGED_USER',$roles)){
        $ITAX_PRIVILEGED_USER = 1;
    }

    $ITAX_STATUS_UPDATE = 0;
    if(in_array('ITAX_STATUS_UPDATE',$roles)){
        $ITAX_STATUS_UPDATE = 1;
    }

    $ITAX_BLOCK_CHECKLIST = 0;
    if(in_array('ITAX_BLOCK_CHECKLIST',$roles)){
        $ITAX_BLOCK_CHECKLIST = 1;
    }

?>
<style type="text/css">
.rightLabel{
    margin-left: 50px;
}
.width-100{
    width: 100% !important;
}
.width-50{
    width: 50% !important;
}
.width-30{
    width: 30% !important;
}
.width-65{
    width: 65% !important;
}
.btn-fenero-green{
    color: #FFFFFF;
    background-color: #00A850;
    border-color: #00A850;
}
.height-60{
    height: 60px !important;
}
.right-btn{
    text-align: right;
}
.pull-right{
    float: right;
}

.previewEmailModalBtn{
    float: right;
    margin-right: 23px;
    margin-bottom: 25px;
}
</style>

<link href="<?= base_url('assets/plugins/bootstrap-wysihtml5/bootstrap-wysihtml5.css') ?>" rel="stylesheet" type="text/css" />
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container-fluid">
        <input type="hidden" name="RETURNS_ID" id="RETURNS_ID" value="<?=$Id?>">
        <input type="hidden" name="RETURNS_YEAR" id="RETURNS_YEAR" value="<?=$ReturnYear?>">
        <input type="hidden" name="DOC_TYPE" id="DOC_TYPE" value="">
        <input type="hidden" name="fileCount" id="fileCount" value="0">
        <input type="hidden" name="spanId" id="spanId" value="">
        <input type="hidden" name="hoverridefee" id="hoverridefee" value="<?=$overridefee?>">
        <input type="hidden" name="hOutstandingFees" id="hOutstandingFees" value="<?=$OutstandingFees?>">
        <input type="hidden" name="hReturnClientSource" id="hReturnClientSource" value="<?=$ReturnClientSource?>">
        <input type="hidden" name="hFirstName" id="hFirstName" value="<?=$ReturnUserFirstName?>">
        <input type="hidden" name="hLastName" id="hLastName" value="<?=$ReturnUserLastName?>">
        <input type="hidden" name="hEmial" id="hEmial" value="<?=$ReturnUserEmail?>">
        <input type="hidden" name="H_ITAX_PRIVILEGED_USER" id="H_ITAX_PRIVILEGED_USER" value="<?=$ITAX_PRIVILEGED_USER?>">
        <input type="hidden" name="H_ITAX_STATUS_UPDATE" id="H_ITAX_STATUS_UPDATE" value="<?=$ITAX_STATUS_UPDATE?>">
        <input type="hidden" name="hKEY" id="hKEY" value="">


        <!--begin::Client Details-->
        <div class="card card-custom " id="cardClientDetails">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="card-label">Client Details</h3>
                    <span class="label label-lg font-weight-bolder label-rounded label-<?= STATUS_COLOR[$ReturnStatus] ?> label-inline" id="statusLabel">
                        <?=$ReturnStatus?>
                    </span>
                    <?php 
                    if($ReturnStatus == 'Not Required File Return'){
                    ?>
                       &nbsp;&nbsp; <i class="fa fa-info-circle" aria-hidden="true" id="NoRquiredReasonInfo"></i>
                    <?php
                    }
                    ?>    
                    <?php 
                    if($ReturnStatus == 'Client Queries'){
                    ?>
                       &nbsp;&nbsp; <i class="fa fa-info-circle" aria-hidden="true" id="ClientQuery"></i>
                    <?php
                    }
                    ?>    
                    <input type="hidden" name="ReturnStatus" id="ReturnStatus" value="<?=$ReturnStatus?>">           
                </div>
               <div class="card-toolbar">
                <?php if($ITAX_BLOCK_CHECKLIST == 1) {?>
                    <?php if($BlockChecklist != 1){?>
                        <a href="javascript:BlockChecklist(1);" class="btn btn-xs btn-light-danger font-weight-bolder mr-2" id="BlockChecklist">Block Checklist</a>
                    <?php } else {?> 
                        <a href="javascript:BlockChecklist();" class="btn btn-xs btn-light-danger font-weight-bolder mr-2" id="BlockChecklist">Un-Block Checklist</a>
                    <?php } ?>
                <?php } ?>
                <a href="javascript:;" class="btn btn-xs btn-light-warning font-weight-bolder mr-2" id="ChangeReturnStatus">Change Return Status</a>
                <?php if($MarkAsUrgent != 1){?>
                <a href="javascript:;" class="btn btn-danger font-weight-bolder mr-2" id="MarkAsUrgent"> Mark as Urgent</a>

                <?php } 
                    if(!in_array($ReturnStatus, array('Not Required File Return','Post Filing Task Completed','Invoicing complete','Not Using Fenero Service') )){ ?>
                    <a href="javascript:;" class="btn btn-light-danger font-weight-bolder mr-2" id="btnNotRequired"> Not required file return</a>
                <?php } ?>

                    <a href="<?=base_url('admin/workflow') ?>" class="btn btn-light-primary font-weight-bolder mr-2">
                    <i class="ki ki-long-arrow-back icon-sm"></i>Summary</a>
                </div>
            </div>
            <div class="card-body">
                <!--begin::Form-->
                <form class="form" id="frmcompany" name="frmcompany">
                    <fieldset>
                        <div class="card-body">
                            
                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <label class="col-lg-4"><b>Client Name : </b></label>
                                    <a class="rightLabel" id="itax_ContractorName" oncontextmenu="return false" onmousedown="OnButtonDown(this);" style="cursor:default;"><?php echo $ReturnUserFirstName." ".$ReturnUserLastName; ?></a>
                                </div>
                                <div class="col-lg-6">
                                    <label class="col-lg-4"><b>PPS Number : </b></label>
                                    <a class="rightLabel" id="itax_PPS" oncontextmenu="return false" onmousedown="OnButtonDown(this);" style="cursor:default;"><?=$ReturnUserPps?></a>
                                </div>
                            </div>
                            <div class="form-group row">                                
                                <div class="col-lg-6">  
                                    <label class="col-lg-4"><b>Date Checklist Received : </b></label>
                                    <label class="rightLabel"><?=$ChecklistReceivedAt?></label>
                                </div>
                                <div class="col-lg-6">
                                    <label class="col-lg-4"><b>Tax Year : </b></label>
                                    <label class="rightLabel"><?=$ReturnYear?></label>
                                </div>
                              
                            </div>
                            <div class="form-group row">                                
                                <div class="col-lg-6">  
                                    <label class="col-lg-4">
                                        <?php 
                                            $IDpass     =   base64_encode($Id);
                                            $codeString     =   base64_encode($Id).'/1';
                                            if($ChecklistReceivedAt != ''){
                                                echo '<a href="'.base_url('checklist/'.$codeString).'" target="_blank" style="font-size : 0.9rem; color:#fffff !important; border-radius: 5px; background-color: #1F7F4C; border-top: 1px solid #1F7F4C; border-bottom: 1px solid #1F7F4C; border-right: 1px solid #1F7F4C; border-left: 1px solid #1F7F4C; display: inline-block;padding: 0px 8px; color: white;">Open Checklist</a><br><br>';
                                                echo '<div width:100%"><a id="saveToPDFbtn" style="font-size : 0.9rem; width:106px; text-align: center; border-radius: 5px; background-color: #284e54; border-top: 1px solid #284e54; border-bottom: 1px solid #284e54; border-right: 1px solid #284e54; border-left: 1px solid #284e54; display: inline-block;padding: 0px 8px; color: white;cursor:pointer;"; class="sv-btn" onclick="saveSurveyChkToPdf()">Save to PDF</a></div>';
                                            }
                                        ?>
                                    </label>
                                    
                                </div>
                                <div class="col-lg-6">
                                    
                                </div>
                            </div>
                            <?php if($otherDocData){ ?>
                                <div class="form-group row">                                
                                    <div class="col-lg-8">
                                        <label><b>Additional documents uploaded : </b></label>&nbsp;&nbsp;&nbsp;&nbsp;
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" id="Layer_1" x="0px" y="0px" width="20px" height="20px" viewBox="0 0 122.877 101.052" enable-background="new 0 0 122.877 101.052" xml:space="preserve"><g><path d="M4.43,63.63c-2.869-2.755-4.352-6.42-4.427-10.11c-0.074-3.689,1.261-7.412,4.015-10.281 c2.752-2.867,6.417-4.351,10.106-4.425c3.691-0.076,7.412,1.255,10.283,4.012l24.787,23.851L98.543,3.989l1.768,1.349l-1.77-1.355 c0.141-0.183,0.301-0.339,0.479-0.466c2.936-2.543,6.621-3.691,10.223-3.495V0.018l0.176,0.016c3.623,0.24,7.162,1.85,9.775,4.766 c2.658,2.965,3.863,6.731,3.662,10.412h0.004l-0.016,0.176c-0.236,3.558-1.791,7.035-4.609,9.632l-59.224,72.09l0.004,0.004 c-0.111,0.141-0.236,0.262-0.372,0.368c-2.773,2.435-6.275,3.629-9.757,3.569c-3.511-0.061-7.015-1.396-9.741-4.016L4.43,63.63 L4.43,63.63z"/></g></svg>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </fieldset>
                </form>
                <!--end::Form-->
            </div>
        </div>
        <!--end::Card-->
         <!--begin::Fees-->
         <div class="card card-custom mt-6 <?php echo ($ReturnStatus)?'card-collapse':'' ?> " id="cardNotes">
            <div class="card-header ">
                <div class="card-title">
                    <?php if ($ClientNotes!=''){ ?>
                        <h3 class="card-label" style="color: orange">
                            Client Notes
                        </h3>
                        
                    <?php }else{ ?>
                        <h3 class="card-label">
                            Client Notes
                        </h3>
                    <?php }?>
                </div>
                <div class="card-toolbar">
                    <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-3 clsBtnOpenForm" data-employee-type="Director" data-toggle="tooltip" title="Open Doc Panel">
                        <i class="ki ki-plus icon-nm"></i>
                    </a>
                    <a href="#" class="btn btn-icon btn-sm btn-circle btn-toggle-card btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body pt-5" id="cardNotesBody"  <?php echo ($ReturnStatus)?$hideBody:''?>>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">
                            <div class="col-lg-1"></div>                                
                            <div class="col-lg-10">
                                <textarea cols="15" rows="8" name="Clientnote" id="Clientnote" style="width:100%" class="form-control"><?php echo $ClientNotes;?></textarea>
                            </div> 
                            <div class="col-lg-1"></div> 
                        </div> 
                    </div>
                </div> 
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-7"> 
                                <label ></label>
                            </div>
                            <div class="col-lg-4">
                                <a href="javascript:;" class="btn btn-fenero-green font-weight-bolder width-100 height-60 pt-5" id="btnNote">
                                    Save Notes
                                </a>
                            </div>
                            <div class="col-lg-1"></div> 
                        </div> 
                    </div>
                </div>
            </div>
        </div>
        <div class="card card-custom mt-6 <?php echo ($ReturnStatus == 'Checklist Outstanding' || $ReturnStatus == 'Checklist Received' || $ReturnStatus == 'Outstanding Fees')?'':' card-collapse' ?> " id="cardFees">
            <div class="card-header ">
                <div class="card-title">
                    <h3 class="card-label"> 
                        Outstanding Fees Check
                    </h3>
                    <?php if($returns->OutstandingFeesAt && ($returns->OutstandingFeesAt != '' || $returns->OutstandingFeesAt != '0000-00-00 00:00:00')){?>
                        <h3 class="card-label rightLabel"> 
                           (<?php echo sqlToDate($returns->OutstandingFeesAt); ?>)
                        </h3>
                    <?php } ?>
                </div>
                <div class="card-toolbar">
                    <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-3 clsBtnOpenForm" data-employee-type="Director" data-toggle="tooltip" title="Open Doc Panel">
                        <i class="ki ki-plus icon-nm"></i>
                    </a>
                    <a href="#" class="btn btn-icon btn-sm btn-circle btn-toggle-card btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body pt-5" id="cardFeesBody" <?php echo ($ReturnStatus == 'Checklist Outstanding' || $ReturnStatus == 'Checklist Received'|| $ReturnStatus == 'Outstanding Fees')?'':$hideBody ?>>
                
                
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Outstanding Fees</label>
                            </div>
                            <div class="col-lg-4">
                                <?=form_dropdown('OutstandingFees',$yesornobit,$OutstandingFees,$outstandingfeesAttr); ?>
                            </div> 
                        </div> 
                    </div>
                </div> 
                <div class="row mb-6 mt-0 feerelated" id="feeAmount" <?php if($OutstandingFees == 0){ ?> style="display: none;" <?php } ?>>
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Fee Amount</label>
                            </div>
                            <div class="col-lg-4">
                                <?=generateFormInput('FeeAmount', $FeeAmount, '','text', 'form-control')?>
                            </div> 
                        </div> 
                    </div>
                </div> 

                <?php //if(in_array('ITAX_PRIVILEGED_USER',$roles)){ ?>
                <div class="row mb-6 mt-0 feerelated" id="feeAmount" <?php if($OutstandingFees == 0){ ?> style="display: none;" <?php } ?>>
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label for="overridefee" >Override outstanding fees blocking</label>
                            </div>
                            <div class="col-lg-4">
                                <input type="checkbox" id="overridefee" name="overridefee" <?php if($overridefee == 1){ ?> checked <?php } ?> value="1">
                            </div> 
                        </div> 
                    </div>
                </div> 
                <?php //} ?>


                <div class="row mb-6 mt-0 feerelated" id="feedoc" <?php if($OutstandingFees == 0){ ?> style="display: none;" <?php } ?>>
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Fees Statement</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="FEES_STATEMENT" href="javascript:;" class="btn btn-primary width-50 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_FEES_STATEMENT" class="pull-right">
                                    <?php if($FEES_STATEMENT){  ?>
                                        files uploaded(<?=$docUploaded['FEES_STATEMENT']?>)
                                    <?php } ?>
                                </span>
                            </div> 
                        </div> 
                    </div>
                </div> 
               
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6"> 
                                <label ></label>
                            </div>
                            <div class="col-lg-4">
                                <a href="javascript:;" class="btn btn-fenero-green font-weight-bolder width-100 height-60 pt-5" id="btnFee">
                                    Save
                                </a>
                            </div>
                        </div> 
                    </div>
                </div>

            </div>
        </div>
        <!--end::Fees-->



        <!--begin::Pre Return Tasks-->
        <div class="card card-custom mt-6 <?php echo ($ReturnStatus != 'Checklist Received')?' card-collapse':'' ?> " id="cardPreReturnTasks">
            <div class="card-header ">
                <div class="card-title">
                    <h3 class="card-label"> 
                        Pre Return Tasks
                    </h3>
                    <?php if($returns->PrepTasksCompletedAt && ($returns->PrepTasksCompletedAt != '' || $returns->PrepTasksCompletedAt != '0000-00-00 00:00:00')){?>
                        <h3 class="card-label rightLabel"> 
                            (<?php echo sqlToDate($returns->PrepTasksCompletedAt); ?>)
                        </h3>
                    <?php } ?>
                </div>
                <div class="card-toolbar">
                    <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-3 clsBtnOpenForm" data-employee-type="Director" data-toggle="tooltip" title="Open Doc Panel">
                        <i class="ki ki-plus icon-nm"></i>
                    </a>
                    <a href="#" class="btn btn-icon btn-sm btn-circle btn-toggle-card btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body pt-5" id="cardPreReturnTasksBody" <?php echo ($ReturnStatus != 'Checklist Received')?$hideBody:'' ?>>
                
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label >Upload Client Tax Credit Certificate(s)</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="TAX_CREDIT_CERTIFICATE" href="javascript:;" class="btn btn-primary width-50 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_TAX_CREDIT_CERTIFICATE" class="pull-right">
                                    <?php if($TAX_CREDIT_CERTIFICATE && $TAX_CREDIT_CERTIFICATE != -1){ $preReturnTasks++; ?>
                                        files uploaded(<?=$docUploaded['TAX_CREDIT_CERTIFICATE']?>)
                                    <?php $TAX_CREDIT_CERTIFICATE_COUNT = $docUploaded['TAX_CREDIT_CERTIFICATE'];}else{ $TAX_CREDIT_CERTIFICATE_COUNT = 0;}?>
                                </span>
                                <input type="hidden" name="TAX_CREDIT_CERTIFICATE" id="TAX_CREDIT_CERTIFICATE" value="<?=$TAX_CREDIT_CERTIFICATE_COUNT?>">
                            </div> 
                            <div class="col-lg-3">
                                <input type="checkbox" name="TAX_CREDIT_CERTIFICATE_UNAVAILABLE" id="TAX_CREDIT_CERTIFICATE_UNAVAILABLE" <?php if ($returns->TAX_CREDIT_CERTIFICATE == -1 ) echo 'checked="checked"'?>>&nbsp;&nbsp;<label>Document Unavailable</label>
                            </div>
                        </div> 
                    </div>
                </div> 
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label >Employment Income Summary</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="EMPLOYMENT_INCOME_SUMMARY" href="javascript:;" class="btn btn-primary width-50 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_EMPLOYMENT_INCOME_SUMMARY" class="pull-right">
                                    <?php if($EMPLOYMENT_INCOME_SUMMARY && $EMPLOYMENT_INCOME_SUMMARY != -1){ $preReturnTasks++; ?>
                                        files uploaded(<?=$docUploaded['EMPLOYMENT_INCOME_SUMMARY']?>)
                                    <?php $EMPLOYMENT_INCOME_SUMMARY_COUNT = $docUploaded['EMPLOYMENT_INCOME_SUMMARY'];}else{ $EMPLOYMENT_INCOME_SUMMARY_COUNT = 0;}?>
                                </span>
                                <input type="hidden" name="EMPLOYMENT_INCOME_SUMMARY" id="EMPLOYMENT_INCOME_SUMMARY" value="<?=$EMPLOYMENT_INCOME_SUMMARY_COUNT?>">
                            </div> 
                            <div class="col-lg-3">
                                <input type="checkbox" name="EMPLOYMENT_INCOME_SUMMARY_UNAVAILABLE" id="EMPLOYMENT_INCOME_SUMMARY_UNAVAILABLE" <?php if ($returns->EMPLOYMENT_INCOME_SUMMARY == -1 ) echo 'checked="checked"'?>>&nbsp;&nbsp;<label>Document Unavailable</label>
                            </div>
                        </div> 
                    </div>
                </div> 
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label >Upload Search4Less Report</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="SEARCH_FOR_LESSREPORT" href="javascript:;" class="btn btn-primary width-50 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_SEARCH_FOR_LESSREPORT" class="pull-right">
                                <?php if($SEARCH_FOR_LESSREPORT && $SEARCH_FOR_LESSREPORT != -1){ $preReturnTasks++; ?>
                                    files uploaded(<?=$docUploaded['SEARCH_FOR_LESSREPORT']?>)
                                <?php } ?>
                                    </span>
                            </div> 
                            <div class="col-lg-3">
                                <input type="checkbox" name="SEARCH_FOR_LESSREPORT_UNAVAILABLE" id="SEARCH_FOR_LESSREPORT_UNAVAILABLE" <?php if ($returns->SEARCH_FOR_LESSREPORT == -1 ) echo 'checked="checked"'?>>&nbsp;&nbsp;<label>Document Unavailable</label>
                            </div>
                        </div> 
                    </div>
                </div> 
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label >Upload Pre-Populated Form 11</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="PREPOPULATED_FORM11" href="javascript:;" class="btn btn-primary width-50 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_PREPOPULATED_FORM11" class="pull-right">
                                <?php if($PREPOPULATED_FORM11 && $PREPOPULATED_FORM11 != -1){ $preReturnTasks++; ?>                                    
                                    files uploaded(<?=$docUploaded['PREPOPULATED_FORM11']?>)
                                <?php } ?>
                                </span>
                            </div>
                            <div class="col-lg-3">
                                <input type="checkbox" name="PREPOPULATED_FORM11_UNAVAILABLE" id="PREPOPULATED_FORM11_UNAVAILABLE" <?php if ($returns->PREPOPULATED_FORM11 == -1 ) echo 'checked="checked"'?>>&nbsp;&nbsp;<label>Document Unavailable</label>
                            </div>
                        </div> 
                    </div>
                </div>
                 <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label >Agent Link Upload</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="AGENT_LINK_FORM" href="javascript:;" class="btn btn-warning width-30 font-weight-bolder mr-3 downloadFile">Open</a>
                                <a id="" data-type="AGENT_LINK_FORM" href="javascript:;" class="btn btn-primary width-30 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_AGENT_LINK_FORM" class="pull-right">
                                <?php if($AGENT_LINK_FORM){ $workCommencement++; ?>
                                    files uploaded(<?=$docUploaded['AGENT_LINK_FORM']?>)
                                <?php } ?>
                                </span>
                            </div>
                        </div> 
                    </div> 
                </div>
                  <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label >Charges and payments</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="CHARGES_AND_PAYMENTS" href="javascript:;" class="btn btn-primary width-50 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_CHARGES_AND_PAYMENTS" class="pull-right">
                                <?php if($CHARGES_AND_PAYMENTS && $CHARGES_AND_PAYMENTS != -1){ $preReturnTasks++; ?>                                    
                                    files uploaded(<?=$docUploaded['CHARGES_AND_PAYMENTS']?>)
                                <?php } ?>
                                </span>
                            </div>
                            <div class="col-lg-3">
                                <input type="checkbox" name="CHARGES_AND_PAYMENTS_UNAVAILABLE" id="CHARGES_AND_PAYMENTS_UNAVAILABLE" <?php if ($returns->CHARGES_AND_PAYMENTS == -1 ) echo 'checked="checked"'?>>&nbsp;&nbsp;<label>Document Unavailable</label>
                            </div>
                        </div> 
                    </div>
                </div> 
<!--
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Upload Long Checklist</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="LONG_CHECKLIST" href="javascript:;" class="btn btn-primary width-50 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_LONG_CHECKLIST" class="pull-right">
                                <?php if($LONG_CHECKLIST){ $preReturnTasks++; ?>                                    
                                    files uploaded(<?=$docUploaded['LONG_CHECKLIST']?>)
                                <?php } ?>
                                </span>
                            </div> 
                        </div> 
                    </div>
                </div> 

                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Upload Short Checklist</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="SHORT_CHECKLIST" href="javascript:;" class="btn btn-primary width-50 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_SHORT_CHECKLIST" class="pull-right">
                                <?php if($SHORT_CHECKLIST){ $preReturnTasks++; ?>                                    
                                    files uploaded(<?=$docUploaded['SHORT_CHECKLIST']?>)
                                <?php } ?>
                                </span>
                            </div>
                        </div> 
                    </div>
                </div>
!-->
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label >Date confirmed client has valid tax registration for tax year</label>
                            </div>
                            <div class="col-lg-4">
                                <?=generateFormInput('ClientConfirmedDate', $ClientConfirmedDate, '','text', 'form-control clsDateBasic')?>
                            </div> 
                        </div> 
                    </div>
                </div>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label ><b>Client IBAN</b></label>
                            </div>
                            <div class="col-lg-4">
                                <?php 
                                    $readOnly    = false;
                                    if($ReturnClientSource == 'UMBRELLA'){ 
                                       $readOnly = true;
                                    }
                                ?>
                                <?=generateFormInput('ClientIBAN', $ClientIBAN, '','text', 'form-control ', 'ClientIBAN',$readOnly)?>
                            </div>
                            <div class="col-lg-3">
                                <?php if($ReturnClientSource != 'UMBRELLA'){  ?>
                                <input type="checkbox" name="CLIENTBANK_UNAVAILABLE" id="CLIENTBANK_UNAVAILABLE" >&nbsp;&nbsp;<label>None Available</label>
                                <?php } ?>
                            </div> 
                        </div> 
                    </div>
                </div> 
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label ><b>Client BIC</b></label>
                            </div>
                            <div class="col-lg-4">
                                <?=generateFormInput('ClientBIC', $ClientBIC, '','text', 'form-control ', 'ClientBIC', $readOnly)?>
                            </div> 
                        </div> 
                    </div>
                </div>  
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5"> 
                                <input type="hidden" name="preReturnTasks" id="preReturnTasks" value="<?=$preReturnTasks?>"> 
                                <label ></label>
                            </div>
                            <div class="col-lg-4">
                                <a href="javascript:;" class="btn btn-fenero-green font-weight-bolder width-100 height-60 pt-5" id="btnPrepTasksCompleted">
                                    Mark as Complete
                                </a>
                            </div>
                        </div> 
                    </div>
                </div>

            </div>
        </div>
        <!--end::Pre Return Tasks-->
        <!--begin:: Work Commencement-->
        <div class="card card-custom mt-6 <?php echo ($ReturnStatus != 'Prep Tasks Completed')?' card-collapse':'' ?>" id="cardWorkCommencement">
            <div class="card-header ">
                <div class="card-title">
                    <h3 class="card-label"> 
                        Work Commencement
                    </h3>
                    <?php if($returns->ReadyforReviewAt && ($returns->ReadyforReviewAt != '' || $returns->ReadyforReviewAt != '0000-00-00 00:00:00')){?>
                        <h3 class="card-label rightLabel"> 
                            (<?php echo sqlToDate($returns->ReadyforReviewAt); ?>)
                        </h3>
                    <?php } ?>
                </div>
               <div class="card-toolbar">
                    <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-3 clsBtnOpenForm" data-employee-type="Director" data-toggle="tooltip" title="Open Doc Panel">
                        <i class="ki ki-plus icon-nm"></i>
                    </a>
                    <a href="#" class="btn btn-icon btn-sm btn-circle btn-toggle-card btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body pt-5" id="cardWorkCommencementBody" <?php echo ($ReturnStatus != 'Prep Tasks Completed')?$hideBody:'' ?>>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label >Fee for Return (ex VAT)</label>
                            </div>
                            <div class="col-lg-2">
                                <?=generateFormInput('FeeReturn',$FeeReturn, '','text', 'form-control','FeeReturn')?>
                            </div>
                            <div class="col-lg-2">
                                <input type="checkbox" name="Nofee" id="Nofee" <?php if ($returns->FeeCharged== 0 ) echo 'checked="checked"'?>>&nbsp;&nbsp;<label>No fee applicable</label>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label >Open Client Working Papers</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="CLIENT_WORKING_PAPERS" href="javascript:;" class="btn btn-warning width-30 font-weight-bolder mr-3 downloadFile">Open</a>
                                <a id="" data-type="CLIENT_WORKING_PAPERS" href="javascript:;" class="btn btn-primary width-30 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_CLIENT_WORKING_PAPERS" class="pull-right">
                                <?php if($CLIENT_WORKING_PAPERS){ $workCommencement++; ?>
                                    files uploaded(<?=$docUploaded['CLIENT_WORKING_PAPERS']?>)
                                <?php } ?>
                                </span>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label >Open Client Advice Letter</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="CLIENT_ADVICE_LETTER" href="javascript:;" class="btn btn-warning width-30 font-weight-bolder mr-3 downloadFile">Open</a>
                                <a id="" data-type="CLIENT_ADVICE_LETTER" href="javascript:;" class="btn btn-primary width-30 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_CLIENT_ADVICE_LETTER" class="pull-right">
                                <?php if($CLIENT_ADVICE_LETTER){ $workCommencement++; ?>
                                    files uploaded(<?=$docUploaded['CLIENT_ADVICE_LETTER']?>)
                                <?php } ?>
                                </span>
                            </div>
                            <div class="col-lg-3">
                                <input type="checkbox" name="CLIENT_ADVICE_LETTER_UNAVAILABLE" id="CLIENT_ADVICE_LETTER_UNAVAILABLE" <?php if ($returns->CLIENT_ADVICE_LETTER == -1 ) echo 'checked="checked"'?>>&nbsp;&nbsp;<label>Document Unavailable</label>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label >Upload Draft Form 11</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="DRAFT_FORM_11" href="javascript:;" class="btn btn-primary width-65 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_DRAFT_FORM_11" class="pull-right">
                                <?php if($DRAFT_FORM_11){ $workCommencement++; ?>
                                    files uploaded(<?=$docUploaded['DRAFT_FORM_11']?>)
                                <?php } ?>
                                </span>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label >Other Document Upload</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="WORK_COMMENCEMENT_OTHER_DOC" href="javascript:;" class="btn btn-primary width-65 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_WORK_COMMENCEMENT_OTHER_DOC" class="pull-right">
                                <?php if($WORK_COMMENCEMENT_OTHER_DOC){ $workCommencement++; ?>
                                    files uploaded
                                <?php } ?>
                                </span>
                            </div>
                            <div class="col-lg-3">
                                <?=form_dropdown('OtherDocumentType',$OtherDocTypedd,$WORK_COMMENCEMENT_OTHER_DOC,$OtherDocTypeAttr); ?>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row"> 
                            <div class="col-lg-5">  
                                <label >Updated ROS Form 11</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="UPDATED_ROS_FORM_11" href="javascript:;" class="btn btn-primary width-65 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_UPDATED_ROS_FORM_11" class="pull-right">
                                <?php if($UPDATED_ROS_FORM_11){ $workCommencement++; ?>
                                    files uploaded(<?=$docUploaded['UPDATED_ROS_FORM_11']?>)
                                <?php } ?>
                                </span>
                            </div> 
                        </div>
                    </div>
                </div>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row"> 
                            <div class="col-lg-5"> 
                                <label >Return Type</label>
                            </div>
                            <div class="col-lg-4">
                                <?=form_dropdown('ReturnType',$ReturnTypedd,$ReturnType,$ReturnTypeAttr); ?>
                            </div>
                        </div> 
                    </div>
                </div>

                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row" id="ReturnOutcomeParentContainer">                                
                            <div class="col-lg-5">  
                                <label >Return Outcome</label>
                            </div>
                            <div class="<?php if($CoverEmailTemplate == '' || $CoverEmailTemplate == 'NoLiRe'){ ?> col-lg-4 <?php }else{ ?>  col-lg-2 <?php } ?>" id="ReturnOutcomeContainer">
                                <?=form_dropdown('ReturnOutcome',$coverEmailTemplatedd,$CoverEmailTemplate,$ReturnOutcomeAttr); ?>
                            </div>
                            <div class="col-lg-2" id="ReturnOutcomeAmountContainer" <?php if($CoverEmailTemplate == '' || $CoverEmailTemplate == 'NoLiRe'){ ?> style="display:none;" <?php } ?>>
                                <?=generateFormInput('ReturnOutcomeAmount', $ReturnOutcomeAmount, '','text', 'form-control')?>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label >Preliminary Tax Applicable </label>
                            </div>
                            <div class="col-lg-4">
                                <?=form_dropdown('PreliminaryTaxApplicable',$yesorno,$PreliminaryTaxApplicable,$PreliminaryTaxApplicableAttr); ?>
                            </div> 
                        </div> 
                    </div>
                </div>
                <div id="PreliminaryTaxRelated" style="display: none;">
                    <div class="row mb-6 mt-0">
                        <div class="col-12">
                            <div class="form-group row">                                
                                <div class="col-lg-5">  
                                    <label >Preliminary Tax Paid for <?=$ReturnYear?></label>
                                </div>
                                <div class="col-lg-4">
                                    <?=generateFormInput('PreliminaryTax', $PreliminaryTax, '','text', 'form-control')?>
                                </div> 
                            </div> 
                        </div>
                    </div>
                    <div class="row mb-6 mt-0">
                        <div class="col-12">
                            <div class="form-group row">                                
                                <div class="col-lg-5">  
                                    <label ><?=$ReturnYear?> Balance of Tax Payable</label>
                                </div>
                                <div class="col-lg-4">
                                    <?=generateFormInput('BalanceTaxPayable', $BalanceTaxPayable, '','text', 'form-control','BalanceTaxPayable',true)?>
                                </div> 
                            </div> 
                        </div>
                    </div>
                    <div class="row mb-6 mt-0">
                        <div class="col-12">
                            <div class="form-group row">                                
                                <div class="col-lg-5">  
                                    <label >Preliminary Tax for <?=$ReturnYear+1?> Due</label>
                                </div>
                                <div class="col-lg-4">
                                    <?=generateFormInput('PreliminaryTaxNext', $PreliminaryTaxNext, '','text', 'form-control')?>
                                </div> 
                            </div> 
                        </div>
                    </div>
                    <div class="row mb-6 mt-0">
                        <div class="col-12">
                            <div class="form-group row">                                
                                <div class="col-lg-5">  
                                    <label >Total Payment Due to Revenue</label>
                                </div>
                                <div class="col-lg-4">
                                    <?=generateFormInput('TotalPaymentDueRevenue', $TotalPaymentDueRevenue, '','text', 'form-control','TotalPaymentDueRevenue',true)?>
                                </div> 
                            </div> 
                        </div>
                    </div>
                    <div class="row mb-6 mt-0">
                        <div class="col-12">
                            <div class="form-group row">                                
                                <div class="col-lg-5">  
                                    <label >Net Position</label>
                                </div>
                                <div class="col-lg-4">
                                    <?=generateFormInput('NetPosition', $NetPosition, '','text', 'form-control','NetPosition',true)?>
                                </div> 
                            </div> 
                        </div>
                    </div>
                </div>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <label >Select relevant cover email template</label>
                            </div>
                            <div class="col-lg-4">
                                <?=form_dropdown('CoverEmailTemplate',$coverEmailTemplatedd,$CoverEmailTemplate,$coverEmailTemplateAttr); ?>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row"> 
                            <div class="col-lg-5">  
                                <label >Is deregistration from Income Tax required? </label>
                            </div>
                            <div class="col-lg-4">
                                <?=form_dropdown('deregistrationfromIncome',$yesornoin,$deregistrationfromIncome,$deregistrationfromIncomeAttr); ?>
                            </div> 
                        </div> 
                    </div>
                </div>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-5">  
                                <input type="hidden" name="workCommencement" id="workCommencement" value="<?=$workCommencement?>"> 
                                <label ></label>
                            </div>
                            <div class="col-lg-4">
                                <a href="javascript:" class="btn btn-fenero-green font-weight-bolder width-100 height-60 pt-5" id="btnWorkCommencement">
                                    Mark as "Ready for Review"
                                </a>
                            </div>
                        </div> 
                    </div>
                </div>

            </div>
        </div>
        <!--end:: Work Commencement-->

        <!--begin::Card Review-->
        <div class="card card-custom mt-6 <?php echo ($ReturnStatus != 'Ready for Review')?' card-collapse':'' ?>" id="cardReview">
            <div class="card-header ">
                <div class="card-title">
                    <h3 class="card-label"> 
                        Review
                    </h3>
                    <?php if($returns->ReviewActionPointsAt && ($returns->ReviewActionPointsAt != '' || $returns->ReviewActionPointsAt != '0000-00-00 00:00:00')){?>
                        <h3 class="card-label rightLabel"> 
                            (<?php echo sqlToDate($returns->ReviewActionPointsAt); ?>)
                        </h3>
                    <?php } ?>
                </div>
               <div class="card-toolbar">
                    <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-3 clsBtnOpenForm" data-employee-type="Director" data-toggle="tooltip" title="Open Doc Panel">
                        <i class="ki ki-plus icon-nm"></i>
                    </a>
                    <a href="#" class="btn btn-icon btn-sm btn-circle btn-toggle-card  btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body pt-5" id="cardReviewBody" <?php echo ($ReturnStatus != 'Ready for Review')?$hideBody:'' ?>>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="row mb-6 mt-0">
                            <div class="col-12">
                                <div class="form-group row" id="ReturnOutcomeParentContainer2">                                
                                    <div class="col-lg-5">  
                                        <label >Return Outcome</label>
                                    </div>
                                    <div class="<?php if($CoverEmailTemplate2 == '' || $CoverEmailTemplate2 == 'NoLiRe'){ ?> col-lg-4 <?php }else{ ?>  col-lg-2 <?php } ?>" id="ReturnOutcomeContainer2">
                                        <?=form_dropdown('ReturnOutcome2',$coverEmailTemplatedd,$CoverEmailTemplate2,$ReturnOutcomeAttr2); ?>
                                    </div>
                                    <div class="col-lg-2" id="ReturnOutcomeAmountContainer2" <?php if($CoverEmailTemplate2 == '' || $CoverEmailTemplate2 == 'NoLiRe'){ ?> style="display:none;" <?php } ?>>
                                        <?=generateFormInput('ReturnOutcomeAmount2', $ReturnOutcomeAmount2, '','text', 'form-control')?>
                                    </div>
                                </div> 
                            </div>
                        </div>
                        <div class="row mb-6 mt-0">
                            <div class="col-12">
                                <div class="form-group row">                                
                                    <div class="col-lg-5">  
                                        <label >Preliminary Tax Applicable </label>
                                    </div>
                                    <div class="col-lg-4">
                                        <?=form_dropdown('PreliminaryTaxApplicable2',$yesorno,$PreliminaryTaxApplicable2,$PreliminaryTaxApplicableAttr2); ?>
                                    </div> 
                                </div> 
                            </div>
                        </div>
                        <div id="PreliminaryTaxRelatedReview" style="display: none;">
                            <div class="row mb-6 mt-0">
                                <div class="col-12">
                                    <div class="form-group row">                                
                                        <div class="col-lg-5">  
                                            <label >Preliminary Tax Paid for <?=$ReturnYear?></label>
                                        </div>
                                        <div class="col-lg-4">
                                            <?=generateFormInput('PreliminaryTaxReview', $PreliminaryTaxReview, '','text', 'form-control')?>
                                        </div> 
                                    </div> 
                                </div>
                            </div>
                            <div class="row mb-6 mt-0">
                                <div class="col-12">
                                    <div class="form-group row">                                
                                        <div class="col-lg-5">  
                                            <label ><?=$ReturnYear?> Balance of Tax Payable</label>
                                        </div>
                                        <div class="col-lg-4">
                                            <?=generateFormInput('BalanceTaxPayableReview', $BalanceTaxPayableReview, '','text', 'form-control','BalanceTaxPayableReview',true)?>
                                        </div> 
                                    </div> 
                                </div>
                            </div>
                            <div class="row mb-6 mt-0">
                                <div class="col-12">
                                    <div class="form-group row">                                
                                        <div class="col-lg-5">  
                                            <label >Preliminary Tax for <?=$ReturnYear+1?> Due</label>
                                        </div>
                                        <div class="col-lg-4">
                                            <?=generateFormInput('PreliminaryTaxNextReview', $PreliminaryTaxNextReview, '','text', 'form-control')?>
                                        </div> 
                                    </div> 
                                </div>
                            </div>
                            <div class="row mb-6 mt-0">
                                <div class="col-12">
                                    <div class="form-group row">                                
                                        <div class="col-lg-5">  
                                            <label >Total Payment Due to Revenue</label>
                                        </div>
                                        <div class="col-lg-4">
                                            <?=generateFormInput('TotalPaymentDueRevenueReview', $TotalPaymentDueRevenueReview, '','text', 'form-control','TotalPaymentDueRevenueReview',true)?>
                                        </div> 
                                    </div> 
                                </div>
                            </div>
                            <div class="row mb-6 mt-0">
                                <div class="col-12">
                                    <div class="form-group row">                                
                                        <div class="col-lg-5">  
                                            <label >Net Position</label>
                                        </div>
                                        <div class="col-lg-4">
                                            <?=generateFormInput('NetPositionReview', $NetPositionReview, '','text', 'form-control','NetPositionReview',true)?>
                                        </div> 
                                    </div> 
                                </div>
                            </div>
                        </div>
                        <div class="row mb-6 mt-0">
                            <div class="col-12">
                                <div class="form-group row">                                
                                    <div class="col-lg-5">  
                                        <label >Select relevant cover email template</label>
                                    </div>
                                    <div class="col-lg-4">
                                        <?=form_dropdown('CoverEmailTemplate2',$coverEmailTemplatedd,$CoverEmailTemplate2,$coverEmailTemplateAttr2); ?>
                                    </div>
                                </div> 
                            </div>
                        </div>
                        <div class="row mb-6 mt-0">
                            <div class="col-12">
                                <div class="form-group row"> 
                                    <div class="col-lg-5">  
                                        <label >Is deregistration from Income Tax required? </label>
                                    </div>
                                    <div class="col-lg-4">
                                        <?=form_dropdown('deregistrationfromIncome2',$yesornoin,$deregistrationfromIncome2,$deregistrationfromIncomeAttr2); ?>
                                    </div> 
                                </div> 
                            </div>
                        </div>
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Open Reviewer Notes</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="REVIEWER_NOTES" href="javascript:;" class="btn btn-warning width-30 font-weight-bolder mr-3 downloadFile">Open</a>
                                <a id="" data-type="REVIEWER_NOTES" href="javascript:;" class="btn btn-primary width-30 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_REVIEWER_NOTES" class="pull-right">
                                <?php if($REVIEWER_NOTES){ $Review++; ?>
                                    files uploaded(<?=$docUploaded['REVIEWER_NOTES']?>)
                                <?php } ?>
                                </span>
                            </div>
                        </div> 
                    </div>
                </div>

                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6 right-btn">  
                                <input type="hidden" name="Review" id="Review" value="<?=$Review?>">
                                <a href="javascript:" class="btn btn btn-danger font-weight-bolder height-60 pt-5" id="btnReviewActionPoints">
                                    Mark as "Review Action Points"
                                </a>
                            </div> 
                            <div class="col-lg-3">
                                <a href="javascript:" class="btn btn-warning font-weight-bolder width-100 height-60 pt-5" id="btnPassedReviewNoReview">
                                    Mark as “Passed – No Review Completed"
                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="javascript:" class="btn btn-fenero-green font-weight-bolder width-100 height-60 pt-5" id="btnPassedReview">
                                    Mark as "Passed Review"
                                </a>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
        <!--end::Card Review-->

        <!--begin::Card Issue to Client-->
        <div class="card card-custom mt-6 <?php echo (!in_array($ReturnStatus,array('Passed Review With Notes','Passed Review Without Notes','Passed No Review')))?' card-collapse':'' ?>" id="cardIssuetoClient">
            <div class="card-header ">
                <div class="card-title">
                    <h3 class="card-label"> 
                        Issue to Client
                    </h3>
                    <?php if($returns->SenttoClientAt && ($returns->SenttoClientAt != '' || $returns->SenttoClientAt != '0000-00-00 00:00:00')){?>
                        <h3 class="card-label rightLabel"> 
                            (<?php echo sqlToDate($returns->SenttoClientAt); ?>)
                        </h3>
                    <?php } ?>
                </div>
               <div class="card-toolbar">
                    <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-3 clsBtnOpenForm" data-employee-type="Director" data-toggle="tooltip" title="Open Doc Panel">
                        <i class="ki ki-plus icon-nm"></i>
                    </a>
                    <a href="#" class="btn btn-icon btn-sm btn-circle btn-toggle-card  btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body pt-5" id="cardIssuetoClientBody" <?php echo (!in_array($ReturnStatus,array('Passed Review With Notes','Passed Review Without Notes','Passed No Review')))?$hideBody:'' ?>>
                
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Attach return documents</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="RETURN_DOCUMENTS" href="javascript:;" class="btn btn-danger width-50 font-weight-bolder mr-3 AttachOtherFile">Attach</a>
                                <span id="SPAN_RETURN_DOCUMENTS" class="pull-right">
                                <?php if($RETURN_DOCUMENTS){ $issueToClient++; ?>
                                    files Attached(<?=isset($docUploaded['RETURN_DOCUMENTS'])?$docUploaded['RETURN_DOCUMENTS']:'';?>)
                                <?php } ?>
                                </span>
                            </div>
                        </div> 
                    </div>
                </div>
                <?php if($returns->UpdatedEmailText){?>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Show relevant cover email template</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="ShowEmailText" data-type="" href="javascript:;" class="btn btn-primary width-50 font-weight-bolder mr-3">Show</a>
                            </div>
                        </div> 
                    </div>
                </div>
                <?php }?>
<!--                 <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Upload Draft Form 11</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="SHORT_CHECKLIST" href="javascript:;" class="btn btn-danger width-50 font-weight-bolder mr-3 uploadFile">Attach</a>
                                <?php if($SHORT_CHECKLIST){ $preReturnTasks++; ?><span class="pull-right">files Attached(<?=$docUploaded['SHORT_CHECKLIST']?>)</span><?php } ?>
                            </div>
                            <div class="col-lg-4">
                                <button type="button" class="btn btn-primary width-100 font-weight-bolder mr-3" id="btnsavecompany">
                                    Upload
                                </button>
                            </div>
                        </div> 
                    </div>
                </div>
 -->                
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <input type="hidden" name="issueToClient" id="issueToClient" value="<?=$issueToClient?>">
                                <label ></label>
                            </div>
                            <div class="col-lg-4">
                                <a href="javascript:" class="btn btn-fenero-green font-weight-bolder width-100 height-60 pt-5" id="btnIssuetoClientPreview">
                                    Send to Client
                                </a>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
        <!--end::Card Issue to Client-->

         <!--begin::Card Client Approval & Submission-->
        <div class="card card-custom mt-6 <?php echo ($ReturnStatus != 'Approved by Client')?' card-collapse':'' ?>" id="cardClientApproval">
            <div class="card-header ">
                <div class="card-title">
                    <h3 class="card-label"> 
                        Client Approval & Submission
                    </h3>
                    <?php if($returns->FiledwithRevenueAt && ($returns->FiledwithRevenueAt != '' || $returns->FiledwithRevenueAt != '0000-00-00 00:00:00')){?>
                        <h3 class="card-label rightLabel"> 
                            (<?php echo sqlToDate($returns->FiledwithRevenueAt); ?>)
                        </h3>
                    <?php } ?>
                </div>
               <div class="card-toolbar">
                    <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-3 clsBtnOpenForm" data-employee-type="Director" data-toggle="tooltip" title="Open Doc Panel">
                        <i class="ki ki-plus icon-nm"></i>
                    </a>
                    <a href="#" class="btn btn-icon btn-sm btn-circle btn-toggle-card  btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body pt-5" id="cardClientApprovalBody" <?php echo ($ReturnStatus != 'Approved by Client')?$hideBody:'' ?>>
            <?php if($ApprovalType){ ?>     

                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Approval Instruction</label>
                            </div>
                            <?php if($ApprovalType == 'File & Pay'){
                                if($FileAndPayApprovalType == 0){
                                ?>
                                    <div class="col-lg-4">
                                        <span>File & Pay</span>
                                    </div> 
                                <?php }else{ ?>
                                    <div class="col-lg-3" style="padding-top: 8px;">
                                            <span>File & Pay - Alternative Amount</span>
                                    </div>
                                    <div class="col-lg-2">
                                            <?=generateFormInput('FileAndPayAlternateAmount', $FileAndPayAlternateAmount, '','text', 'form-control')?>
                                    </div>
                                    <?php }?>
                                <?php }else{?>
                                <div class="col-lg-4">
                                    <span>File Only</span>
                                </div>
                                <?php } ?>
                        </div> 
                    </div>
                </div>

                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Payment Date</label>
                            </div>
                            <div class="col-lg-4">
                                <?php if($ApprovalType == 'File & Pay'){?>
                                    <span><?=$PaymentDateByClient?></span>
                                <?php }else{?>
                                    <span>NA</span>
                                <?php } ?>
                            </div> 
                        </div> 
                    </div>
                </div>
            <?php } ?>

                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Upload Revenue Acknowledgement </label>
                            </div>

                            <div class="col-lg-4">
                                <a id="" data-type="REVENUE_ACKNOWLEDGEMENT" href="javascript:;" class="btn btn-primary width-65 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_REVENUE_ACKNOWLEDGEMENT" class="pull-right">
                                <?php if($REVENUE_ACKNOWLEDGEMENT){ $clientApproval++; ?>
                                    files uploaded(<?=$docUploaded['REVENUE_ACKNOWLEDGEMENT']?>)
                                <?php } ?>
                                </span>
                            </div>
                            
                        </div> 
                    </div>
                </div> 

                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Upload Statement of Net Liability / Payment Confirmation</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="NET_LIABILITY_STATEMENT" href="javascript:;" class="btn btn-primary width-65 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_NET_LIABILITY_STATEMENT" class="pull-right">
                                <?php if($NET_LIABILITY_STATEMENT){ $clientApproval++; ?>
                                    files uploaded(<?=$docUploaded['NET_LIABILITY_STATEMENT']?>)
                                <?php } ?>
                                </span>
                            </div>
                        </div> 
                    </div>
                </div> 

                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Date Approval Received</label>
                            </div>
                            <div class="col-lg-4">
                                <?=generateFormInput('DateApprovalReceived', $DateApprovalReceived, '','text', 'form-control clsDateBasic')?>
                            </div> 
                        </div> 
                    </div>
                </div>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <input type="hidden" name="clientApproval" id="clientApproval" value="<?=$clientApproval?>">
                                <label ></label>
                            </div>
                            <div class="col-lg-4">
                                <a href="javascript:;" class="btn btn-fenero-green font-weight-bolder width-100 height-60 pt-5" id="btnClientApprovalPreview">
                                    Send to Client
                                </a>
                            </div>
                        </div> 
                    </div>
                </div>


            </div>
        </div>
        <!--end::Card Client Approval & Submission-->

         <!--begin::Card Post Filing Tasks-->
        <div class="card card-custom mt-6 <?php echo ($ReturnStatus != 'Filed with Revenue')?' card-collapse':'' ?>" id="cardPostFiling">
            <div class="card-header ">
                <div class="card-title">
                    <h3 class="card-label"> 
                        Post Filing Tasks
                    </h3>
                    <?php if($returns->PostFilingTaskCompletedAt && ($returns->PostFilingTaskCompletedAt != '' || $returns->PostFilingTaskCompletedAt != '0000-00-00 00:00:00')){?>
                        <h3 class="card-label rightLabel"> 
                            (<?php echo sqlToDate($returns->PostFilingTaskCompletedAt); ?>)
                        </h3>
                    <?php } ?>
                </div>
                <div class="card-toolbar">
                    <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-3 clsBtnOpenForm" data-employee-type="Director" data-toggle="tooltip" title="Open Doc Panel">
                        <i class="ki ki-plus icon-nm"></i>
                    </a>
                    <a href="#" class="btn btn-icon btn-sm btn-circle btn-toggle-card  btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body pt-5" id="cardPostFilingBody" <?php echo ($ReturnStatus != 'Filed with Revenue')?$hideBody:'' ?>>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Upload Revenue Assessment</label>
                            </div>
                            <div class="col-lg-4">
                                <a id="" data-type="REVENUE_ASSESSMENT" href="javascript:;" class="btn btn-primary width-65 font-weight-bolder mr-3 uploadFile">Upload</a>
                                <span id="SPAN_REVENUE_ASSESSMENT" class="pull-right">
                                <?php if($REVENUE_ASSESSMENT){ $postFilingTasks++; ?>
                                    files uploaded(<?=$docUploaded['REVENUE_ASSESSMENT']?>)
                                <?php } ?>
                                </span>
                            </div>
                        </div> 
                    </div>
                </div> 
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Does Revenue Assessment agree to filed Form 11</label>
                            </div>
                            <div class="col-lg-4">
                                <?=form_dropdown('filedForm11',$yesorno,$filedForm11,$filedForm11Attr); ?>
                            </div> 
                        </div> 
                    </div>
                </div> 
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6 right-btn">  
                                <input type="hidden" name="postFilingTasks" id="postFilingTasks" value="<?=$postFilingTasks?>">
                                <div id="actnRequired" class="col-lg-6 pull-right disable-Cursor" >
                                    <a href="javascript:;" class="btn btn-danger font-weight-bolder height-60 pt-5 disabled" id="btnActionRequired">
                                       Assign as "Action Required"
                                    </a>
                                </div>
                                
                            </div>
                            <div class="col-lg-4">
                                <div id="sntClient" class="col-lg-6 pull-left disable-Cursor" >
                                    <a href="javascript:;" class="btn btn-fenero-green font-weight-bolder width-100 height-60 pt-5 disabled" id="btnSendToClientPreview">
                                        Send to Client
                                    </a>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
        <!--end::Card Post Filing Tasks-->

        <!--begin::Card Invoicing-->
        <div class="card card-custom mt-6 <?php echo ($ReturnStatus != 'Post Filing Task Completed')?' card-collapse':'' ?>" id="cardInvoicing">
            <div class="card-header ">
                <div class="card-title">
                    <h3 class="card-label"> 
                        Invoicing
                    </h3>
                    <?php if($returns->InvoicingCompleteAt && ($returns->InvoicingCompleteAt != '' || $returns->InvoicingCompleteAt != '0000-00-00 00:00:00')){?>
                        <h3 class="card-label rightLabel"> 
                            (<?php echo sqlToDate($returns->InvoicingCompleteAt); ?>)
                        </h3>
                    <?php } ?>
                </div>
                <div class="card-toolbar">
                    <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-3 clsBtnOpenForm" data-employee-type="Director" data-toggle="tooltip" title="Open Doc Panel">
                        <i class="ki ki-plus icon-nm"></i>
                    </a>
                    <a href="#" class="btn btn-icon btn-sm btn-circle   btn-toggle-card btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body pt-5" id="cardInvoicingBody" <?php echo ($ReturnStatus != 'Post Filing Task Completed')?$hideBody:'' ?>>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6"> 
                                <label id="FeeChargedlabel">Fee to be charged (ex VAT)</label>
                            </div>
                            <div class="col-lg-4">
                                <?=generateFormInput('FeeCharged', $FeeCharged, '','text', 'form-control','',true);?>
                            </div> 
                        </div> 
                    </div>
                </div> 
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Issue invoice to umbrella company or directly to client</label>
                            </div>
                            <div class="col-lg-4">
                                <?=form_dropdown('InvoiceType',$Type,$InvoiceType,$TypeAttribute); ?>
                            </div> 
                        </div> 
                    </div>
                </div> 
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label >Date Invoice Issued</label>
                            </div>
                            <div class="col-lg-4">
                                <?=generateFormInput('InvoiceIssuedDate', $InvoiceIssuedDate, '','text', 'form-control clsDateBasic')?>
                            </div> 
                        </div> 
                    </div>
                </div> 

                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row">                                
                            <div class="col-lg-6">  
                                <label ></label>
                            </div>
                            <div class="col-lg-4">
                                <a href="javascript:;" class="btn btn-fenero-green font-weight-bolder width-100 height-60 pt-5" id="btnInvoicing">
                                    Mark as Complete
                                </a>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
        <!--end::Card Invoicing-->


        
        <!--begin::upload Modal-->
        <div class="modal fade" id="uploadModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" >

            <div class="modal-dialog modal-dialog-centered"  style="max-width: 850px!important;" role="document">

                <div class="modal-content">

                    <div class="modal-header">
                        <h3 class="modal-title text-primary bold " id="uploadModalTitle"></h3>
                        <button type="button" class="btn btn-xs btn-icon btn-light btn-hover-primary" data-dismiss="modal" aria-label="Close" id="ModalClose">
                            <i aria-hidden="true" class="ki ki-close icon-xs"></i>
                        </button>
                       <!--  <p class="grey-font font-12 descriptiveText">Include descriptive text on what this is.</p>  -->

                    </div>

                    <div class="modal-body">
                        <div class = "col-lg-12 clsContainer" id="InvoiceContainer" data-prefix="Invoice">                   

                            <div class="row">
                                <div class="col-lg-4">
                                    <!--begin::Card-->
                                     <div class="card card-custom card-stretch background-alice-blue" id="uppyContainer">

                                        <?= $uppy;?>
                                     </div>
                                    <!--end::Card-->
                                </div>

                                <div class="col-lg-8">
                                    <!--begin::Card-->
                                    <div class="card card-custom card-stretch">

                                        <div class="card-body">      
                                            <div class="row " >
                                            <br>
                                            <table class="table table-hover clsRecordTable" id="documentTable">

                                                <thead>

                                                    <tr>

                                                        <th class="bold">Date</th>

                                                        <th class="bold">File</th>

                                                        <th class="bold">Status</th>

                                                        <th></th>
                                                    </tr>
                                                </thead>

                                                <tbody id="documentTableBody">
                                                    
                                                </tbody>

                                            </table>

                                            <div class="clearfix">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
                                        </div>
                                    </div>
                                    <!--end::Card-->
                                </div>
                            </div>
                            
                        </div>
                    </div>

                    <div class="gutter-b"></div>

                   <!--  <div>
                        <button type="button" id=""  class="btn btn-hover-primary btn-secondary font-weight-bolder px-10 py-2 btn-round pull-left ml-12" data-dismiss="modal"><?=lang('UI.expense.button.cancel')?>
                        </button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                        <button type="button" id="receiptNoteSave" class="btn btn-primary font-weight-bolder px-10 py-2 btn-round float-R mr-12"><?=lang('UI.expense.button.add')?>
                        </button>
                    </div> -->

                    <div class="gutter-b"></div>

                </div>
            </div>
        </div>
        </div>
        <!--end::upload Modal-->
        <!--begin::download Modal-->
        <div class="modal fade" id="downloadModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" >

                    <div class="modal-dialog modal-dialog-centered"  style="max-width: 850px!important;" role="document">

                        <div class="modal-content">

                            <div class="modal-header">
                                <h3 class="modal-title text-primary bold " id="downloadModalTitle"></h3>
                                <button type="button" class="btn btn-xs btn-icon btn-light btn-hover-primary" data-dismiss="modal" aria-label="Close" id="downloadModalClose">
                                    <i aria-hidden="true" class="ki ki-close icon-xs"></i>
                                </button>
                               <!--  <p class="grey-font font-12 descriptiveText">Include descriptive text on what this is.</p>  -->

                            </div>

                            <div class="modal-body">
                                <div class = "col-lg-12 clsContainer" id="InvoiceContainer" data-prefix="Invoice">                   
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <!--begin::Card-->
                                            <div class="card card-custom card-stretch">
                                                <div class="card-body">      
                                                    <table class="table table-hover clsRecordTable" id="downloaddocumentTable">
                                                        <thead>
                                                            <tr>
                                                                <th class="bold">Date</th>
                                                                <th class="bold">File</th>
                                                                <th></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="documentTableBody" class="downloaddocumentTableBody"></tbody>
                                                    </table>
                                                    <div class="clearfix">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
                                                </div>
                                            </div>
                                            <!--end::Card-->
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="gutter-b"></div>

                           <!--  <div>
                                <button type="button" id=""  class="btn btn-hover-primary btn-secondary font-weight-bolder px-10 py-2 btn-round pull-left ml-12" data-dismiss="modal"><?=lang('UI.expense.button.cancel')?>
                                </button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                <button type="button" id="receiptNoteSave" class="btn btn-primary font-weight-bolder px-10 py-2 btn-round float-R mr-12"><?=lang('UI.expense.button.add')?>
                                </button>
                            </div> -->

                            <div class="gutter-b"></div>

                        </div>
                    </div>
                </div>
        <!--end::download Modal-->
        <!--begin::Reason Modal-->
        <div class="modal fade" id="reasonModal" role="dialog" >

                    <div class="modal-dialog modal-dialog-centered"  style="max-width: 550px!important;" role="document">

                        <div class="modal-content">

                            <div class="modal-header">
                                <h6 class="modal-title text-primary bold " id="reasonModalTitle">No document has been uploaded in this section. Please enter the reason for that!</h6>
                                <button type="button" class="btn btn-xs btn-icon btn-light btn-hover-primary" data-dismiss="modal" aria-label="Close" id="ModalClose">
                                    <i aria-hidden="true" class="ki ki-close icon-xs"></i>
                                </button>
                               <!--  <p class="grey-font font-12 descriptiveText">Include descriptive text on what this is.</p>  -->

                            </div>

                            <div class="modal-body" style="padding: 0px;">
                                <div class = "col-lg-12 clsContainer" id="InvoiceContainer" data-prefix="Invoice">                   
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <!--begin::Card-->
                                            <div class="card card-custom card-stretch">
                                                <div class="card-body">      
                                                    <textarea id="PrepTasksNotes" name="PrepTasksNotes" rows="4" class="form-control"></textarea>

                                                <div class="move-right">                                
                                                    <a href="#" class="btn btn-primary" id="SavePrepReason">Save</a>
                                                </div>
                                                </div>
                                            </div>
                                            <!--end::Card-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="gutter-b"></div>
                        </div>
                    </div>
                </div>

        <!--end::Reason Modal--> 
       

        <!--begin::ListOtherDoc Modal-->
        <div class="modal fade" id="ListOtherDocModal" role="dialog" >

                    <div class="modal-dialog modal-dialog-centered"  style="max-width: 550px!important;" role="document">

                        <div class="modal-content">

                            <div class="modal-header">

                                <h6 class="modal-title text-primary bold " id="ListOtherDocModalTitle">Attach return documents</h6>

                                <button type="button" class="btn btn-xs btn-icon btn-light btn-hover-primary" data-dismiss="modal" aria-label="Close" id="ModalClose">
                                    <i aria-hidden="true" class="ki ki-close icon-xs"></i>
                                </button>
                               <!--  <p class="grey-font font-12 descriptiveText">Include descriptive text on what this is.</p>  -->

                            </div>

                            <div class="modal-body" style="padding: 0px;">
                                <div class = "col-lg-12 clsContainer" id="review" data-prefix="review">                   
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <!--begin::Card-->
                                            <div class="card card-custom card-stretch">
                                                <div class="card-body">      

                                                <div class="row">
                                                <div class="col-lg-12"> 
                                                <input type="hidden" name="otherAttached" id="otherAttached">   
                                                <table class="table table-hover clsRecordTable" id="downloaddocumentTable">
                                                        <thead>
                                                            <tr>
                                                                <th></th>
                                                                <th class="bold">Date</th>
                                                                <th class="bold">File</th>
                                                                <th class="bold">Type</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="attachTableBody">
                                                        <?php /*

                                                        if($otherDocData){
                                                            foreach ($otherDocData as $document){
                                                                $str                     = explode("_",$document->OriginalFileName);
                                                                $i                       = count($str)-1;
                                                                $document->displayName   = $str[$i];
                                                                echo '<tr><td><input type="checkbox" class="check" name="companyId" id="docId'.$document->Id.'" value="'.$document->Id.'"></td>';
                                                                echo '<td>'.$document->ReceiptDate.'</td>';
                                                                echo '<td>'.$document->displayName.'</td>';
                                                                echo '<td>'.$document->DocumentType.'</td>';
                                                                echo '</tr>';
                                                            }
                                                        }*/

                                                        ?>
                                                        </tbody>
                                                </table>
                                                </div>
                                                </div>
                                                <div class="row col-lg-12 move-right">                                                                      
                                                    <a href="#" class="btn btn-primary" id="AttachOtherDoc">Attach</a> 
                                                </div>

                                                </div>
                                            </div>
                                            <!--end::Card-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="gutter-b"></div>
                        </div>
                    </div>
                </div>
        <!--end::ListOtherDoc Modal-->  

        <!--begin::passed review Modal-->
        <div class="modal fade" id="passedReviewModal" role="dialog" >
            <div class="modal-dialog modal-dialog-centered"  style="max-width: 550px!important;" role="document">

                        <div class="modal-content">

                            <div class="modal-header">
                                
                                <h6 class="modal-title text-primary bold " id="passedReviewModalTitle">Mark as Passed Review</h6>
                                <button type="button" class="btn btn-xs btn-icon btn-light btn-hover-primary" data-dismiss="modal" aria-label="Close" id="ModalClose">
                                    <i aria-hidden="true" class="ki ki-close icon-xs"></i>
                                </button>
                               <!--  <p class="grey-font font-12 descriptiveText">Include descriptive text on what this is.</p>  -->

                            </div>

                            <div class="modal-body" style="padding: 0px;">
                                <div class = "col-lg-12 clsContainer" id="review" data-prefix="review">                   
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <!--begin::Card-->
                                            <div class="card card-custom card-stretch">
                                                <div class="card-body"> 
                                                    <div class="col-12">
                                                        <div class="form-group row">                                
                                                            
                                                            <div class="col-lg-6">
                                                                <a href="javascript:;" class="btn btn-warning font-weight-bolder width-100 height-60 pt-5" id="btnPassedReviewWithoutNote">
                                                                    Passed Review without Notes
                                                                </a>
                                                            </div>
                                                            <div class="col-lg-6">  
                                                                <a href="javascript:;" class="btn btn-fenero-green font-weight-bolder width-100 height-60 pt-5" id="btnPassedReviewWithNote">
                                                                    Passed Review with Notes
                                                                </a>
                                                            </div>
                                                        </div> 
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end::Card-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="gutter-b"></div>
                        </div>
                    </div>
                </div>
        <!--end::passed review Modal--> 


         <!--begin::email preview Modal-->

         <div class="modal fade bd-example-modal-lg" id="mailPreviewModal" tabindex="-1" role="dialog" aria-labelledby="emailModalInvoice" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mailPreviewModalLabel">Email Preview</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="card ">
                <div class="card-block">
                    <div class="modal-body" id="referenceClientdetails">
                        <div class="row">
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">To</label>
                                <div class="col-sm-11">   
                                   <?php echo form_input($TO_EMAIL);?>                     
                                </div>
                            </div>
                        </div> 
                        <div class="row">   
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Cc</label>
                                <div class="col-md-11">                                                                      
                                  <?php echo form_input($CC_MAIL);?>  
                                  <input type="hidden" name="itaxID" id="itaxID">                
                                  <input type="hidden" name="month" id="month">                  
                                  <input type="hidden" name="year" id="year">                               
                                  <input type="hidden" name="type" id="type">                               
                                </div>
                            </div>
                        </div>    
                        <div class="row">    
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Bcc</label>
                                <div class="col-md-11">                                                                      
                                     <?php echo form_input($BCC_MAIL);?>                        
                                </div>
                            </div>
                        </div>    
                        <div class="row">    
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Subject</label>
                                <div class="col-md-11">                                                                      
                                    <?php echo form_input($SUBJECT);?>                               
                                </div>
                            </div>
                        </div>    
                        <div class="row">    
                            
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Body</label>
                                <div class="col-md-11">
                                      <textarea id="RPT_DATA" name="RPT_DATA" rows="10" class= "wysihtml5 form-control">
                                          
                                      </textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                         <div class="form-group row col-md-12">  
                            <label class="col-md-2 col-form-label" style="width: 14% !important;flex: 0 0 12.000% !important;">Attachments : </label>  
                            <div id="Attachedfiles" class="col-md-10 col-form-label"></div>                              
                        </div>
                        </div>
                        <div class="previewEmailModalBtn">
                        <button type="button" class="btn btn-warning btn-sm" onClick="" data-dismiss="modal">Cancel</button>
                        &nbsp;&nbsp;&nbsp;
                        <input type="button" value="Send" class="btn btn-primary btn-sm btn-disable" id="btnIssuetoClient" >

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


  <!--begin::email preview1 Modal-->

         <div class="modal fade bd-example-modal-lg" id="mailPreviewModal1" tabindex="-1" role="dialog" aria-labelledby="emailModalInvoice" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mailPreviewModal1Label">Email Preview</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="card ">
                <div class="card-block">
                    <div class="modal-body" id="referenceClientdetails">
                        <div class="row">
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">To</label>
                                <div class="col-sm-11">   
                                   <?php echo form_input($TO_EMAIL1);?>                     
                                </div>
                            </div>
                        </div> 
                        <div class="row">   
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Cc</label>
                                <div class="col-md-11">                                                                      
                                  <?php echo form_input($CC_MAIL1);?>  
                                  <input type="hidden" name="itaxID" id="itaxID">                
                                  <input type="hidden" name="month" id="month">                  
                                  <input type="hidden" name="year" id="year">                               
                                  <input type="hidden" name="type" id="type">                               
                                </div>
                            </div>
                        </div>    
                        <div class="row">    
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Bcc</label>
                                <div class="col-md-11">                                                                      
                                     <?php echo form_input($BCC_MAIL1);?>                        
                                </div>
                            </div>
                        </div>    
                        <div class="row">    
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Subject</label>
                                <div class="col-md-11">                                                                      
                                    <?php echo form_input($SUBJECT1);?>                               
                                </div>
                            </div>
                        </div>    
                        <div class="row">    
                            
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Body</label>
                                <div class="col-md-11">
                                      <textarea id="RPT_DATA1" name="RPT_DATA1" rows="10" class= "wysihtml5 form-control">
                                          
                                      </textarea>
                                </div>
                            </div>
                        </div>
                        <div class="previewEmailModalBtn">
                        <button type="button" class="btn btn-warning btn-sm" onClick="" data-dismiss="modal">Cancel</button>
                        &nbsp;&nbsp;&nbsp;
                        <input type="button" value="Send" class="btn btn-primary btn-sm btn-disable" id="btnClientApproval" >

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>  


  <!--begin::email preview2 Modal-->

         <div class="modal fade bd-example-modal-lg" id="mailPreviewModal2" tabindex="-1" role="dialog" aria-labelledby="emailModalInvoice" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mailPreviewModal2Label">Email Preview</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="card ">
                <div class="card-block">
                    <div class="modal-body" id="referenceClientdetails">
                        <div class="row">
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">To</label>
                                <div class="col-sm-11">   
                                   <?php echo form_input($TO_EMAIL2);?>                     
                                </div>
                            </div>
                        </div> 
                        <div class="row">   
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Cc</label>
                                <div class="col-md-11">                                                                      
                                  <?php echo form_input($CC_MAIL2);?>  
                                  <input type="hidden" name="itaxID" id="itaxID">                
                                  <input type="hidden" name="month" id="month">                  
                                  <input type="hidden" name="year" id="year">                               
                                  <input type="hidden" name="type" id="type">                               
                                </div>
                            </div>
                        </div>    
                        <div class="row">    
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Bcc</label>
                                <div class="col-md-11">                                                                      
                                     <?php echo form_input($BCC_MAIL2);?>                        
                                </div>
                            </div>
                        </div>    
                        <div class="row">    
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Subject</label>
                                <div class="col-md-11">                                                                      
                                    <?php echo form_input($SUBJECT2);?>                               
                                </div>
                            </div>
                        </div>    
                        <div class="row">    
                            
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Body</label>
                                <div class="col-md-11">
                                      <textarea id="RPT_DATA2" name="RPT_DATA2" rows="10" class= "wysihtml5 form-control">
                                          
                                      </textarea>
                                </div>
                            </div>
                        </div>
                        <div class="previewEmailModalBtn">
                        <button type="button" class="btn btn-warning btn-sm" onClick="" data-dismiss="modal">Cancel</button>
                        &nbsp;&nbsp;&nbsp;
                        <input type="button" value="Send" class="btn btn-primary btn-sm btn-disable" id="btnSendToClient" >

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>  

<div class="modal fade bd-example-modal-lg" id="EmailTextModal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mailPreviewModal2Label">Email Text</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="card ">
                <div class="card-block">
                    <div class="modal-body EmailTemplateEdit" id="">
                        <input type="hidden" name="EmailTempId" id="EmailTempId">
                        <textarea id="EmailText" name="EmailText" rows="10" class= "wysihtml5 form-control">
                              
                        </textarea>
                    </div>
                    <div class="modal-body" id="EmailTextShow"><?php echo $returns->UpdatedEmailText ?></div>
                    <div class="previewEmailModalBtn">
                        <button type="button" class="btn btn-warning btn-sm" onClick="" data-dismiss="modal">Cancel</button>
                        &nbsp;&nbsp;&nbsp;
                        <input type="button" value="Update" class="btn btn-primary btn-sm" id="UpdateEmailTemp" >
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 

<div class="modal" tabindex="-1" role="dialog"  aria-hidden="true"  id="NotRequiredReasonModal" >
    <div class="modal-dialog modal-dialog-centered"  style="max-width: 500px!important;"  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" >Please select the reason:</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="card ">
                <div class="card-block">
                    <div class="modal-body" id="" style="padding:20px">
                        <div class="radioDiv" style="padding:0px 20px">                            
                                <input type="hidden" name="itaxId" id="itaxId">

                                <div class="row">
                                   <div class="col-md-10">
                                        <label for="reason1"><b>Client is jointly assessed - Return Filed via Spouse</b></label>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="radio" id="reason1" class="NotRequiredReasonCls" name="NotRequiredReason" value="Client is jointly assessed - Return Filed via Spouse">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-10">
                                        <label for="reason2"><b>Return filed via Umbrella List</b></label>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="radio" id="reason2" class="NotRequiredReasonCls" name="NotRequiredReason" value="Return filed via Umbrella List">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-10">
                                        <label for="reason3"><b>Other - enter reason below</b></label>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="radio" id="reason3" class="NotRequiredReasonCls" name="NotRequiredReason" value="Other - enter reason below">
                                    </div>
                                </div>                               
                            
                        </div>
                        <div class="" style="padding: 10px 20px">
                            <div class="row col-md-12">
                                <textarea id="NotRequiredReasonOther" name="NotRequiredReasonOther" rows="3" class="form-control" disabled="disabled"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row " id="NotRequiredBtnDiv" style="padding-bottom: 20px;">
                        <div class="col-md-6" style="float: left; padding-left: 8%;">
                        <button type="button" class="btn btn-warning btn-sm" style="border-radius: 25px;padding: 6px 20px !important" onClick="" data-dismiss="modal">Cancel</button>
                        </div>
                        <div class="col-md-6" style="float: right;padding-left:28%">
                        <input type="button" value="Save" class="btn btn-fenero-green btn-sm" style="border-radius: 25px;padding: 6px 20px !important" id="UpdateNotRequiredReason" >
                        </div>
                    </div>
                    <div class="row " id="NotRequiredCloseBtnDiv" style="display: none;padding-bottom: 20px;">
                        <div class="col-md-12" style="float: left; padding-left: 43%;">
                        <button type="button" class="btn btn-warning btn-sm" style="border-radius: 25px;padding: 6px 20px !important" onClick="" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 
<div class="modal" tabindex="-1" role="dialog"  aria-hidden="true"  id="ClientQueryModal" >
    <div class="modal-dialog modal-dialog-centered"  style="max-width: 500px!important;"  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" >Client Query:</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="card ">
                <div class="card-block">
                    <div class="modal-body" id="" style="padding:20px">
                        <div class="" style="padding: 10px 20px">
                            <div class="row col-md-12">
                                <textarea id="ClientQuerytxt" name="ClientQuerytxt" rows="3" class="form-control" disabled="disabled"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 

<div class="modal" tabindex="-1" role="dialog"  aria-hidden="true"  id="ChangeReturnStatusModal" >
    <div class="modal-dialog modal-dialog-centered"  style="max-width: 500px!important;"  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" >Change Return Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="card ">
                <div class="card-block">
                    <div class="modal-body" id="" style="padding:20px">
                        <div class="" style="padding: 10px 20px">
                            <div class="row col-md-12">
                                <label class="">Change the  Status to: </label>
                                <br>
                                <?=form_dropdown('Status',$ItaxStatusVal,$ReturnStatus,$StatusAttribute); ?>
                            </div>
                        </div>
                        <div class="gutter-b"></div>
                        <div class="row " id="ChangeReturnStatusBtnDiv" style="padding-bottom: 20px;">
                            <div class="col-md-6" style="float: left; padding-left: 8%;">
                            <button type="button" class="btn btn-warning btn-sm" style="border-radius: 25px;padding: 6px 20px !important" onClick="" data-dismiss="modal">Cancel</button>
                            </div>
                            <div class="col-md-6" style="float: right;padding-left:28%">
                            <input type="button" value="Ok" class="btn btn-fenero-green btn-sm" style="border-radius: 25px;padding: 6px 20px !important" id="UpdateReturnStatus" >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 




    </div>
</div>
<script language="javascript">
    var _COMPANYID_     =   '<?=$Id?>'
    var BASE_URL        =   '<?=base_url()?>';
</script>
<?= view("admin/layout/partials/_extras/offcanvas/documentPanel.php") ?>
<script src="<?=base_url('assets/plugins/custom/uppy/uppy.bundle.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/workDetail.js') ?>"></script>

<script src="<?=base_url('assets/plugins/bootstrap-wysihtml5/wysihtml5-0.3.0.js') ?>"></script>
<script src="<?=base_url('assets/plugins/bootstrap-wysihtml5/bootstrap-wysihtml5.js') ?>"></script>

<script src="<?=base_url('custom/js/survey/polyfills.umd.js') ?>"></script>
<script src="<?=base_url('custom/js/survey/jspdf.umd.min.js') ?>"></script>
<script src="<?=base_url('custom/js/survey/survey.jquery.min.js') ?>"></script>
<script src="<?=base_url('custom/js/survey/survey.pdf.min.js') ?>"></script>