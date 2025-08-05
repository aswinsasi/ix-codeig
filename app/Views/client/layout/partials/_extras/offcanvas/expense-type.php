<?php 

    $expnseTypeDrop['']             =           'Choose Expense Type';
        if(isset($Expensedata->expenseTypes)){

            foreach ($Expensedata->expenseTypes as $expenseType) {

                $expnseTypeDrop[$expenseType->ACCOUNT_ID_PK]            =   $expenseType->ACCOUNT_NAME;
            }

    }

    $expnseTypeDropAttr  = [
        'id'        => 'EXPENSE_TYPE',
        'class'     => 'form-control select2drop clsSelectReadonly',
                       ];

?>
<div id="expenseTypeText" class="offcanvas offcanvas-right p-3 offCanvas-width">
    <!--begin::Header-->
    <div class="offcanvas-header d-flex align-items-center justify-content-between pb-10 p-7">
        <h3 class="font-weight-bold m-0 offCanvas-Head">Expense Claims
        </h3>


        <a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary clsBtnCloseForm" >
            <i class="ki ki-close icon-xs text-muted"></i>
        </a>
    </div>
    <!--end::Header-->

    <!--begin::Content-->
    <div class="offcanvas-content p-7">  
        <p class="offCanvas-subHead textHeading"></p>       
        <div class="offCanvas-para offCanvas-para-style"></div>

       
        <br><br>
        <p class="offCanvas-para-style">MORE ON EXPENSES TYPES AND HOW THEY WORK…</p> 
        <p class="offCanvas-para-style"><?=form_dropdown('EXPENSE_TYPE',$expnseTypeDrop,'',$expnseTypeDropAttr);?></p>

        <br><br>
        <p class="offCanvas-subHead">Need more help?</p>
        <p class="offCanvas-para-style">Contact us at <a href="">pscsupport@fenero.ie </a> or call us on 01 6877400</p>   
        <br><br>
    </div>
    <!--end::Content-->
</div>
