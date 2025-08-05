"use strict";
// Class definition
 var actionButtons = function(rowData){
    var deleteButton = '\ <a id="'+rowData.BikId+'" href="javascript:;" class="btn btn-sm  btn-icon btn-circle btn-light-danger clsDeleteRecord" title="Delete">\
        <i class="flaticon2-cancel "></i>\
    </a>\    ';
    var editButton = '\
    <a href="'+HOST_URL + '/admin/benefitinkind/'+btoa(rowData.BikId)+'" class="btn btn-sm  btn-icon btn-circle btn-light-primary clsEditRecord mr-3" title="Edit">\
    <i class="flaticon-edit-1"></i>\
    </a>\
    ';
     var buttons    =   editButton;
     buttons        +=  deleteButton;
      return buttons;
 }
var _create_benefitinkind;
var CreateBenefitControl = function() {
    // Private properties
    var _element;  
    // Private functions
    var form =  $("#bikCreateRecord");
    var _init = function() {
        var header = KTUtil.find(_element, '.offcanvas-header');
        var content = KTUtil.find(_element, '.offcanvas-content');

        _create_benefitinkind = new KTOffcanvas(_element, {
            overlay: true,
            baseClass: 'offcanvas',
            placement: 'right',
            closeBy: 'kt_changepassword_form_close',
            toggleBy: ''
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
                BikCompanyId_FK: {
                    required: true,
                },
                benefitkindStatus: {
                    required: true,
                }
            },
            messages: {
                BikCompanyId_FK: "Please select Company",
                benefitkindStatus: "Please select Benefit in Kind Type",
            }
        });

        $('.clsBtnOpenForm').click(function(){
            _create_benefitinkind.show();
        });
        $('.clsBtnCloseForm').click(function(){
            //console.log('closing');
           _create_benefitinkind.hide();
        });
         

$('#btnCreateRecord').click(function(){
    if(form.valid()){
        var company             =   $('#BikCompanyId_FK').val(); 
        var bikStatus           =   $('#benefitkindStatus').val();  
        window.location.href    =   'bikAdd/'+company+'/'+bikStatus; 
    }              
});
}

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
    var dataTable = function(kt_table, options) {
                
        datatable = $('#' + kt_table).KTDatatable({
            // datasource definition
            data: {
                type: 'remote',
                source: {
                    read: {
                        url: HOST_URL + '/admin/benefitinkind/paginate',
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
            $(datatable).closest('div.card').find('.clsLabelCount').text(datatable.getTotalRows());
            var bit = 1;
            $('table > thead  > tr > th.datatable-cell-sorted').each(function(index, tr) { 
              bit = 0;
            });
            if(bit){
                var td = $(datatable.tableHead).find('.'+'datatable-cell[data-field="PayrunPeriod"]').attr('data-sort','desc');
                var sorting = $(td).find('span');
                var icon = $(sorting).find('i');
                if ($(icon).length > 0) {
                    $(icon).removeAttr('class').addClass('ki ki-arrow-down icon-sm');
                } else {
                    $(sorting).append($('<i/>').addClass('ki ki-arrow-down icon-sm'));
                }
                $(td).addClass('datatable-cell-sorted');
            }
        });

        $(datatable).on('click', 'td', function(e) {
            //var rowData = $(this).data('obj');
            if (!$(this).find('.btn').length && !$(this).find('.IsactiveBtn').length) { 
                $(this).closest('tr').find('.clsEditRecord')[0].click();
            }
            
        });
        $(datatable).on('click', '.IsactiveBtn', function(e) {
            var BikId   =   $(this).val();
            var thisBtn =   $(this);
            var text    =   ' ';
            if($(this).is(":checked")){
                var dataJson        =  {'Isactive':1};
                toasterConfirm(function(data){
                    if(data.isConfirmed){
                        AjaxHandler('benefitinkind/'+BikId, 'PATCH', 'json',dataJson, function(){
                        toasterSuccess('Status Updated Successfully');
                        });                    
                    }else{
                        thisBtn.prop('checked', false); 
                    }
                },'Do you want to active this?',text);
               
            }
            else{
                var dataJson        =  {'Isactive':0};
                 toasterConfirm(function(data){
                    if(data.isConfirmed){
                        AjaxHandler('benefitinkind/'+BikId, 'PATCH', 'json',dataJson, function(){
                        toasterSuccess('Status Updated Successfully');
                        });                    
                    }else{
                        thisBtn.prop('checked', true); 
                    }
                },'Do you want to inactive this?',text);
        
            }
            
        });
        $('#kt_datatable_company').on('change', function() {
            datatable.search($(this).val().toLowerCase(), 'BikCompanyId_FK');
        });
        $('#kt_datatable_status').on('change', function() {
            //console.log($(this).val());
            var statuses = $(this).val().join('||');
            if(statuses == '') statuses = 'pending';
            datatable.search(statuses, 'BikStatus');
        });
        $('#kt_datatable_status').val('pending').trigger('change');
        
        $('#kt_datatable_status_clear').click(function(){
            $('#kt_datatable_status').val(null).trigger('change');
        })
        var statusSearch = function(status) {
            if(status == '')status = 'pending';
                datatable.search(status, 'BikStatus');
            }    
        };

    var handleDatatableDelete = function(kt_table){
        //var table = $('#'+kt_table).KTDatatable();
        $(datatable).on( 'click', '.clsDeleteRecord', function () {
            var id = $(this).attr('id');
            datatable.setActive(id);
            toasterConfirm(function(data){
                if(data.isConfirmed){
                    AjaxHandler('admin/benefitinkind/'+id, 'DELETE', 'json', {}, function(data,status,params){                        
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

    CreateBenefitControl.init('create_benefitinKind');

    // Init Quick Actions Offcanvas Panel   
    var mainColumns = [{
        field: 'BikId',
        title: '#',
        sortable: false,
        width: 30,
        type: 'number',
        selector: true,
        textAlign: 'center',
        visible: false
    },{
        field: 'BikType',
        title: 'Benefit In Kind',
        width: 100,
        // sortable: true,
        template: function(row) {                    
            return row.BikType;
        },
        autoHide:false,
    }, {
        field: 'BikvehicleDesc',
        title: 'Description',
        sortable: true,
        width: 100,
        template: function(row){
            return row.BikvehicleDesc;     
    },
          autoHide:false,
    },  
    {
        field: 'CompanyName',
        title: 'Company Name',
        width: 100
    },
    {
        field: 'BikStartDate',
        title: 'Start Date',
        sortable:true,
        width: 100,
        template: function(row) {
            return row.BikStartDate;     
        },
           autoHide:false,
    },{
        field: 'BikEndDate',
        title: 'End Date',
        sortable:true,
        width: 100,
        template: function(row) {
            if(row.BikEndDate == '1969-12-31'){
                return '';
              }else{
                return row.BikEndDate;
              }        
        },
           autoHide:false,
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
           autoHide:false,
    } 
    ];
    //"query":"","query[PayrunStatus]": "pending||in-progress||submitted"
    var mainTableOptions = {
        params : {},
        columns: mainColumns
    };

    
    DatatableControl.init('kt_datatable',mainTableOptions);

    // var processedTableOptions = {
    //     params : {"query":"","query[PayrunStatus]": "processed"},
    //     columns: mainColumns
    // };
    // DatatableControl.init('kt_datatable_processed',processedTableOptions);
});



