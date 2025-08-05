<?php
    $payrunStatus   = strtolower($payrunData->data->PayrunStatus);  
    $isProcessed    = $payrunStatus =='processed' ? true : false;
    $isLocked       = $payrunStatus =='pending' || $payrunStatus == 'submitted'|| $payrunStatus == 'in-progress' ? false : true;
    $IsNetSalary    =   $payrunData->data->PayrunNetSalarySubmission;
    $payrollDate    =   sqlToDate($employeesData[0]->PayrollDate);

    // echo "<pre>";
    // print_r($employeesData);
?>
<link href="<?=base_url('assets/plugins/custom/uppy/uppy.bundle.css')?> " rel="stylesheet" type="text/css" />
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container-fluid">
        <div class="card card-custom ">
            <div class="card-header">
                <div class="card-title">
                    <span class="text-<?= WORK_STATUS_COLOR[strtolower($payrunData->data->PayrunStatus)] ?> mr-5"> 
                        <?=lang('UI.payroll.label.details')?>
                    </span>
                    <span class="label label-lg font-weight-bolder label-rounded label-<?= WORK_STATUS_COLOR[strtolower($payrunData->data->PayrunStatus)] ?> label-inline">
                    <?= WORK_STATUS[strtolower($payrunData->data->PayrunStatus)]?>
                    </span>&nbsp;&nbsp;&nbsp;
                    <?php if($IsNetSalary == 1){?>
                     <span class=" mr-5" style="color:  #EE2D41; font-size: 14px;font-weight: 700"> 
                     This submission was made on Net Salary!
                    </span>
                <?php } ?>
                </div>
                <div class="card-toolbar">
                    <a href="<?=base_url('admin/payrun') ?>" class="btn btn-light-primary font-weight-bolder mr-2">
                    <i class="ki ki-long-arrow-back icon-sm"></i><?=lang('UI.payroll.button.summary')?></a>
                </div>
            </div>
            <div class="card-body">
            <form method="post" action="" name="formPayroll" id="formPayroll">    
                <div class="form-group row mt-3">
                    <label class="col-lg-1 col-form-label text-right">Period : </label>
                    <div class="col-lg-3">
                        <?=generateFormInput('payrunYear', $payrunData->data->PayrunYear, '', 'hidden', ' ', '')?>                
                        <?=generateFormInput('payrunMonth', ($payrunData->data->PayrunMonth)-1, '', 'hidden', ' ', '')?>
                        <input readonly type="text" class="form-control" value="<?=MONTH_NAMES[$payrunData->data->PayrunMonth]?> <?=$payrunData->data->PayrunYear?>"/>
                    </div>
                    <label class="col-lg-1 col-form-label text-right">Company : </label>
                    <div class="col-lg-3">
                        <input readonly type="text" class="form-control" value="<?=$companyData->data->CompanyName?>"/>
                    </div>
                    <label class="col-lg-1 col-form-label text-right">Payroll Date : </label>
                    <div class="col-lg-3">
                        <?=generateFormInput('payrollDate',$payrollDate, lang('UI.payroll.forms.payrollDate.placeholder'),'','form-control clsTableButton','',1) ?>
                    </div>
                </div>
            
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
                <table class="table table-hover clsTableAlignMiddle">
                    <thead class="thead-light">
                        <tr>
                            <th><?=lang('UI.payroll.label.employeename')?></th>
                            <th><?=lang('UI.payroll.label.pps')?></th>
                            <th width="150" class=""><?=lang('UI.payroll.label.payroll')?></th>
                            <th width="100">
                                <label class="checkbox checkbox-danger checkbox-outline">
                                    <input type="checkbox" class="chkPayAll" <?php if($isLocked){ echo 'disabled';}?> />
                                    <span></span>
                                    &nbsp;<?=lang('UI.payroll.label.nil')?>
                                </label>
                            </th>
                            <th width="200" class="text-right"><?php if($IsNetSalary == 1) echo lang('UI.payroll.label.net');else echo lang('UI.payroll.label.gross');?></th>
                            <th width="200" class="text-right"><?=lang('UI.payroll.label.prsier')?></th>
                            <th width="200" class="text-right"><?=lang('UI.payroll.label.prsiee')?></th>
                            <th width="0"   class="text-center"><?=lang('UI.payroll.label.payslip')?></th>
                            <th width="0"   class="text-center"><?=lang('UI.payroll.label.bik')?></th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $formLoop = 0;
                            foreach($employeesData as $emp) : 
                                $formLoop++;
                        ?>
                            <tr id="trPayroll<?=$emp->PayrollId?>" data-id="<?=$emp->PayrollId?>">
                            <td><?=$emp->EmployeeFirstName.' '.$emp->EmployeeLastName?></td>
                            <td><?=$emp->EmployeePPS?></td>
                            <td><?=isset($emp->PayrollDate)?sqlToDate($emp->PayrollDate):'-';?></td>
                            <td>
                                <label class="checkbox checkbox-danger checkbox-outline">
                                    <input type="checkbox" class="chkPay" name="nilPay<?=$formLoop?>" id="nilPay<?=$formLoop?>" vlaue="1"
                                        <?php if($isLocked){echo 'disabled';} ?>  
                                        <?php if($emp->PayrollIsNull == 1){echo 'checked';} ?>  
                                    />
                                    <span></span>                                    
                                </label>
                            </td>
                            <td class="text-right"><?=generateFormInput('PayrollGrossSalary'. $formLoop, isset($emp->PayrollGrossSalary)?number_format($emp->PayrollGrossSalary,2):'', '','text', 'form-control text-right uinp') ?></td>
                            <td class="text-right"><?=generateFormInput('PayrollPensionEE'. $formLoop, isset($emp->PayrollPensionEE)?number_format($emp->PayrollPensionEE,2):'', '','text', 'form-control text-right uinp') ?></td>
                            <td class="text-right"><?=generateFormInput('PayrollPensionER'. $formLoop, isset($emp->PayrollPensionER)?number_format($emp->PayrollPensionER,2):'', '','text', 'form-control text-right uinp') ?></td>
                            <td class="text-center align-middle">
                                <?=generateFormInput('PayrollIsNull'.$formLoop, 0, '', 'hidden', 'clsPayrollIsNull ', '')?>
                                <?php 
                                    $displayUpStyle = "";
                                    $displayDownStyle = "display:none;";
                                    $fileKey_64 = '';
                                    
                                    if($emp->PayrollPayslipFile) 
                                    { 
                                        $fileKey_64 = base64_encode($emp->PayrollPayslipFile);
                                        $displayUpStyle = "display:none;";
                                        $displayDownStyle = "";
                                    }
                                    
                                    if(empty($emp->PayrollId)) //if payroll hasn't been created for this employee
                                    {
                                        $displayUpStyle = "display:none;";
                                        $displayDownStyle = "display:none;";
                                    }
                                        
                                ?>
                                <span class="clsFileButtonsContainer" data-id="<?=$emp->PayrollId ?>" data-file-field="PayrollPayslipFile" data-file-type="Payroll">
                                    
                                    <a href="<?= base_url('admin/getfile').'/'.$fileKey_64 ?>" class="btn btn-lg  btn-icon btn-circle btn-light-success clsBtnFileDownload" style="<?=$displayDownStyle?>"  data-toggle="tooltip" data-html="true" title="Download Payslip <span><i class='fas fa-file-download'></i></span>">
                                        <i class = "fas fa-file-download icon-lg" ></i>
                                    </a>
                                    
                                    <i class = "flaticon-cancel text-bold text-warning text-hover-danger clsBtnFileDelete " style="<?=$displayDownStyle?>" data-toggle="tooltip" title="Delete Payslip" data-filekey64 = "<?=$fileKey_64?>"> </i>

                                    <a  class="btn btn-lg  btn-icon btn-circle btn-light-warning clsBtnFileUpload"  style="<?=$displayUpStyle?>" data-toggle="tooltip" title="Upload Payslip">
                                        <i class = "fas fa-file-upload icon-lg">
                                        </i>
                                    </a>
                                </span>
                                 
                                <?=generateFormInput('PaySlip'.$formLoop, $emp->PayrollPayslipFile, '', 'hidden', 'hiddenPayslip', '')?> 
                                
                              
                            </td>
                            <td class="text-center"><?php if($emp->BikStatus == 'processed') echo 'Yes'; else echo 'No';?></td>

                        </tr>
                        <?=generateFormInput('PayrollEmployeeId_FK'.$formLoop, $emp->EmployeeId, '', 'hidden', ' ', '')?>
                        <?=generateFormInput('PayrollId'.$formLoop, $emp->PayrollId, '', 'hidden', ' ', '')?>
                        
                        <?php endforeach ?>
                        <?=generateFormInput('itemCount', $formLoop, '', 'hidden', ' ', '')?>
                        <?=generateFormInput('PayrunId_FK', $payrunData->data->PayrunId, '', 'hidden', ' ', '')?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" class="text-left">
                                <?php 
                                    $displayUpStyle = "";
                                    $displayDownStyle = "display:none;";
                                    $fileKey_64 = '';
                                    
                                    if($payrunData->data->PayrunSummaryFile) 
                                    { 
                                        $fileKey_64 = base64_encode($payrunData->data->PayrunSummaryFile);
                                        $displayUpStyle = "display:none;";
                                        $displayDownStyle = "";
                                    }
                                ?>
                                <span class="clsFileButtonsContainer" data-id="<?=$payrunData->data->PayrunId ?>" data-file-field="PayrunSummaryFile" data-file-type="Payrun">
                                    <a href="<?= base_url('admin/getfile').'/'.$fileKey_64 ?>" class="btn btn-primary mr-3 clsBtnFileDownload" id="btnViewPayrollSummary" style="<?=$displayDownStyle?>" >View Payroll Summary</a>

                                    <i class = "flaticon-cancel text-bold text-warning text-hover-danger clsBtnFileDelete"  style="<?=$displayDownStyle?>" data-toggle="tooltip" title="Delete Payslip" data-filekey64 = "<?=$fileKey_64?>"> </i>

                                    <a  class="btn btn-light-primary clsBtnFileUpload" data-toggle="tooltip" title="Upload Payroll Summary File" style="<?=$displayUpStyle?>">
                                        <i class = "fas fa-file-upload"> </i>Upload
                                    </a>
                                </span>
                            </td>
                            <td colspan="5" class="text-right">
                                <?php //if(!$isLocked){?>
                                    <a type="button" class="btn btn-primary mr-2" id="btnSavePayroll"><?=lang('General.button.save')?></a>
                                <?php //}?>
                                
                                <?php 
                                    if($payrunStatus =='pending' || $payrunStatus == 'submitted'){
                                        $btn1    =   lang('UI.payroll.button.in-progress');
                                        $btn2    =   lang('UI.payroll.button.processed'); 

                                        $attrB1  =   'data-status = "in-progress"';
                                        $attrB2  =   'data-status = "processed"';
                                        if($payrunStatus =='pending'){
                                            $btn3    =   lang('UI.payroll.button.submitted');
                                            $attrB3  =   'data-status = "submitted"';
                                        }
                                        else{
                                            $btn3    =   lang('UI.payroll.button.pending');
                                            $attrB3  =   'data-status = "pending"';
                                        }
                                    }                                       
                                    else if($payrunStatus =='in-progress'){
                                        $btn1    =   lang('UI.payroll.button.processed'); 
                                        $btn2    =   lang('UI.payroll.button.submitted'); 
                                        $btn3    =   lang('UI.payroll.button.pending');
                                        
                                        $attrB1  =   'data-status = "processed"';
                                        $attrB2  =   'data-status = "submitted"';
                                        $attrB3  =   'data-status = "pending"';
                                    }                                        
                                    else if($payrunStatus == 'processed'){  
                                        $btn1    =   lang('UI.payroll.button.in-progress');      
                                        $btn2    =   lang('UI.payroll.button.submitted'); 
                                        $btn3    =   lang('UI.payroll.button.pending');   
                                        
                                        $attrB1  =   'data-status = "in-progress"';
                                        $attrB2  =   'data-status = "submitted"';
                                        $attrB3  =   'data-status = "pending"';
                                    }
                                ?>
                                    
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-danger btnStatusClick" <?=$attrB1?>><?=$btn1?></button>
                                        <button type="button" class="btn btn-danger dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item btnStatusClick" href="javascript:;" <?=$attrB2?>><?=$btn2?></a>
                                            <a class="dropdown-item btnStatusClick" href="javascript:;" <?=$attrB3?>><?=$btn3?></a>
                                        </div>
                                    </div>
                                <?php //}?>           
                            </td>
                        </tr>
                    </tfoot>
                </table>
                <?php endif; ?>
                </form>
            </div>
        </div>
        <!--End Card-->
        <div class="gutter-b"></div>
        <div class="card card-custom " id="cardUnprocessed">
            <div class="card-header clsCard">
                <div class="card-title">
                    <h6 class="card-label"><?=lang('UI.payroll.label.pSummary')?> 
                    <span class="d-block text-muted pt-2 font-size-sm"><?=lang('General.labels.total')?> : <span class="pl-1 clsLabelCount"></span></span>    
                    </h6>              
                </div>
                <div class="card-toolbar">
                    <a href="#" class="btn btn-icon btn-sm btn-circle  btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body pt-0 pb-0" >
                <div class="gutter-b"></div>
                <!--begin: Datatable-->
                <div class="datatable datatable-bordered datatable-head-custom" id="kt_datatable_processed"></div>
                
                <!--end: Datatable-->
                <div class="gutter-b"></div>
            </div>
        </div>
        <!--end::Card-->  
    </div>
</div>
<div class="modal fade signoutModal" id="cnfrmMailModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header text-center">

        <p class="col-11 font-weight-bolder" style="font-size:17px"  id="exampleModalLabel">Do you want to send an email notification to the client?</p>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <button type="button" id="cnfrmMailModalBtnNo" class="btn btn-secondary btn-hover-primary btn-round border-1 font-weight-bolder px-10">No</button>
        <button type="button" id="cnfrmMailModalBtnYes" class="btn btn-primary btn-round border-1 font-weight-bolder px-10">Yes</button>
      </div>
      <div class="modal-footer">
        
        
      </div>
    </div>
  </div>
</div>
<script>
    var _COMPANYID_             =   <?=$payrunData->data->PayrunCompanyId_FK?>;
    var _PAYRUNID_              =   <?=$payrunData->data->PayrunId?>;
    var _WORK_STATUS_COLOR_     =   <?=json_encode(WORK_STATUS_COLOR)?>;
    var _WORK_STATUS_           =   <?=json_encode(WORK_STATUS)?>;
    var _MONTH_NAMES_           =   <?=json_encode(MONTH_NAMES)?>;
</script> 
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/bootstrap-datepicker.js') ?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('assets/plugins/custom/uppy/uppy.bundle.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/payroll.js')?>"></script>