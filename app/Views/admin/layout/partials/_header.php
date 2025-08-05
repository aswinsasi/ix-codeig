<?php
		$menuDashboardActive 	= 	$menuCompanyActive	=	$menuPayrollActive 	=	$menuBKActive = $menuUserActive  = '';
		$selected = strtolower($controllerName);
		if($selected == 'dashboard')
			$menuDashboardActive	=	'menu-item-active';
		else if($selected ==	'contact' || $selected ==	'company')
			$menuCompanyActive	=	'menu-item-active';
		else if($selected == 'payroll' || $selected ==	'payrun')
			$menuPayrollActive 	=	'menu-item-active';
		else if($selected == 'bookkeeping')
			$menuBKActive	=	'menu-item-active';
		else if($selected == 'user')
			$menuUserActive	=	'menu-item-active';

		$session		=	session();
		$getGivenName	=	$session->get('itax_getGivenName');
		$userImageUrl	=	$session->get('itax_adminImageUrl');
		$getName		=	$session->get('itax_adminDisplayName');	
		if($userImageUrl ==  '')
			$userImageUrl 	=	substr($getGivenName, 0, 1);	

		$Code = array(
            'name'          => 'Code',
            'id'            => 'Code',
            'class'         => 'form-control  form-control-lg login_border',
            'required'      => 'required',
            'type'          => 'text',
            'onkeyup'       => 'EnabletwoFactorbutton();'
        );
		
?>
<style type="text/css">
      #timer{
        color: #fff;
        border: 1px dashed #ED4F3E;
        padding: 5px;
        border-radius: 5px;
      }
    </style>
<!--begin::Header-->
<div id="kt_header" class="header header-fixed <?php if(getenv('CI_ENVIRONMENT') == 'production'){ ?> clsMenuHeaderBlue <?php }else{ ?> clsMenuHeaderBlue <?php } ?>">
	<!--begin::Container-->
	<div class="container-fluid d-flex align-items-stretch justify-content-between">
		<!--begin::Header Menu Wrapper-->
		<div class="header-menu-wrapper header-menu-wrapper-left" id="kt_header_menu_wrapper">
			<!--begin::Header Menu-->
			<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default header-menu-root-arrow">
				<!--begin::Header Nav-->
				<?php /*
				<ul class="menu-nav">
					<li class="menu-item menu-item-rel <?=$menuDashboardActive?>" >
						<a href="<?=base_url('admin/dashboard')?>" class="menu-link">
							<span class="text-white text-hover-primary font-weight-boldest"><?= lang('General.menu.dashboard.dashboard') ?></span>
						</a>
					</li>
					<li class="menu-item menu-item-open menu-item-submenu menu-item-rel menu-item-open <?=$menuCompanyActive?>" data-menu-toggle="click" aria-haspopup="true">
						<a href="<?= base_url('admin/company')?>" class="menu-link">
							<span class="text-white text-hover-primary font-weight-boldest"><?= lang('General.menu.company.company') ?></span>
							<i class="menu-arrow"></i>
						</a>
						
					</li>
					
					<li class="menu-item menu-item-rel <?=$menuUserActive?>" >
						<a href="<?=base_url('admin/user')?>" class="menu-link">
							<span class="text-white text-hover-primary font-weight-boldest"><?= lang('General.menu.user.user') ?></span>
						</a>
					</li>
				</ul>
				*/?>
				<!--end::Header Nav-->
			</div>
			<!--end::Header Menu-->
		</div>
		<!--end::Header Menu Wrapper-->

		<!--begin::Topbar-->
		<div class="topbar">
			<!--begin::Quick Actions-->
			<?php /*
			<div class="topbar-item">
				<div class="btn btn-icon btn-clean btn-dropdown btn-lg mr-1" id="kt_quick_actions_toggle">
					<span class="svg-icon svg-icon-xl svg-icon-primary">
						<!--begin::Svg Icon | path:assets/media/svg/icons/Media/Equalizer.svg-->
						<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
							<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
								<rect x="0" y="0" width="24" height="24" />
								<rect fill="#000000" opacity="0.3" x="13" y="4" width="3" height="16" rx="1.5" />
								<rect fill="#000000" x="8" y="9" width="3" height="11" rx="1.5" />
								<rect fill="#000000" x="18" y="11" width="3" height="9" rx="1.5" />
								<rect fill="#000000" x="3" y="13" width="3" height="7" rx="1.5" />
							</g>
						</svg>
						<!--end::Svg Icon-->
					</span>
				</div>
			</div>
			*/ ?>
			<!--end::Quick Actions-->

			<!--begin::Quick panel-->
			<?php /*
			<div class="topbar-item">
				<div class="btn btn-icon btn-clean btn-lg mr-1" id="kt_quick_panel_toggle">
					<span class="svg-icon svg-icon-xl svg-icon-primary">

						<!--begin::Svg Icon | path:assets/media/svg/icons/Layout/Layout-4-blocks.svg-->
						<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
							<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
								<rect x="0" y="0" width="24" height="24" />
								<rect fill="#000000" x="4" y="4" width="7" height="7" rx="1.5" />
								<path d="M5.5,13 L9.5,13 C10.3284271,13 11,13.6715729 11,14.5 L11,18.5 C11,19.3284271 10.3284271,20 9.5,20 L5.5,20 C4.67157288,20 4,19.3284271 4,18.5 L4,14.5 C4,13.6715729 4.67157288,13 5.5,13 Z M14.5,4 L18.5,4 C19.3284271,4 20,4.67157288 20,5.5 L20,9.5 C20,10.3284271 19.3284271,11 18.5,11 L14.5,11 C13.6715729,11 13,10.3284271 13,9.5 L13,5.5 C13,4.67157288 13.6715729,4 14.5,4 Z M14.5,13 L18.5,13 C19.3284271,13 20,13.6715729 20,14.5 L20,18.5 C20,19.3284271 19.3284271,20 18.5,20 L14.5,20 C13.6715729,20 13,19.3284271 13,18.5 L13,14.5 C13,13.6715729 13.6715729,13 14.5,13 Z" fill="#000000" opacity="0.3" />
							</g>
						</svg>
						<!--end::Svg Icon-->
					</span>
				</div>
			</div>
			*/ ?>
			<!--end::Quick panel-->

			<!--begin::User-->
			<div class="topbar-item">
				<div><span id="timer"></span></div>
				<div class="btn btn-icon btn-icon-mobile w-auto btn-clean d-flex align-items-center btn-lg px-2" id="kt_quick_user_toggle">
					<!-- <span class="text-muted font-weight-bold font-size-base d-none d-md-inline mr-1">Hi,</span> -->
					<span class="text-white font-weight-bolder font-size-base d-none d-md-inline mr-3"><?= (session())->get('itax_adminDisplayName')?></span>
					<span class="symbol symbol-lg-35 symbol-25 symbol-light-success">
						<span class="symbol-label font-size-h5 font-weight-bold"><span class="symbol symbol-lg-35 symbol-25 symbol-light-success">
						<img class="" src="<?= $userImageUrl ?>">
					</span></span>
					</span>
				</div>
			</div>
			<!--end::User-->
		</div>
		<!--end::Topbar-->
	</div>
	<!--end::Container-->
</div>
<!--end::Header-->

<!-- Small modal for session timer -->
<div class="modal fade bd-example-modal-sm" id="sesssionExtension" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg timeoutModal">
    <div class="modal-content">
    	<div class="modal-header">
		    <h5 class="modal-title">Session Timeout</h5>
	    </div>
        <div class="modal-body">
            <p>Do you want to extend the session?</p>
      </div>
        <div class="modal-footer">
            <button type="button" onclick="extentSession('N')" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="button" onclick="extentSession('Y')" class="btn btn-primary">Proceed</button>
        </div>
    </div>
    
  </div>
</div>

<div class="modal" tabindex="-1" role="dialog"  aria-hidden="true" id="SecurityRequirement">

    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 600px!important;">
        <div class="modal-content">
               
            <div class="modal-body" style="padding-bottom: 30px;">
              <div style="width:80%; margin: 0 auto;">
	    		<center>
	                        <span><img src="<?= base_url('custom/media/lock_icon.svg') ?>" alt=""/></span>
	                        <div class="gutter-b"></div>
	                        <h3 style="color: #009639;font-size: 18px !important;"><b>Security Requirement</b></h3>
	                        <p style="display:flex;color:black;justify-content: center;font-weight: normal;font-size: 15px;font-style:normal;padding-left: 10%;padding-right: 10%;"><b>Two Factor Authentication must be activated in order to continue using Income Tax Mentis</b></p>
	            </center>
	            <div class="gutter-b"></div>
            	<div class="col-md-12" style="text-align: center; margin-right: 50px;">                       
                        <button type="button" id="Activate2FA" class="btn btn-primary btn-round border-1 font-weight-bolder px-10 py-2" data-dismiss="modal">Activate Now</button>
                </div>
               </div>
        	</div> 
    	</div>      
    </div>        
</div>

<div class="modal fade bd-example-modal-lg" id="Authmodel" tabindex="-1" role="dialog" aria-labelledby="Authmodel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style ="border-bottom: none !important;">
                <h1 class="modal-title ml-4" style="color: #1485C7;font-size: 28px; border: none;" id="AuthmodelLabel"> Activate Two Factor Authentication</h1>
                 <a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary" id="AuthmodelClsBtn" data-dismiss="modal" style="float:right;height: 28px; width: 28px; background: none !important; border: none !important;">
            <i class="ki ki-close icon-xs text-muted" style="font-size: 17px !important;"></i>
            </a>
            </div>
            
               
                    <div class="modal-body" id="Authmodeldetails">
                    <form class="form  ml-4" id="clientform"> 
                        <div class="row">
                            <div class="form-group row col-md-12">
                                <span class="textFA col-md-12"style="font-size: 13px ;"><b>Two-factor authentication enhances the security of your account by using a secondary<br> device to verify your identity.</b></span> 
                            </div>                           
                        </div>
                        <div class="row">
                            <div class="form-group row col-md-12">
                                <span class="textFA col-md-12" style="font-size: 13px ;color:#0000008c"><p>This feature prevents anyone but you from accessing your account, even if they know your<br> password. This process will help you set up your account with this added layer of security.</span>
                            </div>
                            
                        </div>
                        <div class="row" style="font-size: 16px;">
                            <div class="form-group row col-md-6 mb-0">
                                <span class="textFA col-md-12 font-fenero-green"><b>Step 1:</b></span>
                            </div>
                            <div class="form-group row col-md-6 mb-0">
                                <span class="textFA col-md-12 font-fenero-green"><b>Step 2:</b></span>
                            </div>
                        </div>
                         <div class="row">
                            <div class="form-group row col-md-6">
                                <span class="textFA col-md-12" style="font-size: 12px ; padding-right: 120px;color: black;font-weight: 500;text-align:justify;">Open the authenticator app on your mobile device and scan this QR code. We recommend using Google Authenticator or Authy.</span>
                            </div>
                            <div class="form-group row col-md-6">
                                <span class="textFA col-md-12" style="font-size: 13px ; padding-right: 30px;color: black;">Enter the code from the app in the box below, then click “Activate Now”. </span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group row col-md-6">
                                <span  class="textFA col-md-12"><img class="form-control form-control-lg" style="padding: 20px; height: 280px;" id="qrCodeUrl"/></p></span>
                            </div>
                             <div class="form-group row col-md-6">
                               <span class="textFA col-md-12"><?php echo form_input($Code);?></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group row col-md-6" id="SetupKeyContainer" ><p id="SetupKeyContent" class="text-sm-left" style="width:448px;margin-left:10px;color: black;font-size: 12px;">Unable to scan? You can use the <a id="SetupKey" style="color: blue; cursor: pointer; text-decoration:underline;" onclick="SetupKey();">setup key</a> to manually configure your authenticator app.
                            </p>
                            </div>
                        </div>
                        <div class="row">
                            
                           <input type="hidden" name="sec" id="sec">
                        </div>
                         <div class="modal-footer d-flex justify-content-center" style ="border-top: none !important;">
                            <button type="button" id="createClientSaveBtn" class="btn btn-secondary btn-round border-1 font-weight-bolder px-10 py-2 disabled Ebbutton" onclick="checkEnabletwoFactor()">Activate Now
                            </button>

                        </div>
                    </form>                  
                    </div>          
        </div>
    </div>
</div>

<div class="modal fade signoutModal" id="TwoFactorSucess" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style = "min-width: 520px;">
    	<a href="#" class="text-center pb-8 pt-10 ">
    		<img src="<?= base_url('custom/media/Two-factor-icon.PNG') ?>" class="max-h-115px" alt=""/>
     	</a>      
      <div class="row" style="font-size: 22px;font-weight:500;">
            <span class="textFA col-md-12 d-flex justify-content-center ">Two Factor Authentication</span>
       </div>
       <div class="row pt-1" style="font-size: 22px;color: #009339; font-weight:500;">
           <span class="textFA col-md-12 d-flex justify-content-center ">Now Activated</span>
       </div>
                            
      <div class="modal-footer">
        
        
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
	jQuery(document).ready(function () {
	  var currentDate = new Date();
      var twofaDate = new Date('<?php echo date("Y-m-d", strtotime(TWOFA_LaunchDate)); ?>');

      var diffInDays = Math.ceil((currentDate - twofaDate) / (1000 * 60 * 60 * 24));
      var diffFiveDays = Math.ceil(((new Date(twofaDate)).setDate(twofaDate.getDate() + 5) - currentDate) / (1000 * 60 * 60 * 24));

      var TwofaSession = sessionStorage.getItem('TwofaSession');
      var Twofactor    = '<?php echo $session->get('ITAX_Two_Factor') ?>';
	  var MFA        = '<?php echo $session->get('DeactivateMFA') ?> ';
	  var ITAX_MFAReset = '<?php echo $session->get('ITAX_MFAReset'); ?>';
	  var Deactivate_Reset = '<?php echo $session->get('Deactivate_Reset'); ?>';

		if(diffInDays > 5){
			<?php
			if(session()->get('itax_isAdminLoggedInCheck')==true && session()->get('ITAX_Two_Factor') != 1 && session()->get('DeactivateMFA') !=  1){
				?>
				$("#SecurityRequirement").modal({backdrop: 'static', keyboard: false});				
				<?php } ?>
			}else if(ITAX_MFAReset == 1 || Deactivate_Reset == 1){
				<?php
			if(session()->get('itax_isAdminLoggedInCheck')==true && session()->get('ITAX_Two_Factor') != 1 && session()->get('DeactivateMFA') !=  1){
				?>
				$("#SecurityRequirement").modal({backdrop: 'static', keyboard: false});				
				<?php } ?>

			}
		
	});

	$('#Activate2FA').on('click', function() {

		    var UserName = "<?php echo $getName ?>";		    
		    var dataJson    =   {'UserName': UserName};
            AjaxHandler('admin/auth/twoFactor', 'POST', 'json',dataJson, function(data){                        
            	 $('#sec').val(data.secret);
            	 $('#qrCodeUrl').attr("src",data.qrCodeUrl);
            	 $('#Code').val('');
                 $("#Authmodel").modal({backdrop: 'static', keyboard: false});
            
        });
  });


	function EnabletwoFactorbutton(){

	if($('#Code').val() == ''){
		$('#createClientSaveBtn').removeClass('btn-primary');
		$('#createClientSaveBtn').addClass('btn-secondary');
		$('#createClientSaveBtn').addClass('disabled');
		$('#createClientSaveBtn').addClass('Ebbutton');

	}else{
		$('#createClientSaveBtn').removeClass('btn-secondary');
		$('#createClientSaveBtn').removeClass('disabled');
		$('#createClientSaveBtn').removeClass('Ebbutton');
		$('#createClientSaveBtn').addClass('btn-primary');
	} 
}

function checkEnabletwoFactor() {
	    var Code            = $('#Code').val();
	    if (Code) {
	       EnabletwoFactor();
	    }
 	}

	
 function EnabletwoFactor(){
 	var secret          = $('#sec').val();
 	var Code            = $('#Code').val();
 	var dataJson    =   {'secret': secret,'Code': Code};
 	AjaxHandler('Admin/Auth/EnabletwoFactor', 'POST', 'json',dataJson, function(data){
 		if(data.status ==1)
 		{
 			$('#Code').val('');
 			$('#Authmodel').modal('hide');
 			var offcanvas = document.getElementById('kt_quick_user');
 			var offcanvasElement = document.getElementById('kt_quick_user');
 			if (offcanvasElement) {
 				var offcanvasObject = new KTOffcanvas(offcanvasElement, {
 				});
 				offcanvasObject.hide();
 			}
 			$('#TwoFactorSucess').modal('show');
 			$
 			setTimeout(function() {
 				window.location.reload();	   
 			}, 1000);       	         	                
 		}else{
 			toasterError(data.message);
 			$('#Code').val('');

 		}
 	});

 }

 function SetupKey(){
		var SetupKey = $('#sec').val();
		$('#SetupKey').html(SetupKey);
} 

function Twofatoaster(title,text) {
	Swal.fire({
        title: title, // Optional title
        text: text, // Your error message
        icon: 'warning', // Error icon
        confirmButtonText: 'OK',
        allowOutsideClick: false, 
        allowEscapeKey: false
    }).then((result) => {
    	if (result.isConfirmed) {
    		
    		 
    	}
    });
}
	</script>
