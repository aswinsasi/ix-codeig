<?php
        // echo "<pre>";
        // print_r($Expensedata);
        // die();
    
    if(isset($Expensedata->expense)){

        $expenseNo             =   $Expensedata->expense->EXPENSE_NO;
        $heading               =   'Confirm Your Expense Claim';
        $expenseId             =   $Expensedata->expense->EXPENSE_ID_PK;
        $balanceAmount         =   number_format($Expensedata->expense->BALANCE_AMOUNT,2);
        $finalize              =   $Expensedata->expense->FINALIZE;
        $paymentStat           =   $Expensedata->expense->PAYMENT_STATUS;
        $employeeId            =   '1^**^'.$Expensedata->expense->CUSTOMER_ID_FK;
        $expenseDate           =   date("d-m-Y", strtotime($Expensedata->expense->EXPENSE_DATE));
    }else{
        
        $expenseNo             =   $Expensedata->newExpenseNumber;
        $heading               =   'Add New Expense Claim';
        $expenseId             =   '';
        $balanceAmount         =   '0.00';
        $finalize              =   '';
        $paymentStat           =   '';
        $employeeId            =   '';
        $expenseDate           =   date("d-m-Y");

    }

    $uppy                      =   '
                                    <div class="uppy">
                                        <div class="uppy-drag"></div>
                                        <div class="uppy-progress"></div>
                                        <div class="uppy-informer mx-n10"></div>
                                    </div>
                                    ';

    $receiptNote                = array(
                                    'name'        => 'RECEIPT_NOTE',
                                    'id'          => 'RECEIPT_NOTE',
                                    'value'       => '',
                                    'rows'        => '5',
                                    'cols'        => '60',
                                    'class'       => 'form-control',
                                    'placeholder' => ''
                                );

    if(isset($Expensedata->currency)){

        $currencySymbol     =   $Expensedata->currency->SYMBOL;

    }else{

        $currencySymbol     =   '€';

    }

    if(isset($Expensedata->employees)){

        foreach ($Expensedata->employees as $employee) {

            $employeeDrop['1^**^'.$employee->EMPLOYEE_ID_PK]  =   $employee->FIRST_NAME.' '.$employee->LAST_NAME;
        }

    }
    $expnseTypeDrop['']             =           'Choose Expense Type';
    if(isset($Expensedata->expenseTypes)){

        foreach ($Expensedata->expenseTypes as $expenseType) {

            $expnseTypeDrop[$expenseType->ACCOUNT_ID_PK]            =   $expenseType->ACCOUNT_NAME;
        }

    }
    

    $employeeDropAttr   = [
        'id'        => 'employee',
        'class'     => 'form-control select2drop clsSelectReadonly employeeExpenseDrop',
                       ];

    $expnseTypeDropAttr  = [
        'id'        => 'expnseType',
        'class'     => 'form-control select2drop clsSelectReadonly expenseInput',
                       ];
   
?>


<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-4">
                <a href="<?=base_url('expenseclaims') ?>" class="font-size-h4 font-weight-bolder text-muted text-hover-dark-50">
                    <i class="ki ki-arrow-back icon-md"></i>
                    Expense Claim Summary
                </a>
            </div>
        </div>

        <div class="gutter-b"></div>

        <div class="row align-items-end mb-50">
            <div class="ml-12">
                <h2 ><?php echo $heading;?></h2>
                <p class="text-dark-50 payroll_smalltext">You can set up a recurring payroll instruction here.</p> 
            </div>
        </div>

        <div class="gutter-b"></div>

        <form method="post" action="<?php echo base_url('expenseclaims/createExpense');?>" name="formExpense" id="formExpense" enctype="multipart/form-data">

            <input type="hidden" name="FINALIZE" value="<?=$finalize?>" id="FINALIZE">
            <input type="hidden" name="EXPENSE_ID" value="<?=$expenseId?>" id="EXPENSE_ID">
            <input type="hidden" name="EXPENSE_LINE_ID" value="" id="EXPENSE_LINE_ID">

             <?php if(isset($Expensedata->details)) {
                foreach ($Expensedata->details as $key => $value) {
                    ?>
                <input type="hidden" name="HIDDEN_ITEM_ID[]" value="<?=$value->EXPENSE_DET_ID_PK?>" id="HIDDEN_ITEM_ID">

            <?php } 
            }
            else{
            ?>
            <input type="hidden" name="HIDDEN_ITEM_ID[]" value="" id="HIDDEN_ITEM_ID">
            <?php
            } ?>
 

            <div class="card card-custom ">

                <div class="card-body">

                    <div class="form-group row">
                        <div class="col-lg-3">
                            <label>EMPLOYEE</label>

                            <?=form_dropdown('EMPLOYEE',$employeeDrop,$employeeId,$employeeDropAttr);?>
                        </div> 
                        <div class="col-lg-3">
                            <label>EXPENSE DATE</label>

                                <?=generateFormInput('EXPENSE_DATE',$expenseDate,'','text', ' form-control expenseDate mobilecolumn','',true) ?>                            
                        </div>

                         
                    </div>
                </div>
            </div>

            <div class="gutter-b"></div>


            <ul class="nav nav-tabs justify-content-end tab_ul" role="tablist">

                <li class="nav-item" role="presentation">
                    <a class="nav-link active tab_cls" id="personalExpense-tab" data-toggle="tab" href="#tabPersonalExpense" role="tab" aria-controls="personalExpense" aria-selected="true">PERSONAL EXPENSE CLAIMS</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link tab_cls" id="milege-tab" data-toggle="tab" href="#tabMilege" role="tab" aria-controls="milege" aria-selected="false">MILEAGE</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link tab_cls" id="subsistence-tab" data-toggle="tab" href="#tabSubsistence" role="tab" aria-controls="subsistence" aria-selected="false">SUBSISTENCE</a>
                </li>

            </ul>

            <div class="card card-custom ">
                <div class="card-header">

                            <div class="card-title">

                            <h6 class="expenseName"><span><?php echo $expenseNo;?></span> </h6>
                            </div>
               
                </div>

                <div class="tab-content mt-5" id="tabContent">
                    <div class="tab-pane pt-3 active" id="tabPersonalExpense" role="tabpanel" aria-labelledby="personalExpense-tab" data-content="personalExpense">
                        <div class="card-body">
                            <div class="auto-overflow"> 

                                <table class="table table-hover auto-overflow" id="addPersonalExpenseTable" style="overflow-x: scroll;">
                                    <thead>
                                        <tr>
                                            <th class="text-left"><?=lang('UI.expense.label.datepurchased')?></th>
                                            <th><?=lang('UI.expense.label.purchasedescription')?>
                                            </th>
                                            <th class="text-left"><?=lang('UI.expense.label.expensetype')?>
                                                <span class="float-R font-12 underline expenseTypeDetails"><a href="#javascript;;" onclick="showExpenseTypeDetails()"> What is this? </a>
                                                </span>
                                            </th>
                                            <th class="text-right"><?=lang('UI.expense.label.amount')?></th>
                                            <?php if($expenseId != ''){ ?>
                                            <th class="text-center"><?=lang('UI.expense.label.reciept')?></th>
                                            <?php } ?>
                                            <th class="text-center"><?=lang('UI.expense.label.action')?></th>
                                        </tr>
                                    </thead>

                                    <tbody class='personalExpenseTbody'>

                                    <?php 
                                    $subTotal   =   0.00;
                                    $amount     =   0;
                                    $readOnly   =   '';
                                    if(isset($Expensedata->details)){

                                        $colspan    =   5;
                                        if($finalize == 1){

                                            $readOnly   =   'true';
                                        }
                                        $i = 0;
                                        foreach ($Expensedata->details as $key => $value) {

                                            if($value->TRANS_DATE != '' && $value->TRANS_DATE != '1970-01-01'&& $value->TRANS_DATE != '0000-00-00'){

                                                $purchaseDate   =   date("d-m-Y", strtotime($value->TRANS_DATE));
                                            }else{
                                                
                                                $purchaseDate   =   '';
                                            }

                                            $amount     =   $value->AMOUNT + $value->VAT_AMOUNT;
                                            $subTotal   +=  $amount;
                                        ?>
                                        <tr class="personalExpenseRows">

                                            <td style="display: none;">
                                                <input type="hidden" name="ITEM_ID[]" value="<?=$value->EXPENSE_DET_ID_PK;?>" id="ITEM_ID">
                                            </td>

                                            <td class="">

                                                <?=generateFormInput('PURCHASE_DATE[]',$purchaseDate,'','text', ' form-control purchaseDate mobilecolumn','',true) ?>         
                        
                                            </td>

                                            <td class="width-250">
                                                <?=generateFormInput('PURCHASE_DESCRIPTION[]',$value->NOTES, 'Write something here','text', 'form-control uinp mobilecolumn expenseInput','',$readOnly) ?>
                                            </td>

                                            <td class="">
                                                <?=form_dropdown('EXPENSE_TYPE[]',$expnseTypeDrop,$value->EXPENSE_TYPE_ID,$expnseTypeDropAttr);?>
                                            </td>

                                            <td class="">
                                                <?=generateFormInput('AMOUNT[]',number_format($amount,2), '€','number', 'form-control text-right uinp mobilecolumn expenseInput amount','',$readOnly) ?>
                                            </td>

                                            <td class="text-right">
                                                <a id="<?=$value->EXPENSE_DET_ID_PK;?>" href="javascript:;" class="btn btn-round background-light-primary bold uploadExpenseReceipt">
                                                    Upload Receipt&nbsp;&nbsp;&nbsp;
                                                </a>
                                                <img src="<?= base_url('custom/media/files_upload.png') ?>" alt="" id="uploadExpenseReceiptImg" />
                                                
                                            </td>

                                            <td class="removeButton text-center" <?php if($i == 0  || $readOnly == 'true'){?>style="display: none"<?php }?>>
                                                <a id="" href="javascript:;" class="btn btn-sm  btn-icon btn-circle btn-light-danger removePersonalExpenseRow" title="Delete">
                                                    <i class="flaticon2-cancel"></i>
                                                </a>
                                            </td>    
                
                                        </tr>
                                       

                                        <?php $i++;
                                            }

                                        }else{

                                            $colspan    =   4;

                                        ?>
                    
                                        <tr class="personalExpenseRows">

                                            <td style="display: none;">
                                            <input type="hidden" name="ITEM_ID[]" value="" id="ITEM_ID">
                                            </td>

                                            <td class="">

                                                <?=generateFormInput('PURCHASE_DATE[]',date('d-m-Y'),'','text', ' form-control purchaseDate mobilecolumn','',true) ?>         
                        
                                            </td>

                                            <td class="width-250">
                                                <?=generateFormInput('PURCHASE_DESCRIPTION[]','', 'Write something here','text', 'form-control uinp mobilecolumn expenseInput') ?>
                                            </td>

                                            <td class="">
                                                <?=form_dropdown('EXPENSE_TYPE[]',$expnseTypeDrop,'',$expnseTypeDropAttr);?>
                                            </td>

                                            <td class="">
                                                <?=generateFormInput('AMOUNT[]','', '€','number', 'form-control text-right uinp mobilecolumn expenseInput amount') ?>
                                            </td>
                                            <td class="removeButton text-center" style="display: none;">
                                                <a id="" href="javascript:;" class="btn btn-sm  btn-icon btn-circle btn-light-danger removePersonalExpenseRow" title="Delete">
                                                    <i class="flaticon2-cancel"></i>
                                                </a>
                                            </td>    
                
                                        </tr>
                                         <?php } ?>
                       
                                    </tbody>

                                    <tfoot>
                                        <?php if($readOnly != 'true'){?>
                                        <tr>
                                            <td colspan="7" class="text-left"> 
                                                <a id="" href="javascript:;" class="btn btn-round plusandRound">
                                                    <i class="fas fa-plus plusInsideRound addPersonalExpenseRow"></i>
                                                </a>&nbsp;&nbsp;&nbsp;&nbsp;
                                                <Span class="font-fenero-blue addPersonalExpenseRow">ADD ANOTHER EXPENSE TO THIS CLAIM</Span>
                                            </td>

                                        </tr>
                                         <?php } ?>
                                        <tr>
                                            <td class="text-right expenseTextStyle pt-30" colspan="<?=$colspan?>">Sub Total
                                            </td>

                                            <td class="text-right width-150 expenseTextStyle pt-30" ><?php echo $currencySymbol;?>
                                                <span id="sub_total"><?=number_format($subTotal,2)?></span>
                                            </td> 

                                            <td class=""></td>            
                                        </tr> 
                                    
                                         <tr>
                                            <td class="text-right width-150 no-border expenseBoldTextStyle pt-30" colspan="<?=$colspan?>">Total
                                            </td>

                                            <td class="text-right width-150 no-border expenseBoldTextStyle pt-30"><?=$currencySymbol;?>
                                                <span id="grandTotal"><?=number_format($subTotal,2)?></span>
                                            </td>            
                                        </tr>

                                        <tr>

                                            <td class="text-right width-150 no-border expenseBoldTextStyle pb-100" colspan="<?=$colspan?>">Balance Due
                                            </td>

                                            <td class="text-right width-150 no-border expenseBoldTextStyle pb-100"><?=$currencySymbol;?>
                                                <span id="balanceDue"><?=$balanceAmount?></span>
                                            </td>            
                                        </tr>

                                    </tfoot>
                                </table>
                            </div>

                             <div class="form-group row"  id="buttonDivExpense" <?php if($finalize == 1){?> style="display: none;" <?php } ?>>

                                <div class="col-lg-6">

                                    <a  href="<?=base_url('expenseclaims')?>" class="btn btn-hover-primary btn-secondary font-weight-bolder px-10 py-2  btn-round ml-25"><?=lang('UI.expense.button.cancel')?>
                                    </a>

                                </div>

                                <div class="col-lg-6 text-right">

                                    <button type="button" id="btnSaveExpenseDraft" class="btn btn-hover-primary btn-secondary font-weight-bolder px-10 py-2 btn-round mr-25" onclick="formValidate(0);"><?=lang('UI.expense.button.save')?>
                                    </button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                    <button type="button" id="btnSaveExpense" class="btn btn-hover-primary btn-secondary font-weight-bolder px-10 py-2 btn-round mr-25" onclick="formValidate(1);"><?=lang('UI.expense.button.confirm')?>
                                    </button>

                                </div>
                            </div>

                            <div class="row"  id="buttonDivExpenseMobile" style="display: none;">

                                <a  href="<?=base_url('expenseclaims')?>" class="btn btn-hover-primary btn-secondary font-weight-bolder px-10 py-2  btn-round ml-25"><?=lang('UI.expense.button.cancel')?>
                                </a>

                                <br>
                                <br>

                                <button type="button" id="btnSaveExpenseDraft" class="btn btn-hover-primary btn-secondary font-weight-bolder px-10 py-2 btn-round mr-25" onclick="formValidate(0);"><?=lang('UI.expense.button.save')?>
                                </button>

                                <br>
                                <br>

                                <button type="button" id="btnSaveExpense" class="btn btn-hover-primary btn-secondary font-weight-bolder px-10 py-2 btn-round mr-25" onclick="formValidate(1);"><?=lang('UI.expense.button.confirm')?>
                                </button>

                            </div>
                        </div>
                    </div>

                    <div class="tab-pane pt-3" id="tabMilege" role="tabpanel" aria-labelledby="milege-tab" data-content="milege">
                        <div class="row mt-n3">
                            <div class="col-12">
                                <div class="card card-custom bg-light-warning">
                                    
                                    
                                </div>
                            </div>
                        </div>
                                                  
                        <div class="card-body">
                            <div class="form-group row">
                                <h3 class="card-label">
                                   MILEGE
                                </h3>
                            </div>
                            <div class="form-group row">
                                
                            </div>                                   
                                                               
                        </div>
                        
                    </div>

                    <div class="tab-pane pt-3" id="tabSubsistence" role="tabpanel" aria-labelledby="subsistence-tab" data-content="subsistence">
                        <div class="row mt-n3">
                            <div class="col-12">
                                <div class="card card-custom bg-light-warning">
                                    
                                    
                                </div>
                            </div>
                        </div>
                                                  
                        <div class="card-body">
                            <div class="form-group row">
                                <h3 class="card-label">
                                   SUBSISTENCE
                                </h3>
                            </div>
                            <div class="form-group row">
                                
                            </div>                                   
                                                               
                        </div>
                        
                    </div>
                </div> 
               
            </div> 
<!--          </form>
 -->    </div>
</div>

<div class="modal fade" id="uploadPersonalExpenseReceiptModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" >

    <div class="modal-dialog modal-dialog-centered"  style="max-width: 850px!important;" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h3 class="modal-title text-primary bold">
                    Upload Receipt           
                    <i class="flaticon-info  pl-10 text-primary" data-toggle="tooltip" title="Upload Receipt"></i>
                </h3>
            
                <button type="button" class="btn btn-xs btn-icon btn-light btn-hover-primary" data-dismiss="modal" aria-label="Close" id="">
                    <i aria-hidden="true" class="ki ki-close icon-xs"></i>
                </button>
                <p class="grey-font font-12 descriptiveText">Include descriptive text on what this is.</p> 

            </div>

            <div class="modal-body">
                <div class = "col-lg-12 clsContainer" id="InvoiceContainer" data-prefix="Invoice">                   
                    <div class="row">
                        <div class="col-lg-4">
                            <!--begin::Card-->
                             <div class="card card-custom card-stretch background-alice-blue">

                                <?= $uppy;?>
                             </div>
                            <!--end::Card-->
                        </div>

                        <div class="col-lg-8">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch">

                                <div class="card-body">      

                                    <table class="table table-hover clsRecordTable clsBookkeepingTable" id="expenseReceiptTable">

                                        <thead>

                                            <tr>

                                                <th class="bold">Date</th>

                                                <th class="bold">File</th>

                                                <th class="bold">Status</th>

                                                <th></th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            
                                        </tbody>

                                    </table>

                                    <div class="clearfix">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>

                                    <hr>

                                    <div>
                                        <span class="bold">Add a note to this receipt</span><br>
                                        <?=form_textarea($receiptNote);?>

                                    </div>
                                  </form>
                                </div>
                            </div>
                            <!--end::Card-->
                        </div>
                    </div>
                    
                </div>
            </div>

            <div class="gutter-b"></div>

            <div>
                <button type="button" id=""  class="btn btn-hover-primary btn-secondary font-weight-bolder px-10 py-2 btn-round pull-left ml-12" data-dismiss="modal"><?=lang('UI.expense.button.cancel')?>
                </button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                <button type="button" id="receiptNoteSave" class="btn btn-primary font-weight-bolder px-10 py-2 btn-round float-R mr-12"><?=lang('UI.expense.button.add')?>
                </button>
            </div>

            <div class="gutter-b"></div>

        </div>
    </div>
</div>

<div class="modal" tabindex="-1" role="dialog"  aria-hidden="true" id="expenseConfirmModal">

    <a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary" id="expenseConfirmModalClsBtn" data-dismiss="modal" style="float:right;">
            <i class="ki ki-close icon-xs text-muted"></i>
    </a>
    
    <div>
        <div><h2 id="" class="text-primary">Expense Claim Confirmed</h2>

            <p class="PayrollNetSalaryWarningModalParagrph">Please be aware…</p>

            <p class="PayrollNetSalaryWarningModalParagrph1">We recommend that gross salary instructions rather than net salary instructions are used. This is because it is easier to control the total cost to your company of salary payments as gross salary includes the statutory deductions. Click here for<a href="#" id="netSalaryVSgrossSalary"> more information.</a>
            </p>

        </div>

    </div><br><br>

    <div class="">  

        <button type="button" id="PayrollNetSalaryWarningModalCancelBtn" class="btn btn-secondary btn-hover-primary  btn-round border-1 font-weight-bolder px-10 py-2">Cancel
        </button>

        <button type="button" id="PayrollNetSalaryWarningModalBtn" class="btn btn-primary  btn-round border-1 font-weight-bolder px-10 py-2" style="float:right;">I understand, set to Net Salary
        </button>
    </div>
</div>


<script src="<?=base_url('assets/plugins/custom/uppy/uppy.bundle.js') ?>"></script>
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/bootstrap-datepicker.js') ?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/expenseDetail.js')?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/globals.js') ?>"></script>
<?= view("layout/partials/_extras/offcanvas/expense-type.php") ?>


