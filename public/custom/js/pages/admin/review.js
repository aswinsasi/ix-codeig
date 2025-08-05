"use strict";
var actionButtons = function(rowData){
    
    var QRbtn   =   '<a href="javascript:OnTabSubmitForm(\'/admin/review/qualityReview\',\''+rowData.CrmCompanyId+'\',\''+rowData.ReviewPeriod+'\',\''+rowData.ReviewPeriodEndDate+'\',\''+rowData.year+'\')" class="btn btn-primary clsEditRecord" style="padding:2px;">Quality Review</a>&nbsp;&nbsp;&nbsp;';
    var CRbtn   =   '<a href="javascript:OnTabSubmitForm(\'/admin/review/customerReview\',\''+rowData.CrmCompanyId+'\',\''+rowData.ReviewPeriod+'\',\''+rowData.ReviewPeriodEndDate+'\',\''+rowData.year+'\')" class="btn btn-primary clsEditRecord" style="padding:2px;">Customer Review</a>&nbsp;&nbsp;&nbsp;';
    var button  =   QRbtn;
    button      +=  CRbtn;
    return button;
}
function OnTabSubmitForm(url,CrmCompanyId,ReviewPeriod,ReviewPeriodEndDate,year){
    
    $('#CompanySummaryForm').attr('action', HOST_URL+url);
    $('#crmCompanyId').val(CrmCompanyId);
    $('#year').val(year);
    $('#reviewPeriod').val(ReviewPeriod);
    $('#reviewPeriodEndDate').val(ReviewPeriodEndDate);
    $('#CompanySummaryForm').submit();   
}   
    
var DatatableControl = function() {
    // Private functions
    // basic demo
    var datatable;
    var dataTable = function(kt_table) {
                
        datatable = $('#' + kt_table).KTDatatable({
            // datasource definition
            data: {
                type: 'remote',
                source: {
                    read: {
                        url: HOST_URL + '/admin/review/paginate',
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
            // columns definition
            columns: [
            {
                field: 'CompanyId',
                title: 'Company Id',
                width: 100,
                visible:false
            },
            {
                field: 'CompanyName',
                title: 'Company Name',
                width: 100
            },
            {
                field: 'ReviewPeriod',
                title: 'Review Period',
                width: 100
            }, {
                field: 'QReviewStatus',
                title: 'Quality Review',
                width: 100
            }, {
                field: 'CReviewStatus',
                title: 'Customer Review',
                width: 100
            },
            {
                field: 'SeniorManager',
                title: 'Portfolio Manager',
                width: 100,
                 template: function(row) {
                     var name = row.SeniorManager;
                     if(row.JuniorManager)
                     {
                          name += ' /<br/>'+row.JuniorManager;
                     }

                     return name;
                 } 
            }, {
                field: 'Actions',
                title: 'Actions',
                width: 100,
               template: function(row) {
                    return actionButtons(row);
                },
            }
            ],

        });
         $(datatable).on('datatable-on-layout-updated',function(event,args){
            datatable = $('#' + args.table).KTDatatable();
            //console.log(datatable.getTotalRows());
            $('body').find('.clsLabelCount').text(datatable.getTotalRows());
        });
        $('#kt_datatable_QRstatus').on('change', function() {
            var statuses = $(this).val().join('||');
            datatable.search(statuses, 'QReviewStatus');
        });
        $('#kt_datatable_CRstatus').on('change', function() {
            var statuses = $(this).val().join('||');
            datatable.search(statuses, 'CReviewStatus');
        });
        $('#kt_datatable_manager').on('change', function() {
            datatable.search($(this).val().toLowerCase(), 'PlcSeniorManagerId_FK'); 
        });
    };
   
    return {
        // public functions
        init: function(kt_table) {
            dataTable(kt_table);
        },
        getInstance: function(){
            return datatable;
        }
    };
}();

KTUtil.ready(function() {
    DatatableControl.init('kt_datatable');    
});


    