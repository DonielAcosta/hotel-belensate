<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Sclisprvfix extends Controller{

	var $slilimit=200;

	function __construct(){
		parent::__construct();
		if(!$this->secu->es_shell()){
			if(!$this->datasis->essuper()) show_404();
		}
	}

	function index(){

	}

	function sprv(){
		$campos=$this->db->list_fields('sprv');
		if(!in_array('chequeado',$campos)){
			$mSQL = "ALTER TABLE `sprv` ADD COLUMN `chequeado` DATETIME NULL DEFAULT NULL";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('chkstatus',$campos)){
			$mSQL = "ALTER TABLE `sprv` ADD COLUMN `chkstatus` CHAR(1) NULL DEFAULT 'P' COMMENT 'Chequeado Aprobado Desaprobado Pendiente'";
			$this->db->simple_query($mSQL);
			$mSQL = "UPDATE sprv SET chkstatus='A' WHERE chequeado IS NOT NULL";
			$this->db->simple_query($mSQL);
		}

		$dhcheck = $this->db->escape(date('Y-m-d H:i:s', mktime(0,0,0,date('n')-3)));

		$mSQL = "SELECT id,nombre,nomfis,rif AS rifci FROM sprv
		WHERE (chequeado IS NULL OR chequeado < ${dhcheck}) AND chkstatus<>'D'
			AND proveed NOT IN ('UTILI','PHAB','IVA','REIVA','RETEN','LPH')";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$rif = trim($row->rifci);
			if(preg_match("/(^[VEJG][0-9]{9}$)/", $rif)>0){
				$rt  = $this->_crif($rif);
				$id = intval($row->id);
				if(!$rt['error']){
					$nf = trim($row->nomfis);

					$data = array();
					if(empty($nf)){
						$data['nomfis'] = $rt['nombre'];
					}
					$data['chkstatus'] ='A';
					$data['tiva']     = $rt['tiva'];
					$data['reteiva']  = $rt['tasa'];
					$data['chequeado']= date('Y-m-d H:i:s');

					$sql = $this->db->update_string('sprv', $data, "id=${id}");
					$this->db->simple_query($sql);
				}else{
					if($rt['msj']!='RND'){
						$data= array('chkstatus' => 'D');
						$sql = $this->db->update_string('sprv', $data, "id=${id}");
						$this->db->simple_query($sql);
					}
				}
			}
		}
	}


	function club(){
		$campos=$this->db->list_fields('club');

		$mSQL = "
			SELECT a.cod_tar, a.nombre, a.nomfis, a.cedula
			FROM club a LEFT JOIN clubchk b ON a.cod_tar = b.cod_tar
			WHERE b.cedula IS NULL AND mid(a.cedula,1,1) in ('J','G')
			LIMIT 50";

		$query = $this->db->query($mSQL);

		foreach($query->result() as $row){
			$rif = trim($row->rifci);
			if(preg_match("/(^[VEJG][0-9]{9}$)/", $rif)>0){
				$rt  = $this->_crif($rif);
				if(!$rt['error']){
					$id = intval($row->id);
					$data = array();
					$data['cedula']    = $rt['rifci'];
					$data['cod_tar']   = $rt['cod_tar'];
					$data['nombre']    = $rt['nombre'];
					$data['chequeado'] = date('Y-m-d H:i:s');

					$this->db->delete('clubchk',array('cod_tar'=>$cod_tar));
					$sql = $this->db->insert('clubchk', $data);
					$this->db->simple_query($sql);
				}
			}
		}
	}


	function scli(){
		$campos=$this->db->list_fields('scli');
		if(!in_array('chequeado',$campos)){
			$mSQL = "ALTER TABLE `scli` ADD COLUMN `chequeado` DATETIME NULL DEFAULT NULL";
			$this->db->simple_query($mSQL);
		}
		if(!in_array('chkstatus',$campos)){
			$mSQL = "ALTER TABLE `scli` ADD COLUMN `chkstatus` CHAR(1) NULL DEFAULT 'P' COMMENT 'Chequeado Aprobado Desaprobado Pendiente'";
			$this->db->simple_query($mSQL);
			$mSQL = "UPDATE scli SET chkstatus='A' WHERE chequeado IS NOT NULL";
			$this->db->simple_query($mSQL);
		}

		$dhcheck = $this->db->escape(date('Y-m-d H:i:s', mktime(0,0,0,date('n')-3)));
		$dhsfacf = $this->db->escape(date('Y-m-d', mktime(0,0,0,date('n'),date('j')-30)));

		$mSQL = "SELECT a.id,a.nombre,a.nomfis,a.rifci
			FROM scli AS a
			JOIN sfac AS b ON a.cliente=b.cod_cli AND b.fecha >= ${dhsfacf}
			WHERE a.chkstatus<>'D' AND (a.chequeado IS NULL OR a.chequeado < ${dhcheck})
				AND a.rifci REGEXP '^[VEJG][0-9]{9}\b*$'
			GROUP BY a.id
			LIMIT ".$this->slilimit;
		$query = $this->db->query($mSQL);
		if($query->num_rows() <= 0){
			$mSQL = "SELECT id,nombre,nomfis,rifci FROM scli
			WHERE chkstatus<>'N' AND (chequeado IS NULL OR chequeado < ${dhcheck})
				AND rifci REGEXP '^[VEJG][0-9]{9}\b*$' LIMIT ".$this->slilimit;
			$query = $this->db->query($mSQL);
		}

		foreach($query->result() as $row){
			$rif = trim($row->rifci);
			if(preg_match("/(^[VEJG][0-9]{9}$)/", $rif)>0){
				$rt  = $this->_crif($rif);
				$id = intval($row->id);
				if(!$rt['error']){
					$nf = trim($row->nomfis);

					$data = array();
					if(empty($nf)){
						$data['nomfis'] = $rt['nombre'];
					}
					$data['tiva']     = $rt['tiva'];
					$data['chkstatus']= 'A';
					$data['chequeado']= date('Y-m-d H:i:s');

					$sql = $this->db->update_string('scli', $data, "id=${id}");
					$this->db->simple_query($sql);
				}else{
					if($rt['msj']!='RND'){
						$data= array('chkstatus' => 'D');
						$sql = $this->db->update_string('scli', $data, "id=${id}");
						$this->db->simple_query($sql);
					}
				}
			}
		}
	}

	function _crif($rif){
		$rt=array(
			'error' =>0,
			'msj'   =>'',
			'nombre'=>'',
			'tasa'  =>75,
			'tiva'  =>'N'
		);

		$url='http://contribuyente.seniat.gob.ve/getContribuyente/getrif?rif='.urlencode(strtoupper($rif));
		$result = @file_get_contents($url);
		if($result===false){
			$rt['error']=1;
			$rt['msj']  ='RND'; //'Recurso no disponible';
		}else{
			$result=str_replace('<rif:' ,'<' ,$result);
			$result=str_replace('</rif:','</',$result);

			if(stripos($result,'450 El Rif del Contribuyente No es')===false && stripos($result,'452 El Contribuyente')===false){
				$xml=@simplexml_load_string($result);
				if($xml){
					$linea = preg_replace('/\(.*\)/', '', $xml->Nombre);
					$agret = $xml->AgenteRetencionIVA;
					$contr = $xml->ContribuyenteIVA;

					if($contr=='SI'){
						$rt['tiva'] = 'C';
					}

					if($agret=='SI'){
						$rt['tiva'] = 'E';
					}

					$rt['nombre'] = $linea;
					$rt['tasa']   = floatval($xml->Tasa);
				}else{
					$rt['error']=1;
					$rt['msj']  ='Contribuyente no encontrado';
				}
			}else{
				$rt['error']=1;
				$rt['msj']  ='Contribuyente no encontrado';
			}
		}
		return $rt;
	}

}
