<?php
	$str=$_POST["s"];
	$json=json_decode($str);
	
	$class=$json[0];
	$function = $json[1];
	$date = $json[2];
	

	require_once('controller/'.$class.'.php');
	$class = new ReflectionClass($class);
	$instance = $class->newInstance();
	echo json_encode($instance->$function($date));
	//echo json_encode(array("a"=>"123");



?>
