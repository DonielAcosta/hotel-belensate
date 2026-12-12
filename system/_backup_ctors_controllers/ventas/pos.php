<?php
class Pos extends Controller {

	var $url     = 'ventas/pos/';

	function Pos(){
		parent::Controller();
		$this->datasis->modulo_id(148,1);
	}

	function index(){
		$data = array();
		$data['content'] = array();
		$this->load->view('view_posfac', $data);
	}

	function gnfiscal(){
		$tipo_doc  = $this->input->post('tipo_doc');
		$numero    = $this->input->post('numero');
		$nfiscal   = $this->input->post('nfiscal');
		$maqfiscal = $this->input->post('maqfiscal');

		if(($tipo_doc=='F' || $tipo_doc='D') && !empty($nfiscal)){
			$dbtipo_doc  = $this->db->escape($tipo_doc);
			$dbnumero    = $this->db->escape($numero);
			$dbnfiscal   = $this->db->escape($nfiscal);
			$dbmaqfiscal = $this->db->escape($maqfiscal);

			$mSQL = "UPDATE sfac SET nfiscal=${dbnfiscal}, maqfiscal=${dbmaqfiscal} WHERE numero=${dbnumero} AND tipo_doc=${dbtipo_doc}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'pos'); }
		}

	}

	function ajaxspre(){
		$mid   = $this->input->post('q');
		$data = '[{ }]';

		$comodin= $this->datasis->traevalor('COMODIN');
		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}

		if($mid !== false){
			$ww='';
			if(preg_match('/^[0-9]*$/',$mid)>0){
				$ww = "a.numero LIKE '%$mid%'";
			}else{
				$ww = "b.nombre LIKE '%$mid%'";
			}

			$retorno = array();
			$mSQL="SELECT a.id,a.numero, a.totalg, a.cod_cli, TRIM(LOWER(b.nombre)) AS nombre, b.rifci, a.usuario, a.tipo_doc, a.fecha
					FROM  spre AS a
					JOIN  scli AS b ON a.cod_cli=b.cliente
					WHERE ${ww}
					ORDER BY numero DESC LIMIT 200";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$retArray = array();
				foreach($query->result_array() as $row){
					$retArray['label']   = $this->en_utf8($row['numero'].'-'.$row['nombre'].' '.$row['totalg'].' Bs.');
					$retArray['id']      = intval($row['id']);
					$retArray['cod_cli'] = $row['cod_cli'];
					$retArray['rifci']   = $row['rifci'];
					$retArray['nombre']  = $this->en_utf8(ucwords($row['nombre']));
					$retArray['totalg']  = $row['totalg'];
					$retArray['usuario'] = trim($row['usuario']);
					$retArray['numero']  = $row['numero'];
					$retArray['value']   = $row['numero'];
					array_push($retorno, $retArray);
				}
			}
			echo json_encode($retorno);
			return true;
		}
		echo $data;
	}

	function ajaxpfac(){
		$mid   = $this->input->post('q');
		$data = '[{ }]';

		$comodin= $this->datasis->traevalor('COMODIN');
		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}

		if($mid !== false){
			$ww='';
			if(preg_match('/^[0-9]*$/',$mid)>0){
				$ww = "a.numero LIKE '%$mid%'";
			}else{
				$ww = "b.nombre LIKE ".$this->db->escape('%'.$mid.'%');
			}

			$retorno = array();
			$mSQL="SELECT a.id,a.numero, a.status, a.totalg, a.cod_cli, TRIM(LOWER(b.nombre)) AS nombre, b.rifci, a.usuario, a.fecha
					FROM  pfac AS a
					JOIN  scli AS b ON a.cod_cli=b.cliente
					WHERE ${ww} AND a.status IN ('P','B')
					ORDER BY numero DESC LIMIT 200";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$retArray = array();
				foreach($query->result_array() as $row){
					$retArray['label']   = $row['status'].$this->en_utf8($row['numero'].'-'.$row['nombre'].' '.$row['totalg'].' Bs.');
					$retArray['id']      = intval($row['id']);
					$retArray['cod_cli'] = $row['cod_cli'];
					$retArray['rifci']   = $row['rifci'];
					$retArray['nombre']  = $this->en_utf8(ucwords($row['nombre']));
					$retArray['totalg']  = $row['totalg'];
					$retArray['usuario'] = trim($row['usuario']);
					$retArray['numero']  = $row['numero'];
					$retArray['value']   = $row['numero'];
					array_push($retorno, $retArray);
				}
			}
			echo json_encode($retorno);
			return true;
		}
		echo $data;
	}

	function ajaxsfac(){
		$mid   = $this->input->post('q');
		$data = '[{ }]';
		if($mid !== false){
			$ww='';
			if(preg_match('/^[0-9]*$/',$mid)>0){
				$ww = "a.numero LIKE '%$mid%'";
			}else{
				$ww = "b.nombre LIKE ".$this->db->escape('%'.$mid.'%');
			}

			$vreduiva = $this->datasis->traevalor('REDUIVA');
			$retArray = $retorno = array();

			$mSQL="SELECT a.numero, a.totalg, a.totals, a.cod_cli, TRIM(b.nombre) AS nombre, TRIM(b.rifci) AS rifci, b.tipo, b.dire11 AS direc,a.fecha,vd,a.almacen, b.tiva, a.reduiva
				FROM  sfac AS a
				JOIN  scli AS b ON a.cod_cli=b.cliente
				WHERE a.tipo_doc IN ('F','X') AND a.referen<>'P' AND a.manual<>'S' AND ${ww}
				ORDER BY numero DESC LIMIT 15";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']   = $this->en_utf8($row['numero'].'-'.$row['nombre'].' '.$row['totalg'].' Bs.');
					$retArray['value']   = $row['numero'];
					$retArray['cod_cli'] = $row['cod_cli'];
					$retArray['rifci']   = $row['rifci'];
					$retArray['fecha']   = $row['fecha'];
					$retArray['tipo']    = $row['tipo'];
					$retArray['direc']   = $this->en_utf8(trim($row['direc']));
					$retArray['nombre']  = $this->en_utf8(trim($row['nombre']));
					$retArray['totalg']  = $row['totalg'];
					$retArray['vd']      = $row['vd'];
					$retArray['almacen'] = $row['almacen'];
					$retArray['tiva']    = $row['tiva'];
					$retArray['totals']  = $row['totals'];
					$retArray['numero']  = $row['numero'];
					if($vreduiva=='S'){
						$retArray['reduiva'] = $row['reduiva'];
					}else{
						$retArray['reduiva'] = 0;
					}
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
	}


	function ajaxfacclis(){
		$usr   = $this->secu->usuario();
		$dbusr = $this->db->escape($usr);
		$retorno = array('sfac'=>array(), 'scli'=>array());
		$mSQL="SELECT a.id,a.numero, a.totalg, a.cod_cli, TRIM(LOWER(b.nombre)) AS nombre, b.rifci, a.usuario, a.nfiscal, a.tipo_doc
				FROM  sfac AS a
				JOIN  scli AS b ON a.cod_cli=b.cliente
				WHERE a.referen<>'P' AND a.tipo_doc<>'X' AND a.manual<>'S' AND fecha=CURDATE() AND (a.usuario=${dbusr} OR TRIM(a.nfiscal)='')
				ORDER BY numero DESC LIMIT 10";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$retArray = array();
			foreach( $query->result_array() as  $row ) {
				$retArray['id']      = intval($row['id']);
				$retArray['cod_cli'] = $row['cod_cli'];
				$retArray['rifci']   = $row['rifci'];
				$retArray['nombre']  = $this->en_utf8(ucwords($row['nombre']));
				$retArray['totalg']  = $row['totalg'];
				$retArray['control'] = trim($row['nfiscal']);
				$retArray['numero']  = trim($row['numero']);
				$retArray['tipo']    = ($row['tipo_doc']=='F')? 'Fac':'Dev';
				array_push($retorno['sfac'], $retArray);
			}
		}

		//$mSQL="SELECT id, TRIM(LOWER(nombre)) AS nombre, rifci, cliente AS cod_cli
		//		FROM  scli
		//		WHERE modifi>=CURDATE() AND usuario=${dbusr}
		//		ORDER BY hora DESC LIMIT 10";
		//$query = $this->db->query($mSQL);
		//if($query->num_rows() > 0){
		//	$retArray = array();
		//	foreach( $query->result_array() as  $row ) {
		//		$retArray['id']      = intval($row['id']);
		//		$retArray['cod_cli'] = $row['cod_cli'];
		//		$retArray['rifci']   = $row['rifci'];
		//		$retArray['nombre']  = $this->en_utf8(ucwords($row['nombre']));
		//		array_push($retorno['scli'], $retArray);
		//	}
		//}

		echo json_encode($retorno);
	}

	function en_utf8($str){
		return (preg_match('//u', $str))? $str : utf8_encode($str);
	}
}
