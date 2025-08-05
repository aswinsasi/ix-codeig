<?php
		$Authentication = array(
            'name'          => 'Authentication',
            'id'            => 'Authentication',
            'class'         => 'form-control login_border',
            'placeholder'   => 'Authentication Code',            
            'type'          => 'text'
        );      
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
					<!--begin::Signin-->
					<div class="login-form">
						<!--begin::Form-->
						<form class="form" id="kt_login_singin_form" method="post">
							<!--begin::Title-->
							<div class="pb-5 pb-lg-15 text-center" style="font-size: 25px;">
								<span class="font-fenero-navyblue font-weight-bold"> Two-Factor Authentication</span>
							</div>
							<!--begin::Title-->
							<!--begin::Form group-->
							<div class="form-group">
								<?php echo form_input($Authentication);?>
							</div>
							<!--end::Form group-->
							<!--begin::Action-->
							<div class="row pb-lg-0 pb-5">
								<div class="col text-center">
									<button type="submit" id="submitBtn" class="btn btn-secondary btn-hover-primary btn-round border-2 font-weight-bolder font-size-h6 px-12 py-3 my-3 "><?=lang('General.button.Verify')?></button>
								</div>
							</div>
							<!--end::Action-->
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
					<div class="carousel-inner">
						<div class="carousel-item first-slide active">
							<img class="d-block first-slider-image" src="<?= base_url('assets/media/svg/illustrations/login-visual-5.svg') ?>" alt="First slide">
							<div class="carousel-caption d-none d-md-block first-slider-caption">
								<h2>Enter the code from your authenticator app to verify your identity and access your account.</h2>
							</div>
						</div> 						
					</div>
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
	<script src="<?= base_url('assets/js/scripts.bundle.js') ?>"></script>
	<script src="<?=base_url('custom/js/globals.js') ?>"></script>
	<script type="text/javascript">	
	</script>
</body>
<!--end::Body-->
</html>
