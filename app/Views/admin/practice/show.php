<?php
       
    //$practice = '';
    if($practice == ''){ //Company Creation

        $pageHeading                 =  lang('UI.company.label.addcompany');
        $Id                          =  '';
        $FirstName                   =  '';
        $LastName                    =  '';
        $Email                       =  '';
        $Phone                       =  '';
        $PPSNum                      =  '';
        $ClientCompany               =  '';
        $Status                      =  '';

    }else{ //Company Update

        $pageHeading                =   lang('UI.company.label.company');
        $Id                         =   $practice->Id;
        $FirstName                  =   $practice->FirstName??'';
        $LastName                   =   $practice->LastName;
        $Email                      =   $practice->Email??'';
        $Phone                      =   $practice->Phone;
        $PPSNum                     =   $practice->PPSNum??'';        
        $ClientCompany              =   $practice->ClientCompany??'';
        $Status                     =   $practice->Active??'';
       
    }

    $StatusAttribute= [
        'id'        => 'Status',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $StatusDD['']   = '--Select--';
    $StatusDD[1]    = 'Active';
    $StatusDD[0]   = 'Inactive';




?>
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container-fluid">
        <input type="hidden" name="RecurringPayrollExists" id="RecurringPayrollExists" value="">
        <div class="card card-custom " id="cardCompany">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="card-label"> Practice Details  </h3>                 
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-primary font-weight-bolder mr-3" id="btnsavecompany">
                        <i class="ki ki-check icon-sm"></i><?=lang('General.button.save')?>
                    </button>
                    <a href="#" class="btn btn-icon btn-sm btn-circle  btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!--begin::Form-->
                <form class="form" id="frmcompany" name="frmcompany">
                    <fieldset>
                        <div class="card-body">
                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <label>First Name</label>
                                    <?=generateFormInput('FirstName', $FirstName,'First Name')?>
                                </div>
                                <div class="col-lg-6">
                                    <label>Last Name</label>
                                    <?=generateFormInput('LastName', $LastName,'Last Name')?>
                                </div>
                            </div>
                            <div class="form-group row">                                
                                <div class="col-lg-6">
                                    <label>Email Address</label>
                                    <div class="input-group input-group-solid">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="la la-at"></i>
                                            </span>
                                        </div>
                                        <?=generateFormInput('Email', $Email,'Email Address')?>
                                        <p id="Emailvalid" style="color:red;font-style: italic"></p>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <label>Telephone</label>
                                    <div class="input-group input-group-solid">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="la la-phone"></i>
                                            </span>
                                        </div>
                                        <?=generateFormInput('Phone', $Phone, 'Telephone')?>
                                    </div>  
                                </div>
                            </div>

                            <div class="form-group row">
                                
                                <div class="col-lg-6">
                                    <label>PPS Number</label>
                                    <?=generateFormInput('PPSNum', $PPSNum,'PPS Number')?>
                                </div>
                                <div class="col-lg-6">
                                    <label>Client Company</label>
                                    <?=generateFormInput('ClientCompany', $ClientCompany,'Client Company')?>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <label>Status</label>
                                    <?=form_dropdown('Active',$StatusDD,$Status,$StatusAttribute); ?>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                </form>
                <!--end::Form-->
            </div>
        </div>
        <!--end::Card-->
       



    </div>
</div>
<script language="javascript">
    var _ID_    = "<?=$Id ?>";
</script>
<?php /*
<?= view("layout/partials/_extras/offcanvas/form-employee.php") ?>
<?= view("layout/partials/_extras/offcanvas/form-user.php") */?>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/practiceDetail.js') ?>"></script>