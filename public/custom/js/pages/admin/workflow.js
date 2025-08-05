"use strict";
var actionButtons = function(id){
    return '\
    <a href="'+HOST_URL + '/admin/workflow/'+btoa(id)+'" class="btn btn-sm  btn-icon btn-circle btn-light-primary clsEditRecord mr-3" title="Edit">\
    <i class="flaticon-edit-1"></i>\
    </a>';
}

var checkBoxButtons = function(rowData){
        var buttons = '<input type="checkbox" class="check btn"  name="itaxID" id="itaxID'+rowData.Id+'" value="'+rowData.Id+'">';
        return buttons;
    }

var datatable;
var dataTable = function(kt_table, options) {
    if(datatable){
        datatable.destroy();
    }        
    datatable = $('#' + kt_table).KTDatatable({
        // datasource definition
        data: {
            type: 'remote',
            source: {
                read: {
                    url: HOST_URL + '/admin/workflow/paginate',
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
            saveState : false
        },

        // column sorting
        sortable: true,

        pagination: true,


        search: {
            input: $('#' + kt_table + '_search'),
            key: 'generalSearch'
        },
        rowId: 'Id',
        // columns definition
        columns:  options.columns,
        rows: {
            autoHide: false
        },
        // layout definition
        layout: {
            scroll: true,
            height: 500,
            // footer: false,
        },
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
        
    });//portfolio manager payroll bookkeeping
     $('#kt_datatable_manager').on('change', function() {
        datatable.search($(this).val().toLowerCase(), 'PlcSeniorManagerId_FK'); 
    });

    $('#kt_datatable_Accountmanager').on('change', function() {
        datatable.search($(this).val().toLowerCase(), 'PlcJuniorManagerId_FK'); 
    });
     
    $('#kt_datatable_company').on('change', function() {
        datatable.search($(this).val().toLowerCase(), 'BookKeepingCompanyId_FK');
    });

    $('#CheckUrgent').on('change', function() {
        if($(this).is(':checked')){
            datatable.search(1, 'MarkAsUrgent');
        }else{
            datatable.search(1, 'MarkAsUrgent');
        }
    });

    $('#kt_datatable_status').on('change', function() {
        //console.log($(this).val());
        var statuses = $(this).val().join('||');
        if(statuses == '') statuses = 'Submitted';
        datatable.search(statuses, 'BookKeepingStatus');
    });
    $('#kt_datatable_status').val('Submitted').trigger('change');
    
    $('#kt_datatable_status_clear').click(function(){
        $('#kt_datatable_status').val(null).trigger('change');
    })
     $('#kt_datatable_period_Year').on('change', function() {
        var year = $(this).val();
        datatable.search(year, ['BookKeepingYear']);  
    });

    
};

$(document).on('click', '#checkboxSelectALL', function() {
    if($(this).is(':checked')){
        $(".check").prop('checked', true);
    }else{
        $(".check").prop('checked', false);
    }  
});
$(document).on('click', '.check,#checkboxSelectALL', function() {
    //checkboxmanagement();
    checkall();
});

function checkall(){
  var i = 1;
  $(".check").each(function() {
    if($(this).is(':checked')){
        
    }else{
      i = 0;
    }
  });

  if(i == 0) {
      $(".checkboxSelectALL").prop('checked', false);
       // $('#checkboxSelectALL').closest("span").removeClass("checked");
  }else{
    //alert('no')
       // $('#checkboxSelectALL').closest("span").addClass("checked");
    $(".checkboxSelectALL").prop('checked', true);
  }
}    

KTUtil.ready(function() {});
    var mainColumns = [{
                field: 'Id',
                title: '#',
                sortable: false,
                width: 30,
                type: 'number',
                selector: true,
                textAlign: 'center',
                visible: false
            },
            {
                field: '',
                title: '<input type="checkbox" name="checkboxSelectALL" class="checkboxSelectALL" id="checkboxSelectALL">',
                width: 15,
                autoHide:false,
                sortable:false,
                textAlign: 'center',
                template: function(row) {    
                    return checkBoxButtons(row);
                }
            },
            {
                field: 'ReturnUserFirstName',
                title: 'Name',
                 template: function(row) {
                    
                    return row.ReturnUserFirstName+ ' ' + row.ReturnUserLastName;
                }
            }, 
            // {
            //     field: 'ReturnUserLastName',
            //     title: 'Last Name',
            //     width: 100,
            //     // template: function(row) {
                    
            //     //     return monthNames[row.BookKeepingMonth] + ' ' + row.BookKeepingYear;
            //     // }
            // },
            {
                field: 'ReturnUserEmail',
                title: 'Email',
                width: 200,
                overflow: 'visible',
                autoHide: false,
                template: function(row) {
                    if(row.ReturnClientSource == 'PSC'){
                        if(row.PLCEmail){
                            return row.PlcPPS;
                        }else{
                            return row.CompanyEmail;
                        }
                        
                    }else if(row.ReturnClientSource == 'UMBRELLA'){
                        return row.ContractorEmail;
                    }else if(row.ReturnClientSource == 'PRACTICE'){
                        return row.PracticeEmail;
                    }else{
                        return row.ReturnUserEmail;
                    }
                }
            },
            {
                field: 'ReturnUserPps',
                title: 'PPS',
                overflow: 'visible',
                autoHide: false,
                template: function(row) {
                    if(row.ReturnClientSource == 'PSC'){
                        return row.PlcPPS;
                    }else if(row.ReturnClientSource == 'UMBRELLA'){
                        return row.ContractorPPS;
                    }else if(row.ReturnClientSource == 'PRACTICE'){
                        return row.PracticePPS;
                    }else{
                        return row.ReturnUserPps;
                    }
                }
            },
            {
                field: 'ReturnClientSource',
                title: 'Client Source',
                width: 100,
                overflow: 'visible',
                autoHide: false,
            },
            {
                field: 'ReturnStatus',
                title: 'status',
                width: 100,
                overflow: 'visible',
                autoHide: false,
            },
            {
                field: 'Assignee',
                title: 'Assignee',
                overflow: 'visible',
                autoHide: false,
                width: 100,
                template: function(row) {
                    return (row.Assignee)?row.AssigneeName:'-';
                    
                },
            },
            {
                field: 'ReturnType',
                title: 'Return Type',
                width: 100,
                overflow: 'visible',
                autoHide: false,
                template: function(row) {
                    return (row.ReturnType)?row.ReturnType:'-';
                    
                },
            },
            {
                field: 'CompanyName',
                title: 'Company Name',
                width: 100,
                overflow: 'visible',
                autoHide: false,
            },
            {
                field: 'ChecklistReceivedAt',
                title: 'Checklist Received',
                width: 100,
                overflow: 'visible',
                autoHide: false,
                template: function(row) {
                    return (row.ChecklistReceivedAt)?row.ChecklistReceivedAt:'-';
                    
                },
            },
            {
                field: 'Actions',
                title: 'Actions',
                sortable: false,
                width: 125,
                overflow: 'visible',
                autoHide: false,
                template: function(row) {
                    return actionButtons(row.Id);
                    
                },
            }];
    //var params= {"query":"","query[BookKeepingStatus]": "pending||in-progress||submitted"};
    var mainOptions = {
        columns : mainColumns
    }
    var PSCmainColumns = [{
                field: 'Id',
                title: '#',
                sortable: false,
                width: 30,
                type: 'number',
                selector: true,
                textAlign: 'center',
                visible: false
            },
            {
                field: '',
                title: '<input type="checkbox" name="checkboxSelectALL" class="checkboxSelectALL" id="checkboxSelectALL">',
                width: 15,
                autoHide:false,
                sortable:false,
                textAlign: 'center',
                template: function(row) {    
                    return checkBoxButtons(row);
                }
            },
            {
                field: 'ReturnUserFirstName',
                title: 'Name',
                 template: function(row) {
                    
                    return row.ReturnUserFirstName+ ' ' + row.ReturnUserLastName;
                }
            }, 
            {
                field: 'ReturnUserEmail',
                title: 'Email',
                width: 200,
                overflow: 'visible',
                autoHide: false,
                template: function(row) {
                    if(row.ReturnClientSource == 'PSC'){
                        if(row.PLCEmail){
                            return row.PLCEmail;
                        }else{
                            return row.CompanyEmail;
                        }
                        
                    }else if(row.ReturnClientSource == 'UMBRELLA'){
                        return row.ContractorEmail;
                    }else if(row.ReturnClientSource == 'PRACTICE'){
                        return row.PracticeEmail;
                    }else{
                        return row.ReturnUserEmail;
                    }
                }
            },
            {
                field: 'ReturnUserPps',
                title: 'PPS',
                overflow: 'visible',
                autoHide: false,
                template: function(row) {
                    if(row.ReturnClientSource == 'PSC'){
                        return row.PlcPPS;
                    }else if(row.ReturnClientSource == 'UMBRELLA'){
                        return row.ContractorPPS;
                    }else if(row.ReturnClientSource == 'PRACTICE'){
                        return row.PracticePPS;
                    }else{
                        return row.ReturnUserPps;
                    }
                }
            },
            {
                field: 'ReturnClientSource',
                title: 'Client Source',
                width: 80,
                overflow: 'visible',
                autoHide: false,
            },
            {
                field: 'ReturnStatus',
                title: 'status',
                width: 100,
                overflow: 'visible',
                autoHide: false,
            },
            {
                field: 'Assignee',
                title: 'Assignee',
                overflow: 'visible',
                autoHide: false,
                width: 80,
                template: function(row) {
                    return (row.Assignee)?row.AssigneeName:'-';
                    
                },
            },
            {
                field: 'ReturnType',
                title: 'Return Type',
                width: 80,
                overflow: 'visible',
                autoHide: false,
                template: function(row) {
                    return (row.ReturnType)?row.ReturnType:'-';
                    
                },
            },
            {
                field: 'ChecklistReceivedAt',
                title: 'Checklist Received',
                width: 100,
                overflow: 'visible',
                autoHide: false,
                template: function(row) {
                    return (row.ChecklistReceivedAt)?row.ChecklistReceivedAt:'-';
                    
                },
            },
            {
                field: 'CompanyName',
                title: 'Company Name',
                width: 100,
                overflow: 'visible',
                autoHide: false,
            },
            {
                field: 'EmployeeSharePercent',
                title: '% of Share Holding',
                width: 100,
                overflow: 'visible',
                autoHide: false,
            },
            {
                field: 'Actions',
                title: 'Actions',
                sortable: false,
                width: 125,
                overflow: 'visible',
                autoHide: false,
                template: function(row) {
                    return actionButtons(row.Id);
                    
                },
            }];    
    var PscmainOptions = {
        columns : PSCmainColumns
    }

    $('#reminderShow').click(function(){
        showpage();
        $('#clearBtnRight').show();
        
    })  

    if(RETURN_CLIENT_SOURCE != '' || RETURN_YEAR != '' || RETURN_STATUS !=''){
        showpage();
    }


    function showpage(excel = ''){
        var type            = $('#Type').val();
        var year            = $('#Year').val();
        var ReturnStatus    = $('#Status').val();
        var ReturnType      = $('#ReturnType').val();
        var Assignee        = $('#Assignee').val();
        var MarkAsUrgent    = 0;

        if($('#CheckUrgent').is(':checked')){
           MarkAsUrgent     = 1;
        }
        
        
        if(type == ''){
            toasterError('Please Select Type!');
        }else if(year == ''){
            toasterError('Please Select Year!');
        }else{
            $('.searchBox').show();
            if(excel == 1){
                var dataJson    =   {'ReturnClientSource' : type,'ReturnYear' : year,'ReturnStatus' : ReturnStatus,'ReturnType' : ReturnType,'Assignee' : Assignee,'MarkAsUrgent' : MarkAsUrgent,'file' : 'excel'};
                AjaxHandler('admin/workflow/paginate', 'POST', 'json', dataJson, function(data,status,param){
                    if(data.status == 0){
                        toasterError('No Data Found for this report');
                    }else{
                        let a           =   document.createElement("a");
                        a.href          =   "data:application/octet-stream;base64,"+data.data;
                        a.download      =   data.fileName;
                        a.click();
                    }
                }); 
            }else{
                if(type == 'PSC'){
                    PscmainOptions.params =   {'ReturnClientSource' : type,'ReturnYear' : year,'ReturnStatus' : ReturnStatus,'ReturnType' : ReturnType,'Assignee' : Assignee,'MarkAsUrgent' : MarkAsUrgent,'file' : ''};
                    dataTable('kt_datatable',PscmainOptions);
                }else{
                    mainOptions.params =   {'ReturnClientSource' : type,'ReturnYear' : year,'ReturnStatus' : ReturnStatus,'ReturnType' : ReturnType,'Assignee' : Assignee,'MarkAsUrgent' : MarkAsUrgent,'file' : ''};
                    dataTable('kt_datatable',mainOptions);
                }
            }
        }
    }  

    


var clearSessionFilter = function() {
        
    AjaxHandler('admin/workflow/clearFilter', 'POST', 'json', {}, function(data,status,params){                        
        if(data.status == 1){
            //toasterSuccess(data.message);
            window.location.href = 'workflow'; 
        }else{
            toasterError(data.message);
        }

    });
}

var assign = function() {

    var itaxID      =   [];
    var itaxIDval   =   '';
    $("input[name^='itaxID']:checked").each(function (idx, ele) {  
        itaxIDval  = $(ele).val();
        itaxID.push(itaxIDval);
    });

    if(itaxID.length == 0 ){
        toasterError("Please Select atleast one record and try again!."); 
        return;
    }else{
        itaxID   =   itaxID.join('^***^');
        $('#itaxID').val(itaxID);
        $('#AssignModal').modal({backdrop: 'static', keyboard: false});
    }
}

function assignConfirm() {

    var assignee    =   $('#AssigneePop').val();
    // console.log(_ASSIGNEE_);
    // console.log(assignee);
    $.each(_ASSIGNEE_, function( index, value ) {
        if(index == assignee){
            var itaxID = $('#itaxID').val();
            var title = "Assign selected returns to "+ value+"?";
            toasterConfirm(function(data){
                AjaxHandler('admin/workflow/assign', 'POST', 'json', {id:index,itaxID:itaxID}, function(data,status,params){                        
                    if(data.status == 1){
                        showpage();
                        toasterSuccess(data.message);
                        //window.location.href = 'workflow'; 
                    }else{
                        toasterError(data.message);
                    }

                });
            },title,'Please Confirm');
            //alert("Assign selected returns to"+ value );

            //return;
        }
    });
    
    $('#AssignModal').modal('hide');
   
}



function showExcel(){
        var type    = $('#Type').val();
        var year    = $('#Year').val();
        var ReturnStatus    = $('#Status').val();
        $('.searchBox').show();
        if(type == ''){
            toasterError('Please Select Type!');
        }else if(year == ''){
            toasterError('Please Select Year!');
        }else{
            
                var dataJson    =   {'ReturnClientSource' : type,'ReturnYear' : year,'ReturnStatus' : ReturnStatus,'file' : 'excel'};
                AjaxHandler('admin/workflow/paginate', 'POST', 'json', dataJson, function(data,status,param){
                    if(data.status == 0){
                        toasterError('No Data Found for this report');
                    }else{
                        let a           =   document.createElement("a");
                        a.href          =   "data:application/octet-stream;base64,"+data.data;
                        a.download      =   data.fileName;
                        a.click();
                    }
                }); 
            
        }
    } 



