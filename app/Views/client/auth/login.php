<?php
		$flashData 	=	session()->getFlashdata('plc_flasData_error');
?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
	<meta charset="utf-8" />
	<title><?=$pageTitle?></title>
	<meta name="description" content="Welcome to PLC" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
	<!--begin::Fonts-->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
	<!--end::Fonts-->
	<!--begin::Page Custom Styles(used by this page)-->
	<link href="<?= base_url('assets/css/pages/login/login-4.css') ?>" rel="stylesheet" type="text/css" />
	<!--end::Page Custom Styles-->
	<!--begin::Global Theme Styles(used by all pages)-->
	<!-- <link href="<?= base_url('assets/plugins/global/plugins.bundle.css') ?>" rel="stylesheet" type="text/css" /> -->
	<link href="<?= base_url('assets/css/style.bundle.css') ?>" rel="stylesheet" type="text/css" />
	<link href="<?= base_url('custom/css/custom.css') ?>" rel="stylesheet" type="text/css" />
	<link href="<?= base_url('custom/css/cookie.css') ?>" rel="stylesheet" type="text/css" />
	<!--end::Global Theme Styles-->
	
	<link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>" />
</head>
<!--end::Head-->
<!--begin::Body-->
<body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
	<!--begin::Main-->
	<div class="d-flex flex-column flex-root">
		<!--begin::Login-->
		<div class="login login-4 wizard d-flex flex-column flex-lg-row flex-column-fluid">
			<!--begin::Content-->
			<div class="login-container order-2 order-lg-1 d-flex flex-center flex-row-fluid px-7 pt-lg-0 pb-lg-0 pt-4 pb-6 bg-white outside-panel">
				<!--begin::Wrapper-->
				<div class="login-content d-flex flex-column login-Panel-Custom">
					<!--begin::Logo-->
					<a href="#" class="text-center pb-12">
						<img src="<?= base_url('custom/media/logo.png') ?>" class="fenero-logo" alt="" />
					</a>
					<!--end::Logo-->
					<?php if (session()->has('message')) : ?>
						<div class="alert alert-success">
							<?= session('message') ?>
						</div>
					<?php endif ?>

					<?php if (session()->has('error')) : ?>
						<div class="alert alert-danger">
							<?= session('error') ?>
						</div>
					<?php endif ?>

					<?php if (session()->has('errors')) : ?>
						<div class="alert alert-danger">
						<?php foreach (session('errors') as $error) : ?>
							<?= $error ?><br>
						<?php endforeach ?>
						</div>
					<?php endif ?>
					<?php helper('cookie'); ?>		
					<!--begin::Signin-->
					<div class="login-form">
						<!--begin::Form-->
						<form class="form" id="kt_login_singin_form" method="post">
							<!--begin::Title-->
							<div class="pb-5 pb-lg-15 text-center" style="font-size: 19px;">
								<span class="font-fenero-green font-weight-bold">Welcome back!</span><span class="font-fenero-navyblue font-weight-bold"> Please login to your account.</span>
							</div>
							<!--begin::Title-->
							<!--begin::Form group-->
							<div class="form-group">
								<input class="mandatory form-control <?php if(session('errors.UserName')) : ?>is-invalid<?php endif ?> h-auto py-4 px-3 rounded border-2" type="text" name="UserName" autocomplete="off" placeholder="Username" value="<?php if (get_cookie('UserName')) { echo get_cookie('UserName'); } ?>"/>
							</div>
							<!--end::Form group-->
							<!--begin::Form group-->
							<div class="form-group">
								<input class="mandatory form-control <?php if(session('errors.UserPassword')) : ?>is-invalid<?php endif ?> h-auto py-4 px-3 rounded border-2" type="password" name="UserPassword" autocomplete="off" placeholder="Password" value="<?php if (get_cookie('UserPassword')) { echo get_cookie('UserPassword'); } ?>"/>
							</div>
							<!--end::Form group-->
							<!--begin::Action-->
							<div class="row pb-lg-0 pb-5">
								<div class="col text-right">
									<button type="submit" id="kt_login_singin_form_submit_button" class="btn btn-secondary btn-hover-primary btn-round border-2 font-weight-bolder font-size-h6 px-12 py-3 my-3 "><?=lang('General.button.signIn')?></button>
								</div>
							</div>
							<div class="row pb-lg-1 pb-5">
								<div class="col-8 text-left">
									<label class="checkbox font-weight-bold font-fenero-navyblue">
										<input type="checkbox" name="rememberMe" <?php if (get_cookie('UserName')) { ?> checked="checked" <?php } ?>/>
										<span></span>
										&nbsp; Remember me (Uses&nbsp;<a href="#" id="prfrnc-link">Cookies</a>)
									</label>
									
								</div>
								<div class="col-4 text-right">
									<a href="<?= base_url('forgotpassword')?>" class="pt-5 font-fenero-blue font-weight-bold" id="kt_login_forgot">Forgot Password ?</a>
								</div> 
							</div>
							<!--end::Action-->
							<div class="row pt-20">
								<div class="col text-center">
								<a href="https://www.fenero.ie/privacy/" target="_blank" class="text-muted pt-5" id="kt_login_forgot">Privacy Policy</a>
								</div>
							</div>
						</form>
						<!--end::Form-->
					</div>
					<!--end::Signin-->
				</div>
				<!--end::Wrapper-->
			</div>
			<!--begin::Content-->
			<!--begin::Aside-->
			<div class="d-none d-md-block login-aside  order-1 order-lg-2 bgi-no-repeat bgi-position-x-right carousel slide outside-panel" id="carouselExampleIndicators">
				<!-- start carousel-->
				
				<div   data-ride="carousel">
					<ol class="carousel-indicators">
						<li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
						<li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
						<li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
						<li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
					</ol>
					<div class="carousel-inner">
						<div class="carousel-item first-slide active">
						<img class="d-block first-slider-image" src="<?= base_url('assets/media/svg/illustrations/image_ManageYourPayroll.png') ?>" alt="First slide">
						<div class="carousel-caption d-none d-md-block first-slider-caption">
								<h1>Manage your <br/>payroll and expenses</h1>
								<p>Create and submit payroll requests.</p>
							</div>
						</div> 
						<div class="carousel-item second-slide">
						<img class="d-block second-slider-image" src="<?= base_url('assets/media/svg/illustrations/image_ViewProgressOfSubmission.png') ?>" alt="Second slide">
							<div class="carousel-caption d-none d-md-block second-slider-caption">
								<h1>View progress on <br/> your submissions</h1>
								<p>Track progress and status of your submissions to us.</p>
							</div>
						</div>
						<div class="carousel-item third-slide">
						<img class="d-block third-slider-image" src="<?= base_url('assets/media/svg/illustrations/image_SubmitSupportRequestToUs.png') ?>" alt="Third slide">
						<div class="carousel-caption d-none d-md-block third-slider-caption">
								<h1>Submit support <br/> requests to us</h1>
								<p>Get in touch with any query.</p>
							</div>
						</div>
						<div class="carousel-item first-slide">
						<img class="d-block first-slider-image" src="<?= base_url('assets/media/svg/illustrations/image_UploadMangeSubmit.png') ?>" alt="Third slide">
						<div class="carousel-caption d-none d-md-block first-slider-caption">
								<h1>Upload, Manage<br/>and Submit</h1>
								<p>your expenses and other bookkeeping records.</p>
							</div>
						</div> 
					</div>
					<!-- <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
						<span class="carousel-control-prev-icon" aria-hidden="true"></span>
						<span class="sr-only">Previous</span>
					</a>
					<a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
						<span class="carousel-control-next-icon" aria-hidden="true"></span>
						<span class="sr-only">Next</span>
					</a> -->
					</div>
				<!--end carousel-->
			</div>
			<!--end::Aside-->
		</div>
		<!--end::Login-->
	</div>
	<!--end::Main-->

	<div class="cookie-container">
		<div class="cookie-container-inner">
      		<div class="cookie-container-text">
      			We use cookies to ensure you to get the best experience on our website. By clicking “Accept Cookies,” you consent to store on your device all the technologies described in our Cookie Policy. You can change your cookie settings at any time by clicking “Cookie Preferences”. To find out more, read our <a href="https://www.fenero.ie/privacy/" target="_blank">privacy policy</a> and <a href="<?php echo base_url()?>/Cookie_Policy" target="_blank">cookie policy</a>.
      		</div>	
  			<div class="cookie-container-btns">      				
  				<button class="btn font-weight-bold btn-secondary btn-sm font-weight-bold text-dark btn-hover-primary" id='cookie-prfrnc'>Preferences</button>  				
  				<button class="btn font-weight-bold btn-primary btn-sm ml-5 cookie-btn">Accept</button>
  			</div>
      		</p>
      	</div>	      
    </div>
  

   <div class="modal preferance-modal" tabindex="-1" role="dialog"  aria-hidden="true" id="preferanceModal">
        <button type="button" class="close" id="preferanceModalClsBtn" data-dismiss="modal">&times;</button>
   	
		<div>
			<div><h2 style="color: rgb(48, 48, 48);font-size:21px;padding-bottom:2%">Your Cookie Preferences</h2>
				<p class="" style="color: rgb(48, 48, 48);">We use different types of cookies to optimize your experience on our website. Click on the categories below to learn more about their purpose. You may choose which types of cookies to allow and can change your preferences at any time. Remember that disabling cookies may affect your experience on the website. You can learn more about how we use cookies by visiting our <a href="<?php echo base_url()?>/Cookie_Policy" target="_blank">Cookie Policy.</a></p>
				<hr>
				<div>
					<div style="color: rgb(48,48, 48);font-size:17px;padding:2% 0% 2% 0%">Essential<span>(1)</span>
						<a href="#" id="details-btn" style="font-size:12px">Details</a>
					<label class="switch" style="float:right">
  						<input type="checkbox" checked="" disabled>
  					<div class="slider round"></div>
					</label>
						
					</div>
					
					<div style="color: rgb(48, 48, 48);">These cookies are strictly necessary to 		provide you with services available through our websites and to use some of its 		features, such as access to secure areas.
					</div>
				</div>
			</div>
		</div>
						<hr>

		<div class="text-right">
			
			</div>
	</div>


<div class="modal preferance-modal1" tabindex="-1" role="dialog"  aria-hidden="true" id="detailsModal">
    <button type="button" class="close" id="detailModalClsBtn" data-dismiss="modal">&times;</button>
   	<div style="padding: 10px 20px;">
	<div class="backButton" id="backBtn">Back
	</div>
	<h2 class="detailTitle">Essential Cookies</h2>
	<div class="tbl"><h3 style="color:black;padding-bottom:10px;font-size: 19px;
    font-weight: 500;">Provider:
		<span style="color:black;"> psc.myfenero.ie</span></h3>
		<table border="0" cellpadding="0" cellspacing="0" style="border: 1px solid rgb(70, 114, 255);">
			<thead>
				<tr style="background: rgb(70, 114, 255);">
				<th >Name</th>
				<th>Purpose</th>
				<th >Type</th>
				<th >Expires in</th>
				</tr>
			</thead>
			<tbody>
				<tr style="background: rgb(70, 114, 255);">
				<td>ci_plc_session</td>
				<td>User Session Cookie.</td>
				<td>server_cookie</td>
				<td>session</td>
				</tr>
			</tbody>
		</table>
	</div>
	</div>				
</div>
	
	<script>var KTAppSettings = { "breakpoints": { "sm": 576, "md": 768, "lg": 992, "xl": 1200, "xxl": 1400 }, "colors": { "theme": { "base": { "white": "#ffffff", "primary": "#3699FF", "secondary": "#E5EAEE", "success": "#1BC5BD", "info": "#8950FC", "warning": "#FFA800", "danger": "#F64E60", "light": "#E4E6EF", "dark": "#181C32" }, "light": { "white": "#ffffff", "primary": "#E1F0FF", "secondary": "#EBEDF3", "success": "#C9F7F5", "info": "#EEE5FF", "warning": "#FFF4DE", "danger": "#FFE2E5", "light": "#F3F6F9", "dark": "#D6D6E0" }, "inverse": { "white": "#ffffff", "primary": "#ffffff", "secondary": "#3F4254", "success": "#ffffff", "info": "#ffffff", "warning": "#ffffff", "danger": "#ffffff", "light": "#464E5F", "dark": "#ffffff" } }, "gray": { "gray-100": "#F3F6F9", "gray-200": "#EBEDF3", "gray-300": "#E4E6EF", "gray-400": "#D1D3E0", "gray-500": "#B5B5C3", "gray-600": "#7E8299", "gray-700": "#5E6278", "gray-800": "#3F4254", "gray-900": "#181C32" } }, "font-family": "Poppins" };</script>
	<script src="<?= base_url('assets/plugins/global/plugins.bundle.js') ?>"></script>
	<!-- <script src="<?= base_url('assets/plugins/custom/prismjs/prismjs.bundle.js') ?>"></script> -->
	<script src="<?= base_url('assets/js/scripts.bundle.js') ?>"></script>
	<script src="<?=base_url('custom/js/globals.js') ?>"></script>
	<script src="<?=base_url('custom/js/cookie.js') ?>"></script>
	<script type="text/javascript">
			
		$('.mandatory').keyup(function(){
			buttonChange('mandatory','kt_login_singin_form_submit_button');		
		});
	</script>
</body>
<!--end::Body-->
</html>
