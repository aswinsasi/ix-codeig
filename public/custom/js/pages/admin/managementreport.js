"use strict";
// Class definition
var DatatableControl = function() {
    // Private functions
    // basic demo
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
                        url: HOST_URL + '/admin/Reports/paginate',
                        //method: 'GET',
                        // sample custom headers
                        // headers: {'x-my-custom-header': 'some value', 'x-test-header': 'the value'},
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
                serverFiltering: true,
                serverSorting: true,
                saveState : true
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
            rowId: 'Id',
            // columns definition
            columns: options.columns,

        });
    }
        return {
        
        // public functions
        init: function(kt_table,options) {
            dataTable(kt_table,options);           
        },
    };
}();

function showReport(excel = ''){
    var type   =   $('#ReportTypes').val();
    if(type == ''){
        toasterError('Please Select a Report type');
        return false;
    }else{
        if(excel == ''){
             var ReturnPreparationColumns = [{
                field: 'ReturnUserFirstName',
                title: 'Client Name',
                width: 100,
                template: function(row) {                    
                    return row.ReturnUserFirstName + ' ' + row.ReturnUserLastName ;                        
                }
                },
                {
                field: 'ReturnUserEmail',
                title: 'Client Email address',
                sortable:true,
                width: 100,                
                },
                {
                field: 'ReturnClientSource',
                title: 'Client Type',
                sortable:true,
                width: 130,
                },
                {
                field: 'ReturnType',
                title: 'Return Type',
                sortable:true,
                width: 130,
                
                },
                {
                field: 'ChecklistSentDate',
                title: 'Date Checklist Sent',
                sortable:true,
                width: 170,
               
                template: function(row) {
                    var date = new Date(row.ChecklistSentDate);
                    var actDate = row.ChecklistSentDate; 
                    if(actDate != '0000-00-00' && actDate != null && actDate != '' && actDate != '1970-01-01' && actDate != 'null'){
                            var year = date.getFullYear();
                            var month = (1 + date.getMonth()).toString();
                            month = month.length > 1 ? month : '0' + month;
                            var day = date.getDate().toString();
                            day = day.length > 1 ? day : '0' + day;
                            return day + '-' + month + '-' + year; 
                    }else{
                            return '-';
                    }     
                }
                }, 
                {
                field: 'ChecklistReceivedAt',
                title: 'Date Checklist Returned',
                sortable:true,
                width: 150,
                 template: function(row) {
                    var date = new Date(row.ChecklistReceivedAt);
                    var actDate = row.ChecklistReceivedAt; 
                    if(actDate != '0000-00-00' && actDate != null && actDate != '' && actDate != '1970-01-01' && actDate != 'null'){
                            var year = date.getFullYear();
                            var month = (1 + date.getMonth()).toString();
                            month = month.length > 1 ? month : '0' + month;
                            var day = date.getDate().toString();
                            day = day.length > 1 ? day : '0' + day;
                            return day + '-' + month + '-' + year; 
                    }else{
                            return '-';
                    }     
                }
              
               
                },
                {
                field: 'SenttoClientAt',
                title: 'Date Tax Return Issued',
                sortable:true,
                width: 150,
                 template: function(row) {
                    var date = new Date(row.SenttoClientAt);
                    var actDate = row.SenttoClientAt; 
                    if(actDate != '0000-00-00' && actDate != null && actDate != '' && actDate != '1970-01-01' && actDate != 'null'){
                            var year = date.getFullYear();
                            var month = (1 + date.getMonth()).toString();
                            month = month.length > 1 ? month : '0' + month;
                            var day = date.getDate().toString();
                            day = day.length > 1 ? day : '0' + day;
                            return day + '-' + month + '-' + year; 
                    }else{
                            return '-';
                    }     
                }
              
               
                },
                {
                field: 'ReturnTurnarounddays',
                title: 'Return Turnaround days',
                sortable:false,
                width: 150,
                
                },
            ];
             var ReturnFilingTurnaroundColumns = [{
                field: 'ReturnUserFirstName',
                title: 'Client Name',
                width: 100,
                template: function(row) {                    
                    return row.ReturnUserFirstName + ' ' + row.ReturnUserLastName ;                        
                }
                },
                {
                field: 'ReturnUserEmail',
                title: 'Client Email address',
                sortable:true,
                width: 100,                
                },
                {
                field: 'ReturnClientSource',
                title: 'Client Type',
                sortable:true,
                width: 130,
                },
                {
                field: 'ReturnType',
                title: 'Return Type',
                sortable:true,
                width: 130,
                
                },
                {
                field: 'DateApprovalReceived',
                title: ' Date Client Approved Return',
                sortable:true,
                width: 170,
               
                template: function(row) {
                    var date = new Date(row.DateApprovalReceived);
                    var actDate = row.DateApprovalReceived; 
                    if(actDate != '0000-00-00' && actDate != null && actDate != '' && actDate != '1970-01-01' && actDate != 'null'){
                            var year = date.getFullYear();
                            var month = (1 + date.getMonth()).toString();
                            month = month.length > 1 ? month : '0' + month;
                            var day = date.getDate().toString();
                            day = day.length > 1 ? day : '0' + day;
                            return day + '-' + month + '-' + year; 
                    }else{
                            return '-';
                    }     
                }
                }, 
                {
                field: 'FiledwithRevenueAt',
                title: 'Date Filed with Revenue',
                sortable:true,
                width: 150,
                 template: function(row) {
                    var date = new Date(row.FiledwithRevenueAt);
                    var actDate = row.FiledwithRevenueAt; 
                    if(actDate != '0000-00-00' && actDate != null && actDate != '' && actDate != '1970-01-01' && actDate != 'null'){
                            var year = date.getFullYear();
                            var month = (1 + date.getMonth()).toString();
                            month = month.length > 1 ? month : '0' + month;
                            var day = date.getDate().toString();
                            day = day.length > 1 ? day : '0' + day;
                            return day + '-' + month + '-' + year; 
                    }else{
                            return '-';
                    }     
                }
              
               
                },
                {
                field: 'FilingTurnarounddays',
                title: 'Filing Turnaround days',
                sortable:false,
                width: 150,
                
                },
            ];
            if(type == 'ReturnPreparationTurnaround'){
                var StartDate   =   $('#StartDate').val();
                var EndDate     =   $('#EndDate').val();
                 if(StartDate == '' || EndDate == ''){
                    toasterError('Please Select Date Range');
                    return false;
                   }
                var mainTableOptions = {
                    params : {'type' : type,'file' : 'html','StartDate' :   StartDate, 'EndDate' :   EndDate },
                    columns: ReturnPreparationColumns
                };
            }else if(type == 'ReturnFilingTurnaround'){
                var StartDate   =   $('#StartDate').val();
                var EndDate     =   $('#EndDate').val();
                 if(StartDate == '' || EndDate == ''){
                    toasterError('Please Select Date Range');
                    return false;
                   }
                var mainTableOptions = {
                    params : {'type' : type,'file' : 'html','StartDate' :   StartDate, 'EndDate' :   EndDate },
                    columns: ReturnFilingTurnaroundColumns
                };
            }else{
                var mainTableOptions = {
                params : {'type' : type,'file' : 'html'},
                columns: ReturnPreparationColumns
                };
            }
            DatatableControl.init('kt_datatable',mainTableOptions);
        }else{

            if(type == 'ReturnPreparationTurnaround'){
                var StartDate   =   $('#StartDate').val();
                var EndDate     =   $('#EndDate').val();
                if(StartDate == '' || EndDate == ''){
                    toasterError('Please Select Date Range');
                    return false;
                }
                var dataJson    =   {'type' : type,'file' : 'excel','StartDate' :   StartDate, 'EndDate' :   EndDate };

            }else if(type == 'ReturnFilingTurnaround'){
                var StartDate   =   $('#StartDate').val();
                var EndDate     =   $('#EndDate').val();
                if(StartDate == '' || EndDate == ''){
                    toasterError('Please Select Date Range');
                    return false;
                }
                var dataJson    =   {'type' : type,'file' : 'excel','StartDate' :   StartDate, 'EndDate' :   EndDate };
            }else{
               var dataJson    =   {'type' : type,'file' : 'excel'};
           }
           
             AjaxHandler('admin/reports/paginate', 'POST', 'json', dataJson, function(data,status,param){
                if(data.status == 0){
                    toasterError('No Data Found for this report');
                }else{
                    let a           =   document.createElement("a");
                    a.href          =   "data:application/octet-stream;base64,"+data.data;
                    a.download      =   data.fileName;
                    a.click();
                }
            });   
        }
    }  
}
$('#ReportTypes').change(function(){
            if($(this).val()=='ReturnPreparationTurnaround'){
                $('.ReturnPreparationTurnaround').show();
            }else if($(this).val()=='ReturnFilingTurnaround'){
               $('.ReturnFilingTurnaround').show();
            }else{
               $('.ReturnFilingTurnaround').hide();
               $('.ReturnPreparationTurnaround').hide();
            }
           
});
KTUtil.ready(function() {
     $('.startdate').datepicker({
        templates   :   DATE_ARROWS,
        format      :   DATE_FORMAT,
        autoclose   :   true,
    });
    $('.enddate').datepicker({
        templates   :   DATE_ARROWS,
        format      :   DATE_FORMAT,
        autoclose   :   true,
    });
   
});



