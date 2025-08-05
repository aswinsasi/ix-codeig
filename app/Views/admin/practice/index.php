<?php
  //portfolio manager payroll bookkeeping
     $PlcSeniorManagerAttribute= [
        'id'        => 'kt_datatable_manager',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $plcseniormanager[''] = '--Select manager--';
    
    // foreach ($managers as $manager) {
    //     $plcseniormanager[$manager->Id] = $manager->ListDesc;
    // }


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
    // foreach ($periodYears as $period) {
    //     // print_r($period);
    //     // die();
    //     $periodYear[$period->Year]      =   $period->Year;
    // }

    // foreach ($periodMonths as $period) {
    //     // print_r($period);
    //     // die();
    //     $periodMonth[$period->Month]    =   MONTH_NAMES[$period->Month];
    // }

    $PlcAccountManagerAttribute= [
        'id'        => 'kt_datatable_Accountmanager',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $plcAccountmanager[''] = '--Select Account manager--';
    // foreach ($accManagers as $accManagers) {
    //     $plcAccountmanager[$accManagers->Id] = $accManagers->ListDesc;
    // }
?>
<div class="d-flex flex-column-fluid flex-row-fluid">
    <!--begin::Container-->
    <div class="container-fluid scroll" data-scroll="true" data-wheel-propagation="true">
        <!--begin::Card-->
        <div class="card card-custom cls-100">
            <div class="card-header flex-wrap border-0 pt-4 pb-0">
                <div class="card-title">
                    <h3 class="card-label">Practice Summary
                    </h3>
                </div>
                <div class="card-toolbar">
                    <!--begin::Button-->
                    <a href="<?=base_url('admin/practice/show')?>" class="btn btn-primary bg-navyblue  px-10 py-3  btn-round font-weight-bolder clsBtnOpenForm " id="expenseCreateBtn">
            Create
        </a>
                    <a href="<?=base_url('admin/practice/show')?>" class="btn btn-primary bg-navyblue px-10 py-3  btn-round font-weight-bolder clsBtnOpenForm" id="mobileExpenseCreateBtn" style="display:none;">
                        Create    
        </a>
                    <!--end::Button-->
                </div>
            </div>
            <div class="card-body pt-0 pb-0" >
                <!--begin: Datatable-->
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
                                
                                
                                
                            </div>
                            
                        </div>
                    </div>
                 <div class="clearfix">&nbsp;</div>

                   

                </div>
                <div class="datatable datatable-bordered datatable-head-custom" id="kt_datatable"></div>
                <!--end: Datatable-->
            </div>
        </div>
        <!--end::Card-->    
    </div>
    <!--end::Container-->
</div>
<!--begin::Page Scripts(used by this page)-->
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/select2.js')?>"></script>
<script>
    var monthNames      =   <?=json_encode(MONTH_NAMES)?>;
</script>
<?php /* 
<?= view("layout/partials/_extras/offcanvas/create-bookkeeping.php") */ ?>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/practice.js')?>"></script>

<!--end::Page Scripts-->