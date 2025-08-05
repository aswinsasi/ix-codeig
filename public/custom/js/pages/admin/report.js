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
            rowId: 'BikId',
            // columns definition
            columns: options.columns,

        });
         $(datatable).on('datatable-on-layout-updated',function(event,args){
            datatable = $('#' + args.table).KTDatatable();
            //console.log(datatable.getTotalRows());
            $('body').find('.clsLabelCount').text(datatable.getTotalRows());
            $('table > tbody > tr > td.datatable-cell[data-field="CoverEmailTemplate"]').each(function(index, tr) { 
                if(options.params.type == 'ReturnsReadytoReview'){
                    $(this).addClass('ColDisplay');
                }
            });
            $('table > thead > tr > th.datatable-cell[data-field="CoverEmailTemplate"]').each(function(index, tr) { 
                if(options.params.type == 'ReturnsReadytoReview'){
                    $(this).addClass('ColDisplay');
                }
            });
             $('table > thead > tr > th.datatable-cell[data-field="ReturnUserLastName"]').each(function(index, tr) { 
                if(options.params.type == 'InvoicesRaised' ||options.params.type == 'ReturnsWithoutReview'||options.params.type == 'ReturnsReadytoReview'){
                    $(this).addClass('ColDisplay');
                }
            });
            $('table > thead > tr > th.datatable-cell[data-field="ReturnClientSource"]').each(function(index, tr) { 
                if(options.params.type == 'InvoicesRaised' ||options.params.type == 'ReturnsWithoutReview'||options.params.type == 'ReturnsReadytoReview'){
                    $(this).addClass('ColDisplay');
                }
            });
             $('table > thead > tr > th.datatable-cell[data-field="ReturnClientSource"]').each(function(index, tr) { 
                if(options.params.type == 'InvoicesRaised' ||options.params.type == 'ReturnsWithoutReview'||options.params.type == 'ReturnsReadytoReview'){
                    $(this).addClass('ColDisplay');
                }
            });
             $('table > thead > tr > th.datatable-cell[data-field="ReturnYears"]').each(function(index, tr) { 
                if(options.params.type == 'IncomeTaxPracticeListclients'){
                    $(this).addClass('ColDisplay');
                }
            });
              $('table > tbody > tr > td.datatable-cell[data-field="ReturnYears"]').each(function(index, tr) { 
                if(options.params.type == 'IncomeTaxPracticeListclients'){
                    $(this).addClass('ColDisplay');
                }
            });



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
    var type   =   $('#ReportType').val();
    if(type == ''){
        toasterError('Please Select a Report type');
        return false;
    }else{
        if(excel == ''){
             var havefeeColumns = [{
                field: 'ReturnUserFirstName',
                title: 'First Name',
                width: 100,
                },
                {
                field: 'ReturnUserLastName',
                title: 'Last Name',
                sortable:true,
                width: 100,
                visible: false,
                },
                {
                field: 'ReturnUserEmail',
                title: 'Email',
                sortable:true,
                width: 180,
                },
                {
                field: 'ReturnClientSource',
                title: ' Type',
                sortable:true,
                width: 100,
                visible: false,
                },
                {
                field: 'CoverEmailTemplate',
                title: ' Outcome Type',
                sortable:true,
                width: 150,
                visible: false,
                template: function(row) {
                    if(row.CoverEmailTemplate == 'NoLiRe'){
                        return 'No Liability / No Refund'
                    }else{
                        return row.CoverEmailTemplate
                    }
                }
                }, 
                {
                field: 'ReturnYears',
                title: ' Return Year',
                sortable:true,
                width: 100,
                visible: false,
               
                },
            ];
           
            if(type == 'IncomeTaxPracticeListclients'){
                var StartDate   =   $('#StartDate').val();
                var EndDate     =   $('#EndDate').val();
                 if(StartDate == '' || EndDate == ''){
                    toasterError('Please Select Date Range');
                    return false;
                   }
                var mainTableOptions = {
                    params : {'type' : type,'file' : 'html','StartDate' :   StartDate, 'EndDate' :   EndDate },
                    columns: havefeeColumns
                };
            }else{
                var mainTableOptions = {
                params : {'type' : type,'file' : 'html'},
                columns: havefeeColumns
                };
            }
            DatatableControl.init('kt_datatable',mainTableOptions);
        }else{

            if(type == 'IncomeTaxPracticeListclients'){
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
$('#ReportType').change(function(){
            if($(this).val()=='IncomeTaxPracticeListclients'){
                $('.IncomeTaxPracticeListclients').show();
            }else{
                $('.IncomeTaxPracticeListclients').hide();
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



