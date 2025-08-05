<style type="text/css">
    .btn-outline-secondary{
            color: #E4E6EF !important;
    }
    .btn-outline-secondary:hover{
            color: black !important;
    }
</style>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
	<meta charset="utf-8" />
	<title><?=$pageTitle?></title>
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
	<!--begin::Fonts-->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
	<!--end::Fonts-->
	<!--begin::Page Custom Styles(used by this page)-->
	<link href="<?= base_url('assets/css/pages/login/login-1.css') ?>" rel="stylesheet" type="text/css" />
	<!--end::Page Custom Styles-->
	<!--begin::Global Theme Styles(used by all pages)-->
	<link href="<?= base_url('assets/plugins/global/plugins.bundle.css') ?>" rel="stylesheet" type="text/css" />
	<link href="<?= base_url('assets/plugins/custom/prismjs/prismjs.bundle.css') ?>" rel="stylesheet" type="text/css" />
	<link href="<?= base_url('assets/css/style.bundle.css') ?>" rel="stylesheet" type="text/css" />
	<!--end::Global Theme Styles-->
	<!--begin::Layout Themes(used by all pages)-->
	<link href="<?= base_url('assets/css/themes/layout/header/base/light.css') ?>" rel="stylesheet" type="text/css" />
	<link href="<?= base_url('assets/css/themes/layout/header/menu/light.css') ?>" rel="stylesheet" type="text/css" />
	<link href="<?= base_url('assets/css/themes/layout/brand/dark.css') ?>" rel="stylesheet" type="text/css" />
	<link href="<?= base_url('assets/css/themes/layout/aside/dark.css') ?>" rel="stylesheet" type="text/css" />
		<link href="<?= base_url('custom/css/custom.css') ?>" rel="stylesheet" type="text/css" />

	<!--end::Layout Themes-->
	<link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>" />
</head>
<!--end::Head-->
<!--begin::Body-->
<body  id="kt_body"  class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading"  >
	<!--begin::Main-->
	<div class="d-flex flex-column flex-root">
		<div class="login-content d-flex flex-column justify-content-center position-relative overflow-hidden p-20">		
	        <img src="<?= base_url('custom/media/logo.png') ?>" class="fenero-logo" alt="" style="align-self: center;" />
			<!--begin::Login-->
			<div class="container-fluid scroll ps" data-scroll="true" data-wheel-propagation="true" style="margin: 3% 15%;">
				<!--begin::Content-->

	            <div class="card card-custom" style="width:70%">
					<!--begin::Content body-->

						<!--begin::Signin-->
						<div class="login-form login-signin" style="margin-top:5%">
							<!--begin::Form-->
							<form class="form" id="frmcompany" name="frmcompany" method="post" action="<?=base_url('clientquerysubmit')?>" enctype="multipart/form-data">
								<!--begin::Title-->
								<div class="text-center">
			                        <div class="form-group row">                                
			                            <div class="col-lg-12">  
			                                <h3><b>We've received your query. A member of the <br/>Income Tax team will reply as soon as possible</b></h3>
	                                		<div class="gutter-b"></div>
	                                        <p class="text-dark-50 text-center">If your query is urgent, please call the team on 01 6877400.</p>
			                            </div> 
			                        </div> 
	                                <div class="gutter-b"></div>
								</div><br>
								<div class="text-center">
									<!-- <h3 class="font-weight-bolder text-light font-size-h4-lg ">Don't forget, if you ever need help with myFeneroPSC,<br> give us a call 01-6877400
	 
									</h3><br> -->
									<!-- <hr class="hrline"> -->
								</div>
								
								<!--begin::Title-->
								
								<!--begin::Action-->
								<?php /*
								<div class="text-center">
									
									<label class="fontColor"> Have you more to do?</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<a href="<?= base_url('login') ?>" id="kt_login_singin_form_submit_button" class="btn btn-primary  btn-round border-2 font-weight-bolder font-size-btn px-12  my-3 btsize "><?=lang('General.button.signBack')?></a>
								</div>
								*/ ?>
								<!--end::Action-->
							</form>
							<!--end::Form-->
						</div>
						<!--end::Signin-->
					<!--end::Content body-->
	            </div>
				<!--end::Content-->
			</div>
			<!--end::Login-->
		</div>
	</div>
	<!--end::Main-->
	<script>
            var KTAppSettings = {
			"breakpoints": {
				"sm": 576,
				"md": 768,
				"lg": 992,
				"xl": 1200,
				"xxl": 1400
			},
			"colors": {
				"theme": {
					"base": {
						"white": "#ffffff",
						"primary": "#3699FF",
						"secondary": "#E5EAEE",
						"success": "#1BC5BD",
						"info": "#8950FC",
						"warning": "#FFA800",
						"danger": "#F64E60",
						"light": "#E4E6EF",
						"dark": "#181C32"
					},
					"light": {
						"white": "#ffffff",
						"primary": "#E1F0FF",
						"secondary": "#EBEDF3",
						"success": "#C9F7F5",
						"info": "#EEE5FF",
						"warning": "#FFF4DE",
						"danger": "#FFE2E5",
						"light": "#F3F6F9",
						"dark": "#D6D6E0"
					},
					"inverse": {
						"white": "#ffffff",
						"primary": "#ffffff",
						"secondary": "#3F4254",
						"success": "#ffffff",
						"info": "#ffffff",
						"warning": "#ffffff",
						"danger": "#ffffff",
						"light": "#464E5F",
						"dark": "#ffffff"
					}
				},
				"gray": {
					"gray-100": "#F3F6F9",
					"gray-200": "#EBEDF3",
					"gray-300": "#E4E6EF",
					"gray-400": "#D1D3E0",
					"gray-500": "#B5B5C3",
					"gray-600": "#7E8299",
					"gray-700": "#5E6278",
					"gray-800": "#3F4254",
					"gray-900": "#181C32"
				}
			},
			"font-family": "Poppins"
		};
    </script>
	<!--begin::Global Theme Bundle(used by all pages)-->
	<script src="<?= base_url('assets/plugins/global/plugins.bundle.js') ?>"></script>
	<script src="<?= base_url('assets/plugins/custom/prismjs/prismjs.bundle.js') ?>"></script>
	<script src="<?= base_url('assets/js/scripts.bundle.js') ?>"></script>
	<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
	<script src="<?=base_url('custom/js/pages/admin/clientquery.js') ?>"></script>
	<script>
	var HOST_URL = "<?=base_url()?>";
	</script>
	<script src="<?= base_url('custom/js/globals.js') ?>"></script>
	<!--end::Global Theme Bundle-->
	<!--begin::Page Scripts(used by this page)-->

</body>
<!--end::Body-->
</html>
