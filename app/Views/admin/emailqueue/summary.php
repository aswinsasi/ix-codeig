<?php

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
$AssigneeAttribute= [
        'id'        => 'EmailQueue_Status',
        'class'     => 'form-control',
];

$SetMailStatusList['']    = 'All Status';
$SetMailStatusList['1']   = 'Pending';
$SetMailStatusList['2']   = 'Sending';
$SetMailStatusList['3']   = 'Sent';
$SetMailStatusList['4']   = 'Failed';
?>


<link href="<?= base_url('assets/plugins/bootstrap-wysihtml5/bootstrap-wysihtml5.css') ?>" rel="stylesheet" type="text/css" />

<div class="d-flex flex-column-fluid flex-row-fluid">
    <!--begin::Container-->
    <div class="container-fluid scroll cls-100" data-scroll="true" data-wheel-propagation="true">
        <!--begin::Card-->
        <div class="card card-custom cls-100">
            <div class="card-header flex-wrap border-0 pt-4 pb-0">
                <div class="card-title">
                    <h3 class="card-label"><?=lang('AdminUI.settings.Mail.summary')?>
                    <span class="d-block text-muted pt-2 font-size-sm"><?=lang('General.labels.total')?> : <span class="pl-1 clsLabelCount"></span></span>
                </h3>
            </div>
             <div class="col-md-2 my-2 my-md-0">
              <div class="d-flex align-items-center">
                <?=form_dropdown('MAIL_STATUS', $SetMailStatusList,session()->get('MAIL_STATUS'),$AssigneeAttribute); ?>
              </div>
            </div> 


        </div>
        
        <!--begin: Datatable-->
        <div class="card-body pt-0 pb-0" >
                <!--begin: Datatable-->
                <div class="gutter-b"></div>
                <div class="mb-7">
                    <div class="row align-items-center">
                    <div class="col-lg-12 col-xl-12">
                            <div class="row align-items-center">
                                <div class="col-md-3 my-2 my-md-0">
                                    <div class="input-icon">
                                        <input type="text" class="form-control" placeholder="<?=lang('General.labels.search')?>" id="EmailQueue_datatable_search" />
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
                <div class="datatable datatable-bordered datatable-head-custom" id="EmailQueue_datatable"></div>
                <!--end: Datatable-->
            </div>
       
        <!--end: Datatable-->
        <div class="modal fade bd-example-modal-lg" id="EmailQueueModal" tabindex="-1" role="dialog" aria-labelledby="emailModalInvoice" aria-hidden="true">
         <div class="modal-dialog modal-xl">
          <div class="modal-content">
           <div class="modal-header">
            <h5 class="modal-title" id="mailModalLabel">Email Queue</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="card">
            <div class="card-block">
              <div class="modal-body" id="invoiceEmailPreview">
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
                   <input type="hidden" name="EmailId" id="EmailId">
                   <input type="hidden" name="mail_status" id="mail_status">                              </div>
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
                    <textarea name="EmailBody" class="wysihtml5 form-control" id="EmailBody" rows="10"></textarea>  
                    </textarea>
               </div>
             </div>
           </div>
           <div class="EmailQueuePreviewClsBtn pull-right" style="float: right;">
            <button type="button" class="btn btn-secondary btn-hover-primary btn-sm btn-round px-4 " onClick="" data-dismiss="modal">Cancel</button>
            &nbsp;&nbsp;&nbsp;
            <input type="button" value="Send" class="btn btn-primary btn-sm btn-disable btn-round px-8 " id ="EmailQueueSendClsBtn" onclick ="SendMail('','SEND_MAIL');">
          </div>
          <div class="gutter-b"></div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>


<!-- 

        <div class="modal fade bd-example-modal-lg" id="EmailQueueModal" tabindex="-1" role="dialog" aria-labelledby="emailModalInvoice" aria-hidden="true">
            <div class="modal-dialog modal-lg invoiceEmail-modal-dialog">
                <div class="modal-content" style="width: 120%;">
                    <div class="modal-header">
                        <h5 class="modal-title" id="mailModalLabel">Email Queue</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="card invoiceEmailPreview">
                        <div class="card-block">
                            <div class="modal-body" id="">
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
                                      <input type="hidden" name="EmailId" id="EmailId">
                                      <input type="hidden" name="mail_status" id="mail_status">

                                                                                 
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
                             <textarea name="EmailBody" class="wysihtml5 form-control" id="EmailBody" rows="10"></textarea>                            
                         </div>
                     </div>
                 </div>
                 <div class=" pull-right" style="float: right;">
                    <button type="button" class="btn btn-secondary btn-hover-primary btn-sm btn-round px-4 " onClick="" data-dismiss="modal">Cancel</button>
                    &nbsp;&nbsp;&nbsp;
                    <input type="button" value="Send" class="btn btn-primary btn-sm btn-disable btn-round px-8 " id ="EmailQueueSendClsBtn" onclick ="SendMail('','SEND_MAIL');">

                </div>
                <div class="gutter-b"></div>
            </div>
        </div>
    </div>
</div>
</div>
</div> -->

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
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/emailqueue.js')?>"></script>
<script src="<?=base_url('assets/plugins/bootstrap-wysihtml5/wysihtml5-0.3.0.js') ?>"></script>
<script src="<?=base_url('assets/plugins/bootstrap-wysihtml5/bootstrap-wysihtml5.js') ?>"></script>
<!--end::Page Scripts-->