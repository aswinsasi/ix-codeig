"use strict";
// Class definition
var _benefitinkind;
var CreateFormControl = function() {
    // Private properties
    var form =  $("#BIKformRecord");
    // Private functions
    var _init = function() {  

        var status    =    $('#benefitType').val();
        var Company   =    $('#company').val();
        var bikStatus =    $('#bikStatus_create').val();  

        if(status == ''){
            if(bikStatus == 'Vehicle'){
                $('.payrollVehicleBIKDiv').show();                         
                // $('#payrollBIKBtn').show();  
            } 
            if(bikStatus == 'Medical'){
                $('.payrollMedicalBIKDiv').show();                         
                // $('#payrollBIKBtn').show();  
            } 
            if(bikStatus == 'Other'){
                $('.payrollOtherBIKDiv').show();                         
                // $('#payrollBIKBtn').show();  
            }
        }
        if(status == 'Vehicle'){
            $('.BIKSave').text('Update Benefit In kind');
            $('#BikType').val('Vehicle');
            $('.payrollBIKSelectDiv').hide();
            $('.payrollVehicleBIKDiv').show();                         
            // $('#payrollBIKBtn').show(); 
        }     
        if(status == 'Medical'){
            $('.BIKSave').text('Update Benefit In kind');
            $('#BikType').val('Medical');
            $('.payrollBIKSelectDiv').hide();
            $('.payrollMedicalBIKDiv').show();                         
            // $('#payrollBIKBtn').show(); 
        }              
        if(status == 'Other'){
            $('.BIKSave').text('Update Benefit In kind');
            $('#BikType').val('Other');
            $('.payrollBIKSelectDiv').hide();
            $('.payrollOtherBIKDiv').show();                         
            // $('#payrollBIKBtn').show();
        }
      
    // Public methods
     $('.BIKSave').click(function(){
        var dataJson = getFormData(form);
        console.log(dataJson);
        if($('.BIKSave').text() == 'Save Benefit In kind'){
            var type = $('#bikStatus_create').val(); 
            var company   =    $('#company').val();
            dataJson['BikType']         =  type;
            dataJson['BikCompanyId_FK'] =  company;
            if(type == 'Vehicle'){
                if($('#BikvehicleType').val() == '' || $('#BikvehicleDesc').val() == '' || $('#BikvehicleReg').val() == '' || $('#BikvehicleRate').val() == '' || $('#BikvehicleCarbon').val() == '' || $('#BikvehicleKM').val() == '' || $('#BikvehicleEMI').val() == '' || $('#BikStartDate').val() == '' || $('#BikEndDate').val() == ''){
                    toasterError('Please fill all fields');
                    var formValid = 0;
                }
                else{
                    var formValid = 1;
                }
            }
            if(type == 'Medical'){
                if($('#HealthCareProv').val() == '' || $('#GrossPrem').val() == '' || $('#MEC').val() == '' || $('#BikStartDateHealth').val() == '' || $('#BikEndDateHealth').val() == ''){
                    toasterError('Please fill all fields');
                    var formValid = 0;
                }
                else{
                    dataJson['BikvehicleDesc']  =   dataJson['HealthCareProv'];
                    dataJson['BikvehicleRate']  =   dataJson['GrossPrem'];
                    dataJson['BikvehicleEMI']   =   dataJson['MEC'];
                    dataJson['BikStartDate']    =   dataJson['BikStartDateHealth'];
                    dataJson['BikEndDate']      =   dataJson['BikEndDateHealth'];
                    var formValid = 1;
                }
            
            }
            if(type == 'Other'){
                if($('#otherbenefit').val() == ''){
                    toasterError('Please fill all fields');
                    var formValid = 0;
                }else{
                    dataJson['BikvehicleDesc']  =   dataJson['otherbenefit'];
                    var formValid = 1;
                }
            }
            if(formValid == 1){
                var bikId = $('#bikId').val();
                AjaxHandler('/admin/benefitinkind', 'POST', 'json', dataJson, createItem);                            
            }

        }
        else if( $('.BIKSave').text() == 'Update Benefit In kind'){
            if($('#BikType').val() == 'Vehicle'){
                if($('#BikvehicleType').val() == '' || $('#BikvehicleDesc').val() == '' || $('#BikvehicleReg').val() == '' || $('#BikvehicleRate').val() == '' || $('#BikvehicleCarbon').val() == '' || $('#BikvehicleKM').val() == '' || $('#BikvehicleEMI').val() == '' || $('#BikStartDate').val() == '' || $('#BikEndDate').val() == ''){
                    toasterError('Please fill all fields');
                    var formValid = 0;
                }
                else{
                    var formValid = 1;
                }
            }
            if($('#BikType').val() == 'Medical'){
                if($('#HealthCareProv').val() == '' || $('#GrossPrem').val() == '' || $('#MEC').val() == '' || $('#BikStartDateHealth').val() == '' || $('#BikEndDateHealth').val() == ''){
                    toasterError('Please fill all fields');
                    var formValid = 0;
                }
                else{
                    dataJson['BikvehicleDesc']  =   dataJson['HealthCareProv'];
                    dataJson['BikvehicleRate']  =   dataJson['GrossPrem'];
                    dataJson['BikvehicleEMI']   =   dataJson['MEC'];
                    dataJson['BikStartDate']    =   dataJson['BikStartDateHealth'];
                    dataJson['BikEndDate']      =   dataJson['BikEndDateHealth'];
                    var formValid = 1;
                }
            
            }
            if($('#BikType').val() == 'Other'){
                if($('#otherbenefit').val() == ''){
                    toasterError('Please fill all fields');
                    var formValid = 0;
                }else{
                    dataJson['BikvehicleDesc']  =   dataJson['otherbenefit'];
                    var formValid = 1;
                }
            }
            if(formValid == 1){
                var bikId = $('#bikId').val();
                AjaxHandler('/admin/benefitinkind/'+bikId, 'PATCH', 'json',dataJson, updateItem);
            }
        }
    });
    
    var updateItem = function(){
        toasterSuccess('Benefit Updated Successfully');
        window.location.href = HOST_URL+'/admin/benefitinkind';  

    }
    var createItem = function(data, status, param){       
        if(data.status == 1){
            toasterSuccess('Benefit Added Successfully');
             window.location.href = HOST_URL+'/admin/benefitinkind';  
            form[0].reset();
        }

    };
     $('.clsBtnCloseForm').click(function(){
            //console.log('closing');
           form[0].reset();
        });  
    $('.btnStatusClick').click(function(){
            var status = $(this).attr('data-status');
            statusUpdate(status);
        
     });
      function statusUpdate(status){
        var dataJson = getFormData(form);
        dataJson['BikStatus'] = status;
        AjaxHandler('admin/benefitinkind/'+_BikId, 'PATCH', 'json', dataJson , function(data,status,params){
            if(data.status == 1){
                toasterSuccess(data.message); 
                window.location.href=btoa(_BikId);
  
            }
            else{

                toasterError(data.message); 
            }
        });   
       }
                  
 }  
 return {
        init: function(id) {
            // Initialize
            _init();
        },

    };
}();
       
   

KTUtil.ready(function() {
    // Init Quick Actions Offcanvas Panel        
    CreateFormControl.init('BenefitinKind');
    $('.bikstartdate').datepicker({
        templates   :   DATE_ARROWS,
        format      :   DATE_FORMAT,
        autoclose   :   true,
    });
    $('.bikenddate').datepicker({
        templates   :   DATE_ARROWS,
        format      :   DATE_FORMAT,
        autoclose   :   true,
    });
});



