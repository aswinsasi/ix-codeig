"use strict";
    $('#Year').on('change',function(){                  
        DashboardForm.submit();
    });

    // function showpage(){
    //     var Year            = $('#Year').val();
    //             var dataJson    =   {'Year' : Year};
    //       AjaxHandler('admin/dashboard/index', 'POST', 'json', dataJson, function(data,status,param){
    //                  if(data.status == 0){
    //                      toasterError('No Data Found for this report');
    //                  }else{
    //                      alert(data.UmbrellaStatusCount);
    //                  }
    //       }
    //     ); 
    // }