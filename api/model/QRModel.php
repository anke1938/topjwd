<?php
class QRModel {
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

	function userScan($d){
		$p_hash = $d->p_hash;

		$res = $this->dao->query("select * from sdb_qr_code_det where hash_md5 = ? limit 1;",array($p_hash));
		if(count($res) == 0){
			return array("result"=>"fail",'info'=>"非本平台有效二维码");
		}
		
		$ret = new StdClass();
		$ret->quality_id=$res[0]["related_quality"];
		$prod = $this->dao->query("select bar_code,name,id from sdb_product where id = ? limit 1;",array($res[0]["related_product"]));
		if(count($prod) == 0){
			return array("result"=>"fail",'info'=>"找不到产品信息");
		}
		$ret->prod = $prod[0]["bar_code"];
		$ret->name = $prod[0]["name"];
		$ret->id = $prod[0]["id"];
		
		$ret->img = $this->dao->query("select url from sdb_product_res a,sdb_resource b where a.related_res=b.id and a.related_product=?  order by a.id;",array($prod[0]["id"]));

		$related_qr_code = $res[0]["related_qr_code"];
		$related_channel = $res[0]["related_channel"];
		$related_qr_code_det = $res[0]["id"];
		$ip = $this->getIP();
		$d = date("Y-m-d H:i:s");
		$ip = explode(".",$ip);
		$lng = floatval($ip[0].".".$ip[1]);
		$lat = floatval($ip[2].".".$ip[3]);

		$this->dao->exec("insert into sdb_qr_code_scan_log values (null,?,?,?,?,?,?,?,?,?,?);",array($related_qr_code,$related_channel,$related_qr_code_det,$d,-1,-1,0,$lng,$lat,$d));

		return array("result"=>"success",'info'=>$ret);
	}

	function getProduct($d){
		$id = $d->product_id;
		$ret = new StdClass();
		$ret->img = $this->dao->query("select url from sdb_product_res a,sdb_resource b where a.related_res=b.id and a.related_product=?  order by a.id;",array($id));
		$res = $this->dao->query("select b.name as brand_name,a.name as product_name,a.s_desc as s_desc,a.href as href from sdb_product a,sdb_brand b where a.related_brand = b.id and a.id=?;",array($id));
		$ret->brand_name=$res[0]["brand_name"];
		$ret->product_name=$res[0]["product_name"];
		$ret->s_desc=$res[0]["s_desc"];
		$ret->href=$res[0]["href"];
		
		$res2 = $this->dao->query("select use_id,content,create_time from sdb_comment where product_id=? order by create_time desc;",array($id));
		return array("result"=>"success",'info'=>$ret,'comment'=>$res2);
	}


	function verifyQR($d){
		$p_hash = $d->p_hash;
		$p_secret = $d->p_secret;


		$res = $this->dao->query("select id, used_time,scen_counts from sdb_qr_code_det where hash_md5 = ? and secret_code = ? limit 1;",array($p_hash,$p_secret));
		if(count($res) == 0){
			return array("result"=>"success",'info'=>'非正确验证码',"title"=>"1");
		}
		$id=$res[0]["id"];
		$scen_counts=$res[0]["scen_counts"]+1;

		$d = date("Y-m-d H:i:s");
		$this->dao->exec("update sdb_qr_code_det set used_time = ?,scen_counts = scen_counts+1 where id = ? limit 1;",array($d,$id));
		//$this->dao->exec("insert into sdb_qr_code_scan_log values (null,?,?,?,?,?,?,0,?,?,?);",array($related_qr_code,$related_channel,$related_qr_code_det,$d,-1,-1,$lng,$lat,$d));
		
		return array("result"=>"success",'info'=>'详情点击防伪保障页面查看',"title"=>"0",'scen_counts'=>$scen_counts);
	}

	function getQuality($d){
		$product_id = $d->product_id;
		$type = $d->type;
		$arr=array();
		if($type==1){
			$res= $this->dao->query("select name,quality_type from sdb_quality where id = ? and platform=?;",array($product_id,$type));
			$arr2=array();
			$arr2['name'] = $res[0]['name'];
			$arr2['quality_type']=$res[0]['quality_type'];
			$res3 = $this->dao->query("select val from sdb_quality_row where related_quality=? and s_type='0';",array($product_id));
			for($j=0;$j<count($res3);$j++){
				$arr2['url'][$j] = $this->dao->query("select url from sdb_resource where id=?;",array($res3[$j]['val']));
			}
			$arr[]=$arr2;
			return array('info'=>$arr);
		}
		
		$res = $this->dao->query("select c.id as id,c.name as name,c.quality_type as quality_type from sdb_product a,sdb_product_quality b,sdb_quality c where a.id=b.related_product and c.id = b.related_quality and c.id and a.id=? and c.platform=?;",array($product_id,$type));
		$c = count($res);
		for($i=0;$i<$c;$i++){
			$arr2 = array();
			$arr2['name'] = $res[$i]['name'];
			$arr2['quality_type']=$res[$i]['quality_type'];
			$id = $res[$i]['id'];
			$res3 = $this->dao->query("select val from sdb_quality_row where related_quality=? and s_type='0';",array($id));
			for($j=0;$j<count($res3);$j++){
				$arr2['url'][$j] = $this->dao->query("select url from sdb_resource where id=?;",array($res3[$j]['val']));
			}
			$arr[]=$arr2;
		}
		return array('info'=>$arr);
				
	}

	function insertComment($d){
		$product_id = $d->product_id;
		$content = $d->content;
		$d = date("Y-m-d H:i:s");
		$this->dao->exec("insert into sdb_comment values(null,null,?,?,?,'0');",array($product_id,$content,$d));
		$this->dao->commit();
		
		return array('info'=>"success");		
	}
}
?>
