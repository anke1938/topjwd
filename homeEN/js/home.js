//nav
$(function(){
	var isie= $.browser.version;
	if(isie=="8.0" || isie=="6.0"){
		alert("对不起，该网站暂不支持IE8及以下版本浏览器，建议使用其它浏览器访问，谢谢。");
		window.history.go(-1);		
	}
        //nav
        var storage=window.sessionStorage;
        $("a.home_top_bar_left_logo").click(function(){
                storage.setItem('navEN',0);
        })
        //$('div.home_view').eq(storage.getItem('navEN')).show().siblings().hide();
        if(storage.getItem('navEN')!=null){
            $('a.home_top_bar_button').eq(storage.getItem('navEN')).addClass('tit').siblings().removeClass('tit');
            $('a.home_top_bar_button').eq(storage.getItem('navEN')).removeClass('view_text').siblings().addClass('view_text');
        }else{
            $('a.home_top_bar_button').eq(0).addClass('tit').siblings().removeClass('tit');
            $('a.home_top_bar_button').eq(0).removeClass('view_text').siblings().addClass('view_text');
        }
        $("a.home_top_bar_button").click(function(){
                var index=$(this).index();
                storage.setItem('navEN',index);
                //$('div.home_view').eq(index).show().siblings().hide();
                $('a.home_top_bar_button').eq(index).addClass('tit').siblings().removeClass('tit');
                $('a.home_top_bar_button').eq(index).removeClass('view_text').siblings().addClass('view_text');
        })
});

//partners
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

//our team
$(function(){
    $(".home_content_us2 img,.home_content_us3 img").click(function(){
        $(".index_mask,.index_identifying_false").show();
        $(".index_img").attr("src",$(this).attr("src"));
        $(".index_mask,.index_identifying_false").click(function(){
            $(".index_mask,.index_identifying_false").hide();
        })
    })   
})


//scroll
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

