<?php
if($ReviewData  !=  ''){
    $ReviewId                           =    $ReviewData[0]->ReviewId;
    $ReviewQualityStatus                =    $ReviewData[0]->ReviewQualityStatus;
}
else{
    $ReviewId                           =    '';
    $ReviewQualityStatus                =    '';
}

if($ReviewDetailsData != ''){
    $ReviewDetailsId                    =    $ReviewDetailsData[0]->ReviewDetailsId;
    $ReviewDate                         =    $ReviewDetailsData[0]->ReviewDate;
    $ReviewerName                       =    $ReviewDetailsData[0]->UserName;
    $ReviewerId                         =    $ReviewDetailsData[0]->UserId;
    $MatchBalanceVal                    =    $ReviewDetailsData[0]->MatchBalance;
    $FeneroFeePostedVal                 =    $ReviewDetailsData[0]->FeneroFeePosted;
    $BalanceUnPaidVal                   =    $ReviewDetailsData[0]->BalanceUnPaid;
    $CreditorBalance                    =    $ReviewDetailsData[0]->CreditorBalance;
    $DebitorBalance                     =    $ReviewDetailsData[0]->DebitorBalance;
    $CreditorBalance                    =    json_decode($CreditorBalance);
    $DebitorBalance                     =    json_decode($DebitorBalance);
    // print_r($CreditorBalance);
    // die();
    $ItemsClassifiedVal                 =    $ReviewDetailsData[0]->ItemsClassified;
    $VehicleExpenseToMotorAccountVal    =    $ReviewDetailsData[0]->VehicleExpenseToMotorAccount;
    $MatchLeaseBalanceVal               =    $ReviewDetailsData[0]->MatchLeaseBalance;
    $ReviewNote                         =    $ReviewDetailsData[0]->ReviewNote;

}else{
    $ReviewDate                         =    date('Y-m-d');
    $ReviewerName                       =    session()->get('plc_adminDisplayName');
    $ReviewerId                         =    session()->get('plc_adminUserID');
    $ReviewDetailsId                    =    '';
    $MatchBalanceVal                    =    '';
    $FeneroFeePostedVal                 =    '';
    $BalanceUnPaidVal                   =    '';
    $CreditorBalance                    =    '';
    $DebitorBalance                     =    '';
    $ItemsClassifiedVal                 =    '';
    $VehicleExpenseToMotorAccountVal    =    '';
    $MatchLeaseBalanceVal               =    '';
    $ReviewNote                         =    '';
}

$MatchBalance          =   [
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
$dropdownOptions    =   [
                        ''      => 'Select',
                        '1'     => 'Yes',
                        '0'     => 'No'
                        ];
$VehicleExpenseOptions    = [
                        ''      => 'Select',
                        '1'     => 'Yes',
                        '0'     => 'No',
                        '2'     =>  'N/A'
                        ];

// print_r(session()->get());
// die();

?>
<input type="hidden" name="ReviewQualityStatus" id="ReviewQualityStatus" value="<?=$ReviewQualityStatus?>">
<input type="hidden" name="ReviewdeatailsId" id="ReviewdeatailsId" value="<?=$ReviewDetailsId?>">
<input type="hidden" name="ReviewId" id="ReviewId" value="<?=$ReviewId?>">
<div class="d-flex flex-column-fluid flex-row-fluid" id="qualityReviewDiv">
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
                <form action="" name="qualityReviewForm" id="qualityReviewForm" method="post" class="qualityReviewForm">   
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
                                    <input type="hidden" name="ReviewType" id="ReviewType" value="1">
                                    <input type="hidden" name="ReviewPeriod" id="ReviewPeriod" value="<?=$ReviewPeriod?>">
                                    <input type="hidden" name="ReviewPeriodEndDate" id="ReviewPeriodEndDate" value="<?=$ReviewPeriodEndDate?>">
                                        <input readonly type="text" class="form-control" value="<?=$companyData->data->CompanyName?>"/>
                                        <input type="hidden" name="ReviewCompanyId_FK" id="ReviewCompanyId_FK" value="<?=$companyData->data->CompanyId?>">
                                </div>  
                            </div>  
                            <div class="col-md-1"></div> 
                            <div class="col-md-3">  
                                <div class="form-group"> 
                                    <p>Date of Quality Review</p>
                                </div>                    
                            </div>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <div class="col-md-2">
                                <div class="form-group"> 
                                    <input readonly type="text" class="form-control" value="<?=date('Y-m-d')?>"/>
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
                        <div class="row font-fenero-blue heading">
                            <div class="col-md-6">  
                                <div class="form-group"> 
                                    <p>Bank Accounts</p>
                                </div>                    
                            </div> 
                            <div class="col-md-6">  
                                <div class="form-group"> 
                                    <p>Fenero Fees</p>
                                </div>                    
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">  
                                <div class="form-group"> 
                                    <p>Does the balance on company bank statements match the balance(s) on the system</p>
                                </div>                    
                            </div>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <div class="col-md-2">
                                <div class="form-group"> 
                                    <?=form_dropdown('MatchBalance', $dropdownOptions,$MatchBalanceVal, $MatchBalance) ?>
                                </div>  
                            </div>  
                            <div class="col-md-1"></div>

                            <div class="col-md-3">  
                                <div class="form-group"> 
                                    <p>Confirm all Fenero fees issued have been posted to the system (this financial year)</p>
                                </div>                    
                            </div>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <div class="col-md-2">
                                <div class="form-group"> 
                                    <?=form_dropdown('FeneroFeePosted', $dropdownOptions,$FeneroFeePostedVal, $FeneroFeePosted) ?>
                                </div>  
                            </div>   
                        </div>
                        <div class="row">
                            <div class="col-md-3">  
                                                 
                            </div>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <div class="col-md-2">
                                 
                            </div>  
                            <div class="col-md-1"></div>

                            <div class="col-md-3">  
                                <div class="form-group"> 
                                    <p>Confirm the balance of unpaid Fenero invoices over 30 days</p>
                                </div>                    
                            </div>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <div class="col-md-2">
                                <div class="form-group"> 
                                    <?=generateFormInput('BalanceUnPaid',$BalanceUnPaidVal,'','text', 'form-control','BalanceUnPaid') ?>
                                </div>  
                            </div>   
                        </div>
                        <div class="row">
                            <div class="col-md-6 font-fenero-blue heading">  
                                <div class="form-group"> 
                                    <p>Debtor / Creditor Balance</p>
                                </div>                    
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-6">  
                                <div class="form-group"> 
                                    <table width='100%' border='1' style='border-collapse: collapse;' class="table creditTable" name="">
                                        <thead>
                                            <tr>
                                                <th class="text-center" colspan='4'>List any creditors over 30 days (excluding Fenero Fees)
                                                </th>
                                            </tr> <tr>
                                                <th>Supplier</th>
                                                <th>Date on Invoice</th>
                                                <th>Amount Outstanding</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if($CreditorBalance != ''){
                                                foreach($CreditorBalance as $value){
                                             ?>
                                            <tr>
                                                <td class="supplier"><?=$value->Supplier;?></td>
                                                <td class="dateonInvoice"><?=$value->Date;?></td>
                                                <td class="amount"><?=$value->Amount;?></td>
                                                <?php if($ReviewQualityStatus != 1){?>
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
                                    <?php if($ReviewQualityStatus != 1){
                                        ?>
                                    
                                    <a id="addRow" href="javascript:;" class="btn btn-warning add"><i class="fa fa-plus"></i></a>
                                <?php 
                            } ?>
                                </div>                    
                            </div> 
                            <div class="col-md-6 ">  
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group font-fenero-blue heading"> 
                                            <p>Profit & Loss  Nominal Accounts</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <div class="col-md-6">
                                        <div class="form-group">
                                        <p>Have all expense items and capital items been classified correctly?</p>
                                        </div>
                                    </div>
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <div class="col-md-4">
                                        <div class="form-group"> 
                                            <?=form_dropdown('ItemsClassified', $dropdownOptions,$ItemsClassifiedVal, $ItemsClassified) ?>
                                        </div>  
                                    </div>  
                                </div>
                                <div class="row">
                                     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <div class="col-md-6">
                                        <div class="form-group">
                                        <p>Have all expenses related to company vehicles been posted to the "motor" account?</p>
                                        </div>
                                    </div>
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <div class="col-md-4">
                                        <div class="form-group"> 
                                            <?=form_dropdown('VehicleExpenseToMotorAccount', $VehicleExpenseOptions,$VehicleExpenseToMotorAccountVal, $VehicleExpenseToMotorAccount) ?>
                                        </div>  
                                    </div>  
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group font-fenero-blue heading"> 
                                            <p>Lease / Loan Accounts</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <div class="col-md-6">
                                        <div class="form-group">
                                        <p>Does the balance on loan/ lease statements match the balance on the system</p>
                                        </div>
                                    </div>
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <div class="col-md-4">
                                        <div class="form-group"> 
                                            <?=form_dropdown('MatchLeaseBalance', $VehicleExpenseOptions,$MatchLeaseBalanceVal, $MatchLeaseBalance) ?>
                                        </div>  
                                    </div>  
                                </div>
                            </div>
                            </div>
                        <div class="row">
                            <div class="col-md-6">  
                                <div class="form-group"> 
                                   <table width='100%' border='1' style='border-collapse: collapse;' class="table debitTable" name="">
                                        <thead>
                                            <tr>
                                                <th class="text-center" colspan='4'>List any debtors over 30 days
                                                </th>
                                            </tr> <tr>
                                                <th>Supplier</th>
                                                <th>Date on Invoice</th>
                                                <th>Amount Outstanding</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if($DebitorBalance != ''){
                                                foreach($DebitorBalance as $value){
                                             ?>
                                            <tr>
                                                <td class="supplier"><?=$value->Supplier;?></td>
                                                <td class="dateonInvoice"><?=$value->Date;?></td>
                                                <td class="amount"><?=$value->Amount;?></td>
                                                <?php if($ReviewQualityStatus != 1){?>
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
                                    <?php if($ReviewQualityStatus != 1){
                                        ?>
                                    <a id="addDebitorRow" href="javascript:;" class="btn btn-warning add"><i class="fa fa-plus"></i></a>
                                <?php 
                            } ?>
                                </div>                    
                            </div> 
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <div class="col-md-5 ">  
                                   <textarea name="ReviewNote" id="ReviewNote" class="form-control FieldClear mandatory" style="border-color:#1686C8;" placeholder="Notes from Quality Review" rows="15" ><?=$ReviewNote?></textarea>
                            </div>
                        </div>
                        <?php if($ReviewQualityStatus == 0){
                        ?>
                        <div class="move-right">
                            <a href="#" class="btn btn-primary" onclick="saveData(0);">Save for Later</a>
                            <a href="#" class="btn btn-primary" onclick="saveData(1);">Save & Finish</a>
                        </div>
                    <?php }else{?>
                         <div class="move-right">
                        </div>
                    <?php }?>
                    </div>
                </form>

        </div>
    </div>
</div>
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/select2.js')?>"></script>
<script src="<?=base_url('custom/js/pages/admin/reviewDetail.js')?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>


<!--end::Page Scripts-->