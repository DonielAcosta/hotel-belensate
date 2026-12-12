<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Verificador extends Controller {
	var $mModulo='Verificador';
	var $titp='Verificador de precios ';
	var $tits='Verificador de precios';
	var $url ='inventario/verificador/';
	var $genesal  = true;
	var $_creanfac= false;

	function Verificador(){
		parent::Controller();
		$this->load->library('rapyd');
	}

	function index(){
		$data=array();
		$data['header']  = '';
		$data['content'] = $this->load->view('view_verificador', $data, true );
		$data['footer']  = '';

		$data['script']  = script('jquery-min.js');
		$data['script'] .= phpscript('nformat.js');
		$data['script'] .= script('jquery.bootgrid.min.js');
		$data['script'] .= script('jquery-3.3.1.min.js');
		$data['script'] .= script('bootstrap.min.js');
		$data['script'] .= script('jquery.bootgrid.min.js');
		$data['style']   = style('jquery.bootgrid.min.css');
		
		$data['panel']   = '';
		$data['title']   = heading('Verificador de precios');
		$this->load->view('view_ventanasjq', $data);
	}


	function buscasinv(){
		session_write_close();
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('searchPhrase');
		$pagina = $this->input->post('current');
		$limite = $this->input->post('rowCount');

		$desde = ($pagina-1)*$limite;
		$vnega  = trim(strtoupper($this->datasis->traevalor('VENTANEGATIVA')));

		if($mid == false) $mid = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);

		$data = '{"current": 1, "rowCount": '.$limite.', "rows":[], "total": 0 }';

		if($mid == false) $mid = 'A';

		if($mid !== false){

			if(strlen($mid) >= 4 ){
				//$fulltext= " OR MATCH(a.descrip) AGAINST (${qba})";
				$fulltext= "WHERE (a.codigo LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.descrip LIKE ${qdb} ) ";

			}else{
				//$fulltext= " a.descrip LIKE ${qdb}";
				$fulltext= "WHERE a.activo='S' AND e.existen>0 AND a.descrip LIKE ${qdb} ";
			}

			$mSQL = "
			SELECT count(*) registros
			FROM sinv    AS a
			LEFT JOIN barraspos AS b ON a.codigo=b.codigo
			JOIN itsinv  AS e ON a.codigo=e.codigo
			JOIN caub    AS f ON e.alma = f.ubica AND f.tipo='S'
			${fulltext}
			AND a.activo='S'
			AND e.existen>0
			AND MID(a.tipo,1,1)='A'
			";

			$rtotal = $this->datasis->dameval($mSQL);

			$mSQL = "
			SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad,
			a.precio1,precio2,precio3,precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, 0 AS descufijo, c.margen AS dgrupo,0 AS promo, COALESCE(e.existen,0) existen,a.id
			,g.sinv_id,a.base1,a.preciod1
			FROM sinv AS a
			JOIN itsinv         AS e ON a.codigo=e.codigo
			JOIN caub           AS f ON e.alma = f.ubica AND f.tipo='S'
			LEFT JOIN barraspos AS b ON a.codigo=b.codigo
			LEFT JOIN grup      AS c ON a.grupo=c.grupo
			LEFT JOIN sinvfot   AS g ON a.id=g.sinv_id ${fulltext} ";

			$mSQL .= "
			AND a.activo='S'
			AND e.existen>0
			AND MID(a.tipo,1,1)='A'
			GROUP BY a.codigo
			ORDER BY a.descrip LIMIT ${desde}, ${limite}";

			//memowrite($mSQL);

			$retArray = $retorno = array();
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					if($row['descufijo']>0){
						$descufijo=$row['descufijo']/100;
					}elseif($row['promo']>0){
						$descufijo=$row['promo']/100;
					}elseif($row['dgrupo']>0){
						$descufijo=$row['dgrupo']/100;
					}else{
						$descufijo = 0;
					}
					if($descufijo>1) $descufijo = 0;
					$retArray['codigo']    = $row['codigo'];
					$retArray['base1']     = nformat(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
					$retArray['descrip']   = $this->en_utf8($row['descrip']);
					//$retArray['iva']       = nformat($row['precio1'] - $retArray['base1']);     //$row['iva'];
					$retArray['iva']       = nformat($row['precio1'] - $row['base1']);     //$row['iva'];
					$retArray['marca']     = $row['marca'];
					$retArray['unidad']    = $row['unidad'];
					$retArray['precio1']   = nformat($row['precio1']);
					$retArray['precio1bss']= nformat($row['precio1']/1000);
					$retArray['preciod1']  = nformat($row['preciod1']);
					if(empty($row['sinv_id'])){
						$retArray['foto']='N';
					}else{
						$retArray['foto']='S';
					}
					array_push($retorno, $retArray);

				}
				$data = json_encode($retorno);
				$data = '{"current": '.$pagina.', "rowCount": '.$limite.', "rows":'.$data.', "total": '.$rtotal.' }';
			}
		}
		echo $data;
	}

	function en_utf8($str){
		if($this->config->item('charset')=='UTF-8' && $this->db->char_set=='latin1'){
			return utf8_encode($str);
		}else{
			return $str;
		}
	}
}
