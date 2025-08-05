"use strict";
// Class definition
var _offcanvasObject;
var CreateFormControl = function() {
    // Private properties
    var _element;  
    var form =  $("#formPayroll");
    // Private functions
    var _init = function() {
        /*form.validate({
            rules: {
                PayrunDate: {
                    required: true,
                },
            },
            messages: {
                PayrunDate: "Please select Payroll Date",
            }
        });*/
        
        $('#btnSavePayroll').click(function(){
            if(form.valid()){
                toasterConfirm(function(data){
                    if(data.isConfirmed){
                        var dataJson = getFormData(form);
                        AjaxHandler('payroll', 'POST', 'json', dataJson, createPayrollItem);
                    }
                },'','','Submit');
            }
            // if(form.valid()){
            //     var dataJson = getFormData(form);
            //     AjaxHandler('payroll', 'POST', 'json', dataJson, createPayrollItem);	
            // }
        });

        $('#btnNilPayroll').click(function(){
            var dataJson = getFormData(form);
            AjaxHandler('payrun/nilpayroll', 'POST', 'json', dataJson, createNilPayrun);
        });
        
    }
    var createPayrollItem = function(data, status, param){
        form[0].reset();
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
            window.location.href='/payrun';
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
            console.log('checked');
            //$(this).closest('tr').find('input:text').val('').prop("readonly", true).attr("placeholder","nil");
            //$(this).closest('table').find('input').hide();
            $('.chkPay').prop('checked',true).trigger('change');
        }else{
            $('.chkPay').prop('checked',false).trigger('change');
        }
    });
});



