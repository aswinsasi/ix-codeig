<style type="text/css">
    .btn-outline-secondary{
            color: #E4E6EF !important;
            background-color: transparent; !important;
    }
    .btn-outline-secondary:hover{
            color: black !important;
            background-color: #E4E6EF !important;
    }
    .btn-primary{
    	background-color: #00A850 !important;
    	border-color: #00A850 !important;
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
		<div class="login-content flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-20">		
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
								<div class="text-center" id="ClientQueryDiv">
			                        <div class="form-group row">                                
			                            <div class="col-lg-12">  
			                                <h3><b>Query Your Tax Return</b></h3>
	                                        <h3 style="color:#00A850"><b>How Can We Help?</b></h3>
	                                        <p class="text-dark-50 text-center">Do you have a query or comment about your tax return?<br/>Please leave a message and a member of the team will get back to you.<br/>If you need to speak to us urgently please call 01 6877400.</p>
			                            </div> 
			                        </div> 
	                                <div class="gutter-b"></div>
	                                <p style="text-align: left;margin-left: 26%;"><b>My query relates to...</b></p>
			                        <div class="form-group row">                                
			                            <div class="col-lg-3">  
			                                &nbsp;
			                            </div>
			                            <div class="col-lg-6">
			                            	<input type="hidden" name="RETURNS_ID" id="RETURNS_ID" value="<?=$Id?>">
			                            	<input type="hidden" name="CODE" id="CODE" value="<?=$key?>">
			                                <textarea cols="15" rows="8" name="ClientQuery" id="ClientQuery" style="width:100%" class="form-control" placeholder="Please include some details..."></textarea>
			                            </div> 
			                            <div class="col-lg-3">
			                            </div> 
			                        </div> 
	                                <label for="attachment">Need to add an attachment?</label>
	                                <input type="file" name="emailAttachment" id="emailAttachment" style="display: none;"><br><i class="fa fa-paperclip" style="color:#1686C8"></i>&nbsp;<a href="#" class="" id="AttachFile"><b>Add Attachment</b></a><br><span id="filespan"></span>
	                                <div class="gutter-b"></div>
			                        <div class="form-group row" style="margin-top:40px">                                
	                                    <div class="col-lg-3">
	                                    </div>
	                                    <div class="col-lg-3 text-left">
	                                        <button type="button"  class="btn btn-outline-secondary border-2 font-weight-bolder px-10 py-3  btn-round clsbtnCancel"><?=lang('General.button.cancel')?></button>
	                                    </div>
	                                    <div class="col-lg-3 text-right">
	                                        <button type="button" id="btnCreateRecord" class="btn btn-outline-secondary font-weight-bolder px-10 py-3  btn-round ">Submit</button>
	                                    </div>
	                                    <div class="col-lg-3"></div>
	                                </div>
								</div><br>
								<div class="text-center" id="ClientQueryCancelDiv" style="display: none;">
			                        <div class="form-group row">                                
			                            <div class="col-lg-12">  
			                                <h3 class="ft17"><b>Query Cancelled</b></h3>
	                                		<div class="gutter-b"></div>
			                            </div> 
			                        </div> 
	                                <div class="gutter-b"></div>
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
