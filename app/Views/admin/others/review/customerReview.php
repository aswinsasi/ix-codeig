<?php
if($ReviewData  !=  ''){
    $ReviewId                           =    $ReviewData[0]->ReviewId;
    $ReviewCustomerStatus               =    $ReviewData[0]->ReviewCustomerStatus;
}
else{
    $ReviewId                           =    '';
    $ReviewCustomerStatus               =    '';
}

if($ReviewDetailsData != ''){
    $ReviewDetailsId                    =    $ReviewDetailsData[0]->ReviewDetailsId;
    $ReviewDate                         =    $ReviewDetailsData[0]->ReviewDate;
    $ReviewerName                       =    $ReviewDetailsData[0]->UserName;
    $ReviewerId                         =    $ReviewDetailsData[0]->UserId;
    $MatchBalanceVal                    =    $ReviewDetailsData[0]->MatchBalance;
    $FeneroFeePostedVal                 =    $ReviewDetailsData[0]->FeneroFeePosted;
    $DebitOrCreditBalanceVal            =    $ReviewDetailsData[0]->DebitOrCreditBalance;
    $ItemsClassifiedVal                 =    $ReviewDetailsData[0]->ItemsClassified;
    $VehicleExpenseToMotorAccountVal    =    $ReviewDetailsData[0]->VehicleExpenseToMotorAccount;
    $ExpenseRiskArea                    =    json_decode($ReviewDetailsData[0]->ExpenseRiskArea);
    $ExpenseAdditionalScope             =    json_decode($ReviewDetailsData[0]->ExpenseAdditionalScope);
    $SalesInvoiceData                   =    json_decode($ReviewDetailsData[0]->SalesInvoiceData);
    $PurchaseInvoiceData                =    json_decode($ReviewDetailsData[0]->PurchaseInvoiceData);
    $MissingDocumentData                =    json_decode($ReviewDetailsData[0]->MissingDocumentData);
    $IsAnyIssueData                     =    json_decode($ReviewDetailsData[0]->IsAnyIssueData);
    $MatchLeaseBalanceVal               =    $ReviewDetailsData[0]->MatchLeaseBalance;
    $SalesInvoiceCount                  =    $ReviewDetailsData[0]->SalesInvoiceCount;
    $PurchaseInvoiceCount               =    $ReviewDetailsData[0]->PurchaseInvoiceCount;
    $RegisteredEmployees                =    $ReviewDetailsData[0]->RegisteredEmployees;
    $CompanyActivities                  =    $ReviewDetailsData[0]->CompanyActivities;
    $ReviewNote                         =    $ReviewDetailsData[0]->ReviewNote;
    $IsOneEmployeeVal                   =    $ReviewDetailsData[0]->IsOneEmployee;
    $IsGiftVoucherPurchasedVal          =    $ReviewDetailsData[0]->IsGiftVoucherPurchased;
    $UnpaidSalesInvoiceVal              =    $ReviewDetailsData[0]->UnpaidSalesInvoice;
    $UnpaidPurchaseInvoiceVal           =    $ReviewDetailsData[0]->UnpaidPurchaseInvoice;
    $IsFeneroFeeGreaterVal              =    $ReviewDetailsData[0]->IsFeneroFeeGreater;
    $IsDocumentMissingVal               =    $ReviewDetailsData[0]->IsDocumentMissing;
    $SalesAmountReasonableVal           =    $ReviewDetailsData[0]->SalesAmountReasonable;
    $PurchaseAmountReasonableVal        =    $ReviewDetailsData[0]->PurchaseAmountReasonable;
    $IsAmountCoveredByFeeVal            =    $ReviewDetailsData[0]->IsAmountCoveredByFee;
    $IsCompanyActivityAllowableVal      =    $ReviewDetailsData[0]->IsCompanyActivityAllowable;
    $IsAnyIssueVal                      =    $ReviewDetailsData[0]->IsAnyIssue;

}else{
    $ReviewDate                         =    date('Y-m-d');
    $ReviewerName                       =    session()->get('plc_adminDisplayName');
    $ReviewerId                         =    session()->get('plc_adminUserID');
    $ReviewDetailsId                    =    '';
    $MatchBalanceVal                    =    '';
    $FeneroFeePostedVal                 =    '';
    $DebitOrCreditBalanceVal            =    '';
    $ItemsClassifiedVal                 =    '';
    $VehicleExpenseToMotorAccountVal    =    '';
    $ExpenseRiskArea                    =    '';
    $ExpenseAdditionalScope             =    '';
    $SalesInvoiceData                   =    '';
    $PurchaseInvoiceData                =    '';
    $MissingDocumentData                =    '';
    $IsAnyIssueData                     =    '';
    $MatchLeaseBalanceVal               =    '';
    $SalesInvoiceCount                  =    '';
    $PurchaseInvoiceCount               =    '';
    $RegisteredEmployees                =    '';
    $CompanyActivities                  =    '';
    $ReviewNote                         =    '';
    $IsOneEmployeeVal                   =    '';
    $IsGiftVoucherPurchasedVal          =    '';
    $UnpaidSalesInvoiceVal              =    '';
    $UnpaidPurchaseInvoiceVal           =    '';
    $IsFeneroFeeGreaterVal              =    '';
    $IsDocumentMissingVal               =    '';
    $SalesAmountReasonableVal           =    '';
    $PurchaseAmountReasonableVal        =    '';
    $IsAmountCoveredByFeeVal            =    '';
    $IsCompanyActivityAllowableVal      =    '';
    $IsAnyIssueVal                      =    '';


}

$MatchBalance       =   [
                        'id'    => 'MatchBalance',
                        'class' => 'form-control',
                        'name'  =>  'MatchBalance',
                        ];
$FeneroFeePosted       =   [
                        'id'    => 'FeneroFeePosted',
                        'class' => 'form-control',
                        'name'  =>  'FeneroFeePosted',
                        ];
$ItemsClassified       =   [
                        'id'    => 'ItemsClassified',
                        'class' => 'form-control',
                        'name'  =>  'ItemsClassified',
                        ];
$VehicleExpenseToMotorAccount       =   [
                        'id'    => 'VehicleExpenseToMotorAccount',
                        'class' => 'form-control',
                        'name'  =>  'VehicleExpenseToMotorAccount',
                        ];
$MatchLeaseBalance     =   [
                        'id'    => 'MatchLeaseBalance',
                        'class' => 'form-control',
                        'name'  =>  'MatchLeaseBalance',
                        ];
$IsOneEmployee          =   [
                        'id'    => 'IsOneEmployee',
                        'class' => 'form-control',
                        'name'  =>  'IsOneEmployee',
                        ];
$IsGiftVoucherPurchased =   [
                        'id'    => 'IsGiftVoucherPurchased',
                        'class' => 'form-control',
                        'name'  =>  'IsGiftVoucherPurchased',
                        ];
$UnpaidSalesInvoice     =   [
                        'id'    => 'UnpaidSalesInvoice',
                        'class' => 'form-control',
                        'name'  =>  'UnpaidSalesInvoice',
                        ];
$UnpaidPurchaseInvoice =   [
                        'id'    => 'UnpaidPurchaseInvoice',
                        'class' => 'form-control',
                        'name'  =>  'UnpaidPurchaseInvoice',
                        ];
$IsFeneroFeeGreater     =   [
                        'id'    => 'IsFeneroFeeGreater',
                        'class' => 'form-control',
                        'name'  =>  'IsFeneroFeeGreater',
                        ];
$IsDocumentMissing      =   [
                        'id'    => 'IsDocumentMissing',
                        'class' => 'form-control',
                        'name'  =>  'IsDocumentMissing',
                        ];
$SalesAmountReasonable  =   [
                        'id'    => 'SalesAmountReasonable',
                        'class' => 'form-control',
                        'name'  =>  'SalesAmountReasonable',
                        ];
$PurchaseAmountReasonable      =   [
                        'id'    => 'PurchaseAmountReasonable',
                        'class' => 'form-control',
                        'name'  =>  'PurchaseAmountReasonable',
                        ];
$IsAmountCoveredByFee  =   [
                        'id'    => 'IsAmountCoveredByFee',
                        'class' => 'form-control',
                        'name'  =>  'IsAmountCoveredByFee',
                        ];
$IsCompanyActivityAllowable  =   [
                        'id'    => 'IsCompanyActivityAllowable',
                        'class' => 'form-control',
                        'name'  =>  'IsCompanyActivityAllowable',
                        ];
$IsAnyIssue            =   [
                        'id'    => 'IsAnyIssue',
                        'class' => 'form-control',
                        'name'  =>  'IsAnyIssue',
                        ];
                        
$profit_loss           =   [
                        ''      => 'Select',
                        '1'     => 'Profit',
                        '0'     => 'Loss'
                        ];
$debit_credit          =   [
                        ''      => 'Select',
                        '1'     => 'Debit',
                        '0'     => 'Credit'
                        ];
$yes_no                =   [
                        ''      => 'Select',
                        '1'     => 'Yes',
                        '0'     => 'No'
                        ];

?>
<div class="d-flex flex-column-fluid flex-row-fluid" id="customerReviewDiv">
    <!--begin::Container-->
    <div class="container-fluid scroll cls-100" data-scroll="true" data-wheel-propagation="true">
        <!--begin::Card-->
        <div class="card card-custom card-stretch">
            <div class="card-header ">
                <div class="card-toolbar">
                    <a href="<?=base_url('admin/review') ?>" class="btn btn-light-primary font-weight-bolder mr-2">
                            <i class="ki ki-long-arrow-back icon-sm"></i>Summary
                        </a>
                </div>
            </div>
            <div class="gutter-b"></div>
                <form action="" name="qualityReviewForm" id="customerReviewForm" method="post" class="qualityReviewForm">   
                    <input type="hidden" name="ReviewId" id="ReviewId" value="<?=$ReviewId?>">
                    <input type="hidden" name="ReviewdeatailsId" id="ReviewdeatailsId" value="<?=$ReviewDetailsId?>">

                    <div class="card-body pt-0 pb-0" >
                        <div class="row heading">
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <p>Company Name</p>
                                </div>                    
                            </div>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <div class="col-md-3">
                                <div class="form-group"> 
                                    <input type="hidden" name="ReviewType" id="ReviewType" value="2">
                                    <input type="hidden" name="ReviewPeriod" id="ReviewPeriod" value="<?=$ReviewPeriod?>">
                                    <input type="hidden" name="ReviewPeriodEndDate" id="ReviewPeriodEndDate" value="<?=$ReviewPeriodEndDate?>">
                                        <input readonly type="text" class="form-control" value="<?=$companyData->data->CompanyName?>"/>
                                        <input type="hidden" name="ReviewCompanyId_FK" id="ReviewCompanyId_FK" value="<?=$companyData->data->CompanyId?>">
                                </div>  
                            </div>  
                            <div class="col-md-1"></div> 
                            <div class="col-md-3">  
                                <div class="form-group"> 
                                    <p>Date of Customer Review</p>
                                </div>                    
                            </div>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <div class="col-md-2">
                                <div class="form-group"> 
                                   <input readonly type="text" class="form-control" value="<?=$ReviewDate?>"/>
                                    <input type="hidden" name="ReviewYear" id="ReviewYear" value="<?=$Year?>">
                                    <input type="hidden" name="ReviewDate" id="ReviewDate" value="<?=$ReviewDate?>">
                                </div>  
                            </div>   
                        </div>
                        <div class="row heading">
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <p>Reviewer Name</p>
                                </div>                    
                            </div>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <div class="col-md-3">
                                <div class="form-group"> 
                                    <input readonly type="text" class="form-control" value="<?=$ReviewerName?>"/>
                                    <input type="hidden" name="Reviewer" id="Reviewer" value="<?=$ReviewerId?>">
                                </div>  
                            </div>  
                            <div class="col-md-1"></div> 
                            <div class="col-md-3">  
                                <div class="form-group"> 
                                    <p>Quality Review Period End Date</p>
                                </div>                    
                            </div>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <div class="col-md-2">
                                <div class="form-group"> 
                                    <input readonly type="text" class="form-control" value="<?=$ReviewPeriodEndDate?>"/>
                                </div>  
                            </div>   
                        </div>
                        <div class="row"></div>
                        <div class="row font-fenero-blue heading">
                            <div class="col-md-6">  
                                <div class="form-group"> 
                                    <p>Profit / Loss</p>
                                </div>                    
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Based on the company accounts to the end date of the review period, is the company in line to make a profit or a loss this year?</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('MatchBalance', $profit_loss,$MatchBalanceVal, $MatchBalance) ?>
                                </div>                    
                            </div>
                        </div> 
                        <div class="row font-fenero-blue heading">
                            <div class="col-md-6">  
                                <div class="form-group"> 
                                    <p>Director(s) Loan A/C</p>
                                </div>                    
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Does the director loan accounts have a debit balance or credit balance?</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('FeneroFeePosted', $debit_credit,$FeneroFeePostedVal, $FeneroFeePosted) ?>
                                </div>                    
                            </div>
                            <?php if($FeneroFeePostedVal !=''){
                            ?>
                            <div class="col-md-2 DebitOrCreditBalance">  
                                <div class="form-group"> 
                                    <?=generateFormInput('DebitOrCreditBalance',$DebitOrCreditBalanceVal,'','text','form-control','DebitOrCreditBalance')?>
                                </div>                    
                            </div>
                            <?php
                            }else{
                            ?>
                            <div class="col-md-2 DebitOrCreditBalance" style="display: none;">  
                                <div class="form-group"> 
                                    <?=generateFormInput('DebitOrCreditBalance',$DebitOrCreditBalanceVal,'','text','form-control','DebitOrCreditBalance')?>
                                </div>                    
                            </div>
                            <?php 
                            }
                            ?>
                        </div>
                        <div class="row font-fenero-blue heading">
                            <div class="col-md-6">  
                                <div class="form-group"> 
                                    <p>Company Pension</p>
                                </div>                    
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Are the directors of the company paying into a pension?</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('ItemsClassified', $yes_no,$ItemsClassifiedVal, $ItemsClassified) ?>
                                </div>                    
                            </div>
                        </div>
                        <div class="row font-fenero-blue heading">
                            <div class="col-md-6">  
                                <div class="form-group"> 
                                    <p>Expenses</p>
                                </div>                    
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Based on the expenses posted to the system to date, are there any risk areas from a Revenue compliance perspective that need to be highlighted?</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('VehicleExpenseToMotorAccount', $yes_no,$VehicleExpenseToMotorAccountVal, $VehicleExpenseToMotorAccount) ?>
                                </div>                    
                            </div>
                            <div class="col-md-2">  
                                <div class="form-group">
                                    <?php if($VehicleExpenseToMotorAccountVal == 1){
                                        ?>
                                    <a href="#" class="btn btn-primary btn-width" id="expenseRiskAreaBtn">Add</a>
                                    <?php 
                                    }else{ ?>
                                        <a href="#" class="btn btn-primary btn-width" id="expenseRiskAreaBtn" style="display: none;">Add</a>
                                        <?php
                                    }
                                    ?>
                                    <input type="hidden" name="ExpenseRiskArea" id="ExpenseRiskArea" value="">
                                </div>                    
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Based on the information available and taking account of the usual business of the company, is there scope to claim additional expenses?</p>
                                </div>                    
                            </div>                             
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('MatchLeaseBalance', $yes_no,$MatchLeaseBalanceVal, $MatchLeaseBalance) ?>
                                </div>                    
                            </div>
                            <div class="col-md-2">  
                                <div class="form-group">
                                    <?php if($MatchLeaseBalanceVal == 1){
                                        ?>
                                        <a href="#" class="btn btn-primary btn-width" id="expenseAdditionalBtn">Add</a>                                    
                                    <?php 
                                    }else{ ?>
                                       <a href="#" class="btn btn-primary btn-width" id="expenseAdditionalBtn" style="display: none;">Add</a>
                                        <?php
                                    }
                                    ?> 
                                    <input type="hidden" name="ExpenseAdditionalScope" id="ExpenseAdditionalScope">
                                </div>                    
                            </div>
                        </div> 
                        <div class="row font-fenero-blue heading">
                            <div class="col-md-6">  
                                <div class="form-group"> 
                                    <p>Additional Reliefs</p>
                                </div>                    
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Does the company have only one employee receiving regular salary payments?</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('IsOneEmployee', $yes_no,$IsOneEmployeeVal, $IsOneEmployee) ?>
                                </div>                    
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Has a tax free gift voucher been purchased for all employees of the company?</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('IsGiftVoucherPurchased', $yes_no,$IsGiftVoucherPurchasedVal, $IsGiftVoucherPurchased) ?>
                                </div>                    
                            </div>
                        </div> <div class="row font-fenero-blue heading">
                            <div class="col-md-6">  
                                <div class="form-group"> 
                                    <p>Outstanding Debtors & Creditors</p>
                                </div>                    
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Are there any sales invoices unpaid for more than 30 days?</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('UnpaidSalesInvoice', $yes_no,$UnpaidSalesInvoiceVal, $UnpaidSalesInvoice) ?>
                                </div>                    
                            </div>
                            <div class="col-md-2">  
                                <div class="form-group">
                                    <?php if($UnpaidSalesInvoiceVal == 1){
                                        ?>
                                    <a href="#" class="btn btn-primary btn-width" id="salesInvoiceDataBtn">Add</a>
                                    <?php 
                                    }else{ ?>
                                        <a href="#" class="btn btn-primary btn-width" id="salesInvoiceDataBtn" style="display: none;">Add</a>
                                        <?php
                                    }
                                    ?>
                                    <input type="hidden" name="SalesInvoiceData" id="SalesInvoiceData" value="">
                                </div>                    
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Are there any purchases invoices (excluding Fenero fees) unpaid for more than 30 days?</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('UnpaidPurchaseInvoice', $yes_no,$UnpaidPurchaseInvoiceVal, $UnpaidPurchaseInvoice) ?>
                                </div>                    
                            </div>
                             <div class="col-md-2">  
                                <div class="form-group">
                                    <?php if($UnpaidPurchaseInvoiceVal == 1){
                                        ?>
                                    <a href="#" class="btn btn-primary btn-width" id="purchaseInvoiceDataBtn">Add</a>
                                    <?php 
                                    }else{ ?>
                                        <a href="#" class="btn btn-primary btn-width" id="purchaseInvoiceDataBtn" style="display: none;">Add</a>
                                        <?php
                                    }
                                    ?>
                                    <input type="hidden" name="PurchaseInvoiceData" id="PurchaseInvoiceData" value="">
                                </div>                    
                            </div>
                        </div>
                        <div class="row font-fenero-blue heading">
                            <div class="col-md-6">  
                                <div class="form-group"> 
                                    <p>Fenero Fees</p>
                                </div>                    
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Is there a balance of Fenero fees greater than the usual monthly fee outstanding for more than 30 days?</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('IsFeneroFeeGreater', $yes_no,$IsFeneroFeeGreaterVal, $IsFeneroFeeGreater) ?>
                                </div>                    
                            </div>
                        </div>
                        <div class="row font-fenero-blue heading">
                            <div class="col-md-6">  
                                <div class="form-group"> 
                                    <p>Missing Documents</p>
                                </div>                    
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Have any documents been identified as missing as part of the Quality Review?</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('IsDocumentMissing', $yes_no,$IsDocumentMissingVal, $IsDocumentMissing) ?>
                                </div>                    
                            </div>
                            <div class="col-md-2">  
                                <div class="form-group">
                                    <?php if($IsDocumentMissingVal == 1){
                                        ?>
                                    <a href="#" class="btn btn-primary btn-width" id="missingDocumentDataBtn">Add</a>
                                    <?php 
                                    }else{ ?>
                                    <a href="#" class="btn btn-primary btn-width" id="missingDocumentDataBtn" style="display: none;">Add</a>
                                    <?php
                                    }
                                    ?>
                                    <input type="hidden" name="MissingDocumentData" id="MissingDocumentData" value="">
                                </div>                    
                            </div>
                        </div>
                        <div class="row font-fenero-blue heading">
                            <div class="col-md-6">  
                                <div class="form-group"> 
                                    <p>Terms of Service</p>
                                </div>                    
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Is the company operating within the terms of our service with respect to the following items:</p>
                                </div>                    
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Is the amount of sales invoices being issued reasonable with respect to the fee being charged? (Note: guidance will need to be provided to the team on what is a "reasonable" amount)</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('SalesAmountReasonable', $yes_no,$SalesAmountReasonableVal, $SalesAmountReasonable) ?>
                                </div>                    
                            </div>
                            <?php if($SalesAmountReasonableVal == 1){
                            ?>
                            <div class="col-md-2 SalesInvoiceCountDiv">  
                                <div class="form-group"> 
                                    <?=generateFormInput('SalesInvoiceCount',$SalesInvoiceCount,'','text','form-control','SalesInvoiceCount')?>
                                </div>                    
                            </div>
                            <?php
                            }else{
                            ?>
                            <div class="col-md-2 SalesInvoiceCountDiv" style="display: none;">  
                                <div class="form-group"> 
                                    <?=generateFormInput('SalesInvoiceCount',$SalesInvoiceCount,'','text','form-control','SalesInvoiceCount')?>
                                </div>                    
                            </div>
                            <?php 
                            }
                            ?>
                            
                        </div> 
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Is the amount of purchases invoices being issued reasonable with respect to the fee being charged? (Note: guidance will need to be provided to the team on what is a "reasonable" amount)</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('PurchaseAmountReasonable', $yes_no,$PurchaseAmountReasonableVal, $PurchaseAmountReasonable) ?>
                                </div>                    
                            </div>
                            <?php if($PurchaseAmountReasonableVal == 1){
                            ?>
                            <div class="col-md-2 PurchaseInvoiceCountDiv">  
                                <div class="form-group"> 
                                    <?=generateFormInput('PurchaseInvoiceCount',$PurchaseInvoiceCount,'','text','form-control','PurchaseInvoiceCount')?>
                                </div>                    
                            </div>
                            <?php
                            }else{
                            ?>
                            <div class="col-md-2 PurchaseInvoiceCountDiv" style="display: none;">  
                                <div class="form-group"> 
                                    <?=generateFormInput('PurchaseInvoiceCount',$PurchaseInvoiceCount,'','text','form-control','PurchaseInvoiceCount')?>
                                </div>                    
                            </div>
                            <?php 
                            }
                            ?>
                            
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Is the amount of employees receiving payroll via the company covered by the fee being charged.</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('IsAmountCoveredByFee', $yes_no,$IsAmountCoveredByFeeVal, $IsAmountCoveredByFee) ?>
                                </div>                    
                            </div>
                            <?php if($IsAmountCoveredByFeeVal == 1){
                            ?>
                            <div class="col-md-2 RegisteredEmployeesDiv">  
                                <div class="form-group"> 
                                    <?=generateFormInput('RegisteredEmployees',$RegisteredEmployees,'','text','form-control','RegisteredEmployees')?>
                                </div>                    
                            </div>
                            <?php
                            }else{
                            ?>
                            <div class="col-md-2 RegisteredEmployeesDiv" style="display: none;">  
                                <div class="form-group"> 
                                    <?=generateFormInput('RegisteredEmployees',$RegisteredEmployees,'','text','form-control','RegisteredEmployees')?>
                                </div>                    
                            </div>
                            <?php 
                            }
                            ?>
                            
                        </div> 
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Is the company only involved in activities that are allowable under the standard PSC contractor package (look for 2nd trades, investments, property etc)?</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('IsCompanyActivityAllowable', $yes_no,$IsCompanyActivityAllowableVal, $IsCompanyActivityAllowable) ?>
                                </div>                    
                            </div>
                            <div class="col-md-2">  
                                <div class="form-group">
                                    <?php if($IsCompanyActivityAllowableVal == 1){
                                    ?>
                                    <div class="col-md-2">  
                                        <div class="form-group"> 
                                            <textarea name="CompanyActivities" id="CompanyActivities" class="form-control FieldClear mandatory" style="border-color:#1686C8;width: 160px;"  rows="3" ><?=$CompanyActivities?></textarea>
                                        </div>                    
                                    </div>
                                    <?php
                                    }else{
                                    ?>
                                    <div class="col-md-2">  
                                        <div class="form-group"> 
                                            <textarea name="CompanyActivities" id="CompanyActivities" class="form-control FieldClear mandatory" style="border-color:#1686C8;width: 160px;display: none;"  rows="3" ><?=$CompanyActivities?></textarea>
                                        </div>                    
                                    </div>
                                    <?php 
                                    }
                                    ?>
                                </div>                    
                            </div>
                        </div> 
                        <div class="row font-fenero-blue heading">
                            <div class="col-md-6">  
                                <div class="form-group"> 
                                    <p>Any Other Business</p>
                                </div>                    
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-7">  
                                <div class="form-group"> 
                                    <p>Is there any other issues that need to be highlighted to the client, e.g. are all statutory returns to Revenue and the CRO (including directors income tax returns) up to date?</p>
                                </div>                    
                            </div> 
                            <div class="col-md-1"></div>
                            <div class="col-md-2">  
                                <div class="form-group"> 
                                    <?=form_dropdown('IsAnyIssue', $yes_no,$IsAnyIssueVal, $IsAnyIssue) ?>
                                </div>                    
                            </div>
                             <div class="col-md-2">  
                                <div class="form-group">
                                    <?php if($IsAnyIssueVal == 1){
                                        ?>
                                    <a href="#" class="btn btn-primary btn-width" id="isAnyIssueDataBtn">Add</a>
                                    <?php 
                                    }else{ ?>
                                        <a href="#" class="btn btn-primary btn-width" id="isAnyIssueDataBtn" style="display: none;">Add</a>
                                        <?php
                                    }
                                    ?>
                                    <input type="hidden" name="IsAnyIssueData" id="IsAnyIssueData" value="">
                                </div>                    
                            </div>

                        </div> 
                        <div class="row">
                            <div class="col-md-10">  
                                <div class="form-group"> 
                                   <textarea name="ReviewNote" id="ReviewNote" class="form-control FieldClear mandatory" style="border-color:#1686C8;" placeholder="Notes from Quality Review" rows="15" ><?=$ReviewNote?></textarea>
                                </div>                    
                            </div> 
                        </div>
                        <?php if($ReviewCustomerStatus == 0){
                        ?>
                        <div class="row move-right">
                            <div class="col-12">
                                <a href="#" class="btn btn-primary" onclick="saveData(2);">Save for Later</a><br><br>
                                <a href="#" class="btn btn-primary" onclick="saveData(3)">Generate Template Client Advice Letter</a>
                            </div>
                        </div>
                    <?php }else{?>
                         <div class="">
                        </div>
                    <?php }?>
                       
                    </div>
                </form> 
        </div>
    </div>
    <div class="modal" tabindex="-1" role="dialog"  aria-hidden="true" id="ReviewModal">
        <div class="modal-dialog modal-dialog-centered"  style="max-width: 1000px!important;"  role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary" data-dismiss="modal" style="margin-left: 930px;">
                        <i class="ki ki-close icon-xs text-muted"></i>
                    </a>
                </div>
                <div class="modal-body">
                    <div>
                        <p class="move-right"><?=date('Y-m-d')?></p>
                        <br>
                        <p class="bold">RE:<?=$companyData->data->CompanyName?></p>
                        <p>Dear <?=$directorName?>,</p>
                        <p>As part of Fenero’s service to your company our team conduct periodic reviews of your accounts. This letter will outline some relevant issues regarding your company that we have identified as part of this review.</p>
                        <p>We strongly encourage you to take the time to read this letter and if there are any items therein for which you require additional clarity, your portfolio manager is available to answer all your questions. If you would like to arrange a telephone call at a time that suits you to discuss any of the items below, please contact the team on plcsupport@fenero.ie.</p>                                                                  
                    </div>   
                    <div class="profit" style="display: none">             
                        <p class="font-fenero-blue heading">Potential Profit Projection</p>
                        <p>Our review is indicating that your company is line to make a profit in this financial year. Please note that this is not guaranteed and it is a projection based on the assumption that your company income and expenditure for the remainder of the year will remain largely consistent with the previous months.</p>
                        <p>In the event that your company does make a profit it will be liable to Corporation Tax at 12.5% and potentially a close company surcharge in addition. If your objective is to minimise Corporation Tax you may wish to increase the gross salary levels that the company is currently paying or make contributions to a pension scheme with some of the excess funds. Please note that if you wish to make additional contributions to a pension scheme, this must be done in advance of the company’s financial year end. If the profit is still there after the company’s financial year end, Corporation Tax can be mitigated by declaring a bonus salary for this financial year with 6 months of the company year end date and before the Corporation tax return and corresponding accounts are finalised.</p>                  
                        <p>Alternatively, you may wish to build up funds in your company and accept that if there is a profit at year end that there will be a corresponding Corporation Tax liability.</p> 
                        <p>These options will be explained again to you fully when we prepare your company's end of year accounts when the financial year end has passed.</p>                                                                  
                    </div> 
                    <div class="loss" style="display: none">             
                        <p class="font-fenero-blue heading">Potential Loss Projection</p>
                        <p>Our review is indicating that your company is line to make a loss in this financial year. Please note that this is not guaranteed and it is a projection based on the assumption that your company income and expenditure for the remainder of the year will remain largely consistent with the previous months.</p>
                        <p>This is because the current cost of salary and expenses is greater than the revenue being generated by the company. Whilst it is important to ensure that the level of loss remains under control, many companies can absorb small losses in a particular year. Furthermore, any losses incurred in this financial year can be carried forward to offset against Corporation Tax on profits in future years.</p>                  
                        <p>We will explain to you in further detail the options for dealing with losses in your accounts if that situation is relevant when we prepare your company's end of year accounts when the financial year end has passed.</p>                                                                  
                    </div>
                    <div class="debit" style="display: none">             
                        <p class="font-fenero-blue heading">Directors Loan Account - Debit Balance</p>
                        <p>At the time of our review there was a debit balance of <span class='debitBalance'></span> on your director loan account. Essentially this means that you owe the amount of <span class='debitBalance'></span> to your company.</p>
                        <p>There are a number of tax consequences where a director owes money to their company and in this regard we strongly recommend that you repay this money to your company at the earliest opportunity. Going forward, we would advise you to be mindful to only take amounts from your company bank account that correspond to your net salary amount or approved expenses. Please be aware that if you use company funds to purchase non-business items for personal use this will also increase the debit balance on your directors loan account.</p>  
                        <p>If you do not wish to repay the money owed to the company by way of a direct cash transfer, there are a couple of others options which include grossing this amount up as salary or reducing you next expenses reimbursement by this amount. A direct repayment to the company is the most straight forward option however.</p>                                                                  
                    </div>  
                    <div class="credit" style="display: none">             
                        <p class="font-fenero-blue heading">Directors Loan Account - Credit Balance</p>
                        <p>At the time of our review there was a credit balance of <span class='creditBalance'></span> on your director loan account. Essentially this means that your company owes you the amount of <span class='creditBalance'></span>.</p>
                        <p>Assuming that you have not already paid this amount to yourself already, you can transfer this amount from your company bank account to your personal bank account whenever you wish.</p>                                                               
                    </div>  
                    <div class="companyPension_Yes" style="display: none">             
                        <p class="font-fenero-blue heading">Company Pension</p>
                        <p>I note from our review that the company is currently making payments to a pension scheme on behalf of the director(s). Pensions are an extremely tax efficient way of extracting funds from your company. Please be aware that it is only pension contributions made before the year end that can be offset against company profits.</p>
                        <p>If you wish to increase your pension contributions to mitigate any potential Corporation Tax liability, please ensure this is completed before your company's financial year end.</p>                                                               
                    </div> 
                    <div class="companyPension_No" style="display: none">             
                        <p class="font-fenero-blue heading">Company Pension</p>
                        <p>I note from our review that the company has not made any payments to a pension scheme on behalf of the director(s). Pensions are an extremely tax efficient way of extracting funds from your company. If you would like me to put you in contact with our pension partner, please let me know.</p>
                        <p>Please be aware that it is only pension contributions made before the year end that can be offset against company profits. If you wish to make pension contributions to mitigate any potential Corporation Tax liability, please ensure this is completed before your company's financial year end.</p>                                                               
                    </div>  
                    <div class="expenseRisk_Yes" style="display: none">             
                        <p class="font-fenero-blue heading">Expenses - Risk Areas Identified</p>
                        <p>When reviewing your accounts we noted some items which we would expect Revenue to seek further clarification on in the event of a Revenue audit or inspection. These are as follows:</p>
                        <table style="width: 600px;" border='1' style='border-collapse: collapse;' class="table expenseRiskAreaPreviewTbl" name="" >
                        <thead>
                        <tr>
                        <th>Expense</th>
                        <th>Details</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                        </table>
                        <p>If any of the above items are not expenses incurred ""wholly, exclusively and necessarily"" for the purpose of business or should not have been claimed, please let me know in order that we can adjust your accounts. if you are in any way unsure of whether an expense is allowable or not, we strongly recommend that you get in touch with us for further advice.</p>                                       
                    </div>
                    <div class="expenseRisk_No" style="display: none">             
                        <p class="font-fenero-blue heading">Expenses - No Risk Areas Identified</p>
                        <p>We note that the expenses included in your company accounts are typical of expenses claimed by contractors in your industry.</p>
                        <p>However, if you have any doubts in relation to any of the expenses claimed please get in touch and we can advise you accordingly. Please remember that all expenses should be incurred ""wholly, exclusively and necessarily"" for the purpose of the business.</p>                                                                  
                    </div>  
                    <div class="additionalExpense_Yes" style="display: none">             
                        <p class="font-fenero-blue heading">Expenses - Additional Scope to Claim</p>
                        <p>We note that the following expenses, which would be typical to companies operating in your industry, have not been claimed in the current financial year.</p>
                        <table style="width: 600px;" border='1' style='border-collapse: collapse;' class="table expenseAdditionalScopePreviewTbl" name="" >
                        <thead>
                        <tr>
                        <th>Expense</th>
                        <th>Details</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                        </table>
                        <p>It may be the case that you have not incurred any costs related to the above expense categories, however if you have incurred these expenses in the course of your business, we recommend that you complete an expenses claim and reimburse yourself for the associated costs.</p>
                        <p>If you have any doubts as to whether an expense is allowable or not, please get in touch with us and we can advise you accordingly.</p>  
                    </div>  
                    <div class="additionalExpense_No" style="display: none">             
                        <p class="font-fenero-blue heading">Expenses - No Additional Scope to Claim</p>
                        <p>Based on the information available to us we did not identify any unclaimed expenses that would be typical of companies in your industry.</p>
                        <p>Nevertheless, if you feel that you have incurred any costs on behalf of the company and are unsure of whether to claim them or not, please get in touch with us and we can advise you on whether tax free reimbursement is allowable.</p>
                        <p>Please be aware that claiming allowable expenses is the most straightforward method of extracting funds tax free from your company.</p>                                                                  
                    </div> 
                    <div class="oneEmployee_Yes" style="display: none">             
                        <p class="font-fenero-blue heading">Number of Employees</p>
                        <p>We note you are currently the only employee of you company. Employing additional individuals like spouses / partners or other family members, particularly ones who are not utilising their full tax credits and reliefs elsewhere, is another tax efficient way of extracting funds from your company.</p>
                        <p>If the event that you do decide to hire additional employees in your company, it is important that the rate of payment they receive is reflective of the market rate payment which they could expect elsewhere. Any payments made should fairly reflect:</p>
                        <p>•&nbsp;&nbsp;&nbsp;&nbsp;Hours worked
                           •&nbsp;&nbsp;&nbsp;&nbsp;Duties carried out
                           •&nbsp;&nbsp;&nbsp;&nbsp;Qualifications and experience
                           •&nbsp;&nbsp;&nbsp;&nbsp;Other typical factors that a non-connected employer would consider to fairly remunerate an employee</p>                                                                  
                    </div> 
                    <div class="oneEmployee_No" style="display: none">             
                        <p class="font-fenero-blue heading">Number of Employees</p>
                        <p>We note that you currently have other on the payroll of your company. Employing additional individuals like spouses / partners or other family members, particularly ones who are not utilising their full tax credits and reliefs elsewhere, is a tax efficient way of extracting funds from your company.</p>
                        <p>However, it is important that the rate of payment they receive is reflective of the market rate payment which they could expect elsewhere. Any payments made should fairly reflect:</p>
                        <p>•&nbsp;&nbsp;&nbsp;&nbsp;Hours worked
                           •&nbsp;&nbsp;&nbsp;&nbsp;Duties carried out
                           •&nbsp;&nbsp;&nbsp;&nbsp;Qualifications and experience
                           •&nbsp;&nbsp;&nbsp;&nbsp;Other typical factors that a non-connected employer would consider to fairly remunerate an employee</p>
                        <p>It is important that secondary employees are not overpaid for what they are doing, particularly if the secondary employee is a spouse or family member, as Revenue could consider this to be tax evasion. We always recommend that you are happy that the rate of payment to other persons is justifiable and that you keep this under review.</p>                                                              
                    </div> 
                    <div class="gift_Yes" style="display: none">             
                        <p class="font-fenero-blue heading">Small Gift Exemption Scheme</p>
                        <p>We note that you have already availed of the small gift exemption scheme for all employees within your company.</p>
                        <p>In line with rules of the scheme no further tax free gifts are allowable for any existing employees of your company until the next calendar year.</p>                       
                    </div>
                    <div class="gift_No" style="display: none">             
                        <p class="font-fenero-blue heading">Small Gift Exemption Scheme</p>
                        <p>We note that you have not availed of the small gift exemption scheme for all employees within your company.</p>
                        <p>In line with rules of the scheme companies can reward each employee of their company, including the owner / director, a non-cash benefit each calendar year up to the value of €500. Typically this is done by purchasing a gift voucher of your choice for each employee. Please note that this can only be done once per calendar year per employee, regardless of whether the value of the gift originally given was less than the maximum allowable amount.</p>      
                        <p>We recommend you take advantage of this straightforward scheme however please note that any gifts must be purchased directly using company funds and should not be reimbursed to any employees, including the owner / director, by way of expenses.</p>                       
                    </div> 
                    <div class="outsandingDebitor_Yes" style="display: none">             
                        <p class="font-fenero-blue heading">Outstanding Debtors</p>
                        <p>We have noted the following sales invoices that, at the time of our review, were unpaid for more than 30 days:</p>
                        <table style="width: 600px;" border='1' style='border-collapse: collapse;' class="table salesInvoiceDataPreviewTbl" name="" >
                        <thead>
                        <tr>
                        <th>Invoice No</th>
                        <th>Amount</th>
                        <th>Reference</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                        </table>  
                        <p>If you are expecting payment of these invoice(s) soon, no further action is necessary.</p>
                        <p>If you are expecting payment of these invoice(s) soon, no further action is necessary.</p>
                        <p>However, if payment of these invoice(s) is not expected, we recommend that you issue a credit note or instruct us to write off the invoice as a bad debt, depending on the circumstances.</p>                       
                    </div> 
                    <div class="outsandingDebitor_No" style="display: none">             
                        <p class="font-fenero-blue heading">Outstanding Debtors</p>
                        <p>In the course of our review we did not identify any sales invoices as being owed to your company for more than 30 days.</p>                      
                    </div>  
                    <div class="outsandingCreditor_Yes" style="display: none">             
                        <p class="font-fenero-blue heading">Outstanding Creditors</p>
                        <p>We have noted the following purchases invoices that, at the time of our review, were unpaid for more than 30 days:</p>
                        <table style="width: 600px;" border='1' style='border-collapse: collapse;' class="table purchaseInvoiceDataPreviewTbl" name="" >
                        <thead>
                        <tr>
                        <th>Invoice No</th>
                        <th>Amount</th>
                        <th>Reference</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                        </table>  
                        <p>If you are not expecting to make payment of these invoices we recommend that you request a credit note from your supplier.</p>                    
                    </div> 
                    <div class="outsandingCreditor_No" style="display: none">             
                        <p class="font-fenero-blue heading">Outstanding Creditors</p>
                        <p>In the course of our review we did not identify any purchases invoices as being unpaid by your company for more than 30 days.</p>                    
                    </div>  
                    <div class="missing_Document" style="display: none">             
                        <p class="font-fenero-blue heading">Missing Documents</p>
                        <p>During the course of our review we identified the following documents that are needed to keep your accounts up to date:</p>  
                        <table style="width: 600px;" border='1' style='border-collapse: collapse;' class="table missingDocumentDataPreviewTbl" name="" >
                        <thead>
                        <tr>
                        <th>Missed Document</th>
                        <th>Reason</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                        </table>                      
                        <p>We would be very grateful if you could arrange to include the above mentioned document(s) in your next bookkeeping submission.</p>                    
                    </div> 
                    <div class="termsofService" style="display: none">             
                        <p class="font-fenero-blue heading">Terms of Service</p>
                        <p>During the course of our review we have established that the current activity and / or transaction levels within the company are in excess of the volumes allowed under your current service package. These relate to the following areas:</p>  
                        <p class="salesInvoice" style="display: none">&nbsp;&nbsp;&nbsp;&nbsp;<span class="lineNoSales"></span>) Sales Invoices - Typical volumes of sales invoices issued for companies on your package would be limited to 60 per year / 5 per month. Currently the average number of sales invoices being issued each month for your company is <span class="SalesInvoiceCount"></span>.</p> 
                        <p class="purchaseInvoice" style="display: none">&nbsp;&nbsp;&nbsp;&nbsp;<span class="lineNoPurchase"></span>) Purchases Invoices - Typical volumes of purchases for companies on your package would be limited to 300 per year / 25 per month. Currently the average number of purchases each month for your company is <span class="PurchaseInvoiceCount"></span>.</p>                    
                        <p class="employeeLevel" style="display: none">&nbsp;&nbsp;&nbsp;&nbsp;<span class="lineNoEmployee"></span>) Employee Levels – Your current package allows for up to two employees. We note that there are currently <span class="RegisteredEmployees"></span> registered employees with your company.</p>    
                        <p class="companyActivity" style="display: none">&nbsp;&nbsp;&nbsp;&nbsp;<span class="lineNoCompAct"></span>) Company Activities – Your current package is suited to typical contractor companies whose primary purpose is for invoicing clients and remunerating up to two employees / directors. We note that your company currently <span class="CompanyActivities"></span>. </p>    
                        <p>We are a very flexible team and are ready to help your company with whatever activities you would like to pursue. In this regard, should the current level of the above-mentioned items continue at the present levels, we would be delighted to discuss a more suitable package which would better suit the needs and provide the relevant expertise that we feel is required for your company.</p>   
                    </div>  
                    <div class="otherbsns_Yes" style="display: none">             
                        <p class="font-fenero-blue heading">Other Business</p>
                        <p>During the course of our review we noted the following matters that we would like to bring to your attention:</p>
                        <table style="width: 600px;" border='1' style='border-collapse: collapse;' class="table isAnyIssueDataPreviewTbl" name="" >
                        <thead>
                        <tr>
                        <th>Issue</th>
                        <th>Details</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                        </table>                               
                    </div> 
                    <br>
                    <div>
                        <p>As part of our service to you, we are available to discuss directly any of the above issues raised in this advice letter or any other matters that you feel we could be of assistance. If you would like to arrange a one to one discussion on any of these matters please get in touch with your account manager.</p>
                        <p>In the meantime, if you have any other questions, please do not hesitate to ask.</p>
                        <p>Kind Regards,</p>
                        <br>
                        <p><?=$ReviewerName?></p>

                    </div><br>
                    <div class="move-right">                                
                        <a href="#" class="btn btn-primary" id="finaliseCRBtn">Finalise Client Advice Letter</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<div class="modal" tabindex="-1" role="dialog"  aria-hidden="true" id="IssueLetterConfirmationModal">
    <div class="modal-dialog modal-dialog-centered"  style="max-width: 800px!important;"  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary" data-dismiss="modal" style="margin-left: 730px;">
                    <i class="ki ki-close icon-xs text-muted"></i>
                </a>
            </div>
            <div class="modal-body">
                <br>
                <div class="row">
                    <div class="col-md-1"></div>
                    <div class="col-md-2">
                        <input type="checkbox" name="IsReviewed" class="form-control" id="IsReviewed">
                    </div>
                    <div class="col-md-9 topPadding">
                        I confirm I have reviewed the advice letter and all paragraphs are included are relevant to this client.                
                   </div>
               </div>
               <br>
               <div class="row">
                    <div class="col-md-1"></div>
                    <div class="col-md-2">
                        <input type="checkbox" name="IsUpdated" class="form-control" id="IsUpdated">
                    </div>
                    <div class="col-md-9 topPadding">
                        I confirm I have updated all parts of the letter where there is red text.                              
                   </div>
               </div>
               <br>
                <div class="move-right">                                
                    <a href="#" class="btn btn-primary" id="issueLetterBtn">Issue Advice Letter</a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal" tabindex="-1" role="dialog"  aria-hidden="true" id="AddDetailModal">
<div class="modal-dialog modal-dialog-centered"  style="max-width: 800px!important;"  role="document">
<div class="modal-content">
    <div class="modal-header">
        <a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary" data-dismiss="modal" style="margin-left: 730px;">
            <i class="ki ki-close icon-xs text-muted"></i>
        </a>
    </div>
    <div class="modal-body">
        <div class="expenseRiskAreaDiv" style="display: none;">
           <table width='100%' border='1' style='border-collapse: collapse;' class="table expenseRiskAreaTbl" name="" >
                <thead>
                    <tr>
                        <th>Expense</th>
                        <th>Details</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($ExpenseRiskArea != ''){
                        foreach($ExpenseRiskArea as $value){
                    ?>
                    <tr>
                        <td class="expense"><?=$value->key1;?></td>
                        <td class="details"><?=$value->key2;?></td>
                        <?php if($ReviewCustomerStatus != 1){?>
                        <td class="text-center"> <a id="removeRow" href="javascript:;" class="btn btn-danger remove"><i class="fa fa-minus"></i></a></td>
                        <?php 
                        }else{?>
                        <td></td>
                        <?php } ?>
                        </tr> 
                        <?php
                        } 
                    }?>
                </tbody>
                </table>
            <?php if($ReviewCustomerStatus != 1){
                                    ?>
                <a id="" href="javascript:;" class="btn btn-warning addDetail"><i class="fa fa-plus" onclick="addTableRow('expenseRiskAreaTbl','expense','details')"></i></a>
           <?php 
            } 
            ?>
            <div class="move-right">                                
                <a href="#" class="btn btn-primary" onclick="SaveTableData('expenseRiskAreaTbl','expense','details','ExpenseRiskArea')">Save</a>
            </div>
        </div>
        <div class="expenseAdditionalDiv" style="display: none;">
           <table width='100%' border='1' style='border-collapse: collapse;' class="table expenseAdditionalTbl" name="" >
                <thead>
                    <tr>
                        <th>Expense</th>
                        <th>Details</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($ExpenseAdditionalScope != ''){
                        foreach($ExpenseAdditionalScope as $value){
                    ?>
                    <tr>
                        <td class="expense"><?=$value->key1;?></td>
                        <td class="details"><?=$value->key2;?></td>
                        <?php if($ReviewCustomerStatus != 1){?>
                        <td class="text-center"> <a id="removeRow" href="javascript:;" class="btn btn-danger remove"><i class="fa fa-minus"></i></a></td>
                        <?php 
                        }else{?>
                        <td></td>
                        <?php } ?>
                        </tr> 
                        <?php
                        } 
                    }?>
                </tbody>
                </table>
            <?php if($ReviewCustomerStatus != 1){
                                    ?>
                <a id="" href="javascript:;" class="btn btn-warning addDetail"><i class="fa fa-plus" onclick="addTableRow('expenseAdditionalTbl','expense','details')"></i></a>
           <?php 
            } 
            ?>
            <div class="move-right">                                
                <a href="#" class="btn btn-primary" onclick="SaveTableData('expenseAdditionalTbl','expense','details','ExpenseAdditionalScope')">Save</a>
            </div>
        </div>
        <div class="salesInvoiceDataDiv" style="display: none;">
           <table width='100%' border='1' style='border-collapse: collapse;' class="table salesInvoiceDataTbl" name="" >
                <thead>
                    <tr>
                        <th>Invoice No</th>
                        <th>Amount</th>
                        <th>Reference</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($SalesInvoiceData != ''){
                        foreach($SalesInvoiceData as $value){
                    ?>
                    <tr>
                        <td class="invoiceNo"><?=$value->key1;?></td>
                        <td class="amount"><?=$value->key2;?></td>
                        <td class="reference"><?=$value->key3;?></td>
                        <?php if($ReviewCustomerStatus != 1){?>
                        <td class="text-center"> <a id="removeRow" href="javascript:;" class="btn btn-danger remove"><i class="fa fa-minus"></i></a></td>
                        <?php 
                        }else{?>
                        <td></td>
                        <?php } ?>
                        </tr> 
                        <?php
                        } 
                    }?>
                </tbody>
                </table>
            <?php if($ReviewCustomerStatus != 1){
                                    ?>
                <a id="" href="javascript:;" class="btn btn-warning addDetail"><i class="fa fa-plus" onclick="addTableRow('salesInvoiceDataTbl','invoiceNo','amount','reference')"></i></a>
           <?php 
            } 
            ?>
            <div class="move-right">                                
                <a href="#" class="btn btn-primary" onclick="SaveTableData('salesInvoiceDataTbl','invoiceNo','amount','SalesInvoiceData','reference')">Save</a>
            </div>
        </div>
        <div class="purchaseInvoiceDataDiv" style="display: none;">
           <table width='100%' border='1' style='border-collapse: collapse;' class="table purchaseInvoiceDataTbl" name="" >
                <thead>
                    <tr>
                        <th>Invoice No</th>
                        <th>Amount</th>
                        <th>Reference</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($PurchaseInvoiceData != ''){
                        foreach($PurchaseInvoiceData as $value){
                    ?>
                    <tr>
                        <td class="invoiceNo"><?=$value->key1;?></td>
                        <td class="amount"><?=$value->key2;?></td>
                        <td class="reference"><?=$value->key3;?></td>
                        <?php if($ReviewCustomerStatus != 1){?>
                        <td class="text-center"> <a id="removeRow" href="javascript:;" class="btn btn-danger remove"><i class="fa fa-minus"></i></a></td>
                        <?php 
                        }else{?>
                        <td></td>
                        <?php } ?>
                        </tr> 
                        <?php
                        } 
                    }?>
                </tbody>
                </table>
            <?php if($ReviewCustomerStatus != 1){
                                    ?>
                <a id="" href="javascript:;" class="btn btn-warning addDetail"><i class="fa fa-plus" onclick="addTableRow('purchaseInvoiceDataTbl','invoiceNo','amount','reference')"></i></a>
           <?php 
            } 
            ?>
            <div class="move-right">                                
                <a href="#" class="btn btn-primary" onclick="SaveTableData('purchaseInvoiceDataTbl','invoiceNo','amount','PurchaseInvoiceData','reference')">Save</a>
            </div>
        </div> 
        <div class="missingDocumentDataDiv" style="display: none;">
           <table width='100%' border='1' style='border-collapse: collapse;' class="table missingDocumentDataTbl" name="" >
                <thead>
                    <tr>
                        <th>Missed Document</th>
                        <th>Reason</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($MissingDocumentData != ''){
                        foreach($MissingDocumentData as $value){
                    ?>
                    <tr>
                        <td class="missedDoc"><?=$value->key1;?></td>
                        <td class="reason"><?=$value->key2;?></td>
                        <?php if($ReviewCustomerStatus != 1){?>
                        <td class="text-center"> <a id="removeRow" href="javascript:;" class="btn btn-danger remove"><i class="fa fa-minus"></i></a></td>
                        <?php 
                        }else{?>
                        <td></td>
                        <?php } ?>
                        </tr> 
                        <?php
                        } 
                    }?>
                </tbody>
                </table>
            <?php if($ReviewCustomerStatus != 1){
                                    ?>
                <a id="" href="javascript:;" class="btn btn-warning addDetail"><i class="fa fa-plus" onclick="addTableRow('missingDocumentDataTbl','missedDoc','reason')"></i></a>
           <?php 
            } 
            ?>
            <div class="move-right">                                
                <a href="#" class="btn btn-primary" onclick="SaveTableData('missingDocumentDataTbl','missedDoc','reason','MissingDocumentData')">Save</a>
            </div>
        </div> 
        <div class="isAnyIssueDataDiv" style="display: none;">
           <table width='100%' border='1' style='border-collapse: collapse;' class="table isAnyIssueDataTbl" name="" >
                <thead>
                    <tr>
                        <th>Issue</th>
                        <th>Details</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($IsAnyIssueData != ''){
                        foreach($IsAnyIssueData as $value){
                    ?>
                    <tr>
                        <td class="issue"><?=$value->key1;?></td>
                        <td class="details"><?=$value->key2;?></td>
                        <?php if($ReviewCustomerStatus != 1){?>
                        <td class="text-center"> <a id="removeRow" href="javascript:;" class="btn btn-danger remove"><i class="fa fa-minus"></i></a></td>
                        <?php 
                        }else{?>
                        <td></td>
                        <?php } ?>
                        </tr> 
                        <?php
                        } 
                    }?>
                </tbody>
                </table>
            <?php if($ReviewCustomerStatus != 1){
                                    ?>
                <a id="" href="javascript:;" class="btn btn-warning addDetail"><i class="fa fa-plus" onclick="addTableRow('isAnyIssueDataTbl','issue','details')"></i></a>
           <?php 
            } 
            ?>
            <div class="move-right">                                
                <a href="#" class="btn btn-primary" onclick="SaveTableData('isAnyIssueDataTbl','issue','details','IsAnyIssueData')">Save</a>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/select2.js')?>"></script>
<script src="<?=base_url('custom/js/pages/admin/reviewDetail.js')?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>

<!--end::Page Scripts-->