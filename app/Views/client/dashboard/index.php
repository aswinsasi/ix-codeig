<div class="d-flex flex-column-fluid flex-row-fluid">
    <!--begin::Container-->
    <div class="container-fluid scroll" data-scroll="true" data-wheel-propagation="true">
        
        <div class="gutter-b"></div>
        <!--begin::row-->
        <div class="row">
            <div class="col-xl-4 mobile-box-menu">
                <!--begin::-->
                <div class="card card-custom clsDashboardCard">
                    <div class="card-body">
                        <a class="tx-white" href="<?=base_url('home')?>">
                            <div class="box-menu background-box-yellow">  
                                     Home
                             </div>
                         </a>
                         <a class="tx-white" href="<?=base_url('company')?>">
                            <div class="box-menu ml-2">  
                                     Company
                             </div>
                         </a>
                         <a class="tx-white" href="<?=base_url('payrun')?>">
                            <div class="box-menu mt-2">  
                                     Payroll
                             </div>
                         </a>
                         <a class="tx-white" href="<?=base_url('bookkeeping')?>">
                            <div class="box-menu mt-2 ml-2">  
                                     Book Keeping
                             </div>
                         </a>  
                    </div>
                </div>
                <!--end::-->
            </div>

            <div class="col-xl-4">
                <!--begin::-->
                <div class="card card-custom gutter-b clsDashboardCard">
                    <div class="card-body">
                        <div class=" py-5 text-center ">
                            <h1 class="text-success"><?= lang('General.headings.dashboard-welcome')?></h1>
                            <h3 class="font-fenero-navyblue"> Our video guide can help you get started!</h3>
                         </div>
                         <div class="gutter-b"></div>

                          <div class="col-12 text-center main-logo-container"> <!--PLC-28 Replace Portal dashboard video and icon -->
                                
                            <div class="embed-responsive embed-responsive-4by3">
                                <!-- <iframe class="embed-responsive-item" src="custom\media\PSC Portal.mp4" id="guide-video"></iframe> -->
                                <video controls="true" poster="<?= base_url('custom/media/video-thubnail.jpg') ?>" class="embed-responsive-item">
                                  <source src="custom\media\myFeneroPSC Support Video.mp4" type="video/mp4" />
                                </video>
                            </div>
                                </div>                       
                        <div class="gutter-b"></div>
                    </div>
                </div>
                <!--end::-->
            </div>
            <div class="col-xl-8">
            <div class="card card-custom gutter-b clsDashboardCard">
                <div class="card-body">
                    <div class=" py-5 ">
                        <h1 class="font-fenero-navyblue">Need support?</h1>
                        <h3 class="text-dark-50">Contact the PSC Team using the form below and we'll get back to you shortly!</h3>
                    </div>
                                                            
                </div>
                <div class="row">
                    <div class="col-6 support-form">
                        <form class="form" id = "frmSupport">
                            <div class="card-body pr-0">
                                <div class="row">
                                    <div class="col-xl-12 clsDashboardBorderRight">
                                        <!--begin::Input-->
                                        <div class="form-group row ">
                                            <div class="col-11 pr-0">
                                                <input type="text" name="name" class="form-control form-control-lg" placeholder="Name" readonly value='<?= (session())->get('plc_userDisplayName')?>'>
                                            </div>
                                            <div class="col-1 align-self-center">
                                                
                                            </div>
                                        </div>
                                        <!--end::Input-->
                                        <!--begin::Input-->
                                        <div class="form-group row">
                                            <div class="col-11 pr-0">
                                                <input type="text" name="email" readonly class="form-control form-control-lg" placeholder="Email" value='<?= (session())->get('plc_userEmail')?>'>
                                            </div>
                                            <div class="col-1 align-self-center">
                                                
                                            </div>
                                        </div>
                                        <!--end::Input-->
                                         <!--begin::Input-->
                                         <div class="form-group row">
                                            <div class="col-11 pr-0">
                                                <input type="text" name="subject" id="subject" class="form-control form-control-lg FieldClear mandatory" placeholder="Subject"> 
                                            </div><!-- PLC-65 - Clear the support email details from dashboard -->
                                            <div class="col-1 align-self-center">
                                               *
                                            </div>
                                        </div>
                                        <!--end::Input-->
                                         <!--begin::Input-->
                                         <div class="form-group row">
                                            <div class="col-11 pr-0">
                                            <textarea class="form-control form-control-lg FieldClear mandatory" id="body" name="body" rows="3" placeholder="How can we help?" ></textarea><!-- PLC-65 - Clear the support email details from dashboard -->
                                            </div>
                                            <div class="col-1 pt-2">
                                                *
                                            </div>
                                        </div>
                                        <!--end::Input-->
                                        
                                    </div>
                                    
                                </div>
                                <div class="row">
                                    <div class="col-11 text-right pr-0">
                                        <button type="button" class="btn btn-secondary btn-hover-primary btn-round border-2 font-weight-bolder px-12 clsBtnSend" id="supportsend">Send</button>
                                    </div>
                                </div>
                            </div>
                           
                        </form>
                    </div>
                    
                    <div class="col-6 p-0 fenero-employee-img">
                        <div class="card-body pr-0">
                            <div class="row flex-column-reverse flex-md-row">
                                <div class="col-md-12 text-center">
                                    <img class="clsdashSupportImage" alt="Pic" src="<?= base_url('custom/media/Aaron.png') ?>"/><!-- PLC-28 Replace Portal dashboard video and icon  -->
                                </div>
                                <div class="col-md-12  text-center pt-10" >
                                    <div class="col-md-12  text-center" >
                                        <h4 class="text-center font-fenero-navyblue">If your query is urgent,</h4>
                                    </div>
                                    <div class="col-md-12  text-center">
                                        <h4 class="text-dark-50">please call us on 01-6877400</h4>                           
                                    </div>
                                </div>
                            
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!--end::row-->

        

    </div>
    <!--end::Container-->
</div>
<!--begin::Page Scripts(used by this page)-->
<script>
    var loggedUserId    =   <?=session()->get('plc_userID')?>;
    var langValidation  =   <?=json_encode(lang('Validation'))?>;
    var langPages       =   <?=json_encode(lang('PagAdminUI.company'))?>;
    var monthNames      =   <?=json_encode(MONTH_NAMES)?>;
    var _WORK_STATUS_COLOR_  =   <?=json_encode(WORK_STATUS_COLOR)?>;
</script> 
<script src="<?=base_url('custom/js/pages/dashboard.js') ?>"></script>
<script src="<?=base_url('custom/js/globals.js') ?>"></script>
    <script type="text/javascript">
            
        $('.mandatory').keyup(function(){
            buttonChange('mandatory','supportsend');     
        });
    </script>

<!--end::Page Scripts-->