<?php
class DataAccess {
	var $dbh;
	var $query;
	var $transing;

	var $host = '59.110.155.156';
	var $dbport = '3693';
	var $dbname = 'sdb';
	var $user = 'app';
	var $passwd = 'pzx1@jwd2016';

	function __construct(){
		$this->dbh = new PDO("mysql:host=$this->host;port= $this->dbport;dbname=$this->dbname", "$this->user", "$this->passwd");
		$this->dbh->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
		$this->dbh->exec("set names 'utf8'");
		$this->transing = false;
	}

	function __destruct(){
		$this->dbh = null;
	}

	function begin(){
		$this->dbh->exec("begin");
		$this->transing = true;	
	}

	function commit(){
		$this->dbh->exec("commit");
		$this->transing = false;
	}

	function query($sql,$args){
		$stmt = $this->dbh->prepare($sql);
		if(!$stmt){
			if($this->transing){
				$this->dbh->exec("rollback");
				$this->transing = false;
			}
			throw new Exception("sql syntax error $sql");
		}
		$exeres = $stmt->execute($args);
		if ($exeres) {
			$res = $stmt->fetchAll(PDO::FETCH_ASSOC);
			return $res;
		}else{
			if($this->transing){
				$this->dbh->exec("rollback");
				$this->transing = false;
			}
			throw new Exception("dbh error");
		}
	}

	function exec($sql,$args){
		$stmt = $this->dbh->prepare($sql);
		if(!$stmt){
			if($this->transing){
				$this->dbh->exec("rollback");
				$this->transing = false;
			}
			throw new Exception("sql syntax error $sql");
		}
		$exeres = $stmt->execute($args);
		if ($exeres) {
			return $this->dbh->lastInsertId();
		}else{
			if($this->transing){
				$this->dbh->exec("rollback");
				$this->transing = false;
			}
			throw new Exception("dbh error");
		}
	}
}
?>
