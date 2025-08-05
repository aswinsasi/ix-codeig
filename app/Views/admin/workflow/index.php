<?php
  $TypeAttribute= [
        'id'        => 'Type',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $YearAttribute= [
        'id'        => 'Year',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];

    $StatusAttribute= [
        'id'        => 'Status',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];

    $ReturnTypeAttribute= [
        'id'        => 'ReturnType',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];

    $AssigneeAttribute= [
        'id'        => 'Assignee',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $AssigneeAttributePop= [
        'id'        => 'AssigneePop',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];

    $Type['']               =   '--Select--';
    $Type['UMBRELLA']       =   'UMBRELLA';
    $Type['PSC']            =   'PSC';
    $Type['PRACTICE']       =   'PRACTICE';
    $Type['ALL']            =   'ALL';

    $ReturnTypes['']                 =   '--Select--';
    $ReturnTypes['PAYE']             =   'PAYE';
    $ReturnTypes['RENTAL']           =   'RENTAL';
    $ReturnTypes['SOLE TRADE']       =   'SOLE TRADE';
    $ReturnTypes['OTHER']            =   'OTHER';





    $currentYear            =   date('Y');
    $Year['']               =   '--Select--';
    $Year[$currentYear-1]   =   $currentYear-1;
    $Year[$currentYear-2]   =   $currentYear-2;
    $Year[$currentYear-3]   =   $currentYear-3;
    $Year[$currentYear-4]   =   $currentYear-4;
    $Id                     =   '';

    $ItaxStatusVal    =    [
                        ''                                      => '--Select Status--',
                        'No Work Commenced'                     => 'No Work Commenced',
                        'Checklist Outstanding'                        => 'Checklist Outstanding',
                        'Checklist Received'                    => 'Checklist Received',
                        'Prep Tasks Completed'                  => 'Prep Tasks Completed',
                        'Ready for Review'                      => 'Ready for Review',
                        'Review Action Points'                  => 'Review Action Points',
                        'Sent to Client'                        => 'Sent to Client',
                        'Approved by Client'                    => 'Approved by Client',
                        'Client Queries'                        => 'Client Queries',
                        'Filed with Revenue'                    => 'Filed with Revenue',
                        'Post Filing Task Completed'            => 'Post Filing Task Completed',
                        'Action reqd from Revenue assement'     => 'Action reqd from Revenue assement',
                        'Invoicing complete'                    => 'Invoicing complete',
                        'Not Required File Return'              =>  'Not Required File Return',  
                        'Outstanding Fees'                      =>  'Outstanding Fees',   
                        'Passed Review With Notes'              =>  'Passed Review With Notes',  
                        'Passed Review Without Notes'           =>  'Passed Review Without Notes',
                        'Passed No Review'                      =>  'Passed No Review',        
                        'Not Using Fenero Service'              =>  'Not Using Fenero Service',        
                        ];
        $Assigneedd[''] = '-- Assignee --';                         
        foreach ($StaffData as $key => $value) {
             $Assigneedd[$value->Id] = $value->Name;
        } 
                        

?>

<style>

.datatable.datatable-default .ps > .ps__rail-y > .ps__thumb-y,
  .datatable.datatable-default .ps > .ps__rail-x > .ps__thumb-x {
    background-color: #373742; }
    .datatable.datatable-default .ps > .ps__rail-y > .ps__thumb-y:hover, .datatable.datatable-default .ps > .ps__rail-y > .ps__thumb-y:focus,
    .datatable.datatable-default .ps > .ps__rail-x > .ps__thumb-x:hover,
    .datatable.datatable-default .ps > .ps__rail-x > .ps__thumb-x:focus {
      background-color: #373742; }
 }
</style>

<div class="d-flex flex-column-fluid flex-row-fluid">
    <!--begin::Container-->
    <div class="container-fluid scroll" data-scroll="true" data-wheel-propagation="true">
        <!--begin::Card-->
        <div class="card card-custom cls-100">
            <div class="card-header flex-wrap border-0 pt-4 pb-0">
                <div class="card-title">
                    <h3 class="card-label">Workflow
                    </h3>
                    <input type="hidden" name="itaxID" id="itaxID" value="" >
                </div>

                <?php if(session()->get('ReturnClientSource')){ $btnhide = '';}else{$btnhide = 'style="display: none;"';} ?>
                <div class="card-toolbar" id="clearBtnRight" <?=$btnhide?>>
                    <a href="#" class="btn btn-primary" id="AssignBtn" onclick="assign();">Assign</a>&nbsp;&nbsp;
                    <a type="button" class="btn btn-secondary mr-2" id="btnclearFilter" onclick="clearSessionFilter()">Clear Filter</a>
                </div>


            </div>
            <div class="card-body pt-0 pb-0" >
                <!--begin: Datatable-->
                <div class="gutter-b"></div>
                <div class="mb-7">
                    <div class="row align-items-center">
                    <div class="col-lg-12 col-xl-12">
                            <div class="row align-items-center">
                                
                                
                                <div class="col-md-2 my-2 my-md-0">
                                    <div class="d-flex align-items-center">
                                        <label class="mr-3 mb-0 d-none d-md-block">Type:</label>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <?=form_dropdown('Type',$Type,session()->get('ReturnClientSource'),$TypeAttribute); ?>
                                    </div>
                                </div>

                                <div class="col-md-2 my-2 my-md-0">
                                    <div class="d-flex align-items-center">
                                        <label class="mr-3 mb-0 d-none d-md-block">Year:</label>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <?=form_dropdown('Year',$Year,session()->get('ReturnYear'),$YearAttribute); ?>
                                    </div>
                                </div>
                                <div class="col-md-2 my-2 my-md-0 searchBox" style="display: none;">
                                    <div class="d-flex align-items-center">
                                        <label class="mr-3 mb-0 d-none d-md-block">Status:</label>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <?=form_dropdown('Status',$ItaxStatusVal,session()->get('ReturnStatus'),$StatusAttribute); ?>
                                    </div>
                                </div>
                                <div class="col-md-2 my-2 my-md-0 searchBox" style="display: none;">
                                    <div class="d-flex align-items-center">
                                        <label class="mr-3 mb-0 d-none d-md-block">Return Type:</label>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <?=form_dropdown('ReturnType',$ReturnTypes,session()->get('ReturnType'),$ReturnTypeAttribute); ?>
                                    </div>
                                </div>
                                <div class="col-md-2 my-2 my-md-0 searchBox" style="display: none;">
                                    <div class="d-flex align-items-center">
                                        <label class="mr-3 mb-0 d-none d-md-block">Assignee:</label>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <?=form_dropdown('Assignee',$Assigneedd,session()->get('Assignee'),$AssigneeAttribute); ?>
                                    </div>
                                </div>
                                <div class="col-md-2 my-2 my-md-0 searchBox" style="display: none;">
                                    <div class="input-icon">&nbsp;</div>
                                    <div class="input-icon">
                                        <input type="text" class="form-control" placeholder="<?=lang('General.labels.search')?>" id="kt_datatable_search" />
                                        <span>
                                            <i class="flaticon2-search-1 text-muted"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-xl-12">
                            <div class="row align-items-center">
                            <div class="col-md-2 my-2 my-md-0 ">
                                    <div class="searchBox" style="display: none;">
                                        <?php 
                                            $checked  = '';
                                            if(session()->get('MarkAsUrgent') == 1){ 
                                                $checked = 'checked';
                                            }
                                        ?>

                                        <input type="checkbox" id="CheckUrgent" name="CheckUrgent" <?=$checked;?> class="CheckUrgent" value="1" style="display: inline;">
                                    
                                        <label class="">Marked items as urgent</label>
                                    </div>
                                </div>
                            <!-- <div class="row align-items-center" style="float:right">   --> 
                                <div class="col-md-10 my-2 my-md-0" style="float:right;padding-right: 0px;">
                                    <div class="d-flex align-items-center">&nbsp;</div>
                                    <div class="d-flex align-items-center" style="float:right">
                                        <a href="#" class="btn btn-primary searchBox" style="display: none;" id="excelBtn" onclick="showExcel();">Excel</a>&nbsp;&nbsp;
                                        <a href="#" class="btn btn-primary" id="reminderShow">Show</a>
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

<!--begin::passed review Modal-->
<div class="modal fade" id="AssignModal" role="dialog" >
    <div class="modal-dialog modal-dialog-centered"  style="max-width: 550px!important;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-primary bold " id="AssignModalTitle">Assign</h6>
                <button type="button" class="btn btn-xs btn-icon btn-light btn-hover-primary" data-dismiss="modal" aria-label="Close" id="ModalClose">
                    <i aria-hidden="true" class="ki ki-close icon-xs"></i>
                </button>
                <!--  <p class="grey-font font-12 descriptiveText">Include descriptive text on what this is.</p>  -->
            </div>
            <div class="modal-body" style="padding: 0px;">
                <div class = "col-lg-12 clsContainer" id="review" data-prefix="review">                   
                    <div class="row">
                        <div class="col-lg-12">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch">
                                <div class="card-body"> 
                                    <div class="col-12">
                                        <div class="form-group row">  
                                            <div class="col-md-10">                              
                                                <?=form_dropdown('AssigneePop',$Assigneedd,'',$AssigneeAttributePop); ?>  
                                            </div>
                                            <div class="col-md-2">
                                                <a href="#" class="btn btn-primary" id="assignConfirm" onclick="assignConfirm();">Assign</a>
                                            </div>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                            <!--end::Card-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="gutter-b"></div>
        </div>
    </div>
</div>
<!--end::passed review Modal-->



<!--begin::Page Scripts(used by this page)-->
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/select2.js')?>"></script>
<script>
    var monthNames              =   <?=json_encode(MONTH_NAMES)?>;
    var _WORK_STATUS_COLOR_     =   <?=json_encode(STATUS_COLOR)?>;
    var _WORK_STATUS_           =   <?=json_encode(WORK_STATUS)?>;
    var _ASSIGNEE_              =   <?=json_encode($Assigneedd)?>;

    var RETURN_CLIENT_SOURCE    =   '<?=session()->get('ReturnClientSource')?>';
    var RETURN_YEAR             =   '<?=session()->get('ReturnYear')?>';
    var RETURN_STATUS           =   '<?=session()->get('ReturnStatus')?>';

</script>
<?php /* 
<?= view("layout/partials/_extras/offcanvas/create-bookkeeping.php") */ ?>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/workflow.js')?>"></script>

<!--end::Page Scripts-->