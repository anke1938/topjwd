var global_url;

function send(c,f,date,fun){
	var arr=new Array();
	arr[0]=c;
	arr[1]=f;
	arr[2]=date;

	
	var json=JSON.stringify(arr);

	$.ajax({
		type:"POST",
		url:"api/foo.php",
		dataType : "text",
		data : "s=" +json,
		success :function(res){
			console.log(res)
			fun(res);
		},
		error:function(){
			//alert("error");
		}
		
	});
}


	
