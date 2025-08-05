    var actionButtons = function(rowData){
        var buttons = '<input type="checkbox" class="check" name="itaxID" id="itaxID'+rowData.Id+'" value="'+rowData.Id+'">';
        return buttons;
    }
    var datatable;
    var dataTable = function(kt_table, options) {
        if(datatable){
            datatable.destroy();
        }
        datatable = $('#' + kt_table).KTDatatable({
            // datasource definition
            data: {
                type: 'remote',
                source: {
                    read: {
                        url: HOST_URL + '/admin/bulkemail/paginate',

                        //method: 'GET',
                        // sample custom headers
                        //headers: {'x-my-custom-header': 'some value', 'x-test-header': 'the value'},
                        params: options.params,
                        map: function(raw) {
                            // sample data mapping
                            var dataSet = raw;
                            if (typeof raw.data !== 'undefined') {
                                dataSet = raw.data;
                            }
                            return dataSet;
                        },
                    },
                },
                pageSize: 10,
                serverPaging: true,
                bDestroy: true,
                serverFiltering: true,
                serverSorting: true,
                saveState : false,
            },
            // layout definition
            layout: {
                scroll: true,
                height: 500,
                footer: false,
                icons:{
                    sort: {
                        asc: 'ki ki-arrow-up icon-sm',
                        desc: 'ki ki-arrow-down icon-sm'
                    }
                }
            },

            // column sorting
            sortable: true,
            pagination: true,
            // toolbar
            toolbar: {
                // toolbar placement can be at top or bottom or both top and bottom repeated
                placement: ['bottom'],

                // toolbar items
                items: {
                    // pagination
                    pagination: {
                        // page size select
                        pageSizeSelect: [5, 10, 20, 30, 50, -1], // display dropdown to select pagination size. -1 is used for "ALl" option
                    },
                },
            },

            search: {
                input: $('#' + kt_table + '_search'),
                key: 'generalSearch'
            },
            rowId: 'ReviewId',
            // columns definition
            columns: options.columns

        });

         $('#kt_datatable_manager').on('change', function() {
            datatable.search($(this).val().toLowerCase(), 'PlcSeniorManagerId_FK'); 
        });

        $('#kt_datatable_Accountmanager').on('change', function() {
            datatable.search($(this).val().toLowerCase(), 'PlcJuniorManagerId_FK'); 
        });

        $('#CompanyName').on('change', function() {
            datatable.search($(this).val().toLowerCase(), 'CompanyName'); 
        });

         $(datatable).on('datatable-on-layout-updated',function(event,args){
            datatable = $('#' + args.table).KTDatatable();
            //console.log(datatable.getTotalRows());
            $('body').find('.clsLabelCount').text(datatable.getTotalRows());
        });       
    };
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

function previewEmail(){
    var itaxID        = [];
    var companyName      = [];
    var companyEmail     = [];
    var result           = [];
    var EmailTemplate    = $('#EmailTemplate').val();
    var OutComeType      = $("#OutComeType").val();

    if(EmailTemplate == ''){
        toasterError('Please Select Email Template!');
    }
    $("input[name^='itaxID']:checked").each(function (idx, ele) {  
            itaxIDval  = $(ele).val();
            itaxID.push(itaxIDval);
    });
    itaxID   =   itaxID.join('^***^');
    $('#itaxID').val(itaxID);
    if(itaxID.length == 0 ){
        toasterError("Please Select atleast one record to send mail."); 
        return;
    }else{
        var dataJson    =  {'Type' : $("#ReminderType").val(), 'temp' : $("#EmailTemplate").val(), 'OutComeType' : OutComeType};
        AjaxHandler('admin/bulkemail/getTemplate', 'POST', 'json',dataJson, function(data,status,param){
            var data    =   data.data; 
            $("#TO_EMAIL").val('Selected Clients');
            $("#CC_MAIL").val(data.CcEmail);
            $("#BCC_MAIL").val(data.BccEmail);
            $("#SUBJECT").val(data.EmailSubject);
            $("#RPT_DATA").data("wysihtml5").editor.setValue(data.EmailText);
            var loginLink   = document.getElementById("login_tag");
            if(loginLink){
                loginLink.setAttribute('href', HOST_URL+'/login');   

            }
            var loginLink1  = document.getElementById("login_tag1");
            if(loginLink1){
                loginLink1.setAttribute('href', HOST_URL+'/login');   

            }
            var emailLink   = document.getElementById("email_tag");
            if(emailLink){
                emailLink.setAttribute('href', 'mailto:plcsupport@fenero.ie');    

            }
            $('#emailModal').modal({backdrop: 'static', keyboard: false});

        });                            
    }

}
function sendMail(){
    toasterConfirm(function(data){
        if(data.isConfirmed){
            var itaxID   =   $('#itaxID').val();
            var dataJson    =  {'itaxID' : itaxID,'Type' : $("#ReminderType").val(), 'EmailTemplate' : $("#EmailTemplate").val(), 'EmailBody' : $("#RPT_DATA").val(), 'EmailSubject' : $("#SUBJECT").val(), 'CCMail' : $("#CC_MAIL").val(), 'BccMail' : $("#BCC_MAIL").val(),'month' : $("#month").val(),'year' : $("#PendingYear").val()};
            AjaxHandler('admin/bulkemail/sendEmail', 'POST', 'json',dataJson, function(data,status,param){
                if(data.status ==1){
                    toasterSuccess('Mail sent successfully!');
                    $('#emailModal').modal('hide');
                    $(".checkboxSelectALL").prop('checked', false);
                    $(".check").prop('checked', false);
                    location.reload();
                }
                else{
                    toasterError('Error in sending Mail!');
                }
            });
        }else{
            datatable.setActiveAll(false);
        }
    },'Please Confirm',"Please ensure that you have not changed any [PLACE_HOLDER] in the email body.");
}

$(document).on('click', '#checkboxSelectALL', function() {
    if($(this).is(':checked')){
        $(".check").prop('checked', true);
    }else{
        $(".check").prop('checked', false);
    }  
});
$(document).on('click', '.check,#checkboxSelectALL', function() {
    //checkboxmanagement();
    checkall();
});

function checkall(){
  var i = 1;
  $(".check").each(function() {
    if($(this).is(':checked')){
        
    }else{
      i = 0;
    }
  });

  if(i == 0) {
      $(".checkboxSelectALL").prop('checked', false);
       // $('#checkboxSelectALL').closest("span").removeClass("checked");
  }else{
    //alert('no')
       // $('#checkboxSelectALL').closest("span").addClass("checked");
    $(".checkboxSelectALL").prop('checked', true);
  }
}

$('#EmailTemplate').on('change', function() {
    if($(this).val() == 'Reminder to Approve' && ($('#ReminderType').val() == 'UMBRELLA' ||  $('#ReminderType').val() == 'PSC'||  $('#ReminderType').val() == 'PRACTICE' ))
    {
       $('#OutComeTypeDiv').show();
    }else{
       $('#OutComeTypeDiv').hide(); 
       $("#OutComeType").val('');
    }
});

$('#ReminderType').on('change', function() {
    if($(this).val() == 'UMBRELLA'){
        $("#ContractorStatus").show()
    }else{
        $("#ContractorStatus").hide()
    }
});

KTUtil.ready(function() {
    // Init Quick Actions Offcanvas Panel

    var mainColumns = [{
        field: '',
        title: '<input type="checkbox" name="checkboxSelectALL" class="checkboxSelectALL" id="checkboxSelectALL">',
        width: 50,
        autoHide:false,
        sortable:false,
        textAlign: 'center',
        template: function(row) {    
            return actionButtons(row);
        }
    },{
        field: 'ContractorName',
        title: 'Contractor Name',
        width: 200,
        autoHide:false,        
    }, {
        field: 'ReturnUserEmail',
        title: 'Email',
        autoHide:false,
        template: function(row) {
                    if(row.ReturnClientSource == 'PSC'){
                        if(row.PLCEmail){ 
                            return row.PLCEmail;
                        }else{
                            return row.CompanyEmail;
                        }
                        
                    }else if(row.ReturnClientSource == 'UMBRELLA'){
                        return row.ContractorEmail;
                    }else if(row.ReturnClientSource == 'PRACTICE'){
                        return row.Email;
                    }else{
                        return row.ReturnUserEmail;
                    }
                }

    },{
        field: 'CompanyName',
        title: 'Company',
        autoHide:false,
    }, {
        field: 'ReturnUserPps',
        title: 'PPS',
        width: 100
    },     
    
    ];
    //var params= {"query":"","query[BookKeepingStatus]": "pending||in-progress||submitted"};
    var mainOptions = {
        columns : mainColumns
    }
    $('#reminderShow').click(function(){
        var ReminderType        = $('#ReminderType').val();
        var ItaxStatus          = $('#ItaxStatus').val();
        var PendingYear         = $('#PendingYear').val();
        var EmailTemplate       = $('#EmailTemplate').val();
        var ContractorStatus    = $('#ContractorStatusdd').val();
        var OutComeType         = $('#OutComeType').val();

        if(ReminderType == ''){
            toasterError('Please Select Reminder Category!');
        }
        else if(ItaxStatus == ''){
            toasterError('Please Select Status!');
        }
        else if(PendingYear == ''){
            toasterError('Please Select Year!');
        }
        else if((ItaxStatus == "No Work Commenced" && EmailTemplate != "Checklist Email") || (ItaxStatus != "No Work Commenced" && EmailTemplate == "Checklist Email")){
            $('.previewEmailBtn').hide();
            toasterError("You Can't Send "+EmailTemplate+" for this status");
        }
        else if((ItaxStatus == "Checklist Outstanding" && EmailTemplate != "Reminder to Complete Checklist") || (ItaxStatus != "Checklist Outstanding" && EmailTemplate == "Reminder to Complete Checklist")){
            $('.previewEmailBtn').hide();
            toasterError("You Can't Send "+EmailTemplate+" for this status");
        }else if(EmailTemplate == 'Reminder to Approve' && $('#ReminderType').val() == 'UMBRELLA' && OutComeType == ''){
            toasterError("Please Select Return Outcome Type");
        }else if(EmailTemplate == 'Reminder to Approve' && $('#ReminderType').val() == 'PSC' && OutComeType == ''){
            toasterError("Please Select Return Outcome Type");
        }else if(EmailTemplate == 'Reminder to Approve' && $('#ReminderType').val() == 'PRACTICE' && OutComeType == ''){
            toasterError("Please Select Return Outcome Type");
        }
        else{

            mainOptions.params =   {'ReminderType' : ReminderType, 'ItaxStatus' : ItaxStatus, 'PendingYear' : PendingYear, 'ContractorStatus' : ContractorStatus, 'OutComeType' : OutComeType};
            dataTable('kt_datatable',mainOptions);
            $('.previewEmailBtn').show();
            $('#type').val(type);
            $('.filterDiv').show();
            $('.datatableHeadDiv').show();
        }
       
    })
});
$(document).ready(function() {
 
    const ccInput = $('#CC_MAIL');
    const bccInput = $('#BCC_MAIL');

    ccInput.on("blur", function() {
     
        const emailRegex = /[\w.-]+@[^\s,;]+/g;
        
        let emails = $(this).val().match(emailRegex);
        
        if (emails) {
            $(this).val(emails.join(","));
        }
    });
    bccInput.on("blur", function() {
     
        const emailRegex = /[\w.-]+@[^\s,;]+/g;
        
        let emails = $(this).val().match(emailRegex);
        
        if (emails) {
            $(this).val(emails.join(","));
        }
    });
});
 



