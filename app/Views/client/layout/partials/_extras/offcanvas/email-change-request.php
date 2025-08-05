<div id="kt_emailchangerequest_form" class="offcanvas offcanvas-right p-3">
    <!--begin::Header-->
    <div class="offcanvas-header d-flex align-items-center justify-content-between pb-10 p-7">
        <h3 class="font-weight-bold m-0"><?=lang('UI.user.label.changeEmailRequest')?>
        </h3>
        <a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary clsBtnCloseForm" >
            <i class="ki ki-close icon-xs text-muted"></i>
        </a>
    </div>
    <!--end::Header-->

    <!--begin::Content-->
    <div class="offcanvas-content pr-2"> 
        
                    <form class="form" id = "frmMailChangeRequest">
                            <div class="card-body pr-0">
                                <div class="row">
                                    <div class="col-xl-12 clsDashboardBorderRight">
                                        <!--begin::Input-->
                                      
                                        <!--end::Input-->
                                        <!--begin::Input-->
                                        <div class="form-group row">
                                            <div class="col-11 pr-0">
                                                <input type="text" name="email" readonly class="form-control form-control-lg disable" placeholder="Email" value='<?php echo PLC_SUPPORT_EMAIL;?>'>
                                            </div>
                                            <div class="col-1 align-self-center">
                                                
                                            </div>
                                        </div>
                                        <!--end::Input-->
                                         <!--begin::Input-->
                                         <div class="form-group row">
                                            <div class="col-11 pr-0">
                                               <input type="text" name="subjects" readonly  class="form-control form-control-lg disable" id="subjects" placeholder="subjects" value='Email Change Request'>
                                            </div><!-- PLC-65 - Clear the support email details from dashboard -->
                                            <div class="col-1 align-self-center">
                                               
                                            </div>
                                        </div>
                                        <!--end::Input-->
                                         <!--begin::Input-->
                                         <div class="form-group row">
                                            <div class="col-11 pr-0">
                                            <textarea  class="emailchangerequestfield form-control form-control-lg FieldClear" id="body1" name="body-emailChangerequest" rows="3" placeholder="How can we help?" ></textarea><!-- PLC-65 - Clear the support email details from dashboard -->
                                            </div>
                                            <div class="col-1 pt-2">
                                               
                                            </div>
                                        </div>
                                        <!--end::Input-->
                                        
                                    </div>
                                    
                                </div>
                                <div class="row">
                                    <div class="col-11 text-right pr-0">
                                        <button type="button" class="btn btn-secondary btn-hover-primary btn-round border-1 font-weight-bolder px-12" id='clsBtnSend' >Send</button>
                                    </div>
                                </div>
                            </div>
                           
                        </form>
                    </div>
    <!--end::Content-->
</div>