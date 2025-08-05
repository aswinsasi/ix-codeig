var ReviewDetailControl = function() {

    //var datatable;
    var ReviewDetail = function() {
        if($('#ReviewType').val() == 2){
            if($('#MatchLeaseBalance').val() == 1){
            SaveTableData('expenseAdditionalTbl','expense','details','ExpenseAdditionalScope');
            } 
            if($('#VehicleExpenseToMotorAccount').val() == 1){
                SaveTableData('expenseRiskAreaTbl','expense','details','ExpenseRiskArea');
            }
            if($('#UnpaidSalesInvoice').val() == 1){
                SaveTableData('salesInvoiceDataTbl','invoiceNo','amount','SalesInvoiceData','reference');
            }
            if($('#UnpaidPurchaseInvoice').val() == 1){
                SaveTableData('purchaseInvoiceDataTbl','invoiceNo','amount','PurchaseInvoiceData','reference')
            }
            if($('#IsDocumentMissing').val() == 1){
                SaveTableData('missingDocumentDataTbl','missedDoc','reason','MissingDocumentData');
            }
            if($('#IsAnyIssue').val() == 1){
                SaveTableData('isAnyIssueDataTbl','issue','details','IsAnyIssueData');
            }
        }
        
    }
    
    return {
        // public functions
        init: function() {
            ReviewDetail();
            
        },
    };

    }();

function saveData(status){
    if(status == 2 || status == 3){
        var form         =   $("#customerReviewForm");
        var dataJson     = getFormData(form);
        form.validate({

                    ignore:"",
                    rules: {

                        MatchBalance: {
                            required: true,
                        }, FeneroFeePosted: {
                            required: true,
                        }, ItemsClassified: {
                            required: true,
                        }, VehicleExpenseToMotorAccount: {
                            required: true,
                        },  MatchLeaseBalance: {
                            required: true,
                        }, DebitOrCreditBalance: {
                            required: true,
                        }, IsOneEmployee: {
                            required: true,
                        }, IsGiftVoucherPurchased: {
                            required: true,
                        }, UnpaidSalesInvoice: {
                            required: true,
                        }, UnpaidPurchaseInvoice: {
                            required: true,
                        }, IsFeneroFeeGreater: {
                            required: true,
                        }, IsDocumentMissing: {
                            required: true,
                        }, SalesAmountReasonable: {
                            required: true,
                        }, PurchaseAmountReasonable: {
                            required: true,
                        }, IsAmountCoveredByFee: {
                            required: true,
                        }, IsCompanyActivityAllowable: {
                            required: true,
                        }, IsAnyIssue: {
                            required: true,
                        }, ReviewNote: {
                            required: true,
                        }, ExpenseRiskArea: {
                            required: function(element) {
                                return ($("#VehicleExpenseToMotorAccount").val() ==  1) ? true : false;
                            },
                        }, ExpenseAdditionalScope: {
                            required: function(element) {
                                return ($("#MatchLeaseBalance").val() ==  1) ? true : false;
                            },
                        }, 
                        SalesInvoiceData: {
                            required: function(element) {
                                return ($("#UnpaidSalesInvoice").val() ==  1) ? true : false;
                            },
                        }, 
                        PurchaseInvoiceData: {
                            required: function(element) {
                                return ($("#UnpaidPurchaseInvoice").val() ==  1) ? true : false;
                            },
                        }, 
                        MissingDocumentData: {
                            required: function(element) {
                                return ($("#IsDocumentMissing").val() ==  1) ? true : false;
                            },
                        }, 
                        SalesInvoiceCount: {
                            required: function(element) {
                                return ($("#SalesAmountReasonable").val() ==  1) ? true : false;
                            },
                        }, 
                        PurchaseInvoiceCount: {
                            required: function(element) {
                                return ($("#PurchaseAmountReasonable").val() ==  1) ? true : false;
                            },
                        }, RegisteredEmployees: {
                            required: function(element) {
                                return ($("#IsAmountCoveredByFee").val() ==  1) ? true : false;
                            },
                        }, CompanyActivities: {
                            required: function(element) {
                                return ($("#IsCompanyActivityAllowable").val() ==  1) ? true : false;
                            },
                        }, IsAnyIssueData: {
                            required: function(element) {
                                return ($("#IsAnyIssue").val() ==  1) ? true : false;
                            },
                        }
                    },
           
        }); 
    }else{
        var form        =   $("#qualityReviewForm");
        var dataJson    =   getFormData(form);
        form.validate({
                    rules: {
                        MatchBalance: {
                            required: true,
                         }, FeneroFeePosted: {
                            required: true,
                        }, BalanceUnPaid: {
                            required: true,
                        }, ItemsClassified: {
                            required: true,
                        }, VehicleExpenseToMotorAccount: {
                            required: true,
                        }, MatchLeaseBalance: {
                            required: true,
                        }, ReviewNote: {
                            required: true,
                        }
                    },
           
        }); 
    }
    if(status == 2 || status == 3){
        dataJson['ReviewCustomerStatus'] =  '0';
        dataJson['ReviewQualityStatus']  =  '0';
    }else if(status == 1){
        dataJson['ReviewQualityStatus']  =  '1';
    }else{
        dataJson['ReviewQualityStatus']  =  '0';

    }
    var reviewDetailId  =   $('#ReviewdeatailsId').val();
    if(form.valid()){
        if(reviewDetailId == ''){
            if(status == 3){
                AjaxHandler('admin/review/create', 'POST', 'json', dataJson, showReviewLetter);                            
            }else{
                if(status == 2){
                    var crdtTbl     = 1;
                    var rowFilled   = 1;
                }
                if(status == 0 || status == 1){
                    
                    var ary              =   [];  
                    var ary1             =   [];  
                    var rowCount         =   $('.creditTable >tbody >tr').length;
                    var rowCountDebit    =   $('.debitTable >tbody >tr').length;
                    var crdtTbl     = 0;
                    var rowFilled   = 0;
                    if(rowCount != 0){
                        crdtTbl     = 1;
                        $('.creditTable').find('tbody tr').each(function (a, b) {
                            var supplier      = $('.supplier', b).text();
                            var dateonInvoice = $('.dateonInvoice', b).text();
                            var amount        = $('.amount', b).text();
                            if(supplier != '' && dateonInvoice != '' && amount != ''){
                                rowFilled   =   1;
                                ary.push({ Supplier: supplier, Date: dateonInvoice, Amount: amount });
                            }else{
                                toasterError('Please Fill All Details Of Row');
                               
                            }
                   
                        });
                    }else{
                        toasterError('Add values in Creditor table');
                        
                    }
                    crdtTbl     = 0;
                    rowFilled   = 0;
                    if(rowCountDebit != 0){
                        
                        crdtTbl     = 1;
                        $('.debitTable').find('tbody tr').each(function (a, b) {
                            var supplier      = $('.supplier', b).text();
                            var dateonInvoice = $('.dateonInvoice', b).text();
                            var amount        = $('.amount', b).text();
                            if(supplier != '' && dateonInvoice != '' && amount != ''){
                                rowFilled   =   1;
                                ary1.push({ Supplier: supplier, Date: dateonInvoice, Amount: amount });
                            }else{
                                toasterError('Please Fill All Details Of Row');
                               
                            }
                   
                        });
                    }else{
                        toasterError('Add values in Creditor table');
                        
                    }
                      
                var creditorTbleData           =   JSON.stringify(ary);
                dataJson['CreditorBalance']    =   creditorTbleData;
                var debitorTbleData            =   JSON.stringify(ary1);
                dataJson['DebitorBalance']     =   debitorTbleData;
                }
                if(crdtTbl == 1 && rowFilled == 1){
                    AjaxHandler('admin/review/create', 'POST', 'json', dataJson, createItem);                            

                }else{
                    return;
                }
            }
        }
        else{
            var ReviewId         =   $('#ReviewId').val();
            dataJson['ReviewId'] =   ReviewId;
            if(status == 3){
                AjaxHandler('admin/review/'+reviewDetailId, 'PATCH', 'json', dataJson, showReviewLetter);                            

            }else{
                if(status == 2){
                    var crdtTbl     = 1;
                    var rowFilled   = 1;
                }
                if(status == 0 || status == 1){
                    var crdtTbl     = 0;
                    var rowFilled   = 0;
                    var ary         =   [];  
                    var ary1             =   [];  
                    var rowCount         =   $('.creditTable >tbody >tr').length;
                    var rowCountDebit    =   $('.debitTable >tbody >tr').length;
                   
                    if(rowCount != 0){
                        crdtTbl     = 1;
                        $('.creditTable').find('tbody tr').each(function (a, b) {
                            var supplier      = $('.supplier', b).text();
                            var dateonInvoice = $('.dateonInvoice', b).text();
                            var amount        = $('.amount', b).text();
                            if(supplier != '' && dateonInvoice != '' && amount != ''){
                                rowFilled   =   1;
                                ary.push({ Supplier: supplier, Date: dateonInvoice, Amount: amount });
                            }else{
                                toasterError('Please Fill All Details Of Creditor Table Row');
                               
                            }
                   
                        });
                    }else{
                        toasterError('Add values in Creditor table');
                        
                    }
                    crdtTbl     = 0;
                    rowFilled   = 0;
                    if(rowCountDebit != 0){
                        
                        crdtTbl     = 1;
                        $('.debitTable').find('tbody tr').each(function (a, b) {
                            var supplier      = $('.supplier', b).text();
                            var dateonInvoice = $('.dateonInvoice', b).text();
                            var amount        = $('.amount', b).text();
                            if(supplier != '' && dateonInvoice != '' && amount != ''){
                                rowFilled   =   1;
                                ary1.push({ Supplier: supplier, Date: dateonInvoice, Amount: amount });
                            }else{
                                toasterError('Please Fill All Details Debitor Table Of Row');
                               
                            }
                   
                        });
                    }else{
                        toasterError('Add values in Debitor table');
                        
                    }
                      
                var creditorTbleData           =   JSON.stringify(ary);
                dataJson['CreditorBalance']    =   creditorTbleData;
                var debitorTbleData            =   JSON.stringify(ary1);
                dataJson['DebitorBalance']     =   debitorTbleData;
                }
                if(crdtTbl == 1 && rowFilled == 1){
                    AjaxHandler('admin/review/'+reviewDetailId, 'PATCH', 'json', dataJson, updateItem); 
                }                           
            }
        }
    
    }
}

var createItem       = function(data, status, param){   
    if(data[0]['status'] == 1){
            toasterSuccess('Review Added Successfully');
            location.reload();
    }
};
var updateItem       = function(data, status, param){       
    if(data[0]['status'] == 1){
            toasterSuccess('Review Updated Successfully');
            location.reload();

    }
};
var showReviewLetter = function(data, status, param){ 
    if(data[0]['ReviewQualityStatus'] == 1){
        var res  =  data[0]['data'];
        if(res['MatchBalance'] ==  1){
            $('.profit').show();
            $('.loss').hide();
        }else{
            $('.loss').show();
            $('.profit').hide();
        }
        if(res['FeneroFeePosted'] ==  1){
            $('.debit').show();
            $('.debitBalance').html('€'+res['DebitOrCreditBalance']);
            $('.credit').hide();
        }else{
            $('.credit').show();
            $('.creditBalance').html('€'+res['DebitOrCreditBalance']);
            $('.debit').hide();
        }
        if(res['ItemsClassified'] ==  1){
            $('.companyPension_Yes').show();
            $('.companyPension_No').hide();
        }else{
            $('.companyPension_No').show();
            $('.companyPension_Yes').hide();
        }
        if(res['VehicleExpenseToMotorAccount'] ==  1){    
            var ExpenseRiskArea =   JSON.parse(res['ExpenseRiskArea']);
            var row = '';
            $('.expenseRiskAreaPreviewTbl tr').not($('.expenseRiskAreaPreviewTbl tr:first')).remove();
            for(var i =0; i < ExpenseRiskArea.length; i++){
                row     +=  '<tr>';
                row     +=  '<td>'+ExpenseRiskArea[i]['key1']+'</td>';
                row     +=  '<td>'+ExpenseRiskArea[i]['key2']+'</td>';
                row     +=  '</tr>';
            }
            $('.expenseRiskAreaPreviewTbl').find('tbody').append(row);
            $('.expenseRisk_Yes').show();
            $('.expenseRisk_No').hide();
        }else{
            $('.expenseRisk_No').show();
            $('.expenseRisk_Yes').hide();
        }
        if(res['MatchLeaseBalance'] ==  1){
            var ExpenseAdditionalScope =   JSON.parse(res['ExpenseAdditionalScope']);
            var row = '';
            $('.expenseAdditionalScopePreviewTbl tr').not($('.expenseAdditionalScopePreviewTbl tr:first')).remove();
            for(var i =0; i < ExpenseAdditionalScope.length; i++){
                row     +=  '<tr>';
                row     +=  '<td>'+ExpenseAdditionalScope[i]['key1']+'</td>';
                row     +=  '<td>'+ExpenseAdditionalScope[i]['key2']+'</td>';
                row     +=  '</tr>';
            }
            $('.expenseAdditionalScopePreviewTbl').find('tbody').append(row);
            $('.additionalExpense_Yes').show();
            $('.additionalExpense_No').hide();
        }else{
            $('.additionalExpense_No').show();
            $('.additionalExpense_Yes').hide();
        }
        if(res['IsOneEmployee'] ==  1){
            $('.oneEmployee_Yes').show();
            $('.oneEmployee_No').hide();
        }else{
            $('.oneEmployee_No').show();
            $('.oneEmployee_Yes').hide();
        }
        if(res['IsGiftVoucherPurchased'] ==  1){
            $('.gift_Yes').show();
            $('.gift_No').hide();
        }else{
            $('.gift_No').show();
            $('.gift_Yes').hide();
        }
        if(res['UnpaidSalesInvoice'] ==  1){
            var SalesInvoiceData =   JSON.parse(res['SalesInvoiceData']);
            var row = '';
            $('.salesInvoiceDataPreviewTbl tr').not($('.salesInvoiceDataPreviewTbl tr:first')).remove();
            for(var i =0; i < SalesInvoiceData.length; i++){
                row     +=  '<tr>';
                row     +=  '<td>'+SalesInvoiceData[i]['key1']+'</td>';
                row     +=  '<td>'+SalesInvoiceData[i]['key2']+'</td>';
                row     +=  '<td>'+SalesInvoiceData[i]['key3']+'</td>';
                row     +=  '</tr>';
            }
            $('.salesInvoiceDataPreviewTbl').find('tbody').append(row);
            $('.outsandingDebitor_Yes').show();
            $('.outsandingDebitor_No').hide();
        }else{
            $('.outsandingDebitor_No').show();
            $('.outsandingDebitor_Yes').hide();
        }
        if(res['UnpaidPurchaseInvoice'] ==  1){
            var PurchaseInvoiceData =   JSON.parse(res['PurchaseInvoiceData']);
            var row = '';
            $('.purchaseInvoiceDataPreviewTbl tr').not($('.purchaseInvoiceDataPreviewTbl tr:first')).remove();
            for(var i =0; i < PurchaseInvoiceData.length; i++){
                row     +=  '<tr>';
                row     +=  '<td>'+PurchaseInvoiceData[i]['key1']+'</td>';
                row     +=  '<td>'+PurchaseInvoiceData[i]['key2']+'</td>';
                row     +=  '<td>'+PurchaseInvoiceData[i]['key3']+'</td>';
                row     +=  '</tr>';
            }
            $('.purchaseInvoiceDataPreviewTbl').find('tbody').append(row);
            $('.outsandingCreditor_Yes').show();
            $('.outsandingCreditor_No').hide();
        }else{
            $('.outsandingCreditor_No').show();
            $('.outsandingCreditor_Yes').hide();
        }
        if(res['IsDocumentMissing'] ==  1){
            var MissingDocumentData =   JSON.parse(res['MissingDocumentData']);
            var row = '';
            $('.missingDocumentDataPreviewTbl tr').not($('.missingDocumentDataPreviewTbl tr:first')).remove();
            for(var i =0; i < MissingDocumentData.length; i++){
                row     +=  '<tr>';
                row     +=  '<td>'+MissingDocumentData[i]['key1']+'</td>';
                row     +=  '<td>'+MissingDocumentData[i]['key2']+'</td>';
                row     +=  '</tr>';
            }
            $('.missingDocumentDataPreviewTbl').find('tbody').append(row);
            $('.missing_Document').show();
        }else{
            $('.missing_Document').hide();
        }
        if(res['SalesAmountReasonable'] ==  1 || res['PurchaseAmountReasonable'] ==  1 || res['IsAmountCoveredByFee'] ==  1 || res['IsCompanyActivityAllowable'] ==  1){
            $('.termsofService').show();
            var count   =   0;
            if(res['SalesAmountReasonable'] ==  1){
                count++;
                $('.lineNoSales').html(count);
                $('.SalesInvoiceCount').html(res['SalesInvoiceCount']);
                $('.salesInvoice').show();
            }else{
                $('.salesInvoice').hide();
            }
            if(res['PurchaseAmountReasonable'] ==  1){
                count++;
                $('.lineNoPurchase').html(count);
                $('.PurchaseInvoiceCount').html(res['PurchaseInvoiceCount']);
                $('.purchaseInvoice').show();
            }else{
                $('.purchaseInvoice').hide();
            }
            if(res['IsAmountCoveredByFee'] ==  1){
                count++;
                $('.lineNoEmployee').html(count);
                $('.RegisteredEmployees').html(res['RegisteredEmployees']);
                $('.employeeLevel').show();
            }else{
                $('.employeeLevel').hide();
            }
            if(res['IsCompanyActivityAllowable'] ==  1){
                count++;
                $('.lineNoCompAct').html(count);
                $('.CompanyActivities').html(res['CompanyActivities']);
                $('.companyActivity').show();
            }else{
                $('.companyActivity').hide();
            }
        }else{
            $('.termsofService').hide();
        }
        if(res['IsAnyIssue'] ==  1){
            var IsAnyIssueData =   JSON.parse(res['IsAnyIssueData']);
            var row = '';
            $('.isAnyIssueDataPreviewTbl tr').not($('.isAnyIssueDataPreviewTbl tr:first')).remove();
            for(var i =0; i < IsAnyIssueData.length; i++){
                row     +=  '<tr>';
                row     +=  '<td>'+IsAnyIssueData[i]['key1']+'</td>';
                row     +=  '<td>'+IsAnyIssueData[i]['key2']+'</td>';
                row     +=  '</tr>';
            }
            $('.isAnyIssueDataPreviewTbl').find('tbody').append(row);
            $('.otherbsns_Yes').show();
        }else{
            $('.otherbsns_Yes').hide();
        }
        $('#ReviewModal').modal('show'); 
    }else{
        toasterError('Please Complete Quality Review First');
        location.reload();
    }
};
$('#finaliseCRBtn').click(function(){
    $('#ReviewModal').modal('hide'); 
    $('#IssueLetterConfirmationModal').modal('show');
});

$("#FeneroFeePosted").on('change',function(){
    if($(this).val() != ''){
        $('.DebitOrCreditBalance').show();
    }else{
        $('.DebitOrCreditBalance').hide();
        $('#DebitOrCreditBalance').val('');
    }
});
$("#SalesAmountReasonable").on('change',function(){
    if($(this).val() == 1){
        $('.SalesInvoiceCountDiv').show();
    }else{
        $('.SalesInvoiceCountDiv').hide();
        $('#SalesInvoiceCount').val('');

    }
});
$("#PurchaseAmountReasonable").on('change',function(){
    if($(this).val() == 1){
        $('.PurchaseInvoiceCountDiv').show();
    }else{
        $('.PurchaseInvoiceCountDiv').hide();
        $('#PurchaseInvoiceCount').val('');
    }
});
$("#IsAmountCoveredByFee").on('change',function(){
    if($(this).val() == 1){
        $('.RegisteredEmployeesDiv').show();
    }else{
        $('.RegisteredEmployeesDiv').hide();
        $('#RegisteredEmployees').val('');
    }
});
$("#IsCompanyActivityAllowable").on('change',function(){
    if($(this).val() == 1){
        $('#CompanyActivities').show();
    }else{
        $('#CompanyActivities').hide();
        $('#CompanyActivities').val('');
    }
});

$("#VehicleExpenseToMotorAccount").on('change',function(){
    if($(this).val() == 1){
        $('#expenseRiskAreaBtn').show();
    }else{
        $('#expenseRiskAreaBtn').hide();
        $('#ExpenseRiskArea').val('');
        $('.expenseRiskAreaTbl tr').not($('.expenseRiskAreaTbl tr:first')).remove();

    }
});

$("#MatchLeaseBalance").on('change',function(){
    if($(this).val() == 1){
        $('#expenseAdditionalBtn').show();
    }else{
        $('#expenseAdditionalBtn').hide();
        $('#ExpenseAdditionalScope').val('');
        $('.expenseAdditionalTbl tr').not($('.expenseAdditionalTbl tr:first')).remove();

    }
});

$("#UnpaidSalesInvoice").on('change',function(){
    if($(this).val() == 1){
        $('#salesInvoiceDataBtn').show();
    }else{
        $('#salesInvoiceDataBtn').hide();
        $('#SalesInvoiceData').val('');
        $('.salesInvoiceDataTbl tr').not($('.salesInvoiceDataTbl tr:first')).remove();
    }
});

$("#UnpaidPurchaseInvoice").on('change',function(){
    if($(this).val() == 1){
        $('#purchaseInvoiceDataBtn').show();
    }else{
        $('#purchaseInvoiceDataBtn').hide();
        $('#PurchaseInvoiceData').val('');
        $('.purchaseInvoiceDataTbl tr').not($('.purchaseInvoiceDataTbl tr:first')).remove();
    }
});

$("#IsDocumentMissing").on('change',function(){
    if($(this).val() == 1){
        $('#missingDocumentDataBtn').show();
    }else{
        $('#missingDocumentDataBtn').hide();
        $('#MissingDocumentData').val('');
        $('.missingDocumentDataTbl tr').not($('.missingDocumentDataTbl tr:first')).remove();

    }
});

$("#IsAnyIssue").on('change',function(){
    if($(this).val() == 1){
        $('#isAnyIssueDataBtn').show();
    }else{
        $('#isAnyIssueDataBtn').hide();
        $('#IsAnyIssueData').val('');
        $('.isAnyIssueDataTbl tr').not($('.isAnyIssueDataTbl tr:first')).remove();
    }
});

$('#expenseRiskAreaBtn').click(function(){
    $("#AddDetailModal").modal('show');
    $('.expenseRiskAreaDiv').show();
    $('.expenseAdditionalDiv').hide();
    $('.salesInvoiceDataDiv').hide();
    $('.purchaseInvoiceDataDiv').hide();
    $('.missingDocumentDataDiv').hide();
    $('.isAnyIssueDataDiv').hide();
});
$('#expenseAdditionalBtn').click(function(){
    $("#AddDetailModal").modal('show');
    $('.expenseRiskAreaDiv').hide();
    $('.expenseAdditionalDiv').show();
    $('.salesInvoiceDataDiv').hide();
    $('.purchaseInvoiceDataDiv').hide();
    $('.missingDocumentDataDiv').hide();
    $('.isAnyIssueDataDiv').hide();
});
$('#salesInvoiceDataBtn').click(function(){
    $("#AddDetailModal").modal('show');
    $('.expenseRiskAreaDiv').hide();
    $('.expenseAdditionalDiv').hide();
    $('.salesInvoiceDataDiv').show();
    $('.purchaseInvoiceDataDiv').hide();
    $('.missingDocumentDataDiv').hide();
    $('.isAnyIssueDataDiv').hide();
});
$('#purchaseInvoiceDataBtn').click(function(){
    $("#AddDetailModal").modal('show');
    $('.expenseRiskAreaDiv').hide();
    $('.expenseAdditionalDiv').hide();
    $('.salesInvoiceDataDiv').hide();
    $('.purchaseInvoiceDataDiv').show();
    $('.missingDocumentDataDiv').hide();
    $('.isAnyIssueDataDiv').hide();
});
$('#missingDocumentDataBtn').click(function(){
    $("#AddDetailModal").modal('show');
    $('.expenseRiskAreaDiv').hide();
    $('.expenseAdditionalDiv').hide();
    $('.salesInvoiceDataDiv').hide();
    $('.purchaseInvoiceDataDiv').hide();
    $('.missingDocumentDataDiv').show();
    $('.isAnyIssueDataDiv').hide();
});
$('#isAnyIssueDataBtn').click(function(){
    $("#AddDetailModal").modal('show');
    $('.expenseRiskAreaDiv').hide();
    $('.expenseAdditionalDiv').hide();
    $('.salesInvoiceDataDiv').hide();
    $('.purchaseInvoiceDataDiv').hide();
    $('.missingDocumentDataDiv').hide();
    $('.isAnyIssueDataDiv').show();
});

$('#issueLetterBtn').click(function(){
    if($('#IsReviewed').prop('checked') == true && $('#IsUpdated').prop('checked') == true){
        
        var form         =   $("#customerReviewForm");
        var dataJson     = getFormData(form);
        // $('#customerReviewForm').attr('action',HOST_URL+'/admin/review/issueReviewLetter');
        // $('#customerReviewForm').submit();   
        AjaxHandler('admin/review/issueReviewLetter', 'POST', 'json', dataJson, IssueReviewLetter);                            


    }else{
        toasterError('Please tick both boxes');
    }
})
function IssueReviewLetter(data,status,param){
    if(data.status == 1){
        toasterSuccess('Review Letter Issued Successfully!');
            location.reload();
    }
}
function editRow(val){
    if (val.find('.btn').length == 0) { 
        var status  =   $('#ReviewQualityStatus').val();
        if(status != 1){
            var OriginalContent = val.text();
            val.addClass("cellEditing"); 
            val.html("<input type='text' style='outline:none;' value='" + OriginalContent + "' />");
            val.children().first().focus(); 
            val.children().first().keyup(function(){
                OriginalContent = val.children().val();
            })
            val.children().first().blur(function(){ 
                val.text(OriginalContent);                 
                val.removeClass("cellEditing"); 
            }); 
        }
    }
}
function removeRow(val){
    if (val.find('.btn').length == 1) { 
        val.closest('tr').remove();
    }
}
 
    
$(".debitTable").on("click", "td", function() {
    editRow($(this));
    removeRow($(this));

});
$(".creditTable").on("click", "td", function() {
    editRow($(this));
    removeRow($(this));
});
$(".expenseRiskAreaTbl").on("click", "td", function() {
    editRow($(this));
    removeRow($(this));
});
$(".expenseAdditionalTbl").on("click", "td", function() {
    editRow($(this));
    removeRow($(this));
});
$(".salesInvoiceDataTbl").on("click", "td", function() {
    editRow($(this));
    removeRow($(this));
});
$(".purchaseInvoiceDataTbl").on("click", "td", function() {
    editRow($(this));
    removeRow($(this));
});
$(".missingDocumentDataTbl").on("click", "td", function() {
    editRow($(this));
    removeRow($(this));
});
$(".isAnyIssueDataTbl").on("click", "td", function() {
    editRow($(this));
    removeRow($(this));
});
$('#addRow').click(function(){
    var newRow = "<tr><td class='supplier'></td><td class='dateonInvoice'></td><td class='amount'></td><td class='text-center'> <a id='removeRow' href='javascript:;' class='btn btn-danger remove'><i class='fa fa-minus'></i></a></td></tr>";
    tableBody = $(".creditTable tbody");
    tableBody.append(newRow);
})
$('#addDebitorRow').click(function(){
    var newRow = "<tr><td class='supplier'></td><td class='dateonInvoice'></td><td class='amount'></td><td class='text-center'> <a id='removeRow' href='javascript:;' class='btn btn-danger remove'><i class='fa fa-minus'></i></a></td></tr>";
    tableBody = $(".debitTable tbody");
    tableBody.append(newRow);
})

function addTableRow(tbl,cls1,cls2,cls3=''){
    var newRow =    "<tr><td class='"+cls1+"'></td><td class='"+cls2+"'></td>";
    if(cls3 != ''){
        newRow  +=  "<td class='"+cls3+"'></td>";
    }
    newRow     +=   "</td><td class='text-center'> <a id='removeRow' href='javascript:;' class='btn btn-danger remove'><i class='fa fa-minus'></i></a></td></tr>";
    tableBody = $("."+tbl+" tbody");
    tableBody.append(newRow);
}
function SaveTableData(tbl,cls1,cls2,dataVar,cls3 = ''){
    var rowCount         =   $('.'+tbl+' >tbody >tr').length;
    if(rowCount != 0){
        crdtTbl     =   1;
        var ary     =   [];
        // var ary = '';
        $('.'+tbl).find('tbody tr').each(function (a, b) {

            var data1       = $('.'+cls1, b).text();
            var data2       = $('.'+cls2, b).text();
            if(cls3 != ''){
                var data3    =   $('.'+cls3, b).text();
                 if(data1 != '' && data2 != '' && data3 != ''){
                    ary.push({ key1: data1, key2: data2, key3:data3 });

                }else{
                    toasterError('Please Fill All Details Of Row');                      
                }          
            }else{
                if(data1 != '' && data2 != ''){
                    ary.push({ key1: data1, key2: data2 });
                    // if(ary != ''){
                    //     ary += '^***^';
                    // }
                    // ary  +=  'key1:'+data1+'^###key2:'+data2+'';
                }else{
                    toasterError('Please Fill All Details Of Row');                      
                }   
            }
                    
        });
      
    }else{
        toasterError('Add values');
                        
    }
                      
    var res = JSON.stringify(ary);
    $('#'+dataVar).val(res);
    $("#AddDetailModal").modal('hide');

}
KTUtil.ready(function() {
    
    ReviewDetailControl.init();

    
});