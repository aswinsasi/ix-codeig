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
var _offcanvasUserObject;
var _userFormValidation;
var datatable = $('#kt_datatable');
var form =  $("#formCreateRecord");

var formcompany =  $("#frmcompany");
 $('#btnsavecompany').on('click', function() {  
            //alert('hi');          
            if(formcompany.valid()){

                var $email= $('#Email').val();
                
                if(!isEmail($email))
                {
                   $('#Emailvalid').text('Please enter a valid email address.');

                }else{
                    $("#Emailvalid").css("display", "none");

                    var dataJson = getFormData(formcompany);
                    $('#frmcompany *').filter(':input.clsDateBasic').each(function(){
                        dataJson[$(this).attr('id')] = et.dateStringToSql($(this).val());                    
                    });
                    if(_ID_)
                        AjaxHandler('admin/practice/'+_ID_, 'PATCH', 'json', dataJson, savePractice);
                    else
                        AjaxHandler('admin/practice', 'POST', 'json', dataJson, savePractice);
                }
            }
        });

        formcompany.validate({
            rules: {
                FirstName: {
                    required: true,
                },
                LastName: {
                    required: true,
                },
                Email: {
                    required: true,
                },
                Phone: {
                    required: true, 
                },
            },
            messages: {
                FirstName: "Please enter First Name",
                LastName :"Please enter Last Name",
                Email:"Please enter email address",
                Phone:"Please enter Phone Number",
            }
        });
        function isEmail(email) {
              var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
              return regex.test(email);
        }
        var savePractice = function(data, status, param){
            //formcompany.reset();
            
                if(data.status == 1){
                    toasterSuccess(data.message);   
                    window.location.href= '/admin/practice/'+_ID_;
                }else if(data.status == 0)
                {
                    $('#Email').val('');
                    toasterError('Email is already in use!');
                }
                else{
                    toasterError(data.message); 
                }            
        };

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

        

       

          

        


        $('#btnSaveRecord').on('click', function() {
            if(form.valid()){
                var employeeType    =   $(this).attr('data-employee-type');
                var employeeId      =   $(this).attr('data-employee-id');
                var dataJson        =   getFormData(form);
                
                $('#formCreateRecord *').filter(':input.clsDateBasic').each(function(){
                    //dataJson[$(this).attr('id')] = et.dpToSql('#'+$(this).attr('id'));
                    dataJson[$(this).attr('id')] = et.dateStringToSql($(this).val());
                });
                var endpoint    =   "admin/employee";
                var method      =   "POST";
                if(employeeId){
                    endpoint    =   "admin/employee/"+employeeId;
                    method      =   "PATCH"
                }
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
            if(data.status == '0'){
                toasterError('There is a recurring payroll in place. Please remove it and try again!');
            }
            else{
                toasterSuccess('Created Successfully');             
            }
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

var CreateUserFormControl = function() {
    // Private properties
    var _element;  
    
    // Private functions
    var _init = function() {
        var header = KTUtil.find(_element, '.offcanvas-header');
        var content = KTUtil.find(_element, '.offcanvas-content');

        _offcanvasUserObject = new KTOffcanvas(_element, {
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

        _userFormValidation = FormValidation.formValidation(
            document.getElementById('kt_create_user_form'),
            {
                fields: {
                    UserFirstName: {
                        validators: {
                            notEmpty: {
                                message: 'Firstname is required'
                            }
                        }
                    },
                    UserLastName: {
                        validators: {
                            notEmpty: {
                                message: 'Lastname is required'
                            }
                        }
                    },
                    UserEmail: {
                        validators: {
                            notEmpty: {
                                message: 'Email is required'
                            },
                            emailAddress: {
                                message: 'The value is not a valid email address'
                            }
                        }
                    },
            
                },
            
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(),
                    // Bootstrap Framework Integration
                    bootstrap: new FormValidation.plugins.Bootstrap(),
                    // Validate fields when clicking the Submit button
                   // submitButton: new FormValidation.plugins.SubmitButton(),
                    // Submit the form when all fields are valid
                   // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                }
            }
        );
        $('#btnOpenUserForm').click(function(){           
            _userFormValidation.resetForm(true);
            $('#btnSaveUserRecord').attr('data-id','');
            $('#btnSaveUserRecord').html("Add");
            $('#formUserTitle').html("Add User");

            _offcanvasUserObject.show();
            return false; //prevent the page from scrolling up
        });

        $('.clsBtnCloseUserForm').click(function(){
            _offcanvasUserObject.hide();
            return false;
        });

        $('#btnSaveUserRecord').on('click', function() {
            _userFormValidation.validate().then(function(status) {
                if(status=='Valid'){
                    var id = $('#btnSaveUserRecord').attr('data-id');
                    var dataJson = getFormData($('#formCreateUser'));
                    $('#formCreateRecord *').filter(':input.clsDateBasic').each(function(){
                        dataJson[$(this).attr('id')] = et.dateStringToSql($(this).val());
                    });
                    dataJson['UserCompanyId_FK'] = _ID_;
                    var endpoint = "admin/user";
                    var method = "POST";
                    if(id){
                        endpoint = "admin/user/"+id;
                        method = "PATCH"
                    }
                    
                    AjaxHandler(endpoint, method, 'json', dataJson, handleSaveUser,{method: method});
                }
                
            })
            
            
        });

    }
    var handleSaveUser = function(data, status, param){
         if(data.status == 0)
        {
            toasterError('User already existing with same Email Id');    
        }   
        else{
        _userFormValidation.resetForm();
        _offcanvasUserObject.hide();	
        if(param.method == "POST"){
            toasterSuccess('Created Successfully');				
        }else{
            toasterSuccess('Updated Successfully');				
        }
        }        
        UserDatatableControl.reload();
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
                    AjaxHandler('admin/employee/'+id, 'DELETE', 'json', {}, function(data,status,params){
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

    /*var seniorManagerOnChange =  function(){

        $('#PlcSeniorManager').on('change', function() {
            getJuniorManager();
        });
    }*/   
    var companyyearendselect = function(){
     
        $('#CompanyYearEndMonth').on('change',function(){                  
            monthDate();
        });
    }

    return {
        // public functions
        init: function(kt_table,options) {
            dataTable(kt_table,options);
            handleDatatableDelete(kt_table);
            handleDatatableEdit(kt_table);
            //seniorManagerOnChange();
            companyyearendselect();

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

function getJuniorManager(){

    var id = $('#PlcSeniorManager').val();
    if(id){        
        AjaxHandler('admin/company/portfoliomanager/'+id, 'GET', 'json',{}, function(data,status,params){
                    $('#PlcJuniorManager').html(data.managers);                    
               });
    }
}

function monthDate(){

    var month       = $('#CompanyYearEndMonth').val();
    var year        = new Date().getFullYear();
    var daysInMonth = new Date(year, month, 0).getDate();
    var select      = '<option>--Select Day--</option>';
     
    for (var i=1;i<=daysInMonth;i++){
        
        if(_YEAR_END_DAY_ == i){
            var selected = 'selected';
        }else{
            var selected    = '';
        }
        
        select += '<option val=' + i + ' '+selected+'>' + i + '</option>';
    }
    $('#CompanyYearEndDay').html(select);
}

var UserDatatableControl = function() {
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
            rowId: 'UserId',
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
                    AjaxHandler('admin/user/'+id, 'DELETE', 'json', {}, function(data,status,params){
                        instance.rows('.datatable-row-active').remove();
                        instance.setActiveAll(false);
                        toasterSuccess(data.message);
                        UserDatatableControl.reload();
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
            _userFormValidation.resetForm(true);

            var id = $(this).attr('id');
            $('#formUserTitle').html("Edit User");
            $('#btnSaveUserRecord').attr('data-id',id);
            $('#btnSaveUserRecord').html("Update");
            //instance.setActive(id);
            var rowData = $(this).closest('tr').data('obj');
            //console.log(rowData);
            $('#formCreateUser *').filter(':input').each(function(){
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
            _offcanvasUserObject.show();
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
            $('#datatableUsers').KTDatatable().reload();
            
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
    var cardUsers = new KTCard('cardUsers');
    CreateFormControl.init('kt_create_form');
    CreateUserFormControl.init('kt_create_user_form');
    //getJuniorManager();
    monthDate();
    /* Datatables */
    var directorOptions = {
        endpoint: '/admin/employee/paginate',
        params: {"query":"","query[EmployeeIsDirector]": "1","query[EmployeeCompanyId_FK]": _ID_},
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
        }],
    }
    DatatableControl.init('datatableDirectors',directorOptions);

    var shareHolderOptions = {
        endpoint: '/admin/employee/paginate',
        params: {"query":"","query[EmployeeIsShareHolder]": "1","query[EmployeeCompanyId_FK]": _ID_},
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
                return et.sqlToString(row.EmployeeSharesRemovedDate); 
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
        }]
    }
    DatatableControl.init('datatableShareHolders',shareHolderOptions);

    var employeeOptions = {
        endpoint: '/admin/employee/paginate',
        params: {"query":"","query[EmployeeIsEmployee]": "1","query[EmployeeCompanyId_FK]": _ID_},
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
            title: 'Director',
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
        }]
    }
    DatatableControl.init('datatableEmployees',employeeOptions);

    var userOptions = {
        endpoint: '/admin/user/paginate',
        params: {"query":"","query[UserCompanyId_FK]": _ID_},
        columns: [{
            field: 'UserId',
            title: '#',
            sortable: false,
            width: 30,
            type: 'number',
            selector: true,
            textAlign: 'center',
            visible : false,
        },{
            field: 'ID',
            title: 'ID',
            width: 50,
            type: 'number',
            template: function(row) {
                return row.UserId;
            },
        }, {
            field: 'UserFirstName',
            title: 'First Name',
        }, {
            field: 'UserLastName',
            title: 'Last Name',
        }, {
            field: 'UserEmail',
            title: 'User Email'
        }, {
            field: 'Active',
            title: 'Active' ,
            template: function(row){
                var status = row.Active ? 'Active' : 'InActive';
                var color = row.Active ? 'success' : 'warning';
                return '<span class="label label-lg font-weight-bolder label-inline label-'+color+'">'+status+'</span>';
            }               
        }, {
            field: 'CreatedAt',
            title: 'Created',
            template: function(row) {
                var date = new Date(row.CreatedAt);
                return date.toDateString();
            }        
        }, {
            field: 'Actions',
            title: 'Actions',
            sortable: false,
            width: 125,
            overflow: 'visible',
            autoHide: false,
            template: function(row) {
                return actionButtons(row.UserId);
            },
        }]
    }
    UserDatatableControl.init('datatableUsers',userOptions);
});



