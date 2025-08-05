
<div id="kt_changepassword_form" class="offcanvas offcanvas-right p-3">
	<!--begin::Header-->
	<div class="offcanvas-header d-flex align-items-center justify-content-between pb-10 p-7">
		<h3 class="font-weight-bold m-0"><?=lang('UI.user.label.changePassword')?>
		</h3>
		<a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary clsBtnCloseForm" >
			<i class="ki ki-close icon-xs text-muted"></i>
		</a>
	</div>
	<!--end::Header-->

	<!--begin::Content-->
	<div class="offcanvas-content pr-2"> 
		
		<!--begin::Form-->
		<form action="" name="changePassword" id="changePassword" method="post" >
			 	<div class="card-body">	
			<div class="form-group">
				 <label><?=lang('AdminUI.company.forms.currentpassword.label')?></label>
				 <?=generateFormInput('Currentpassword','' , 'current password', 'password', 'changepswdfields form-control Currentpassword','Currentpassword','')?>
				 
			</div>
			<div class="form-group" id="password-strength">
				 <label><?=lang('AdminUI.company.forms.newpassword.label')?></label>
				  <?=generateFormInput('Newpassword','' , 'new password', 'password', 'changepswdfields form-control Newpassword','Newpassword','')?>
				  <span id="strength_message"></span>
				 
			</div>
			<div class="form-group">	
				 <label><?=lang('AdminUI.company.forms.confirmpassword.label')?></label>
				 <?=generateFormInput('Confirmpassword','' , 'confirm password', 'password', 'changepswdfields form-control Confirmpassword','Confirmpassword')?>
				 
			</div>
		       <div class="text-right">
            <button type="button" id="btnchangepswd" class="btn btn-secondary btn-hover-primary border-2 font-weight-bolder px-10 py-3  btn-round "><?=lang('General.button.update')?></button>
                    
                </div> 
            </div>
		</form>
		<!--end::Form-->
	</div>
	<!--end::Content-->
</div>
