var DatatableControl = function() {
  
  
    //var datatable;
    var dataTable = function(kt_table) {
    	
                
         datatable = $('#' + kt_table).KTDatatable({
         	

          
            data: {
                type: 'remote',
                source: {
                    read: {
                        url: HOST_URL + '/admin/EmailQueue/paginate',
                        //method: 'GET',
                        // sample custom headers
                        // headers: {'x-my-custom-header': 'some value', 'x-test-header': 'the value'},
                        params: {},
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
                serverFiltering: true,
                serverSorting: true,
                saveState : true
            },
            // layout definition
            layout: {
				scroll: true,
				height: 500,
				footer: false
			},

            // column sorting
            sortable: true,

            pagination: true,

            search: {
                input: $('#' + kt_table + '_search'),
                key: 'generalSearch'
            },
          
            // columns definition
            columns: [{
                field: 'QUEUED_DATE',
                title: 'Queued date',
                width: 150,
                textAlign: 'center',
                template: function(row) {

                    if(row.QUEUED_DATE){
                        var date            = moment(row.QUEUED_DATE, "YYYY-MM-DD");
                        var formattedDate   = date.format("MMMM D, YYYY");
                        return formattedDate;
                    }else{
                        return '';
                    } 
                    
                }
            }, {
                field: 'TO_MAIL',
                title: 'To',
                width: 150,
            },{
                field: 'CC_MAIL',
                title: 'Cc',
                width: 150,
            },{
                field: 'SUBJECT_MAIL',
                title: 'Subject',
                width: 150,
            },{
                field: 'MAIL_STATUS',
                title: 'Status',
                width: 150,
                 template: function(row) {
                    var STATUS

                    if(row.MAIL_STATUS == 1){
                        STATUS = 'Pending';
                    }else if(row.MAIL_STATUS == 2){
                        STATUS = 'Sending';

                    }else if(row.MAIL_STATUS == 3){
                        STATUS =  'Sent';
                    }else if(row.MAIL_STATUS == 4){
                        STATUS =  'Failed';
                        if(row.RE_TRY_COUNT > 10){
                        STATUS =  resendMail(row.EMAIL_QUEUE_ID_PK);
                        }
                    }else if(row.MAIL_STATUS == 5){
                        STATUS =  'Manual Sending';
                    }
                    var date        = moment(row.MAIL_DATE, "YYYY-MM-DD");
                    var MAILDATE    = date.format("MMMM D, YYYY");
                    return STATUS+'<br>'+MAILDATE;
                    
                   
                }
            },{
                field: 'Action',
                title: 'Action',
                sortable: false,
                width: 150,
                template: function(row) {
                    return actionButtons(row.EMAIL_QUEUE_ID_PK);
                    
                },
            },],              
         });        

          $(datatable).on('datatable-on-layout-updated',function(event,args){
            datatable = $('#' + args.table).KTDatatable();
            //console.log(datatable.getTotalRows());
            $('body').find('.clsLabelCount').text(datatable.getTotalRows());
        });
        };
        return {
        // public functions
        init: function(kt_table) {
            dataTable(kt_table);
            
        },
    };

    }();


    var actionButtons = function(EMAIL_QUEUE_ID){
            var buttons= '\
            <a href="#"  onclick="viewEmail(\''+EMAIL_QUEUE_ID+'\')" class="btn btn-sm  btn-icon btn-circle btn-light-primary clsEditRecord mr-3" title="view">\
            <i class=socicon-mail text-primary"></i>\
            </a>\
            ';            
            return buttons;
    }

    var resendMail = function(EMAIL_QUEUE_ID){
            var buttons= '\
            <a href="#"  onclick="SendMail(\''+EMAIL_QUEUE_ID+'\')" class="btn btn-sm btn-light-primary clsEditRecord mr-3" title="Resend">\
            Resend\
            </a>\
            ';            
            return buttons;
    }

    function viewEmail(EMAIL_QUEUE_ID){
        $('#EmailQueueSendClsBtn').show();
       var dataJson    =   {'EMAIL_QUEUE_ID':EMAIL_QUEUE_ID};
            AjaxHandler('admin/EmailQueue/getMailData', 'POST', 'json',dataJson, function(data,status,params){

                if(data.status == 1){
                    $('#EmailId').val(data.Emaildata['EMAIL_QUEUE_ID_PK']);
                    $('#TO_EMAIL').val(data.Emaildata['TO_MAIL']);
                    $('#CC_MAIL').val(data.Emaildata['CC_MAIL']);
                    $('#BCC_MAIL').val(data.Emaildata['BCC_MAIL']);
                    $('#SUBJECT').val(data.Emaildata['SUBJECT_MAIL']);
                    $("#mail_status").val(data.Emaildata['MAIL_STATUS']);
                    $('#EmailBody').data("wysihtml5").editor.setValue(data.Emaildata['MESSAGE_MAIL']);
                    $('#EmailQueueModal').modal({backdrop: 'static', keyboard: false});
                    if(data.Emaildata['MAIL_STATUS'] == 2 || data.Emaildata['MAIL_STATUS'] == 3){
                        $('#EmailQueueSendClsBtn').hide();
                    }
                }
            });
    }

   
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

$('#EmailQueue_Status').on('change', function() {
    datatable.search($(this).val().toLowerCase(), 'MAIL_STATUS'); 
});

function SendMail(queueId='',mode =''){

        var MAIL_STATUS             =   '';
        if(mode != ''){
            var mailqueueId         =   $("#EmailId").val();
            MAIL_STATUS             =   $("#mail_status").val();
        }else{
            var mailqueueId             =   queueId;
        }
       
        var dataJson    =   {'queueId':mailqueueId,'MODE':mode,'MAIL_STATUS':MAIL_STATUS};
        AjaxHandler('admin/EmailQueue/SendMail', 'POST', 'json',dataJson, function(data,status,params){

                if(data.status == 1){
                     toasterSuccess(data.message);
                }else{
                    toasterError(data.message);
                }
                $('#EmailQueueModal').modal('hide');
                $('#EmailQueue_datatable').KTDatatable().reload();

            });
       

}

KTUtil.ready(function() {
    
    DatatableControl.init('EmailQueue_datatable');
    handleWysihtml5();

    
});