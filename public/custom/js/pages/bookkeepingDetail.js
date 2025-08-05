"use strict";
var BookKeepingControl = function(){
	var appendRow = function(container,rowData){
		var table = $(container).find('.clsRecordTable');
		var prefix = $(container).attr('data-prefix');
		var fileKey = rowData[prefix+'File'];
		var fileName = fileKey.substring(fileKey.lastIndexOf('/')+1);
		//fileName = "Filename : " + fileName;
		var fileKey64 = btoa(fileKey);
		//console.log(rowData);
		var deleteButton = '<button id="'+rowData[prefix+'Id']+'" class="btn btn-icon  btn-hover-danger  btn-xs clsDeleteRecord"><i class="flaticon2-cancel-music"></i></button>';
		if(rowData[prefix+'Status'].toLowerCase() != 'pending'){
			deleteButton='';
		}

		var tableRow;
		tableRow  = '<tr id='+rowData[prefix+'Id']+'>';
		tableRow += 	'<td>';
		tableRow += 		et.sqlToString(rowData.CreatedAt);
		tableRow += 	'</td>';
		tableRow += 	'<td>';
		if(fileName){
			tableRow += 		'<button id="'+fileKey64+'" class="btn btn-icon btn-light-warning btn-hover-warning btn-xs clsFile" data-toggle="popover" data-placement="top" data-content="'+fileName+'"><i class="flaticon-download"></i></button>';
		}
		
		tableRow += 	'</td>';
		tableRow += 	'<td>';
		tableRow += 		'<span class="label label-inline label-light-'+_WorkStatusColor[rowData[prefix+'Status'].toLowerCase()] +' font-weight-bold" >'+rowData[prefix+'Status']+'</span>';
		tableRow += 	'</td>';
		tableRow += 	'<td>';
		tableRow += 		deleteButton;
		tableRow += 	'</td>';
		tableRow += '</tr>';
				
		$(table).find('tbody').append(tableRow);
		
	}
	var deleteRow = function(row){
		var endpoint = $(row).closest('.clsContainer').attr('data-prefix').toLowerCase();
		var id = $(row).attr('id');
		 AjaxHandler(endpoint+'/'+id, 'DELETE', 'json', {}, function(data,status,params){
		 	// toasterSuccess(data.message);
			$(row).remove();
		 });
	}
	var loadTable = function(container){
		var table = $(container).find('.clsRecordTable');
		var endpoint = $(container).attr('data-prefix').toLowerCase();
		//var prefix = $(container).attr('data-prefix');
		AjaxHandler(endpoint+'/paginate', 'POST', 'json', {'query[BookKeepingId_FK]':_BookKeeping.BookKeepingId}, function(data,status,params){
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
	}

	var handleFileDownload = function(container){
		$(container).on('click','.clsFile',function(){
			var filekey = $(this).attr('id');
			
			var endpoint = $(container).attr('data-prefix').toLowerCase();
			AjaxHandler(endpoint+'/getFileURL/'+filekey, 'GET', 'json', {}, function(data,status,params){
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
				AjaxHandler('bookkeeping/'+_BookKeeping.BookKeepingId, 'PATCH', 'json', {'BookKeepingStatus':'Submitted'}, function(data,status,params){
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
				maxFileSize: 20000000, // 20mb
				maxNumberOfFiles: 15,
				minNumberOfFiles: 1,
				allowedFileTypes: ['image/*', '.doc','.docx','.pdf','.zip']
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
			BookKeepingControl.appendRow(container, response.body.data);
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



