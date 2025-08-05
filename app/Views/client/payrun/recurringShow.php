    <?php
    if(isset($recurringData)){
        $RecurringPaymentId         =   $recurringData->data->RecurringPaymentId;
        $RecurringPaymentFreequency =   $recurringData->data->RecurringPaymentFreequency;
        $RecurringDate              =   $recurringData->data->RecurringPaymentDate;
        $date                       =   explode('-',$RecurringDate);
        $date[0]                    =   ltrim($date[0],'0');
        $date[1]                    =   ltrim($date[1],'0');
        $date[2]                    =   ltrim($date[2],'0');
        
       

       
    }
    else{
        
        $RecurringPaymentId         =   '';
        $RecurringPaymentFreequency =   '';
        $RecurringDate              =   '';
        $date[2]                    =   '';
        $date[1]                    =   '';
        $date[0]                    =   '';
    }
    //print_r($payrunData->data);
    //$payrunStatus   =   strtolower($payrunData->data->PayrunStatus);  
    //$isProcessed    =   $payrunStatus =='processed' ? true : false;
    //$isMydraft      =   $payrunStatus =='pending' ? true : false;
    $isLocked           =  false;
    //$payrunYear     =   ($payrunData->data->PayrunYear)?$payrunData->data->PayrunYear:""; 
    //$payrunMonth    =   ($payrunData->data->PayrunMonth)?($payrunData->data->PayrunMonth - 1):""; 
    //$payrollDate    =   isset($employeesData[0]->PayrollDate)?sqlToDate($employeesData[0]->PayrollDate):"";
    $RecurringPaymentFreequencyAttribute = [
        'id'        => 'RecurringPaymentFreequency',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $PaymentDateMonthAttribute = [
        'id'        => 'PaymentDateMonth',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $PaymentDateDayAttribute = [
        'id'        => 'PaymentDateDay',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $PaymentDateYearAttribute = [
        'id'        => 'PaymentDateYear',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    
    $year               =   date('Y');
    $month               =   date('m')-1;
    
    $YEAR               =   array('' => '--Select Year--' );
    $YEAR[$year]        =   $year;
    $YEAR[$year+1]      =   $year+1;

    $DAYS               =   DAYS;
    for($i=0;$i<3;$i++){
        $remove = array_pop($DAYS);  
    }
?>


<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-4">
                <a href="<?=base_url('recurringpayroll') ?>" class="font-size-h4 font-weight-bolder text-muted text-hover-dark-50">
                    <i class="ki ki-arrow-back icon-md"></i>
                    Recurring Payroll Summary
                </a>
            </div>
        </div>
        <div class="gutter-b"></div>
        <div class="row align-items-end">
            <div class="col-8">
                <?php //if($isMydraft){?>
                <h2 >Recurring Payment</h2>
                <?php // }?>
                <p class="text-dark-50 payroll_smalltext">You can set up a recurring payroll instruction here.</p> 
            </div>
           
        </div>
        
        <form method="post" action="" name="formPayroll" id="formPayroll"> 
            <div class="card card-custom ">
            <div class="card-header">
                <div class="card-title">
                    <h2 class="text-success">Step 1 <span style="color: black;"> - Set Up Payment Interval </span> </h2>
                    <!-- <span class="text- mr-5"> 
                        
                    </span>
                    <span class="label label-lg font-weight-bolder label-rounded label- label-inline">
                        
                    </span> -->
                </div>
               
            </div>
            <div class="card-body">

                <div class="form-group row">
                                        <div class="col-lg-3">
                                            <label>Recurring Instruction to continue for</label>
                                            <div class="payroll_scrollmobile">    
                                                <?=form_dropdown('RecurringPaymentFreequency',RECURRING_PAYMENT_FREEQUENCY,$RecurringPaymentFreequency,$RecurringPaymentFreequencyAttribute);  ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <label>Monthly Payroll Date</label>
                                            <div class="payroll_scrollmobile">    
                                                <?=form_dropdown('PaymentDateDay',$DAYS,$date[2],$PaymentDateDayAttribute);  ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <label>Effective From</label>
                                            <div class="payroll_scrollmobile">    
                                                <?=form_dropdown('PaymentDateMonth',MONTH_NAMES,$date[1],$PaymentDateMonthAttribute);  ?>
                                                <?php /* <?=generateFormInput('RecurringPaymentEffectiveFrom','', 'Effective From','','form-control clsTableButton','',1) ?> */ ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <label>&nbsp;</label>
                                            <div class="payroll_scrollmobile">    
                                                <?=form_dropdown('PaymentDateYear',$YEAR,$date[0],$PaymentDateYearAttribute);  ?>
                                                <?php /* <?=generateFormInput('RecurringPaymentEffectiveFrom','', 'Effective From','','form-control clsTableButton','',1) ?> */ ?>
                                            </div>
                                        </div>
                                      
                                        
                                    </div>


               
        </div>
        </div>
        <div class="gutter-b"></div>
        <div class="card card-custom ">
            <div class="card-header">
                <div class="card-title">
                    <h2 class="text-success">Step 2 <span style="color: black;"> - Add Payment details </span> </h2>
                    <!-- <span class="text- mr-5"> 
                        
                    </span>
                    <span class="label label-lg font-weight-bolder label-rounded label- label-inline">
                        
                    </span> -->
                </div>
               
            </div>
            <div class="card-body">
               <div class="payroll_scrollmobile">    
                <table class="table table-hover   clsTableAlignMiddle clsTableButton payroll_scrollmobile">
                    <thead class="thead-light">
                        <tr>
                            <th><?=lang('UI.payroll.label.employeename')?></th>
                            <th><?=lang('UI.payroll.label.pps')?></th>
                            <th>
                                <label class="checkbox checkbox-outline">
                                    <input type="checkbox" class="chkPayAll"  />
                                    <span></span>
                                    &nbsp;<?=lang('UI.payroll.label.nil')?>
                                </label>
                            </th>
                            <th width="200" class="text-right"><?php if($RecurringPaymentId == ''){ ?>
                                <select class="form-control clsRemoteData" id="payrollSalaryType" data-list = "company" style="font-weight:600"><option value="0"><?=lang('UI.payroll.label.gross')?></option><option value="1"><?=lang('UI.payroll.label.net')?></option></select><?php } else{ if($PayrunNetSalarySubmission == 1) echo lang('UI.payroll.label.net');else echo lang('UI.payroll.label.gross');}?></th>                            
                                <th width="200" class="text-right"><?=lang('UI.payroll.label.prsier')?></th>
                            <th width="200" class="text-right"><?=lang('UI.payroll.label.prsiee')?></th>
                            <th width="0"   class="text-center"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $formLoop = 0;
                            foreach($employeesData as $emp) : 
                                $formLoop++;
                        ?>
                        <tr>
                            <td><?=$emp->EmployeeFirstName.' '.$emp->EmployeeLastName?></td>
                            <td><?=$emp->EmployeePPS?></td>
                            <td>
                                <label class="checkbox  checkbox-outline">
                                    <input type="checkbox" class="chkPay" name="nilPay<?=$formLoop?>" id="nilPay<?=$formLoop?>" vlaue="1" 
                                    <?php if(isset($emp->PayrollIsNull)){if($emp->PayrollIsNull == 1){echo 'checked';} }?>
                                    />
                                    <span></span>
                                    
                                </label>
                            </td>
                            <td class="text-right "><?=generateFormInput('PayrollGrossSalary'. $formLoop, isset($emp->PayrollGrossSalary)?number_format($emp->PayrollGrossSalary,2):'', '','text', 'form-control text-right uinp mobilecolumn','',$isLocked) ?></td>
                            <td class="text-right"><?=generateFormInput('PayrollPensionEE'. $formLoop, isset($emp->PayrollPensionEE)?number_format($emp->PayrollPensionEE,2):'', '','text', 'form-control text-right uinp mobilecolumn','',$isLocked) ?></td>
                            <td class="text-right"><?=generateFormInput('PayrollPensionER'. $formLoop, isset($emp->PayrollPensionER)?number_format($emp->PayrollPensionER,2):'', '','text', 'form-control text-right uinp mobilecolumn','',$isLocked) ?></td>
                            <td class="text-center align-middle">
                               
                                
                            </td>
                        </tr>

                        <?=generateFormInput('PayrollEmployeeId_Name'.$formLoop, $emp->EmployeeFirstName.' '.$emp->EmployeeLastName, '', 'hidden', ' ', '')?>
                        <?=generateFormInput('PayrollEmployeeId_FK'.$formLoop, $emp->EmployeeId, '', 'hidden', ' ', '')?>
                        <?=generateFormInput('PayrollId'.$formLoop,'', '', 'hidden', ' ', '')?>
                        <?php endforeach ?>
                        <?=generateFormInput('itemCount', $formLoop, '', 'hidden', ' ', '')?>
                        <?=generateFormInput('PayrunId_FK','', '', 'hidden', ' ', '')?>                        
                        <?=generateFormInput('payrunYear',$year, '', 'hidden', ' ', '')?>                        
                        <?=generateFormInput('payrunMonth',$month, '', 'hidden', ' ', '')?>                   
                        <input type="hidden" name="IsNetSalary" id="IsNetSalary" value="">
                   
                    </tbody>
                    <tfoot>
                        <tr>
                            <?php if($RecurringPaymentId){
                                ?>
                                <td></td>
                            <?php
                            }else{
                            ?>
                            <td colspan="7" class="text-right"> 
                                    <button type="button" class="btn btn-secondary btn-round mr-2" id="btnSavePayroll"><?=lang('General.button.save-submit')?></button>     
                            </td>
                        <?php } ?>
                        </tr>
                    </tfoot>
                </table></div>
                <?php //endif; ?>
               
            </div>
        </div>
         </form>
    </div>
</div>
<div class="modal" tabindex="-1" role="dialog"  aria-hidden="true" id="recurringConfirmModal">
    <div class="modal-dialog modal-dialog-centered"  style="max-width: 850px!important;"  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title text-primary bookkeepingModelTitle">
                    Payment Details
                </h3>
                
                <button type="button" class="close closeBtn" data-dismiss="modal" aria-label="Close" id="VatReclaim">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class = "col-lg-12 clsContainer">
                    
                    <div class="row">
                        <div class="col-lg-12">
                           <span>
                            <label>Start Date:</label><span id="startDate"></span>
                           </span>
                           <span style="float: right;">
                            <label>End Date:</label><span id="endDate"></span>
                           </span>
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch">
                                <div class="card-body">                                        
                                    <table class="table table-hover recurringTableData">
                                        <thead class="thead-light">
                                            <tr>
                                                <th><?=lang('UI.payroll.label.employeename')?></th>
                                                <th><?=lang('UI.payroll.label.nil')?></th>
                                                <th><?=lang('UI.payroll.label.gross')?></th>
                                                <th><?=lang('UI.payroll.label.prsier')?></th>
                                                <th><?=lang('UI.payroll.label.prsiee')?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!--end::Card-->
                        </div>
                    </div>
                    
                </div>
            </div>
      <div class="modal-footer">
          <div class="">      
             <button type="button" id="recurringConfirmModalCancelBtn" class="btn btn-secondary btn-hover-primary  btn-round border-1 font-weight-bolder px-10 py-2" style="margin-right: 570px;">Cancel</button>
             <button type="button" id="recurringConfirmModalBtn" class="btn btn-primary  btn-round border-1 font-weight-bolder px-10 py-2" style="float:right;">Submit</button>
    </div>
      </div>
        </div>
    </div>
</div>
<div class="modal" tabindex="-1" role="dialog"  aria-hidden="true" id="PayrollNetSalaryWarningModal">
    <a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary" id="PayrollNetSalaryWarningModalClsBtn" data-dismiss="modal" style="float:right;">
            <i class="ki ki-close icon-xs text-muted"></i>
        </a>
    
        <div>
            <div><h2 id="PayrollNetSalaryWarningModalHead">Warning!</h2>
                <p class="PayrollNetSalaryWarningModalParagrph">Please be aware…</p>
                <p class="PayrollNetSalaryWarningModalParagrph1">We recommend that gross salary instructions rather than net salary instructions are used. This is because it is easier to control the total cost to your company of salary payments as gross salary includes the statutory deductions. Click here for<a href="#" id="netSalaryVSgrossSalary"> more information.</a></p>                
            </div>
        </div><br><br>
        <div class="">      
             <button type="button" id="PayrollNetSalaryWarningModalCancelBtn" class="btn btn-secondary btn-hover-primary  btn-round border-1 font-weight-bolder px-10 py-2">Cancel</button>
             <button type="button" id="PayrollNetSalaryWarningModalBtn" class="btn btn-primary  btn-round border-1 font-weight-bolder px-10 py-2" style="float:right;">I understand, set to Net Salary</button>
    </div>
</div>
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/bootstrap-datepicker.js') ?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/recurring.js')?>"></script>
<script src="<?=base_url('custom/js/pages/netSalaryVSgrossSalary.js')?>"></script>
<?= view("layout/partials/_extras/offcanvas/netSalaryVSgrossSalary.php") ?>
