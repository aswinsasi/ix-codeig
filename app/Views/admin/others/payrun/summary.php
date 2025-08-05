<?php
//portfolio manager payroll bookkeeping
     $PlcSeniorManagerAttribute= [
        'id'        => 'kt_datatable_manager',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $plcseniormanager[''] = '--Select manager--';
    
    foreach ($managers as $manager) {
        $plcseniormanager[$manager->Id] = $manager->ListDesc;
    }
    $PeriodYearAttribute= [
        'id'        => 'kt_datatable_period_Year',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $PeriodMonthAttribute= [
        'id'        => 'kt_datatable_period_Month',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $periodYear[''] = 'Year';
    $periodMonth[''] = 'Month';
    // echo "<pre>";
    // print_r($periods);
    // die();
    foreach ($periods as $period) {
        $periodYear[$period->Year]      =   $period->Year;
        $periodMonth[$period->Month]    =   MONTH_NAMES[$period->Month];
    }

    $PlcAccountManagerAttribute= [
        'id'        => 'kt_datatable_Accountmanager',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $plcAccountmanager[''] = '--Select Account manager--';
    foreach ($accManagers as $accManagers) {
        $plcAccountmanager[$accManagers->Id] = $accManagers->ListDesc;
    }
?>
<style type="text/css">
    #kt_datatable_period_Year,#kt_datatable_period_Month{
        width: 50% !important;
    }
</style>
<div class="d-flex flex-column-fluid flex-row-fluid">
    <!--begin::Container-->
    <div class="container-fluid scroll" data-scroll="true" data-wheel-propagation="true">
        <!--begin::Card-->
        <div class="card card-custom cls-100">
            <div class="card-header flex-wrap border-0 pt-4 pb-0">
                <div class="card-title">
                    <h3 class="card-label"><?=lang('UI.payroll.label.summary')?>
                        <span class="d-block text-muted pt-2 font-size-sm"><?=lang('General.labels.total')?> : <span class="pl-1 clsLabelCount"></span></span>
                    </h3>
                </div>
                <div class="card-toolbar">
                    <a href="javascript:;" class="btn btn-primary font-weight-bolder clsBtnOpenForm">
                        <span class="svg-icon svg-icon-md">
                            <!--begin::Svg Icon | path:/metronic/theme/html/demo1/dist/assets/media/svg/icons/Design/Flatten.svg-->
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <circle fill="#000000" cx="9" cy="15" r="6" />
                                    <path d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z" fill="#000000" opacity="0.3" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span><?=lang('UI.payroll.button.create')?>
                    </a>
                    <!--end::Button-->
                </div>
            </div>
            <div class="card-body pt-0 pb-0" >
                <div class="gutter-b"></div>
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
                                <div class="col-md-3 my-2 my-md-0">
                                    <div class="d-flex align-items-center">
                                        <label class="mr-3 mb-0 d-none d-md-block"><?=lang('General.labels.select')?>:</label>
                                        <select class="form-control select2drop clsRemoteData" id="kt_datatable_company" data-list = "company">
                                            <option value="">-Select Company-</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 my-2 my-md-0">
                                    <div class="d-flex align-items-center">
                                        <label class="mr-4 mb-0 d-none d-md-block">Status:</label>
                                        <select class="form-control clsDatatableFilter select2drop clsSelectMultiple" id="kt_datatable_status"  multiple="multiple">
                                            <?php foreach(WORK_STATUS as $key => $val) : ?>
                                                <option value="<?=$key?>"><?=$val?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <a href="#" id="kt_datatable_status_clear" class="btn font-weight-bold ml-n10" style="z-index:10">
                                            <i class="ki ki-bold-close icon-sm"></i>
                                        </a>
                                    </div>
                                </div><!-- portfolio manager payroll bookkeeping -->
                                <div class="col-md-3 my-2 my-md-0">
                                    <div class="d-flex align-items-center">
                                        <label class="mr-4 mb-0 d-none d-md-block"><?=lang('UI.payroll.label.period')?>:</label>
                                       <?=form_dropdown('period', $periodYear,'',$PeriodYearAttribute); ?>
                                       <?=form_dropdown('period', $periodMonth,'',$PeriodMonthAttribute); ?>
                                       
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                 <div class="clearfix">&nbsp;</div>

                   <div class="row align-items-center">   
                    <div class="col-lg-12 col-xl-12"> 
                        <div class="row align-items-center">
                            <div class="col-md-6 my-2 my-md-0">
                                <div class="d-flex align-items-center">
                                    <?=form_dropdown('PlcSeniorManagerId_FK', $plcseniormanager,'',$PlcSeniorManagerAttribute); ?>&nbsp;&nbsp;
                                    <?=form_dropdown('PlcJuniorManagerId_FK', $plcAccountmanager,'',$PlcAccountManagerAttribute); ?>
                                </div>
                            </div>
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
    </div>
    <!--end::Container-->
</div>
<!--begin::Page Scripts(used by this page)-->
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/select2.js')?>"></script>
<script>
    var loggedUserId        =   <?=session()->get('plc_adminUserID')?>;
    var _WORK_STATUS_COLOR_ =   <?=json_encode(WORK_STATUS_COLOR)?>;
    var _WORK_STATUS_       =   <?=json_encode(WORK_STATUS)?>;
    var monthNames          =   <?=json_encode(MONTH_NAMES)?>;
</script> 
<?= view("layout/partials/_extras/offcanvas/create-payroll.php") ?>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/payrun.js')?>"></script>

<!--end::Page Scripts-->