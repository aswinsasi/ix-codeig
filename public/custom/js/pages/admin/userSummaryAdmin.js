"use strict";
var actionButtons = function(id){
    return '\
    <a href="'+HOST_URL + '/admin/user/'+id+'" class="btn btn-sm  btn-icon btn-circle btn-light-primary clsEditRecord mr-3" title="Edit">\
    <i class="flaticon-edit-1"></i>\
    </a>\
    \<a id="'+id+'" href="javascript:;" class="btn btn-sm  btn-icon btn-circle btn-light-danger clsDeleteRecord" title="Delete">\
    <i class="flaticon2-cancel "></i>\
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
                        url: HOST_URL + '/admin/user/paginate',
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
            rowId: 'UserId',
            // columns definition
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
                field: 'CompanyName',
                title: 'Company'
            }, {
                field: 'Active',
                title: 'Status',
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

        $('#kt_datatable_company').on('change', function() {
            datatable.search($(this).val().toLowerCase(), 'UserCompanyId_FK');
        });
        //$('#kt_datatable_search_owner, #kt_datatable_search_type').selectpicker();

        $(datatable).on('click', 'td', function(e) {
            //var rowData = $(this).data('obj');
            if (!$(this).find('.btn').length) { 
                $(this).closest('tr').find('.clsEditRecord')[0].click();
            }
            
        });
    };

    var handleDatatableDelete = function(kt_table){
        //var table = $('#'+kt_table).KTDatatable();
        $(datatable).on( 'click', '.clsDeleteRecord', function () {
            var id = $(this).attr('id');
            $(this).blur();
            datatable.setActive(id);
            toasterConfirm(function(data){
                if(data.isConfirmed){
                    AjaxHandler('/admin/user/'+id, 'DELETE', 'json', {}, function(data,status,params){
                        datatable.rows('.datatable-row-active').remove();
                        datatable.setActiveAll(false);
                        toasterSuccess(data.message);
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
   
    DatatableControl.init('kt_datatable',loggedUserId);

    //var card = new KTCard('kt_card_3');
    //console.log(card);
    //card.toggle();
});



