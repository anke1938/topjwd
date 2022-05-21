var url="jinweidu_mobile";
mobile_device_detect(url);
function mobile_device_detect(url)
{ 
    var thisOS=navigator.platform; 
    var os=new Array("iPhone","iPod","iPad","android","Nokia","SymbianOS","Symbian","Windows Phone","Phone","Linux armv71","MAUI","UNTRUSTED/1.0","Windows CE","BlackBerry","IEMobile");
 for(var i=0;i<os.length;i++)
    { 
 if(thisOS.match(os[i]))
    {  
 window.location=url;
 } 
 }
  
 //因为相当部分的手机系统不知道信息,这里是做临时性特殊辨认
 if(navigator.platform.indexOf('iPad') != -1)
    {
 window.location=url;
 }
  
 //做这一部分是因为Android手机的内核也是Linux
 //但是navigator.platform显示信息不尽相同情况繁多,因此从浏览器下手，即用navigator.appVersion信息做判断
 var check = navigator.appVersion;
  
 if( check.match(/linux/i) )
     {
  //X11是UC浏览器的平台 ，如果有其他特殊浏览器也可以附加上条件
  if(check.match(/mobile/i) || check.match(/X11/i))
         {
  window.location=url;
  } 
 }
  
 //类in_array函数
 Array.prototype.in_array = function(e)
 {
 for(i=0;i<this.length;i++)
 {
  if(this[i] == e)
  return true;
 }
 return false;
 }
} 

//导航栏
$(function(){
	var isie= $.browser.version;
	if(isie=="8.0" || isie=="6.0"){
		alert("对不起，该网站暂不支持IE8及以下版本浏览器，建议使用其它浏览器访问，谢谢。");
		window.history.go(-1);	
	}
        //导航栏部分
        var storage=window.sessionStorage;
        /*if(storage.getItem('nav')==4||storage.getItem('nav')==3){
                $("div.outer").hide();
        }else{
                $("div.outer").show();
        }*/
        $("a.home_top_bar_left_logo").click(function(){
                storage.setItem('nav',0);
        })
        //$('div.home_view').eq(storage.getItem('nav')).show().siblings().hide();
        //alert(storage.getItem('nav'));
        if(storage.getItem('nav')!=null){
            $('a.home_top_bar_button').eq(storage.getItem('nav')).addClass('tit').siblings().removeClass('tit');
            $('a.home_top_bar_button').eq(storage.getItem('nav')).removeClass('view_text').siblings().addClass('view_text');
        }else{
            $('a.home_top_bar_button').eq(0).addClass('tit').siblings().removeClass('tit');
            $('a.home_top_bar_button').eq(0).removeClass('view_text').siblings().addClass('view_text');
        }
        $("a.home_top_bar_button").click(function(){
                var index=$(this).index();
                storage.setItem('nav',index);
                //$('div.home_view').eq(index).show().siblings().hide();
                $('a.home_top_bar_button').eq(index).addClass('tit').siblings().removeClass('tit');
                $('a.home_top_bar_button').eq(index).removeClass('view_text').siblings().addClass('view_text');
                /*if(index==4||index==3){
                        $("div.outer").hide();
                }else{
                        $("div.outer").show();
                }*/
        })

        //首页
        $(function(){
            $("div.hct_down_div").on("mouseover",function(ev){
                var from=ev.relatedTarget;
                while(from){
                    if(this==from){
                        return false;
                    }
                    from=from.parentNode;
                }
                var index=$(this).index();
                $("var.hct_down_var").stop(true,true).slideUp();
                $("p.hct_down_p").stop(true,true).slideUp();
                $("var.hct_down_var").stop(true,true).eq(index).slideDown(400);
                $("p.hct_down_p").stop(true,true).eq(index).slideDown(400);
            })

            $("div.hct_down_div").on("mouseout",function(ev){
                var to=ev.relatedTarget;
                while(to){
                    if(this==to){
                        return false;
                    }
                    to=to.parentNode;
                }
                var index=$(this).index();
                $("var.hct_down_var").stop(true,true).slideUp();
                $("p.hct_down_p").stop(true,true).slideUp();
            })    
        })

    	//我们
        $(".home_content_us2 img,.home_content_us3 img").click(function(){
            $(".index_mask,.index_identifying_false").show();
            $(".index_img").attr("src",$(this).attr("src"));
            $(".index_mask,.index_identifying_false").click(function(){
                $(".index_mask,.index_identifying_false").hide();
            })
        })
	
});


//大图滚动1
function datugundong(Parents,Parent,P_Child,PC_img,left,right,Btn,Btn_child,stepmax,tm1_time,tm2_time,backcolor){
        var inner=document.getElementById(Parent);
        var outers=document.getElementById(Parents);
        var imgs=document.getElementById(P_Child).getElementsByTagName(PC_img);
        var left=document.getElementById(left);
        var right=document.getElementById(right);
        var lis=document.getElementById(Btn).getElementsByTagName(Btn_child);
        //一张照片的滚动
        var tm1=null,tm2=null,num=0,stepmax,tm1_time,tm2_time,backcolor;
        lis[0].style.background=backcolor;
        clock();
        function move(startpos,endpos){
                clearInterval(tm1);
                var startpos=startpos,endpos=endpos,step=0, everystep=(endpos-startpos)/stepmax;                        
                tm1=setInterval(function(){
                        step++;
                        inner.scrollLeft+=everystep;
                        if (step==stepmax) {clearInterval(tm1);inner.scrollLeft=endpos;};
                },tm1_time)
        }
        //自动滚动
        function clock(){clearInterval(tm2);tm2=setInterval(automove,tm2_time);}
        function automove(){
                num++;
                if (num>=imgs.length) {num=1;inner.scrollLeft=0;}
                else if (num<0) {num=imgs.length-2;inner.scrollLeft=(num+1)*imgs[0].offsetWidth;};
                btncolor();
                move(inner.scrollLeft,num*imgs[0].offsetWidth);
        }
        left.onclick=function(){
                num-=2;clearInterval(tm1);clearInterval(tm2);
                automove();
        }
        right.onclick=function(){
                if (inner.scrollLeft%imgs[0].offsetWidth==0) {
                        clearInterval(tm1);clearInterval(tm2);automove();
                };
        }
        for (var i = 0; i < lis.length; i++) {
                lis[i].onmouseover=function(){
                        for (var i = 0; i < lis.length; i++) {
                                if (this==lis[i]) {
                                        num=i-1;automove();             
                                }
                        }
                        clock();
                }
        };
        function btncolor(){
                for (var i = 0; i < lis.length; i++) {
                        lis[i].style.background='';
                };
                if (num<lis.length) {
                        lis[num].style.background=backcolor;
                }else{
                        lis[0].style.background=backcolor;
                        }
        }
        
        outers.onmouseover=function(){
                clearInterval(tm2);
                right.style.display="block";
                left.style.display="block";        
        }
        outers.onmouseout=function(){
                clock();
                right.style.display="";
                left.style.display="";

        }
}

//动态添加新闻信息
function getNews(){
	var d={};
	send("HomeController","getNews",d,function(e){
		var e = JSON.parse(e);
        var news1 = e.news1;
        var news2 = e.news2;
        var news3 = e.news3;
        for(var i=0;i<news1.length;i++){
			$(".companyNews_line").append("<a href='newsdetail.html?"+news1[i]['id']+"' target='_blank' class='hcnl'><p>"+news1[i]['title']+"</p><span>"+news1[i]['sub_title']+"</span></a>")
		}

		for(var i=0;i<news2.length;i++){
            $(".enterpriseNews_line").append("<a href='newsdetail.html?"+news2[i]['id']+"' target='_blank' class='hcnl'><p>"+news2[i]['title']+"</p><span>"+news2[i]['sub_title']+"</span></a>")
        }

        for(var i=0;i<news3.length;i++){
            $(".consumerWarning_line").append("<a href='newsdetail.html?"+news3[i]['id']+"' target='_blank' class='hcnl'><p>"+news3[i]['title']+"</p><span>"+news3[i]['sub_title']+"</span></a>")
        }
	});
}

