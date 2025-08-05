"use strict";
var actionButtons = function(rowData){
    var buttons= '\
    <a href="'+HOST_URL + '/admin/payrun/'+btoa(rowData.PayrunId)+'" class="btn btn-sm  btn-icon btn-circle btn-light-primary clsEditRecord mr-3" title="Edit">\
    <i class="flaticon-edit-1"></i>\
    </a>\
    ';
    if(rowData.PayrunStatus.toLowerCase() != 'processed'){
        buttons += '\
        <a id="'+rowData.PayrunId+'" href="javascript:;" class="btn btn-sm  btn-icon btn-circle btn-light-danger clsDeleteRecord" title="Delete">\
            <i class="flaticon2-cancel "></i>\
        </a>\
        ';
    }
    return buttons;
}
// Class definition
var _offcanvasObject;
var CreateFormControl = function() {
    // Private properties
    var _element;  
    var datatable = $('#kt_datatable');
    var form =  $("#formCreateRecord");
    // Private functions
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


        form.validate({
            rules: {
                PayrunCompanyId_FK: {
                    required: true,
                },
                PayrunYear: {
                    required: true,
                },
                PayrunMonth: {
                    required: true,
                },
            },
            messages: {
                PayrunYear: "Please select Payroll Year",
                PayrunMonth: "Please select Payroll Month",
            }
        });
        
        $('.clsBtnOpenForm').click(function(){
            _offcanvasObject.show();
        });
        $('.clsBtnCloseForm').click(function(){
            //console.log('closing');
            _offcanvasObject.hide();
        });

        $('#btnCreateRecord').on('click', function() {
            if(form.valid()){
                var dataJson = getFormData(form);
                AjaxHandler('admin/payrun', 'POST', 'json', dataJson, createPayroll);	
            }
        });
        
        
    }
    var createPayroll = function(data, status, param){
        form[0].reset();
        _offcanvasObject.hide();	
        if(data.status == 1){
            toasterSuccess(data.message);	
            window.location.href='payrun/'+btoa(data.data.PayrunId);
        }
        else
            toasterError(data.message);
    };

    // Public methods
    return {
        init: function(id) {
            _element = KTUtil.getById(id);

            if (!_element) {
                return;
            }
            
            // Initialize
            _init();
        },

        getElement: function() {
            return _element;
        }
    };
}();

var DatatableControl = function() {
    // Private functions
    // basic demo
    var datatable;
    var dataTable = function(kt_table, loggedUserId) {
                
        datatable = $('#' + kt_table).KTDatatable({
            // datasource definition
            data: {
                type: 'remote',
                source: {
                    read: {
                        url: HOST_URL + '/admin/payrun/paginate',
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
            rowId: 'PayrunId',
            // columns definition
            columns: [{
                field: 'PayrunId',
                title: '#',
                sortable: false,
                width: 30,
                type: 'number',
                selector: true,
                textAlign: 'center',
                visible: false
            },{
                field: 'PayrunSubmitDate',
                title: 'Date Rec\'d',
                template: function(row) {
                    var date = new Date(row.DateRecd);
                    return date.toDateString();
                }
            }, {
                field: 'PayrunPeriod',
                title: 'Period',
                width: 100,
                template: function(row) {
                    
                    return monthNames[row.PayrunMonth] + ' ' + row.PayrunYear;
                }
            },
            {
                field: 'CompanyName',
                title: 'Company Name',
                width: 100
            },
             {
                field: 'SeniorManager',
                title: 'Portfolio Manager',
                width: 100
            },
            {
                field: 'JuniorManager',
                title: 'Account Manager',
                width: 100
            },
             {
                field: 'PayrunStatus',
                title: 'Status',
                template: function(row){
                    return '<span class="label label-lg font-weight-bolder label-inline label-'+_WORK_STATUS_COLOR_[row.PayrunStatus.toLowerCase()]+'">'+_WORK_STATUS_[row.PayrunStatus.toLowerCase()]+'</span>';
                }
            },  

            {
                field: 'Actions',
                title: 'Actions',
                sortable: false,
                width: 125,
                overflow: 'visible',
                autoHide: false,
                template: function(row) {
                    return actionButtons(row);
                    
                },
            }],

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

        $(datatable).on('click', 'td', function(e) {
            //var rowData = $(this).data('obj');
            if (!$(this).find('.btn').length) { 
                $(this).closest('tr').find('.clsEditRecord')[0].click();
            }
            
        });
        
        $('#kt_datatable_company').on('change', function() {
            
            datatable.search($(this).val().toLowerCase(), 'PayrunCompanyId_FK');
            
        });

		$('#kt_datatable_search_owner').on('change', function() {
            datatable.search($(this).val().toLowerCase(), 'ContactOwnerId_FK');
            
        });

        $('#kt_datatable_status').on('change', function() {
            //console.log($(this).val());
            var statuses = $(this).val().join('||');
                if(statuses == '') statuses = 'Submitted';
                datatable.search(statuses, 'PayrunStatus');
        });

        $('#kt_datatable_period_Year').on('change', function() {
            //console.log($(this).val());
            var year = $(this).val();
            //var searchArray = [ ['PayrunYear',period[0]],['PayrunMonth', period[1]] ];
            //datatable.search(searchArray);
            datatable.search(year, ['PayrunYear']);  
        });

        $('#kt_datatable_period_Month').on('change', function() {
            //console.log($(this).val());
            var month = $(this).val();
            //var searchArray = [ ['PayrunYear',period[0]],['PayrunMonth', period[1]] ];
            //datatable.search(searchArray);
            datatable.search(month, ['PayrunMonth']);  
        });
        
        //$('#kt_datatable_status').val(["in-progress","pending","submitted"]).trigger('change');
        $('#kt_datatable_status').val('Submitted').trigger('change');
        
        $('#kt_datatable_status_clear').click(function(){
            $('#kt_datatable_status').val(null).trigger('change');
        })
        
    };

    var handleDatatableDelete = function(kt_table){
        //var table = $('#'+kt_table).KTDatatable();
        $(datatable).on( 'click', '.clsDeleteRecord', function () {
            var id = $(this).attr('id');
            datatable.setActive(id);
            toasterConfirm(function(data){
                if(data.isConfirmed){
                    AjaxHandler('admin/payrun/'+id, 'DELETE', 'json', {}, function(data,status,params){                        
                        if(data.status == 1){
                            datatable.rows('.datatable-row-active').remove();
                            datatable.setActiveAll(false);
                            toasterSuccess(data.message);
                        }
                        else
                            toasterError(data.message);
                    });
                }else{
                    datatable.setActiveAll(false);
                }
            });
            //datatable.setActiveAll(true);
        } );
    }
    
    return {
        // public functions
        init: function(kt_table,loggedUserId) {
            dataTable(kt_table,loggedUserId);
            handleDatatableDelete(kt_table);
        },
    };
}();



KTUtil.ready(function() {
    // Init Quick Actions Offcanvas Panel
    CreateFormControl.init('kt_create_form');
    DatatableControl.init('kt_datatable',loggedUserId);
    //$('#PayrunDate').datepicker();
    // $('#PayrunDate').datepicker({
    //     rtl: KTUtil.isRTL(),
    //     todayHighlight: true,
    //     orientation: "bottom left"
    //    });

    // $("body").delegate("#PayrunDate", "focusin", function () {
            
    //     $(this).datepicker();
    // });
});



