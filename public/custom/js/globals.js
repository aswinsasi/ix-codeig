/**
 * Constants
 * 
 */
var DATE_FORMAT = "dd-mm-yyyy";
var DATE_ARROWS = {
    leftArrow: '<i class="la la-angle-left"></i>',
    rightArrow: '<i class="la la-angle-right"></i>'
}
/**
 *  url  : A string containing the URL to which the request is sent.
 *  dataType : The type of data expected from the server. Default: Intelligent Guess (xml, json, script, text, html).
 *  dataJson : A plain object or string that is sent to the server with the request.
 *  returnFunc  : parameter to identify the return functin 
 *  param : params to be passed to the client return function call
 *  spinner : Manage Page loading div
 *  AjaxError | AjaxSuccess : to be defined in client page 
 */
function AjaxHandler(url, type = 'POST', dataType, dataJson, callback, param = '', spinner='Y',headers={})
{
    if(spinner == 'Y'){
        startProcessing();
    }
    $.ajax({

        url           :   HOST_URL + '/' + url,
        headers       :   headers,
        type          :   type,
        dataType      :   dataType,
        async         :   true,
        data          :   dataJson,
        success: function(data, status)
        {
            if(spinner == 'Y'){
                stopProcessing();
            }
            callback(data, status, param);
        },
        error : function(xhr, textStatus, errorThrown) 
        {
            if(spinner == 'Y'){
                stopProcessing();
            }
            if (xhr.status === 0) {
                toasterAlert('Error', 'Not connected. Verify Network.', 'error');
            }
            else if (xhr.status == 404) {
                toasterAlert('Error', 'Requested page not found. [404].', 'error');
            } 
            else if (xhr.status == 500) {
                toasterAlert('Error', 'Server Error [500].', 'error');
            } 
            else if (errorThrown === 'parsererror') {
                toasterAlert('Error', 'Requested JSON parse failed', 'error');
            } 
            else if (errorThrown === 'timeout') {
                toasterAlert('Error', 'Time out error..', 'error');
            } 
            else if (errorThrown === 'abort') {
                toasterAlert('Error', 'Ajax request aborted.', 'error');
            } 
            else {
                toasterAlert('Error', 'Remote sever unavailable. Please try later', 'error');
            }
        }
    });
}

/**
 *  Function to output JSOn formatted form Data 
 */
function getFormData($form)
{
    var unindexed_array = $form.serializeArray();
    var indexed_array = {};
    $.map(unindexed_array, function(n, i){
        indexed_array[n['name']] = n['value'];
    });

    return indexed_array;
}

/**
 * Toaster Functions 
 */
function toasterSuccess(title)
{
    Swal.fire({
        position: "center",
        icon: "success",
        title: title,
        showConfirmButton: false,
        timer: 4000
    });
}

/**
 * Toaster Functions 
 */
function toasterError(title, position = "center")
{
    Swal.fire({
        position: position,
        icon: "error",
        title: title,
        showConfirmButton: true,
        // timer: 3000
    });
}
/**
 * type : warning | error | success | info
 */
function toasterAlert(title, text, type)
{
    Swal.fire(
        title, 
        text, 
        type
    );
}

function toasterConfirm(callback,title = '', text = '', confirmButtonText = '', showCancelButton = true)
{
    title               =   title == ''? 'Are you sure?': title;
    text                =   text == ''? "You won't be able to revert this!": text;
    confirmButtonText   =   confirmButtonText == ''? 'Yes': confirmButtonText;

    Swal.fire({
        title: title,
        text: text,
        icon: "warning",
        reverseButtons: true,
        showCancelButton: showCancelButton,
        confirmButtonText: confirmButtonText
    }).then(function(result) {
        eval(callback(result));
    });
}

function toasterDelete(callback,title = '', text = '', confirmButtonText = '', showCancelButton = true)
{
    title               =   title == ''? 'Are you sure?': title;
    text                =   text == ''? "You won't be able to revert this!": text;
    confirmButtonText   =   confirmButtonText == ''? 'Yes, delete it!': confirmButtonText;

    Swal.fire({
        title: title,
        text: text,
        icon: "error",
        showCancelButton: showCancelButton,
        confirmButtonText: confirmButtonText
    }).then(function(result) {
        eval(callback(result));
    
    });
}


function remoteSelect2(){
    $('.select2drop.clsRemoteData').select2(
        {

            ajax: {
                url: function(){
                    list = $(this).data('list');
                    displayName = ($(this).data('display'))?$(this).data('display'):'DisplayName';
                    return HOST_URL+'/admin/dashboard/list/'+list;
                },
                context:this,
                method: 'POST',
                data: function (params) {
                    var query = {
                        'query[generalSearch]': params.term,
                        'pagination[page]': params.page
                    }

                    parentVal = $('#'+$(this).attr('data-parent')).val();
                    let filterKey = $(this).attr('data-filter-key');
                    let filterValue = parentVal;  //$(this).attr('data-filter-value');
                    if(filterKey){
                        filterKey = 'query['+filterKey+']';
                        query[filterKey] = filterValue;
                    }
                    return query;
                },
                processResults: function (data,params) {
                    data = JSON.parse(data);
                    if(data.status==0){
                        return false;
                    }
                    let idField = data.idField;
                    result = data.data.map(function(value,index){return {"id" : value[idField],"text" : value[displayName]}});
                    params.page = params.page || 1;
                    return {
                        results: result,
                        pagination: {
                        more: (params.page * 10) < data.meta.total
                        }
                    };
                }
            },
            data: { "id": "", "text": "&nbsp;" },
            allowClear : false
        }
    );

    $('.clsRemoteData').change(function(){
        selectId = $(this).attr('id');
        parentId = $(this).attr('data-parent');
        if(parentId){
            childSelect = $('*[data-parent="'+selectId+'"]');
            var newOption = new Option('--Select--', '', true, true);
            childSelect.empty().append(newOption).trigger('change');
        }
        
        
    });
}

//Mentis related functions
var mentis = function(){
    var fetchContractor = function(id){
        return false;
    }

    var addContractor = function(data){
        url = 'https://testmentis.myfenero.ie/webservice/addContractor';
        headers = {
            'X-Api-Key' : '7C2AD0D825B2E8B5A79DD8D750549C84'
        }
        AjaxHandler(url, 'POST','json', data, function(response){
            console.log(response);
            toasterSuccess('Success');		
        },'','',headers);
    }

    return {
        fetchContractor: function(id){
            return fetchContractor(id);
        },
        addContractor: function(data){
           return addContractor(data);
        }
    }
}();

function initSelect2(){
    $('.select2drop.clsSelectSearch').select2();
    $('.select2drop.clsSelectBasic').select2({minimumResultsForSearch: Infinity});    
    $('.select2drop.clsSelectMultiple').select2({multiple: true});
}
  
    $('.clsSupportEmailButton').on('click', function(event){
        event.stopPropagation();
        et.createEmailModal(event);
    })


/**
 * EolasTech libary functions
 */
var et = function(){
    var sqlToString = function(date){
        if(date=='' || date== null)return '';
        var date = new Date(date);
        return date.toDateString();
    }

    var sqlToDateString = function(sqlDateStr){
        if(sqlDateStr=='' || sqlDateStr== null)return '';

        var darray = sqlDateStr.split(' ');
        var dateArray = darray[0].split('-');
        var datestr = dateArray[2] + '-' + dateArray[1] + '-' + dateArray[0]
        
        if(darray[1]){
            datestr += ' ' + darray[1];
        }
        return datestr;
    }
    var dateStringToSql = function(dateStr){
        if(dateStr=='' || dateStr== null)return '';
        var darray = dateStr.split(' ');
        var dateArray = darray[0].split('-');
        var datestr = dateArray[2] + '-' + dateArray[1] + '-' + dateArray[0]
        
        if(darray[1]){
            datestr += ' ' + darray[1];
        }
        return datestr;
    }
    var dpToSql = function(el){
        //todo: include time
        if($(el).val()=='')
            return '';

        let dpDate = $(el).datepicker('getDate');
        dpDate = dpDate.getFullYear() + '-' + (dpDate.getMonth() + 1) + '-' + dpDate.getDate();
        return dpDate;
    }
    var checkNull = function (value){
        if( value ) {
            return value;
        }else{
            return 'empty';
        }

    }

    var nth = function(d) {
        if (d > 3 && d < 21) return 'th';
        switch (d % 10) {
          case 1:  return "st";
          case 2:  return "nd";
          case 3:  return "rd";
          default: return "th";
        }
    }

    var uploadFile = function(id, meta, callback, endpoint){
        if(!id || id=='') return false;
        if(!endpoint || endpoint=='') endpoint = 'uploadfile/'+id;
    
        var XHRUpload = Uppy.XHRUpload;
        var uppy;
        var fileinput = $('<input/>')
                        .attr('type', "file")
                        .attr('name', "file")
                        .attr('id', "inputFileUpload")
                        .css({'width':0,'height':0,'display':'block','visibility':'hidden'})
                        .change(function(event){
                            var file = event.target.files[0];
                            uppy = Uppy.Core({
                                debug: true,
                                autoProceed: true,
                                showProgressDetails: true,
                                restrictions: {
                                    maxFileSize: 20000000, // 20mb
                                    maxNumberOfFiles: 1,
                                    minNumberOfFiles: 1
                                }
                            });
                            uppy.use(XHRUpload, { endpoint: endpoint });
                            uppy.setMeta(meta)
                            try {
                                uppy.addFile({
                                    source: 'file input',
                                    name: file.name,
                                    type: file.type,
                                    data: file
                                })
                            } catch (err) {
                                if (err.isRestriction) {
                                    // handle restrictions
                                    console.log('Restriction error:', err)
                                } else {
                                    // handle other errors
                                    console.error(err)
                                }
                            }
                            uppy.on('complete', (result) => {
                                callback (result);
                                 //$(fileinput).value = null;
                                $(fileinput).remove();
                                //uppy.reset();
                                uppy.close();
                            });
                        })
        $('body').append(fileinput);
        $(fileinput).click();
    }

    var createEmailModal = function(event){
        var endpoint = 'home/supportemail';
        var modalId = 'modalSupportEmail';
        var categoryDropdownId = 'supportEmailCategory';
        
        var currentTarget = event.currentTarget;
        var categoryList = $(currentTarget).data('category-list').split(',');
        var categoryDropdown = '';
        categoryDropdown += '<select id="'+categoryDropdownId+'">';
        $.each(categoryList,function(index,value){
            categoryDropdown += '<option value="'+value+'">'+value+'</option>';
        });
        categoryDropdown += '</select>';
        
        var modal = '';
        modal += '<div class="modal fade " id="'+modalId+'" tabindex="-1" aria-labelledby="supportModalLabel" aria-hidden="true">';
        modal +=    '<div class="modal-dialog modal-dialog-centered modal-lg">';
        modal +=        '<div class="modal-content">';
        modal +=            '<div class="modal-header">';
        modal +=                '<h5 class="modal-title" id="supportModalLabel">Support Enquiry</h5>';
        modal +=                '<button type="button" class="close" data-dismiss="modal" aria-label="Close">';
        modal +=                    '<span aria-hidden="true">&times;</span>';
        modal +=                '</button>';
        modal +=            '</div>';
        modal +=            '<div class="modal-body">';
        modal +=                '<form>';
        modal +=                    '<div class="form-group mb-2">';
        modal +=                        '<label class="pr-3">Category</label>';
        modal +=                        categoryDropdown;
        modal +=                    '</div>';
        modal +=                    '<div class="form-group mb-2">';
        modal +=                        '<label >Subject </label>';
        modal +=                        '<input id="supportEmailSubject" type="text" class="form-control form-control-solid form-control-lg bg-white border border-secondary" placeholder="Subject">';
        modal +=                    '</div>';
        modal +=                    '<div class="form-group mb-2">';
        modal +=                        '<label>Content</label>';
        modal +=                        '<textarea id="supportEmailBody" class="form-control form-control-solid form-control-lg bg-white border border-secondary" rows="4"></textarea>';
        modal +=                    '</div>';
        modal +=                '</form>';
        modal +=            '</div>';
        modal +=            '<div class="modal-footer">';
        modal +=                '<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>';
        modal +=                '<button type="button" class="btn btn-primary clsBtnSave" id="companySupportMailsend">Submit</button>';
        modal +=            '</div>';
        modal +=        '</div>';
        modal +=    '</div>';
        modal +='</div>';

        $('body').append(modal);
        $('#'+categoryDropdownId).selectpicker();
        $('#'+modalId).modal('show');
        $('#'+modalId).on('hidden.bs.modal', function (event) {
            $('#'+modalId).remove();
        });
        $('#companySupportMailsend').click(function (event) { 
            var subject = $('#supportEmailSubject').val();
            var body    = $('#supportEmailBody').val();
            if(subject && body ){
                var dataJson = {
                    category    :   $('#'+categoryDropdownId).val(),
                    subject     :   $('#supportEmailSubject').val(),
                    body     :   $('#supportEmailBody').val()
                }
               
                var method = "POST";
                AjaxHandler(endpoint, method, 'json', dataJson, function(data, status, param){
                   if(data == true)
                   {
                     toasterSuccess('Email sent successfully!');
                      $('#'+modalId).modal('hide');   
                   }
                   else
                   {
                    toasterError('Error in sending Mail!')
                   }
                    
                });	
            }else{
                toasterError('Please fill all fields!');
                //return;
            }
            
            
        });
    }
    return {
        sqlToString: function(date){
            return sqlToString(date)
        },
        sqlToDateString: function(sqlDateStr){
            return sqlToDateString(sqlDateStr)
        },
        dateStringToSql: function(dateStr){
            return dateStringToSql(dateStr)
        },
        dpToSql: function(el){
            return dpToSql(el)
        },
        checkNull: function(value){
            return checkNull(value);
        },
        nth: function(d){
            return nth(d);
        },
        uploadFile: function(id, meta, callback, endpoint){
            return uploadFile(id, meta, callback, endpoint)
        },
        createEmailModal : function(event){
            return createEmailModal(event);
        }
    }
}();

$(document).ready(function(){
    //adjustGlobalStyles();
    remoteSelect2();
    initSelect2();
   

    $('[data-switch=true]').bootstrapSwitch();    
    
    //enable hover shadows
    $( ".clsSupportCard" ).hover(
        function() {
          $(this).addClass('shadow-sm border').css('cursor', 'pointer'); 
        }, function() {
          $(this).removeClass('shadow-sm border');
        }
    );
    //initiate datepickers
    $('.clsDateBasic').datepicker({
        templates: DATE_ARROWS,
        format: DATE_FORMAT,
        autoclose: true
    });
});
function buttonChange(requiredClass,buttonId){
   
    var i=true;
    $( "."+requiredClass ).each(function() {
    if($(this).val() == "")
        {
            i = false;
        }
                
    });
            
    if(i == true)
        {
            $('#'+buttonId).removeClass('btn-secondary ');
            $('#'+buttonId).addClass('btn-primary');
        }
        else
        {
            $('#'+buttonId).removeClass('btn-primary ');
            $('#'+buttonId).addClass('btn-secondary');
            
        }

 }

 function startProcessing(color = '#000000',message='Processing...'){
    KTApp.blockPage({
        overlayColor: color,
        state: 'primary',
        message: message
    });                          
}

function stopProcessing(){
    KTApp.unblockPage();                                                    
}


if(typeof(enableSessionTimer) != "undefined" && enableSessionTimer == 1) {

/* Session timer code starts from here */

    $( document ).ready(function() {
        var d               =   new Date();
        document.cookie     =   "sessionCounter="+d;
    });

    $(document).ajaxSuccess(function() {
        var d               =   new Date();
        document.cookie     =   "sessionCounter="+d;
    });
    var initialCount        =   sessionExpiration;
    var counter             =   setInterval(timer, 1000); //1000 will  run it every 1 second
// timer(true);
    function timer(reset    = false){
        // alert('ssss');
        var savedCookies    =  document.cookie.split(';');
        //console.log(savedCookies);
        var myindex = 0;
        if(savedCookies.length > 1){
            //console.log(savedCookies);
            var t       = new Date();
            var cTime   = new Date(t-(60*60*1000));
            
            //console.log(cTime);
           
            $.each(savedCookies, function( index, value ) {
                //alert( index + ": " + value );
                
                var cookTimes   = value.split('=');
                cTimeLoop       = new Date(cookTimes[1]);
                if(cTimeLoop > cTime){
                    cTime   = cTimeLoop;
                    myindex = index;
                    //console.log(cTimeLoop);
                }
                //console.log(cookTimes[1]);
            });
            
        }
        var savedCookies    =  savedCookies[myindex].split('=');

        var savedTime       =  new Date(savedCookies[1]);
        //console.log(savedTime);
       
        var d               =  new Date();
        var dif             =  d.getTime() - savedTime.getTime(); 
        var diffSeconds     =  parseInt(dif/1000);
        if(reset){
            initialCount    =  sessionExpiration;
        }
        count               =  initialCount - diffSeconds;
        if(count == 100){
            $.titleAlert('session expired!', {duration:20000});
            $('#sesssionExtension').modal({backdrop: 'static', keyboard: false});
        }
            
        
        document.getElementById("timer").innerHTML= "Session expires in : "+ count + " secs"; // watch for spelling
        if (count <= 0){
            clearInterval(counter);
            window.location.href = HOST_URL+"/admin/auth/logout";
            return;
        }       
        
    }

    function extentSession(value){

        if(value == 'N'){
            window.location.href = HOST_URL+"/admin/auth/logout";
        }else{
            //startLoader();
            $.ajax({
                url                             :   HOST_URL+"/admin/auth/extendSession",
                type                            :   'POST',
                dataType                        :   'json',
                async                           :   true,
                data                            :   {},
                success: function(data, status){ 
                    if(data.status == 1){
                        $('#sesssionExtension').modal('hide');
                        timer(true);
                    }else{
                        window.location.href = HOST_URL+"/admin/auth/logout";
                    }
                },
                error : function(xhr, textStatus, errorThrown) {
                    if (xhr.status === 0) {
                        toastr.error('Not connected. Verify Network.', 'Error');
                    }else if (xhr.status == 404) {
                        toastr.error('Requested page not found. [404].', 'Error');
                    } else if (xhr.status == 500) {
                        toastr.error('Server Error [500].', 'Error');
                    } else if (errorThrown === 'parsererror') {
                        toastr.error('Requested JSON parse failed.', 'Error');
                    } else if (errorThrown === 'timeout') {
                        toastr.error('Time out error.', 'Error');
                    } else if (errorThrown === 'abort') {
                        toastr.error('Ajax request aborted.', 'Error');
                    } else {
                        toastr.error('Remote sever unavailable. Please try later', 'Error');
                    }
                    timer(true);
                }
            });
        }
    }
}

function addCommas(nStr) {
    nStr += '';
    x = nStr.split('.');
    x1 = x[0];
    x2 = x.length > 1 ? '.' + x[1] : '';
    var rgx = /(\d+)(\d{3})/;
    while (rgx.test(x1)) {
            x1 = x1.replace(rgx, '$1' + ',' + '$2');
    }
    return x1 + x2;
}
