"use strict";
// Class definition
var _offcanvasObject;
var CreateFormControl = function() {
    // Private properties
    var _element;  
    var _init = function() {
        var header = KTUtil.find(_element, '.offcanvas-header');
        var content = KTUtil.find(_element, '.offcanvas-content');

        _offcanvasObject = new KTOffcanvas(_element, {
            overlay: true,
            baseClass: 'offcanvas',
            placement: 'right',
            closeBy: 'kt_create_form_close',
            toggleBy: 'kt_create_contact_toggle_unused'
        });
 
       

        KTUtil.scrollInit(content, {
            disableForMobile: true,
            resetHeightOnDestroy: true,
            handleWindowResize: true,
            height: function() {
                var height = parseInt(KTUtil.getViewPort().height);

                if (header) {
                    height = height - parseInt(KTUtil.actualHeight(header));
                    height = height - parseInt(KTUtil.css(header, 'marginTop'));
                    height = height - parseInt(KTUtil.css(header, 'marginBottom'));
                }

                if (content) {
                    height = height - parseInt(KTUtil.css(content, 'marginTop'));
                    height = height - parseInt(KTUtil.css(content, 'marginBottom'));
                }

                height = height - parseInt(KTUtil.css(_element, 'paddingTop'));
                height = height - parseInt(KTUtil.css(_element, 'paddingBottom'));

                height = height - 2;

                return height;
            }
        });

         $('.clsBtnOpenForm').click(function(){
            refreshDocumentPanel();
            _offcanvasObject.show();
        });
        $('.clsBtnCloseForm').click(function(){
            //console.log('closing');
            _offcanvasObject.hide();
        });



                
    }
    
     
    return {
        init: function(id) {
            _element  = KTUtil.getById(id);
             if (!_element) {
                return;
            }
            _init();    
           
        },

        getElement: function() {
            return _element;
        }
    };
}();

/*$(".addPersonalExpenseRow").click(function() {

    $(".purchaseDate").datepicker("destroy");
    $('#addPersonalExpenseTable tbody.personalExpenseTbody>tr:last').clone(true).insertAfter('#addPersonalExpenseTable tbody.personalExpenseTbody>tr:last');
    $('.removeButton').show();
    $('#addPersonalExpenseTable tbody.personalExpenseTbody>tr:last').find('input').val('');
    $('.personalExpenseRows:first-child td:nth-last-of-type(1)').hide();
    $('#addPersonalExpenseTable tbody.personalExpenseTbody>tr:last').find('a.uploadFile').hide();
    $('#addPersonalExpenseTable tbody.personalExpenseTbody>tr:last').find('img#uploadFileImg').hide();
    buttonChange('expenseInput','btnSaveExpenseDraft');
    buttonChange('expenseInput','btnSaveExpense');
   

});

$('.removePersonalExpenseRow').click(function(){
    
    var row =   $(this);
     toasterConfirm(function(data){

        if(data.isConfirmed){

            if($('#addPersonalExpenseTable tr.personalExpenseRows').length >1){
            row.closest('tr').remove();

            }
            buttonChange('expenseInput','btnSaveExpenseDraft');
            buttonChange('expenseInput','btnSaveExpense');
        }else{
            datatable.setActiveAll(false);
        }
    });
})*/

$('.uploadFile').click(function(){

    if($(this).attr('data-type') == 'WORK_COMMENCEMENT_OTHER_DOC' && $('#OtherDocumentType').val() == ''){
        toasterError('Please Select Document Type before upload!');
        return false;
    }
    var docid                             =   $(this).attr('id');
    var type                              =   $(this).attr('data-type');
    var RETURNS_ID                        =   $('#RETURNS_ID').val();
    var WorkCommencementOtherDocType      =   $('#OtherDocumentType').val();
    $('#DOC_TYPE').val(type);
    $('.otherDoc').hide();
    var dataJson        =   {'RETURNS_ID' : RETURNS_ID, 'docid' : docid,'type' : type};
    //$('#documentTable').find('tbody').find('tr.fileData').remove();
    $("#documentTableBody").empty();

    AjaxHandler('admin/workflow/getDocuments', 'POST', 'json',dataJson, function(data,status,params){
        if(data){
            //var fileCount = 0;
            $.each(data, function(index, rowData){
                if(rowData.OriginalFileName){
                    var a = (rowData.OriginalFileName).split('_');
                    rowData.displayName = (a[a.length-1]);
                }
                addUploadedDocs(rowData,type);
                //fileCount += 1;
            });
            
           // $("#fileCount").val(fileCount);
        }    
    });
    var span = $(this).closest("div").find('span').attr('id');
    $("#spanId").val(span);
    var title = "";
    if(type == "TAX_CREDIT_CERTIFICATE"){
        var title = "Upload Client Tax Credit Certificate";
    }else if(type == "SEARCH_FOR_LESSREPORT"){
        var title = "Upload Search4Less Report";
    }else if(type == "PREPOPULATED_FORM11"){
        var title = "Upload Pre-Populated Form 11";
    }else if(type == "LONG_CHECKLIST"){
        var title = "Upload Long Checklist";
    }else if(type == "SHORT_CHECKLIST"){
        var title = "Upload Short Checklist";
    }else if(type == "CLIENT_WORKING_PAPERS"){
        var title = "Upload Client Working Papers";
    }else if(type == "CLIENT_ADVICE_LETTER"){
        var title = "Upload Client Advice Letter";
    }else if(type == "DRAFT_FORM_11"){
        var title = "Upload Draft Form 11";
    }else if(type == "REVIEWER_NOTES"){
        var title = "Upload Reviewer Notes";
    }else if(type == "RETURN_DOCUMENTS"){
        var title = "Attach return documents";
    }else if(type == "REVENUE_ACKNOWLEDGEMENT"){
        var title = "Upload Revenue Acknowledgement";
    }else if(type == "NET_LIABILITY_STATEMENT"){
        var title = "Upload Statement of Net Liability / Payment Confirmation";
    }else if(type == "REVENUE_ASSESSMENT"){
        var title = "Upload Revenue Assessment";
    }else if(type == "FEES_STATEMENT"){
        var title = "Upload Fees Statement";
    }else if(type == "EMPLOYMENT_INCOME_SUMMARY"){
        var title = "Upload Employment Income Summary";
    }else if(type == "WORK_COMMENCEMENT_OTHER_DOC" && WorkCommencementOtherDocType == 1){
        var title = "Upload Sole Trader Income and Expenditure Account";
    }else if(type == "WORK_COMMENCEMENT_OTHER_DOC" && WorkCommencementOtherDocType == 2){
        var title = "Upload Sole Trader Capital Allowances Schedule";
    }else if(type == "WORK_COMMENCEMENT_OTHER_DOC" && WorkCommencementOtherDocType == 3){
        var title = "Upload Rental Income and Expenditure Account";
    }else if(type == "WORK_COMMENCEMENT_OTHER_DOC" && WorkCommencementOtherDocType == 4){
        var title = "Upload Rental Capital Allowances Schedule";
    }else if(type == "WORK_COMMENCEMENT_OTHER_DOC" && WorkCommencementOtherDocType == 5){
        var title = "Upload Sole Trader Fixed Asset Schedule";
    }else if(type == "UPDATED_ROS_FORM_11"){
        var title = "Upload ROS Form 11";
    }
    else if(type == "AGENT_LINK_FORM"){
        var title = "Agent Link Upload";
    }
    else if(type == "CHARGES_AND_PAYMENTS"){
        var title = "Charges And Payments";
    }
    $('.uppy-drag').html('')
    $('#uploadModalTitle').html(title+' <i class="flaticon-info  pl-10 text-primary" data-toggle="tooltip" title="Upload File"></i>');
    if( (type == 'LONG_CHECKLIST' || type == 'SHORT_CHECKLIST') && ( ($('#ReturnStatus').val() != 'Checklist Outstanding') && ($('#ReturnStatus').val() != 'Checklist Received') ) ){
       
    }else{
         $('#uploadModal').modal({backdrop: 'static', keyboard: false});
    }
    KTUppy.init();
    
});

function showcount(){
    var fileCount   =   $("#fileCount").val();
    var span        =   $("#spanId").val();
    if(span){
        $("#"+span).html('files uploaded('+fileCount+')');
    }
}

$(document).on("click",".downloadDocPanel",function() { 
    var docid               =   $(this).attr('id');
    var type                =   $(this).attr('data-type');
    var count               =   $(this).attr('data-count');
    var RETURNS_ID          =   $('#RETURNS_ID').val();
    $('.otherDoc').hide();
    $('#DOC_TYPE').val(type);
    if(count > 1){
        var dataJson        =   {'RETURNS_ID' : RETURNS_ID, 'docid' : docid,'type' : type};
        //$('#documentTable').find('tbody').find('tr.fileData').remove();
        $("#documentTableBody").empty();

        AjaxHandler('admin/workflow/getDocuments', 'POST', 'json',dataJson, function(data,status,params){
            if(data){

                $.each(data, function(index, rowData){
                    if(rowData.OriginalFileName){
                        var a = (rowData.OriginalFileName).split('_');
                        rowData.displayName = (a[a.length-1]);
                    }
                    addDownloadedDocs(rowData);
                });
            }    
        });

        var title = "";
        if(type == "TAX_CREDIT_CERTIFICATE"){
            var title = "Download Client Tax Credit Certificate";
        }else if(type == "SEARCH_FOR_LESSREPORT"){
            var title = "Download Search4Less Report";
        }else if(type == "PREPOPULATED_FORM11"){
            var title = "Download Pre-Populated Form 11";
        }else if(type == "LONG_CHECKLIST"){
            var title = "Download Long Checklist";
        }else if(type == "SHORT_CHECKLIST"){
            var title = "Download Short Checklist";
        }else if(type == "CLIENT_WORKING_PAPERS"){
            var title = "Download Client Working Papers";
        }else if(type == "CLIENT_ADVICE_LETTER"){
            var title = "Download Client Advice Letter";
        }else if(type == "DRAFT_FORM_11"){
            var title = "Download Draft Form 11";
        }else if(type == "REVIEWER_NOTES"){
            var title = "Download Reviewer Notes";
        }else if(type == "RETURN_DOCUMENTS"){
            var title = "Attach return documents";
        }else if(type == "REVENUE_ACKNOWLEDGEMENT"){
            var title = "Download Revenue Acknowledgement";
        }else if(type == "NET_LIABILITY_STATEMENT"){
            var title = "Download Statement of Net Liability / Payment Confirmation";
        }else if(type == "REVENUE_ASSESSMENT"){
            var title = "Download Revenue Assessment";
        }else if(type == "EMPLOYMENT_INCOME_SUMMARY"){
            var title = "Download Employment Income Summary";
        }else if(type == "SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT"){
            var title = "Download Sole Trader Income and Expenditure Account";
        }else if(type == "SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE"){
            var title = "Download Sole Trader Capital Allowances Schedule";
        }else if(type == "RENTAL_INCOME_EXPENDITURE_ACCOUNT"){
            var title = "Download Rental Income and Expenditure Account";
        }else if(type == "RENTAL_CAPITAL_ALLOWANCES_SCHEDULE"){
            var title = "Download Rental Capital Allowances Schedule";
        }
        else if(type == "SOLE_TRADER_FIXED_ASSET_SCHEDULE"){
            var title = "Download Sole Trader Fixed Asset Schedule";
        }
        else if(type == "AGENT_LINK_FORM"){
            var title = "Agent Link Upload";
        }
        else if(type == "CHARGES_AND_PAYMENTS"){
        var title = "Charges And Payments";
        }
        $('#downloadModalTitle').html(title+' <i class="flaticon-info  pl-10 text-primary" data-toggle="tooltip" title="Download File"></i>');
        $('#downloadModal').modal({backdrop: 'static', keyboard: false});

    }else if(count == 1) {

        var dataJson        =   {'RETURNS_ID' : RETURNS_ID,'type' : type};
        //$("#downloaddocumentTable").empty();
        AjaxHandler('admin/workflow/getfileurlbytype', 'POST', 'json',dataJson, function(data,status,params){
            if(data.preSignedUrl){
                // console.log(params);
                // return;
                var filename  = params.fileName;
                //filename = filename.substring(filename.lastIndexOf('/')+1);
                
                var a = document.createElement("a"); // safari doesn't support this yet
                if (typeof a.download === 'undefined') {
                    window.location.href = data.preSignedUrl;
                } else {
                    a.href = data.preSignedUrl;
                    //a.target = "_blank";
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    setTimeout(function () { a.parentNode.removeChild(a);}, 100);  //clean up <a>
                }
                
            }   
        });

    }else{
        toasterError("There no file to download.'");
    }
    
    
    
});

$('#downloadModalClose').click(function(){
    $(".downloaddocumentTableBody").empty();
});
 $('.UploadDocPanel').click(function(){

    if($('#OtherDocType').val() == ''){
        toasterError('Please enter Document Type before upload!');
        return false;
    }
    $('#DOC_TYPE').val('OTHER_DOC');    
    var type            =   'OTHER_DOC';
    var RETURNS_ID      =   $('#RETURNS_ID').val();
    var dataJson        =   {'RETURNS_ID' : RETURNS_ID, 'type' : type ,};
    //$('#documentTable').find('tbody').find('tr.fileData').remove();
    $("#documentTableBody").empty();
    AjaxHandler('admin/workflow/getDocuments', 'POST', 'json',dataJson, function(data,status,params){
        if(data){
            //var fileCount = 0;
            $.each(data, function(index, rowData){
                if(rowData.OriginalFileName){
                    var a = (rowData.OriginalFileName).split('_');
                    rowData.displayName = (a[a.length-1]);
                }
                addUploadedDocs(rowData,type);
                //fileCount += 1;
            });
            
           // $("#fileCount").val(fileCount);
        }    
    });
    var span = $(this).closest("div").find('span').attr('id');
    $("#spanId").val(span);
    $('.uppy-drag').html('')
    $('#uploadModalTitle').html(' Upload Other Documents <i class="flaticon-info  pl-10 text-primary" data-toggle="tooltip" title="Upload File"></i>');
    
    $('#uploadModal').modal({backdrop: 'static', keyboard: false});
    KTUppy.init();
});


$('.AttachOtherFile').click(function(){

    var type            =   'ATTACH_DOC';
    var RETURNS_ID      =   $('#RETURNS_ID').val();
    
    var dataJson        =   {'RETURNS_ID' : RETURNS_ID, 'type' : type};
    AjaxHandler('admin/workflow/getDocuments', 'POST', 'json',dataJson, function(data,status,params){
        if(data){ console.log(data);
            $('#attachTableBody').html('');
            //var fileCount = 0;
            $.each(data, function(index, rowData){
                if(rowData.OriginalFileName){
                    var a = (rowData.OriginalFileName).split('_');
                    rowData.displayName = (a[a.length-1]);
                }
                addOtherDocs(rowData,type);
                //fileCount += 1;
            });
            
           // $("#fileCount").val(fileCount);
        }    
    });
    $('#ListOtherDocModal').modal(); 
});

$('#AttachOtherDoc').click(function(){
    
    var otherAttached = '';

    $(".check").each(function() {
        if($(this).is(':checked')){
            if(otherAttached == ''){
                otherAttached  = $(this).val();
            }else{
                otherAttached  += '***'+$(this).val();
            }   
        }
    });
    var strArr      = otherAttached.split('***');
    var strCnt      =   strArr.length;
    var Strhtml     =   'files Attached('+strCnt+')';
    $("#otherAttached").val(otherAttached);
    $("#SPAN_RETURN_DOCUMENTS").html(Strhtml);
    $( "#btnIssuetoClient" ).focus();
    $('html, body').animate({
        scrollTop: $("#cardIssuetoClientBody").offset().top
    }, 2000);

    $('#ListOtherDocModal').modal('hide'); 
});


 $(document).on('click','.downloadFile',function(){

    // alert(HOST_URL);
    // return;
    var RETURNS_ID      =   $('#RETURNS_ID').val();
    var type            =   $(this).attr('data-type');
    var year            =   $('#RETURNS_YEAR').val();
    

    var dataJson        =   {'RETURNS_ID' : RETURNS_ID, 'type' : type};
    AjaxHandler('admin/workflow/getDocuments', 'POST', 'json',dataJson, function(data,status,params){
        if(data.length != 0){ 

            var id          =   data[0]['DocFilePath'];
            id              =   btoa(id);
            //var name        =   $(this).parent().prev().prev().text();
            AjaxHandler('admin/workflow/getFileURL/'+id, 'GET', 'json', {}, function(data,status,params){
                if(data.preSignedUrl){
                    var filename  = atob(params.fileKey);
                    filename = filename.substring(filename.lastIndexOf('/')+1);
                    
                    var a = document.createElement("a"); // safari doesn't support this yet
                    if (typeof a.download === 'undefined') {
                        window.location.href = data.preSignedUrl;
                    } else {
                        a.href = data.preSignedUrl;
                        //a.target = "_blank";
                        a.download = filename;
                        document.body.appendChild(a);
                        a.click();
                        setTimeout(function () { a.parentNode.removeChild(a);}, 100);  //clean up <a>
                    }
                    
                }
            },{'fileKey':id});

        }else{

            if(type == "CLIENT_WORKING_PAPERS"){
                var filePath = HOST_URL+"/downloads/"+year+"/Income Tax Working Papers - "+year+".xlsx";
                var filename = "Income Tax Working Papers - "+year+".xlsx";
            }else if(type == "CLIENT_ADVICE_LETTER"){
                var filePath = HOST_URL+"/downloads/"+year+"/Tax Advice Letter "+year+".docx";
                var filename = "Tax Advice Letter "+year+".docx";
            }else if(type == "REVIEWER_NOTES"){
                var filePath = HOST_URL+"/downloads/"+year+"/Reviewer Notes - "+year+".xlsx";
                var filename = "Reviewer Notes - "+year+".xlsx";
            }
             else if(type == "AGENT_LINK_FORM"){
                var filePath = HOST_URL+"/downloads/"+year+"/Agent Link Form "+year+".pdf";
                var filename = "Agent Link Form "+year+".pdf";
            }

            var a = document.createElement("a"); // safari doesn't support this yet
            a.href = filePath;
            //a.target = "_blank";
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            setTimeout(function () { a.parentNode.removeChild(a);}, 100);  //clean up <a> 
        }
    });

    
});

function addUploadedDocs(rowData,type = ''){
    var fileCount = parseInt($("#fileCount").val());
    fileCount   += 1;
    var removable = checkRemove(type);
    
    var row     =   '<tr class="fileData">';
    row         +=  '<td class="font-10">'+rowData['ReceiptDate']+'</td>';
    row         +=  '<td class="font-10">'+rowData['displayName']+'</td>';
    row         +=  '<td class="font-10"><span class="font-weight-bold" style="font-size:10px;color:green;">Uploaded&nbsp;&nbsp;&nbsp;<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="green" class="dot bi bi-check-circle check-circle" viewBox="0 0 16 16" ><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/><path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/></svg></span></td>';
    row         +=  '<td><a href="#javascript;" id="'+btoa(rowData['DocFilePath'])+'" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs clsFile" data-toggle="popover" data-placement="top" data-content="'+rowData['OriginalFileName']+'">\
                                <i class="flaticon-download"></i>\
                                </a></td>';  
    if(removable){
        row         +=  '<td><a id="'+rowData['Id']+'" class="btn btn-icon  btn-hover-primary btn-xs removeFile" ><i class="flaticon2-cancel-music"></i></a></td>';
    }
    
    row         +=  '</tr>'
    $('#documentTable').find('tbody').append(row);
    $("#fileCount").val(fileCount);


}

function addOtherDocs(rowData,type = ''){console.log(rowData);
    // var fileCount = parseInt($("#fileCount").val());
    // fileCount   += 1;
    //var removable = checkRemove(type);
    var checked  = '';
    var disabled = '';
    var bgColor  = '';
    var otherAttached = $("#otherAttached").val();
    var strArr      = otherAttached.split('***');
    $.each(strArr, function( index, value ) {
      if(value == rowData['Id']){
        checked = 'checked';
      }
    });

    if(rowData['DocumentType'] == 'DRAFT_FORM_11'){
        checked = 'checked';
        bgColor = 'style="background-color: #FFF4DE;"';
        disabled = 'disabled'
    }
    
    var row     =   '<tr '+bgColor+'>';
    row         +=  '<td><input type="checkbox" '+checked+' '+disabled+' class="check" name="companyId" id="docId'+rowData['Id']+'" value="'+rowData['Id']+'"></td>';
    row         +=  '<td>'+rowData['ReceiptDate']+'</td>';
    row         +=  '<td>'+rowData['displayName']+'</td>';
    row         +=  '<td>'+rowData['DocumentType']+'</td>';      
    row         +=  '</tr>'
    $('#attachTableBody').append(row);
    //$("#fileCount").val(fileCount);    
}

function checkRemove(type){

    var currentStatus   =   $('#ReturnStatus').val();
    var docStatus       =   '';
    var remove          =   0;
    // alert(remove);
    // alert(type);
    // alert(currentStatus);
    var preReturnTasks      = ['TAX_CREDIT_CERTIFICATE','SEARCH_FOR_LESSREPORT','PREPOPULATED_FORM11','LONG_CHECKLIST','SHORT_CHECKLIST','EMPLOYMENT_INCOME_SUMMARY'];
    var workCommencement    = ['CLIENT_WORKING_PAPERS','CLIENT_ADVICE_LETTER','DRAFT_FORM_11','SOLE_TRADER_INCOME__EXPENDITURE_ACCOUNT','SOLE_TRADER_CAPITAL_ALLOWANCES_SCHEDULE','RENTAL_INCOME_EXPENDITURE_ACCOUNT','RENTAL_CAPITAL_ALLOWANCES_SCHEDULE','CHARGES_AND_PAYMENTS','SOLE_TRADER_FIXED_ASSET_SCHEDULE'];
    var review              = ['REVIEWER_NOTES'];
    var review              = ['REVIEWER_NOTES'];
    var issuetoClient       = ['RETURN_DOCUMENTS'];
    var clientApproval      = ['REVENUE_ACKNOWLEDGEMENT','NET_LIABILITY_STATEMENT'];
    var postFiling          = ['REVENUE_ASSESSMENT'];
    var firstStatus         = ['No Work Commenced','Checklist Outstanding','Checklist Received'];  
    

    if((currentStatus == 'No Work Commenced' || currentStatus == 'Checklist Outstanding'|| currentStatus == 'Checklist Received') && (jQuery.inArray(type,preReturnTasks) !== -1)){
        remove       =   1;//alert('10');
    }else if(currentStatus == 'Prep Tasks Completed' && jQuery.inArray(type,workCommencement) !== -1){
        remove       =   1;//alert('20');
    }else if(currentStatus == 'Ready for Review' && jQuery.inArray(type,review) !== -1){
        remove       =   1;//alert('30');
    }else if(currentStatus == 'Passed Review' && jQuery.inArray(type,issuetoClient) !== -1){
        remove       =   1;//alert('40');
    }else if(currentStatus == 'Sent to Client' && jQuery.inArray(type,clientApproval) !== -1){
        remove       =   1;//alert('50');
    }else if(currentStatus == 'Approved by Client' && jQuery.inArray(type,postFiling) !== -1){
        remove       =   1;//alert('60');
    }
    return remove;
}

function addDownloadedDocs(rowData){

    var row     =   '<tr class="fileData">';
    row         +=  '<td class="font-10">'+rowData['ReceiptDate']+'</td>';
    row         +=  '<td class="font-10">'+rowData['displayName']+'</td>';
    row         +=  '<td><a href="#javascript;" id="'+btoa(rowData['DocFilePath'])+'" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs clsFile" data-toggle="popover" data-placement="top" data-content="'+rowData['OriginalFileName']+'">\
                                <i class="flaticon-download"></i>\
                                </a></td>';    
    row         +=  '</tr>'

    $('#downloaddocumentTable').find('tbody').append(row);
    
    
}

function refreshDocumentPanel(){
    $("#otherDocumentTableBody").empty();
    var id = $('#RETURNS_ID').val();
    var dataJson        =   {'id' : id, }
    AjaxHandler('admin/workflow/openDocumentPanel', 'POST', 'json',dataJson, function(data,status,params){
        
        if(data){                    
            $('.ButtonDiv0').html(data.button0);
            $('.ButtonDiv1').html(data.button1);
            $('.ButtonDiv2').html(data.button2);
            $('.ButtonDiv3').html(data.button3);
            $('.ButtonDiv4').html(data.button4);
            $('.ButtonDiv5').html(data.button5);
            $('.ButtonDiv6').html(data.button6);
            $('.ButtonDiv7').html(data.button7);
            $('.ButtonDiv8').html(data.button8);
            $('.ButtonDiv9').html(data.button9);
            $('.ButtonDiv10').html(data.button10);
            $('.ButtonDiv11').html(data.button11);
            $('.ButtonDiv12').html(data.button12);
            $('.ButtonDiv13').html(data.button13);
            $('.ButtonDiv16').html(data.button16);
            $('.ButtonDiv17').html(data.button17);
            $('.ButtonDiv18').html(data.button18);
            $('.ButtonDiv19').html(data.button19);
            $('.ButtonDiv14').html(data.button14);
            $('.ButtonDiv15').html(data.button15);
            $('.ButtonDiv22').html(data.button22);
            $('#otherDocumentTable').find('tbody').empty();
            $('#otherDocumentTable').find('tbody').append(data.OtherDocTable);
            $('#OtherDocType').val('');
        }else{
           toasterError(data.message);
        }    
    });
}


$('#ModalClose').click(function(){
    //location.reload();
    $("#fileCount").val(0);
});
$('#btnNote').click(function(){
    
        var Note                    =   $('#Clientnote').val();
        var RETURNS_ID              =   $('#RETURNS_ID').val();
        var dataJson                =   {'RETURNS_ID' : RETURNS_ID, 'Note' : Note}
        AjaxHandler('admin/workflow/updateClientNote', 'POST', 'json',dataJson, function(data,status,params){
            console.log(data);
            if(data.status == 0){
                toasterError('failed to update, Please try again later');
            }else if(data.status == 1){
                toasterSuccess(data.message); 
            }    
        });  
    
});
$('#btnFee').click(function(){
    
    if(($('#ReturnStatus').val() == 'Checklist Received' || $('#ReturnStatus').val() == 'Checklist Outstanding') || $('#ReturnStatus').val() == 'Outstanding Fees'){
        if($('#OutstandingFees').val() != ''){

            var FeeAmount               =   0;
            var OutstandingFees         =   $('#OutstandingFees').val(); 
            var RETURNS_ID              =   $('#RETURNS_ID').val(); 
            var OverrideFee             =   0;  
            var dataJson                =   {'RETURNS_ID' : RETURNS_ID, 'FeeAmount' : FeeAmount,'OutstandingFees' : OutstandingFees,'ReturnStatus' : 'NO_FEE'}
            if(OutstandingFees == 1){
                if($('#FeeAmount').val() != '' && $('#FeeAmount').val() != 0){
                    FeeAmount               =   $('#FeeAmount').val();
                    OverrideFee             =   ($('#overridefee').is(":checked"))?1:0;
                    OutstandingFees         =   (OverrideFee == 1)?2:1; 
                    dataJson                =   {'RETURNS_ID' : RETURNS_ID, 'FeeAmount' : FeeAmount,'OutstandingFees' : OutstandingFees,'ReturnStatus' : 'Outstanding Fees'}
                }else{
                    toasterError('Please fill the amount field and try again!');
                    return;
                }
            }
            
            

            AjaxHandler('admin/workflow/updateStatus', 'POST', 'json',dataJson, function(data,status,params){
                console.log(data);
                if(data.status == 2){
                    toasterError('Please Upload all documents and try again!');
                }else if(data.status == 0){
                    toasterError('failed to update, Please try again later');
                }else if(data.status == 1){
                    $('#cardFees').addClass('card-collapse');
                    $("#cardFeesBody").css({"display": "none","overflow": "hidden","padding-top": "0px","padding-bottom": "0px"});
                    if(dataJson.ReturnStatus == 'NO_FEE' || OverrideFee == 1){
                        $('#cardPreReturnTasks').removeClass('card-collapse');
                        $('#cardPreReturnTasksBody').removeAttr("style");
                        if(dataJson.ReturnStatus == 'NO_FEE'){
                            $('#hOutstandingFees').val(0); 
                            $('#ReturnStatus').val($('#ReturnStatus').val());
                            $('#statusLabel').html($('#ReturnStatus').val());
                        }
                        $('#hoverridefee').val(OverrideFee);
                    }
                    if(dataJson.ReturnStatus == 'Outstanding Fees'){
                        $('#hOutstandingFees').val(1); 
                        $('#ReturnStatus').val('Outstanding Fees');
                        $('#statusLabel').html('Outstanding Fees');
                    }


                    toasterSuccess('Status updated Successfully!'); 
                }    
            });  
        }else{
            toasterError('Please select a value and try again'); 
        }
    }else{
        toasterError("To Perform this operation, the status should be 'Checklist Received' Or 'Checklist Outstanding'");
    }
});

$('#btnPrepTasksCompleted').click(function(){
    
    if(($('#ReturnStatus').val() == 'Checklist Received' || $('#ReturnStatus').val() == 'Outstanding Fees') && ($('#hoverridefee').val() == 1 || $('#hOutstandingFees').val() == 0) ){
        if($('#ClientConfirmedDate').val() != ''){
            if($('#TAX_CREDIT_CERTIFICATE_UNAVAILABLE').prop('checked') == true){
                var TAX_CREDIT_CERTIFICATE_UNAVAILABLE  =   -1;
            }else{
                var TAX_CREDIT_CERTIFICATE_UNAVAILABLE  =   0;
            }
            if($('#EMPLOYMENT_INCOME_SUMMARY_UNAVAILABLE').prop('checked') == true){
                var EMPLOYMENT_INCOME_SUMMARY_UNAVAILABLE  =   -1;
            }else{
                var EMPLOYMENT_INCOME_SUMMARY_UNAVAILABLE  =   0;
            }
            if($('#SEARCH_FOR_LESSREPORT_UNAVAILABLE').prop('checked') == true){
                var SEARCH_FOR_LESSREPORT_UNAVAILABLE  =   -1;
            }else{
                var SEARCH_FOR_LESSREPORT_UNAVAILABLE  =   0;
            }
            if($('#PREPOPULATED_FORM11_UNAVAILABLE').prop('checked') == true){
                var PREPOPULATED_FORM11_UNAVAILABLE  =   -1;
            }else{
                var PREPOPULATED_FORM11_UNAVAILABLE  =   0;
            }
            if($('#CHARGES_AND_PAYMENTS_UNAVAILABLE').prop('checked') == true){
                var CHARGES_AND_PAYMENTS_UNAVAILABLE  =   -1;
            }else{
                var CHARGES_AND_PAYMENTS_UNAVAILABLE  =   0;
            }

            var ClientIBAN              =   $('#ClientIBAN').val();
            var ClientBIC               =   $('#ClientBIC').val();

            var RETURNS_ID              =   $('#RETURNS_ID').val();
            var ClientConfirmedDate     =   $('#ClientConfirmedDate').val();
            var ReturnClientSource      =   $('#hReturnClientSource').val();

            if((ClientIBAN == '' || ClientBIC =='') &&  $('#CLIENTBANK_UNAVAILABLE').prop('checked') == false && ReturnClientSource != 'UMBRELLA'){
                toasterError('Please Enter Bank Details!');
                return;
            }            

            var dataJson        =   {
                                    'RETURNS_ID' : RETURNS_ID, 
                                    'ClientConfirmedDate' : ClientConfirmedDate,
                                    'ReturnStatus' : 'Prep Tasks Completed',
                                    'TAX_CREDIT_CERTIFICATE_UNAVAILABLE':TAX_CREDIT_CERTIFICATE_UNAVAILABLE,
                                    'EMPLOYMENT_INCOME_SUMMARY_UNAVAILABLE':EMPLOYMENT_INCOME_SUMMARY_UNAVAILABLE,
                                    'SEARCH_FOR_LESSREPORT_UNAVAILABLE':SEARCH_FOR_LESSREPORT_UNAVAILABLE,
                                    'PREPOPULATED_FORM11_UNAVAILABLE':PREPOPULATED_FORM11_UNAVAILABLE,
                                    'ClientIBAN':ClientIBAN,
                                    'ClientBIC':ClientBIC,
                                    'CHARGES_AND_PAYMENTS_UNAVAILABLE':CHARGES_AND_PAYMENTS_UNAVAILABLE,
                                }
            AjaxHandler('admin/workflow/updateStatus', 'POST', 'json',dataJson, function(data,status,params){
                console.log(data);
                if(data.status == 2){
                    toasterError('Please Upload all Documents or Tick Corresponding Checkboxes.');
                }else if(data.status == 3){
                    toasterError(data.message);
                }else if(data.status == 0){
                    toasterError('failed to update, Please try again later');
                }else if(data.status == 1){
                    $('#ReturnStatus').val('Prep Tasks Completed');
                    $('#statusLabel').html('Prep Tasks Completed');
                    toasterSuccess('Status updated Successfully!');                     
                    $('#cardPreReturnTasks').addClass('card-collapse');
                    $("#cardPreReturnTasksBody").css({"display": "none","overflow": "hidden","padding-top": "0px","padding-bottom": "0px"});
                    $('#cardFees').addClass('card-collapse');
                    $("#cardFeesBody").css({"display": "none","overflow": "hidden","padding-top": "0px","padding-bottom": "0px"});

                    $('#cardWorkCommencement').removeClass('card-collapse');
                    $('#cardWorkCommencementBody').removeAttr("style");
                }    
            });

        }else{
            toasterError('Please fill the date field and try again!');
        }
    }else{
        toasterError("To Perform this operation, the status should be 'Checklist Received' & No outstanding fee");
    }
});
$('#SavePrepReason').click(function(){
    var ReasonNote  =  $('#PrepTasksNotes').val();
    if(ReasonNote == ''){
        toasterError('Please enter the reason!');
        return;
    }else{
        var RETURNS_ID              =   $('#RETURNS_ID').val();
        var ClientConfirmedDate     =   $('#ClientConfirmedDate').val();
        var PrepTasksNotes          =   $('#PrepTasksNotes').val();
        var dataJson        =   {'RETURNS_ID' : RETURNS_ID, 'ClientConfirmedDate' : ClientConfirmedDate,'ReturnStatus' : 'Prep Tasks Completed',
                                 'prepTaskDone' : 1 , 'PrepTasksNotes' : PrepTasksNotes}
            AjaxHandler('admin/workflow/updateStatus', 'POST', 'json',dataJson, function(data,status,params){
                if(data.status == 1){
                    $('#ReturnStatus').val('Prep Tasks Completed');
                    $('#statusLabel').html('Prep Tasks Completed');
                    toasterSuccess('Status updated Successfully!'); 
                    $('#PrepTasksNotes').val('');
                    $('#reasonModal').modal('hide');
                    $('#cardPreReturnTasks').addClass('card-collapse');
                    $("#cardPreReturnTasksBody").css({"display": "none","overflow": "hidden","padding-top": "0px","padding-bottom": "0px"});
                    
                    $('#cardWorkCommencement').removeClass('card-collapse');
                    $('#cardWorkCommencementBody').removeAttr("style");
                }else{
                    toasterError('Something went wrong and try again!');
                }  
            });
    }

});

$('#btnWorkCommencement').click(function(){
    if($('#ReturnStatus').val() == 'Prep Tasks Completed'){
        var ReturnType                  =   $('#ReturnType').val();
        var FeeReturn                   =   $('#FeeReturn').val();
        if($('#Nofee').prop('checked') == true){
            FeeReturn                   =   0;
        }
        var ReturnOutcome               =   $('#ReturnOutcome').val();
        var PreliminaryTaxApplicable    =   $('#PreliminaryTaxApplicable').val();
        var deregistrationfromIncome    =   $('#deregistrationfromIncome').val();
        var ReturnOutcomeAmount         =   $('#ReturnOutcomeAmount').val();
        var PreliminaryTax              =   $('#PreliminaryTax').val();
        var BalanceTaxPayable           =   $('#BalanceTaxPayable').val();
        var PreliminaryTaxNext          =   $('#PreliminaryTaxNext').val();
        var TotalPaymentDueRevenue      =   $('#TotalPaymentDueRevenue').val();
        var NetPosition                 =   $('#NetPosition').val();
         var IsSubsiquent                =   $('#IsSubsiquent').val();
        ReturnOutcomeAmount             =   ReturnOutcomeAmount.replace(/[^\d.]/g, '');

        if(ReturnType != '' && ReturnOutcome != '' && PreliminaryTaxApplicable != '' && deregistrationfromIncome !='' && (FeeReturn !='' || $('#Nofee').prop('checked') == true) ){
            if($('#CLIENT_ADVICE_LETTER_UNAVAILABLE').prop('checked') == true){
                var CLIENT_ADVICE_LETTER_UNAVAILABLE  =   -1;
            }else{
                var CLIENT_ADVICE_LETTER_UNAVAILABLE  =   0;
            }
            if(ReturnOutcome != 'NoLiRe'){
                if(ReturnOutcomeAmount == '' || ReturnOutcomeAmount == 0.00){
                    toasterError('Please fill amount and try again!');
                    return;
                }
            }
            var RETURNS_ID              =   $('#RETURNS_ID').val();

            var dataJson                =   {
                                            'RETURNS_ID'                        : RETURNS_ID,
                                            'ReturnType'                        : ReturnType,
                                            'CoverEmailTemplate'                : ReturnOutcome,
                                            'PreliminaryTaxApplicable'          : PreliminaryTaxApplicable,
                                            'ReturnOutcomeAmount'               : ReturnOutcomeAmount,
                                            'ReturnStatus'                      : 'Ready for Review', 
                                            'FeeCharged'                        : FeeReturn,
                                            'CLIENT_ADVICE_LETTER_UNAVAILABLE'  : CLIENT_ADVICE_LETTER_UNAVAILABLE,
                                            'deregistrationfromIncome'          : deregistrationfromIncome,
                                            'PreliminaryTax'                    : PreliminaryTax,
                                            'BalanceTaxPayable'                 : BalanceTaxPayable,
                                            'PreliminaryTaxNext'                : PreliminaryTaxNext,
                                            'TotalPaymentDueRevenue'            : TotalPaymentDueRevenue,
                                            'NetPosition'                       : NetPosition,
                                            'IsSubsiquent'                      : IsSubsiquent
                                        };

            AjaxHandler('admin/workflow/updateStatus', 'POST', 'json',dataJson, function(data,status,params){
                if(data.status == 2){
                    toasterError('Please Upload all documents and try again!');
                }else if(data.status == 0){
                    toasterError('failed to update, Please try again later');
                }else if(data.status == 1){
                    $('#ReturnStatus').val('Ready for Review');
                    $('#statusLabel').html('Ready for Review');
                    toasterSuccess('Status updated Successfully!'); 
                    location.reload();
                    $('#cardWorkCommencement').addClass('card-collapse');
                    $("#cardWorkCommencementBody").css({"display": "none","overflow": "hidden","padding-top": "0px","padding-bottom": "0px"});
                    
                    $('#cardReview').removeClass('card-collapse');
                    $('#cardReviewBody').removeAttr("style"); 
                }    
            });
        }else{
            toasterError('Please fill all fields and try again!');
        }
    }else{
        toasterError("To Perform this operation, the status should be 'Prep Tasks Completed'");
    }
});

$('#btnReviewActionPoints').click(function(){

    if($('#ReturnStatus').val() == 'Ready for Review'){
        var ReturnOutcome2               =   $('#ReturnOutcome2').val();
        var PreliminaryTaxApplicable2    =   $('#PreliminaryTaxApplicable2').val();
        var deregistrationfromIncome2    =   $('#deregistrationfromIncome2').val();
        var ReturnOutcomeAmount2         =   $('#ReturnOutcomeAmount2').val();
        var PreliminaryTaxReview         =   $('#PreliminaryTaxReview').val();
        var BalanceTaxPayableReview      =   $('#BalanceTaxPayableReview').val();
        var PreliminaryTaxNextReview     =   $('#PreliminaryTaxNextReview').val();
        var TotalPaymentDueRevenueReview =   $('#TotalPaymentDueRevenueReview').val();
        var NetPositionReview            =   $('#NetPositionReview').val();
        var IsSubsiquent                =   $('#IsSubsiquent').val();
        ReturnOutcomeAmount2             =   ReturnOutcomeAmount2.replace(/[^\d.]/g, '');
        PreliminaryTaxReview             =   PreliminaryTaxReview.replace(',','');
        BalanceTaxPayableReview          =   BalanceTaxPayableReview.replace(',','');
        PreliminaryTaxNextReview         =   PreliminaryTaxNextReview.replace(',','');
        TotalPaymentDueRevenueReview     =   TotalPaymentDueRevenueReview.replace(',','');
        if(ReturnOutcome2 != 'NoLiRe'){
            if(ReturnOutcomeAmount2 == '' || ReturnOutcomeAmount2 == 0.00){
                toasterError('Please fill amount and try again!');
                return;
            }
        }                                                                                    
                                                                            
        if($('#Review').val() == 1){
            var RETURNS_ID      =   $('#RETURNS_ID').val();
            var dataJson        =   {   'RETURNS_ID'                    : RETURNS_ID,
                                        'ReturnStatus'                  : 'Review Action Points',
                                        'CoverEmailTemplate2'           : ReturnOutcome2,
                                        'PreliminaryTaxApplicable2'     : PreliminaryTaxApplicable2,
                                        'ReturnOutcomeAmount2'          : ReturnOutcomeAmount2,
                                        'deregistrationfromIncome2'     : deregistrationfromIncome2,
                                        'PreliminaryTaxReview'          : PreliminaryTaxReview,
                                        'BalanceTaxPayableReview'       : BalanceTaxPayableReview,
                                        'PreliminaryTaxNextReview'      : PreliminaryTaxNextReview,
                                        'TotalPaymentDueRevenueReview'  : TotalPaymentDueRevenueReview,
                                        'NetPositionReview'             : NetPositionReview,
                                        'IsSubsiquent'                      : IsSubsiquent
                                    }
            AjaxHandler('admin/workflow/updateStatus', 'POST', 'json',dataJson, function(data,status,params){
                if(data.status == 2){
                    toasterError('Please Upload all documents and try again!');
                }else if(data.status == 0){
                    toasterError('failed to update, Please try again later');
                }else if(data.status == 1){
                    $('#ReturnStatus').val('Review Action Points');
                    $('#statusLabel').html('Review Action Points');
                    toasterSuccess('Status updated Successfully!');  
                }    
            });

        }else{
            toasterError('Please Upload all documents and try again!');
        }
    }else{
        toasterError("To Perform this operation, the status should be 'Ready for Review'");
    }
});
$('#btnPassedReviewWithNote').click(function(){

    if($('#ReturnStatus').val() == 'Ready for Review'){
        var ReturnOutcome2               =   $('#ReturnOutcome2').val();
        var PreliminaryTaxApplicable2    =   $('#PreliminaryTaxApplicable2').val();
        var deregistrationfromIncome2    =   $('#deregistrationfromIncome2').val();
        var ReturnOutcomeAmount2         =   $('#ReturnOutcomeAmount2').val();
        ReturnOutcomeAmount2             =   ReturnOutcomeAmount2.replace(/[^\d.]/g, '');
        var PreliminaryTaxReview         =   $('#PreliminaryTaxReview').val();
        var BalanceTaxPayableReview      =   $('#BalanceTaxPayableReview').val();
        var PreliminaryTaxNextReview     =   $('#PreliminaryTaxNextReview').val();
        var TotalPaymentDueRevenueReview =   $('#TotalPaymentDueRevenueReview').val();
        var NetPositionReview            =   $('#NetPositionReview').val();

        PreliminaryTaxReview             =   PreliminaryTaxReview.replace(',','');
        BalanceTaxPayableReview          =   BalanceTaxPayableReview.replace(',','');
        PreliminaryTaxNextReview         =   PreliminaryTaxNextReview.replace(',','');
        TotalPaymentDueRevenueReview     =   TotalPaymentDueRevenueReview.replace(',','');

        if(ReturnOutcome2 != 'NoLiRe'){
            if(ReturnOutcomeAmount2 == '' || ReturnOutcomeAmount2 == 0.00){
                toasterError('Please fill amount and try again!');
                return;
            }
        }                                                                                    
           
        var RETURNS_ID          =   $('#RETURNS_ID').val();
        var dataJson            =   {   'RETURNS_ID'                    : RETURNS_ID,
                                        'ReturnStatus'                  : 'Passed Review With Notes',
                                        'CoverEmailTemplate2'           : ReturnOutcome2,
                                        'PreliminaryTaxApplicable2'     : PreliminaryTaxApplicable2,
                                        'ReturnOutcomeAmount2'          : ReturnOutcomeAmount2,
                                        'deregistrationfromIncome2'     : deregistrationfromIncome2,
                                        'PreliminaryTaxReview'          : PreliminaryTaxReview,
                                        'BalanceTaxPayableReview'       : BalanceTaxPayableReview,
                                        'PreliminaryTaxNextReview'      : PreliminaryTaxNextReview,
                                        'TotalPaymentDueRevenueReview'  : TotalPaymentDueRevenueReview,
                                        'NetPositionReview'             : NetPositionReview,
                                    }
        AjaxHandler('admin/workflow/updateStatus', 'POST', 'json',dataJson, function(data,status,params){
            $('#passedReviewModal').modal('hide');
            if(data.status == 2){
                toasterError('Please Upload all documents and try again!');
            }else if(data.status == 0){
                toasterError('failed to update, Please try again later');
            }else if(data.status == 1){
                $('#ReturnStatus').val('Passed Review With Notes');
                $('#statusLabel').html('Passed Review With Notes');
                toasterSuccess('Status updated Successfully!'); 

                $('#cardReview').addClass('card-collapse');
                $("#cardReviewBody").css({"display": "none","overflow": "hidden","padding-top": "0px","padding-bottom": "0px"});
                
                $('#cardIssuetoClient').removeClass('card-collapse');
                $('#cardIssuetoClientBody').removeAttr("style");

            }    
        });
    }else{
        toasterError("To Perform this operation, the status should be 'Ready for Review'");
    }
});

$('#btnPassedReviewWithoutNote').click(function(){

    if($('#ReturnStatus').val() == 'Ready for Review'){

        var ReturnOutcome2               =   $('#ReturnOutcome2').val();
        var PreliminaryTaxApplicable2    =   $('#PreliminaryTaxApplicable2').val();
        var deregistrationfromIncome2    =   $('#deregistrationfromIncome2').val();
        var ReturnOutcomeAmount2         =   $('#ReturnOutcomeAmount2').val();
        ReturnOutcomeAmount2             =   ReturnOutcomeAmount2.replace(/[^\d.]/g, '');
        var PreliminaryTaxReview         =   $('#PreliminaryTaxReview').val();
        var BalanceTaxPayableReview      =   $('#BalanceTaxPayableReview').val();
        var PreliminaryTaxNextReview     =   $('#PreliminaryTaxNextReview').val();
        var TotalPaymentDueRevenueReview =   $('#TotalPaymentDueRevenueReview').val();
        var NetPositionReview            =   $('#NetPositionReview').val();

        PreliminaryTaxReview             =   PreliminaryTaxReview.replace(',','');
        BalanceTaxPayableReview          =   BalanceTaxPayableReview.replace(',','');
        PreliminaryTaxNextReview         =   PreliminaryTaxNextReview.replace(',','');
        TotalPaymentDueRevenueReview     =   TotalPaymentDueRevenueReview.replace(',','');

        if(ReturnOutcome2 != 'NoLiRe'){
            if(ReturnOutcomeAmount2 == '' || ReturnOutcomeAmount2 == 0.00){
                toasterError('Please fill amount and try again!');
                return;
            }
        }                                                                   
        var RETURNS_ID              =   $('#RETURNS_ID').val();
         var dataJson               =   {   'RETURNS_ID'                    : RETURNS_ID,
                                            'ReturnStatus'                  : 'Passed Review Without Notes',
                                            'CoverEmailTemplate2'           : ReturnOutcome2,
                                            'PreliminaryTaxApplicable2'     : PreliminaryTaxApplicable2,
                                            'ReturnOutcomeAmount2'          : ReturnOutcomeAmount2,
                                            'deregistrationfromIncome2'     : deregistrationfromIncome2,
                                            'PreliminaryTaxReview'          : PreliminaryTaxReview,
                                            'BalanceTaxPayableReview'       : BalanceTaxPayableReview,
                                            'PreliminaryTaxNextReview'      : PreliminaryTaxNextReview,
                                            'TotalPaymentDueRevenueReview'  : TotalPaymentDueRevenueReview,
                                            'NetPositionReview'             : NetPositionReview,
                                        }
        AjaxHandler('admin/workflow/updateStatus', 'POST', 'json',dataJson, function(data,status,params){
            $('#passedReviewModal').modal('hide');
            if(data.status == 2){
                toasterError('Please Upload all documents and try again!');
            }else if(data.status == 0){
                toasterError('failed to update, Please try again later');
            }else if(data.status == 1){
                $('#ReturnStatus').val('Passed Review Without Notes');
                $('#statusLabel').html('Passed Review Without Notes');
                toasterSuccess('Status updated Successfully!'); 

                $('#cardReview').addClass('card-collapse');
                $("#cardReviewBody").css({"display": "none","overflow": "hidden","padding-top": "0px","padding-bottom": "0px"});
                
                $('#cardIssuetoClient').removeClass('card-collapse');
                $('#cardIssuetoClientBody').removeAttr("style");

            }    
        });
    }else{
        toasterError("To Perform this operation, the status should be 'Ready for Review'");
    }
}); 

$('#btnPassedReviewNoReview').click(function(){

    if($('#ReturnStatus').val() == 'Ready for Review'){

        var ReturnOutcome2               =   $('#ReturnOutcome2').val();
        var PreliminaryTaxApplicable2    =   $('#PreliminaryTaxApplicable2').val();
        var deregistrationfromIncome2    =   $('#deregistrationfromIncome2').val();
        var ReturnOutcomeAmount2         =   $('#ReturnOutcomeAmount2').val();
        ReturnOutcomeAmount2             =   ReturnOutcomeAmount2.replace(/[^\d.]/g, '');
        var PreliminaryTaxReview         =   $('#PreliminaryTaxReview').val();
        var BalanceTaxPayableReview      =   $('#BalanceTaxPayableReview').val();
        var PreliminaryTaxNextReview     =   $('#PreliminaryTaxNextReview').val();
        var TotalPaymentDueRevenueReview =   $('#TotalPaymentDueRevenueReview').val();
        var NetPositionReview            =   $('#NetPositionReview').val();

        PreliminaryTaxReview             =   PreliminaryTaxReview.replace(',','');
        BalanceTaxPayableReview          =   BalanceTaxPayableReview.replace(',','');
        PreliminaryTaxNextReview         =   PreliminaryTaxNextReview.replace(',','');
        TotalPaymentDueRevenueReview     =   TotalPaymentDueRevenueReview.replace(',','');

        if(ReturnOutcome2 != 'NoLiRe'){
            if(ReturnOutcomeAmount2 == '' || ReturnOutcomeAmount2 == 0.00){
                toasterError('Please fill amount and try again!');
                return;
            }
        }   
        var RETURNS_ID       =   $('#RETURNS_ID').val();

        var dataJson        =   {      
                                    'RETURNS_ID'                    : RETURNS_ID,
                                    'ReturnStatus'                  : 'Passed No Review',
                                    'CoverEmailTemplate2'           : ReturnOutcome2,
                                    'PreliminaryTaxApplicable2'     : PreliminaryTaxApplicable2,
                                    'ReturnOutcomeAmount2'          : ReturnOutcomeAmount2,
                                    'deregistrationfromIncome2'     : deregistrationfromIncome2,
                                    'PreliminaryTaxReview'          : PreliminaryTaxReview,
                                    'BalanceTaxPayableReview'       : BalanceTaxPayableReview,
                                    'PreliminaryTaxNextReview'      : PreliminaryTaxNextReview,
                                    'TotalPaymentDueRevenueReview'  : TotalPaymentDueRevenueReview,
                                    'NetPositionReview'             : NetPositionReview,
                                }
        AjaxHandler('admin/workflow/updateStatus', 'POST', 'json',dataJson, function(data,status,params){
            if(data.status == 2){
                toasterError('Please Upload all documents and try again!');
            }else if(data.status == 0){
                toasterError('failed to update, Please try again later');
            }else if(data.status == 1){
                $('#ReturnStatus').val('Passed No Review');
                $('#statusLabel').html('Passed No Review');
                toasterSuccess('Status updated Successfully!'); 

                $('#cardReview').addClass('card-collapse');
                $("#cardReviewBody").css({"display": "none","overflow": "hidden","padding-top": "0px","padding-bottom": "0px"});
                
                $('#cardIssuetoClient').removeClass('card-collapse');
                $('#cardIssuetoClientBody').removeAttr("style");

            }    
        });
    }else{
        toasterError("To Perform this operation, the status should be 'Ready for Review'");
    }
});   

$('#btnPassedReview').click(function(){

    if($('#ReturnStatus').val() == 'Ready for Review'){
        $('#passedReviewModal').modal({backdrop: 'static', keyboard: false});
    }else{
        toasterError("To Perform this operation, the status should be 'Ready for Review'");
    }
}); 

    jQuery(document).ready(function() { 
        handleWysihtml5();
    } );

    var handleWysihtml5 = function () {
          if (!jQuery().wysihtml5) {
              return;
          }

           //if ($('.wysihtml5').size() > 0) {
              $('.wysihtml5').wysihtml5({
                  "stylesheets": [BASE_URL+"/assets/plugins/bootstrap-wysihtml5/bootstrap-wysihtml5.css"]
              });
          //}
    } 

$('#btnIssuetoClientPreview').click(function(){

    var statusArray = ['Passed Review With Notes','Passed Review Without Notes','Passed No Review'];
    if($.inArray($('#ReturnStatus').val(), statusArray) !== -1){ 
        var CoverEmailTemplate          =   $('#ReturnOutcome2').val();
        var otherAttached               =   $("#otherAttached").val();
        var ReturnClientSource          =   $("#hReturnClientSource").val();
        var ReturnType                  =   $("#ReturnType").val();
        var PreliminaryTax              =   $("#PreliminaryTaxApplicable2").val();
        var RETURNS_YEAR                =   $("#RETURNS_YEAR").val();
        var FirstName                   =   $("#hFirstName").val();
        var LastName                    =   $("#hLastName").val();
        var ReturnOutcomeAmount         =   $("#ReturnOutcomeAmount2").val();
        var Emial                      =   $("#hEmial").val();
        if(CoverEmailTemplate != ''){
            var RETURNS_ID              =   $('#RETURNS_ID').val();
            var dataJson        =   {'RETURNS_ID' : RETURNS_ID,'CoverEmailTemplate' : CoverEmailTemplate,'PreliminaryTax' : PreliminaryTax,'ReturnType' : ReturnType,'ReturnClientSource' : ReturnClientSource,'ReturnStatus' : 'Sent to Client',
                                    'DocID' : otherAttached,'RETURNS_YEAR' : RETURNS_YEAR,'FirstName' : FirstName,'LastName' : LastName,'ReturnOutcomeAmount' : ReturnOutcomeAmount}
            AjaxHandler('admin/workflow/getTemplate', 'POST', 'json',dataJson, function(data,status,params){
                if(data.status == 0){
                    toasterError('Something went wrong!, Please try again later');
                }else if(data.status == 1){
                    var j=0;
                    var file=[];
                    $.each(data.files, function(index, rowData){
                        var a=(rowData.DisplayName).split('_');
                        file[j++] = (a[a.length-1]);
                        
                    });
                    var file=file.join(" , ");
                    
                    //handleWysihtml5();
                    $('#mailPreviewModal').modal({backdrop: 'static', keyboard: false});
                    $("#RPT_DATA").data("wysihtml5").editor.setValue(data.body);
                    $('#SUBJECT').val(data.subject);
                    $('#CC_MAIL').val(data.ccemail);
                    $('#BCC_MAIL').val(data.bccemail);
                    $('#TO_EMAIL').val(Emial);
                    $('#hKEY').val(data.key);
                    $('#Attachedfiles').html(file);
                }    
            });

        }else{
            toasterError('Please all fill fields and try again!');
        }
    }else{
        toasterError("To Perform this operation, the status should be in any othe following 'Passed Review With Notes','Passed Review Without Notes','Passed No Review'");
    }
});

$('#btnIssuetoClient').click(function(){

    var statusArray = ['Passed Review With Notes','Passed Review Without Notes','Passed No Review'];
    if($.inArray($('#ReturnStatus').val(), statusArray) !== -1){ 
        var CoverEmailTemplate      =   $('#ReturnOutcome').val();
        var otherAttached           =   $("#otherAttached").val();
        var mailBody                =   $('#RPT_DATA').val();
        var subject                 =   $('#SUBJECT').val();
        var bcc_mail                 =   $('#BCC_MAIL').val();
        var cc_mail                 =   $('#CC_MAIL').val();
        var Email                   =   $("#hEmial").val();
        var KEY                    =   $("#hKEY").val();
        if(CoverEmailTemplate != ''){
            var RETURNS_ID              =   $('#RETURNS_ID').val();
            
            var dataJson        =   {'RETURNS_ID' : RETURNS_ID,'CoverEmailTemplate' : CoverEmailTemplate,'key' : KEY,'to_mail' : Email,'cc_mail' : cc_mail,'bcc_mail' : bcc_mail,'subject' : subject,'mailBody' : mailBody,'ReturnStatus' : 'Sent to Client',
                                    'DocID' : otherAttached}
            AjaxHandler('admin/workflow/updateStatus', 'POST', 'json',dataJson, function(data,status,params){
                if(data.status == 2){
                    toasterError('Error: Please attach Draft Form11');
                }else if(data.status == 0){
                    toasterError('failed to update, Please try again later');
                }else if(data.status == 1){
                    $('#ReturnStatus').val('Sent to Client');
                    $('#statusLabel').html('Sent to Client');
                    $("#otherAttached").val('');
                    $('#mailPreviewModal').modal('hide');
                    toasterSuccess('Status updated Successfully!');  

                    $('#cardIssuetoClient').addClass('card-collapse');
                    $("#cardIssuetoClientBody").css({"display": "none","overflow": "hidden","padding-top": "0px","padding-bottom": "0px"});
                    
                    $('#cardClientApproval').removeClass('card-collapse');
                    $('#cardClientApprovalBody').removeAttr("style"); 

                }    
            });

        }else{
            toasterError('Please all fill fields and try again!');
        }
    }else{
        toasterError("To Perform this operation, the status should be in any othe following 'Passed Review With Notes','Passed Review Without Notes','Passed No Review'");
    }
});
$('#btnClientApprovalPreview').click(function(){

    if($('#ReturnStatus').val() == 'Approved by Client'){
        var DateApprovalReceived      =   $('#DateApprovalReceived').val();
        if(DateApprovalReceived != ''){
            var RETURNS_ID                  =   $('#RETURNS_ID').val();
            var FirstName                   =   $("#hFirstName").val();
            var LastName                    =   $("#hLastName").val();
            var Emial                      =   $("#hEmial").val();
            
            var dataJson        =   {'RETURNS_ID' : RETURNS_ID,'CoverEmailTemplate' : 'Filed with Revenue','FirstName' : FirstName,'LastName' : LastName,'DateApprovalReceived' : DateApprovalReceived,'ReturnStatus' : 'Filed with Revenue'}
            AjaxHandler('admin/workflow/getTemplate', 'POST', 'json',dataJson, function(data,status,params){
                if(data.status == 0){
                    toasterError('Something went wrong!, Please try again later');
                }else if(data.status == 1){
                    //handleWysihtml5();
                    $('#mailPreviewModal1').modal({backdrop: 'static', keyboard: false});
                    //$('#EMAIL_DATA').html(data.body);
                    $("#RPT_DATA1").data("wysihtml5").editor.setValue(data.body);
                    $('#SUBJECT1').val(data.subject);
                    $('#CC_MAIL1').val(data.ccemail);
                    $('#BCC_MAIL1').val(data.bccemail);
                    $('#TO_EMAIL1').val(Emial);
                    $('#hKEY').val(data.key);
                }    
            });

        }else{
            toasterError('Please fill all fields and try again!');
        }
    }else{
        toasterError("To Perform this operation, the status should be 'Approved by Client'");
    }
});  

$('#btnClientApproval').click(function(){

    if($('#ReturnStatus').val() == 'Approved by Client'){
        var DateApprovalReceived      =   $('#DateApprovalReceived').val();
        if(DateApprovalReceived != ''){
            var RETURNS_ID              =   $('#RETURNS_ID').val();
            var CoverEmailTemplate      =   $('#ReturnOutcome').val();
            var mailBody                =   $('#RPT_DATA1').val();
            var subject                 =   $('#SUBJECT1').val();
            var bcc_mail                =   $('#BCC_MAIL1').val();
            var cc_mail                 =   $('#CC_MAIL1').val();
            var Email                   =   $("#hEmial").val();
            var KEY                     =   $("#hKEY").val();
            
            var dataJson        =   {'RETURNS_ID' : RETURNS_ID,'DateApprovalReceived' : DateApprovalReceived,'key' : KEY,'to_mail' : Email,'cc_mail' : cc_mail,'bcc_mail' : bcc_mail,'subject' : subject,'mailBody' : mailBody,'ReturnStatus' : 'Filed with Revenue'}
            AjaxHandler('admin/workflow/updateStatus', 'POST', 'json',dataJson, function(data,status,params){
                if(data.status == 2){
                    toasterError('Please Upload all documents and try again!');
                }else if(data.status == 0){
                    toasterError('failed to update, Please try again later');
                }else if(data.status == 1){
                    $('#ReturnStatus').val('Filed with Revenue');
                    $('#statusLabel').html('Filed with Revenue');
                    $('#mailPreviewModal1').modal('hide');
                    toasterSuccess('Status updated Successfully!'); 

                    $('#cardClientApproval').addClass('card-collapse');
                    $("#cardClientApprovalBody").css({"display": "none","overflow": "hidden","padding-top": "0px","padding-bottom": "0px"});
                    
                    $('#cardPostFiling').removeClass('card-collapse');
                    $('#cardPostFilingBody').removeAttr("style");  
                }    
            });

        }else{
            toasterError('Please fill all fields and try again!');
        }
    }else{
        toasterError("To Perform this operation, the status should be 'Approved by Client'");
    }
});  

$('#btnActionRequired').click(function(){

    if($('#ReturnStatus').val() == 'Filed with Revenue'){
        var filedForm11      =   $('#filedForm11').val();
        if($('#postFilingTasks').val() == 1 && filedForm11 != ''){
            var RETURNS_ID              =   $('#RETURNS_ID').val();
            
            var dataJson        =   {'RETURNS_ID' : RETURNS_ID,'filedForm11' : filedForm11,'ReturnStatus' : 'Action reqd from Revenue assement'}
            AjaxHandler('admin/workflow/updateStatus', 'POST', 'json',dataJson, function(data,status,params){
                if(data.status == 2){
                    toasterError('Please Upload all documents and try again!');
                }else if(data.status == 0){
                    toasterError('failed to update, Please try again later');
                }else if(data.status == 1){
                    $('#ReturnStatus').val('Action reqd from Revenue assement');
                    $('#statusLabel').html('Action reqd from Revenue assement');
                    toasterSuccess('Status updated Successfully!');  

                    // $('#cardInvoicing').addClass('card-collapse');
                    // $("#cardInvoicingBody").css({"display": "none","overflow": "hidden","padding-top": "0px","padding-bottom": "0px"});
                }    
            });

        }else{
            toasterError('Please Upload all documents,Fill fields and try again!');
        }
    }else{
        toasterError("To Perform this operation, the status should be 'Filed with Revenue'");
    }
}); 

$('#btnSendToClientPreview').click(function(){

    if($('#ReturnStatus').val() == 'Filed with Revenue'){

        var filedForm11      =   $('#filedForm11').val();
        if(filedForm11 != ''){

            var RETURNS_ID              =   $('#RETURNS_ID').val();
             var FirstName              =   $("#hFirstName").val();
            var LastName                =   $("#hLastName").val();
            var Emial                   =   $("#hEmial").val();
            var RETURNS_YEAR                =   $("#RETURNS_YEAR").val();
            //var dataJson                =   {}
            var dataJson                =   {'RETURNS_ID' : RETURNS_ID,'CoverEmailTemplate' : 'Post Filing Task Completed','ReturnStatus' : 'Post Filing Task Completed','RETURNS_YEAR' : RETURNS_YEAR,'FirstName' : FirstName,'LastName' : LastName,'filedForm11' : filedForm11};
            AjaxHandler('admin/workflow/getTemplate', 'POST', 'json',dataJson, function(data,status,params){
                //alert('wwwww');return;
                if(data.status == 0){
                    toasterError('Something went wrong!, Please try again later');
                }else if(data.status == 1){
                    //handleWysihtml5();
                    $('#mailPreviewModal2').modal({backdrop: 'static', keyboard: false});
                    //$('#EMAIL_DATA').html(data.body);
                    $("#RPT_DATA2").data("wysihtml5").editor.setValue(data.body);
                    $('#SUBJECT2').val(data.subject);
                    $('#CC_MAIL2').val(data.ccemail);
                    $('#BCC_MAIL2').val(data.bccemail);
                    $('#TO_EMAIL2').val(Emial);
                    $('#hKEY').val(data.key);
                }    
            });

        }else{
            toasterError('Please fill all fields and try again!');
        }
    }else{
        toasterError("To Perform this operation, the status should be 'Filed with Revenue'");
    }
});

$('#btnSendToClient').click(function(){

    if($('#ReturnStatus').val() == 'Filed with Revenue'){
        var filedForm11      =   $('#filedForm11').val();
        if(filedForm11 != ''){
            
            var RETURNS_ID              =   $('#RETURNS_ID').val();
            var CoverEmailTemplate      =   $('#ReturnOutcome').val();
            var mailBody                =   $('#RPT_DATA2').val();
            var subject                 =   $('#SUBJECT2').val();
            var bcc_mail                =   $('#BCC_MAIL2').val();
            var cc_mail                 =   $('#CC_MAIL2').val();
            var Email                   =   $("#hEmial").val();
            var KEY                     =   $("#hKEY").val();

            var dataJson        =   {'RETURNS_ID' : RETURNS_ID,'filedForm11' : filedForm11,'key' : KEY,'to_mail' : Email,'cc_mail' : cc_mail,'bcc_mail' : bcc_mail,'subject' : subject,'mailBody' : mailBody,'ReturnStatus' : 'Post Filing Task Completed'}
            AjaxHandler('admin/workflow/updateStatus', 'POST', 'json',dataJson, function(data,status,params){
                if(data.status == 2){
                    toasterError('Please Upload all documents and try again!');
                }else if(data.status == 0){
                    toasterError('failed to update, Please try again later');
                }else if(data.status == 1){
                    $('#ReturnStatus').val('Post Filing Task Completed');
                    $('#statusLabel').html('Post Filing Task Completed');
                    $('#mailPreviewModal2').modal('hide');
                    toasterSuccess('Status updated Successfully!');  

                    $('#cardPostFiling').addClass('card-collapse');
                    $("#cardPostFilingBody").css({"display": "none","overflow": "hidden","padding-top": "0px","padding-bottom": "0px"});
                    
                    $('#cardInvoicing').removeClass('card-collapse');
                    $('#cardInvoicingBody').removeAttr("style");
                }    
            });

        }else{
            toasterError('Please fill all fields and try again!');
        }
    }else{
        toasterError("To Perform this operation, the status should be 'Filed with Revenue'");
    }
});

$('#btnInvoicing').click(function(){

    if($('#ReturnStatus').val() == 'Post Filing Task Completed'){
        var FeeCharged              =   $('#FeeCharged').val();
        var InvoiceType             =   $('#InvoiceType').val();
        var InvoiceIssuedDate       =   $('#InvoiceIssuedDate').val();

        if(FeeCharged != '' && InvoiceIssuedDate != ''){
            var RETURNS_ID              =   $('#RETURNS_ID').val();
            
            var dataJson        =   {'RETURNS_ID' : RETURNS_ID,'InvoiceIssuedDate' : InvoiceIssuedDate,'InvoiceType' : InvoiceType,'FeeCharged' : FeeCharged,'ReturnStatus' : 'Invoicing complete'}
            AjaxHandler('admin/workflow/updateStatus', 'POST', 'json',dataJson, function(data,status,params){
                if(data.status == 0){
                    toasterError('failed to update, Please try again later');
                }else if(data.status == 1){
                    $('#ReturnStatus').val('Invoicing complete');
                    $('#statusLabel').html('Invoicing complete');
                    toasterSuccess('Status updated Successfully!');  

                    $('#cardInvoicing').addClass('card-collapse');
                    $("#cardInvoicingBody").css({"display": "none","overflow": "hidden","padding-top": "0px","padding-bottom": "0px"});
                }    
            });

        }else{
            toasterError('Please Fill fields and try again!');
        }
    }else{
        toasterError("To Perform this operation, the status should be 'Post Filing Task Completed'");
    }
});

$('#overridefee').click(function(){
    if( $(this).is(':checked') && $('#H_ITAX_PRIVILEGED_USER').val() != 1){
        $(this).prop('checked', false);
        toasterError("You have no privilege to perform this action");
        return;
    }
});

$('#btnNotRequired').click(function(){

    if($('#H_ITAX_PRIVILEGED_USER').val() != 1){
        toasterError("You have no privilege to perform this action");
        return;
    }

    toasterConfirm(function(data){
        if(data.isConfirmed){
            var statusArray = ['Invoicing complete','Post Filing Task Completed'];
            if($.inArray($('#ReturnStatus').val(), statusArray) !== -1){ 
                toasterError("To Perform this operation, the status should not be 'Post Filing Task Completed' & 'Invoicing complete'");
            }else{
                var returnID  = $('#RETURNS_ID').val();
                $('#itaxId').val(returnID);
                $('#NotRequiredBtnDiv').show();
                $('#NotRequiredCloseBtnDiv').hide();
                $('#NotRequiredReasonModal').modal('show'); 
            }
        }else{
            datatable.setActiveAll(false);
        }
    });
    
});  


$('#UpdateNotRequiredReason').click(function(){
                var RETURNS_ID             =   $('#itaxId').val();
                var NotRequiredFileReturnReason      =   $('input[name="NotRequiredReason"]:checked').val();
                var NotRequiredFileReturnReasonOther =   $('#NotRequiredReasonOther').val();
                if(!NotRequiredFileReturnReason){
                   toasterError('Please select the reason!');
                }else if(NotRequiredFileReturnReason == 'Other - enter reason below' && NotRequiredFileReturnReasonOther == ''){
                   toasterError('Please enter reason!');
                }else{
                    
                    var dataJson               =   {'RETURNS_ID' : RETURNS_ID,'ReturnStatus' : 'Not Required File Return', 'NotRequiredFileReturnReason': NotRequiredFileReturnReason,'NotRequiredFileReturnReasonOther' : NotRequiredFileReturnReasonOther}
                    AjaxHandler('admin/workflow/updateStatus', 'POST', 'json',dataJson, function(data,status,params){
                        if(data.status == 0){
                            toasterError('failed to update, Please try again later');
                            $('#NotRequiredReasonModal').modal('hide');
                        }else if(data.status == 1){
                            toasterSuccess('Status updated Successfully!'); 
                            $('#ReturnStatus').val('Not Required File Return');
                            $('#statusLabel').html('Not Required File Return'); 
                            $('#btnNotRequired').hide();
                            $('#NotRequiredReasonModal').modal('hide');
                        }    
                    });
                }
});

$(document).on('change', '.NotRequiredReasonCls', function() {
   var reason = $('input[name="NotRequiredReason"]:checked').val();
   if(reason == 'Other - enter reason below'){
        $('#NotRequiredReasonOther').prop('disabled',false);
   }else{
        $('#NotRequiredReasonOther').val('');
        $('#NotRequiredReasonOther').prop('disabled',true);
   }
});

$('#NoRquiredReasonInfo').click(function(){
    var RETURNS_ID             =   $('#RETURNS_ID').val();
    var dataJson        =   {'RETURNS_ID' : RETURNS_ID,};
    AjaxHandler('admin/workflow/getItaxReturnDetails', 'POST', 'json',dataJson, function(data,status,params){
                    if(data.status == 0){
                        toasterError('failed to update, Please try again later');
                        
                    }else if(data.status == 1){
                        var value = data.data.NotRequiredFileReturnReason;
                        if(value == 'Other - enter reason below'){
                            $('#NotRequiredReasonOther').val(data.data.NotRequiredFileReturnReasonOther);
                        }
                        $("input[name=NotRequiredReason][value='" + value + "']").prop('checked', true);
                        $('#NotRequiredBtnDiv').hide();
                        $('#NotRequiredCloseBtnDiv').show();
                        $('#NotRequiredReasonModal').modal('show');
                    }    
                });
});
$('#ClientQuery').click(function(){
    var RETURNS_ID             =   $('#RETURNS_ID').val();
    var dataJson        =   {'RETURNS_ID' : RETURNS_ID,};
    AjaxHandler('admin/workflow/getItaxReturnDetails', 'POST', 'json',dataJson, function(data,status,params){
                    if(data.status == 0){
                        toasterError('failed to update, Please try again later');
                        
                    }else if(data.status == 1){
                        var value = data.data.ClientQuery;
                        $("#ClientQuerytxt").val(value);
                        $('#ClientQueryModal').modal('show');
                    }    
                });
});

$(document).on('change', '#filedForm11', function() {
    if($(this).val() == 'YES'){
        $("#sntClient").removeClass('disable-Cursor');
        $("#actnRequired").addClass('disable-Cursor');
        $("#btnSendToClientPreview").removeClass('disabled');
        $("#btnActionRequired").addClass('disabled');
    }else if($(this).val() == 'NO'){
        $("#sntClient").addClass('disable-Cursor');
        $("#actnRequired").removeClass('disable-Cursor');
        $("#btnActionRequired").removeClass('disabled');
        $("#btnSendToClientPreview").addClass('disabled');
    }else{
        $("#sntClient").addClass('disable-Cursor');
        $("#actnRequired").addClass('disable-Cursor');
        $("#btnActionRequired").addClass('disabled');
        $("#btnSendToClientPreview").addClass('disabled');
    }
});

$(document).on('change', '#ReturnOutcome', function() {
    
    $("#CoverEmailTemplate").val($(this).val());
    if($(this).val() == 'Liability' || $(this).val() == 'Refund'){
        $("#ReturnOutcomeContainer").removeClass('col-lg-4');
        $("#ReturnOutcomeContainer").addClass('col-lg-2');
        $("#ReturnOutcomeAmountContainer").show();
    }else{
        $("#ReturnOutcomeContainer").removeClass('col-lg-2');
        $("#ReturnOutcomeContainer").addClass('col-lg-4');
        $("#ReturnOutcomeAmountContainer").hide();
        $("#ReturnOutcomeAmount").val('0.00');
        $("#ReturnOutcomeAmount").trigger('keyup');
    }
});

$(document).on('change', '#ReturnOutcome2', function() {
    
    $("#CoverEmailTemplate2").val($(this).val());
    if($(this).val() == 'Liability' || $(this).val() == 'Refund'){
        $("#ReturnOutcomeContainer2").removeClass('col-lg-4');
        $("#ReturnOutcomeContainer2").addClass('col-lg-2');
        $("#ReturnOutcomeAmountContainer2").show();
    }else{
        $("#ReturnOutcomeContainer2").removeClass('col-lg-2');
        $("#ReturnOutcomeContainer2").addClass('col-lg-4');
        $("#ReturnOutcomeAmountContainer2").hide();
        $("#ReturnOutcomeAmount2").val('0.00');
        $("#ReturnOutcomeAmount2").trigger('keyup');
    }
});

/*$('#receiptNoteSave').click(function(){

    var length  =   $('#expenseReceiptTable').find('tbody').find('tr.fileData').length;
    if(length > 0){

        var expenseLineId   =   $('#EXPENSE_LINE_ID').val();
        var note            =   $('#RECEIPT_NOTE').val();
        if(note == ''){

            toasterError('Add note');
            return false;
        }else{

            var dataJson    =   {'expenseLineId' : expenseLineId, 'note' : note}
            AjaxHandler('expenseclaims/saveReceiptNote', 'POST', 'json',dataJson, function(data,status,params){

                if(data.status == 1){
                    
                    toasterSuccess('Receipt Note Added Successfully');
                }         
            })
        }
    }else{

        toasterError('Please Add Receipt First');
    }
    

})*/

$(document).on('change', '#OutstandingFees', function() {
    if($(this).val() == 1){
        $(".feerelated").show();
    }else{
        $(".feerelated").hide();
    }
});

$(document).on('click','.clsFile',function(){

    var id          =   $(this).attr('id');
    var name        =   $(this).parent().prev().prev().text();
    AjaxHandler('admin/workflow/getFileURL/'+id, 'GET', 'json', {}, function(data,status,params){
        if(data.preSignedUrl){
            var filename  = atob(params.fileKey);
            filename = filename.substring(filename.lastIndexOf('/')+1);
            
            var a = document.createElement("a"); // safari doesn't support this yet
            if (typeof a.download === 'undefined') {
                window.location.href = data.preSignedUrl;
            } else {
                a.href = data.preSignedUrl;
                //a.target = "_blank";
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                setTimeout(function () { a.parentNode.removeChild(a);}, 100);  //clean up <a>
            }
            
        }
    },{'fileKey':id});
});

/*function downloadFile(name,id){

    $.ajax({
        url         :   HOST_URL+"/temp/document/"+id+'_'+name,
        method      :   'GET',
        xhrFields   :   {
            responseType    :   'blob'
        },
        success : function (data) {
            var a       =   document.createElement('a');
            var url     =   window.URL.createObjectURL(data);
            a.href      =   url;
            a.download  =   name;
            document.body.append(a);
            a.click();
            a.remove();
            window.URL.revokeObjectURL(url);
            removeTemp("temp/document/"+id+'_'+name);
        }
    });
}
function removeTemp(fName){

    var dataJson = {'name' : fName};
    AjaxHandler('expenseclaims/removeTemp', 'POST', 'json', dataJson, function(data,status,params){
        if(data.status ==1){

        }                        
    });
}*/


$(document).on('click','.removeFile',function(){

    var row                     =   $(this).closest('tr');
    var col                     =   $(this);
    var RETURNS_ID          =   $('#RETURNS_ID').val();
    var dmsId               =   $(this).attr('id');
    var dataJson            =   {'DMS_ID': dmsId, 'RETURNS_ID': RETURNS_ID};
    toasterConfirm(function(data){
        if(data.isConfirmed){
            AjaxHandler('admin/workflow/deleteDoc', 'POST', 'json',dataJson, function(data,status,params){       
                if(data.status == 1){

                    toasterSuccess("Deleted Successfully");
                    $(row).remove();
                    var length  =   $('#documentTable').find('tbody').find('tr.fileData').length;
                }else{
                    toasterError(data.message);
                }
            },'','','Yes, Delete');
        }else{
            datatable.setActiveAll(false);
        }
    });
    
});


/*function showExpenseTypeDetails(expnseType = '',expnseTypeText = ''){

    if(expnseType == ''){

        var expnseType      =   $('#expnseType').val();
        var expnseTypeText  =   $('#expnseType option:selected').text();
        if(expnseType == ''){

            toasterError('Please Select an Expense type');
            return false;

        }
    }

    var dataJson        =   {'expenseTypeId' : expnseType} 
    AjaxHandler('expenseclaims/getExpenseTypeDetails', 'POST', 'json',dataJson, function(data,status,params){
        if(data.status == 1){
            
            console.log(data.data.data)
            $('.textHeading').text(expnseTypeText);
            $('.offCanvas-para').text(data.data.data);
            $('#EXPENSE_TYPE').val(expnseType);
            CreateFormControl.init('expenseTypeText');

        }         
    }) 

}

$(document).on('change','#EXPENSE_TYPE',function(){

    var expenseType =   $(this).val();
    var expenseText =   $('#EXPENSE_TYPE option:selected').text();
    showExpenseTypeDetails(expenseType,expenseText);
    
})*/

function formValidate(type = ''){

    var form =  $("#formExpense");
    var emptyerror      = "Please fill out this field."; 
    var errornotice     = $("#errorExpense");
    var ErrCount        =   0;
    $('input').removeClass('errorExpense');
    $('select').removeClass('errorExpense');
        //Validate required fields
        $('#addPersonalExpenseTable tbody tr').each(function(i, element) {
            var html        =   $(this).html();
            var purchaseDisc            =   $(this).find('.purchaseDisc').val();
            var amount                   =   $(this).find('.amount').val();
            var expenseType             =   $(this).find('.expenseType').val();
            var purchaseDate            =   $(this).find('.purchaseDate').val(); 
            if(i == 0  && amount == 0 && purchaseDisc == '' && expenseType == ''){
                
                $(this).find('.amount,.expenseType,.purchaseDisc').addClass("errorExpense");
                /*input.val(emptyerror);*/
                $(this).find('.purchaseDate,.amount,.expenseType,.purchaseDisc').attr("placeholder", emptyerror);
                errornotice.slideDown(750);
                ErrCount = 1;
            }

            if(amount == 0){
                 $(this).find('.amount').addClass("errorExpense");
                
                $(this).find('.amount').attr("placeholder", emptyerror);
                errornotice.slideDown(750);
                ErrCount = 1 ;
            }

            if(purchaseDisc == ''){
                 $(this).find('.purchaseDisc').addClass("errorExpense");
                
                $(this).find('.purchaseDisc').attr("placeholder", emptyerror);
                errornotice.slideDown(750);
                ErrCount = 1;
            }

            if(purchaseDate == ''){
                 $(this).find('.purchaseDate').addClass("errorExpense");
                
                $(this).find('.purchaseDate').attr("placeholder", emptyerror);
                errornotice.slideDown(750);
                ErrCount = 1;
            }
            if(expenseType == ''){
                 $(this).find('.expenseType').addClass("errorExpense");
                
                $(this).find('.expenseType').attr("placeholder", emptyerror);
                errornotice.slideDown(750);
                ErrCount = 1;
            }
            
        });

    

      if(ErrCount == 0){
        if(type == 1){

            $('#FINALIZE').val(1);
        }else{

            $('#FINALIZE').val(0);
        }
        toasterConfirm(function(data){
            if(data.isConfirmed){
                document.forms[0].submit(); 
            }else{
            }  
        });

      }else{

        window.scrollTo(0, 0);
      }

}

$('.expenseInput').on("keyup change",function(){
    buttonChange('expenseInput','btnSaveExpenseDraft');
    buttonChange('expenseInput','btnSaveExpense');
});

/*$('body').on('focus',".purchaseDate", function(){
        $(this).datepicker({
                    templates   :   DATE_ARROWS,
                    format      :   DATE_FORMAT,
                    autoclose   :   true,
        });
});*/

$(document).on('focus', '#addPersonalExpenseTable tbody', function() {
    var finalize    =   $('#FINALIZE').val();
    if(finalize != 1){
        $('.purchaseDate').each(function() {
           $(this).datepicker({
                        templates   :   DATE_ARROWS,
                        format      :   DATE_FORMAT,
                        autoclose   :   true,
            }); 
        });
    }
});


 
var KTUppy = function () {
    const Tus = Uppy.Tus;
    const XHRUpload = Uppy.XHRUpload;
    const ProgressBar = Uppy.ProgressBar;
    const StatusBar = Uppy.StatusBar;
    const FileInput = Uppy.FileInput;
    const Informer = Uppy.Informer;

    var initUppy = function(){

        var endpoint                        =   'admin/workflow/upload';
        var RETURNS_ID                      =   $('#RETURNS_ID').val();
        var RETURNS_YEAR                    =   $('#RETURNS_YEAR').val();
        var DOC_TYPE                        =   $('#DOC_TYPE').val();
        var WorkCommencementOtherDocType    =   $('#OtherDocumentType').val();
        var DOC_TYPE1                       =   DOC_TYPE;

        if( (DOC_TYPE == 'LONG_CHECKLIST' || DOC_TYPE == 'SHORT_CHECKLIST') && ( ($('#ReturnStatus').val() != 'Checklist Outstanding') && ($('#ReturnStatus').val() != 'Checklist Received') ) ){
            toasterError('Unable to upload LONG CHECKLIST/SHORT CHECKLIST.Please check the status');
            return;
        }
        var allowedType = [];
        if(DOC_TYPE == 'DRAFT_FORM_11'){
            allowedType = ['.pdf'];
        }else if(DOC_TYPE == 'PREPOPULATED_FORM11' || DOC_TYPE == 'UPDATED_ROS_FORM_11'){
            allowedType = ['.f11'];
        }else{
            allowedType = ['.jpg','.png','.gif','.doc','.pdf','.xlsx','.xls','.docx']
        }
        var docOtherType    =   '';
        var Doc_Other       =   '';
        if(DOC_TYPE == 'OTHER_DOC'){
           docOtherType     =   $('#OtherDocType').val();
           docOtherType     =   docOtherType.replace(' ','_');
           Doc_Other        =   docOtherType.toUpperCase();
           DOC_TYPE1         =   Doc_Other;
        }
        var meta            =   {RETURNS_ID : RETURNS_ID,DOC_TYPE:DOC_TYPE1,RETURNS_YEAR:RETURNS_YEAR,WorkCommencementOtherDocType:WorkCommencementOtherDocType};

        var uppyDrag = Uppy.Core({
            autoProceed: true,

            restrictions: {
                maxFileSize: 10485760, // 10mb                
                maxNumberOfFiles: 15,
                minNumberOfFiles: 1,
                allowedFileTypes: allowedType,

            }
        });

        uppyDrag.use(Uppy.DragDrop, { target: ' .uppy-drag'});
        uppyDrag.use(ProgressBar, {
            target: ' .uppy-progress',
            hideUploadButton: false,
            hideAfterFinish: false,
        });
        
        
        uppyDrag.use(Informer, { target: ' .uppy-informer' });
        uppyDrag.use(XHRUpload, { endpoint: '/'+endpoint });
        uppyDrag.on('file-added', (file) => {
            startProcessing();
            meta.fileId         =   file.id;
            // var expenseLineId   =   $('#EXPENSE_LINE_ID').val();
            // var description     =   $('#RECEIPT_NOTE').val();
            // meta.ExpenseLineId  =   expenseLineId;
            // meta.Description    =   description;
            uppyDrag.setFileMeta(file.id, meta)
        })
        uppyDrag.on('upload-success', (file, response) => {
            uppyDrag.removeFile(file.id);
            var data    =   response.body.data;
            $('#OtherDocType').val('');
            //console.log(response);
            if(data == 'exists'){
                toasterError('File already exists for the type');
            }else if(response.body.status == 0){
                toasterError('Failed to upload');
            }else{
                
                if(DOC_TYPE == 'OTHER_DOC'){
                    refreshDocumentPanel();
                }
                addUploadedDocs(data,DOC_TYPE); 
                if(DOC_TYPE != 'OTHER_DOC'){
                    showcount();
                }
                if(DOC_TYPE == 'LONG_CHECKLIST' || DOC_TYPE == 'SHORT_CHECKLIST'){
                    $('#ReturnStatus').val('Checklist Received');
                    $('#statusLabel').html('Checklist Received');
                }
            }
            stopProcessing();
        })
        //$('.uppy-DragDrop-note').html('.pdf');
    }

    return {
        // public functions
        init: function() {
            initUppy();
             
        }
    };
}();



KTUtil.ready(function() {

     CreateFormControl.init('kt_create_form');

    /*instantiate the cards to enable toggle function*/
    var cardFees                =   new KTCard('cardFees');
    var cardPreReturnTasks      =   new KTCard('cardPreReturnTasks');
    var cardWorkCommencement    =   new KTCard('cardWorkCommencement');
    var cardReview              =   new KTCard('cardReview');
    var cardIssuetoClient       =   new KTCard('cardIssuetoClient');
    var cardClientApproval      =   new KTCard('cardClientApproval');
    var cardPostFiling          =   new KTCard('cardPostFiling');
    var cardInvoicing           =   new KTCard('cardInvoicing');
    var cardNotes               =   new KTCard('cardNotes');
    //$( ".btn-toggle-card" ).click();
    
    // $( "#cardReview" ).click();
    // $( "#cardIssuetoClient" ).click();
    // $( "#cardClientApproval" ).click();
    // $( "#cardPostFiling" ).click();
    // $( "#cardInvoicing" ).click();
   
    $('.clsCard').on('click',function(e){
        if ($(e.target).hasClass('clsCard')) {
            $(this).find('a[data-card-tool="toggle"]')[0].click();
        }
    });

    $('a[data-card-tool="toggle"').click(function(){
        if($(this).closest('.card').find('.datatable').length)
            $(this).closest('.card').find('.datatable').KTDatatable().reload();
    });

    $('#filedForm11').trigger('change');

   if($('#PreliminaryTaxApplicable').val() == 'YES'){
        $('#PreliminaryTaxRelated').show();
   }else{
        $('#PreliminaryTaxRelated').hide();
        $('#PreliminaryTax').val('');
        $('#BalanceTaxPayable').val('');
        $('#PreliminaryTaxNext').val('');
        $('#TotalPaymentDueRevenue').val('');
        $('#NetPosition').val('');
   }

   if($('#PreliminaryTaxApplicable2').val() == 'YES'){
        $('#PreliminaryTaxRelatedReview').show();
   }else{
        $('#PreliminaryTaxRelatedReview').hide();
        $('#PreliminaryTaxReview').val('');
        $('#BalanceTaxPayableReview').val('');
        $('#PreliminaryTaxNextReview').val('');
        $('#TotalPaymentDueRevenueReview').val('');
        $('#NetPositionReview').val('');
   }

});

$("#FeeReturn").keyup(function(){
    if($('#FeeReturn').val().match(new RegExp('^[+-]?([0-9]+\.?[0-9]*|\.[0-9]+)$')) && $('#FeeReturn').val() != '' && $('#FeeReturn').val() >0){
        $('#FeeCharged').val($('#FeeReturn').val());
        $("#FeeCharged").prop("readonly", true);
        $('#FeeChargedlabel').html('Fee to be charged (ex VAT)');
    }else{
        toasterError('Please Enter a Positive Numeric value')
    }
  
});


function saveSurveyChkToPdf() {
    var RETURNS_ID          =   $('#RETURNS_ID').val();
    var dataJson        = {   'Id'          : RETURNS_ID}; 
    AjaxHandler('admin/workflow/DownloadReceivedChecklistPDf', 'POST', 'json',dataJson, function(data,status,params){
       Survey.StylesManager.applyTheme("modern");       
       var surveyJSON = data.Question;
       var survey                       =   new Survey.Model(surveyJSON);
       var answers                      =   JSON.parse(data.Answers);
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
        // compress: false
    };
    var surveyPDF = new SurveyPDF.SurveyPDF(surveyJSON, options);
    surveyPDF.data = answers;
    surveyPDF.save('ReturnedChecklist.pdf');
    })

}


$(document).on('change','#CoverEmailTemplate',function(){

    var CoverEmailTemplate          =   $(this).val();
    var PreliminaryTaxApplicable    =   $('#PreliminaryTaxApplicable').val();
    var ReturnType                  =   $('#ReturnType').val();
    var RETURNS_ID                  =   $('#RETURNS_ID').val();
    if(PreliminaryTaxApplicable !='' && ReturnType !=''){

        var dataJson        = {   'CoverEmailTemplate'          : CoverEmailTemplate,
                                  'PreliminaryTaxApplicable'    : PreliminaryTaxApplicable,
                                  'ReturnType'                  : ReturnType,
                                  'RETURNS_ID'                  : RETURNS_ID
                              }; 
        AjaxHandler('admin/workflow/getCoverEmailTemplate', 'POST', 'json',dataJson, function(data,status,params){
            console.log(data.EmailText);

            $('#EmailTextModal').modal('show'); 
            $('.EmailTemplateEdit').css('display','block');
            $('#EmailTextShow').css('display','none');
            $('#UpdateEmailTemp').show();
            $('#EmailText').data("wysihtml5").editor.setValue(data.EmailText);
            $('#EmailTempId').val(data.Id);
        })
    }else{
        toasterError("Please Select Mandatory Fields to Select relevant cover email template.")
    } 
    
})
CoverEmailTemplate
$(document).on('click','#UpdateEmailTemp',function(){

    var EmailText           =   $('#EmailText').data("wysihtml5").editor.getValue();
    var RETURNS_ID          =   $('#RETURNS_ID').val();

    var dataJson        = {   
                              'Id'                  : RETURNS_ID,
                              'UpdatedEmailText'    : EmailText,
                          }; 

    AjaxHandler('admin/workflow/UpdateCoverEmailTemplate', 'POST', 'json',dataJson, function(data,status,params){
        if(data.status == 1){
            toasterSuccess('Email Template Updated Successfully');
            location.reload();
            $('#EmailTextModal').modal('hide'); 
        }
    }) 
    
})

$(document).on('click','#ShowEmailText',function(){
        $('#EmailTextModal').modal('show');    
        $('.EmailTemplateEdit').css('display','none');
        $('#UpdateEmailTemp').hide();
        $('#EmailTextShow').css('display','block');
    
})

$(document).on('click','.removeTypeFile',function(){

    //var row                     =   $(this).closest('tr');
    //var col                     =   $(this);
   // var RETURNS_ID          =   $('#RETURNS_ID').val();
    var RETURNS_ID             =   $(this).attr('id');
    var DOC_TYPE               =   $(this).attr('data-type');
    var dataJson            =   {'DOC_TYPE': DOC_TYPE, 'RETURNS_ID': RETURNS_ID};
    toasterConfirm(function(data){
        if(data.isConfirmed){
            AjaxHandler('admin/workflow/deleteDocType', 'POST', 'json',dataJson, function(data,status,params){       
                if(data.status == 1){
                    toasterSuccess("Deleted Successfully");
                    refreshDocumentPanel();
                    _offcanvasObject.show();

                }else{
                    toasterError(data.message);
                }
            },'','','Yes, Delete');
        }else{
            datatable.setActiveAll(false);
        }
    });
    
});

$(document).on('click','#MarkAsUrgent',function(){

    var RETURNS_ID          =   $('#RETURNS_ID').val();   
    var dataJson            =   {'RETURNS_ID': RETURNS_ID};
    toasterConfirm(function(data){
        if(data.isConfirmed){
            AjaxHandler('admin/workflow/MarkAsUrgentReturn', 'POST', 'json',dataJson, function(data,status,params){       
                if(data.status == 1){
                    toasterSuccess("Updated Successfully");
                    location.reload();
                }else{
                    toasterError(data.message);
                }
            });
        }else{
            datatable.setActiveAll(false);
        }
    });
    
});
$(document).on('click','#ChangeReturnStatus',function(){
    if($('#H_ITAX_STATUS_UPDATE').val() != 1){
        toasterError("You don't have permission to do this");
        return;
    }
        $('#ChangeReturnStatusModal').modal('show');
    
});

$(document).on('click','#UpdateReturnStatus',function(){
    var RETURNS_ID          =   $('#RETURNS_ID').val();
    var ReturnStatus        =   $('#Status').val();
    var dataJson            =   {'RETURNS_ID': RETURNS_ID, 'ReturnStatus' : ReturnStatus};
    AjaxHandler('admin/workflow/UpdateReturnStatus', 'POST', 'json',dataJson, function(data,status,params){       
        if(data.status == 1){
            toasterSuccess("Updated Successfully");
            location.reload();
        }else{
            toasterError(data.message);
        }
    });    
});

function OnButtonDown(btn) {
  var IdToBeCopied = btn.id;
  var $temp = $("<input>");
  $("body").append($temp);
  $temp.val($('#'+IdToBeCopied).text()).select();
  document.execCommand("copy");
  $temp.remove();
}

$(document).on('change', '#PreliminaryTaxApplicable', function() {
   if($(this).val() == 'YES'){
        $('#PreliminaryTaxRelated').show();
   }else{
        $('#PreliminaryTaxRelated').hide();
        $('#PreliminaryTax').val('');
        $('#BalanceTaxPayable').val('');
        $('#PreliminaryTaxNext').val('');
        $('#TotalPaymentDueRevenue').val('');
        $('#NetPosition').val('');
   }
});

$("#PreliminaryTax").keyup(function(){
    var PreliminaryTax  =   $('#PreliminaryTax').val();
    PreliminaryTax      =   PreliminaryTax.replace(',','');
    if(PreliminaryTax.match(new RegExp('^[+-]?([0-9]+\.?[0-9]*|\.[0-9]+)$')) && PreliminaryTax != '' && PreliminaryTax >= 0){
        CalcBalancePay();
    }else{
        $('#PreliminaryTax').val('');
        $('#BalanceTaxPayable').val('');
        $('#TotalPaymentDueRevenue').val('');
        toasterError('Please Enter a Positive Numeric value')
   }
});
$("#ReturnOutcomeAmount").keyup(function(){
    if($('#PreliminaryTaxApplicable').val() == 'YES'){
        CalcBalancePay();
    }
});

$("#PreliminaryTaxNext").keyup(function(){
    var PreliminaryTaxNext        =   $('#PreliminaryTaxNext').val();
    PreliminaryTaxNext            =   PreliminaryTaxNext.replace(',','');
    if(PreliminaryTaxNext.match(new RegExp('^[+-]?([0-9]+\.?[0-9]*|\.[0-9]+)$')) && PreliminaryTaxNext != '' && PreliminaryTaxNext >= 0){
            CalcRevenuePay();

    }else{
        $('#PreliminaryTaxNext').val('');
        $('#TotalPaymentDueRevenue').val('');
        $('#NetPosition').val('')
        toasterError('Please Enter a Positive Numeric value')
   }
});

function CalcBalancePay(){
    var ReturnOutcomeAmount     =   $('#ReturnOutcomeAmount').val();
    var PreliminaryTax          =   $('#PreliminaryTax').val();
    if(ReturnOutcomeAmount){
        ReturnOutcomeAmount     =   ReturnOutcomeAmount.replace(',','');
    }else{
        ReturnOutcomeAmount     =   0;
    }
    if(PreliminaryTax){
        PreliminaryTax          =   PreliminaryTax.replace(',','');
    }else{
        PreliminaryTax          =   0;
    }
    var BalanceTaxPayable       =   parseInt(ReturnOutcomeAmount)-parseInt(PreliminaryTax);
    BalanceTaxPayable           =   BalanceTaxPayable.toFixed(2);
    BalanceTaxPayable           =   addCommas(BalanceTaxPayable);
    $('#BalanceTaxPayable').val(BalanceTaxPayable);
    CalcRevenuePay();
}
function CalcRevenuePay(){
    var BalanceTaxPayable         =   $('#BalanceTaxPayable').val()?$('#BalanceTaxPayable').val():0;
    var PreliminaryTaxNext        =   $('#PreliminaryTaxNext').val()?$('#PreliminaryTaxNext').val():0;
    BalanceTaxPayable             =   BalanceTaxPayable.replace(',','');
    if(PreliminaryTaxNext != 0){
        PreliminaryTaxNext            =   PreliminaryTaxNext.replace(',','');
    }

    var TotalPaymentDueRevenue    =   parseInt(BalanceTaxPayable)+parseInt(PreliminaryTaxNext);
    if(TotalPaymentDueRevenue > 0) {
        $('#NetPosition').val('Payment Required')
    }else if(TotalPaymentDueRevenue == 0) {
        $('#NetPosition').val('Payment Not Required')
    }else if (TotalPaymentDueRevenue < 0) {
        $('#NetPosition').val('Refund Due')
    }
    TotalPaymentDueRevenue        =   TotalPaymentDueRevenue.toFixed(2);
    TotalPaymentDueRevenue        =   addCommas(TotalPaymentDueRevenue);
    $('#TotalPaymentDueRevenue').val(TotalPaymentDueRevenue);
}

$(document).on('change', '#PreliminaryTaxApplicable2', function() {
   if($(this).val() == 'YES'){
        $('#PreliminaryTaxRelatedReview').show();
   }else{
        $('#PreliminaryTaxRelatedReview').hide();
        $('#PreliminaryTaxReview').val('');
        $('#BalanceTaxPayableReview').val('');
        $('#PreliminaryTaxNextReview').val('');
        $('#TotalPaymentDueRevenueReview').val('');
        $('#NetPositionReview').val('');
   }
});

$("#PreliminaryTaxReview").keyup(function(){
    var PreliminaryTax  =   $('#PreliminaryTaxReview').val();
    PreliminaryTax      =   PreliminaryTax.replace(',','');
    if(PreliminaryTax.match(new RegExp('^[+-]?([0-9]+\.?[0-9]*|\.[0-9]+)$')) && PreliminaryTax != '' && PreliminaryTax >= 0){
        CalcBalancePayReview();
    }else{
        $('#PreliminaryTaxReview').val('');
        $('#BalanceTaxPayableReview').val('');
        $('#TotalPaymentDueRevenueReview').val('');
        toasterError('Please Enter a Positive Numeric value')
   }
});
$("#ReturnOutcomeAmount2").keyup(function(){
    if($('#PreliminaryTaxApplicable2').val() == 'YES'){
        CalcBalancePayReview();
    }
});
function BlockChecklist(block = 0){
    var RETURNS_ID          =   $('#RETURNS_ID').val();   
    var dataJson            =   {'RETURNS_ID': RETURNS_ID, 'BlockChecklist' : block};
    toasterConfirm(function(data){
        if(data.isConfirmed){
            AjaxHandler('admin/workflow/BlockChecklist', 'POST', 'json',dataJson, function(data,status,params){       
                if(data.status == 1){
                    toasterSuccess("Updated Successfully");
                    location.reload();
                }else{
                    toasterError(data.message);
                }
            });
        }else{
            datatable.setActiveAll(false);
        }
    });
    
}

$("#PreliminaryTaxNextReview").keyup(function(){
    var PreliminaryTaxNextReview  =   $('#PreliminaryTaxNextReview').val();
    PreliminaryTaxNextReview      =   PreliminaryTaxNextReview.replace(',','');
    if(PreliminaryTaxNextReview.match(new RegExp('^[+-]?([0-9]+\.?[0-9]*|\.[0-9]+)$')) && PreliminaryTaxNextReview != '' && PreliminaryTaxNextReview >= 0){
            CalcRevenuePayReview();

    }else{
        $('#PreliminaryTaxNextReview').val('');
        $('#TotalPaymentDueRevenueReview').val('');
        $('#NetPositionReview').val('')
        toasterError('Please Enter a Positive Numeric value')
   }
});

function CalcBalancePayReview(){
    var ReturnOutcomeAmount     =   $('#ReturnOutcomeAmount2').val();
    var PreliminaryTax          =   $('#PreliminaryTaxReview').val();
    if(ReturnOutcomeAmount){
        ReturnOutcomeAmount     =   ReturnOutcomeAmount.replace(',','');
    }else{
        ReturnOutcomeAmount     =   0;
    }
    if(PreliminaryTax){
        PreliminaryTax          =   PreliminaryTax.replace(',','');
    }else{
        PreliminaryTax          =   0;
    }

    var BalanceTaxPayableReview =   parseInt(ReturnOutcomeAmount)-parseInt(PreliminaryTax);
    BalanceTaxPayableReview     =   BalanceTaxPayableReview.toFixed(2);
    BalanceTaxPayableReview     =   addCommas(BalanceTaxPayableReview);
    $('#BalanceTaxPayableReview').val(BalanceTaxPayableReview);
    CalcRevenuePayReview();
}
function CalcRevenuePayReview(){
    var BalanceTaxPayable         =   $('#BalanceTaxPayableReview').val()?$('#BalanceTaxPayableReview').val():0;
    var PreliminaryTaxNext        =   $('#PreliminaryTaxNextReview').val()?$('#PreliminaryTaxNextReview').val():0;
    BalanceTaxPayable             =   BalanceTaxPayable.replace(',','');
    PreliminaryTaxNext            =   PreliminaryTaxNext.replace(',','');

    var TotalPaymentDueRevenue    =   parseInt(BalanceTaxPayable)+parseInt(PreliminaryTaxNext);
    if(TotalPaymentDueRevenue > 0) {
        $('#NetPositionReview').val('Payment Required')
    }else if(TotalPaymentDueRevenue == 0) {
        $('#NetPositionReview').val('Payment Not Required')
    }else if (TotalPaymentDueRevenue < 0) {
        $('#NetPositionReview').val('Refund Due')
    }
    TotalPaymentDueRevenue        =   TotalPaymentDueRevenue.toFixed(2);
    TotalPaymentDueRevenue        =   addCommas(TotalPaymentDueRevenue);
    $('#TotalPaymentDueRevenueReview').val(TotalPaymentDueRevenue);
}

$(document).on('click', '.IsSubsiquent', function () {
    
    var DMS_ID           = $(this).val();   
    var isChecked        = $(this).is(':checked');
    var Issubsequent     = isChecked ? 1 : 0; 
    var dataJson            =   {'DMS_ID': DMS_ID, 'Issubsequent' : Issubsequent};
    AjaxHandler('admin/workflow/Updatesubsequentyear', 'POST', 'json',dataJson, function(data,status,params){       
        if(data.status == 1){
            toasterSuccess("Updated Successfully");          
        }else{
            toasterError(data.message);
        }
    });    
   
});
