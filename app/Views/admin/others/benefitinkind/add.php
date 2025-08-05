    <?php 
     $BikvehicleCarbon = [
            'id'    => 'BikvehicleCarbon',
            'class' => 'form-control',
            'name'  =>  'BikvehicleCarbon',
        ];
    if(isset($bikData)){
        $bikId                      =   $bikData->data->BikId;
        $bikType                    =   $bikData->data->BikType;
        $BikvehicleType             =   $bikData->data->BikvehicleType;
        $BikvehicleDesc             =   $bikData->data->BikvehicleDesc;
        $BikvehicleReg              =   $bikData->data->BikvehicleReg;
        $BikvehicleRate             =   $bikData->data->BikvehicleRate;
        $BikvehicleCarbonSelected   =   $bikData->data->BikvehicleCarbon;
        $BikvehicleKM               =   $bikData->data->BikvehicleKM;
        $BikvehicleEMI              =   $bikData->data->BikvehicleEMI;
        $Isactive                   =   $bikData->data->Isactive;
        $BikStartDate               =   date("d-m-Y", strtotime($bikData->data->BikStartDate));
        if($bikData->data->BikEndDate == '1969-12-31' || $bikData->data->BikEndDate == ''){
            $BikEndDate             =   '';
        }else{
            $BikEndDate             =   date("d-m-Y", strtotime($bikData->data->BikEndDate));
        }
    }
    else{
        $bikId                      =   '';
        $bikType                    =   '';
        $BikvehicleType             =   '';
        $BikvehicleDesc             =   '';
        $BikvehicleReg              =   '';
        $BikvehicleRate             =   '';
        $BikvehicleCarbonSelected   =   '';
        $BikvehicleKM               =   '';
        $BikvehicleEMI              =   '';
        $Isactive                   =   '';
        $BikStartDate               =   '';
        $BikEndDate                 =   '';
    }
    if(isset($company)){
        $company                    =   $company;
    }else{
        $company                    =   '';
    }

    if(isset($bikStatus_create)){
        $bikStatus_create           =   $bikStatus_create;
    }else{
        $bikStatus_create           =   '';
    }
    ?>
        <input type="hidden" name="benefitType" id="benefitType" value="<?php echo $bikType;?>">
        <input type="hidden" name="company" id="company" value="<?php echo $company;?>">
        <input type="hidden" name="bikId" id='bikId' value="<?php echo $bikId;?>">
        <input type="hidden" name="bikStatus_create" id='bikStatus_create' value="<?php echo $bikStatus_create;?>">


    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <div class="card card-custom ">
                <?php if(isset($bikData->data->BikStatus)){
                ?>
                <div class="card-header" id="editPageHeader">
                    <div class="card-title">
                        <span class="text-<?= WORK_STATUS_COLOR[strtolower($bikData->data->BikStatus)] ?> mr-5"> 
                        <?=lang('UI.bik.label.details')?>
                        </span>
                        <span class="label label-lg font-weight-bolder label-rounded label-<?= WORK_STATUS_COLOR[strtolower($bikData->data->BikStatus)] ?> label-inline">
                    <?= WORK_STATUS_BIK[strtolower($bikData->data->BikStatus)]?>
                        </span>&nbsp;&nbsp;&nbsp;
                    </div>
                    <div class="card-toolbar">
                        <?php 
                        $bikStatus   = strtolower($bikData->data->BikStatus); 
                        if($bikStatus =='pending'){
                            $btn1   =   lang('UI.payroll.button.approved'); 
                            $attrB1  =   'data-status = "processed"';
                            
                        }                                                                          
                        else if($bikStatus == 'processed'){  
                            $btn1    =    lang('UI.payroll.button.pending'); 
                            $attrB1  =   'data-status = "pending"';
                        }
                    ?>
                    
                    <div class="btn-group mr-2">
                        <button type="button" class="btn btn-warning btnStatusClick" <?=$attrB1?>><?=$btn1?></button>
                    </div>
                        <a href="<?=base_url('admin/benefitinkind') ?>" class="btn btn-light-primary font-weight-bolder mr-2">
                        <i class="ki ki-long-arrow-back icon-sm"></i><?=lang('UI.bik.button.summary')?></a>
                    </div>
                </div>
            <?php }else{
                ?>
               <div class="card-header" id="createPageHeader">
                    <div class="card-title">
                        
                        <?=lang('UI.bik.label.add')?>
                      &nbsp;&nbsp;
                    </div>
                    <div class="card-toolbar">
                        <a href="<?=base_url('admin/benefitinkind') ?>" class="btn btn-light-primary font-weight-bolder mr-2">
                        <i class="ki ki-long-arrow-back icon-sm"></i><?=lang('UI.bik.button.summary')?></a>
                    </div>
                </div>
               <?php } ?>
            <div class="card-body pt-5">
                <div class="form-group row mt-3">                   
                    <label class="col-lg-1 col-form-label text-right font-weight-bold">Company  </label>
                    <div class="col-lg-3">
                        <input readonly type="text" class="form-control" value="<?=$companyData->data->CompanyName?>"/>
                    </div>
                </div>
            </div>
            <!--end::Card-->

            <!--Begin Add Vehicle Benefit-->

    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <div class="d-flex flex-column-fluid flex-row-fluid">
        <!--begin::Container-->
            <!--begin::Card-->
                <div class="card card-custom card-stretch payrollVehicleBIKDiv" style="display: none">
                    <div class="gutter-b"></div>
                    <div class="gutter-b"></div>
                    <div class="card-body pt-0 pb-0" >
                        <form action="" name="BIKformRecord" id="BIKformRecord" method="post" class="BIKform">   
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">                                                   
                                            <p>What type of vehicle have you been provided with?</p>
                                            <span class="text-dark-50 payroll_smalltext">You can update your company contact details, list of directors, etc </span> 
                                    </div> 
                                </div>
                                <div class="col-md-5" style="margin-left: 15px;">  
                                    <div class="form-group">                                          
                                            <input type="hidden" id="BikType" name="BikType" value="">
                                            <input type="radio" id="BikvehicleCar" name="BikvehicleType" value="1" <?php echo ($BikvehicleType=='1')?'checked':'' ?>>&nbsp;&nbsp;&nbsp; Car &nbsp;&nbsp;&nbsp;
                                            <input type="radio"  name="BikvehicleType" id="BikvehicleVan" value="2" <?php echo ($BikvehicleType=='2')?'checked':'' ?>>  &nbsp;&nbsp;&nbsp; Van
                                     
                                    </div> 
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <p>Please provide a brief description and registration for the vehicle.</p>
                                            <p class="text-dark-50 payroll_smalltext">You can update your company contact details, list of directors, etc </p> 
                                    </div> 
                                </div>
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <div class="row ">
                                                <div class="col-md-6">  
                                                    <div class="form-group">
                                                        <div class="col-md-12">
                                                            <?=generateFormInput('BikvehicleDesc',$BikvehicleDesc,'Example: Car model Volvo XC40','text', 'form-control','BikvehicleDesc') ?> &nbsp;&nbsp;&nbsp;
                                                        </div>
                                                    </div> 
                                                </div>
                                                <div class="col-md-6">  
                                                    <div class="form-group">
                                                        <div class="col-md-12">
                                                            <?=generateFormInput('BikvehicleReg',$BikvehicleReg,'Car Reg','text', 'form-control','BikvehicleReg') ?>
                                                        </div>
                                                    </div> 
                                                </div>
                                            </div>
                                    
                                    </div> 
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <p>Original Market Value</p>
                                            <p class="text-dark-50 payroll_smalltext">You can update your company contact details, list of directors, etc </p> 
                                        </div>
                                </div>
                                <div class="col-md-5">  
                                    <div class="form-group">
                                        <div class="col-md-9">
                                            <?=generateFormInput('BikvehicleRate',$BikvehicleRate, '€','text', 'form-control','BikvehicleRate') ?> &nbsp;&nbsp;&nbsp;
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        <br>
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <p>Carbon Class</p>
                                            <p class="text-dark-50 payroll_smalltext">You can update your company contact details, list of directors, etc </p> 
                                    </div> 
                                </div>
                                <div class="col-md-5">  
                                    <div class="form-group">
                                        <div class="col-md-9">
                                            <?=form_dropdown('BikvehicleCarbon', CARBON,$BikvehicleCarbonSelected, $BikvehicleCarbon) ?>
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        <br>
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <p>Estimated Monthly KM Driven for work</p>
                                            <p class="text-dark-50 payroll_smalltext">You can update your company contact details, list of directors, etc </p> 
                                    </div> 
                                </div>
                                <div class="col-md-5">  
                                    <div class="form-group">
                                        <div class="col-md-9">
                                            <?=generateFormInput('BikvehicleKM',$BikvehicleKM,'KM','text', 'form-control','BikvehicleKM') ?> 
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        <br>
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <p>Monthly Employee Contribution to cost of vehicle</p>
                                            <p class="text-dark-50 payroll_smalltext">You can update your company contact details, list of directors, etc </p> 
                                    </div> 
                                </div>
                                <div class="col-md-5">  
                                    <div class="form-group">
                                        <div class="col-md-9">
                                            <?=generateFormInput('BikvehicleEMI',$BikvehicleEMI,'€','text', 'form-control','BikvehicleEMI') ?> &nbsp;&nbsp;&nbsp;
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        <br>
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                                <p>Please outline when the Benefit in Kind will Start and End</p>
                                                <p class="text-dark-50 payroll_smalltext">You can update your company contact details, list of directors, etc </p> 
                                    </div> 
                                </div>
                            <br>
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <div class="row ">
                                                <div class="col-md-6">  
                                                    <div class="form-group">
                                                        <div class="col-md-12"> 
                                                           <?=generateFormInput('BikStartDate',$BikStartDate,'start date','text', ' form-control bikstartdate','BikStartDate') ?>         
                                                           &nbsp;&nbsp;&nbsp;
                                                        </div>
                                                    </div> 
                                                </div>
                                                <div class="col-md-6">  
                                                    <div class="form-group">
                                                        <div class="col-md-12">
                                                        <?=generateFormInput('BikEndDate',$BikEndDate,'end date','text', 'form-control bikenddate','BikEndDate') ?> &nbsp;&nbsp;&nbsp;
                                                        </div>
                                                    </div> 
                                                </div>
                                            </div>
                                    </div> 
                                </div>
                            </div>
                            <br>                
                    </div>
                </div>           
        <!--end::Container-->
            </div>
        </div>
    </div>
            <!--End Add Vehicle Benefit-->

            <!--Begin Add Medical Benefit-->

    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <div class="d-flex flex-column-fluid flex-row-fluid">
        <!--begin::Container-->
            <!--begin::Card-->
                <div class="card card-custom card-stretch payrollMedicalBIKDiv" style="display: none">
                    <div class="gutter-b"></div>
                    <div class="gutter-b"></div>
                    <div class="card-body pt-0 pb-0" >
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <p>Health Care Provider</p>
                                            <p class="text-dark-50 payroll_smalltext">You can update your company contact details, list of directors, etc </p> 
                                    </div> 
                                </div>
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <div class="row ">
                                                <div class="col-md-9">  
                                                    <div class="form-group">
                                                        <div class="col-md-12">
                                                            <?=generateFormInput('HealthCareProv', $BikvehicleDesc,'','text', 'form-control','HealthCareProv') ?> &nbsp;&nbsp;&nbsp;
                                                        </div>
                                                    </div>                                                
                                                </div>                            
                                            </div>                                    
                                    </div> 
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <p>Gross Premium</p>
                                            <p class="text-dark-50 payroll_smalltext">You can update your company contact details, list of directors, etc </p> 
                                        </div>
                                </div>
                                <div class="col-md-5">  
                                    <div class="form-group">
                                        <div class="col-md-9">
                                            <?=generateFormInput('GrossPrem',$BikvehicleRate, '€','text', 'form-control','GrossPrem') ?> &nbsp;&nbsp;&nbsp;
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        <br>
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <p>Monthly Employee Contribution</p>
                                            <p class="text-dark-50 payroll_smalltext">You can update your company contact details, list of directors, etc </p> 
                                    </div> 
                                </div>
                                <div class="col-md-5">  
                                    <div class="form-group">
                                        <div class="col-md-9">
                                            <?=generateFormInput('MEC',$BikvehicleEMI,'€','text', 'form-control','MEC') ?> &nbsp;&nbsp;&nbsp;
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        <br>
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                                <p>Please outline when the Benefit in Kind will Start and End</p>
                                                <p class="text-dark-50 payroll_smalltext">You can update your company contact details, list of directors, etc </p> 
                                    </div> 
                                </div>
                            <br>
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <div class="row ">
                                                <div class="col-md-6">  
                                                    <div class="form-group">
                                                        <div class="col-md-12">                
                                                            <?=generateFormInput('BikStartDateHealth',$BikStartDate,'start date','text', 'form-control bikstartdate','BikStartDateHealth') ?> &nbsp;&nbsp;&nbsp;
                                                        </div>
                                                    </div> 
                                                </div>
                                                <div class="col-md-6">  
                                                    <div class="form-group">
                                                        <div class="col-md-12">
                                                        <?=generateFormInput('BikEndDateHealth',$BikEndDate,'end date','text', 'form-control bikenddate','BikEndDateHealth') ?> &nbsp;&nbsp;&nbsp;
                                                        </div>
                                                    </div> 
                                                </div>
                                            </div>
                                    </div> 
                                </div>
                            </div>
                            <br>                
                    </div>
                </div>           
        <!--end::Container-->
            </div>
        </div>
    </div>
            <!--End Add Vehicle Benefit-->


            <!--Begin Add Other Benefit-->

    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <div class="d-flex flex-column-fluid flex-row-fluid">
        <!--begin::Container-->
            <!--begin::Card-->
                <div class="card card-custom card-stretch payrollOtherBIKDiv" style="display: none">
                    <div class="gutter-b"></div>
                    <div class="gutter-b"></div>
                    <div class="card-body pt-0 pb-0" >
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <p>Another type of Benefit in Kind?</p>
                                            <p class="text-dark-50 payroll_smalltext">Please provide some details on the Benefit you have received from your company and we will get back to you about the appropriate tax treatment. Alternatively please give us a call on 01 xxx</p> 
                                    </div> 
                                </div>
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <div class="row ">
                                                <div class="col-md-6">  
                                                    <div class="form-group">
                                                        <div class="col-md-12">
                                                            <textarea name='otherbenefit' id='otherbenefit' class="form-control" rows="4" style="width:400px;" placeholder="Brief description of Benefit"><?=$BikvehicleDesc?></textarea>
                                                          
                                                        </div>
                                                    </div>                                                
                                                </div>                            
                                            </div>                                    
                                    </div> 
                                </div>
                            </div> 
                    </div>
                </div>           
        <!--end::Container-->
            </div>
        </div>
    </div>
    </div>
</form>   

            <!--End Add Vehicle Benefit-->
    <div class="row" id="payrollBIKBtn" style="display: none">
        <div class="col text-left">
        </div>
        <div class="col text-right">
            <button type="button" id="" class="btn btn-primary btn-hover-primary font-weight-bolder px-10 py-3  btn-round BIKSave" value="">Save Benefit In kind</button>
        </div>
    </div>
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/bootstrap-datepicker.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/benefitInKindDetail.js') ?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script>
    var _BikId  =   <?=json_encode($bikId)?>;
</script> 




