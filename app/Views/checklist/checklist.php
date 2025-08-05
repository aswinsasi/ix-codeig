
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
	<link href="<?= base_url('custom/css/modern.css') ?>" rel="stylesheet" type="text/css" />
	<link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>" />
	<style>
		@media screen and (max-width: 481px){
	  		.sv_image_image{
				height: 100px !important;
			}
		}

		.errorMessage {
		    text-align: center;
		    color: red;
		    font-weight: 600;
		    min-height: 300px;
		}
		.topbar-item {
			display: none !important;
		}
		.sv-body--empty{
			text-align: center;
    		color: red;
		}
		.sv-btn{
			background-color: #00A850 !important;
		}
	</style>
	
</head>
<!--end::Head-->
<!--begin::Body-->
<body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading" style="background-color: #EEF0F8;">
	<!--begin::Main-->
	<div class="d-flex flex-column flex-root">
		<!--begin::Login-->
		<div style="text-align: center; margin-bottom: 60px;">
		<a href="#" class="text-center pb-12 pt-10">
						<img src="<?= base_url('custom/media/logo.png') ?>" class="fenero-logo" alt="" />
		</a>
		</div>
		<div class="thank login login-1 login-signin-on d-flex flex-column flex-lg-row flex-column-fluid" id="kt_thankyou" >
			<!--begin::Content-->
			<div class="login-container order-2 order-lg-1 d-flex flex-center flex-row-fluid px-7 pt-lg-0 pb-lg-0 pt-4 pb-6 bg-white outside-panel">
				<!--begin::Wrapper-->
				<div class="login-content d-flex flex-column login-Panel-Custom">
					<!--begin::Logo-->					
					
					<?php helper('cookie'); ?>		
					<!--begin::Signin-->
					<div class="login-form">
						<input type="hidden" name="ChecklistYear" id="ChecklistYear" value="<?=$QuestionYear?>">
						<input type="hidden" name="ChecklistQuestionareId_FK" id="ChecklistQuestionareId_FK" value="<?=$QuestionId?>">
						
						<div id="surveyContainer" style="margin-left: 400px; margin-right: 400px; border-top: 5px solid #00a850; background-color: #FFFFFF;">

							<?php if($error){ ?>
								<p class="errorMessage">
									<?php if($error == 'Unauthorised'){ echo "This link is invalid now."; }else{ echo $error; } ?>
								</p>
							<?php } ?>
							
						</div>
					</div>
					<!--end::Signin-->
				</div>
				<!--end::Wrapper-->
			</div>
			<!--begin::Content-->
			
		</div>
		<div style="text-align: center;margin-top: 70px;font: 12px 'Verdana';color: #97B4D8;line-height: 14px;">
			<P class="p33 ft16">© <NOBR>2001-<?=date('Y');?></NOBR> Fenero, All Rights Reserved.</P>
			<P class="p34 ft16">Fenero, Block D, Tyrrelstown Plaza, Dublin 15, D15 K4PY.</P>
		</div>
		<!--end::Login-->
	</div>
	<!--end::Main-->
	<script
	  src="https://code.jquery.com/jquery-3.5.1.min.js"
	  integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0="
	  crossorigin="anonymous"></script>

	  
	  <script src="<?= base_url('assets/js/scripts.bundle.js') ?>"></script>
	  <script src="<?=base_url('custom/js/globals.js') ?>"></script>
	  

      
      <script src="<?=base_url('custom/js/survey/survey.dist.jquery.js') ?>"></script>
      <script src="<?=base_url('custom/js/survey/polyfills.umd.js') ?>"></script>
      <script src="<?=base_url('custom/js/survey/jspdf.umd.min.js') ?>"></script>
      <script src="<?=base_url('custom/js/survey/survey.jquery.min.js') ?>"></script>
      <script src="<?=base_url('custom/js/survey/survey.pdf.min.js') ?>"></script>

    
	<script>

		Survey.StylesManager.applyTheme("modern");		
		var surveyJSON = <?=$Question?>

		function JointAssessmentValidator(params) {
		  if((params[1] == 'Married' && params[2].split('-')[0] != '<?=$QuestionYear?>') || (params[1] == 'Married' && params[2].split('-')[0] == '<?=$QuestionYear?>' && params[0] != 'Joint_assessment') || (params[1] != 'Married')) {
		  	  return 1;
		  }else{
		  	 return 0;
		  }
		}
		 
		Survey.FunctionFactory.Instance.register("JointAssessmentValidator", JointAssessmentValidator);
				
		function sendDataToServer(survey,isCompleted) {
		    //send Ajax request to your web server.
		    //alert("The results are:" + JSON.stringify(survey.data));
		    var pageNo 						= 	survey.currentPageNo;
		    var ChecklistYear 				= 	'<?=$QuestionYear?>';
		    var ChecklistQuestionareId_FK 	= 	'<?=$QuestionId?>';
		    var ChecklistReturnId_FK 		= 	'<?=$ReturnId?>';
		    var dataJson        			=   {
	    		'ChecklistAnswersJson'			: JSON.stringify(survey.data),
	    		'ChecklistYear'					: ChecklistYear,
	    		'ChecklistQuestionareId_FK'		: ChecklistQuestionareId_FK,
	    		'ChecklistReturnId_FK'			: ChecklistReturnId_FK,
	    		'isCompleted' 					: isCompleted,
	    		'LastVisitedPage' 				: pageNo
	    	};
		    $.ajax({
			    url								:   '<?=base_url()?>/checklist/saveData',
			    type							:   'POST',
			    dataType						:   'json',
			    async							:   true,
			    data							: 	dataJson,

			    success: function(data, status){ 
			    	
			    	if(data.status == 1 && isCompleted == 1){
						toasterSuccess("Checklist  submitted successfully!");
					}else if(data.status == 1){
					}else{
						toasterError(data.message);
						$("#surveyContainer").html('<p class="errorMessage"">'+data.message+'</p>');
					}
				},
			    error : function(xhr, textStatus, errorThrown) {
			    	toasterError("Failed to submit checklist!'");
			    }
			});
		}

		

		var survey 						= 	new Survey.Model(surveyJSON);
		survey.data 					= 	<?php echo ($answers)? $answers : 0;?>; 
		survey.currentPageNo 			= 	<?php echo ($pageNo)? $pageNo : 0;?>;
		survey.sendResultOnPageNext 	= 	true;
		

		survey.onCurrentPageChanging.add(function (survey, options) {

			if(options.newCurrentPage == 'Terms_condition_NO'){

				survey.completeText = 'Confirm';
				survey.pagePrevText = 'Cancel';
				survey.showPreviewBeforeComplete = 'noPreview';
				survey.render();

				survey.completedHtml 			= '<div style="text-align : center;width:100%"> Thank You For Completing Checklist Survey !! </div><br><div style="text-align : center;width:100%"></div>';	
			}else{
				survey.completedHtml 			= '<div style="text-align : center;width:100%"> Thank You For Completing Checklist Survey !! </div><br><div style="text-align : center;width:100%"><button id="saveToPDFbtn" style="padding: 0.2em 0.686em 0.2em !important; font-size: 0.686em !important;" class="sv-btn" onclick="saveSurveyToPdf()">Save to PDF</button></div>';
			}	
			
			if(options.newCurrentPage == 'Last_Page_27'){

		    	survey.showPreviewBeforeComplete = 'showAnsweredQuestions';
		    	survey.render();  
		   }

		});	

        survey.completedHtml 			= '<div style="text-align : center;width:100%"> Thank You For Completing Checklist Survey !! </div><br><div style="text-align : center;width:100%"><button id="saveToPDFbtn" style="padding: 0.2em 0.686em 0.2em !important; font-size: 0.686em !important;" class="sv-btn" onclick="saveSurveyToPdf()">Save to PDF</button></div>';
		
		<?php
		
			if($isCompleted){
				echo "survey.mode = 'display';";
			}
			
		?>

	

function saveSurveyToPdf() {	
	var pdfWidth = survey.pdfWidth || 210;
    var pdfHeight = survey.pdfHeight || 297;
    var options = {
        fontSize: 14,
        margins: {
            left: 10,
            right: 10,
            top: 10,
            bot: 10
        },
        format: [pdfWidth, pdfHeight],
        htmlRenderAs:'Null',
        //compress: true
    };
    var surveyPDF = new SurveyPDF.SurveyPDF(surveyJSON, options);
    surveyPDF.data = survey.data;
    surveyPDF.save('surveyResult.pdf');
}


		survey.onPartialSend.add(function (survey) {
		  sendDataToServer(survey,0);
		});
		survey.onComplete.add(function (survey, options) {
		  sendDataToServer(survey,1);
		});
		<?php 
			if($error == ''){
		?>
		$("#surveyContainer").Survey({
		    model: survey      
		});
		<?php
		}
		?>

	</script>
</body>
<!--end::Body-->
</html>
