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
				<div class="login-content d-flex flex-column" style="width: 680px;">
					<!--begin::Logo-->
					<a href="#" class="text-center pb-12">
						<img src="<?= base_url('custom/media/logo.png') ?>" class="fenero-logo" alt="" />
					</a>
					<!--end::Logo-->
					<?php //if (session()->has('message')) : ?>
						<div class="alert alert-success text-center emailsend">
							    <img src="<?= base_url('custom/media/tick-mark.png') ?>" class="tick-mark" alt=""/>
							<span class="font-weight-bold font-fenero-navyblue"><h5>Password reset email sent</h5></span>
							<span class="font-weight-bold font-fenero-navyblue">An email has been sent to your email address <?=$userEmail?>.</span><br/> 
							<span class="font-weight-bold font-fenero-navyblue">Follow the directions in the email to reset your password.</span><br><br>

							<span class="font-weight-bold font-fenero-navyblue"><span class="font-weight-bolder">Note:</span> If you do not receive the email within a few minutes, please check your junk/spam folder.<br> If it has not been received, please contact us on <a href="mailto:pscsupport@fenero.ie" style="text-decoration:underline;">pscsupport@fenero.ie</a></span>

						</div>
					<?php //endif ?>

					<?php if (session()->has('error')) : ?>
						<div class="alert alert-danger">
							<?= session('error') ?>
						</div>
					<?php endif ?>							
				
					<div class="login-form text-center mt-12">
						<div class="form-group">
							<a href="<?= base_url('login') ?>" class="btn btn-primary btn-hover-primary btn-round border-2 font-weight-bolder font-size-h6 px-12 py-3 my-3 "><?=lang('General.button.BACK-LOGIN')?></a>
						</div>
						<div class="row pt-4">
							<div class="col text-center">
							&nbsp;
							</div>
						</div>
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
	
	<script>var KTAppSettings = { "breakpoints": { "sm": 576, "md": 768, "lg": 992, "xl": 1200, "xxl": 1400 }, "colors": { "theme": { "base": { "white": "#ffffff", "primary": "#3699FF", "secondary": "#E5EAEE", "success": "#1BC5BD", "info": "#8950FC", "warning": "#FFA800", "danger": "#F64E60", "light": "#E4E6EF", "dark": "#181C32" }, "light": { "white": "#ffffff", "primary": "#E1F0FF", "secondary": "#EBEDF3", "success": "#C9F7F5", "info": "#EEE5FF", "warning": "#FFF4DE", "danger": "#FFE2E5", "light": "#F3F6F9", "dark": "#D6D6E0" }, "inverse": { "white": "#ffffff", "primary": "#ffffff", "secondary": "#3F4254", "success": "#ffffff", "info": "#ffffff", "warning": "#ffffff", "danger": "#ffffff", "light": "#464E5F", "dark": "#ffffff" } }, "gray": { "gray-100": "#F3F6F9", "gray-200": "#EBEDF3", "gray-300": "#E4E6EF", "gray-400": "#D1D3E0", "gray-500": "#B5B5C3", "gray-600": "#7E8299", "gray-700": "#5E6278", "gray-800": "#3F4254", "gray-900": "#181C32" } }, "font-family": "Poppins" };</script>
	<script src="<?= base_url('assets/plugins/global/plugins.bundle.js') ?>"></script>
	<!-- <script src="<?= base_url('assets/plugins/custom/prismjs/prismjs.bundle.js') ?>"></script> -->
	<script src="<?= base_url('assets/js/scripts.bundle.js') ?>"></script>
</body>
<!--end::Body-->
</html>
