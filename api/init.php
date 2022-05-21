<?php
if(!isset($_POST["s"]) || strlen($_POST["s"]) != 65*2){
	echo json_encode(array("result"=>"fail","info"=>"Init Fail"));
	exit();
}

$valid = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P',  
	'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', 'a', 'b', 'c', 'd', 'e', 'f',  
	'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v',  
	'w', 'x', 'y', 'z', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '$', '*', '@');
$a = array();
$i = 0;
$index = $_POST["s"];
for($i=0;$i<65*2;$i+=2){
	$a[] = $valid[intval($index[$i].$index[$i+1])];
}

if(!isset($_SESSION)) session_start();
$_SESSION["alphabet"] = json_encode($a);

echo json_encode(array("result"=>"success","info"=>"Init OK"));
?>
