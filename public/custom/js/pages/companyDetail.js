"use strict";
// Class definition

var actionButtons = function(id){
    return '\
    <a id="'+id+'" href="javascript:;" class="btn btn-sm  btn-icon btn-circle btn-light-primary clsEditRecord mr-3" title="Edit">\
    <i class="flaticon-edit-1"></i>\
    </a>\
    \<a id="'+id+'" href="javascript:;" class="btn btn-sm  btn-icon btn-circle btn-light-danger clsDeleteRecord" title="Delete">\
    <i class="flaticon2-cancel "></i>\
    </a>\
    ';
}

var _offcanvasObject;
var datatable = $('#kt_datatable');
var form =  $("#formCreateRecord");
var CreateFormControl = function() {
    // Private properties
    var _element;  
    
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
                BookKeepingMonth: {
                    required: true,
                }
            },
            messages: {
                BookKeepingMonth: "Please select Month"
            }
        });
        
        $('.clsBtnOpenForm').click(function(){
            
            form.trigger('reset');
            $('#btnSaveRecord').attr('data-employee-id','');
            $('#btnSaveRecord').html("Create");
            $('#OffCanvasTitle').text("Add Record");

            $('#EmployeeIsDirector').val('0').trigger('change');
            $('#EmployeeIsShareHolder').val('0').trigger('change');
            $('#EmployeeIsEmployee').val('0').trigger('change');

            var employeeType = $(this).attr('data-employee-type');
            $('#btnSaveRecord').attr('data-employee-type',employeeType);
            if(employeeType=='Director'){
                $('#EmployeeIsDirector').val('1').trigger('change');
            }
            if(employeeType=='ShareHolder'){
                $('#EmployeeIsShareHolder').val('1').trigger('change');
            }
            if(employeeType=='Employee'){
                $('#EmployeeIsEmployee').val('1').trigger('change');
            }

            form.find('.cls'+employeeType+'.clsNew').show();        
            
            _offcanvasObject.show();
            return false; //prevent the page from scrolling up
        });

        $('.clsBtnCloseForm').click(function(){
            _offcanvasObject.hide();
            //DatatableControl.setActiveAll(false);
            return false;
        });


        $('#btnSaveRecord').on('click', function() {
            if(form.valid()){
                var employeeType = $(this).attr('data-employee-type');
                var employeeId = $(this).attr('data-employee-id');
                var dataJson = getFormData(form);
                // dataJson.EmployeeDirectorAppointedDate = et.dpToSql('#EmployeeDirectorAppointedDate');
                // dataJson.EmployeeDirectorResignedDate = et.dpToSql('#EmployeeDirectorResignedDate');
                // dataJson.EmployeeSharesAllocatedDate = et.dpToSql('#EmployeeSharesAllocatedDate');
                // dataJson.EmployeeSharesRemovedDate = et.dpToSql('#EmployeeSharesRemovedDate');

                $('#formCreateRecord *').filter(':input.clsDateBasic').each(function(){
                    //dataJson[$(this).attr('id')] = et.dpToSql('#'+$(this).attr('id'));
                    dataJson[$(this).attr('id')] = et.dateStringToSql($(this).val());
                    
                });
                var endpoint = "employee";
                var method = "POST";
                if(employeeId){
                    endpoint = "employee/"+employeeId;
                    method = "PATCH"
                }
                console.log(dataJson);
                AjaxHandler(endpoint, method, 'json', dataJson, handleSave,{employeeType: employeeType, method: method});	
            }
        });
        
        $('#EmployeeIsDirector').change(function(){
            if($(this).val()==1){
                $('.clsDirector').show();
            }else{
                $('.clsDirector').find('input').val('');
                $('.clsDirector').hide();
            }
        })

        $('#EmployeeIsShareHolder').change(function(){
            if($(this).val()==1){
                $('.clsShareHolder').show();
            }else{
                $('.clsShareHolder').find('input').val('');
                $('.clsShareHolder').hide();
            }
        })

        $('#EmployeeIsEmployee').change(function(){
            if($(this).val()==1){
                $('.clsEmployee').show();
            }else{
                $('.clsEmployee').find('input').val('');
                $('.clsEmployee').hide();
            }
        })

    }
    var handleSave = function(data, status, param){
        form[0].reset();
        _offcanvasObject.hide();	
        if(param.method == "POST"){
            toasterSuccess('Created Successfully');				
        }else{
            toasterSuccess('Updated Successfully');				
        }
        
        DatatableControl.reload();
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
    var instance;
    var dataTable = function(kt_table, options) {
        var endpoint = options.endpoint;    
        instance = $('#' + kt_table).KTDatatable({
            // datasource definition
            data: {
                type: 'remote',
                source: {
                    read: {
                        url: HOST_URL + endpoint,
                        method: 'POST',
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
                serverFiltering: true,
                serverSorting: true,
                saveState : false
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
            rowId: 'EmployeeId',
            // columns definition
            columns: options.columns,

        });
    };

    var handleDatatableDelete = function(kt_table){
        $(instance).on( 'click', '.clsDeleteRecord', function () {
            var id = $(this).attr('id');
            instance.setActive(id);
            toasterConfirm(function(data){
                if(data.isConfirmed){
                    AjaxHandler('employee/'+id, 'DELETE', 'json', {}, function(data,status,params){
                        instance.rows('.datatable-row-active').remove();
                        instance.setActiveAll(false);
                        toasterSuccess(data.message);
                        DatatableControl.reload();
                    });
                }else{
                    instance.setActiveAll(false);
                }
            });
            //datatable.setActiveAll(true);
        } );
    }

    var handleDatatableEdit = function(kt_table){
        //var table = $('#'+kt_table).KTDatatable();
        $(instance).on( 'click', '.clsEditRecord', function () {
            var id = $(this).attr('id');
            $('#OffCanvasTitle').text("Edit Record");
            $('#btnSaveRecord').attr('data-employee-id',id);
            $('#btnSaveRecord').html("Update");
            //instance.setActive(id);
            var rowData = $(this).closest('tr').data('obj');
            //console.log(rowData);
            $('#formCreateRecord *').filter(':input').each(function(){
                //console.log($(this));
                if($(this).hasClass('clsDateBasic')){
                    $(this).val(et.sqlToDateString(rowData[$(this).attr('id')]));
                }else if($(this).hasClass('clsSelectBasic'))
                {
                    $(this).val(rowData[$(this).attr('id')]).trigger('change');
                }else{
                    $(this).val(rowData[$(this).attr('id')]);
                }
                
            });
            _offcanvasObject.show();
            return false;
            
        } );
    }

    
    return {
        // public functions
        init: function(kt_table,options) {
            dataTable(kt_table,options);
            handleDatatableDelete(kt_table);
            handleDatatableEdit(kt_table);
            
        },
        reload: function(){
            $('#datatableDirectors').KTDatatable().reload();
            $('#datatableShareHolders').KTDatatable().reload();
            $('#datatableEmployees').KTDatatable().reload();
        },
        setActiveAll(flag){
            $('.datatable').KTDatatable().setActiveAll(flag);
        }
    };
}();

KTUtil.ready(function() {
    
    /*instantiate the cards to enable toggle function*/
    var cardCompany = new KTCard('cardCompany');
    var cardDirectors = new KTCard('cardDirectors');
    var cardShareHolders = new KTCard('cardShareHolders');
    var cardEmployees = new KTCard('cardEmployees');

    CreateFormControl.init('kt_create_form');
    
    $('.clsCard').on('click',function(e){
        if ($(e.target).hasClass('clsCard')) {
            $(this).find('a[data-card-tool="toggle"]')[0].click();
        }
       
    });
    $('a[data-card-tool="toggle"').click(function(){
        if($(this).closest('.card').find('.datatable').length)
            $(this).closest('.card').find('.datatable').KTDatatable().reload();
    })
    
    /* Datatables */
    var directorOptions = {
        endpoint: '/employee/paginate',
        params: {"query":"","query[EmployeeIsDirector]": "1"},
        columns: [{
            field: 'EmployeeId',
            title: '#',
            sortable: false,
            width: 30,
            type: 'number',
            selector: true,
            textAlign: 'center',
            visible: false
        }, {
            field: 'EmployeeLastName',
            title: 'Name',
            template: function(row){
                return row.EmployeeFirstName + ' ' + row.EmployeeLastName
            }
        }, {
            field: 'EmployeeNationality',
            title: 'Nationality',
            width: 200,
        }, {
            field: 'EmployeeAddress1',
            title: 'Address',
            template: function(row){
                return row.EmployeeAddress1 + ', ' + row.EmployeeAddress2 + ', ' + row.EmployeeCityName
            }
        }, {
            field: 'EmployeeEmail',
            title: 'Email'
        }, {
            field: 'EmployeeDirectorAppointedDate',
            title: 'Date Appointed',
            template: function(row){
                return et.sqlToString(row.EmployeeDirectorAppointedDate);
            }               
        }, {
            field: 'EmployeeDirectorResignedDate',
            title: 'Date Resigned',
            template: function(row){
                return et.sqlToString(row.EmployeeDirectorResignedDate);
            }               
        }, {
            field: 'Actions',
            title: 'Actions',
            sortable: false,
            width: 125,
            overflow: 'visible',
            autoHide: false,
            template: function(row) {
                return actionButtons(row.EmployeeId);
            },
            visible: false,
        }],
    }
    DatatableControl.init('datatableDirectors',directorOptions);

    var shareHolderOptions = {
        endpoint: '/employee/paginate',
        params: {"query":"","query[EmployeeIsShareHolder]": "1"},
        columns: [{
            field: 'EmployeeId',
            title: '#',
            sortable: false,
            width: 30,
            type: 'number',
            selector: true,
            textAlign: 'center',
            visible: false
        }, {
            field: 'EmployeeLastName',
            title: 'Name',
            template: function(row){
                return row.EmployeeFirstName + ' ' + row.EmployeeLastName
            }
        }, {
            field: 'EmployeeShares',
            title: 'Number of Shares',
            width: 200,
        }, {
            field: 'EmployeeSharePercent',
            title: '% Shareholding',
        }, {
            field: 'EmployeeIsDirector',
            title: 'Also Director',
            template: function(row){
                return row.EmployeeIsDirector ? '<span class="label label-inline label-success">YES</span>' : '<span class="label label-inline label-warning">NO</span>'
            }
        }, {
            field: 'EmployeeSharesAllocatedDate',
            title: 'Shares Allocated',
            template: function(row){
                return et.sqlToString(row.EmployeeSharesAllocatedDate);
            }               
        }, {
            field: 'EmployeeSharesRemovedDate',
            title: 'Shares Removed',
            template: function(row){
                return et.sqlToString(row.EmployeeSharesAllocatedDate);
            }               
        }, {
            field: 'Actions',
            title: 'Actions',
            sortable: false,
            width: 125,
            overflow: 'visible',
            autoHide: false,
            template: function(row) {
                return actionButtons(row.EmployeeId);
            },
            visible: false,
        }]
    }
    DatatableControl.init('datatableShareHolders',shareHolderOptions);

    var employeeOptions = {
        endpoint: '/employee/paginate',
        params: {"query":"","query[EmployeeIsEmployee]": "1", "pagination":""},
        columns: [{
            field: 'EmployeeId',
            title: '#',
            sortable: false,
            width: 30,
            type: 'number',
            selector: true,
            textAlign: 'center',
            visible: false
        }, {
            field: 'EmployeeLastName',
            title: 'Name',
            template: function(row){
                return row.EmployeeFirstName + ' ' + row.EmployeeLastName
            }
        }, {
            field: 'EmployeeIsDirector',
            title: 'Proprietary Director',
            width: 200,
            template: function(row){
                return row.EmployeeIsDirector ? '<span class="label label-inline label-success">YES</span>' : '<span class="label label-inline label-warning">NO</span>'
            }
        }, {
            field: 'EmployeePPS',
            title: 'PPS Number',
        }, {
            field: 'EmployeeStartDate',
            title: 'Start Date',
            template: function(row){
                return et.sqlToString(row.EmployeeStartDate);
            } 
        }, {
            field: 'EmployeeFinishDate',
            title: 'Finish Date',
            template: function(row){
                return et.sqlToString(row.EmployeeFinishDate);
            } 
        }, {
            field: 'Actions',
            title: 'Actions',
            sortable: false,
            width: 125,
            overflow: 'visible',
            autoHide: false,
            template: function(row) {
                return actionButtons(row.EmployeeId);
            },
            visible: false,
        }]
    }
    DatatableControl.init('datatableEmployees',employeeOptions);

    
    //console.log(card);
    //card.toggle();
});



