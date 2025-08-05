    var actionButtons = function(rowData){
        var buttons = '<input type="checkbox" class="check" name="companyId" id="companyId'+rowData.CompanyId+'" value="'+rowData.CompanyId+'^***^'+rowData.Month+'^***^'+rowData.Year+'">';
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
                        url: HOST_URL + '/admin/reminder/paginate',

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

         $(datatable).on('datatable-on-layout-updated',function(event,args){
            datatable = $('#' + args.table).KTDatatable();
            //console.log(datatable.getTotalRows());
            $('body').find('.clsLabelCount').text(datatable.getTotalRows());
        });       
    };
function previewEmail(){
    var companyId        = [];
    var companyName      = [];
    var companyEmail     = [];
    var result           = [];
    $("input[name^='companyId']:checked").each(function (idx, ele) {  
            result  = ($(ele).val()).split('^***^');
            companyId.push(result[0]);
            $('#month').val(result[1])
            $('#year').val(result[2])
    });
    companyId   =   companyId.join('^***^');
    $('#companyId').val(companyId);
    if(companyId.length == 0 ){
        toasterError("Please Select atleast one record to send mail."); 
        return;
    }else{
        var dataJson    =  {'Id' : $("#type").val()};
        AjaxHandler('admin/reminder/getTemplate', 'POST', 'json',dataJson, function(data,status,param){
            var data    =   data.data; 
            $("#TO_EMAIL").val('Selected Companies');
            $("#CC_MAIL").val(data.CcEmail);
            $("#BCC_MAIL").val(data.BccEmail);
            $("#SUBJECT").val(data.EmailSubject);
            $("#EMAIL_DATA").html(data.EmailText);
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

    var companyId   =   $('#companyId').val();
    var dataJson    =  {'companyId' : companyId,'Type' : $("#type").val(), 'CCMail' : $("#CC_MAIL").val(), 'BccMail' : $("#BCC_MAIL").val(),'month' : $("#month").val(),'year' : $("#year").val()};
    AjaxHandler('admin/reminder/sendEmail', 'POST', 'json',dataJson, function(data,status,param){
        if(data.status ==1){
            toasterSuccess('Mail sent successfully!');
            $('#emailModal').modal('hide');
            $(".checkboxSelectALL").prop('checked', false);
            $(".check").prop('checked', false);

        }
        else{
            toasterError('Error in sending Mail!');
        }
    });                            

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

KTUtil.ready(function() {
    // Init Quick Actions Offcanvas Panel

    var mainColumns = [{
        field: '',
        title: '<input type="checkbox" name="checkboxSelectALL" class="checkboxSelectALL" id="checkboxSelectALL">',
        width: 100,
        autoHide:false,
        sortable:false,
        textAlign: 'center',
        template: function(row) {    
            return actionButtons(row);
        }
    },{
        field: 'CompanyName',
        title: 'Company Name',
        width: 200,
        autoHide:false,
    }, {
        field: 'CompanyEmail',
        title: 'Company Email',
        autoHide:false,
    }, {
        field: 'SeniorManager',
        title: 'Portfolio Manager',
        width: 100
    },  {
        field: 'JuniorManager',
        title: 'Account Manager',
        width: 100
    },
    
    
    ];
    //var params= {"query":"","query[BookKeepingStatus]": "pending||in-progress||submitted"};
    var mainOptions = {
        columns : mainColumns
    }
    $('#reminderShow').click(function(){
        var type    = $('#ReminderType').val();
        var month   = $('#PendingMonth').val();
        var year    = $('#PendingYear').val();
        if(type == ''){
            toasterError('Please Select Reminder Category!');
        }
        else if(month == ''){
            toasterError('Please Select Month!');
        }
        else if(year == ''){
            toasterError('Please Select Year!');
        }
        else{
            mainOptions.params =   {'type' : type, 'month' : month, 'year' : year};
            dataTable('kt_datatable',mainOptions);
            $('.previewEmailBtn').show();
            $('#type').val(type);
            $('.filterDiv').show();
            $('.datatableHeadDiv').show();
        }
       
    })
});



