
<div id="create_benefitinKind" class="offcanvas offcanvas-right p-3">
	<!--begin::Header-->
	<div class="offcanvas-header d-flex align-items-center justify-content-between pb-0 px-7 pt-7">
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
		<form action="<?=base_url('bikAdd');?>" name="bikCreateRecord" id="bikCreateRecord" method="post">
			<div class="card-body">
			<h2 class="text-success">Step 1 <span class="text-muted"> of 2 </span> </h2>
				<span class="text-muted">Select a benefit in kind type and an Employee.</span><br><br>
				<span class="text-muted"><b>Step 2</b>, you will add all your benefit in kind details.</span>
				<?php 

					$uri                	 =   service('uri');
        			$seg1               	 =   $uri->getSegment(1);

					if($seg1 == 'admin'){ 
				?>
				<div class="form-group pt-7">
					<label for="PayrunCompanyId_FK"><?=lang('UI.bookkeeping.forms.company.label')?></label>
					<select class="form-control select2drop clsRemoteData" id="BookKeepingCompanyId_FK" name="BookKeepingCompanyId_FK" data-list = "company">
						<option value="">-Select Company-</option>
					</select>
				</div>
				<?php }?>
				<div class="gutter-b"></div>
				<div class="form-group">
					<label for="employeeList">Employee</label>
					  <select class="form-control clsDatatableFilter select2drop" id="BikEmployeeId" name="BikEmployeeId">
                            <option value="">-Select an Employee-</option>
                            <?php if(isset($employeeData)){foreach($employeeData as $key => $val) :?>
                            <option value="<?=$val->EmployeeId?>"><?=$val->EmployeeFirstName?>&nbsp;<?=$val->EmployeeLastName?></option>
                            <?php  endforeach; }?>
                        </select>
				</div>	<div class="gutter-b"></div>
				<div class="form-group">
					<label for="benefitkindStatus">Benefit in Kind Type</label>
					 <select class="form-control clsDatatableFilter select2drop" id="BikType" name="BikType">
                        <option value="">-Select a Benefit in Kind Type-</option>
                            <?php foreach(BENEFIT_STATUS as $key => $val) :?>
                        <option value="<?=$key?>"><?=$val?></option>
                            <?php  endforeach; ?>
                        </select>
				</div>							
			</div>
			<div class="card-footer pt-5
			">
				<div class="row">
					<div class="col text-left">
						<button type="button"  class="btn btn-outline-secondary border-2 font-weight-bolder px-10 py-3  btn-round clsBtnCloseForm"><?=lang('General.button.cancel')?></button>
					</div>
					<div class="col text-right">
						<button type="submit" id="" class="btn btn-primary border-2 font-weight-bolder px-6 py-3  btn-round " onclick="return validate();"><?=lang('General.button.next-step')?></button>
					</div>
				</div>
			</div>
		</form>
		<!--end::Form-->
	</div>
	<!--end::Content-->
</div>

