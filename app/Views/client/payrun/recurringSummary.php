
 <div class="container-fluid">
        
        <div class="gutter-b"></div>
        <div class="row align-items-end">
            <div class="col-8">
                 <h3 class="text-dark" id="Summary"><?=lang('UI.payroll.label.recurring')?></h3>
                 <h3 class="text-dark" id="MobileSummary" style="display:none;"><?=lang('UI.payroll.label.recurring')?></h3>                                         
                 <p class="text-dark-50 payroll_smalltext">You can set up a recurring payroll instruction here.</p>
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
                        
                    </h3>
                </div>
                       <a href="javascript:;" class="btn btn-primary bg-navyblue  px-10 py-3  btn-round font-weight-bolder clsBtnOpenForm" id="mobilePayrollCreateBtn" style="display:none;">
                        <?=lang('UI.payroll.button.create')?>
                            
                        </a>
                <div class="card-toolbar">
                    

                    <!--begin::Button-->
                    <a href="javascript:;" class="btn btn-primary bg-navyblue px-10 py-3  btn-round font-weight-bolder clsBtnOpenForm" id="PayrollCreateBtn">
                        <?=lang('UI.payroll.button.create')?>
                    </a>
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
    // var _WORK_STATUS_COLOR_  =   <?=json_encode(WORK_STATUS_COLOR)?>;
    // var _WORK_STATUS_  =   <?=json_encode(WORK_STATUS)?>;
    // var monthNames      =   <?=json_encode(MONTH_NAMES)?>;
</script> 
<?= view("layout/partials/_extras/offcanvas/create-payroll.php") ?>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/recurring.js')?>"></script>

<!--end::Page Scripts-->