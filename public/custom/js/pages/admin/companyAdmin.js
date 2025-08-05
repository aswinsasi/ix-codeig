"use strict";
var actionButtons = function(id,PlcCompanyId,CapissoCompanyId){
    return '\
    <a href="'+HOST_URL + '/admin/company/'+PlcCompanyId+'" class="btn btn-sm  btn-icon btn-circle btn-light-primary clsEditRecord mr-3" title="Edit">\
    <i class="flaticon-edit-1"></i>\
    </a>\
    \<a id="'+PlcCompanyId+'" href="javascript:;" class="btn btn-sm  btn-icon btn-circle btn-light-danger clsDeleteRecord" title="Delete">\
    <i class="flaticon2-cancel "></i>\
    </a>\
    \<a href="'+HOST_URL + '/goto/'+PlcCompanyId+'/'+CapissoCompanyId+'" target="_blank" class="btn btn-sm  btn-icon btn-circle btn-light-warning clsGoTo" title="Go to Portal">\
    <i class="flaticon-paper-plane "></i>\
    </a>\
    ';
}
// Class definition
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
                        url: HOST_URL + '/admin/company/paginate',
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
            rowId: 'CompanyId',
            // columns definition
            columns: [{
                field: 'CompanyId',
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
                    return row.PlcCompanyId;
                },
            }, {
                field: 'CompanyName',
                title: 'Company Name',
                width: 150,
            }, {
                field: 'CompanyContactEmail',
                title: 'Contact Email',
                width: 100,
            }, {
                field: 'CompanyEmail',
                title: 'Company Email',
                width: 150,
            }, {
                field: 'SeniorManager',
                title: 'Portfolio Manager',
                width: 100, 
            }, {
                field: 'JuniorManager',
                title: 'Account Manager',
                width: 100,
                 
            },{
                field: 'CompanyTelephone',
                title: 'Telephone'               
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
                    return actionButtons(row.CompanyId,row.PlcCompanyId,row.CapissoCompanyId);
                    
                },
            }],

        });
        $(datatable).on('datatable-on-layout-updated',function(event,args){
            datatable = $('#' + args.table).KTDatatable();
            //console.log(datatable.getTotalRows());
            $('body').find('.clsLabelCount').text(datatable.getTotalRows());
        });

		$('#kt_datatable_search_type').on('change', function() {
            datatable.search($(this).val().toLowerCase(), 'Type');
        });

        $('#kt_datatable_manager').on('change', function() {
            datatable.search($(this).val().toLowerCase(), 'PlcSeniorManagerId_FK'); 
        });

        $('#kt_datatable_Accountmanager').on('change', function() {
            datatable.search($(this).val().toLowerCase(), 'PlcJuniorManagerId_FK'); 
        });


        //$('#kt_datatable_search_owner, #kt_datatable_search_type').selectpicker();

        $(datatable).on('click', 'td', function(e) {
            //var rowData = $(this).data('obj');
            if (!$(this).find('.btn').length) { 
                $(this).closest('tr').find('.clsEditRecord')[0].click();
            }
            
        });
    };

    var checkRole = function(){
        if($.inArray('PLC_ADMIN',userRoles) !== -1){
            return true;
        }
        toasterError('Access Denied!. You dont have permission to perform this action.'); 
        return false;
    }

    var handleDatatableDelete = function(kt_table){
        //var table = $('#'+kt_table).KTDatatable();
        $(datatable).on( 'click', '.clsDeleteRecord', function () {
            if(!checkRole()){
                return;
            }
            var id = $(this).attr('id');
            $(this).blur();
            datatable.setActive(id);
            toasterConfirm(function(data){
                if(data.isConfirmed){
                    AjaxHandler('admin/company/'+id, 'DELETE', 'json', {}, function(data,status,params){
                        datatable.rows('.datatable-row-active').remove();
                        datatable.setActiveAll(false);
                        toasterSuccess(data.message);
                        DatatableControl.reload();
                    });
                }else{
                    datatable.setActiveAll(false);
                    
                }
            });
            //datatable.setActiveAll(true);         
        } );
    }

    var createCompany = function(){

        $('#btnCompanyCreate').on('click', function() {    
            window.location.href = 'company/new';                       
        });

    }
    
    return {
        // public functions
        init: function(kt_table,loggedUserId) {
            dataTable(kt_table,loggedUserId);
            handleDatatableDelete(kt_table);
            createCompany();
        },
    };
}();

KTUtil.ready(function() {
    // Init Quick Actions Offcanvas Panel
   
    DatatableControl.init('kt_datatable',loggedUserId);

    //var card = new KTCard('kt_card_3');
    //console.log(card);
    //card.toggle();
});



