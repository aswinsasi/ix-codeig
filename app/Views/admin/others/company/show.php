<?php
       
    $CompanyVatBasisAttribute = [
        'id'        => 'CompanyVatBasis',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $CompanyVatFrequencyAttribute = [
        'id'        => 'CompanyVatFrequency',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $CompanyVatRegistrationTypeAttribute = [
        'id'        => 'CompanyVatRegistrationType',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];

    $PlcSeniorManagerAttribute= [
        'id'        => 'PlcSeniorManager',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $PlcJuniorManagerAttribute= [
        'id'        => 'PlcJuniorManager',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    
    $plcseniormanager['']  = '--Select--';
    $CompanyYearEndDay[''] = '--Select Day--';
    foreach ($managers as $manager) {
      $plcseniormanager[$manager->Id] = $manager->ListDesc;
    }
    
    $plcjuniormanager[''] = '--Select--';
    foreach ($accManagers as $accManagers) {
      $plcjuniormanager[$accManagers->Id] = $accManagers->ListDesc;
    }

    $CompanyYearEndMonthAttribute = [
        'id'        => 'CompanyYearEndMonth',
        'class'     => 'form-control select2drop',
    ];

    $CompanyYearEndDayAttribute = [
        'id'        => 'CompanyYearEndDay',
        'class'     => 'form-control select2drop',
    ];

    $CompanyStatusAttribute = [
        'id'        => 'CompanyStatus',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    if($company == ''){ //Company Creation

        $pageHeading                 = lang('UI.company.label.addcompany');
        $companyId                   = '';
        $companyName                 = '';
        $companyIncorporationDate    = '';
        $companyYearEndDay           = '';
        $companyYearEndMonth         = '';
        $companyPhone                = '';
        $companyEmail                = '';
        $companyAddress              = '';
        $companyBusinessAddress      = '';
        $companySecretary            = '';
        $companyVatNumber            = '';
        $companyVatBasis             = '';
        $companyVatFrequency         = '';
        $companyStatus               = '';
        $companyVatRegistrationType  = '';
        $PlcSeniorManager            = '';
        $PlcJuniorManager            = '';

    }else{ //Company Update

        $pageHeading              = lang('UI.company.label.company');
        $companyId                = $company->CompanyId;
        $companyName              = $company->CompanyName??'';
        $companyIncorporationDate = sqlToDate($company->CompanyIncorporationDate)??'';
        $companyYearEndDay        = $company->CompanyYearEndDay;
        $companyYearEndMonth      = $company->CompanyYearEndMonth;
        $companyPhone             = $company->CompanyPhone??'';
        $companyEmail             = $company->CompanyEmail??'';        
        $companyBusinessAddress   = $company->CompanyBusinessAddress??'';
        $companySecretary         = $company->CompanySecretary??'';
        $companyVatNumber         = $company->CompanyVatNumber??'';
        $companyVatBasis          = $company->CompanyVatBasis??'';
        $companyVatFrequency      = $company->CompanyVatFrequency??'';
        $companyStatus            = $company->CompanyStatus??'';
        $companyVatRegistrationType = $company->CompanyVatRegistrationType??'';
        $companyAddress           = $company->CompanyRegisteredOfficeAddress;

        $PlcSeniorManager         = $company->PlcSeniorManagerId_FK;
        $PlcJuniorManager         = $company->PlcJuniorManagerId_FK;
    }




?>
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container-fluid">
        <input type="hidden" name="RecurringPayrollExists" id="RecurringPayrollExists" value="<?=$RecurringPayrollExists?>">
        <div class="card card-custom " id="cardCompany">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="card-label"><?=$pageHeading?>                    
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
                                    <label><?=lang('AdminUI.company.forms.cname.label')?></label>
                                    <?=generateFormInput('CompanyName', $companyName, lang('AdminUI.company.forms.cname.placeholder'))?>
                                </div>
                                <div class="col-lg-6">
                                    <label><?=lang('AdminUI.company.forms.incdate.label')?></label>
                                    <?=generateFormInput('CompanyIncorporationDate', $companyIncorporationDate, lang('AdminUI.company.forms.incdate.placeholder'),'text', 'form-control clsDateBasic')?>
                                </div>
                            </div>
                            <div class="form-group row">                                
                                <div class="col-lg-4">  
                                    <label><?=lang('AdminUI.company.forms.yedate.label')?></label>    

                                        <?=form_dropdown('CompanyYearEndMonth', MONTH_NAMES, $companyYearEndMonth, $CompanyYearEndMonthAttribute) ?>
                                </div>
                                <div class="col-lg-2"><label>&nbsp;</label>                                    
                                    <?=form_dropdown('CompanyYearEndDay', $CompanyYearEndDay, $companyYearEndDay, $CompanyYearEndDayAttribute) ?>
                                </div>
                                <div class="col-lg-6">
                                    <label><?=lang('AdminUI.company.forms.telephone.label')?></label>
                                    <div class="input-group input-group-solid">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="la la-phone"></i>
                                            </span>
                                        </div>
                                        <?=generateFormInput('CompanyPhone', $companyPhone, lang('AdminUI.company.forms.telephone.placeholder'))?>
                                    </div>  
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <label><?=lang('AdminUI.company.forms.contactemail.label')?></label>
                                    <div class="input-group input-group-solid">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="la la-at"></i>
                                            </span>
                                        </div>
                                        <?=generateFormInput('CompanyEmail', $companyEmail, lang('AdminUI.company.forms.contactemail.placeholder'))?>
                                        <p id="Emailvalid" style="color:red;font-style: italic"></p>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <label><?=lang('AdminUI.company.forms.regoffice.label')?></label>
                                    <?=generateFormInput('CompanyRegisteredOfficeAddress', $companyAddress, lang('AdminUI.company.forms.regoffice.placeholder'))?>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <label><?=lang('AdminUI.company.forms.busaddress.label')?></label>
                                    <?=generateFormInput('CompanyBusinessAddress', $companyBusinessAddress, lang('AdminUI.company.forms.busaddress.placeholder'))?>
                                </div>
                                <div class="col-lg-6">
                                    <label><?=lang('AdminUI.company.forms.csecretary.label')?></label>
                                    <?=generateFormInput('CompanySecretary', $companySecretary, lang('AdminUI.company.forms.csecretary.placeholder'))?>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <label><?=lang('AdminUI.company.forms.vatno.label')?></label>
                                    <?=generateFormInput('CompanyVatNumber', $companyVatNumber, lang('AdminUI.company.forms.vatno.placeholder'))?>
                                </div>
                                <div class="col-lg-6">
                                    <label><?=lang('AdminUI.company.forms.vatbasis.label')?></label>
                                    <?=form_dropdown('CompanyVatBasis', VAT_BASIS_OPTION, $companyVatBasis, $CompanyVatBasisAttribute) ?>
                                </div>
                            </div>


                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <label><?=lang('AdminUI.company.forms.vatfreq.label')?></label>
                                    <?=form_dropdown('CompanyVatFrequency', VAT_FREQUENCY_OPTION, $companyVatFrequency, $CompanyVatFrequencyAttribute) ?>
                                </div>
                                <div class="col-lg-6">
                                    <label><?=lang('AdminUI.company.forms.vatregtyp.label')?></label>
                                    <?=form_dropdown('CompanyVatRegistrationType', VAT_REG_OPTION, $companyVatRegistrationType, $CompanyVatRegistrationTypeAttribute) ?>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <label><?=lang('Portfolio Manager')?></label>
                                    <?=form_dropdown('PlcSeniorManagerId_FK', $plcseniormanager,$PlcSeniorManager,$PlcSeniorManagerAttribute); ?>
                                </div>
                                <div class="col-lg-6">
                                    <label><?=lang('Account Manager')?></label>
                                    <?=form_dropdown('PlcJuniorManagerId_FK',$plcjuniormanager,$PlcJuniorManager, $PlcJuniorManagerAttribute) ?>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <label><?=lang('AdminUI.company.forms.companystatus.label')?></label>
                                    <?=form_dropdown('CompanyStatus', COMPANY_STATUS, $companyStatus, $CompanyStatusAttribute) ?>
                                </div>
                              
                            </div>
                        </div>
                    </fieldset>
                </form>
                <!--end::Form-->
            </div>
        </div>
        <!--end::Card-->
        
        <!--begin::Card Directors-->
        <div class="card card-custom mt-6" id="cardDirectors">
            <div class="card-header ">
                <div class="card-title">
                    <h3 class="card-label"> 
                        <?=lang('UI.company.label.directors')?> 
                    </h3>
                </div>
                <div class="card-toolbar">
                    <?php if($companyId){?>
                    <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-3 clsBtnOpenForm" data-employee-type="Director" data-toggle="tooltip" title="Add Director">
                        <i class="ki ki-plus icon-nm"></i>
                    </a>
                    <?php }?>
                    <a href="#" class="btn btn-icon btn-sm btn-circle  btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body pt-5">
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                         <!--begin: Datatable-->
                         <div class="datatable datatable-bordered datatable-head-custom" id="datatableDirectors"></div>
                        <!--end: Datatable-->
                    </div>
                </div>
            </div>
        </div>
        <!--end::Card Directors-->

        <!--begin::Card ShareHolders-->
        <div class="card card-custom mt-6" id="cardShareHolders">
            <div class="card-header ">
                <div class="card-title">
                    <h3 class="card-label"> 
                        <?=lang('UI.company.label.members')?> 
                    </h3>
                </div>
                <div class="card-toolbar">
                    <?php if($companyId){?>
                    <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-2 clsBtnOpenForm" data-employee-type="ShareHolder" data-toggle="tooltip" title="Add Member">
                        <i class="ki ki-plus icon-nm"></i>
                    </a>
                    <?php }?>
                    <a href="#" class="btn btn-icon btn-sm btn-circle  btn-light-warning mr-1"  data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body pt-5">
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="datatable datatable-bordered datatable-head-custom" id="datatableShareHolders"></div>              
                    </div>
                </div>
            </div>
        </div>
        <!--end::Card ShareHolders-->

        <!--begin::Card Employees-->
        <div class="card card-custom mt-6" id="cardEmployees">
            <div class="card-header ">
                <div class="card-title">
                    <h3 class="card-label"> 
                        <?=lang('UI.company.label.employees')?> 
                    </h3>
                </div>
                <div class="card-toolbar">
                    <?php if($companyId){?>
                    <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-2 clsBtnOpenForm" data-employee-type="Employee" data-toggle="tooltip" title="Add Director">
                        <i class="ki ki-plus icon-nm"></i>
                    </a>
                    <?php }?>
                    <a href="#" class="btn btn-icon btn-sm btn-circle  btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body pt-5">
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="datatable datatable-bordered datatable-head-custom" id="datatableEmployees"></div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Card Employees-->

        <!--begin::Card Users-->
        <div class="card card-custom mt-6" id="cardUsers">
            <div class="card-header ">
                <div class="card-title">
                    <h3 class="card-label"> 
                        <?=lang('UI.company.label.users')?> 
                    </h3>
                </div>
                <div class="card-toolbar">
                    <?php if($companyId){?>
                    <a id="btnOpenUserForm" href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-2"  data-toggle="tooltip" title="Add User">
                        <i class="ki ki-plus icon-nm"></i>
                    </a>
                    <?php }?>
                    <a href="#" class="btn btn-icon btn-sm btn-circle  btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <div class="card-body pt-5">
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="datatable datatable-bordered datatable-head-custom" id="datatableUsers"></div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Card Employees-->
    </div>
</div>
<script language="javascript">
    var _COMPANYID_    = '<?=$companyId?>'
    var _YEAR_END_DAY_ = '<?=$companyYearEndDay?>'
</script>
<?= view("layout/partials/_extras/offcanvas/form-employee.php") ?>
<?= view("layout/partials/_extras/offcanvas/form-user.php") ?>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/companyDetail.js') ?>"></script>