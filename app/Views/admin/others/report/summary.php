<?php
$ReportType = [
            'id'    => 'ReportType',
            'class' => 'form-control',
            'name'  =>  'ReportType',
        ];
$options  = [
            ''      => 'Select Report Type',
            'InvitationSentCompanies'        => 'System Login Report',
            'InvitationNotSentCompanies'     => 'Invitation Not Sent Report',
            //'PortalUsedCompanies'            => 'Portal Used Companies',
            //'PortalNotUsedCompanies'         => 'Portal Not Used Companies',
           ]
?>
<div class="d-flex flex-column-fluid flex-row-fluid">
    <!--begin::Container-->
    <div class="container-fluid scroll" data-scroll="true" data-wheel-propagation="true">
        <!--begin::Card-->
        <div class="card card-custom cls-100">
            <div class="card-body pt-0 pb-0" >
                <!--begin: Datatable-->
                <div class="gutter-b"></div>
                <div class="mb-7">
                    <div class="row align-items-center">
                    <div class="col-lg-12 col-xl-12">
                            <div class="row align-items-center">
                                <div class="col-md-3 my-2 my-md-0">
                                    <?=form_dropdown('ReportType',$options,'', $ReportType) ?>
                                </div>  
                                <div class="col-md-1 my-2 my-md-0">
                                    <a href="#" class="btn btn-warning" id="showReportBtn" onclick="showReport();">Show</a> 
                                </div>  
                                <div class="col-md-3 my-2 my-md-0">
                                    <a href="#" class="btn btn-primary" id="excelBtn" onclick="showReport('excel');">Excel</a> 
                                </div> 
                            </div>
                        </div>
                    </div>
                 <div class="clearfix">&nbsp;</div>
                </div>
                 <div class="card-title datatableHeadDiv" style="display: none;">
                        <span class="d-block text-muted pt-2 font-size-sm"><?=lang('General.labels.total')?> : <span class="pl-1 clsLabelCount"></span></span>
                    <div class="align-items-center previewEmailBtn" style="float: right;display: none;">
                        <a href="#" class="btn btn-primary" id="previewEmail" onclick="previewEmail();">Preview</a>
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
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/report.js')?>"></script>

<!--end::Page Scripts-->