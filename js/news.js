var id;

$(function(){
	var url=window.location.href;
	id = url.split('?')[1];

	
        var storage=window.sessionStorage;
        $("a.home_top_bar_right_more").click(function(){
                storage.setItem('nav',3);
        })
        $("a.home_top_bar_left_logo").click(function(){
                storage.setItem('nav',0);
        })
	
	getMsg();
});

function getMsg(){
	var d={};
	d.id=id;
	send("HomeController","getMsg",d,function(e){
		e=JSON.parse(e);
		if(e.result=="false"){
			alert("信息不存在");
			window.close();
		}
		$("#title").html(e.info[0]['title']);
		$("#time").html(e.info[0]['sub_title']);
		$(".news_text").val(e.info[0]['content']);
		if($("#title").html()=="中国国际投资促进会生态农牧产业投资专业委员会在哈成立"){
			$(".companyNews_details p").show();
			$(".companyNews_details textarea").css("height","57rem");
			$(".companyNews_details img").attr("src","res/news1.JPG");
			$(".companyNews_details h3").html("金维度公司被邀参加首届中国农牧产业投资促进高峰论坛暨中国国际投资促进会生态农牧产业投资专业委员会成立大会，并被选为委员会副理事长单位。上图为金维度CEO在会上发言。");
		}else if($("#title").html()=="2016《中国反侵权假冒年度报告》发布会"){
			$(".companyNews_details p").show();
			$(".companyNews_details textarea").css("height","135rem");
			$(".companyNews_details img").attr("src","res/news2.JPG");
			$(".companyNews_details h3").html("金维度公司受邀参加");
		}else{
			$(".companyNews_details p").hide();
			$(".companyNews_details textarea").css("height","51rem");
		}
	});



}
