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
	.p28{text-align: center;margin-top: 20px;margin-bottom: 0px;}
	.p29{text-align: left;margin-top: 0px;margin-bottom: 0px;}
	.p30{text-align: left;margin-top: 0px;margin-bottom: 0px;}
	.p31{text-align: left;margin-bottom: 0px; }
	.p32{margin-top: 0px;margin-bottom: 10px; margin-right: auto;margin-left: auto; width:366px; }
	.p33{text-align: center;margin-top: 70px;margin-bottom: 0px;}
	.p34{text-align: center;margin-top: 5px;margin-bottom: 0px;}
	.p35{text-align: center;margin-top: 5px;margin-bottom: 0px;}
	.p36{margin-top: 0px;margin-bottom: 0px; margin-right: auto;margin-left: auto; width:366px; }

	.ft8{font:  8px 'Verdana';color: #79C697;line-height: 19px;}
	.ft9{font: bold 14px 'Verdana';color: #009339;line-height: 19px;}

	.ft16{font: 12px 'Verdana';color: #97B4D8;line-height: 14px;}
	.ft17{font: bold 18px 'Verdana';color: #FF0000;line-height: 28px;}
	.ft18{font: bold 14px 'Verdana';color: #0b2240;line-height: 22px;}
	.ft19{font:  14px 'Verdana';color: #7F7F7F;line-height: 22px;}
	.ft20{font:  bold 15px 'Verdana';color: #009339;line-height: 22px;}
	.ft21{font:  13px 'Verdana';color: #7F7F7F;line-height: 22px;}
	.ft21Black{font:  13px 'Verdana';color: #000000;line-height: 22px;}
	.ft15Black{font:  15px 'Verdana';color: #000000;line-height: 22px;}
	.ft22Black{font: bold 20px 'Verdana';color: #000000;line-height: 28px;}
	.ft22Green{font: bold 20px 'Verdana';color: #009339;line-height: 28px;}

	.confirm{
		font-size: 16px; font-family: Helvetica, Arial, sans-serif; color: #ffffff; font-weight: bold; text-decoration: none; border-radius: 25px; background-color: #00A850; border: 3px solid #00A850; display: inline-block;padding: 9px 30px;
	}
	.notconfirm{
		font-size: 16px; font-family: Helvetica, Arial, sans-serif; color: #AFB1BE; font-weight: bold; text-decoration: none; border-radius: 25px;  border: 3px solid #AFB1BE; display: inline-block;padding: 9px 30px;
	}

	.filePayBtn{
		font-size: 14px; font-family: Helvetica, Arial, sans-serif; background-color: #F7F7F7;border-radius: 8px;border-top: 2px solid #BDBFC9; border-bottom: 2px solid #BDBFC9; border-right: 2px solid #BDBFC9; border-left: 2px solid #BDBFC9;color: #7E8299 !important; display: inline-block;padding: 4px 25px;
	}

	.fileOnlyBtn{
		font-size: 14px; font-family: Helvetica, Arial, sans-serif; background-color: #F7F7F7;border-radius: 8px;border-top: 2px solid #BDBFC9; border-bottom: 2px solid #BDBFC9; border-right: 2px solid #BDBFC9; border-left: 2px solid #BDBFC9;color: #7E8299 !important; display: inline-block;padding: 4px 25px;
	}

	.filePayBtnActive{
		font-size: 14px; font-family: Helvetica, Arial, sans-serif; background-color: #ECFFF3;border-radius: 8px;border-top: 2px solid #00A850; border-bottom: 2px solid #00A850; border-right: 2px solid #00A850; border-left: 2px solid #00A850;color: #00A850 !important; display: inline-block;padding: 4px 25px;
	}

	.fileOnlyBtnActive{
		font-size: 14px; font-family: Helvetica, Arial, sans-serif; background-color: #ECFFF3;border-radius: 8px;border-top: 2px solid #00A850; border-bottom: 2px solid #00A850; border-right: 2px solid #00A850; border-left: 2px solid #00A850;color: #00A850 !important; display: inline-block;padding: 4px 25px;
	}

	.errorCheckbox{
	  outline: 2px solid #FF0000;
	}

	.filePayBtn:hover {
	color: #7E8299 !important;
	}
	.filePayBtnActive:hover {
	color: #00A850 !important;
	}
	.fileOnlyBtn:hover {
	color: #7E8299 !important;
	}
	.fileOnlyBtnActive:hover {
	color: #00A850 !important;
	}
	@media (max-width: 991.98px){
		.detailBox{
			width:95% !important;
		}
	}
	.errorAmount{
    border: #C00 2px solid !important;
    border-radius: 5px;
	}
</style>
</head>
<!--end::Head-->
<!--begin::Body-->
<?php 



?>
<body  id="kt_body"  class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading" style="background-color: #EEF0F8;" >
	<!--begin::Main-->
	<div class="d-flex flex-column flex-root">
		<!--begin::Login-->
		<div class="thank login login-1 login-signin-on d-flex flex-column flex-lg-row flex-column-fluid" id="kt_thankyou" style="">
			<!--begin::Aside-->
			
			<!--begin::Aside-->
			<!--begin::Content-->
				<div class="login-content flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-20 mx-auto">

				<a href="#" class="text-center pb-20">
						<img src="<?= base_url('custom/media/logo.png') ?>" class="fenero-logo" alt="" />
					</a>
				<!--begin::Content body-->
				<div class="d-flex flex-column-fluid " >

					<!--begin::Signin-->
					<div class="login-form login-signin">
						<!--begin::Form-->
						<form class="form" method="post" id="kt_thankyou_form">
							<!--begin::Title-->
							<div class="text-center">
								
								<div class="ApproveConfirm" style="margin: 0px auto; background-color: #FFFFFF;overflow: hidden;padding-left: 25px;padding-right: 25px;padding-bottom: 50px; padding-top: 50px;border-radius: 10px; width:65%">
									<?php if($message == 'authorised'){
									$ReturnYearPlus 	=	$ReturnYear+1; 
									?>
									<P class="p28 ft22Black">File Your Tax Return</P>
									<?php 
									if(($NetPositionReview != '' && $NetPositionReview == 'Payment Required') || ($NetPositionReview == '' && $OutComeType == 'Liability')){ ?>
									<P class="p29 ft19 text-center" style="margin-bottom: 10px;">Please choose an option below for filing your Tax Return. </P>
									<?php }else if(($NetPositionReview != '' && $NetPositionReview == 'Refund Due') || ($NetPositionReview == '' && $OutComeType == 'Refund')){ ?>
									<P class="p29 ft19 text-center" style="margin-bottom: 10px;">Please review the details below before instructing us to file your tax return.</P>
									<?php }else if(($NetPositionReview != '' && $NetPositionReview == 'Payment Not Required') || ($NetPositionReview == '' && $OutComeType == 'NoLiRe')) {?>
									<P class="p29 ft19 text-center" style="margin-bottom: 10px;margin-left: auto;margin-right: auto; width:60%">Although you have no liability or refund, your tax return still must be filed before the deadline to avoid late fees or penalties.</P>
									<?php 
									}?>
									<br>
									<?php if(($NetPositionReview != '' && $NetPositionReview == 'Payment Required') || ($NetPositionReview == '' && $OutComeType == 'Liability')) { ?>								
									<a href="#" id="filePayBtnID" class="filePayBtn"><img src="<?= base_url('custom/media/icon-grey-file-euro.svg') ?>"/>&nbsp;&nbsp;File & Pay&nbsp;&nbsp;</a>
									&nbsp;&nbsp;&nbsp;&nbsp;
									<a href="#" id="fileOnlyBtnID" class="fileOnlyBtn"><img src="<?= base_url('custom/media/icon-grey-file.svg') ?>"/>&nbsp;&nbsp;File Only&nbsp;&nbsp;</a>									
								    <?php } ?>

								    <?php if($NetPositionReview != '') { ?>
									<div class="FilePayDetail detailBox" style="box-shadow: 0 4px 8px 0 rgb(0 0 0 / 15%), 0 4px 8px 0 rgb(0 0 0 / 15%);border: 0px;border-radius: 10px !important;margin: 20px auto; padding: 15px 20px;display: none; width:366px;">
										<div id="FilePayStep1">
											<p class="p30 ft9" style="margin-bottom: 20px !important;">Step 1 of 2</p>
											<p class="p30 ft20" style="margin-bottom:10px;color: black !important;">Summary of Tax Position:</p>
											<div class="row" style="margin-bottom: 10px !important;">
												<div class="col-md-8"><p class="p29 ft21Black" style="font-weight: 500;"><?=$ReturnYear;?> Tax Liability</p></div>
												<div class="col-md-4" ><p class="p29 ft21Black" style="text-align: right !important;"><?=$ReturnOutcomeAmount2?number_format($ReturnOutcomeAmount2,2):'';?></p></div>
											</div>
											<div class="row" style="margin-bottom: 10px !important;">
												<div class="col-md-8"><p class="p29 ft21Black" style="font-weight: 500">Preliminary Tax Paid</p></div>
												<div class="col-md-4"><p class="p29 ft21Black" style="text-align: right !important;"><?=$PreliminaryTaxReview?number_format($PreliminaryTaxReview,2):'';?></p></div>
											</div>
											<div class="row" style="margin-bottom: 10px !important;">
												<div class="col-md-8"><p class="p29 ft21Black" style="font-weight: 500"><?=$ReturnYear;?> Balance of Tax Payable</p></div>
												<div class="col-md-4" ><p class="p29 ft21Black" style="text-align: right !important;"><?=$BalanceTaxPayableReview?number_format($BalanceTaxPayableReview,2):'';?></p></div>
											</div>
											<div class="row" style="margin-bottom: 10px !important;">
												<div class="col-md-8"><p class="p29 ft21Black" style="font-weight: 500">Preliminary Tax for <?=$ReturnYear+1;?> Due</p></div>
												<div class="col-md-4"><p class="p29 ft21Black" style="text-align: right !important;"><?=$PreliminaryTaxNextReview?number_format($PreliminaryTaxNextReview,2):'';?></p></div>
											</div>
											<hr style="margin-top:0rem; margin-bottom: 0.3rem;">
											<div class="row" style="">
												<div class="col-md-8" style=""><p class="p29 ft21" style="font-weight: 500;color:#0860E4 !important">Total Payment Due to Revenue</p></div>
												<div class="col-md-4" style="color:#0860E4 !important; text-align: right !important; "><?=$TotalPaymentDueRevenueReview?number_format($TotalPaymentDueRevenueReview,2):'';?></div>
											</div>
											<hr style="margin-top:0.3rem; margin-bottom: 0rem;">
											<p class="p30 ft22Black" style="margin-top: 20px !important;">Payment Instruction:</p>
											<p class="p29 ft21Black" style="margin-bottom:10px"><b>I want Fenero to instruct Revenue to:</b></p>
											<div class="row" style="text-align: left;margin-bottom: 0px; ">
												<div  class="col-md-1 p31 ft20" style="text-align: left;margin-bottom: 0px; margin-left: 0px;"><input type="radio"  name="payMethod" class="step1Input" value="0" style="display: inline;"></div>
												<div class="col-md-11">
												<p class=" p29 ft21Black" style="display: inline;">Take full payment of the amount due, as above</p>
												</div>
											</div>
											<div class="row" style="text-align: left;margin-bottom: 0px; ">
												<div  class="col-md-1 p31 ft20" style="text-align: left;margin-bottom: 0px; margin-left: 0px;"><input type="radio"  name="payMethod" class="step1Input" value="1" style="display: inline;"></div>
												<div class="col-md-11">
												<p class=" p29 ft21Black" style="display: inline;">Take payment of a different amount, as entered in the box below</p>
												</div>
											</div>
											<div class="row" style="text-align: left;margin-bottom: 20px;margin-top: 10px; ">
												<div  class="col-md-3"></div>
												<div  class="col-md-6 p31 ft20" style="text-align: left;margin-bottom: 0px; margin-left: 0px;"><input type="text" name="FileAndPayAlternateAmount" id="FileAndPayAlternateAmount" class="step1Input form-control" style="display: inline;width: 100%;border: 3px solid #E4E6EF;"></div>
												<div class="col-md-3"></div>
											</div>
											<p class="p29 ft21" style="color:red !important"><b>Warning:</b> Failure to pay the full balance owed, including preliminary tax amounts, may result in Revenue charging interest on the underpayment. Furthermore, if you have a liability next year, it is within Revenue's power to demand any amounts owed immediately upon the submission of your tax return, notwithstanding the legislated deadline.</p>
											<br>
											<div>
												<input type="button"  id="NextStep" data-val="NextStep" disabled="disabled" class="NextStepCls notconfirm" value="Next Step" >
											</div>
										</div>
										<div id="FilePayStep2" style="display: none;">
											<p class="p30 ft8"><b>YOU SELECTED</b></p>
											<p class="p30 ft20" style="margin-bottom:10px">File & Pay My Tax Return</p>
											<p class="p30 ft9">Step 2 of 2</p>
											<p class="p29 ft21" style="font-weight: 500">We will file your return with Revenue and instruct them to debit the liability from your account on the date you enter below. You can enter any date up to and including 31st October <?=$ReturnYearPlus;?></p>
											<br>
											<div class="row">
												<div class="col-md-5"><p class="p29 ft21Black"><b>Payment date:</b></p></div>
												<div class="col-md-7"><input type="text" name="PaymentDate" id="PaymentDate" class="form-control CheckValidation" readonly>
												</div>
											</div>
											<br>
											<p class="p29 ft21Black" style="margin-bottom: 10px;"><b>Payment method</b></p>
											<p class="p29 ft21Black"><b>IBAN : </b><?=$BankIBAN;?></p>
											<p class="p29 ft21Black"><b>BIC : </b><?=$BankBIC;?></p>
											<br>
											<p class="p29 ft21"><b>Change Bank Account?</b> If you wish for your payment to be made from an alternative bank account (or no bank account details are displayed) please email <a href="mailto:incometax@fenero.ie">incometax@fenero.ie</a> with the account details you wish to use for payment after clicking “File & Pay”.</p>
											<br>
											<div>
												<input type="button" class="notconfirm approveBtn" data-val="File & Pay" disabled="disabled" value="File & Pay" id="FilePay">
												
											</div>
										</div>
									</div>
									<?php }else{
									?>
										<div class="FilePayDetail detailBox" style="box-shadow: 0 4px 8px 0 rgb(0 0 0 / 15%), 0 4px 8px 0 rgb(0 0 0 / 15%);border: 0px;border-radius: 10px !important;margin: 20px auto; padding: 15px 20px;display: none; width:366px;">
										<p class="p30 ft8"><b>YOU SELECTED</b></p>
										<p class="p30 ft20" style="margin-bottom:10px">File & Pay My Tax Return</p>
										<p class="p29 ft21" style="font-weight: 500">We will file your return with Revenue and instruct them to debit the liability from your account on the date you enter below. You can enter any date up to and including 31st October <?=$ReturnYearPlus;?></p>
										<br>
										<div class="row">
											<div class="col-md-5"><p class="p29 ft21Black"><b>Payment date:</b></p></div>
											<div class="col-md-7"><input type="text" name="PaymentDate" id="PaymentDate" class="form-control CheckValidation" readonly>
											</div>
										</div>
										<br>
										<p class="p29 ft21Black" style="margin-bottom: 10px;"><b>Payment method</b></p>
										<p class="p29 ft21Black"><b>IBAN : </b><?=$BankIBAN;?></p>
										<p class="p29 ft21Black"><b>BIC : </b><?=$BankBIC;?></p>
										<br>
										<p class="p29 ft21"><b>Change Bank Account?</b> If you wish for your payment to be made from an alternative bank account (or no bank account details are displayed) please email <a href="mailto:incometax@fenero.ie">incometax@fenero.ie</a> with the account details you wish to use for payment after clicking “File & Pay”.</p>
										<br>
										<div>
											<input type="button" class="notconfirm approveBtn" data-val="File & Pay" disabled="disabled" value="File & Pay" id="FilePay">
											
										</div>
										</div>
									<?php
									} 
									?>
									<div class="FileOnlyDetail detailBox" style="box-shadow: 0 4px 8px 0 rgb(0 0 0 / 15%), 0 4px 8px 0 rgb(0 0 0 / 15%);border: 0px;border-radius: 10px !important;margin: 20px auto; padding: 15px 20px;display: none;width:366px;">
										<p class="p30 ft8"><b>YOU SELECTED</b></p>
										<p class="p30 ft20" style="margin-bottom:10px">File My Tax Return Only</p>
										<p class="p29 ft21">We will file your return with Revenue without payment.</p>
										<br>
										<p class="p29 ft15Black"><b>You Must</b> arrange to pay the liability to revenue on or before <b>31st October</b> to avoid interest and late fees</p>
										<br>
										<div class="row" style="text-align: left;margin-bottom: 0px; ">
											<div  class="col-md-1 p31 ft20" style="text-align: left;margin-bottom: 0px; margin-left: 0px;"><input type="checkbox" id="CheckYes" name="CheckYes" class="CheckValidationCheck" value="1" style="display: inline;"></div>
											<div class="col-md-11">
											<p class=" p29 ft21Black" style="display: inline;">I understand that I am legally required to ﬁle a tax return. Failure to do so may result in interest and penalties being charged to you by the Revenue Commissioners.</p>
											</div>
										</div>
										<br>
										<div>
											<input type="button"  id="FileOnly" data-val="File Only" class="approveBtn notconfirm" value="File Only" >
										</div>										
									</div>

									<?php if(($NetPositionReview != '' && $NetPositionReview == 'Refund Due') || ($NetPositionReview == '' && $OutComeType == 'Refund')){ ?>
									<div class="FileDetail detailBox" style="box-shadow: 0 4px 8px 0 rgb(0 0 0 / 15%), 0 4px 8px 0 rgb(0 0 0 / 15%);border: 0px;border-radius: 10px !important;margin: 20px auto; padding: 15px 20px;width:366px;">
										<p class="p30 ft20">File Your Tax Return</p>
										<p class="p29 ft21">We will file your return with Revenue and instruct them to make refund to the account below.</p>
										<br>
										<p class="p29 ft21"><b>IBAN :</b> <?=$BankIBAN;?></p>
										<p class="p29 ft21"><b>BIC :</b> <?=$BankBIC;?></p>
										<br>
										<p class="p29 ft21"><b>Change Bank Account?</b> If you wish for your refund to be made to an alternative bank account (or no bank account details are displayed) please email <a href="mailto:incometax@fenero.ie">incometax@fenero.ie</a> with the account details you wish to use after clicking “File Return”.</p>
										<br>
										<div>
											<input type="button"  id="FileReturn" data-val="File Return" class="approveBtn confirm" value="File Return" >
										</div>										
									</div>
									<?php }
									 if(($NetPositionReview != '' && $NetPositionReview == 'Payment Not Required') || ($NetPositionReview == '' && $OutComeType == 'NoLiRe')){ ?>
									<div class="FileNoLiReDetail detailBox" style="box-shadow: 0 4px 8px 0 rgb(0 0 0 / 15%), 0 4px 8px 0 rgb(0 0 0 / 15%);border: 0px;border-radius: 10px !important;margin: 20px auto; padding: 15px 20px;width:366px;">
										<p class="p30 ft20">File Your Tax Return</p>
										<p class="p29 ft21">Click the button below to confirm you would like Fenero to file your tax return.</p>
										<br>
										<br>
										<br>
										<br>
										<br>										
										<div>
											<input type="button"  id="FileReturn" data-val="File Return NoLiRe" class="approveBtn confirm" value="File Return" >
										</div>										
									</div>
									<?php }

									}else{
									?>
									<P class="p28 ft17 text-center"><?=$error;?></P>
									<?php
									} ?>
								</div>								


							
							</div>
							<div class="ApprovedSuccess" style="margin: 0px auto; background-color: #FFFFFF;overflow: hidden;padding-left: 25px;padding-right: 25px;padding-bottom: 50px; padding-top: 50px;border-radius: 10px;display: none; width:900px">

							</div>
							<!--end::Action-->
						</form>
						<!--end::Form-->
					</div>
					<!--end::Signin-->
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
    <?php if(isset($id)){
    ?> 
		var RETURNS_ID = <?=$id;?>;
		var NxttaxYear    = <?=$ReturnYear;?>;
		 NxttaxYear += 1;
		var EndDate    =  NxttaxYear+'-10-31';
		var key = '<?=$key;?>';
		var HOST_URL = "<?=base_url()?>";
	<?php } ?>
	</script>

	<!--begin::Global Theme Bundle(used by all pages)-->
	<script src="<?= base_url('assets/plugins/global/plugins.bundle.js') ?>"></script>
	<script src="<?= base_url('assets/plugins/custom/prismjs/prismjs.bundle.js') ?>"></script>
	<script src="<?= base_url('assets/js/scripts.bundle.js') ?>"></script>
	<script src="<?= base_url('custom/js/globals.js') ?>"></script>
	<!--end::Global Theme Bundle-->
	<!--begin::Page Scripts(used by this page)-->

	<script type="text/javascript">
		$(document).on('change', '.CheckValidation', function() {
        if($(this).val() != ''){
           	$('#FilePay').prop('disabled', false);
           	$('#FilePay').removeClass('notconfirm');
            $('#FilePay').addClass('confirm');
        }else{
        	$('#FilePay').prop('disabled', true);
        	$('#FilePay').removeClass('confirm');
            $('#FilePay').addClass('notconfirm');
        }  
    	});

		$(document).on('click', '#filePayBtnID', function() {
			$(this).removeClass('filePayBtn');
			$(this).addClass('filePayBtnActive');
			$('#fileOnlyBtnID').removeClass('fileOnlyBtnActive');
			$('#fileOnlyBtnID').addClass('fileOnlyBtn');
			$(this).html('<img src="<?= base_url('custom/media/icon-green-file-euro.svg') ?>"/>&nbsp;&nbsp;File & Pay&nbsp;&nbsp;');
			$('#fileOnlyBtnID').html('<img src="<?= base_url('custom/media/icon-grey-file.svg') ?>"/>&nbsp;&nbsp;File Only&nbsp;&nbsp;');
			$('.FilePayDetail').show();
			$('#FilePayStep1').show();
			$('#FilePayStep2').hide();
			$('.FileOnlyDetail').hide();
		});

		$(document).on('click', '#fileOnlyBtnID', function() {
			$(this).addClass('fileOnlyBtnActive');
			$(this).removeClass('fileOnlyBtn');
			$('#filePayBtnID').addClass('filePayBtn');
			$('#filePayBtnID').removeClass('filePayBtnActive');
			$(this).html('<img src="<?= base_url('custom/media/icon-green-file.svg') ?>"/>&nbsp;&nbsp;File Only&nbsp;&nbsp;');
			$('#filePayBtnID').html('<img src="<?= base_url('custom/media/icon-grey-file-euro.svg') ?>"/>&nbsp;&nbsp;File & Pay&nbsp;&nbsp;');
			$('.FilePayDetail').hide();
			$('.FileOnlyDetail').show();
		});

		
		$(document).on('click', '#CheckYes', function() {
			$('#CheckYes').removeClass('errorCheckbox');
			if($('#CheckYes').prop('checked') == true){
				$('#FileOnly').removeClass('notconfirm');
				$('#FileOnly').addClass('confirm');				
			}else{
				$('#FileOnly').addClass('notconfirm');
				$('#FileOnly').removeClass('confirm');
			}
			return;
		});
    	
    	$(document).on('click', '.approveBtn', function() {
    		var ApprovalType = $(this).attr('data-val');
    		var PaymentDate  = '';
    		var FileAndPayApprovalType 		=  '';
    		var FileAndPayAlternateAmount 	=  '';
    		if(ApprovalType == 'File & Pay'){
    		    PaymentDate	 = $('#PaymentDate').val();
    		    FileAndPayApprovalType 		= $('input[name="payMethod"]:checked').val()
    		    FileAndPayAlternateAmount	= $('#FileAndPayAlternateAmount').val();
    		}
    		if(ApprovalType == 'File Only'){
    			if($('#CheckYes').prop('checked')!=true){
					$('#CheckYes').addClass('errorCheckbox');
					return;
				}
    		}

    		var dataJson        = {   
                              'Id'                  : RETURNS_ID,
                              'key'  			    : key,
                              'ApprovalType'		: ApprovalType,
                              'PaymentDate'			: PaymentDate,
                              'FileAndPayApprovalType' 		: FileAndPayApprovalType,
                              'FileAndPayAlternateAmount' 	: FileAndPayAlternateAmount
                          }; 

		    AjaxHandler('approvedSuccess', 'POST', 'json',dataJson, function(data,status,params){
		        if(data.status == 1){
		        	$('.ApproveConfirm').hide();
		        	$('.ApprovedSuccess').show();
		        	$('.ApprovedSuccess').html(data.data);
		        }else{
		        	$('.ApproveConfirm').hide();
		        	$('.ApprovedSuccess').show();
		        	$('.ApprovedSuccess').html(data.data);
		        }
		    }); 
    	});

    	
        $(document).on('change keyup', '.step1Input', function() {
        	var payMethod = $('input[name="payMethod"]:checked').val();
        	var FileAndPayAlternateAmount = $('#FileAndPayAlternateAmount').val();
        	if(FileAndPayAlternateAmount != '' && payMethod != 0){
					//if(!FileAndPayAlternateAmount.match(new RegExp(/^[+]?(?:\d{1,3}(?:,\d{3})*(?:\.\d*)?|\d*\.\d+|\d+)$/))){//accept comma
					//if(!FileAndPayAlternateAmount.match(new RegExp(/^[+]?(?:[0-9]+(?:\.[0-9]*)?|\.[0-9]+)$/))){
					//if(!FileAndPayAlternateAmount.match(new RegExp(/^[+]?(?:\d{1,3}(?:,\d{3})*(?:,\d+)?|\d*,\d+|\d+(?:,\d*)*)$/))){
					if(!FileAndPayAlternateAmount.match(new RegExp(/^[+]?\d+(,\d*)*(?:\.\d*)?$/))){						
						$('#FileAndPayAlternateAmount').addClass('errorAmount');
						$('#NextStep').removeClass('confirm');
						$('#NextStep').addClass('notconfirm');
						$('#NextStep').prop('disabled', true);		
						return;
					}else{						
						$('#FileAndPayAlternateAmount').removeClass('errorAmount');
						$('#NextStep').removeClass('notconfirm');
						$('#NextStep').addClass('confirm');	
						$('#NextStep').prop('disabled', false);							
					}
			}else{
				$('#FileAndPayAlternateAmount').removeClass('errorAmount');
			}

			if(payMethod ==''){
			}else if(payMethod == 0 || (payMethod == 1 &&  FileAndPayAlternateAmount != '')){
				if(payMethod == 0){
					$('#FileAndPayAlternateAmount').val('');
				}
				
				$('#NextStep').removeClass('notconfirm');
				$('#NextStep').addClass('confirm');	
				$('#NextStep').prop('disabled', false);	

			}else{
				$('#NextStep').removeClass('confirm');
				$('#NextStep').addClass('notconfirm');
				$('#NextStep').prop('disabled', true);		
			}
		});

		$(document).on('click', '#NextStep', function() {
			$('#FilePayStep1').hide();
		    $('#FilePayStep2').show();
		});

	
		$('#PaymentDate').datepicker({
        templates   :   DATE_ARROWS,
        format      :   DATE_FORMAT,
        autoclose   :   true,
        startDate: new Date(),
    	endDate: new Date(EndDate),
        });
  
	</script>

</body>
<!--end::Body-->
</html>
