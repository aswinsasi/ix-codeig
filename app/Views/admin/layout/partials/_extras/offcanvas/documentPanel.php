<?php	
    $EmployeeFirstNameAttribute = [
        'id'    => 'BookKeepingMonth',
        'class' => 'form-control  select2drop clsSelectBasic',
	];
	$currentMonth = date("m");

	$EmployeeIsDirectorAttribute = [
        'id'    => 'EmployeeIsDirector',
        'class' => 'form-control select2drop clsSelectBasic',
	];
	$EmployeeIsShareHolderAttribute = [
        'id'    => 'EmployeeIsShareHolder',
        'class' => 'form-control  select2drop clsSelectBasic',
	];
	$EmployeeIsEmployeeAttribute = [
        'id'    => 'EmployeeIsEmployee',
        'class' => 'form-control  select2drop clsSelectBasic',
	];
    $docUploaded                        =   array(
        'TAX_CREDIT_CERTIFICATE'                    =>  0,
        'SEARCH_FOR_LESSREPORT'                     =>  0,
        'PREPOPULATED_FORM11'                       =>  0,
        'LONG_CHECKLIST'                            =>  0,
        'SHORT_CHECKLIST'                           =>  0,
        'CLIENT_WORKING_PAPERS'                     =>  0,
        'CLIENT_ADVICE_LETTER'                      =>  0,
        'DRAFT_FORM_11'                             =>  0,
        'REVIEWER_NOTES'                            =>  0,
        'REVENUE_ACKNOWLEDGEMENT'                   =>  0,
        'NET_LIABILITY_STATEMENT'                   =>  0,
        'REVENUE_ASSESSMENT'                        =>  0,
        'FEES_STATEMENT'                            =>  0,
        'EMPLOYMENT_INCOME_SUMMARY'                 =>  0,
        'UPDATED_ROS_FORM_11'                       =>  0,
        'SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT'   =>  0,
        'SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE'   =>  0,
        'RENTAL_INCOME_EXPENDITURE_ACCOUNT'         =>  0,
        'AGENT_LINK_FORM'                           =>  0,
        'RENTAL_CAPITAL_ALLOWANCES_SCHEDULE'        =>  0,
        'SOLE_TRADER_FIXED_ASSET_SCHEDULE'          =>  0
    );
    if($documentData){
        foreach ($documentData as $document) {
            $docUploaded[$document->DocumentType] = $document->cnt;
        }
    }
?>
<style type="text/css">
	.row.no-gutters {
	  margin-right: 0;
	  margin-left: 0;

	  & > [class^="col-"],
	  & > [class*=" col-"] {
	    padding-right: 0;
	    padding-left: 0;
	  }
	}
	.border-bottom {
	    border-radius: 0 0 calc(0.42rem - 1px) calc(0.42rem - 1px);
	}
    #otherDocumentTable {
        max-width: 100%;
    }

    #otherDocumentTable th, #otherDocumentTable td {
        max-width: 100px; 
        overflow: hidden;
        text-overflow: ellipsis; 
        white-space: nowrap; 
        font-size: 11px;
    }
    .checkIssubsequent {
        width: 10px;  
        height: 10px; 
        transform: scale(1.5); 
    }  
</style>
<div id="kt_create_form" class="offcanvas offcanvas-right p-3">
	<!--begin::Header-->
	<div class="offcanvas-header d-flex align-items-center justify-content-between pl-7 pt-7 pr-7 ">
		<h3 id = "OffCanvasTitle" class="font-weight-bold m-0">Documents Panel</h3>
		<a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary clsBtnCloseForm" >
			<i class="ki ki-close icon-xs text-muted"></i>
		</a>
	</div>
	<!--end::Header-->

	<!--begin::Content-->
	<div class="offcanvas-content pr-2"> 
	<!--begin::Form-->
		<form action="" name="formCreateRecord" id="formCreateRecord" method="post">
			<div class="card-body">
				<h4 id = "OffCanvasTitle" class="font-weight-bold m-0 border-bottom">Fee Documents:</h4>
				<div class="row mb-0 mt-6">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Fees Statement</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv0">
                                <?php if($docUploaded['FEES_STATEMENT']){ ?>
                                    <a id="" data-type="FEES_STATEMENT" data-count="<?=$docUploaded['FEES_STATEMENT']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <h4 id = "OffCanvasTitle" class="font-weight-bold m-0 border-bottom">Pre- Return Documents:</h4>
                <div class="row mb-0 mt-6">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Tax Credit Cerificate(s)</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv1">
                                <?php if($docUploaded['TAX_CREDIT_CERTIFICATE']){ ?>
                                    <a id="" data-type="TAX_CREDIT_CERTIFICATE" data-count="<?=$docUploaded['TAX_CREDIT_CERTIFICATE']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-0 mt-6">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Employment Income Summary</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv14">
                                <?php if($docUploaded['EMPLOYMENT_INCOME_SUMMARY']){ ?>
                                    <a id="" data-type="EMPLOYMENT_INCOME_SUMMARY" data-count="<?=$docUploaded['EMPLOYMENT_INCOME_SUMMARY']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-0 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Search4Less Reports</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv2">
                            	<?php if($docUploaded['SEARCH_FOR_LESSREPORT']){ ?>
                                    <a id="" data-type="SEARCH_FOR_LESSREPORT" data-count="<?=$docUploaded['SEARCH_FOR_LESSREPORT']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>

                <div class="row mb-0 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Pre-Populated Form 11</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv3">
                                <?php if($docUploaded['PREPOPULATED_FORM11']){ ?>
                                    <a id="" data-type="PREPOPULATED_FORM11" data-count="<?=$docUploaded['PREPOPULATED_FORM11']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-0 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Agent Link Form</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv20">
                                <?php if($docUploaded['AGENT_LINK_FORM']){ ?>
                                    <a id="" data-type="AGENT_LINK_FORM" data-count="<?=$docUploaded['AGENT_LINK_FORM']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>

<!--               
				<div class="row mb-0 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Long Checklist</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv4">
                            	<?php if($docUploaded['LONG_CHECKLIST']){ ?>
                                    <a id="" data-type="LONG_CHECKLIST" data-count="<?=$docUploaded['LONG_CHECKLIST']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>

                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Short Checklist</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv5">
                            	<?php if($docUploaded['SHORT_CHECKLIST']){ ?>
                                    <a id="" data-type="SHORT_CHECKLIST" data-count="<?=$docUploaded['SHORT_CHECKLIST']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
!-->
                <h4 id = "OffCanvasTitle" class="font-weight-bold m-0 border-bottom">Woking Documents:</h4>

                <div class="row mb-0 mt-6">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Working Papers</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv6">
                            	<?php if($docUploaded['CLIENT_WORKING_PAPERS']){ ?>
                                <a id="" data-type="CLIENT_WORKING_PAPERS" data-count="<?=$docUploaded['CLIENT_WORKING_PAPERS']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-0 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Advice Letter</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv7">
                            	<?php if($docUploaded['CLIENT_ADVICE_LETTER']){ ?>
                                    <a id="" data-type="CLIENT_ADVICE_LETTER" data-count="<?=$docUploaded['CLIENT_ADVICE_LETTER']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-0 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Draft Form 11</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv8">
                            	<?php if($docUploaded['DRAFT_FORM_11']){ ?>
                                    <a id="" data-type="DRAFT_FORM_11" data-count="<?=$docUploaded['DRAFT_FORM_11']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-0 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">
                                <label >Updated ROS Form 11</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv15">
                                <?php if($docUploaded['UPDATED_ROS_FORM_11']){ ?>
                                    <a id="" data-type="UPDATED_ROS_FORM_11" data-count="<?=$docUploaded['UPDATED_ROS_FORM_11']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-0 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Sole Trader Income and Expenditure Account</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv16">
                                <?php if($docUploaded['SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT']){ ?>
                                    <a id="" data-type="SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT" data-count="<?=$docUploaded['SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-0 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Sole Trader Capital Allowances Schedule</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv17">
                                <?php if($docUploaded['SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE']){ ?>
                                    <a id="" data-type="SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE" data-count="<?=$docUploaded['SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-0 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Rental Income and Expenditure Account</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv18">
                                <?php if($docUploaded['RENTAL_INCOME_EXPENDITURE_ACCOUNT']){ ?>
                                    <a id="" data-type="RENTAL_INCOME_EXPENDITURE_ACCOUNT" data-count="<?=$docUploaded['RENTAL_INCOME_EXPENDITURE_ACCOUNT']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-0 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Rental Capital Allowances Schedule</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv19">
                                <?php if($docUploaded['RENTAL_CAPITAL_ALLOWANCES_SCHEDULE']){ ?>
                                    <a id="" data-type="RENTAL_CAPITAL_ALLOWANCES_SCHEDULE" data-count="<?=$docUploaded['RENTAL_CAPITAL_ALLOWANCES_SCHEDULE']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-0 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Sole Trader Fixed Asset Schedule</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv22">
                                <?php if($docUploaded['SOLE_TRADER_FIXED_ASSET_SCHEDULE']){ ?>
                                    <a id="" data-type="SOLE_TRADER_FIXED_ASSET_SCHEDULE" data-count="<?=$docUploaded['SOLE_TRADER_FIXED_ASSET_SCHEDULE']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <?php /* 
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Working Paper Documents</label>
                            </div>
                            <div class="col-lg-3">
                                <!-- <span class="label label-lg font-weight-bolder label-rounded label-success label-inline">Download</span> -->
                                <a id="" data-type="SEARCH_FOR_LESSREPORT" data-count="<?=$docUploaded['SEARCH_FOR_LESSREPORT']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                            </div>
                        </div> 
                    </div>
                </div> */ ?>
                <div class="row mb-6 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Reviewer Notes</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv9">
                                <?php if($docUploaded['REVIEWER_NOTES']){ ?>
                                    <a id="" data-type="REVIEWER_NOTES" data-count="<?=$docUploaded['REVIEWER_NOTES']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <h4 id = "OffCanvasTitle" class="font-weight-bold m-0 border-bottom">Post-Filing Documents:</h4>
				<div class="row mb-0 mt-6">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Revenue Acknowledgement </label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv10">
                            	<?php if($docUploaded['REVENUE_ACKNOWLEDGEMENT']){ ?>
                                    <a id="" data-type="REVENUE_ACKNOWLEDGEMENT" data-count="<?=$docUploaded['REVENUE_ACKNOWLEDGEMENT']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="row mb-0 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Statement of Net Liabilities</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv11">
                            	<?php if($docUploaded['NET_LIABILITY_STATEMENT']){ ?>
                                    <a id="" data-type="NET_LIABILITY_STATEMENT" data-count="<?=$docUploaded['NET_LIABILITY_STATEMENT']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>

                <div class="row mb-0 mt-0">
                    <div class="col-12">
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-9">  
                                <label >Revenue Assessment</label>
                            </div>
                            <div class="col-lg-3">
                                <div class="ButtonDiv12">
                            	<?php if($docUploaded['REVENUE_ASSESSMENT']){ ?>
                                    <a id="" data-type="REVENUE_ASSESSMENT" data-count="<?=$docUploaded['REVENUE_ASSESSMENT']?>" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline downloadDocPanel">Download</a>
                                <?php }else{ echo "-"; } ?>
                            </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <br><br>
                <h6 id = "OffCanvasTitle" class="font-weight-bold m-0 border-bottom">Other Document</h6>
                <div class="row mb-0 mt-0">
                    <div class="col-12">
                        <br>
                        <div class="form-group row no-gutters">                                
                            <div class="col-lg-8 otherDoc">  
                                <?=generateFormInput('OtherDocType', '', 'Document Type','text', 'form-control')?>
                            </div>
                            <div class="col-lg-1">
                            </div>  
                            <div class="col-lg-3">
                                <div class="ButtonDiv13">                                
                                    <a id="" href="javascript:;" class="label label-lg font-weight-bolder label-rounded label-primary label-inline UploadDocPanel">Upload</a>                   
                                </div>
                                
                            </div>
                        </div> 
                        <div class="form-group row no-gutters">
                            <table class="table table-hover clsRecordTable" id="otherDocumentTable">
                                                        <thead>
                                                            <tr>
                                                                <th class="bold">Date</th>
                                                                <th class="bold">Type</th>
                                                                <th></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="otherDocumentTableBody"></tbody>
                                                    </table>
                        </div>
                    </div>
                </div>
                
			<div class="card-footer">
				<!-- <button type="button"  class="btn btn-secondary clsBtnCloseForm"><?=lang('General.button.cancel')?></button> -->
			</div>
		</form>
		<!--end::Form-->
	</div>
	<!--end::Content-->
</div>

