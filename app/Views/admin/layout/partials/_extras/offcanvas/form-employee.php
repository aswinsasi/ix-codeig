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
	
	
?>
<div id="kt_create_form" class="offcanvas offcanvas-right p-3">
	<!--begin::Header-->
	<div class="offcanvas-header d-flex align-items-center justify-content-between pl-7 pt-7 pr-7">
		<h3 id = "OffCanvasTitle" class="font-weight-bold m-0"><?=lang('UI.employee.button.createNew')?></h3>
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
				
				<div class="form-group ">
					<label><?=lang('UI.employee.forms.firstName.label')?> <span class="text-danger">*</span></label>
					<?=generateFormInput('EmployeeFirstName', '', lang('UI.employee.forms.firstName.placeholder'))?>
				</div>

				<div class="form-group ">
					<label><?=lang('UI.employee.forms.lastName.label')?> <span class="text-danger">*</span></label>
					<?=generateFormInput('EmployeeLastName', '', lang('UI.employee.forms.lastName.placeholder'))?>
				</div>

				<div class="form-group ">
					<label><?=lang('UI.employee.forms.nationality.label')?></label>
					<?=generateFormInput('EmployeeNationality', '', lang('UI.employee.forms.nationality.placeholder'))?>
				</div>

				<div class="form-group ">
					<label><?=lang('UI.employee.forms.address1.label')?></label>
					<?=generateFormInput('EmployeeAddress1', '', lang('UI.employee.forms.address1.placeholder'))?>
				</div>
				<div class="form-group ">
					<label><?=lang('UI.employee.forms.address2.label')?></label>
					<?=generateFormInput('EmployeeAddress2', '', lang('UI.employee.forms.address2.placeholder'))?>
				</div>
				<div class="form-group ">
					<label><?=lang('UI.employee.forms.city.label')?></label>
					<?=generateFormInput('EmployeeCityName', '', lang('UI.employee.forms.city.placeholder'))?>
				</div>
				<div class="form-group">
					<label><?=lang('UI.employee.forms.email.label')?></label>
					<?=generateFormInput('EmployeeEmail', '', lang('UI.employee.forms.email.placeholder'))?>
				</div>

				<div class="form-group clsEmployee">
					<label><?=lang('UI.employee.forms.pps.label')?></label>
					<?=generateFormInput('EmployeePPS', '', lang('UI.employee.forms.pps.placeholder'))?>
				</div>
				
				<div class="form-group">
					<label ><?=lang('UI.employee.forms.IsDirector.label')?></label>
					<?=form_dropdown('EmployeeIsDirector', YES_NO, ['0'], $EmployeeIsDirectorAttribute) ?>
				</div>
				
				<div class="form-group clsDirector">
					<label><?=lang('UI.employee.forms.date-appointed.label')?></label>
					<?=generateFormInput('EmployeeDirectorAppointedDate', '', lang('UI.employee.forms.date-appointed.placeholder'),'','form-control clsDateBasic') ?>
				</div>
				<div class="form-group clsDirector">
					<label><?=lang('UI.employee.forms.date-resigned.label')?></label>
					<?=generateFormInput('EmployeeDirectorResignedDate', '', lang('UI.employee.forms.date-resigned.placeholder'),'','form-control clsDateBasic') ?>
				</div>
				<div class="form-group ">
					<label><?=lang('UI.employee.forms.isShareHolder.label')?></label>
					<?=form_dropdown('EmployeeIsShareHolder', YES_NO, ['0'], $EmployeeIsShareHolderAttribute) ?>
				</div>
				<div class="form-group clsShareHolder">
					<label><?=lang('UI.employee.forms.Number-of-shares.label')?></label>
					<?=generateFormInput('EmployeeShares', '', lang('UI.employee.forms.Number-of-shares.placeholder'))?>
				</div>
				<div class="form-group clsShareHolder">
					<label><?=lang('UI.employee.forms.Share-Percent.label')?></label>
					<?=generateFormInput('EmployeeSharePercent', '', lang('UI.employee.forms.Share-Percent.placeholder'))?>
				</div>
				<div class="form-group clsShareHolder">
					<label><?=lang('UI.employee.forms.date-shares-allocated.label')?></label>
					<?=generateFormInput('EmployeeSharesAllocatedDate', '', lang('UI.employee.forms.date-shares-allocated.placeholder'),'','form-control clsDateBasic') ?>
				</div>
				<div class="form-group clsShareHolder">
					<label><?=lang('UI.employee.forms.date-shares-removed.label')?></label>
					<?=generateFormInput('EmployeeSharesRemovedDate', '', lang('UI.employee.forms.date-shares-removed.placeholder'),'','form-control clsDateBasic') ?>
				</div>

				<div class="form-group ">
					<label><?=lang('UI.employee.forms.isEmployee.label')?></label>
					<?=form_dropdown('EmployeeIsEmployee', YES_NO, ['1'], $EmployeeIsEmployeeAttribute) ?>
				</div>
				<div class="form-group clsEmployee">
					<label><?=lang('UI.employee.forms.start-date.label')?></label>
					<?=generateFormInput('EmployeeStartDate', '', lang('UI.employee.forms.start-date.placeholder'),'','form-control clsDateBasic') ?>
				</div>
				<div class="form-group clsEmployee">
					<label><?=lang('UI.employee.forms.finish-date.label')?></label>
					<?=generateFormInput('EmployeeFinishDate', '', lang('UI.employee.forms.finish-date.placeholder'),'','form-control clsDateBasic') ?>
				</div>
				<?=generateFormInput('EmployeeCompanyId_FK',$company->CompanyId??'', '', 'hidden')?>				
			</div>
			<div class="card-footer">
				<button type="button" id="btnSaveRecord" class="btn btn-primary mr-2" data-employee-id="" data-employee-type=""><?=lang('General.button.create')?></button>
				
				<button type="button"  class="btn btn-secondary clsBtnCloseForm"><?=lang('General.button.cancel')?></button>
			</div>
		</form>
		<!--end::Form-->
	</div>
	<!--end::Content-->
</div>

