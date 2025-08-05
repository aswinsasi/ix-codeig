"use strict";
// Class definition

var _offcanvasObject;
var datatable = $('#kt_datatable');
var form =  $("#formCreateRecord");
var formcompany =  $("#frmcompany");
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

        $('#btnsavecompany').on('click', function() {            
            if(formcompany.valid()){
                var dataJson = getFormData(formcompany);
                $('#frmcompany *').filter(':input.clsDateBasic').each(function(){
                    dataJson[$(this).attr('id')] = et.dateStringToSql($(this).val());                    
                });
                AjaxHandler('admin/company/'+_COMPANYID_, 'PATCH', 'application/json', dataJson, saveCompany);
            }
        });

        $('#btnResetPassword').click(function(){
            $(this).blur();
            
            toasterConfirm(function(data){
                if(data.isConfirmed){
                    var endpoint = "admin/user/resetpassword";
                    var method = "POST";
                    var dataJson = {"UserId" : _USERID_};
                    AjaxHandler(endpoint, method, 'application/json', dataJson, function(response){
                        console.log(response);
                    });
                    
                }
            });
            
        });

        var saveCompany = function(data, status, param){
            //formcompany.reset();
            if(data.status == 1){
                toasterSuccess(data.message);	
                window.location.href= '/admin/company/'+_COMPANYID_;
            }
            else
                toasterError(data.message);		         
        };    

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
                var endpoint = "admin/employee";
                var method = "POST";
                if(employeeId){
                    endpoint = "admin/employee/"+employeeId;
                    method = "PATCH"
                }
                //console.log(dataJson);
                AjaxHandler(endpoint, method, 'application/json', dataJson, handleSave,{employeeType: employeeType, method: method});	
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


KTUtil.ready(function() {
    CreateFormControl.init('kt_create_form');
});



