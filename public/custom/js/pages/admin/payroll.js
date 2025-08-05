"use strict";
var actionButtons = function(rowData){
    var status = rowData.PayrunStatus.toLowerCase();

    var viewButton = '\
    <a href="'+HOST_URL + '/admin/payrun/'+btoa(rowData.PayrunId)+'" class="btn btn-sm  btn-icon btn-circle btn-light-primary clsEditRecord mr-3" title="View">\
    <i class="ki ki-eye"></i>\
    </a>\
    ';

    var editButton = '\
    <a href="'+HOST_URL + '/admin/payrun/'+btoa(rowData.PayrunId)+'" class="btn btn-sm  btn-icon btn-circle btn-light-primary clsEditRecord mr-3" title="Edit">\
    <i class="flaticon-edit-1"></i>\
    </a>\
    ';
    var deleteButton = '\
    <a id="'+rowData.PayrunId+'" href="javascript:;" class="btn btn-sm  btn-icon btn-circle btn-light-danger clsDeleteRecord" title="Delete">\
        <i class="flaticon2-cancel "></i>\
    </a>\
    ';

    var buttons= '';
    
    if(status == 'pending' || status == 'submitted'){
        buttons += editButton;
    }else{
        buttons += viewButton;
    }

    if(status == 'pending' || status == 'submitted'){
        buttons += deleteButton;
    }
    return buttons;
}

// Class definition
var _offcanvasObject;
var CreateFormControl = function() {
    // Private properties
    var _element;  
    var form =  $("#formPayroll");
    // Private functions
    var _init = function() {
        form.validate({
            rules: {
                payrollDate: {
                    required: true,
                },
            },
            messages: {
                PayrunDate: "Please select Payroll Date",
            }
        });


        var detailValidate = function(){

            var dataJson    =   getFormData(form);
            var itemCount   =   dataJson.itemCount;
            //console.log(dataJson);
            var myarray = [];
            for (var i = 1; i <= itemCount; i++) {
                var keySal  = 'PayrollGrossSalary'+i;
                var keyNill = 'PayrollIsNull'+i;
                if(!dataJson[keySal]){//if no Gross Salary
                    if(!$('#nilPay'+i).is(':checked')){//if not ticked 'Nil Pay'
                        return false;
                    }
                }
            }
            return true;
        }
        
        $('#btnSavePayroll').click(function(){
            if(form.valid()){
                if(!detailValidate()){
                    toasterError("Please tick the 'Nil Pay' check box if the employee doesn't have a payment on this period.","center");
                    return;
                }
                toasterConfirm(function(data){
                    if(data.isConfirmed){
                        var dataJson = getFormData(form);
                        AjaxHandler('admin/payroll', 'POST', 'json', dataJson, createPayrollItem);
                    }
                },'','','Submit');
            }
            // if(form.valid()){
            //     var dataJson = getFormData(form);
            //     AjaxHandler('payroll', 'POST', 'json', dataJson, createPayrollItem);	
            // }
        });
        var checkForPaySlip = function(){

            var dataJson    =   getFormData(form);
            var itemCount   =   dataJson.itemCount;
            //console.log(dataJson);
            for (var i = 1; i <= itemCount; i++) {
                var keySlip     =   'PaySlip'+i;
                var keyNill     =   'PayrollIsNull'+i;
                var keySal      = 'PayrollGrossSalary'+i;
                
                if(!$('#nilPay'+i).is(':checked')){
                    if(dataJson[keySal]){
                        if(!dataJson[keySlip]){
                            //toasterSuccess(data.message);
                            return false;
                        }
                    }else{
                        return false;
                    }
                }
            }
            return true;
        }

        $('.btnStatusClick').click(function(){
            var status = $(this).attr('data-status');
            if(status == 'processed'){
                if(!checkForPaySlip()){
                    toasterError("You are unable to do this operation before uploading payslip");
                    return;
                }
                else{
                     $("#cnfrmMailModal").modal({backdrop: 'static', keyboard: false});
                }
            }
            else{
                statusUpdate(status);
            }
        });
        $('#cnfrmMailModalBtnYes').click(function(){
                
            statusUpdate('processed',1);
            
        }); 
        $('#cnfrmMailModalBtnNo').click(function(){
            statusUpdate('processed');
        }); 
        function statusUpdate(status,email=''){
            AjaxHandler('admin/payrun/'+_PAYRUNID_, 'PATCH', 'json', {'PayrunStatus': status,'Email':email}, function(data,status,params){
            if(data.status == 1){
                toasterSuccess(data.message);   
                window.location.href=btoa(_PAYRUNID_);
            }
            else
                toasterError(data.message); 
             });                
        }
        
    }
    var createPayrollItem = function(data, status, param){
        //form[0].reset();
        console.log(data);
        if(data.status == 1){
            toasterSuccess(data.message);	
            window.location.href=btoa(data.data.PayrunId_FK);
        }
        else
            toasterError(data.message);				         
    };     

    var createNilPayrun = function(data, status, param){        			         
        
        if(data.status == 1){
            toasterSuccess(data.message);	
            window.location.href='/admin/payrun';
        }
        else
            toasterError(data.message);		
    };     

    // Public methods
    return {
        init: function(id) {
           
            // Initialize
            _init();
        },

        getElement: function() {
            return _element;
        }
    };
}();

function initFileButtons(){
    $('.clsFileButtonsContainer').on('click', '.clsBtnFileUpload',function(){
        var container = $(this).closest('.clsFileButtonsContainer');
        var id = $(container).attr('data-id');
        var filetype= $(container).attr('data-file-type');
        var filefield= $(container).attr('data-file-field');

        var meta = {'FileType': filetype,'FileField': filefield, 'id': id};
        var callback = function(result){
            //console.log(result);
            if(result.successful.length == 1){
                var id = result.successful[0].meta.id;
                var filetype=result.successful[0].meta.FileType;
                
                var el = $('.clsFileButtonsContainer[data-id='+id+'][data-file-type="'+filetype+'"]');
                el.find('.clsBtnFileDownload').attr('href','/admin/getfile/'+btoa(result.successful[0].response.body.FileKey)).show();
                el.find('.clsBtnFileDelete').attr('data-filekey64',btoa(result.successful[0].response.body.FileKey)).show();
                el.find('.clsBtnFileUpload').hide();
                el.parent().find('.hiddenPayslip').val(result.successful[0].response.body.FileKey);
            }
        }
        et.uploadFile(id,meta,callback);
    });

    $('.clsFileButtonsContainer').on('click', '.clsBtnFileDelete',function(){
        var container = $(this).closest('.clsFileButtonsContainer');
        var id = $(container).attr('data-id');
        var filetype= $(container).attr('data-file-type');
        var filefield= $(container).attr('data-file-field');
        var meta = {'FileType': filetype,'FileField': filefield,'id' : id};
        var filekey64 = $(this).attr('data-filekey64');
        toasterConfirm(function(data){
            if(data.isConfirmed){
                AjaxHandler('admin/deletefile/'+filekey64, 'POST', 'json', meta, function(data,status,params){
                    if(data.status==1){
                        var id = data.meta.id;
                        var filetype= data.meta.FileType;  
                        var el = $('.clsFileButtonsContainer[data-id='+id+'][data-file-type="'+filetype+'"]');
                        el.find('.clsBtnFileDownload').attr('href','').hide();
                        el.find('.clsBtnFileDelete').attr('data-filekey64','').hide();
                        el.find('.clsBtnFileUpload').show();
                        el.parent().find('.hiddenPayslip').val('');
                    }      
                });
            }
        });

    });
    
}

var DatatableControl = function() {
    // Private functions
    // basic demo
    var datatable;
    var dataTable = function(kt_table, options) {
                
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
            columns: options.columns,

        });
        $(datatable).on('datatable-on-layout-updated',function(event,args){
            datatable = $('#' + args.table).KTDatatable();
            //console.log(datatable.getTotalRows());
            $(datatable).closest('div.card').find('.clsLabelCount').text(datatable.getTotalRows());
        });

        $(datatable).on('click', 'td', function(e) {
            //var rowData = $(this).data('obj');
            if (!$(this).find('.btn').length) { 
                $(this).closest('tr').find('.clsEditRecord')[0].click();
            }
            
        });
        
		$('#kt_datatable_search_owner').on('change', function() {
            datatable.search($(this).val().toLowerCase(), 'ContactOwnerId_FK');
        });

        $('#kt_datatable_search_type').on('change', function() {
            datatable.search($(this).val().toLowerCase(), 'Type');
        });

        $('#kt_datatable_search_owner, #kt_datatable_search_type').selectpicker();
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
        init: function(kt_table,options) {
            dataTable(kt_table,options);
            handleDatatableDelete(kt_table);
        },
    };
}();

KTUtil.ready(function() {
    // Init Quick Actions Offcanvas Panel
    CreateFormControl.init('kt_create_form');

    $('.chkPay').on('change',function(e){
        if(this.checked){
            $(this).closest('tr').find('input:text').val('').prop("readonly", true).attr("placeholder","nil");
            $(this).closest('tr').find('.clsPayrollIsNull').val('1');
            
        }else{
            $(this).closest('tr').find('input:text').val('').prop("readonly", false).attr("placeholder","");
            $(this).closest('tr').find('.clsPayrollIsNull').val('');
        }
    });

    $('.chkPayAll').on('change',function(e){
        if(this.checked){
            //console.log('checked');
            //$(this).closest('tr').find('input:text').val('').prop("readonly", true).attr("placeholder","nil");
            //$(this).closest('table').find('input').hide();
            $('.chkPay').prop('checked',true).trigger('change');
        }else{
            $('.chkPay').prop('checked',false).trigger('change');
        }
    });

    initFileButtons();
    
    var processedTableOptions = {
        params : {"query":"","query[PayrunStatus]": "processed","query[PayrunCompanyId_FK]": _COMPANYID_},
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
            width: 200,
            template: function(row) {                    
                return _MONTH_NAMES_[row.PayrunMonth] + ' ' + row.PayrunYear;
            }
        }, {
            field: 'PayrunStatus',
            title: 'Status',
            template: function(row){
                return '<span class="label label-lg font-weight-bolder label-inline label-'+_WORK_STATUS_COLOR_[row.PayrunStatus.toLowerCase()]+'">'+_WORK_STATUS_[row.PayrunStatus.toLowerCase()]+'</span>';
            }
        }, {
            field: 'Actions',
            title: 'Actions',
            sortable: false,
            width: 125,
            overflow: 'visible',
            autoHide: false,
            template: function(row) {
                return actionButtons(row);
                
            },
        }]
    };
    DatatableControl.init('kt_datatable_processed',processedTableOptions);
    var payrunYear      =   parseInt($('#payrunYear').val());
    var payrunMonth     =   parseInt($('#payrunMonth').val());
    var lastday         =    new Date(payrunYear, payrunMonth+1, 0).getDate();
     $('#payrollDate').datepicker({
        templates   :   DATE_ARROWS,
        format      :   DATE_FORMAT,
        autoclose   :   true,
        //setDate     :   new Date(payrunYear, payrunMonth+1,'01'),
        startDate   :   new Date(payrunYear,payrunMonth, '01'),
        endDate     :   new Date(payrunYear,payrunMonth, lastday),
        //Default     :   31,
    });
});



