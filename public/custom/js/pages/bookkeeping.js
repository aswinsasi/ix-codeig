"use strict";
var actionButtons = function(id){
    return '\
    <a href="'+HOST_URL + '/bookkeeping/'+btoa(id)+'" class="btn btn-sm  btn-icon btn-circle btn-light-primary clsEditRecord mr-3" title="Edit">\
    <i class="flaticon-edit-1"></i>\
    </a>\
    \<a id="'+id+'" href="javascript:;" class="btn btn-sm  btn-icon btn-circle btn-light-danger clsDeleteRecord" title="Delete">\
    <i class="flaticon2-cancel "></i>\
    </a>\
    ';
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
                BookKeepingMonth: {
                    required: true,
                }
            },
            messages: {
                BookKeepingMonth: "Please select Month"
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
                AjaxHandler('bookkeeping', 'POST', 'json', dataJson, createBookKeeping);	
            }
        });
        
        
    }
    var createBookKeeping = function(data, status, param){
        form[0].reset();
        _offcanvasObject.hide();	
        toasterSuccess('Submission Created Successfully');				
        datatable.KTDatatable().reload();
        window.location.href='bookkeeping/'+btoa(data.data.insertID);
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
                        url: HOST_URL + '/bookkeeping/paginate',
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
            rowId: 'BookKeepingId',
            // columns definition
            columns: [{
                field: 'BookKeepingId',
                title: '#',
                sortable: false,
                width: 30,
                type: 'number',
                selector: true,
                textAlign: 'center',
                visible: false
            },{
                field: 'BookKeepingSubmitDate',
                title: 'Date Rec\'d',
                template: function(row) {
                    var date = new Date(row.CreatedAt);
                    return date.toDateString();
                }
            }, {
                field: 'BookKeepingPeriod',
                title: 'Period',
                width: 200,
                template: function(row) {
                    
                    return monthNames[row.BookKeepingMonth] + ' ' + row.BookKeepingYear;
                }
            }, {
                field: 'BookKeepingStatus',
                title: 'Status',
                template: function(row) {
                    return '<span class="label label-lg font-weight-bolder label-inline label-'+_WORK_STATUS_COLOR_[row.BookKeepingStatus.toLowerCase()]+'">'+row.BookKeepingStatus+'</span>';
                }
            }, {
                field: 'Actions',
                title: 'Actions',
                sortable: false,
                width: 125,
                overflow: 'visible',
                autoHide: false,
                template: function(row) {
                    return actionButtons(row.BookKeepingId);
                    
                },
            }],

        });
        $(datatable).on('datatable-on-layout-updated',function(event,args){
            datatable = $('#' + args.table).KTDatatable();
            $('body').find('.clsLabelCount').text(datatable.getTotalRows());
        });

        $(datatable).on('click', 'td', function(e) {
            //var rowData = $(this).data('obj');
            if (!$(this).find('.btn').length) { 
                $(this).closest('tr').find('.clsEditRecord')[0].click();
            }
            
        });
        
		// $('#kt_datatable_search_owner').on('change', function() {
        //     datatable.search($(this).val().toLowerCase(), 'ContactOwnerId_FK');
        // });

        // $('#kt_datatable_search_type').on('change', function() {
        //     datatable.search($(this).val().toLowerCase(), 'Type');
        // });

        //$('#kt_datatable_search_owner, #kt_datatable_search_type').selectpicker();
    };

    var handleDatatableDelete = function(kt_table){
        //var table = $('#'+kt_table).KTDatatable();
        $(datatable).on( 'click', '.clsDeleteRecord', function () {
            var id = $(this).attr('id');
            datatable.setActive(id);
            toasterConfirm(function(data){
                if(data.isConfirmed){
                    AjaxHandler('bookkeeping/'+id, 'DELETE', 'json', {}, function(data,status,params){
                        if(data.status == 1){
                            datatable.rows('.datatable-row-active').remove();
                            datatable.setActiveAll(false);
                            toasterSuccess(data.message);
                        }else{
                            toasterError(data.message);
                            datatable.setActiveAll(false);
                        }
                        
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
        getInstance: function(){
            return datatable;
        }
    };
}();



KTUtil.ready(function() {
    // Init Quick Actions Offcanvas Panel
    CreateFormControl.init('kt_create_form');
    $('#ContactOwner_FK').select2();
    DatatableControl.init('kt_datatable',loggedUserId);

    
    

    
    // $('.clsBtnExportPdf').click(function(){
        
    //    // pdfMake.createPdf(docDefinition).download();

    //     //console.log(DatatableControl.getInstance());
    //     var table = $(this).closest('.card').find('.datatable').KTDatatable();
    //     //var data = table.getSelectedRecords();
    //     console.log(table);
    //     var columns = table.options.columns;
    //     columns.splice(columns.findIndex(item => item.field === "Actions"), 1);
    //     columns.splice(columns.findIndex(item => item.title === "#"), 1);

    //     columns = columns.map(a => a.field);
    //     var data = table.getDataSet();
    //     console.log(columns);
    //     console.log( data);
    //     let body = [];
    //    // body.push(columns);

    //     data.forEach(function(row) { // reg obj doesn't have forEach
    //         let dataRow = [];

    //         columns.forEach(function(column) {
    //             dataRow.push(row[column]);
    //         })

    //         body.push(dataRow);
    //     });
    //     console.log(body);

    //     // var docDefinition = {
    //     //     info: {
    //     //       title: 'awesome Document',
    //     //       author: 'john doe',
    //     //       subject: 'subject of document',
    //     //       keywords: 'keywords for document',
    //     //     },
    //     //     content: [{
    //     //         table: {
    //     //             // headers are automatically repeated if the table spans over multiple pages
    //     //             // you can declare how many rows should be treated as headers
    //     //             headerRows: 1,
    //     //             widths: [ '*', 'auto', 100, '*' ],
          
    //     //             body: body
    //     //         }
    //     //       }]
    //     //   }

    //     pdfMake.createPdf(docDefinition).download();
    // })
    
});