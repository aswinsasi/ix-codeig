<div class="d-flex flex-column-fluid flex-row-fluid">
    <!--begin::Container-->
    <div class="container-fluid scroll" data-scroll="true" data-wheel-propagation="true">
        <!--begin::Card-->
          <div class="row align-items-end">
            <div class="col-12 headingBookKeeping">
                <h2><?=lang('UI.bookkeeping.label.summary')?></span> </h2>               
                <p class="text-dark-50">In this section you can review all bookkeeping submitted via myFeneroPSC. To send a new bookkeeping submission use the “Create Submission” button..</p>
            </div>
             <div class="col-12 headingBookKeepingMobile" style="display:none;">
                <h2><?=lang('UI.bookkeeping.label.summary1')?></span> </h2>               
            </div>    
        </div>
        <div class="card card-custom">
            <div class="card-header flex-wrap border-0 pt-4 pb-0">
                <div class="card-title">
<!--                     <h3 class="card-label"><?=lang('UI.bookkeeping.label.summary')?>
 -->                        <span class="d-block text-muted pt-2 font-size-sm"><?=lang('General.labels.total')?> : <span class="pl-1 clsLabelCount"></span></span>
                    </h3>
                </div>
                  <a href="javascript:;" class="btn btn-primary bg-navyblue px-6 py-2  btn-round  clsBtnOpenForm" id="mobileBookKeepingCreateBtn" style="display:none;">
                        <?=lang('UI.bookkeeping.button.createMobile')?>
                    </a>
                <div class="card-toolbar">
                    <div class="d-flex align-items-center">
                      <select class="form-control clsDatatableFilter select2drop" id="kt_datatable_status"  data-field="BookKeepingStatus">
                        <option>View all Bookkeeping Status</option>
                        <?php foreach(WORK_STATUS as $key => $val) : if($key !='draft'){?>
                             <option value="<?=$key?>"><?=$val?></option>
                                <?php } endforeach; ?>
                        </select>
                    </div>
                    <div class="clearfix">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>

                    <!--begin::Button-->
                    <a href="javascript:;" class="btn btn-primary bg-navyblue px-10 py-3  btn-round font-weight-bolder clsBtnOpenForm" id="BookKeepingCreateBtn">
                        <?=lang('UI.bookkeeping.button.create')?>
                    </a>
                    <!--end::Button-->
                </div>
            </div>
            <div class="card-body pt-0 pb-0" >
            <div class="gutter-b bookkeepingSearch" ></div>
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
                               <!--  <div class="col-md-5 my-2 my-md-0">
                                    <div class="d-flex align-items-center">
                                        <label class="mr-4 mb-0 d-none d-md-block">Status:</label>
                                        <select class="form-control clsDatatableFilter select2drop clsSelectMultiple" id="kt_datatable_status"  multiple="multiple" data-field="BookKeepingStatus">
                                            <?php //foreach(WORK_STATUS as $key => $val) : if($key !='draft'){?>
                                                <option value="<?=$key?>"><?=$val?></option>
                                            <?php //} endforeach; ?>
                                        </select>
                                        <a href="#" id="kt_datatable_status_clear" class="btn font-weight-bold ml-n10 clsBtnSelectClear" style="z-index:10;display:none;">
                                            <i class="ki ki-bold-close icon-sm"></i>
                                        </a>
                                        <a href="#" id="kt_datatable_status_arrow" class="btn font-weight-bold ml-n10 clsBtnSelectDown" style="z-index:10">
                                            <i class="ki ki-arrow-down icon-sm"></i>
                                        </a>
                                    </div>
                                </div>  -->
                            </div>
                        </div>
                    </div>
                </div>
                <!--begin: Datatable-->
                <div class="datatable datatable-bordered datatable-head-custom" id="kt_datatable"></div>
                <!--end: Datatable-->
                <div class="gutter-b"></div>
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
    var langValidation  =   <?=json_encode(lang('Validation'))?>;
    var langPages       =   <?=json_encode(lang('PagAdminUI.company'))?>;
    var monthNames      =   <?=json_encode(MONTH_NAMES)?>;
    var _WORK_STATUS_  =   <?=json_encode(WORK_STATUS)?>;
    var _WORK_STATUS_COLOR_  =   <?=json_encode(WORK_STATUS_COLOR)?>;
</script> 
<?= view("layout/partials/_extras/offcanvas/create-bookkeeping.php") ?>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/bookkeeping.js')?>"></script>

<!--end::Page Scripts-->