<?php
    //print_r($payrunData->data);
    $payrunStatus   =   strtolower($payrunData->data->PayrunStatus);  
    $isProcessed    =   $payrunStatus =='processed' ? true : false;
    $isMydraft      =   $payrunStatus =='pending' ? true : false;
    $isLocked       =   $payrunStatus =='pending' || $payrunStatus == 'submitted' ? false : true;
    $payrunYear     =   ($payrunData->data->PayrunYear)?$payrunData->data->PayrunYear:""; 
    $payrunMonth    =   ($payrunData->data->PayrunMonth)?($payrunData->data->PayrunMonth - 1):""; 
    $payrollDate    =   isset($employeesData[0]->PayrollDate)?sqlToDate($employeesData[0]->PayrollDate):"";
    $IsNetSalary    =   $payrunData->data->PayrunNetSalarySubmission;
    

?>

<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-4">
                <a href="<?=base_url('payrun') ?>" class="font-size-h4 font-weight-bolder text-muted text-hover-dark-50">
                    <i class="ki ki-arrow-back icon-md"></i>
                    <?=lang('UI.payroll.button.summary')?>
                </a>
            </div>
        </div>
        <div class="gutter-b"></div>
        <div class="row align-items-end">
            <div class="col-8">
                <?php if($isMydraft){?>
                <h2 class="text-success">Step 2 <span class="text-muted"> of 2 </span> </h2>
                <h2 >Create a new Payroll</h2>
                <?php }?>
                <p class="text-dark-50 payroll_smalltext">Please enter the details of your company payroll instruction below. </p> 
            </div>
            <div class="col-4 text-right ">
                <?php if($payrunData->data->PayrunSummaryFile){
                    $fileKey_64 = base64_encode($payrunData->data->PayrunSummaryFile);
                ?>
                    <a href="<?= base_url('getfile').'/'.$fileKey_64 ?>"  class="btn btn-success btn-round font-weight-bold mr-2">
                        <?=lang('UI.payroll.button.paysummary')?>
                        <img src="<?= base_url('custom/media/download-icon.png') ?>" class="max-h-20px" alt=""/>
                    </a>
                <?php }?> 
            </div>
        </div>
        
        <form method="post" action="" name="formPayroll" id="formPayroll"> 
        <div class="gutter-b"></div>
        <div class="card card-custom ">
            <div class="card-header">
                <div class="card-title">
                    <span class="text-<?= WORK_STATUS_COLOR[strtolower($payrunData->data->PayrunStatus)] ?> mr-5"> 
                        <?= MONTH_NAMES[$payrunData->data->PayrunMonth] ?> - <?= $payrunData->data->PayrunYear ?>
                    </span>
                    <span class="label label-lg font-weight-bolder label-rounded label-<?= WORK_STATUS_COLOR[strtolower($payrunData->data->PayrunStatus)] ?> label-inline">
                        <?= WORK_STATUS[strtolower($payrunData->data->PayrunStatus)]?>
                    </span>
                </div>
               
            </div>
            <div class="card-body">  
                <?php if(strtolower($payrunData->data->PayrunStatus) == 'nil payroll') : ?>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="card card-custom bg-light-warning">
                            <div class="card-header border-0">
                                <div class="card-title">
                                    <span class="card-icon">
                                        <i class="flaticon2-chat-1 text-primary"></i>
                                    </span>
                                    <span class="font-size-lg">
                                        <?=lang('UI.payroll.label.nilpaymessage')?>
                                    </span>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>                     
                <?php else : ?>
                <div class="form-group row ">                   
                    <label style="margin-left: 15px;"><?=lang('UI.payroll.forms.payrollDate.label')?></label>
                    <div class="col-lg-3" style="margin-top: -8px;">
                        <?=generateFormInput('payrollDate',$payrollDate, lang('UI.payroll.forms.payrollDate.placeholder'),'','form-control clsTableButton','',1) ?>
                    </div>
                </div>
               <div class="payroll_scrollmobile">    
                <table class="table table-hover   clsTableAlignMiddle clsTableButton payroll_scrollmobile">
                    <thead class="thead-light">
                        <tr>
                            <th><?=lang('UI.payroll.label.employeename')?></th>
                            <th><?=lang('UI.payroll.label.pps')?></th>
                            <th>
                                <label class="checkbox  checkbox-outline">
                                    <input type="checkbox" class="chkPayAll" <?php if($isLocked){ echo 'disabled';}?> />
                                    <span></span>
                                    &nbsp;<?=lang('UI.payroll.label.nil')?>
                                </label>
                            </th>
                            <th width="200" class="text-right"><?php if(!$isLocked && $payrunStatus == DEFAULT_WORK_STATUS){ ?>
                                <select class="form-control clsRemoteData" id="payrollSalaryType" data-list = "company" style="font-weight:600"><option value="0"><?=lang('UI.payroll.label.gross')?></option><option value="1"><?=lang('UI.payroll.label.net')?></option></select><?php } else{ if($IsNetSalary == 1) echo lang('UI.payroll.label.net');else echo lang('UI.payroll.label.gross');}?></th>
                            <th width="200" class="text-right"><?=lang('UI.payroll.label.prsier')?></th>
                            <th width="200" class="text-right"><?=lang('UI.payroll.label.prsiee')?></th>
                            <th width="0"   class="text-center"><?php if ($isProcessed){ echo lang('UI.payroll.label.payslip'); }?></th>
                            <th width="0"   class="text-center"><?=lang('UI.payroll.label.bik')?></th>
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
                                <label class="checkbox checkbox-outline">
                                    <input type="checkbox" class="chkPay" name="nilPay<?=$formLoop?>" id="nilPay<?=$formLoop?>" vlaue="1" 
                                        <?php if($isLocked){echo 'disabled';} ?>  
                                        <?php if($emp->PayrollIsNull == 1){echo 'checked';} ?>  
                                    />
                                    <span></span>
                                    
                                </label>
                            </td>
                            <td class="text-right "><?=generateFormInput('PayrollGrossSalary'. $formLoop, isset($emp->PayrollGrossSalary)?number_format($emp->PayrollGrossSalary,2):'', '','text', 'form-control text-right uinp mobilecolumn','',$isLocked) ?></td>
                            <td class="text-right"><?=generateFormInput('PayrollPensionEE'. $formLoop, isset($emp->PayrollPensionEE)?number_format($emp->PayrollPensionEE,2):'', '','text', 'form-control text-right uinp mobilecolumn','',$isLocked) ?></td>
                            <td class="text-right"><?=generateFormInput('PayrollPensionER'. $formLoop, isset($emp->PayrollPensionER)?number_format($emp->PayrollPensionER,2):'', '','text', 'form-control text-right uinp mobilecolumn','',$isLocked) ?></td>
                            <td class="text-center align-middle">
                                <?=generateFormInput('PayrollIsNull'.$formLoop, 0, '', 'hidden', 'clsPayrollIsNull ', '')?>
                                <?php if($emp->PayrollPayslipFile){ 
                                    $fileKey_64 = base64_encode($emp->PayrollPayslipFile);
                                ?>
                                <a href="<?= base_url('getfile').'/'.$fileKey_64 ?>" class="btn btn-lg  btn-icon" data-toggle="tooltip" data-placement="top" title="Download PDF">
                                    <img src="<?= base_url('custom/media/pdf-icon.png') ?>" class="max-h-40px" alt="" />
                                    </i>
                                </a>
                                <?php } ?>
                            </td>
                            <td class="text-center"><?php if($emp->BikStatus == 'processed') echo 'Yes'; else echo 'No';?></td>
                        </tr>
                        <?=generateFormInput('PayrollEmployeeId_FK'.$formLoop, $emp->EmployeeId, '', 'hidden', ' ', '')?>
                        <?=generateFormInput('PayrollId'.$formLoop, $emp->PayrollId, '', 'hidden', ' ', '')?>
                        <?php endforeach ?>
                        <?=generateFormInput('itemCount', $formLoop, '', 'hidden', ' ', '')?>
                        <?=generateFormInput('PayrunId_FK', $payrunData->data->PayrunId, '', 'hidden', ' ', '')?>                        
                        <?=generateFormInput('payrunYear', $payrunYear, '', 'hidden', ' ', '')?>                        
                        <?=generateFormInput('payrunMonth', $payrunMonth, '', 'hidden', ' ', '')?>                        
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="8" class="text-right">
                                <?php 
                                if(!$isLocked && $payrunStatus == DEFAULT_WORK_STATUS){?>
                                    <button type="button" class="btn btn-secondary btn-hover-primary btn-round mr-2" id="btnSavePayroll"><?=lang('General.button.save-submit')?></button>
                                <?php }?>
                                       
                            </td>
                        </tr>
                    </tfoot>
                </table></div>
                <?php endif; ?>
               
            </div>
        </div>
                                <input type="hidden" name="IsNetSalary" id="IsNetSalary" value="">

         </form>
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
<script src="<?=base_url('custom/js/pages/payroll.js')?>"></script>
<script src="<?=base_url('custom/js/pages/netSalaryVSgrossSalary.js')?>"></script>
<?= view("layout/partials/_extras/offcanvas/netSalaryVSgrossSalary.php") ?>
<script type="text/javascript">
     

    </script>