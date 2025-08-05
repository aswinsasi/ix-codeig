<?php
		$session 		=	session();
		$getName		=	$session->get('plc_userDisplayName');	
		$userImageUrl	=	$session->get('plc_ImageUrl');
		$getEmail		=	$session->get('plc_userEmail');
?>
<!-- begin::User Panel-->
<div id="kt_quick_user" class="offcanvas offcanvas-right p-10">
	<!--begin::Header-->
	<div class="offcanvas-header d-flex align-items-center justify-content-between pb-5">
		<h4 class="font-weight-bold m-0 font-fenero-navyblue">User Profile
			<!-- <small class="text-muted font-size-sm ml-2">12 messages</small> -->
		</h4>
		<a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary" id="kt_quick_user_close"> 
			<i class="ki ki-close icon-xs text-muted"></i>
		</a>
	</div>
	<!--end::Header-->

	<!--begin::Content-->
	<div class="offcanvas-content pr-5 mr-n5">
		<!--begin::Header-->
		<div class="user logo-center">
			<div class="user-picture logo-center" style="background-image:url('<?= $userImageUrl ?>')">
				<input type="file" id="upload" hidden/>
				<label for="upload" class="edit-image"><i class="flaticon-edit"></i></label>
				
			</div>
			
		</div>
		<div class="font-fenero-green user-name center">
			<?= $getName ?>
		</div>
		<div class="navi mt-6">
			<div class="user-email row no-gutters">
				<span class="bold text-muted col-md-3">Username:</span>
				<span class="navi-text text-muted text-hover-primary col-md-5" title="<?= $getEmail ?>"><?= $getEmail ?></span>
				<span class="col-md-4"><a class="float-R font-fenero-blue" id="emailchangerequest" >Request Change</a></span>
				
			</div>
			<div class="user-password row no-gutters">
				<span class="bold text-muted col-md-3">Password:</span>
				<span class="navi-text text-muted col-md-5 text-hover-primary">*********</span>
				<span class="col-md-4"><a class="float-R font-fenero-blue"  id="changePassword" href="">Change Password</a></span>
			</div>
			
			<!-- change password button added -->
			<!-- <a  id="changePassword" class="btn btn-sm btn-light-primary font-weight-bolder py-2 px-5">Change Password</a> -->
			<!--  <div class="clearfix">&nbsp;</div>
				<a href="javascript:;" id="btnSignOut" class="btn btn-sm btn-light-primary font-weight-bolder py-2 px-5">Sign Out</a>
				 -->
		</div>
		
				
		

		<!--end::Header-->

		<!--begin::Separator-->
		<!-- <div class="separator separator-dashed mt-8 mb-5"></div> -->

		<!--end::Separator-->
	<?php /*
		<!--begin::Nav-->
		<div class="navi navi-spacer-x-0 p-0">

			<!--begin::Item-->
			<a href="custom/apps/user/profile-1/personal-information.html" class="navi-item">
				<div class="navi-link">
					<div class="symbol symbol-40 bg-light mr-3">
						<div class="symbol-label">
							<span class="svg-icon svg-icon-md svg-icon-success">

								<!--begin::Svg Icon | path:assets/media/svg/icons/General/Notification2.svg-->
								<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
									<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
										<rect x="0" y="0" width="24" height="24" />
										<path d="M13.2070325,4 C13.0721672,4.47683179 13,4.97998812 13,5.5 C13,8.53756612 15.4624339,11 18.5,11 C19.0200119,11 19.5231682,10.9278328 20,10.7929675 L20,17 C20,18.6568542 18.6568542,20 17,20 L7,20 C5.34314575,20 4,18.6568542 4,17 L4,7 C4,5.34314575 5.34314575,4 7,4 L13.2070325,4 Z" fill="#000000" />
										<circle fill="#000000" opacity="0.3" cx="18.5" cy="5.5" r="2.5" />
									</g>
								</svg>

								<!--end::Svg Icon-->
							</span>
						</div>
					</div>
					<div class="navi-text">
						<div class="font-weight-bold">My Profile</div>
						<div class="text-muted">Account settings
							<span class="label label-light-danger label-inline font-weight-bold">update</span>
						</div>
					</div>
				</div>
			</a>

			<!--end:Item-->

			<!--begin::Item-->
			<a href="custom/apps/user/profile-3.html" class="navi-item">
				<div class="navi-link">
					<div class="symbol symbol-40 bg-light mr-3">
						<div class="symbol-label">
							<span class="svg-icon svg-icon-md svg-icon-warning">

								<!--begin::Svg Icon | path:assets/media/svg/icons/Shopping/Chart-bar1.svg-->
								<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
									<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
										<rect x="0" y="0" width="24" height="24" />
										<rect fill="#000000" opacity="0.3" x="12" y="4" width="3" height="13" rx="1.5" />
										<rect fill="#000000" opacity="0.3" x="7" y="9" width="3" height="8" rx="1.5" />
										<path d="M5,19 L20,19 C20.5522847,19 21,19.4477153 21,20 C21,20.5522847 20.5522847,21 20,21 L4,21 C3.44771525,21 3,20.5522847 3,20 L3,4 C3,3.44771525 3.44771525,3 4,3 C4.55228475,3 5,3.44771525 5,4 L5,19 Z" fill="#000000" fill-rule="nonzero" />
										<rect fill="#000000" opacity="0.3" x="17" y="11" width="3" height="6" rx="1.5" />
									</g>
								</svg>

								<!--end::Svg Icon-->
							</span>
						</div>
					</div>
					<div class="navi-text">
						<div class="font-weight-bold">My Messages</div>
						<div class="text-muted">Inbox and tasks</div>
					</div>
				</div>
			</a>

			<!--end:Item-->

			<!--begin::Item-->
			<a href="custom/apps/user/profile-2.html" class="navi-item">
				<div class="navi-link">
					<div class="symbol symbol-40 bg-light mr-3">
						<div class="symbol-label">
							<span class="svg-icon svg-icon-md svg-icon-danger">

								<!--begin::Svg Icon | path:assets/media/svg/icons/Files/Selected-file.svg-->
								<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
									<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
										<polygon points="0 0 24 0 24 24 0 24" />
										<path d="M4.85714286,1 L11.7364114,1 C12.0910962,1 12.4343066,1.12568431 12.7051108,1.35473959 L17.4686994,5.3839416 C17.8056532,5.66894833 18,6.08787823 18,6.52920201 L18,19.0833333 C18,20.8738751 17.9795521,21 16.1428571,21 L4.85714286,21 C3.02044787,21 3,20.8738751 3,19.0833333 L3,2.91666667 C3,1.12612489 3.02044787,1 4.85714286,1 Z M8,12 C7.44771525,12 7,12.4477153 7,13 C7,13.5522847 7.44771525,14 8,14 L15,14 C15.5522847,14 16,13.5522847 16,13 C16,12.4477153 15.5522847,12 15,12 L8,12 Z M8,16 C7.44771525,16 7,16.4477153 7,17 C7,17.5522847 7.44771525,18 8,18 L11,18 C11.5522847,18 12,17.5522847 12,17 C12,16.4477153 11.5522847,16 11,16 L8,16 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
										<path d="M6.85714286,3 L14.7364114,3 C15.0910962,3 15.4343066,3.12568431 15.7051108,3.35473959 L20.4686994,7.3839416 C20.8056532,7.66894833 21,8.08787823 21,8.52920201 L21,21.0833333 C21,22.8738751 20.9795521,23 19.1428571,23 L6.85714286,23 C5.02044787,23 5,22.8738751 5,21.0833333 L5,4.91666667 C5,3.12612489 5.02044787,3 6.85714286,3 Z M8,12 C7.44771525,12 7,12.4477153 7,13 C7,13.5522847 7.44771525,14 8,14 L15,14 C15.5522847,14 16,13.5522847 16,13 C16,12.4477153 15.5522847,12 15,12 L8,12 Z M8,16 C7.44771525,16 7,16.4477153 7,17 C7,17.5522847 7.44771525,18 8,18 L11,18 C11.5522847,18 12,17.5522847 12,17 C12,16.4477153 11.5522847,16 11,16 L8,16 Z" fill="#000000" fill-rule="nonzero" />
									</g>
								</svg>

								<!--end::Svg Icon-->
							</span>
						</div>
					</div>
					<div class="navi-text">
						<div class="font-weight-bold">My Activities</div>
						<div class="text-muted">Logs and notifications</div>
					</div>
				</div>
			</a>

			<!--end:Item-->

			<!--begin::Item-->
			<a href="custom/apps/userprofile-1/overview.html" class="navi-item">
				<div class="navi-link">
					<div class="symbol symbol-40 bg-light mr-3">
						<div class="symbol-label">
							<span class="svg-icon svg-icon-md svg-icon-primary">

								<!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Mail-opened.svg-->
								<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
									<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
										<rect x="0" y="0" width="24" height="24" />
										<path d="M6,2 L18,2 C18.5522847,2 19,2.44771525 19,3 L19,12 C19,12.5522847 18.5522847,13 18,13 L6,13 C5.44771525,13 5,12.5522847 5,12 L5,3 C5,2.44771525 5.44771525,2 6,2 Z M7.5,5 C7.22385763,5 7,5.22385763 7,5.5 C7,5.77614237 7.22385763,6 7.5,6 L13.5,6 C13.7761424,6 14,5.77614237 14,5.5 C14,5.22385763 13.7761424,5 13.5,5 L7.5,5 Z M7.5,7 C7.22385763,7 7,7.22385763 7,7.5 C7,7.77614237 7.22385763,8 7.5,8 L10.5,8 C10.7761424,8 11,7.77614237 11,7.5 C11,7.22385763 10.7761424,7 10.5,7 L7.5,7 Z" fill="#000000" opacity="0.3" />
										<path d="M3.79274528,6.57253826 L12,12.5 L20.2072547,6.57253826 C20.4311176,6.4108595 20.7436609,6.46126971 20.9053396,6.68513259 C20.9668779,6.77033951 21,6.87277228 21,6.97787787 L21,17 C21,18.1045695 20.1045695,19 19,19 L5,19 C3.8954305,19 3,18.1045695 3,17 L3,6.97787787 C3,6.70173549 3.22385763,6.47787787 3.5,6.47787787 C3.60510559,6.47787787 3.70753836,6.51099993 3.79274528,6.57253826 Z" fill="#000000" />
									</g>
								</svg>

								<!--end::Svg Icon-->
							</span>
						</div>
					</div>
					<div class="navi-text">
						<div class="font-weight-bold">My Tasks</div>
						<div class="text-muted">latest tasks</div>
					</div>
				</div>
			</a>

			<!--end:Item-->
		</div>

		<!--end::Nav-->

		<!--begin::Separator-->
		<div class="separator separator-dashed my-7"></div>

		<!--end::Separator-->

		<!--begin::Notifications-->
		<div>

			<!--begin:Heading-->
			<h5 class="mb-5">Recent Notifications</h5>

			<!--end:Heading-->

			<!--begin::Item-->
			<div class="d-flex align-items-center bg-light-warning rounded p-5 gutter-b">
				<span class="svg-icon svg-icon-warning mr-5">
					<span class="svg-icon svg-icon-lg">

						<!--begin::Svg Icon | path:assets/media/svg/icons/Home/Library.svg-->
						<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
							<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
								<rect x="0" y="0" width="24" height="24" />
								<path d="M5,3 L6,3 C6.55228475,3 7,3.44771525 7,4 L7,20 C7,20.5522847 6.55228475,21 6,21 L5,21 C4.44771525,21 4,20.5522847 4,20 L4,4 C4,3.44771525 4.44771525,3 5,3 Z M10,3 L11,3 C11.5522847,3 12,3.44771525 12,4 L12,20 C12,20.5522847 11.5522847,21 11,21 L10,21 C9.44771525,21 9,20.5522847 9,20 L9,4 C9,3.44771525 9.44771525,3 10,3 Z" fill="#000000" />
								<rect fill="#000000" opacity="0.3" transform="translate(17.825568, 11.945519) rotate(-19.000000) translate(-17.825568, -11.945519)" x="16.3255682" y="2.94551858" width="3" height="18" rx="1" />
							</g>
						</svg>

						<!--end::Svg Icon-->
					</span>
				</span>
				<div class="d-flex flex-column flex-grow-1 mr-2">
					<a href="#" class="font-weight-normal text-dark-75 text-hover-primary font-size-lg mb-1">Send proposal to Bill Gates</a>
					<span class="text-muted font-size-sm">Due in 2 Days</span>
				</div>
				<span class="font-weight-bolder text-warning py-1 font-size-lg">+28%</span>
			</div>
			<!--end::Item-->
		</div>
		<!--end::Notifications-->
		*/ ?>
		<div class="clearfix">&nbsp;</div>
		<div class="signout-area center">
			<a href="javascript:;" id="btnSignOut" class="btn btn-secondary btn-hover-primary btn-round border-1 font-weight-bolder px-12 clsBtnSend">Sign Out</a>
			<p class="text-muted">Don't forget to sign out.</p>
		</div>
	</div>



	<!--end::Content-->
</div>
<!-- change password button added -->

<!-- Modal -->
<div class="modal fade signoutModal" id="signoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header ">
        <h5 class="col-11 modal-title text-center" id="exampleModalLabel">Would you like to log out?</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
         <button type="button" id="signoutModalBtn" class="btn btn-primary  btn-round border-1 font-weight-bolder px-12">Yes, log me out please</button>
        <div style="clear: both;"></div>
        <button type="button" class="btn btn-secondary btn-hover-primary btn-round border-1 font-weight-bolder px-12 cancelBtn" data-dismiss="modal">No, I’m not finished yet </button>
      </div>
      <div class="modal-footer">
        
        
      </div>
    </div>
  </div>
</div>

<?= view("layout/partials/_extras/offcanvas/changePassword.php") ?>
<script src="<?= base_url('custom/js/pages/changePassword.js') ?>"></script>
<?= view("layout/partials/_extras/offcanvas/email-change-request.php") ?>
<script src="<?= base_url('custom/js/pages/emailChangeRequest.js') ?>"></script>
<script src="<?=base_url('custom/js/globals.js') ?>"></script>
<script type="text/javascript">
	     $('.emailchangerequestfield').keyup(function(){
            buttonChange('emailchangerequestfield','clsBtnSend');     
        });
 		$('.changepswdfields').keyup(function(){
            buttonChange('changepswdfields','btnchangepswd');     
        });
	
	$('#btnSignOut').on('click', function() { 
	 	$("#signoutModal").modal({backdrop: 'static', keyboard: false});
	});

	$('#signoutModalBtn').on('click', function() { 
		window.location.href = "<?= base_url('logout') ?>";
	});

	const actualBtn = document.getElementById('upload');
	actualBtn.addEventListener('change', function(){
	  	if(this.files[0].name == ""){
			toastr.error("No image selected",'Error');
			return false;
		}
		var file_data = $('#upload').prop('files')[0];
		//console.log(file_data);
		var form_data = new FormData();  
		form_data.append('profilePicture', file_data);
		$.ajax({
			url: '<?php echo base_url(); ?>/user/changeProfilePicture',
			cache: false,
			contentType: false,
			processData: false,
			data: form_data,                         
			type: 'post',
			dataType   :  'json',
			success: function(data, status){ 
				if(data.status==1){
					console.log(data.data.data);
					var image  	= '<?php echo base_url(); ?>/custom/media/usericon/'+data.data.data.UserImage;
					//var img 	= '<img class="" src="'+image+'">';
					$(".user-picture").css({"background-image": "url(" + image + ")"});  
					//$(".profile-pic").css({"background-image": "url(" + image + ")"});  
					$(".profile-pic").attr("src",image);
                    toasterSuccess('Image changed Successfully');
                }else {
                    toasterError('Failed to upload file');
                }
			},
			error : function(xhr, textStatus, errorThrown) {
				if (xhr.status === 0) {
			          alert('Not connected. Verify Network.');
			      } else if (xhr.status == 404) {
			          alert('Requested page not found. [404]');
			      } else if (xhr.status == 500) {
			          alert('Server Error [500].'); 
			      } else if (errorThrown === 'parsererror') {
			          alert('Requested JSON parse failed.');
			      } else if (errorThrown === 'timeout') {
			          alert('Time out error.');
			      } else if (errorThrown === 'abort') {
			          alert('Ajax request aborted.');
			      } else {
			          alert('Remote sever unavailable. Please try later');
			      }
						}
					}); 
	})	
</script>

<!-- end::User Panel-->