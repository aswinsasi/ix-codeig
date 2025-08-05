<?php if($RecurringPayrollExists){ ?>
<div id="payrollRibbonPopup">
        <div class="row" >
        <div class="form-group active-payroll">
           <span class="swal2-icon swal2-warning swal2-icon-show" ><span class="swal2-icon-content">!</span></span>
           <p class="payrollRibbonPopupPara">There is an active  recurring payroll in place. <span class="font-fenero-blue recurringView">Review them</span></p>
            </div>           
                  
    </div> 
</div>
  <?php } ?>
<div class="container-fluid">
        
        <div class="gutter-b"></div>
        <div class="row align-items-end">
            <div class="col-8">
                 <h3 class="text-dark" id="Summary"><?=lang('UI.payroll.label.summary')?>
                 <h3 class="text-dark" id="MobileSummary" style="display:none;"><?=lang('UI.payroll.label.mobilesummary')?></h3>                                         
                 <p class="text-dark-50 payroll_smalltext">In this section you can review all payroll submitted via myFeneroPSC. To send a new payroll instruction use the “Create Submission” button.</p>
            </div>
             
        </div>
        <div class="gutter-b"></div>
    </div>
    <input type="hidden" name="RecurringPayrollExists" id="RecurringPayrollExists" value="<?=$RecurringPayrollExists?>">
   
<div class="d-flex flex-column-fluid flex-row-fluid">
    <!--begin::Container-->
    <div class="container-fluid scroll" data-scroll="true" data-wheel-propagation="true">
        <!--begin::Card-->
        <div class="card card-custom card-stretch">
            <div class="card-header flex-wrap border-0 pt-4 pb-0">

                <div class="card-title">
                    <span class="d-block text-muted pt-2 font-size-sm"><?=lang('General.labels.total')?> : <span class="pl-1 clsLabelCount"></span></span>
                </div>
                     <?php if($RecurringPayrollExists){ ?>
                        <a href="javascript:;" class="btn btn-secondary  px-10 py-3  btn-round font-weight-bolder clsBtnOpenForm" id="mobilePayrollCreateBtn" style="display:none;">
                        <?=lang('UI.payroll.button.create')?>    
                        </a>
                    <?php }else{
                        ?>
                       <a href="javascript:;" class="btn btn-primary bg-navyblue px-10 py-3  btn-round font-weight-bolder clsBtnOpenForm" id="mobilePayrollCreateBtn" style="display:none;">
                        <?=lang('UI.payroll.button.create')?>    
                       </a>
                     <?php
                        }?> 
                     
                <div class="card-toolbar">
                     <div class="d-flex align-items-center">
                        <select class="form-control clsDatatableFilter select2drop" id="kt_datatable_status">
                            <option>View all Payroll Status</option>
                             <?php foreach(WORK_STATUS as $key => $val) : if($key !='draft'){?>
                                 <option value="<?=$key?>"><?=$val?></option>
                            <?php } endforeach; ?>
                        </select>
                </div>
                    <div class="clearfix">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>

                    <!--begin::Button-->
                   <?php if($RecurringPayrollExists){ ?>
                           <a href="javascript:;" class="btn btn-secondary  px-10 py-3  btn-round font-weight-bolder clsBtnOpenForm" id="PayrollCreateBtn">
                        <?=lang('UI.payroll.button.create')?>
                        </a>
                    <?php }else{
                        ?>
                    <a href="javascript:;" class="btn btn-primary bg-navyblue  px-10 py-3  btn-round font-weight-bolder clsBtnOpenForm" id="PayrollCreateBtn">
                        <?=lang('UI.payroll.button.create')?>
                    </a>
                     <?php
                        }?> 
                    <!--end::Button-->
                </div>
            </div>
            <div class="card-body pt-0 pb-0" >
               
                <div class="mb-7">
                    <div class="row align-items-center">
                        <div class="col-lg-12 col-xl-12">
                            <div class="row align-items-center">
                                <div class="col-md-3 my-2 my-md-0">
                                    <div class="input-icon">
                                        <input type="text" class="form-control" placeholder="<?=lang('General.labels.search')?>" id="kt_datatable_search" />
                                        <span>
                                            <i class="flaticon2-search-1 text-muted"></i>
                                        </span>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <!--begin: Datatable-->
                    
                <div class="datatable datatable-bordered datatable-head-custom" id="kt_datatable"></div>

                <div class="gutter-b"></div>
                <!--end: Datatable-->
            </div>
        </div>        
        <!--end::Card-->
        <div class="gutter-b"></div>
    </div>
    <!--end::Container-->
</div>
<!--begin::Page Scripts(used by this page)-->
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/select2.js')?>"></script>
<script>
    var loggedUserId    =   <?=session()->get('plc_userID')?>;
    var _WORK_STATUS_COLOR_  =   <?=json_encode(WORK_STATUS_COLOR)?>;
    var _WORK_STATUS_  =   <?=json_encode(WORK_STATUS)?>;
    var monthNames      =   <?=json_encode(MONTH_NAMES)?>;
</script> 
<?= view("layout/partials/_extras/offcanvas/create-payroll.php") ?>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/payrun.js')?>"></script>

<!--end::Page Scripts-->