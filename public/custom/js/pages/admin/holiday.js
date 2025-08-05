var DatatableControl = function() {
  
  
    //var datatable;
    var dataTable = function(kt_table) {
    	
                
         datatable = $('#' + kt_table).KTDatatable({
         	

          
            data: {
                type: 'remote',
                source: {
                    read: {
                        url: HOST_URL + '/admin/holiday/paginate',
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
          
            // columns definition
            columns: [{
                field: 'Holiday',
                title: 'Date',
                width: 200,
                 textAlign: 'center',
            }, {
                field: 'Description',
                title: 'Description',
                width: 200,
            }],  
           
            // }, {
            //     field: 'Actions',
            //     title: 'Actions',
            //     sortable: false,
            //     width: 125,
            //     overflow: 'visible',
            //     autoHide: false,
            //     template: function(row) {
            //         return actionButtons(row.CompanyId);
                    
            //     },
            

         });
          $(datatable).on('datatable-on-layout-updated',function(event,args){
            datatable = $('#' + args.table).KTDatatable();
            //console.log(datatable.getTotalRows());
            $('body').find('.clsLabelCount').text(datatable.getTotalRows());
        });
        };
        return {
        // public functions
        init: function(kt_table) {
            dataTable(kt_table);
            
        },
    };

    }();

KTUtil.ready(function() {
	
    DatatableControl.init('holiday_datatable');

    
});