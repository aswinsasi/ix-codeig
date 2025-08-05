const cookieContainer = document.querySelector(".cookie-container");
const cookieButton = document.querySelector(".cookie-btn");
cookieButton.addEventListener("click", () => {
  cookieContainer.classList.remove("active");
  localStorage.setItem("cookieBannerDisplayed", "true");
});

setTimeout(() => {
  if (!localStorage.getItem("cookieBannerDisplayed")) {
    cookieContainer.classList.add("active");
  }
}, 2000);
$('#cookie-prfrnc').click(function(){
	$('.cookie-container').hide();
	$("#preferanceModal").modal({ backdrop: 'static', keyboard: false});
});
$('#preferanceModalClsBtn').click(function(){
	$("#preferanceModal").hide(); 
	$('.cookie-container').show();
})
$('#details-btn').click(function(){
	$("#preferanceModal").hide(); 
	$('#detailsModal').show();
})
$('#backBtn').click(function(){
	$('#detailsModal').hide(); 
	$("#preferanceModal").show();
})
$('#detailModalClsBtn').click(function(){
	$('#preferanceModalClsBtn').trigger('click');
	$('#detailsModal').hide(); 
})
$('#prfrnc-link').click(function(){
	$("#preferanceModal").modal({ backdrop: 'static', keyboard: false});

})