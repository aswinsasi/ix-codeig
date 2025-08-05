KTUtil.ready(function() {
    $( ".clsButtonDashboard" ).hover(
        function() {
          $(this).addClass('shadow border').css('cursor', 'pointer'); 
        }, function() {
          $(this).removeClass('shadow border');
        }
    );
    $( ".clsButtonDashboard" ).click(function(){
        if($(this).data('target'))
            window.location.href = $(this).data('target');
    })
});