<?php
$ReportType       =   [
                        'id'    => 'ReportType',
                        'class' => 'form-control',
                        'name'  =>  'ReportType',
                    ];
$ReportTypeVal    =   [
                        ''                          => '--Select Report Type--',
                        'InvoicesRaised'            => 'Invoices to be raised ',
                        'ReturnsWithoutReview'      => 'Returns passed without review',
                        'ReturnsReadytoReview'     => 'Returns at ‘ready to review’',
                        'IncomeTaxPracticeListclients'  => 'Income Tax Practice List Clients',
                    ];                       

?>
<style type="text/css">
.rightLabel{
    margin-left: 50px;
}
.width-100{
    width: 100% !important;
}
.width-50{
    width: 50% !important;
}
.width-30{
    width: 30% !important;
}
.width-65{
    width: 65% !important;
}
.btn-fenero-green{
    color: #FFFFFF;
    background-color: #00A850;
    border-color: #00A850;
}
.height-60{
    height: 60px !important;
}
.right-btn{
    text-align: right;
}
.pull-right{
    float: right;
}

.ColDisplay{
    display: block !important;
}
</style>
<link href="<?= base_url('assets/plugins/bootstrap-wysihtml5/bootstrap-wysihtml5.css') ?>" rel="stylesheet" type="text/css" />
<div class="d-flex flex-column-fluid flex-row-fluid">
    <!--begin::Container-->
    <div class="container-fluid scroll"  data-wheel-propagation="true">
        <!--begin::Card-->
        <div class="card card-custom cls-100">
            <div class="card-body pt-0 pb-0" >
                <!--begin: Datatable-->
                <div class="gutter-b"></div>
                <div class="mb-7">
                    <div class="row align-items-center">
                        <div class="col-lg-12 col-xl-12">
                            <div class="row align-items-center">
                                <div class="col-md-4 my-2 my-md-0">
                                    <?=form_dropdown('ReportType',$ReportTypeVal,'', $ReportType) ?>
                                </div>
                                <div class="col-md-1 my-2 my-md-0">
                                    <div class="d-flex align-items-center">
                                        <a href="#" class="btn btn-primary" onclick="showReport();">Show</a>
                                    </div>
                                </div>
                                <div class="col-md-1 my-2 my-md-0">
                                    <div class="d-flex align-items-center">
                                    <a href="#" class="btn btn-primary" id="excelBtn" onclick="showReport('excel');">Excel</a> 
                                    </div>
                                </div>
                            </div>
                    </div><br><br><br><br>
                    <div class="IncomeTaxPracticeListclients" style="display: none;padding-left:12px;">
                        <?=generateFormInput('StartDate','','start date','text', ' form-control startdate','StartDate','true') ?> 
                    </div>&nbsp;&nbsp;&nbsp; 
                    <div class="IncomeTaxPracticeListclients" style="display: none;">
                       <?=generateFormInput('EndDate','','end date','text', 'form-control enddate','EndDate','true') ?>  
                   </div>    
                <div class="clearfix">&nbsp;</div>
                </div>
                 <div class="row align-items-center filterDiv" style="display: none">   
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
                <div class="datatable datatable-bordered datatable-head-custom" id="kt_datatable"></div>
                <div class="clearfix">&nbsp;</div>
                

                <!--end: Datatable-->
            </div>
        </div>
        <!--end::Card-->    
    </div>
    <!--end::Container-->
</div>

<script language="javascript">
    var BASE_URL        =   '<?=base_url()?>'
</script>

<!--begin::Page Scripts(used by this page)-->
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/select2.js')?>"></script>
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/bootstrap-datepicker.js') ?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>

<script src="<?=base_url('assets/plugins/bootstrap-wysihtml5/wysihtml5-0.3.0.js') ?>"></script>
<script src="<?=base_url('assets/plugins/bootstrap-wysihtml5/bootstrap-wysihtml5.js') ?>"></script>

<script src="<?=base_url('custom/js/pages/admin/report.js')?>"></script>
<!--end::Page Scripts-->

