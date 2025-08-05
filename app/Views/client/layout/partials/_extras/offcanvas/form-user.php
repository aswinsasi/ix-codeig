<div id="kt_create_user_form" class="offcanvas offcanvas-right p-3">
	<!--begin::Header-->
	<div class="offcanvas-header d-flex align-items-center justify-content-between pb-10 p-7">
		<h3 id="formUserTitle" class="font-weight-bold m-0"><?=lang('UI.user.label.createuser')?>
		</h3>
		<a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary clsBtnCloseUserForm"  >
			<i class="ki ki-close icon-xs text-muted"></i>
		</a>
	</div>
	<!--end::Header-->

	<!--begin::Content-->
	<div class="offcanvas-content pr-2"> 
		<!--begin::Form-->
		<form class="form" id="formCreateUser" name="formCreateUser">
			<fieldset>
				<div class="card-body">
					<div class="form-group ">
						<label><?=lang('AdminUI.user.forms.fname.label')?></label>
						<?=generateFormInput('UserFirstName', '', lang('AdminUI.user.forms.fname.placeholder'))?>
					</div>
					<div class="form-group ">
						<label><?=lang('AdminUI.user.forms.lname.label')?></label>
						<?=generateFormInput('UserLastName', '', lang('AdminUI.user.forms.lname.placeholder'))?>
					</div>
					<div class="form-group ">
						<label><?=lang('AdminUI.user.forms.email.label')?></label>
						<?=generateFormInput('UserEmail', '', lang('AdminUI.user.forms.email.placeholder'))?>
					</div>
					<div class="form-group ">
						
					</div>
					 
					
				</div>
			</fieldset>
			<div class="card-footer">
				<button type="button" id="btnSaveUserRecord" class="btn btn-primary mr-2" data-id="" ><?=lang('General.button.create')?></button>
				
				<button type="button"  class="btn btn-secondary clsBtnCloseUserForm"><?=lang('General.button.cancel')?></button>
			</div>
		</form>
		<!--end::Form-->
	</div>
	<!--end::Content-->
</div>