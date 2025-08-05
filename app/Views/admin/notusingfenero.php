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

	<style type="text/css">
	.p28{text-align: left;margin-top: 20px;margin-bottom: 0px;}
	.p29{text-align: left;margin-top: 25px;margin-bottom: 0px;}
	.p30{text-align: left;margin-top: 18px;margin-bottom: 0px;}
	.p31{text-align: left;margin-bottom: 0px; }
	.p32{text-align: left;margin-top: 50px;margin-bottom: 0px; padding-left: 80px;}
	.p33{text-align: center;margin-top: 70px;margin-bottom: 0px;}
	.p34{text-align: center;margin-top: 5px;margin-bottom: 0px;}
	.p35{text-align: center;margin-top: 5px;margin-bottom: 0px;}

	.ft8{font: bold 16px 'Arial';color: #ffffff;line-height: 19px;}
	.ft9{font: bold 16px 'Arial';color: #a3a6b4;line-height: 19px;}
	.ft16{font: 12px 'Verdana';color: #97B4D8;line-height: 14px;}
	.ft17{font: bold 18px 'Verdana';color: #18a850;line-height: 28px;}
	.ft18{font: bold 14px 'Verdana';color: #0b2240;line-height: 22px;}
	.ft19{font: 14px 'Verdana';color: #0b2240;line-height: 22px;}
	.ft20{font: bold 14px 'Arial';color: #4F6480;line-height: 22px;}

	.confirm{
		font-size: 16px; font-family: Helvetica, Arial, sans-serif; color: #ffffff; font-weight: bold; text-decoration: none; border-radius: 25px; background-color: #00A850; border: 3px solid #00A850; display: inline-block;padding: 9px 30px;
	}
	.notconfirm{
		font-size: 16px; font-family: Helvetica, Arial, sans-serif; color: #AFB1BE; font-weight: bold; text-decoration: none; border-radius: 25px;  border: 3px solid #AFB1BE; display: inline-block;padding: 9px 30px;
	}
</style>
</head>
<!--end::Head-->
<!--begin::Body-->
<body  id="kt_body"  class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading" style="background-color: #EEF0F8;" >
	<!--begin::Main-->
	<div class="d-flex flex-column flex-root">
		<!--begin::Login-->
		<div class="thank login login-1 login-signin-on d-flex flex-column flex-lg-row flex-column-fluid" id="kt_thankyou" style="">
			<!--begin::Aside-->
			<!--<div class="topright d-none d-lg-block"><img src="<?= base_url('custom/media/thankyou.PNG') ?>" class="thankyou-top-img" alt="" /></div>-->
			<!--begin::Aside-->
			<!--begin::Content-->
				<div class="login-content flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-20 mx-auto pagetop">

				<a href="#" class="text-center pb-20">
						<img src="<?= base_url('custom/media/logo.png') ?>" class="fenero-logo" alt="" />
					</a>
				<!--begin::Content body-->
				<div class="d-flex flex-column-fluid " >

					<!--begin::Signin-->
					<div class="login-form login-signin">
						<!--begin::Form-->
						<form class="form" method="post" action="<?php echo base_url('notusingfeneroservice') ?>/<?= base64_encode($id) ?>/<?= $key ?>"novalidate="novalidate" id="kt_thankyou_form">
							<!--begin::Title-->
							<div class="text-center">
								<?php if($message == 'authorised'){ 
									?>
								<div style="margin-left: 400px; margin-right: 400px; border-top: 5px solid #00a850; background-color: #FFFFFF;overflow: hidden;padding-left: 25px;padding-right: 25px;padding-bottom: 50px; padding-top: 50px; ">
									<P class="p28 ft17">Don’t require our help? Before you confirm please note...</P>
									<P class="p29 ft19">When you tick the box below you are advising us that you do not want Fenero’s assistance preparing your income tax return. However, it does not remove you from your obligation to file an income tax return with the Revenue Commissioners. You are legally required to file an income tax return and failure to do so may result in interest and penalties being charged.</P>
									<P class="p30 ft19">If you are unsure how to proceed we strongly recommend that you contact our team <SPAN class="ft18">incometax@fenero.ie </SPAN>or call <SPAN class="ft18">01 6877400 </SPAN></P>

									<P class="p30 ft19">If you are happy to proceed without Fenero’s assistance please tick the box below and confirm why you don’t want to avail of our service.</P>

									<div style="text-align: left;margin-top: 60px;margin-bottom: 0px; border-top: 2px solid #A3A6B4;">
									<div  class="p31 ft20" style="text-align: left;margin-top: 60px;margin-bottom: 0px; margin-left: 0px;"><input type="checkbox" id="CheckYes" name="CheckYes" class="CheckValidation" value="1" style="display: inline;">&nbsp;&nbsp;
									<p class="p31 ft20" style="display: inline;">I understand that I am legally required to ﬁle a tax return. Failure to do so may result in interest and penalties being charged to you by the Revenue Commissioners.</p>
									</div>
									</div>
									<div style="text-align: left;margin-top: 60px;margin-bottom: 0px;"><p style="font: bold 18px 'Arial';color: #0b2240;line-height: 28px;">Please select the reason why you do not wish to avail of our income tax service.</p></div>
									<div style="text-align: left;margin-top: 30px;margin-bottom: 0px;">
										<input type="radio" id="reason1" name="NotUsingFeneroReason" class="CheckValidation" value="have_accountant_who_prepare">
										<label for="reason1" class="ft19">I have an Accountant who is preparing my income tax return</label><br>
										<input type="radio" id="reason2" name="NotUsingFeneroReason" class="CheckValidation" value="preparing_myself">
										<label for="reason1" class="ft19">I am preparing my income tax return myself</label><br>
										<input type="radio" id="reason3" name="NotUsingFeneroReason" class="CheckValidation" value="other">
										<label for="reason3" class="ft19">Other (Please state reason)</label>
									</div>
									<div style="display:none; text-align: left;margin-top: 30px;margin-bottom: 0px;" id="ReasonDiv">
										<p style="font-size: 18px;color: #0b2240;line-height: 28px;"><b>Please state the reason.</b></p>
										<input type="text" class="form-control CheckValidation" name="NotUsingFeneroReasonOther" id="NotUsingFeneroReasonOther">
									</div>

									<P class="p32 ft9">
										<a href="<?= base_url('notusingfeneroservicecancel') ?>" style="font-size: 16px; font-family: Helvetica, Arial, sans-serif; color: #FFFFFF; font-weight: bold; text-decoration: none; border-radius: 25px;  border: 3px solid #AFB1BE; display: inline-block;padding: 9px 30px;background-color: #AFB1BE;" title="">CANCEL</a><SPAN style="padding-left:120px;"><SPAN class="ft8">
									<a href=""><input type="submit" value="CONFIRM" disabled="disabled" class="notconfirm" title="" id="YesConfirm"/></a></SPAN></SPAN></P>
								</div>								

								
							<?php }else if($message == 'Updated Successfuly!'){ ?>
								<h3 class="font-weight-bolder text-success font-size-h1-lg"><?=$message?></h3>
							<?php }else if($message == 'Cancelled'){?>
								<h3 class="font-weight-bolder text-success font-size-h1-lg"><?=$message?></h3>
							<?php }else if($error){ ?>
								<h3 class="font-weight-bolder text-danger font-size-h1-lg"><?=$error?></h3>
							<?php  } ?>
							</div><!-- <br><br><br>
							<div class="text-center">
								<h3 class="font-weight-bolder text-light font-size-h4-lg ">Don't forget, if you ever need help with myFeneroPSC,<br> give us a call 01-6877400
 
								</h3><br>
							</div> -->
							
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
				</div>
				<div style="text-align: center;margin-top: 0px;font: 12px 'Verdana';color: #97B4D8;line-height: 14px;">
									<P class="p33 ft16">© <NOBR>2001-<?=date('Y');?></NOBR> Fenero, All Rights Reserved.</P>
									<P class="p34 ft16">Fenero, Block D, Tyrrelstown Plaza, Dublin 15, D15 K4PY.</P>
				</div>
				<!--end::Content body-->
				<!--begin::Content footer-->
				<div class="d-flex justify-content-lg-start justify-content-center align-items-end py-7 py-lg-0">
					</div>
				<!--end::Content footer-->
			</div>
			<!--end::Content-->
		</div>
		<!--end::Login-->
	</div>
	<!--end::Main-->
	<script >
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
	<!--end::Global Theme Bundle-->
	<!--begin::Page Scripts(used by this page)-->

	<script type="text/javascript">
		$(document).on('click change', '.CheckValidation', function() {
        if($('#CheckYes').is(':checked') && $("input[name='NotUsingFeneroReason']:checked").val()){
        	if($("input[name='NotUsingFeneroReason']:checked").val() == 'other' && $('#NotUsingFeneroReasonOther').val() == ''){
        		$('#YesConfirm').prop('disabled', true);
	        	$('#YesConfirm').removeClass('confirm');
	            $('#YesConfirm').addClass('notconfirm');
        	}else{
	           	$('#YesConfirm').prop('disabled', false);
	           	$('#YesConfirm').removeClass('notconfirm');
	            $('#YesConfirm').addClass('confirm');
        	}
        }else{
        	$('#YesConfirm').prop('disabled', true);
        	$('#YesConfirm').removeClass('confirm');
            $('#YesConfirm').addClass('notconfirm');
        }  
    	});

    	
    	$('input[type="radio"]').click(function(){
	        var inputValue = $(this).attr("value");
	        if(inputValue == 'other'){
	        	$('#ReasonDiv').show();
	    	}else{
	    		$('#ReasonDiv').hide();
	    	}
    	});
	</script>

</body>
<!--end::Body-->
</html>
