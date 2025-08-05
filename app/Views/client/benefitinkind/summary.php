<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container-fluid">
        <div class="gutter-b"></div>
        <div class="row align-items-end bikSummaryHead">
            <div class=col-10>                
                <h3>Benefit in Kind Summary</h3>              
                <p class="text-dark-50 payroll_smalltext">Here you can view and add any benefit-in-kind for you, and your employees.<br>Benefit-in-Kind means a non-cash benefit which you have received through your company, such as the benefit of having personal use of a company car. Tax must be paid on Benefit-In-Kind. <a href="#" id="benefitinkindsummery"> Learn more ></a></p> 
            </div>
            <div class="">
                <button type="button" id="BenefitAddbtn" class="btn btn-primary bg-navyblue font-weight-bolder px-10 py-3  btn-round "><?=lang('UI.bik.button.benefitAdd')?></button>
            </div>
        </div>
         <div class="gutter-b"></div>
        <div class="d-flex flex-column-fluid flex-row-fluid">
    <!--begin::Container-->
   
        <!--begin::Card-->
        <div class="card card-custom card-stretch bikSummary">
            <div class="gutter-b"></div>
            <div class="gutter-b"></div>
            <div class="card-body pt-0 pb-0" >                
                <!--begin: Datatable-->                    
              <div class="datatable datatable-bordered datatable-head-custom" id="kt_datatableBIK"></div>
                <div class="gutter-b"></div>
                <!--end: Datatable-->
            </div>
        </div>        
        <!--end::Card-->
        <div class="gutter-b"></div>
    </div>
    <!--end::Container-->
</div>
</div>
<?= view("layout/partials/_extras/offcanvas/benefitInKind.php") ?>
<?= view("layout/partials/_extras/offcanvas/create-benefitinkind.php") ?>
<script src="<?=base_url('custom/js/pages/benefitInKind.js') ?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script>
 var _WORK_STATUS_COLOR_  =   <?=json_encode(WORK_STATUS_COLOR)?>;
 var _WORK_STATUS_  =   <?=json_encode(WORK_STATUS)?>;
</script> 