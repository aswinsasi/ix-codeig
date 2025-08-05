<?php
$ReminderType       =   [
                        'id'    => 'ReminderType',
                        'class' => 'form-control',
                        'name'  =>  'ReminderType',
                        ];
$PendingMonth       =   [
                        'id'    => 'PendingMonth',
                        'class' => 'form-control',
                        'name'  =>  'PendingMonth',
                        ];
$PendingYear        =   [
                        'id'    => 'PendingYear',
                        'class' => 'form-control',
                        'name'  =>  'PendingYear',
                        ];
$ReminderTypeVal    =    [
                        ''      => '--Select Reminder Type--',
                        '1'     => 'Bookkeeping',
                        '2'     => 'Payroll'
                        ];
$PendingYearVal     =    [
                        ''     => '--Select Year--',
                        date('Y')         => date('Y'),
                        date('Y') - 1     => date('Y') - 1
                        ];
$TO_EMAIL = array(
      'name'          => 'TO_EMAIL',
      'id'            => 'TO_EMAIL',
      'class'         => 'form-control',
      'value'         =>  '',
      'readonly'      =>  'readonly',
);
 
$CC_MAIL = array(
      'name'          => 'CC_MAIL',
      'id'            => 'CC_MAIL',
      'class'         => 'form-control',
      'value'         =>  '',
      'readonly'      =>  'readonly',
);

$BCC_MAIL = array(
        'name'          => 'BCC_MAIL',
        'id'            => 'BCC_MAIL',
        'class'         => 'form-control',
        'value'         => '',
        'readonly'      =>  'readonly',
);
$SUBJECT = array(
        'name'          => 'SUBJECT',
        'id'            => 'SUBJECT',
        'class'         => 'form-control',
        'value'         =>  '',
        'readonly'      =>  'readonly',
);
 $PlcSeniorManagerAttribute= [
    'id'        => 'kt_datatable_manager',
    'class'     => 'form-control select2drop clsSelectReadonly',
];
$plcseniormanager[''] = '--Select manager--';

foreach ($managers as $manager) {
    $plcseniormanager[$manager->Id] = $manager->ListDesc;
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
                                      <!--   <div class="input-icon">
                                            <input type="text" class="form-control" placeholder="<?=lang('General.labels.search')?>" id="kt_datatable_search" />
                                            <span>
                                                <i class="flaticon2-search-1 text-muted"></i>
                                            </span>
                                        </div> -->
                                    <?=form_dropdown('ReminderType',$ReminderTypeVal,'', $ReminderType) ?>


                                    </div>
                                    <div class="col-md-3 my-2 my-md-0">
                                        <div class="d-flex align-items-center">
                                            <?=form_dropdown('PendingMonth', MONTH_NAMES,'', $PendingMonth) ?>
                                        </div>
                                    </div>
                                    <div class="col-md-3 my-2 my-md-0">
                                        <div class="d-flex align-items-center">
                                            <?=form_dropdown('PendingYear',$PendingYearVal,'', $PendingYear) ?>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 my-2 my-md-0">
                                        <div class="d-flex align-items-center">
                                            <a href="#" class="btn btn-primary" id="reminderShow">Show</a>
                                        </div>
                                    </div> 
                                </div>
                        </div>
                    </div>
                <div class="clearfix">&nbsp;</div>
                <div class="card-title datatableHeadDiv" style="display: none;">
                    <h3 class="card-label"><?=lang('UI.utility.label.reminderSummary')?>
                        <span class="d-block text-muted pt-2 font-size-sm"><?=lang('General.labels.total')?> : <span class="pl-1 clsLabelCount"></span></span>
                    </h3>
                    <div class="align-items-center previewEmailBtn" style="float: right;display: none;">
                        <a href="#" class="btn btn-primary" id="previewEmail" onclick="previewEmail();">Preview</a>
                    </div>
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
                            <div class="col-md-6 my-2 my-md-0">
                                <div class="d-flex align-items-center">
                                    <?=form_dropdown('PlcSeniorManagerId_FK', $plcseniormanager,'',$PlcSeniorManagerAttribute); ?>&nbsp;&nbsp;
                                    <?=form_dropdown('PlcJuniorManagerId_FK', $plcAccountmanager,'',$PlcAccountManagerAttribute); ?>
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
<div class="modal fade bd-example-modal-lg" id="emailModal" tabindex="-1" role="dialog" aria-labelledby="emailModalInvoice" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mailModalLabel">Email Queue</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="card emailModalCard">
                <div class="card-block">
                    <div class="modal-body" id="referenceClientdetails">
                        <div class="row">
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">To</label>
                                <div class="col-sm-11">   
                                   <?php echo form_input($TO_EMAIL);?>                     
                                </div>
                            </div>
                        </div> 
                        <div class="row">   
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Cc</label>
                                <div class="col-md-11">                                                                      
                                  <?php echo form_input($CC_MAIL);?>  
                                  <input type="hidden" name="companyId" id="companyId">                
                                  <input type="hidden" name="month" id="month">                  
                                  <input type="hidden" name="year" id="year">                               
                                  <input type="hidden" name="type" id="type">                               
                                </div>
                            </div>
                        </div>    
                        <div class="row">    
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Bcc</label>
                                <div class="col-md-11">                                                                      
                                     <?php echo form_input($BCC_MAIL);?>                        
                                </div>
                            </div>
                        </div>    
                        <div class="row">    
                            <div class="form-group row col-md-12">
                                <label class="col-sm-2 col-form-label">Subject</label>
                                <div class="col-md-11 emailPreviewSubject">                                                                      
                                    <?php echo form_input($SUBJECT);?>                               
                                </div>
                            </div>
                        </div>    
                        <div class="row">    
                            
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Body</label>
                                <div class="col-md-11">
                                      <div id="EMAIL_DATA" name="EMAIL_DATA" class= "form-control" readonly="true"></div>                              
                                </div>
                            </div>
                        </div>
                        <div class="emailModalBtn">
                        <button type="button" class="btn btn-warning btn-sm" onClick="" data-dismiss="modal">Cancel</button>
                        &nbsp;&nbsp;&nbsp;
                        <input type="button" value="Send" class="btn btn-primary btn-sm btn-disable"  onclick="sendMail();" >

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--begin::Page Scripts(used by this page)-->
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/select2.js')?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/reminder.js')?>"></script>

<!--end::Page Scripts-->