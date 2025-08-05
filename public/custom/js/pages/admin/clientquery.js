"use strict";
// Class definition
var _offcanvasObject;
var CreateFormControl = function() {
    // Private properties
    var _element;  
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

         $('.clsBtnOpenForm').click(function(){
            _offcanvasObject.show();
        });
        $('.clsBtnCloseForm').click(function(){
            //console.log('closing');
            _offcanvasObject.hide();
        });
        
        
    }
    
     
    return {
        init: function(id) {
            _element  = KTUtil.getById(id);
             if (!_element) {
                return;
            }
            _init();    
           
        },

        getElement: function() {
            return _element;
        }
    };
}();

$("#ClientQuery").on('change keyup paste', function() {
    if($(this).val()){
        $("#btnCreateRecord").addClass('btn-primary');
        $("#btnCreateRecord").removeClass('btn-outline-secondary');
    }else{
        $("#btnCreateRecord").removeClass('btn-primary');
        $("#btnCreateRecord").addClass('btn-outline-secondary');
    }
});

var formcompany =  $("#frmcompany");
 $('#btnCreateRecord').on('click', function() { 
        $('#btnCreateRecord').prop('disabled', true);                 

        if(formcompany.valid()){
                $("#frmcompany").submit();
        }
    });

    formcompany.validate({
        rules: {
            ClientQuery: {
                required: true,
            }, 
        },
        messages: {
            ClientQuery: "Please enter your query here",
        }
    });



KTUtil.ready(function() {
     CreateFormControl.init('kt_create_form');
});

$('#AttachFile').click(function(){ 
    $('#emailAttachment').trigger('click'); 
    $("#emailAttachment").bind('change', function() {
        $('#filespan').html(document.getElementById('emailAttachment').files[0]['name']);
    });
    
});
 $('.clsbtnCancel').on('click', function() {
    location.href = HOST_URL + '/clientquerysubmit';
 }); 

