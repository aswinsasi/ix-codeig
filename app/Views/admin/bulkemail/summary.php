<?php
$ReminderType       =   [
                        'id'    => 'ReminderType',
                        'class' => 'form-control',
                        'name'  =>  'ReminderType',
                        ];
$ItaxStatus         =   [
                        'id'    => 'ItaxStatus',
                        'class' => 'form-control',
                        'name'  => 'ItaxStatus',
                        ];
$PendingYear        =   [
                        'id'    => 'PendingYear',
                        'class' => 'form-control',
                        'name'  =>  'PendingYear',
                        ];

$EmailTemplate      =   [
                        'id'    => 'EmailTemplate',
                        'class' => 'form-control',
                        'name'  =>  'EmailTemplate',
                        ];

$CompanyName      =   [
                        'id'    => 'CompanyName',
                        'class' => 'form-control',
                        'name'  =>  'CompanyName',
                        ];

$OutComeType        =   [
                        'id'    => 'OutComeType',
                        'class' => 'form-control',
                        'name'  => 'OutComeType',
                        ];

$ItaxStatusVal    =    [
                        ''                                      => '--Select Status--',
                        'No Work Commenced'                     => 'No Work Commenced',
                        'Checklist Outstanding'                        => 'Checklist Outstanding',
                        'Checklist Received'                    => 'Checklist Received',
                        'Prep Tasks Completed'                  => 'Prep Tasks Completed',
                        'Ready for Review'                      => 'Ready for Review',
                        'Review Action Points'                  => 'Review Action Points',
                        'Passed Review'                         => 'Passed Review',
                        'Sent to Client'                        => 'Sent to Client',
                        'Approved by Client'                    => 'Approved by Client',
                        'Client Queries'                        => 'Client Queries',
                        'Filed with Revenue'                    => 'Filed with Revenue',
                        'Post Filing Task Completed'            => 'Post Filing Task Completed',
                        'Action reqd from Revenue assement'     => 'Action reqd from Revenue assement',
                        'Invoicing complete'                    => 'Invoicing complete',
                        ]; 
$ReminderTypeVal      =    [
                        ''          => '--Select Client Set--',
                        'UMBRELLA'  => 'UMBRELLA',
                        'PSC'       => 'PSC',
                        'PRACTICE'  => 'PRACTICE',
                        ];                       
$PendingYearVal     =    [
                        ''     => '--Select Year--',
                        date('Y')         => date('Y'),
                        date('Y') - 1     => date('Y') - 1,
                        date('Y') - 2     => date('Y') - 2,
                        date('Y') - 3     => date('Y') - 3,
                        date('Y') - 4     => date('Y') - 4
                        ];
                        
$CompanyVal['']    =   '--Select Company--';
foreach ($CompanyList as $CompanyList) {
        $CompanyVal[$CompanyList->CompanyName]    =   $CompanyList->CompanyName;
} 

$EmailTemplateVal['']    =   '--Select Email Template--';
foreach ($templateList as $template) {
        $EmailTemplateVal[$template->emailtemplate]    =   $template->emailtemplate;
} 

$coverEmailTemplatedd['']               =   '--Select Outcome Type--';
$coverEmailTemplatedd['Liability']      =   'Liability';
$coverEmailTemplatedd['Refund']         =   'Refund';
$coverEmailTemplatedd['NoLiRe']         =   'No Liability / No Refund';

$ContractorStatusdd['']                     =   '--Contractor Status--';
$ContractorStatusdd['Active']               =   'Active';
$ContractorStatusdd['Inactive']             =   'Inactive';
//$ContractorStatusdd['Opportunity']          =   'Opportunity';
//$ContractorStatusdd['Lost Opportunity']     =   'Lost Opportunity';
$ContractorStatusTemplate      =   [
                        'id'    => 'ContractorStatusdd',
                        'class' => 'form-control',
                        'name'  =>  'ContractorStatusdd',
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
      //'readonly'      =>  'readonly',
);

$BCC_MAIL = array(
        'name'          => 'BCC_MAIL',
        'id'            => 'BCC_MAIL',
        'class'         => 'form-control',
        'value'         => '',
        //'readonly'      =>  'readonly',
);
$SUBJECT = array(
        'name'          => 'SUBJECT',
        'id'            => 'SUBJECT',
        'class'         => 'form-control',
        'value'         =>  '',
       // 'readonly'      =>  'readonly',
);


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

.previewEmailModalBtn{
    float: right;
    margin-right: 23px;
    margin-bottom: 25px;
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
                                    <div class="col-md-2 my-2 my-md-0">
                                      <!--   <div class="input-icon">
                                            <input type="text" class="form-control" placeholder="<?=lang('General.labels.search')?>" id="kt_datatable_search" />
                                            <span>
                                                <i class="flaticon2-search-1 text-muted"></i>
                                            </span>
                                        </div> -->
                                    <?=form_dropdown('ReminderType',$ReminderTypeVal,'', $ReminderType) ?>


                                    </div>
                                    <div class="col-md-2 my-2 my-md-0">
                                        <div class="d-flex align-items-center">
                                            <?=form_dropdown('ItaxStatus', $ItaxStatusVal,'', $ItaxStatus) ?>
                                        </div>
                                    </div>
                                    <div class="col-md-2 my-2 my-md-0">
                                        <div class="d-flex align-items-center">
                                            <?=form_dropdown('ItaxYear',$PendingYearVal,'', $PendingYear) ?>
                                        </div>
                                    </div> 
                                    <div class="col-md-2 my-2 my-md-0">
                                        <div class="d-flex align-items-center">
                                            <?=form_dropdown('EmailTemplate', $EmailTemplateVal,'', $EmailTemplate) ?>
                                        </div>
                                    </div>                                    

                                    <div class="col-md-2 my-2 my-md-0" style="display:none;" id="ContractorStatus">
                                        <div class="d-flex align-items-center">
                                            <?=form_dropdown('ContractorStatusdd', $ContractorStatusdd,'', $ContractorStatusTemplate) ?>
                                        </div>
                                    </div>

                                    <div class="col-md-2 my-2 my-md-0" style="display:none;" id="OutComeTypeDiv">
                                        <div class="d-flex align-items-center">
                                            <?=form_dropdown('OutComeType', $coverEmailTemplatedd,'', $OutComeType) ?>
                                        </div>
                                    </div>
                                    
                                </div>                                     
                        </div>
                        <div class="clearfix">&nbsp;</div>
                        <div class="col-lg-12 col-xl-12">
                                <div class="row align-items-center">
                                    <div class="col-md-4 my-2 my-md-0">
                                        <div class="d-flex align-items-center">
                                            <?=form_dropdown('CompanyName', $CompanyVal,'', $CompanyName) ?>
                                        </div>
                                    </div>
                                    <div class="col-md-1 my-2 my-md-0">
                                        <div class="d-flex align-items-center">
                                            <a href="#" class="btn btn-primary" id="reminderShow">Show</a>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                <div class="clearfix">&nbsp;</div>
                <div class="card-title datatableHeadDiv" style="display: none;">
                    <h3 class="card-label">Bulk Email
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
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mailModalLabel">Bulk Email</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="card">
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
                                  Multiple emails can be separated by comma(,)
                                  <input type="hidden" name="itaxID" id="itaxID">                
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
                                     Multiple emails can be separated by comma(,)                    
                                </div>
                            </div>
                        </div>    
                        <div class="row">    
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Subject</label>
                                <div class="col-md-11">                                                                      
                                    <?php echo form_input($SUBJECT);?>                               
                                </div>
                            </div>
                        </div>    
                        <div class="row">    
                            
                            <div class="form-group row col-md-12">
                                <label class="col-sm-1 col-form-label">Body</label>
                                <div class="col-md-11">
                                      <textarea id="RPT_DATA" name="RPT_DATA" rows="10" class= "wysihtml5 form-control" >
                                          
                                      </textarea>
                                </div>
                            </div>
                        </div>
                        <div class="previewEmailModalBtn">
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

<script language="javascript">
    var BASE_URL        =   '<?=base_url()?>'
</script>

<!--begin::Page Scripts(used by this page)-->
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/select2.js')?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/bulkemail.js')?>"></script>

<script src="<?=base_url('assets/plugins/bootstrap-wysihtml5/wysihtml5-0.3.0.js') ?>"></script>
<script src="<?=base_url('assets/plugins/bootstrap-wysihtml5/bootstrap-wysihtml5.js') ?>"></script>


<!--end::Page Scripts-->

