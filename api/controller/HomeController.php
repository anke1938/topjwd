<?php
class HomeController{
	function getNews($d){
		require_once('./model/HomeModel.php');
		$qr_model = new HomeModel();
		return $qr_model->getNews();
	}
	
	function getMsg($d){
		require_once('./model/HomeModel.php');
		$qr_model = new HomeModel();
		return $qr_model->getMsg($d);
	}

}

?>
