var QuickSearch = function () {

    
    var Company = function(baseurl,Type='') {
        //$("#company_list").typeahead("destroy");
       // $("#company_list").typeahead("refreshCache",[]);
        var companies = new Bloodhound({
    			datumTokenizer: function(d) { 

        return Bloodhound.tokenizers.whitespace(d.name); },
    			queryTokenizer: Bloodhound.tokenizers.whitespace,
    			prefetch: '',
    			limit: 1000,
    			remote: {
    				url: baseurl+'/admin/workflow/GetList/%QUERY/'+Type,
    				wildcard: '%QUERY',
    				filter: function(list) {
                	   	return $.map(list, function(company) { return { name: company.name , id : company.id}; });
                	}
    			}
    		});
    
    		companies.initialize();
    			
    		$('#company_list').typeahead(null, {
    			name: 'companies',
    			display: 'name',
    			source: companies.ttAdapter()
    		});
    
    		$('#company_list').one('typeahead:selected', function (e, datum) {   
    			//alert(datum.id);
    			$('#company_list_error').html('');
    			$('#company_list_error').hide();
                var dataObj = {'id' : datum.id,'sts':1};
                var id = btoa(datum.id);
                GetClientDetails(datum.id,Type); 
        });
    }   
    
          
    return {
        //main function to initiate the module
        
        initCompany: function (baseurl,type) {
            
            Company(baseurl,type);
        }
	     

    };
}();
