<?php
$attributes                 = array('id' => 'CompanySummaryForm', 'name' => 'CompanySummaryForm');
echo form_open('', $attributes);
$PlcSeniorManagerAttribute  = [
                                'id'        => 'kt_datatable_manager',
                                'class'     => 'form-control select2drop clsSelectReadonly',
                              ];
$plcseniormanager['']   = '--Select manager--';
foreach ($managers as $manager) {
    $plcseniormanager[$manager->Id]  =  $manager->ListDesc." / ".$manager->Junior;
}
?>
<input type="hidden" name="year" value="" id="year">
<input type="hidden" name="crmCompanyId" value="" id="crmCompanyId">
<input type="hidden" name="reviewPeriod" value="" id="reviewPeriod">
<input type="hidden" name="reviewPeriodEndDate" value="" id="reviewPeriodEndDate">
<?php echo form_close();?>
<div class="d-flex flex-column-fluid flex-row-fluid">
    <!--begin::Container-->
    <div class="container-fluid scroll" data-scroll="true" data-wheel-propagation="true">
        <!--begin::Card-->
        <div class="card card-custom cls-100">
            <div class="card-header flex-wrap border-0 pt-4 pb-0">
                <div class="card-title">
                    <h3 class="card-label"><?=lang('UI.review.label.summary')?>
                        <span class="d-block text-muted pt-2 font-size-sm"><?=lang('General.labels.total')?> : <span class="pl-1 clsLabelCount"></span></span>
                    </h3>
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
                                <div class="col-md-4 my-2 my-md-0">
                                    <div class="d-flex align-items-center">
                                        <label class="mr-4 mb-0 d-none d-md-block">Quality Review Status:</label>
                                        <select class="form-control clsDatatableFilter select2drop clsSelectMultiple" id="kt_datatable_QRstatus"  multiple="multiple">
                                            <?php foreach(REVIEW_STATUS as $key => $val) : ?>
                                                <option value="<?=$key?>"><?=$val?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <a href="#" id="kt_datatable_status_clear" class="btn font-weight-bold ml-n10" style="z-index:10">
                                            <i class="ki ki-bold-close icon-sm"></i>
                                        </a>
                                    </div>
                                </div> 
                                <div class="col-md-4 my-2 my-md-0">
                                    <div class="d-flex align-items-center">
                                        <label class="mr-4 mb-0 d-none d-md-block">Customer Review Status:</label>
                                        <select class="form-control clsDatatableFilter select2drop clsSelectMultiple" id="kt_datatable_CRstatus"  multiple="multiple">
                                            <?php foreach(REVIEW_STATUS as $key => $val) : ?>
                                                <option value="<?=$key?>"><?=$val?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <a href="#" id="kt_datatable_status_clear" class="btn font-weight-bold ml-n10" style="z-index:10">
                                            <i class="ki ki-bold-close icon-sm"></i>
                                        </a>
                                    </div>
                                </div> 
                            </div>
                        </div>
                    </div>
                 <div class="clearfix">&nbsp;</div>

                   <div class="row align-items-center">   
                    <div class="col-lg-12 col-xl-12"> 
                        <div class="row align-items-center">
                            <div class="col-md-3 my-2 my-md-0">
                                <div class="d-flex align-items-center">
                                    <?=form_dropdown('PlcSeniorManagerId_FK', $plcseniormanager,'',$PlcSeniorManagerAttribute); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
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
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/review.js')?>"></script>

<!--end::Page Scripts-->