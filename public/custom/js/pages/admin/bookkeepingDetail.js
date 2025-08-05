"use strict";
var BookKeepingControl = function(){
	var appendRow = function(container,rowData){
		var table = $(container).find('.clsRecordTable');
		var prefix = $(container).attr('data-prefix');
		var fileKey = rowData[prefix+'File'];
		var fileName = fileKey.substring(fileKey.lastIndexOf('/')+1);
		//fileName = "Filename : " + fileName;
		var okButton =  '<a  id="okbutton" class="btn btn-secondary btn-hover-primary btn-round font-weight-bolder px-7 mr-2 clsSaveNote">OK</a>';
		var fileKey64 = btoa(fileKey);
		//console.log(rowData);
		var deleteButton = '<button id="'+rowData[prefix+'Id']+'" class="btn btn-icon  btn-hover-danger  btn-xs clsDeleteRecord"><i class="flaticon2-cancel-music"></i></button>';
		if(rowData[prefix+'Status'].toLowerCase() != 'pending'){
			deleteButton='';
		}

		var tableRow;
		tableRow  = '<tr id='+rowData[prefix+'Id']+' style="font-size:10px;">';
		tableRow += 	'<td>';
		tableRow += 		et.sqlToString(rowData.CreatedAt);
		tableRow += 	'</td>';
		tableRow += 	'<td>';
		if(fileName){
			tableRow += 		'<button id="'+fileKey64+'" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs clsFile" data-toggle="popover" data-placement="top" data-content="'+fileName+'"><i class="flaticon-download"></i></button>';
		}
		
		tableRow += 	'</td>';
		if(prefix == 'Expense'){
				if(rowData.Notes && (rowData.Notes != '')){	
					var notesExist = 1;			
					tableRow += 	'<td style="text-align:center">';
					tableRow += 		'<input type="checkbox" class="noteCheckbox" checked>';
					tableRow += 	'</td>';
				}
				else{
					var notesExist = 0;			
					tableRow += 	'<td style="text-align:center">';
					tableRow += 		'<input type="checkbox" class="noteCheckbox">';
					tableRow += 	'</td>';
				}
		}	
		tableRow += 	'<td>';
		tableRow += 		'<span class="label label-inline label-light-'+_WorkStatusColor[rowData[prefix+'Status'].toLowerCase()] +' font-weight-bold" >'+_WorkStatus[rowData[prefix+'Status']]+'</span>';
		tableRow += 	'</td>';
		tableRow += 	'<td>';
		tableRow += 		deleteButton;
		tableRow += 	'</td>';
		tableRow += '</tr>';
		if(prefix == 'Expense'){
				if(notesExist ==1){
					tableRow += '<tr  class="txtarearow">';
					tableRow += 	'<td colspan="4">';
					tableRow += 		'  <textarea class="form-control FieldClear mandatory" style="border-color:#1686C8;" disabled>'+rowData.Notes+'</textarea>';
					tableRow += 	'</td>';
					tableRow += '</tr>';			
				}
				else{
					tableRow += '<tr  class="txtarearow" style="display:none">';
					tableRow += 	'<td colspan="4">';
					tableRow += 		'  <textarea class="form-control FieldClear mandatory" style="border-color:#1686C8;" disabled></textarea>';
					tableRow += 	'</td>';
					tableRow += '</tr>';
					
				}
				
			}
			
				
		$(table).find('tbody').append(tableRow);
		
	}
	$(document).on("click",".noteCheckbox",function() {
			if($(this).prop("checked") == true){
				$(this).parent().parent().next('tr.txtarearow').show();
			}
			else{
				$(this).parent().parent().next('tr.txtarearow').hide();
			}

    		
		});	
	var saveNote  = function(note,row){
		var prefix = $(row).closest('.clsContainer').attr('data-prefix');
		var endpoint = prefix.toLowerCase();
		var id = $(row).attr('id');
		AjaxHandler(endpoint+'/saveNote/'+id, 'POST', 'json', {'note':note}, function(status){
			if(status == 1){
				 toasterAlert('Success', 'Note Saved Successfully!.');
			}
			
		});
	}
	var deleteRow = function(row){
		var endpoint = $(row).closest('.clsContainer').attr('data-prefix').toLowerCase();
		var id = $(row).attr('id');
		
        toasterConfirm(function(data){
        if(data.isConfirmed){
		
			 AjaxHandler('admin/'+endpoint+'/'+id, 'DELETE', 'json', {}, function(data,status,params){
			 	// toasterSuccess(data.message);
				$(row).remove();
			 });

		}else{
             
        }
        });
	}
	var loadTable = function(container){
		var table = $(container).find('.clsRecordTable');
		var endpoint = $(container).attr('data-prefix').toLowerCase();
		//var prefix = $(container).attr('data-prefix');
		AjaxHandler('admin/'+endpoint+'/paginate', 'POST', 'json', {'query[BookKeepingId_FK]':_BookKeeping.BookKeepingId, 'pagination[Nolimit]' : 1}, function(data,status,params){
			$(table).find('tbody').empty();
			//var prefix = params.prefix; 
			$.each(data.data, function(index, rowData){
				appendRow(container,rowData);
			});
		});
	}

	var initTable = function(container){
		loadTable(container);
		$(container).on('click','.clsDeleteRecord',function(e){
			deleteRow($(this).closest('tr'));
		})
		$(container).on('click','.clsSaveNote',function(e){
			var note =$(this).parent().parent().prev('tr.txtarearow').find('td:first').find('textarea').val();
			var row=$(this).parent().parent().prev().prev('tr');
			saveNote(note,row);
		})
	}

	var handleFileDownload = function(container){
		$(container).on('click','.clsFile',function(){
			var filekey = $(this).attr('id');
			
			var endpoint = $(container).attr('data-prefix').toLowerCase();
			AjaxHandler('admin/'+endpoint+'/getFileURL/'+filekey, 'GET', 'json', {}, function(data,status,params){
				if(data.preSignedUrl){
					var filename  = atob(params.fileKey);
					filename = filename.substring(filename.lastIndexOf('/')+1);
					//console.log(data,status);
					// safari doesn't support this yet
					var a = document.createElement("a");
					if (typeof a.download === 'undefined') {
						window.location.href = data.preSignedUrl;
					} else {
						a.href = data.preSignedUrl;
						//a.target = "_blank";
						a.download = filename;
						document.body.appendChild(a);
						a.click();
						setTimeout(function () { a.parentNode.removeChild(a);}, 100);  //clean up <a>
					}
					
				}
			},{'fileKey':filekey});
			$(this).blur();
		})

		$("body").on('mouseenter','.clsFile',function(){
			console.log('enter');
			$(this).popover('show')
		})
		$("body").on('mouseleave','.clsFile',function(){
			$(this).popover('hide')
		})
	}
	var init = function(container){
		initTable(container);
		KTUppy.init(container);
		handleFileDownload(container);
		
	}
	$('.btnStatusClick').click(function(){
			var status = $(this).attr('data-status');
		if(status == 'processed'){
			$("#cnfrmMailModal").modal({backdrop: 'static', keyboard: false});
		}
		else{
			statusUpdate(status);
		}
	 }); 
		
		$('#cnfrmMailModalBtnYes').click(function(){
				
			statusUpdate('processed',1);
			
	 }); 
		$('#cnfrmMailModalBtnNo').click(function(){
			statusUpdate('processed');
	 }); 
		
		
		
       function statusUpdate(status,email=''){

       	AjaxHandler('admin/bookkeeping/'+_BookKeeping.BookKeepingId, 'PATCH', 'json', {'BookKeepingStatus': status,'EmailSend':email}, function(data,status,params){
			if(data.status == 1){
				toasterSuccess(data.message);	
				window.location.href=btoa(_BookKeeping.BookKeepingId);
			}
			else{

				toasterError(data.message);	
			}

			});   
       }
 			

	
return {
		// public functions
		init: function(container) {
			//var table = $(container).find('.clsRecordTable');
			init('#InvoiceContainer');
			init('#PurchaseContainer');
			init('#BankStatementContainer');
			init('#CCStatementContainer');
			init('#ExpenseContainer');
			init('#VatReclaimContainer');
			

			$('#btnSubmit').click(function(){
				AjaxHandler('admin/bookkeeping/'+_BookKeeping.BookKeepingId, 'PATCH', 'json', {'BookKeepingStatus':'Submitted'}, function(data,status,params){
					location.reload();
				});
			});
		},
		loadTable: function(container){
			loadTable(container);
		},
		appendRow: function(container, rowData){
			appendRow(container, rowData);
		}
	};
}();

// Class definition
var KTUppy = function () {
	const Tus = Uppy.Tus;
    const XHRUpload = Uppy.XHRUpload;
	const ProgressBar = Uppy.ProgressBar;
	const StatusBar = Uppy.StatusBar;
	const FileInput = Uppy.FileInput;
	const Informer = Uppy.Informer;

	// Private functions
	var initUppy = function(container){
		if($(container).find('.uppy').length !=1){
			return false;
		}
		var endpoint = $(container).attr('data-prefix').toLowerCase();
        var meta = {BookKeepingId_FK: _BookKeeping.BookKeepingId};

        
		var uppyDrag = Uppy.Core({
			autoProceed: true,
			restrictions: {
				maxFileSize: 5242880, // 5mb
				maxNumberOfFiles: 15,
				minNumberOfFiles: 1,
				allowedFileTypes: ['.doc','.pdf','.jpg','.png','.gif','.xls','.xlsx','.docx','.jpeg','.csv']
			}
		});

		uppyDrag.use(Uppy.DragDrop, { target: container + ' .uppy-drag' });
		uppyDrag.use(ProgressBar, {
			target: container + ' .uppy-progress',
			hideUploadButton: false,
			hideAfterFinish: false
		});
		uppyDrag.use(Informer, { target: container + ' .uppy-informer'  });
        uppyDrag.use(XHRUpload, { endpoint: '/'+endpoint });
        uppyDrag.on('file-added', (file) => {
            uppyDrag.setFileMeta(file.id, meta)
		})
		uppyDrag.on('upload-success', (file, response) => {
			BookKeepingControl.appendRow(container, response.body);
		})
		
	}

	return {
		// public functions
		init: function(container) {
			initUppy(container);
            
		}
	};
}();

KTUtil.ready(function() {
	 BookKeepingControl.init();
	 $(document).ajaxComplete(function() {
		$('[data-toggle="popover"]').popover();
		//$('[data-toggle="popover"]').hide();
	});
});



