
    <div class="container-fluid">

    <?php if (session()->getFlashdata('success') != NULL) { 
        $finalize   =   session()->getFlashdata('success');
        ?>
        <script type="text/javascript">
            var finalize    =  <?=json_encode($finalize)?>;
            if(finalize == 0){

                toasterSuccess('Expense Saved Successfully');
            }

        </script>
    <?php }; ?>
        
        <div class="gutter-b"></div>
        <div class="row align-items-end">
            <div class="col-8">
                 <h3 class="text-dark" id="Summary"><?=lang('UI.expense.label.summary')?></h3>
                 <p></p>                                         
                 <p class="text-dark-50 payroll_smalltext">Text about expenses</p>
            </div>
         </div>     
    </div>
    <input type="hidden" name="finalize" id="finalize">
    <div class="text-right">
        <a href="<?=base_url('expenseclaims/show')?>" class="btn btn-primary bg-navyblue  px-10 py-3  btn-round font-weight-bolder clsBtnOpenForm " id="expenseCreateBtn">
            <?=lang('UI.expense.button.create')?>
        </a>
        <a href="<?=base_url('expenseclaims/show')?>" class="btn btn-primary bg-navyblue px-10 py-3  btn-round font-weight-bolder clsBtnOpenForm" id="mobileExpenseCreateBtn" style="display:none;">
                        <?=lang('UI.expense.button.create')?>    
        </a>
    </div>

    <div class="clearfix">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>

<div class="d-flex flex-column-fluid flex-row-fluid">
    <!--begin::Container-->
    <div class="container-fluid scroll client-container-sub" data-wheel-propagation="true">
        <!--begin::Card-->
        <div class="card card-custom card-stretch ">

             <div class="card-header flex-wrap border-0 pt-4 pb-0">

                <div class="card-title">
                   
                </div>
                   
                <div class="card-toolbar">
                   <div class="d-flex align-items-center">
                        <div class="input-icon">
                            <input type="text" class="form-control invoiceSearch mt-0 width-300" placeholder="<?=lang('General.labels.search')?>" id="kt_datatable_search" />
                            <span>
                                <i class="flaticon2-search-1 text-muted"></i>
                            </span>
                        </div>
                    </div>                        
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            
                    <div class="d-flex align-items-center">
                        <select class="form-control clsDatatableFilter select2drop viewInvoiceByStatus" id="kt_datatable_status">
                            <option>View all Expense Status</option>
                             <?php foreach(EXPENSE_STATUS as $key => $val) :?>
                                 <option value="<?=$key?>"><?=$val?></option>
                            <?php  endforeach; ?>
                        </select>
                    </div>
                    <div class="clearfix">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
                </div>
            </div>
            
            <div class="card-body pt-0 pb-0" >
               
                <!--begin: Datatable-->
                    
                <div class="datatable datatable-bordered datatable-head-custom" id="kt_datatable"></div>

                <div class="gutter-b"></div>
                <!--end: Datatable-->
            </div>
        </div>        
        <!--end::Card-->
        <div class="gutter-b"></div>
    </div>
    <!--end::Container-->
</div>

<div class="modal fade" id="PersonalExpenseReceiptsModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" >

    <div class="modal-dialog modal-dialog-centered"  style="max-width: 850px!important;" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h3 class="modal-title text-primary bookkeepingModelTitle">

                    Expense Receipts

                </h3>
                
               <button type="button" class="btn btn-xs btn-icon btn-light btn-hover-primary" data-dismiss="modal" aria-label="Close" id="">
                    <i aria-hidden="true" class="ki ki-close icon-xs"></i>
                </button>

            </div>

            <div class="modal-body">
                <div class = "col-lg-12 clsContainer" id="InvoiceContainer" data-prefix="Invoice">                   
                    <div class="row">
            
                        <div class="col-lg-12">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch">

                                <div class="card-body">      

                                    <table class="table table-hover" id="viewExpenseReceiptsTable">

                                        <thead>

                                            <tr>

                                                <th class="bold">Expense Line Item</th>

                                                <th class="bold">Date</th>

                                                <th class="bold">File</th>

                                                <th class="bold"></th>

                                                <th></th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                        </tbody>

                                    </table>

                                </div>
                            </div>
                            <!--end::Card-->
                        </div>
                    </div>
                    
                </div>
            </div>

            <div class="gutter-b"></div>

        </div>
    </div>
</div>

<div class="modal" tabindex="-1" role="dialog"  aria-hidden="true" id="expenseConfirmModal">
    <a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary" id="" data-dismiss="modal" style="float:right;">
            <i class="ki ki-close icon-xs text-muted"></i>
        </a>
    
        <div>
            <div><h2 id="expenseConfirmModalHead" class="text-primary">Expense Claim Confirmed</h2>
                <p class="PayrollNetSalaryWarningModalParagrph1">Your Personal Business Expense Claim has been added ot the system.
                </p>   
                <br>
                <p class="PayrollNetSalaryWarningModalParagrph1">You are now able to withdraw your reimbursements from your business account.
                </p><br>                
            </div>
        </div>
        <div class="text-center" style="">      
             <button type="button" id="" class="btn btn-primary btn-round border-1 -weight-bolder px-10 py-2" data-dismiss="modal">Cancel</button>
    </div>
</div>


<!--begin::Page Scripts(used by this page)-->
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/select2.js')?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/expense.js')?>"></script>
<script>
    var _EXPENSE_STATUS_COLOR_  =   <?=json_encode(EXPENSE_STATUS_COLOR)?>;
    var _EXPENSE_STATUS_        =   <?=json_encode(EXPENSE_STATUS)?>;
</script> 

<!--end::Page Scripts-->