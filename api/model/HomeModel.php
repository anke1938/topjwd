<?php
class HomeModel{
	var $dao;

	function __construct(){
		require_once('./class/DataAccess.php');
		$this->dao = new DataAccess();
	}

	private function getIP(){
		$ip = "0.0.0.0";

		if (getenv("HTTP_CLIENT_IP"))
			$ip = getenv("HTTP_CLIENT_IP");
		else if(getenv("HTTP_X_FORWARDED_FOR"))
			$ip = getenv("HTTP_X_FORWARDED_FOR");
		else if(getenv("REMOTE_ADDR"))
			$ip = getenv("REMOTE_ADDR");
		else
			$ip = "0.0.0.0";

		return $ip;
	}
	
	function getNews(){
		$res1 = $this->dao->query("select id,title,sub_title from sdb_static_article where article_type='3' and displayed='1' order by top desc,create_time desc limit 10;",array());

		$res2 = $this->dao->query("select id,title,sub_title from sdb_static_article where article_type='2' and displayed='1' order by top desc,create_time desc limit 10;",array());

		$res3 = $this->dao->query("select id,title,sub_title from sdb_static_article where article_type='4' and displayed='1' order by top desc,create_time desc limit 10;",array());
		
		return array("result"=>"success","news1"=>$res1,"news2"=>$res2,"news3"=>$res3);
	}
		
	function getMsg($d){
		$id = $d->id;
		$res = $this->dao->query("select title,sub_title,content from sdb_static_article where id=?;",array($id));
		if(count($res)==0){
			return array("result"=>"false");
		}

		return array("result"=>"success","info"=>$res);

	}

}
?>
