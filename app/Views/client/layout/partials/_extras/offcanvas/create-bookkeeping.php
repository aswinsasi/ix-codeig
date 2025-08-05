<?php	
    $BookKeepingMonthAttribute = [
        'id'    => 'BookKeepingMonth',
        'class' => 'form-control  select2drop clsSelectBasic',
        'onchange' => 'bookKeepingmonthvalidation()',
	];
	$currentMonth = date("m");

	$BookKeepingYearAttribute = [
        'id'    => 'BookKeepingYear',
        'class' => 'form-control  select2drop clsSelectBasic',
	];
	$BookKeepingYearOptions = [];
	$currentYear = date("Y");
	for($i = $currentYear-5; $i<= $currentYear ; $i++){
		$BookKeepingYearOptions[$i] = $i;
	}
?>
<div id="kt_create_form" class="offcanvas offcanvas-right p-3">
	<!--begin::Header-->
	<div class="offcanvas-header d-flex align-items-center justify-content-between pb-10 p-7">
		<h3 class="font-weight-bold m-0"><?=lang('UI.bookkeeping.label.createBookKeeping')?>
		</h3>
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
			<h2 class="text-success">Step 1 <span class="text-muted"> of 2 </span> </h2>
				<span class="text-muted">Select a bookkeeping date. You can only create a new date entry.</span><br><br>
				<span class="text-muted"><b>Step 2</b>, you will upload all your bookkeeping documents.</span>
				<div class="gutter-b"></div>
				<?php 

					$uri                	 =   service('uri');
        			$seg1               	 =   $uri->getSegment(1);

					if($seg1 == 'admin'){ 
				?>
				<div class="form-group">
					<label for="PayrunCompanyId_FK"><?=lang('UI.bookkeeping.forms.company.label')?></label>
					<select class="form-control select2drop clsRemoteData" id="BookKeepingCompanyId_FK" name="BookKeepingCompanyId_FK" data-list = "company">
						<option value="">-Select Company-</option>
					</select>
				</div>
				<?php }else{ ?>	
				<?=generateFormInput('BookKeepingCompanyId_FK',session('plc_CompanyId_FK'), '', 'hidden')?>
				<?php } ?>		
				<div class="form-group">
					<label for="BookKeepingMonth"><?=lang('UI.bookkeeping.label.selectPeriod')?></label>
					<?=form_dropdown('BookKeepingMonth', MONTH_NAMES, sprintf('%s',$currentMonth-0), $BookKeepingMonthAttribute) ?>
				</div>
				
				<div class="form-group">
					<?=form_dropdown('BookKeepingYear', $BookKeepingYearOptions, $currentYear, $BookKeepingYearAttribute) ?>
				</div>				
				<?=generateFormInput('BookKeepingStatus',DEFAULT_WORK_STATUS, '', 'hidden')?>
			</div>
			<div class="card-footer">
				<div class="row">
					<div class="col text-left">
						<button type="button"  class="btn btn-outline-secondary border-2 font-weight-bolder px-10 py-3  btn-round clsBtnCloseForm"><?=lang('General.button.cancel')?></button>
					</div>
					<div class="col text-right">
						<button type="button" id="btnCreateRecord" class="btn btn-primary border-2 font-weight-bolder px-6 py-3  btn-round "><?=lang('General.button.next-step')?></button>
					</div>
				</div>
			</div>
		</form>
		<!--end::Form-->
	</div>
	<!--end::Content-->
</div>

