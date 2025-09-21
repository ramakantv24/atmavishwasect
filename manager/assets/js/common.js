/**
 * @author Kishor Mali
 */


jQuery(document).ready(function(){
	
	jQuery(document).on("click", ".deleteUser", function(){
		var userId = $(this).data("userid"),
			hitURL = baseURL + "deleteUser",
			currentRow = $(this);
		
		var confirmation = confirm("Are you sure to delete this user ?");
		
		if(confirmation)
		{
			jQuery.ajax({
			type : "POST",
			dataType : "json",
			url : hitURL,
			data : { userId : userId } 
			}).done(function(data){
				console.log(data);
				currentRow.parents('tr').remove();
				if(data.status = true) { alert("User successfully deleted"); }
				else if(data.status = false) { alert("User deletion failed"); }
				else { alert("Access denied..!"); }
			});
		}
	});
	
	jQuery(document).on("click", ".deleteRecord", function(e){
		e.preventDefault();
		var userId = $(this).attr("data-recordId"),
			hitURL = $(this).attr("href"),
			currentRow = $(this);
		var confirmation = confirm("Are you sure to delete this record ?");
		
		if(confirmation)
		{
			jQuery.ajax({
			type : "POST",
			dataType : "json",
			//contentType: "application/json",
			url : hitURL,
			data : { recordId : userId },
			success : function(data){ 
					console.log(data);				
					if(data.status = true) { 
						currentRow.parents('tr').remove();
						alert("Record successfully deleted"); 
					}
					else if(data.status = false) { 
						alert("Record deletion failed"); 
					}
					else { alert("Access denied..!"); }
				}			
			});
		}
	});
	
	
	jQuery(document).on("click", ".searchList", function(){
		
	});
	
});
