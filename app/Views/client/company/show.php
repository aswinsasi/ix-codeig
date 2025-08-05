<?php

$CompanyVatBasisAttribute = [
	'id'        => 'CompanyVatBasis',
	'class'     => 'form-control select2drop clsSelectReadonly',
];
$CompanyVatFrequencyAttribute = [
	'id'        => 'CompanyVatFrequency',
	'class'     => 'form-control select2drop clsSelectReadonly',
];
$CompanyVatRegistrationTypeAttribute = [
	'id'        => 'CompanyVatRegistrationType',
	'class'     => 'form-control select2drop clsSelectReadonly',
];
?>
<div class="d-flex flex-column-fluid">
	<!--begin::Container-->
	<div class="container-fluid">
		
		<div class="card card-custom gutter-b card-fit company-page">
			<div class="card-header mb-n5">
				<div class="card-title">
					<h3 class="card-label">
						Your Company information
					</h3>
				</div>
				<div class="card-toolbar">
					<a href="#" class="btn btn-icon btn-hover-light-primary mr-1 clsChangeView active" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Tabbed View" data-view="divNavView">
						<i class="fas fa-table icon-xl"></i>
					</a>
					<a href="#" class="btn btn-icon btn-hover-light-primary mr-1 clsChangeView " data-card-tool="reload" data-toggle="tooltip" data-placement="top" title="Accordion View" data-view="divAccordionView">
						<i class="fas fa-list icon-xl"></i>
					</a>
					
				</div>
			</div>
			<div class="card-body mt-0 pt-0">
				Here you will find details about your company, directors, shareholders & employees. Please use the request form if you need any of these details updated.
			</div>
		</div>


		<div class ="card card-custom clsLayout" id ="divNavView">
			<div class="card-body">
				<ul class="nav nav-tabs justify-content-end" role="tablist">
					<li class="nav-item" role="presentation">
						<a class="nav-link active" id="company-tab" data-toggle="tab" href="#tabCompany" role="tab" aria-controls="company" aria-selected="true">Company</a>
					</li>
					<li class="nav-item" role="presentation">
						<a class="nav-link" id="directors-tab" data-toggle="tab" href="#tabDirectors" role="tab" aria-controls="directors" aria-selected="false">Directors</a>
					</li>
					<li class="nav-item" role="presentation">
						<a class="nav-link" id="members-tab" data-toggle="tab" href="#tabMembers" role="tab" aria-controls="members" aria-selected="false">Shareholders</a>
					</li>
					<li class="nav-item" role="presentation">
						<a class="nav-link" id="employees-tab" data-toggle="tab" href="#tabEmployees" role="tab" aria-controls="employees" aria-selected="false">Employees</a>
					</li>
				</ul>
				<div class="tab-content mt-5" id="tabContent">
					<div class="tab-pane pt-3 active" id="tabCompany" role="tabpanel" aria-labelledby="company-tab" data-content="company">
						<div class="row mt-n3">
							<div class="col-12">
								<div class="card card-custom bg-light-warning">
									<div class="card-header border-0">
										<div class="card-title">
											<span class="card-icon">
												<i class="flaticon2-chat-1 text-primary"></i>
											</span>
											<span class="font-size-lg">
												<?=lang('UI.company.label.txtedit')?>  
												<?php $supportCategories = implode(",",SUPPORT_COMPANY_CATEGORIES); ?>
												<a class="btn font-weight-bolder text-uppercase btn-primary btn-sm ml-5 clsSupportEmailButton" id="clsSupportEmailButton1" data-category-list="<?=$supportCategories?>">
													<?=lang('UI.company.label.supportemail')?>  
												</a>
											</span>
										</div>
									</div>
									
								</div>
							</div>
						</div>
						<!--begin::Form-->
						<form class="form" id="kt_form">
							<fieldset disabled="disabled">
								<div class="card-body">
									<div class="form-group row">
										<div class="col-lg-4">
											<label><?=lang('AdminUI.company.forms.cname.label')?></label>
											<?=generateFormInput('CompanyName', $company->CompanyName??'', lang('AdminUI.company.forms.cname.placeholder'))?>
										</div>
										<div class="col-lg-4">
											<label><?=lang('AdminUI.company.forms.incdate.label')?></label>
											<?=generateFormInput('CompanyIncorporationDate', $company->CompanyIncorporationDate??'', lang('AdminUI.company.forms.incdate.placeholder'))?>
										</div>
										<div class="col-lg-4">
											<label><?=lang('AdminUI.company.forms.yedate.label')?></label> 
											<?php
											$companyYearEndDay = $company->CompanyYearEndDay;
											if(!empty($companyYearEndDay))
											{
												$companyYearEndDay .=nth($company->CompanyYearEndDay);
											}
											$companyYearEndMonth = $company->CompanyYearEndMonth ? MONTH_NAMES[$company->CompanyYearEndMonth] : '' ;

											$companyYearEnd = trim( $companyYearEndDay . ' ' . $companyYearEndMonth);
											?>
											<?=generateFormInput('CompanyYearEndDate',  $companyYearEnd, lang('AdminUI.company.forms.yedate.placeholder'))?>

										</div>
									</div>
									<div class="form-group row">
										
										<div class="col-lg-4">
											<label><?=lang('AdminUI.company.forms.telephone.label')?></label>
											<div class="input-group input-group-solid">
												<div class="input-group-prepend">
													<span class="input-group-text">
														<i class="la la-phone"></i>
													</span>
												</div>
												<?=generateFormInput('CompanyTelephone', $company->CompanyPhone??'', lang('AdminUI.company.forms.telephone.placeholder'))?>
											</div>  
										</div>
										<div class="col-lg-4">
											<label><?=lang('AdminUI.company.forms.contactemail.label')?></label>
											<div class="input-group input-group-solid">
												<div class="input-group-prepend">
													<span class="input-group-text">
														<i class="la la-at"></i>
													</span>
												</div>
												<?=generateFormInput('CompanyEmail', $company->CompanyEmail??'', lang('AdminUI.company.forms.contactemail.placeholder'))?>
											</div>
										</div>
										<div class="col-lg-4">
											<label><?=lang('AdminUI.company.forms.regoffice.label')?></label>
											<?=generateFormInput('CompanyRegisteredOfficeAddress', $company->CompanyRegisteredOfficeAddress??'', lang('AdminUI.company.forms.regoffice.placeholder'))?>
										</div>
									</div>

									<div class="form-group row">
										<div class="col-lg-4">
											<label><?=lang('AdminUI.company.forms.busaddress.label')?></label>
											<?=generateFormInput('CompanyBusinesAddress', $company->CompanyBusinessAddress??'', lang('AdminUI.company.forms.busaddress.placeholder'))?>
										</div>
										<div class="col-lg-4">
											<label><?=lang('AdminUI.company.forms.csecretary.label')?></label>
											<?=generateFormInput('CompanySecretary', $company->CompanySecretary??'', lang('AdminUI.company.forms.csecretary.placeholder'))?>
										</div>
										<div class="col-lg-4">
											<label><?=lang('AdminUI.company.forms.vatno.label')?></label>
											<?=generateFormInput('CompanyVatNumber', $company->CompanyVatNumber??'', lang('AdminUI.company.forms.vatno.placeholder'))?>
										</div>
									</div>

									<div class="form-group row">
										<div class="col-lg-4">
											<label><?=lang('AdminUI.company.forms.vatbasis.label')?></label>
											<?=generateFormInput('CompanyVatBasis', $company->CompanyVatBasis??'', lang('AdminUI.company.forms.vatbasis.label'))?>
										</div>
										<div class="col-lg-4">
											<label><?=lang('AdminUI.company.forms.vatfreq.label')?></label>
											<?php /* <?=form_dropdown('CompanyVatFrequency', VAT_FREQUENCY_OPTION, $company->CompanyVatFrequency??'', $CompanyVatFrequencyAttribute) ?> */ ?>
											<?=generateFormInput('CompanyVatFrequency', $company->CompanyVatFrequency??'', lang('AdminUI.company.forms.vatfreq.label'))?>
										</div>
										<div class="col-lg-4">
											<label><?=lang('AdminUI.company.forms.vatregtyp.label')?></label>
											<?=generateFormInput('CompanyVatRegistrationType', $company->CompanyVatRegistrationType??'', lang('AdminUI.company.forms.vatregtyp.label'))?>
											<?php /*<?=form_dropdown('CompanyVatRegistrationType', VAT_REG_OPTION, $company->CompanyVatRegistrationType??'', $CompanyVatRegistrationTypeAttribute) ?>  */ ?>
										</div>
									</div>
									<?php /*
									<div class="form-group row">
										<div class="col-lg-4">
											<label><?=lang('Portfolio Manager')?></label>
											<?=generateFormInput('PlcSeniorManager', $company->PlcSeniorManager??'', lang(''))?>
										</div>
										<div class="col-lg-4">
											<label><?=lang('Portfolio Manager 2')?></label>
											<?=generateFormInput('PlcJuniorManager', $company->PlcJuniorManager??'', lang(''))?>
										</div>
										<div class="col-lg-4">
										</div>
									</div>
									*/ ?>
								</div>
							</fieldset>
						</form>
						<!--end::Form-->
					</div>
					<div class="tab-pane pt-3" id="tabDirectors" role="tabpanel" aria-labelledby="directors-tab" data-content="directors">
						
						<div class="row mt-n3">
							<div class="col-12">
								<div class="card card-custom bg-light-warning">
									<div class="card-header border-0">
										<div class="card-title">
											<span class="card-icon">
												<i class="flaticon2-chat-1 text-primary"></i>
											</span>
											<span class="font-size-lg">
												<?=lang('UI.company.label.txtedit')?>  
												<?php $supportCategories = implode(",",SUPPORT_COMPANY_CATEGORIES); ?>
												<a class="btn font-weight-bolder text-uppercase btn-primary btn-sm ml-5 clsSupportEmailButton" id="clsSupportEmailButton2" data-category-list="<?=$supportCategories?>">
													<?=lang('UI.company.label.supportemail')?>  
												</a>
											</span>
										</div>
									</div>
									
								</div>
							</div>
						</div>

						<div class="row mb-6 mt-0">
							<div class="col-12">
								<!--begin: Datatable-->
								<div class="datatable datatable-bordered datatable-head-custom" id="datatableDirectors"></div>
								<!--end: Datatable-->
							</div>
						</div>
					</div>
					<div class="tab-pane pt-3" id="tabMembers" role="tabpanel" aria-labelledby="members-tab" data-content="members">
						<div class="row mt-n3">
							<div class="col-12">
								<div class="card card-custom bg-light-warning">
									<div class="card-header border-0">
										<div class="card-title">
											<span class="card-icon">
												<i class="flaticon2-chat-1 text-primary"></i>
											</span>
											<span class="font-size-lg">
												<?=lang('UI.company.label.txtedit')?>  
												<?php $supportCategories = implode(",",SUPPORT_COMPANY_CATEGORIES); ?>
												<a class="btn font-weight-bolder text-uppercase btn-primary btn-sm ml-5 clsSupportEmailButton" id="clsSupportEmailButton3" data-category-list="<?=$supportCategories?>">
													<?=lang('UI.company.label.supportemail')?>  
												</a>
											</span>
										</div>
									</div>
									
								</div>
							</div>
						</div>
						<div class="row mb-6 mt-0">
							<div class="col-12">
								<div class="datatable datatable-bordered datatable-head-custom" id="datatableShareHolders"></div>              
							</div>
						</div>
					</div>
					<div class="tab-pane pt-3" id="tabEmployees" role="tabpanel" aria-labelledby="employees-tab" data-content="employees">
						<div class="row mt-n3">
							<div class="col-12">
								<div class="card card-custom bg-light-warning">
									<div class="card-header border-0">
										<div class="card-title">
											<span class="card-icon">
												<i class="flaticon2-chat-1 text-primary"></i>
											</span>
											<span class="font-size-lg">
												<?=lang('UI.company.label.txtedit')?>  
												<?php $supportCategories = implode(",",SUPPORT_COMPANY_CATEGORIES); ?>
												<a class="btn font-weight-bolder text-uppercase btn-primary btn-sm ml-5 clsSupportEmailButton" id="clsSupportEmailButton4" data-category-list="<?=$supportCategories?>">
													<?=lang('UI.company.label.supportemail')?>  
												</a>
											</span>
										</div>
									</div>
									
								</div>
							</div>
						</div>
						<div class="row mb-6 mt-0">
							<div class="col-12">
								<div class="datatable datatable-bordered datatable-head-custom" id="datatableEmployees"></div>
							</div>
						</div>
					</div>
				</div>
				
			</div>
		</div>
		<div class="gutter-b"></div>
		<div id="divAccordionView" class="clsLayout" style="display:none;">
			<div class="card card-custom card-collapsed " id="cardCompany">
				<div class="card-header clsCard">
					<div class="card-title">
						<h3 class="card-label">Company 
					</h3>                  
				</div>
				<div class="card-toolbar">
						<!-- <div class="btn-group">
							<button type="button" class="btn btn-primary font-weight-bolder">
							<i class="ki ki-check icon-sm"></i>Save</button>                        
						</div> -->
						<a href="#" class="btn btn-icon btn-sm btn-circle  accordian-arrow mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
							<i class="ki ki-arrow-up icon-nm"></i>
						</a>
					</div>
				</div>
				<div class="card-body" data-content="company">
					
				</div>
			</div>
			<!--end::Card-->
			
			<!--begin::Card Directors-->
			<div class="card card-custom card-collapsed mt-6" id="cardDirectors" >
				<div class="card-header  clsCard">
					<div class="card-title">
						<h3 class="card-label"> 
							Directors 
						</h3>
					</div>
					<div class="card-toolbar">
					<?php /*<a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-3 clsBtnOpenForm" data-employee-type="Director" data-toggle="tooltip" title="Add Director">
							<i class="ki ki-plus icon-nm"></i>
							</a>*/?>
							<a href="#" class="btn btn-icon btn-sm btn-circle  accordian-arrow mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
								<i class="ki ki-arrow-up icon-nm"></i>
							</a>
						</div>
					</div>
					<div class="card-body pt-5" data-content="directors">

					</div>
				</div>
				<!--end::Card Directors-->

				<!--begin::Card ShareHolders-->
				<div class="card card-custom card-collapsed mt-6" id="cardShareHolders" >
					<div class="card-header  clsCard">
						<div class="card-title">
							<h3 class="card-label"> 
								Shareholders 
							</h3>
						</div>
						<div class="card-toolbar">
					<?php /*<a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-2 clsBtnOpenForm" data-employee-type="ShareHolder" data-toggle="tooltip" title="Add Member">
							<i class="ki ki-plus icon-nm"></i>
							</a>*/?>
							<a href="#" class="btn btn-icon btn-sm btn-circle  accordian-arrow mr-1"  data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
								<i class="ki ki-arrow-up icon-nm"></i>
							</a>
						</div>
					</div>
					<div class="card-body pt-5" data-content="members">

					</div>
				</div>
				<!--end::Card ShareHolders-->

				<!--begin::Card Employees-->
				<div class="card card-custom card-collapsed mt-6" id="cardEmployees" >
					<div class="card-header  clsCard">
						<div class="card-title">
							<h3 class="card-label"> 
								Employees 
							</h3>
						</div>
						<div class="card-toolbar">
						<?php /*<a href="#" class="btn btn-icon btn-circle btn-light-primary btn-sm  mr-2 clsBtnOpenForm" data-employee-type="Employee" data-toggle="tooltip" title="Add Director">
							<i class="ki ki-plus icon-nm"></i>
							</a>*/?>
							<a href="#" class="btn btn-icon btn-sm btn-circle  accordian-arrow mr-1" data-card-tool="toggle" data-toggle="tooltip" data-placement="top" title="Toggle Card">
								<i class="ki ki-arrow-up icon-nm"></i>
							</a>
						</div>
					</div>
					<div class="card-body pt-5" data-content="employees">

					</div>
				</div>
				<!--end::Card Employees-->
			</div>

		

		<div class="requestEdit mt-15" style="display:none;">
			<h2 class="pt-10">
				Please contact us to update your company details
				
			</h2>
			<?php $supportCategories = implode(",",SUPPORT_COMPANY_CATEGORIES); ?>
			<a class="btn font-weight-bolder text-uppercase btn-success btn-sm p-5 pl-10 pr-10 mt-10 mb-10 clsSupportEmailButton" id="clsSupportEmailButton5" data-category-list="<?=$supportCategories?>">
				<?=lang('UI.company.label.supportemail')?>  
			</a>
			
		</div>
		</div>
	</div>
	<?= view("layout/partials/_extras/offcanvas/form-employee.php") ?>
	<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
	<script src="<?=base_url('custom/js/pages/companyDetail.js') ?>"></script>