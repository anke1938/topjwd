<?php
error_reporting(E_ERROR|E_PARSE);
function resizeImage($im,$maxwidth,$maxheight,$name,$filetype){
	$pic_width = imagesx($im);
	$pic_height = imagesy($im);

	if(($maxwidth && $pic_width > $maxwidth) || ($maxheight && $pic_height > $maxheight)){
		if($maxwidth && $pic_width>$maxwidth){
			$widthratio = $maxwidth/$pic_width;
			$resizewidth_tag = true;
		}

		if($maxheight && $pic_height>$maxheight){
			$heightratio = $maxheight/$pic_height;
			$resizeheight_tag = true;
		}

		if($resizewidth_tag && $resizeheight_tag){
			if($widthratio<$heightratio)
				$ratio = $widthratio;
			else
				$ratio = $heightratio;
		}

		if($resizewidth_tag && !$resizeheight_tag)
			$ratio = $widthratio;
		if($resizeheight_tag && !$resizewidth_tag)
			$ratio = $heightratio;

		$newwidth = $pic_width * $ratio;
		$newheight = $pic_height * $ratio;

		if(function_exists("imagecopyresampled")){
			$newim = imagecreatetruecolor($newwidth,$newheight);//PHP系统函数
			imagecopyresampled($newim,$im,0,0,0,0,$newwidth,$newheight,$pic_width,$pic_height);//PHP系统函数
		}else{
			$newim = imagecreate($newwidth,$newheight);
			imagecopyresized($newim,$im,0,0,0,0,$newwidth,$newheight,$pic_width,$pic_height);
		}

		$name = $name.".".$filetype;
		imagejpeg($newim,$name);
		imagedestroy($newim);
	}else{
		$name = $name.".".$filetype;
		imagejpeg($im,$name);
	}
}

if(!isset($_SESSION)) session_start();
if(!isset($_SESSION["sdb_user_id"])){
	echo json_encode(array("result"=>"fail","info"=>"请先登录"));
	exit();
}

$fileElementName = "file";
$info = "";
$result = "";
$full_path = '';
$file_name = "";
$p_folder = $_GET["folder"];
$p_name = "";

if(!empty($_FILES[$fileElementName]['error']))
{
	$reuslt = 'fail';
	switch($_FILES[$fileElementName]['error']){
	case '1':
	case '2':
		$info = '图片尺寸过大';
		break;
	case '3':
		$info = 'error';
		break;
	case '4':
		$info = '请选择一个文件';
		break;
	case '6':
		$info = 'missing folder';
		break;
	case '7':
		$info = 'fail';
		break;
	case '8':
		$info = 'invalid extension';
		break;
	default:
		$info = 'unknow error';
	}
} else if(empty($_FILES[$fileElementName]['tmp_name']) || $_FILES[$fileElementName]['tmp_name'] == 'none'){
	$result = 'fail';
	$info = '请选择一个文件';
} else {
	$file_name = $_FILES[$fileElementName]['name'];
	$file_name_arr = explode('.',$file_name);
	if(count($file_name_arr) != 2){
		$result = 'fail';
		$info = '文件名不合法';
	}else{
		try{
			$path = $_FILES[$fileElementName]['tmp_name'];

			$new_path = 'res/'.$p_folder.'/';
			$file_name_arr = explode('.',$file_name);
			$p_name = $_SESSION["sdb_user_id"]."-".date("YmdHis")."-".(mt_rand(0,9999));
			$p_tail = $file_name_arr[1];
			$file_name = 'orig-'.$p_name.".".$file_name_arr[1];
			$full_path = $new_path.$file_name;
			move_uploaded_file($path,'../../'.$full_path);

			$maxwidth = "600";
			$maxheight = "400";
			switch($p_tail){
			case "jpg":
			case "jpeg":
				$im = imagecreatefromjpeg('../../'.$full_path);
				break;
			case "png":
				$im = imagecreatefrompng('../../'.$full_path);
				break;
			case "gif":
				$im = imagecreatefromgif('../../'.$full_path);
				break;
			default :
			}

			$exif = exif_read_data('../../'.$full_path);

			if(!empty($exif['Orientation'])) {
				switch($exif['Orientation']) {
				case 8:
					$im = imagerotate($im,90,0);
					break;
				case 3:
					$im = imagerotate($im,180,0);
					break;
				case 6:
					$im = imagerotate($im,-90,0);
					break;
				}
			}

			resizeImage($im,$maxwidth,$maxheight,"../../res/$p_folder/$p_name",$p_tail);

			$result = 'success';
			$info = '上传成功';
		}catch(Exception $e){
			$result = 'fail';
			$info = 'Exception Occur';
		}
	}
}	
echo json_encode(array('result'=>$result,'info'=>$info,'path'=>str_replace("orig-","",$full_path),'file_name'=>str_replace("orig-","",$file_name)));
?>
