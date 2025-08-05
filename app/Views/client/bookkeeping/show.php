<?php
    if($bookkeeping->BookKeepingStatus == 'draft'){
        $bookkeeping->BookKeepingStatus = 'submitted'; //Customers see submitted for draft status too.
    }
    $allowUpdate = strtolower($bookkeeping->BookKeepingStatus) != 'pending' ? false : true;
    $headerTitle = "Step 2 <span class='text-dark'> of 2 - Upload to Bookkeeping";
    $headerText = "Please upload your bookkeeping files to the designated folders. Files are saved to the folders automatically after uploading. When you have finished compiling your bookkeeping for the period click “Submit Bookkeeping”.";
    $uppy = '
    <div class="uppy">
        <div class="uppy-drag"></div>
        <div class="uppy-progress"></div>
        <div class="uppy-informer mx-n10"></div>
    </div>
    ';
    if(!$allowUpdate)
    {
        $headerTitle = "<span class='text-dark'>Your Bookkeeping</span>";
        $headerText = "Please upload your bookkeeping files to the designated folders. Files are saved to the folders automatically after uploading. When you have finished compiling your bookkeeping for the period click “Submit Bookkeeping”.";
        $uppy = '';
    //     $uppy = "<span class='text-".WORK_STATUS_COLOR[strtolower($bookkeeping->BookKeepingStatus)]." mr-5'
    //     >".WORK_STATUS[$bookkeeping->BookKeepingStatus]."
    // </span>";
    }
?>
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-4">
                <a href="<?=base_url('bookkeeping') ?>" class="font-size-h4 font-weight-bolder text-muted text-hover-dark-50">
                    <i class="ki ki-arrow-back icon-md"></i>
                    <?=lang('UI.bookkeeping.button.summary')?>
                </a>
            </div>
        </div>
        <div class="gutter-b"></div>
        <div class="row align-items-end">
            <div class="col-8">
                <h2 class="text-success"><?=$headerTitle?></span> </h2>
                
                <p class="text-dark-50"><?=$headerText?> </p>
            </div>
             
        </div>
        <div class="gutter-b"></div>
        <div class="card card-custom ">
            <div class="card-header ">
                <div class="card-title">
                    <h3 class="card-label"> 
                        <span class="text-<?= WORK_STATUS_COLOR[strtolower($bookkeeping->BookKeepingStatus)] ?> mr-5"
                            ><?= MONTH_NAMES[$bookkeeping->BookKeepingMonth] ?> - <?= $bookkeeping->BookKeepingYear ?>
                        </span>
                        <span class="label label-lg font-weight-bolder label-rounded label-<?= WORK_STATUS_COLOR[strtolower($bookkeeping->BookKeepingStatus)] ?> label-inline">
                            <?= WORK_STATUS[$bookkeeping->BookKeepingStatus]?>
                        </span>
                    </h3>
                </div>
                <div class="card-toolbar">
                    
                    <?php if($bookkeeping->BookKeepingStatus == DEFAULT_WORK_STATUS): ?>
                    <a  id="btnSubmit" class="btn btn-secondary btn-round font-weight-bolder px-10 mr-2">
                       Submit Bookkeeping
                    </a>
                    <?php endif ?>
                    <!-- <div class="btn-group">
                        <button type="button" class="btn btn-primary font-weight-bolder">
                        <i class="ki ki-check icon-sm"></i>Save</button>
                    </div> -->
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-2"></div>
                    <div class="col-8">
                        <!--begin::Row-->
                        <div class="row mb-6">
                         
                                <div class=" col-lg-5 card card-custom gutter-b border shadow bg-light bg-hover-white" data-toggle="modal" data-target="#InvoiceModal">
                                    <input type="number" id="InvoiceError" value='0' style="display:none">
                                    <div class="card-body  pt-3 pr-5 pb-5 box ">
                                        <div class="d-flex flex-row-reverse p-0">
                                            <i class="flaticon-info text-secondary" data-toggle="tooltip" title="These are the invoices you send to your clients for the work you have carried out."></i>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between flex-lg-wrap flex-xl-nowrap">
                                            <div class="d-flex flex-column">
                                                <a class="h4 text-dark text-hover-primary mb-2" id="InvoiceHead">
                                                    Sales Invoices
                                                </a>
                                                <p class="text-dark-50">
                                                    Add copies of the sales invoices you have issued to your customers this month here.<br><br><br>
                                                </p>
                                                    <div class="row">
                                                        <div class="col-3">
                                                            <a href="#" class="text-center pb-12">
                                                            <img src="<?= base_url('custom/media/files_upload.png') ?>" class="max-h-60px" alt="" id="InvoiceImg" />
                                                            </a>
                                                        </div>
                                                        <div class="col-9 countDiv">
                                                            <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                                            <span id="InvoiceTotalText">Add a file</span>
                                                            <span id="InvoiceTotal"></span><br>
                                                             <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                                           <span id="InvoiceView"></span> 
                                                        </div>
                                                    </div> 
                                            </div>
                                     
                                    </div>
                                </div>
                            </div>
                            <div class=" col-1">
                            </div>
                           
                                <div class=" col-lg-5 card card-custom gutter-b border shadow bg-light bg-hover-white" data-toggle="modal" data-target="#PurchaseModal">
                             <input type="number" id="PurchaseError" value='0' style="display:none">
                                  <div class="card-body pt-3 pr-5 pb-5 box">
                                        <div class="d-flex flex-row-reverse p-0">
                                            <i class="flaticon-info text-secondary" data-toggle="tooltip" title="These are business related expenses which you have paid for directly from your company bank account or company credit card. Receipts and invoices for expenses which were paid by cash, or from your personal bank account or your personal credit card should be added in the Expenses Paid Personally section."></i>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between flex-lg-wrap flex-xl-nowrap">
                                            <div class="d-flex flex-column">
                                                <a class="h4 text-dark text-hover-primary mb-2" id="PurchaseHead">
                                                    Expenses - Company Account
                                                </a>
                                                <p class="text-dark-50">
                                                    Add your receipts and invoices for any business related expenses which were paid from the company bank account or company credit card here.
                                                </p>
                                                  <div class="row">
                                                        <div class="col-3">
                                                            <a href="#" class="text-center pb-12">
                                                            <img src="<?= base_url('custom/media/files_upload.png') ?>" class="max-h-60px" alt="" id="PurchaseImg" />
                                                            </a>
                                                        </div>
                                                        <div class="col-9 countDiv">
                                                            <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                                            <span id="PurchaseTotalText">Add a file</span>
                                                            <span id="PurchaseTotal"></span><br>
                                                             <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                                           <span id="PurchaseView"></span> 
                                                        </div>
                                                    </div> 
                                            </div>
                                    
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        <!--end::Row-->
                        
                        <!--begin::Row-->
                        <div class="row mb-6">
                        
                                <div class=" col-lg-5 card card-custom gutter-b border shadow bg-light bg-hover-white" data-toggle="modal" data-target="#BankStatementModal">
                             <input type="number" id="BankStatementError" value='0' style="display:none">
                                    <div class="card-body pt-3 pr-5 pb-5">
                                        <div class="d-flex flex-row-reverse p-0">
                                            <i class="flaticon-info text-secondary" data-toggle="tooltip" title="Bank statements are a mandatory item for your monthly submission."></i>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between flex-lg-wrap flex-xl-nowrap">
                                            <div class="d-flex flex-column">
                                                <a class="h4 text-dark text-hover-primary mb-2" id="BankStatementHead">
                                                    Bank Statements
                                                </a>
                                                <p class="text-dark-50">
                                                    Add your company bank statements for this month here.
                                                </p>
                                               <div class="row">
                                                        <div class="col-3">
                                                            <a href="#" class="text-center pb-12">
                                                            <img src="<?= base_url('custom/media/files_upload.png') ?>" class="max-h-60px" alt="" id="BankStatementImg" />
                                                            </a>
                                                        </div>
                                                        <div class="col-9 countDiv">
                                                            <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                                            <span id="BankStatementTotalText">Add a file</span>
                                                            <span id="BankStatementTotal"></span><br>
                                                             <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                                           <span id="BankStatementView"></span> 
                                                        </div>
                                                    </div> 
                                            </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-1">
                            </div>
                           
                                <div class=" col-lg-5 card card-custom gutter-b border shadow bg-light bg-hover-white" data-toggle="modal" data-target="#CCStatementModal">
                             <input type="number" id="CCStatementError" value='0' style="display:none">
                                    <div class="card-body pt-3 pr-5 pb-5">
                                        <div class="d-flex flex-row-reverse p-0">
                                            <i class="flaticon-info text-secondary" data-toggle="tooltip" title="This is relevant only if you have a company credit card issued to your limited company."></i>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between flex-lg-wrap flex-xl-nowrap">
                                            <div class="d-flex flex-column">
                                                <a class="h4 text-dark text-hover-primary mb-2" id="CCStatementHead">
                                                    Credit Card Statements
                                                </a>
                                                <p class="text-dark-50">
                                                    Add your company credit card statements for this month here.
                                                </p>
                                                  <div class="row">
                                                        <div class="col-3">
                                                            <a href="#" class="text-center pb-12">
                                                            <img src="<?= base_url('custom/media/files_upload.png') ?>" class="max-h-60px" alt="" id="CCStatementImg" />
                                                            </a>
                                                        </div>
                                                        <div class="col-9 countDiv">
                                                            <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                                            <span id="CCStatementTotalText">Add a file</span>
                                                            <span id="CCStatementTotal"></span><br>
                                                             <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                                           <span id="CCStatementView"></span> 
                                                        </div>
                                                    </div> 
                                            </div>
                                </div>
                            </div>
                            </div>
                        </div>
                        <!--end::Row-->
                      
                        <!--begin::Row-->
                        <div class="row mb-6">
                                <div class="col-lg-5 card card-custom gutter-b border shadow bg-light bg-hover-white" data-toggle="modal" data-target="#ExpenseModal">
                                <input type="number" id="ExpenseError" value='0' style="display:none">
                                    <div class="card-body pt-3 pr-5 pb-5">
                                        <div class="d-flex flex-row-reverse p-0">
                                            <i class="flaticon-info text-secondary" data-toggle="tooltip" title="These are business related expenses which you may have paid for with cash, from a personal bank account or with a personal credit card. Receipts and invoices for expenses which were paid from the company's bank account or on the company credit card should be added in the Expenses - Company Account."></i>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between flex-lg-wrap flex-xl-nowrap">
                                            <div class="d-flex flex-column">
                                                <a class="h4 text-dark text-hover-primary mb-2" id="ExpenseHead">
                                                    Expenses Paid Personally
                                                </a>
                                                <p class="text-dark-50">
                                                Add your Director Expenses Claim forms and the supporting receipts and invoices here.
                                                </p>
                                                <div class="row">
                                                        <div class="col-3">
                                                            <a href="#" class="text-center pb-12">
                                                            <img src="<?= base_url('custom/media/files_upload.png') ?>" class="max-h-60px" alt="" id="ExpenseImg" />
                                                            </a>
                                                        </div>
                                                        <div class="col-9 countDiv">
                                                            <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                                            <span id="ExpenseTotalText">Add a file</span>
                                                            <span id="ExpenseTotal"></span><br>
                                                             <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                                          <span id="ExpenseView"></span> 
                                                        </div>
                                                    </div> 
                                            </div>
                                        </div>
                                    </div>
                                </div>
                          
                             <div class="col-lg-1">
                            </div>
                                <div class="col-lg-5 card card-custom gutter-b border shadow bg-light bg-hover-white" data-toggle="modal" data-target="#VatReclaimModal">
                             <input type="number" id="VatReclaimError" value='0' style="display:none">
                                    <div class="card-body pt-3 pr-5 pb-5">
                                        <div class="d-flex flex-row-reverse p-0">
                                            <i class="flaticon-info text-secondary" data-toggle="tooltip" title="Confirm the VAT amounts you wish to be reclaimed on your expenses by using a VAT reclaim form."></i>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between flex-lg-wrap flex-xl-nowrap">
                                            <div class="d-flex flex-column">
                                                <a class="h4 text-dark text-hover-primary mb-2" id="VatReclaimHead">
                                                    VAT Reclaim Forms
                                                </a>
                                                <p class="text-dark-50">
                                                    Add your completed VAT Reclaim Form for this month here.<br><br>
                                                </p>
                                                <div class="row">
                                                        <div class="col-3">
                                                            <a href="#" class="text-center pb-12">
                                                            <img src="<?= base_url('custom/media/files_upload.png') ?>" class="max-h-60px" alt="" id="VatReclaimImg" />
                                                            </a>
                                                        </div>
                                                        <div class="col-9 countDiv">
                                                            <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                                            <span id="VatReclaimTotalText">Add a file</span>
                                                            <span id="VatReclaimTotal"></span><br>
                                                             <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                                            <span id="VatReclaimView"></span> 
                                                        </div>
                                                    </div> 
                                            </div>
                                        </div>
                                </div>                          
                            </div>
                        </div>
                        <!--end::Row-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--begin::Invoice Modal-->
<div class="modal fade clsBookkeepingModal" id="InvoiceModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" >
    <div class="modal-dialog modal-dialog-centered"  style="max-width: 850px!important;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title text-primary bookkeepingModelTitle">
                    Sales Invoices             
                    <i class="flaticon-info  pl-10 text-primary" data-toggle="tooltip" title="These are the invoices you send to your clients for the work you have carried out."></i>
                </h3>
                
                <button type="button" class="close closeBtn" data-dismiss="modal" aria-label="Close" id="Invoice">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class = "col-lg-12 clsContainer" id="InvoiceContainer" data-prefix="Invoice">                   
                    <div class="row">
                        <div class="col-lg-4">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch uploadDBackgroundDivError" id="InvoiceuploadDivError" style="display:none;">
                                <div class="card-body">
                                    <div class="row uploadErrorDivRow" id="">
                                        <div class=col-12>
                                            <h3 id="uploadErrorDivHeading">Upload Error</h3>
                                        </div>
                                    </div>
                                    <div class="row uploadErrorDivRow1" id="">
                                        <div class=col-12>
                                            <span id="uploadErrorDivRow1Text">Troubleshoot</span>
                                            <br>
                                            <span class="uploadErrorDivRow1Text1">Max file size - 2mb</span><br>
                                            <span class="uploadErrorDivRow1Text1">File types- Jpg, png, gif, Doc, Pdf</span>                   
                                        </div>
                                    </div>
                                     <div class="row OkErrorButtonrow" id="">
                                        <div class=col-12>
                                           <a  id="Invoice" class="btn btn-secondary okbuttonError btn-hover-primary btn-round font-weight-bolder px-7 mr-2">OK</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <div class="card card-custom card-stretch uploadDBackgroundDiv" id="InvoiceUploadDiv">
                                 <div class="card-body uploadDiv" class="InvoiceUploadDiv">
                                    <?= $uppy ?>
                                </div>
                             </div>
                            <!--end::Card-->
                        </div>
                        <div class="col-lg-8">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch">
                                <div class="card-body">                                        
                                    <table class="table table-hover clsRecordTable clsBookkeepingTable">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>File</th>
                                                <th>Status</th>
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
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                
            </div> -->
        </div>
    </div>
</div>
<!--end::Invoice Modal-->

<!--begin::Purchase Modal-->
<div class="modal fade clsBookkeepingModal" id="PurchaseModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" >
    <div class="modal-dialog modal-dialog-centered" style="max-width: 850px!important;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title text-primary bookkeepingModelTitle">
                    Expenses - Company Account            
                    <i class="flaticon-info  pl-10 text-primary" data-toggle="tooltip" title="These are business related expenses which you have paid for directly from your company bank account or company credit card. Receipts and invoices for expenses which were paid by cash, or from your personal bank account or your personal credit card should be added in the Expenses Paid Personally section."></i>
                </h3>
                
                <button type="button" class="close closeBtn" data-dismiss="modal" aria-label="Close" id="Purchase">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class = "col-lg-12 clsContainer" id="PurchaseContainer" data-prefix="Purchase">
                    
                     <div class="row">
                        <div class="col-lg-4">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch uploadDBackgroundDivError" id="PurchaseuploadDivError" style="display:none;">
                                <div class="card-body">
                                    <div class="row uploadErrorDivRow">
                                        <div class=col-12>
                                            <h3 id="uploadErrorDivHeading">Upload Error</h3>
                                        </div>
                                    </div>
                                    <div class="row uploadErrorDivRow1" id="">
                                        <div class=col-12>
                                            <span id="uploadErrorDivRow1Text">Troubleshoot</span>
                                            <br>
                                            <span class="uploadErrorDivRow1Text1">Max file size - 2mb</span><br>
                                            <span class="uploadErrorDivRow1Text1">File types- Jpg, png, gif, Doc, Pdf</span>                   
                                        </div>
                                    </div>
                                     <div class="row OkErrorButtonrow" id="">
                                        <div class=col-12>
                                           <a  id="Purchase" class="btn btn-secondary okbuttonError btn-hover-primary btn-round font-weight-bolder px-7 mr-2">OK</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <div class="card card-custom card-stretch uploadDBackgroundDiv" id="PurchaseUploadDiv">
                                 <div class="card-body uploadDiv" class="PurchaseUploadDiv">
                                    <?= $uppy ?>
                                </div>
                             </div>
                            <!--end::Card-->
                        </div>
                        <div class="col-lg-8">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch">
                                <div class="card-body">                                        
                                    <table class="table table-hover clsRecordTable clsBookkeepingTable">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>File</th>
                                                <th>Status</th>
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
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                
            </div> -->
        </div>
    </div>
</div>
<!--end::Purchase Modal-->

<!--begin::Bank Modal-->
<div class="modal fade clsBookkeepingModal" id="BankStatementModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" >
    <div class="modal-dialog modal-dialog-centered"  style="max-width: 850px!important;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title text-primary bookkeepingModelTitle">
                    Bank Statement             
                    <i class="flaticon-info  pl-10 text-primary" data-toggle="tooltip" title="Bank statements are a mandatory item for your monthly submission."></i>
                </h3>
                
                <button type="button" class="close closeBtn" data-dismiss="modal" aria-label="Close" id="BankStatement">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class = "col-lg-12 clsContainer" id="BankStatementContainer" data-prefix="BankStatement">
                    
                        <div class="row">
                        <div class="col-lg-4">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch uploadDBackgroundDivError" id="BankStatementuploadDivError" style="display:none;">
                                <div class="card-body">
                                    <div class="row uploadErrorDivRow" id="">
                                        <div class=col-12>
                                            <h3 id="uploadErrorDivHeading">Upload Error</h3>
                                        </div>
                                    </div>
                                    <div class="row uploadErrorDivRow1" id="">
                                        <div class=col-12>
                                            <span id="uploadErrorDivRow1Text">Troubleshoot</span>
                                            <br>
                                            <span class="uploadErrorDivRow1Text1">Max file size - 2mb</span><br>
                                            <span class="uploadErrorDivRow1Text1">File types- Jpg, png, gif, Doc, Pdf</span>                   
                                        </div>
                                    </div>
                                     <div class="row OkErrorButtonrow" id="">
                                        <div class=col-12>
                                           <a  id="BankStatement" class="btn btn-secondary okbuttonError btn-hover-primary btn-round font-weight-bolder px-7 mr-2">OK</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <div class="card card-custom card-stretch uploadDBackgroundDiv" id="BankStatementUploadDiv">
                                 <div class="card-body uploadDiv" class="BankStatementUploadDiv">
                                    <?= $uppy ?>
                                </div>
                             </div>
                            <!--end::Card-->
                        </div>
                        <div class="col-lg-8">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch">
                                <div class="card-body">                                        
                                    <table class="table table-hover clsRecordTable clsBookkeepingTable">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>File</th>
                                                <th>Status</th>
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
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                
            </div> -->
        </div>
    </div>
</div>
<!--end::Bank Modal-->

<!--begin::Credit Card Modal-->
<div class="modal fade clsBookkeepingModal" id="CCStatementModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" >
    <div class="modal-dialog modal-dialog-centered" style="max-width: 850px!important;"   role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title text-primary bookkeepingModelTitle">
                    Credit Card Statements             
                    <i class="flaticon-info  pl-10 text-primary" data-toggle="tooltip" title="This is relevant only if you have a company credit card issued to your limited company."></i>
                </h3>
                
                <button type="button" class="close closeBtn" data-dismiss="modal" aria-label="Close" id="CCStatement">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class = "col-lg-12 clsContainer" id="CCStatementContainer" data-prefix="CCStatement">
                    
                      <div class="row">
                        <div class="col-lg-4">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch uploadDBackgroundDivError" id="CCStatementuploadDivError" style="display:none;">
                                <div class="card-body">
                                    <div class="row uploadErrorDivRow" id="">
                                        <div class=col-12>
                                            <h3 id="uploadErrorDivHeading">Upload Error</h3>
                                        </div>
                                    </div>
                                    <div class="row uploadErrorDivRow1" id="">
                                        <div class=col-12>
                                            <span id="uploadErrorDivRow1Text">Troubleshoot</span>
                                            <br>
                                            <span class="uploadErrorDivRow1Text1">Max file size - 2mb</span><br>
                                            <span class="uploadErrorDivRow1Text1">File types- Jpg, png, gif, Doc, Pdf</span>                   
                                        </div>
                                    </div>
                                     <div class="row OkErrorButtonrow" id="">
                                        <div class=col-12>
                                           <a  id="CCStatement" class="btn btn-secondary okbuttonError btn-hover-primary btn-round font-weight-bolder px-7 mr-2">OK</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <div class="card card-custom card-stretch uploadDBackgroundDiv" id="CCStatementUploadDiv">
                                 <div class="card-body uploadDiv" class="CCStatementUploadDiv">
                                    <?= $uppy ?>
                                </div>
                             </div>
                            <!--end::Card-->
                        </div>
                        <div class="col-lg-8">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch">
                                <div class="card-body">                                        
                                    <table class="table table-hover clsRecordTable clsBookkeepingTable">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>File</th>
                                                <th>Status</th>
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
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                
            </div> -->
        </div>
    </div>
</div>
<!--end::Card Modal-->

<!--begin::Expenses Modal-->
<div class="modal fade clsBookkeepingModal" id="ExpenseModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" >
    <div class="modal-dialog modal-dialog-centered" style="max-width: 850px!important;"  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title text-primary bookkeepingModelTitle">
                    Expenses Paid Personally             
                    <i class="flaticon-info  pl-10 text-primary" data-toggle="tooltip" title="These are business related expenses which you may have paid for with cash, from a personal bank account or with a personal credit card. Receipts and invoices for expenses which were paid from the company's bank account or on the company credit card should be added in the Expenses - Company Account."></i>
                </h3>
                
                <button type="button" class="close closeBtn" data-dismiss="modal" aria-label="Close" id="Expense">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class = "col-lg-12 clsContainer" id="ExpenseContainer" data-prefix="Expense">
                    
                  <div class="row">
                        <div class="col-lg-4">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch uploadDBackgroundDivError" id="ExpenseuploadDivError" style="display:none;">
                                <div class="card-body">
                                    <div class="row uploadErrorDivRow">
                                        <div class=col-12>
                                            <h3 id="uploadErrorDivHeading">Upload Error</h3>
                                        </div>
                                    </div>
                                    <div class="row uploadErrorDivRow1" id="">
                                        <div class=col-12>
                                            <span id="uploadErrorDivRow1Text">Troubleshoot</span>
                                            <br>
                                            <span class="uploadErrorDivRow1Text1">Max file size - 2mb</span><br>
                                            <span class="uploadErrorDivRow1Text1">File types- Jpg, png, gif, Doc, Pdf</span>                   
                                        </div>
                                    </div>
                                     <div class="row OkErrorButtonrow" id="">
                                        <div class=col-12>
                                           <a  id="Expense" class="btn btn-secondary okbuttonError btn-hover-primary btn-round font-weight-bolder px-7 mr-2">OK</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <div class="card card-custom card-stretch uploadDBackgroundDiv" id="ExpenseUploadDiv">
                                 <div class="card-body uploadDiv" class="ExpenseUploadDiv">
                                    <?= $uppy ?>
                                </div>
                             </div>
                            <!--end::Card-->
                        </div>
                        <div class="col-lg-8">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch">
                                <div class="card-body">                                        
                                    <table class="table table-hover clsRecordTable clsBookkeepingTable">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>File</th>
                                                <th style="text-align:center">Note</th>
                                                <th>Status</th>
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
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                
            </div> -->
        </div>
    </div>
</div>
<!--end::Expenses Modal-->

<!--begin::VAT Modal-->
<div class="modal fade clsBookkeepingModal" id="VatReclaimModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" >
    <div class="modal-dialog modal-dialog-centered"  style="max-width: 850px!important;"  role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title text-primary bookkeepingModelTitle">
                    VAT Reclaim Forms             
                    <i class="flaticon-info  pl-10 text-primary" data-toggle="tooltip" title="Confirm the VAT amounts you wish to be reclaimed on your expenses by using a VAT reclaim form."></i>
                </h3>
                
                <button type="button" class="close closeBtn" data-dismiss="modal" aria-label="Close" id="VatReclaim">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class = "col-lg-12 clsContainer" id="VatReclaimContainer" data-prefix="VatReclaim">
                    
                    <div class="row">
                        <div class="col-lg-4">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch uploadDBackgroundDivError" id="VatReclaimuploadDivError" style="display:none;">
                                <div class="card-body">
                                    <div class="row uploadErrorDivRow">
                                        <div class=col-12>
                                            <h3 id="uploadErrorDivHeading">Upload Error</h3>
                                        </div>
                                    </div>
                                    <div class="row uploadErrorDivRow1" id="">
                                        <div class=col-12>
                                            <span id="uploadErrorDivRow1Text">Troubleshoot</span>
                                            <br>
                                            <span class="uploadErrorDivRow1Text1">Max file size - 2mb</span><br>
                                            <span class="uploadErrorDivRow1Text1">File types- Jpg, png, gif, Doc, Pdf</span>                   
                                        </div>
                                    </div>
                                     <div class="row OkErrorButtonrow" id="">
                                        <div class=col-12>
                                           <a  id="VatReclaim" class="btn btn-secondary okbuttonError btn-hover-primary btn-round font-weight-bolder px-7 mr-2">OK</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <div class="card card-custom card-stretch uploadDBackgroundDiv" id="VatReclaimUploadDiv">
                                 <div class="card-body uploadDiv" class="VatReclaimUploadDiv">
                                    <?= $uppy ?>
                                </div>
                             </div>
                            <!--end::Card-->
                        </div>
                        <div class="col-lg-8">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch">
                                <div class="card-body">                                        
                                    <table class="table table-hover clsRecordTable clsBookkeepingTable">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>File</th>
                                                <th>Status</th>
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
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                
            </div> -->
        </div>
    </div>
</div>
<!--end::VAT Modal-->
<script src="<?=base_url('assets/plugins/custom/uppy/uppy.bundle.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/bookkeepingDetail.js')?>"></script>
<script>
    var _BookKeeping  =   <?=json_encode($bookkeeping)?>;
    var _WorkStatus  =   <?=json_encode(WORK_STATUS)?>;
    var _WorkStatusColor  =   <?=json_encode(WORK_STATUS_COLOR)?>;
    
</script> 
