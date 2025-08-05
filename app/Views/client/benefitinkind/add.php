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
        $BikEmployeeId              =    $bikData->data->BikEmployeeId;
        $BikStatus                  =    $bikData->data->BikStatus;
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
        $BikEmployeeId              =   '';
        $BikStatus                  =   '';


    }
    if(isset($bikEmployeeId)){
        $BikEmployeeId              =   $bikEmployeeId;
    }
    if(isset($BikType)){
        $bikStatus_create           =   $BikType;
    }else{
        $bikStatus_create           =   '';
    }
    ?>
<!--         <input type="hidden" name="benefitType" id="benefitType" value="<?php echo $bikType;?>">
 -->    <input type="hidden" name="bikId" id='bikId' value="<?php echo $bikId;?>">
        <input type="hidden" name="bikStatus_create" id='bikStatus_create' value="<?php echo $bikStatus_create;?>">


    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <div class="row">
                <div class="col-4">
                    <a href="<?=base_url('benefitinkind') ?>" class="font-size-h4 font-weight-bolder text-muted text-hover-dark-50">  
                        <i class="ki ki-arrow-back icon-md"></i>                     
                        <?=lang('UI.bik.button.summary')?>

                    </a>
                </div>
            </div>
            <div class="gutter-b"></div>
            <div class="row align-items-end">
                <div class="col-8">              
                    <h4 class="text-weight-boldest"><span id="addBikHead"></span><span id="benefitTypeText"></span></h4>            
                    <p class="text-dark-50 payroll_smalltext">Here you can view and add any benefit-in-kind for you, and your employees.<br>Benefit-in-Kind means a non-cash benefit which you have received through your company, such as the benefit of having personal use of a company car. Tax must be paid on Benefit-In-Kind. <a href="#" id="benefitinkindsummery"> Learn more ></a></p> 
                </div>
            <div class="gutter-b"></div>
            </div>
            <div class="gutter-b"></div>
            <div class="d-flex flex-column-fluid flex-row-fluid">
        <!--begin::Container-->
            <!--begin::Card-->

    </div>        
            <!--end::Card-->
</div>
</div>

            <!--Begin Add Vehicle Benefit-->
    <form action="" name="createBIKformRecord" id="createBIKformRecord" method="post" class="BIKform">   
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
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">                                                   
                                            <p>What type of company vehicle are you using?</p>
                                            <span class="text-dark-50 payroll_smalltext">BIK on company vehicles is calculated differently for different vehicle types.<a href='#' id='bikVehicleTypeInfo'> <br>Learn more.</a></span> 
                                    </div> 
                                </div>
                                <div class="col-md-5" style="margin-left: 15px;">  
                                    <div class="form-group">                                          
                                            <input type="hidden" id="BikType" name="BikType" value="<?php echo $bikType;?>">
                                            <input type="hidden" id="BikEmployeeId" name="BikEmployeeId" value="<?php echo $BikEmployeeId;?>">
                                            <input type="radio" id="BikvehicleCar" name="BikvehicleType" value="1" <?php echo ($BikvehicleType=='1')?'checked':'' ?>>&nbsp;&nbsp;&nbsp; Car &nbsp;&nbsp;&nbsp;
                                            <input type="radio"  name="BikvehicleType" id="BikvehicleVan" value="2" <?php echo ($BikvehicleType=='2')?'checked':'' ?>>  &nbsp;&nbsp;&nbsp; Van&nbsp;&nbsp;&nbsp;
                                            <input type="radio"  name="BikvehicleType" id="BikvehicleElctricCar" value="3" <?php echo ($BikvehicleType=='3')?'checked':'' ?>>  &nbsp;&nbsp;&nbsp; Fully Electric Car
                                     
                                    </div> 
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <p>What is the vehicle’s make, model and registration number?</p>
                                            <p class="text-dark-50 payroll_smalltext">Enter the make and model of the vehicle along with the registration number.</p> 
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
                                            <p class="text-dark-50 payroll_smalltext">This is the amount that the vehicle originally cost when it was brand new. <a href='#' id='bikVehicleRateInfo'>Learn more.</a></p> 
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
                                            <p class="text-dark-50 payroll_smalltext">Please select the correct carbon class for your vehicle.</p> 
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
                                            <p>Estimated monthly kilometres driven for work</p>
                                            <p class="text-dark-50 payroll_smalltext">Enter an estimate of the typical kilometres which the vehicle will be driven for work related journeys each month. The number of kilometres that the vehicle is used for business will impact the amount of tax that is payable. <a href='#' id='bikVehicleKMInfo'><br>Learn more.</a></p> 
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
                                            <p class="text-dark-50 payroll_smalltext">If the employee contributes personally towards the cost of <br>providing and running the vehicle enter the amount here.</p> 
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
                                                <p>Enter the start and end date of this Benefit in Kind</p>
                                                <p class="text-dark-50 payroll_smalltext">The start date is the date that the employee received the vehicle. The end date can be left blank until the vehicle is no longer in use by the employee.</p> 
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
                                            <p class="text-dark-50 payroll_smalltext"></p> 
                                        </div>
                                </div>
                                <div class="col-md-5">  
                                    <div class="form-group">
                                        <div class="col-md-9">
                                            <?=generateFormInput('HealthCareProv', $BikvehicleDesc,'','text', 'form-control','HealthCareProv') ?> &nbsp;&nbsp;&nbsp;
                                        </div>
                                    </div> 
                                </div>
                            </div>
                           
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <p>Gross Premium</p>
                                            <p class="text-dark-50 payroll_smalltext"></p> 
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
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                            <p>Monthly Employee Contribution</p>
                                            <p class="text-dark-50 payroll_smalltext"></p> 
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
                            <div class="row">
                                <div class="col-md-5">  
                                    <div class="form-group">
                                                <p>Please outline when the Benefit in Kind will Start and End</p>
                                                <p class="text-dark-50 payroll_smalltext"></p> 
                                    </div> 
                                </div>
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
                                            <p class="text-dark-50 payroll_smalltext">Please provide some details on the Benefit you have received from your company and we will get back to you about the appropriate tax treatment. Alternatively please give us a call on 01 6877400</p> 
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
</form>   

            <!--End Add Vehicle Benefit-->
    <?php if($BikStatus == 'processed'){
    ?>
    <div class="row" id="payrollBIKBtn" style="display: none">
    </div>
    <?php 
    }else{
    ?>
     <div class="row" id="payrollBIKBtn" style="display: none">
        <div class="col text-right">
            <button type="button" id="" class="btn btn-primary btn-hover-primary font-weight-bolder px-10 py-3  btn-round BIKSave" value="">Save Benefit In Kind</button>
        </div>
    </div>
    <?php
    }
   ?>
<?= view("layout/partials/_extras/offcanvas/bikVehicleTypeInfo.php") ?>
<?= view("layout/partials/_extras/offcanvas/bikVehicleKMInfo.php") ?>
<?= view("layout/partials/_extras/offcanvas/bikVehicleRateInfo.php") ?>
<?= view("layout/partials/_extras/offcanvas/benefitInKind.php") ?>
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/bootstrap-datepicker.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/benefitInKindDetail.js') ?>"></script>
<script src="<?=base_url('custom/js/globals.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/benefit.js') ?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?php echo base_url('assets/js/jquery-1.10.2.js'); ?>"></script>
<script src="<?php echo base_url('assets/jquery-ui-1.12.0/jquery-ui.js'); ?>"></script>




