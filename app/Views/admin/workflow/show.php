<?php
   

    $TypeAttribute= [
        'id'        => 'Type',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $YearAttribute= [
        'id'        => 'Year',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];

    $Type1Attribute= [
        'id'        => 'Type1',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $Year1Attribute= [
        'id'        => 'Year1',
        'class'     => 'select2drop clsSelectReadonly',
        'style'     => 'width=30% !important; border: 1px solid #E4E6EF;color: #3F4254;border-radius: 0.42rem;height: calc(1.5em + 1.3rem + 2px);'
    ];

    $Type['']               =   '--Select--';
    $Type['UMBRELLA']       =   'UMBRELLA';
    $Type['PSC']            =   'PSC';
    $Type['PRACTICE']       =   'PRACTICE';

    $currentYear            =   date('Y');
    $Year['']               =   '--Select Year--';
    $Year[$currentYear-1]   =   $currentYear-1;
    $Year[$currentYear-2]   =   $currentYear-2;
    $Year[$currentYear-3]   =   $currentYear-3;
    $Year[$currentYear-4]   =   $currentYear-4;
    $Id                     =   '';




?>
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container-fluid">
        <input type="hidden" name="RecurringPayrollExists" id="RecurringPayrollExists" value="">
        <div class="card card-custom " id="cardCreate">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="card-label"> Create Workflow  </h3>                 
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-primary font-weight-bolder mr-3" id="btnsaveworkflow">
                        <i class="ki ki-check icon-sm"></i><?=lang('General.button.create')?>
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
                                    <label>Type</label>
                                    <?=form_dropdown('Type',$Type,'',$TypeAttribute); ?>
                                </div>
                                <div class="col-lg-6">
                                    <label>Year</label>
                                    <?=form_dropdown('Year',$Year,'',$YearAttribute); ?>
                                </div>
                            </div>
                            


                        </div>
                    </fieldset>
                </form>
                <!--end::Form-->
            </div>
        </div>
        <!--end::Card-->
        <div style="clear:both;margin: 10px;"></div>
        <!-- card-collapse -->
        <div class="card card-custom " id="cardIndividual">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="card-label"> Create Workflow (Individual)  </h3>                 
                </div>
                <div class="card-toolbar">
                   <!--  <button type="button" class="btn btn-primary font-weight-bolder mr-3" id="btnsaveworkflow">
                        <i class="ki ki-check icon-sm"></i><?=lang('General.button.create')?>
                    </button> -->
                    <a href="#" class="btn btn-icon btn-sm btn-circle  btn-light-warning mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
                        <i class="ki ki-arrow-down icon-nm"></i>
                    </a>
                </div>
            </div>
            <!-- style="display:none;overflow: hidden;padding-top: 0px;padding-bottom: 0px" -->
            <div class="card-body" >
                <!--begin::Form-->
                <form class="form" id="frmindividual" name="frmindividual">
                    <fieldset>
                        <div class="card-body">
                            <div class="form-group row" style="border-bottom: 1px solid #EBEDF3 !important; padding-bottom: 20px;">
                                <div class="col-lg-1">
                                    <label>Type</label>
                                </div>
                                <div class="col-lg-4">
                                    <?=form_dropdown('Type1',$Type,'',$Type1Attribute); ?>                                    
                                </div>                                
                                <div class="col-lg-4">
                                   
                                    <input type="text" id="company_list" name="company_list" class="form-control round-right" placeholder="Search Clients" autocomplete="off" style="position: static;" />
                                </div>
                            </div>
                            <div class="form-group row">
                            <div class="col-lg-2">
                                 
                            </div>
                            <div id="clientShowDiv" class="col-lg-8" style="display: none;">
                                <div id="clientYearDiv" >
                                <?=form_dropdown('Year1',$Year,'',$Year1Attribute); ?>
                                </div>
                                <div id="clientTable" >
                                </div>
                            </div>
                            <div class="col-lg-2">
                                 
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
<script src="<?=base_url('custom/js/pages/admin/workflowDetail.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/quicksearch.js') ?>"></script>
<script type="text/javascript">
    
    
    $('#Type1').on('change', function() {
        $("#company_list").typeahead("destroy");
        $("#company_list").val('');
        $('.tt-menu').remove();
        var type = $('#Type1').val();
        var year = $('#Year1').val();        
        QuickSearch.initCompany('<?=base_url()?>',type);
    });

    /*$('#Type1').on('change', function() {
        var type1 = $('#Type1').val();
        //var base_url = <?=base_url()?>;
        window.location = '/admin/workflow/showClient/'+type1; 
    });

    <?php 
    //if(isset($type)){
    ?>
       QuickSearch.initCompany('<?=base_url()?>','');
    <?php
    //}
    ?>
    */

    function GetClientDetails(id,Type){
        
        $("#company_list").typeahead("destroy");
        var year = $('#Year1').val();  
        AjaxHandler('admin/workflow/getClientDetailsAjax/'+id, 'POST', 'json', {'id' : id ,'Type':Type , 'Year' : year}, function(data,status,params){
            
            if(data == 0){
                $('#clientTable').html('No Records found!');
                $('#clientShowDiv').show();
                $('#clientYearDiv').hide();
            }else{
                $('#clientTable').html(data);
                $('#clientShowDiv').show();
            }
            
        });
    }
</script>