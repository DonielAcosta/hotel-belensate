<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Consulta1 extends Controller {
	var $mModulo='Verificador';
	var $titp='Verificador de precios ';
	var $tits='Verificador de precios';
	var $url ='inventario/verificador/';
	var $genesal  = true;
	var $_creanfac= false;

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
	}

	function index(){
		$data=array();
		$data['header']  = '';
		$data['content'] = $this->load->view('view_consulta1', $data, true );
		$data['footer']  = '';

		$data['script']  = script('jquery-min.js');
		$data['script'] .= phpscript('nformat.js');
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
			$fulltext= "WHERE (a.codigo LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.descrip LIKE ${qdb} ) ";
			$mSQL = "
			SELECT count(*) registros
			FROM sinv    AS a
			LEFT JOIN barraspos AS b ON a.codigo=b.codigo
			JOIN itsinv  AS e ON a.codigo=e.codigo
			JOIN caub    AS f ON e.alma = f.ubica AND f.tipo='S'
			${fulltext}
			AND a.activo='S'
			AND MID(a.tipo,1,1)='A'
			";

			$rtotal = $this->datasis->dameval($mSQL);

			$mSQL = "
			SELECT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad,
			a.precio1,precio2,precio3,precio4, a.iva,a.tipo,a.peso, a.ultimo, a.pond, a.barras, 
			c.margen AS dgrupo,0 AS promo, COALESCE(a.existen,0) existen,a.id,g.sinv_id, e.alma, a.id
			FROM sinv AS a
			JOIN itsinv         AS e ON a.codigo=e.codigo
			JOIN caub           AS f ON e.alma = f.ubica AND f.tipo='S'
			LEFT JOIN barraspos AS b ON a.codigo=b.codigo
			LEFT JOIN grup      AS c ON a.grupo=c.grupo
			LEFT JOIN sinvfot   AS g ON a.id=g.sinv_id ${fulltext} ";

			$mSQL .= "
			AND a.activo='S'
			AND MID(a.tipo,1,1)='A'
			GROUP BY a.codigo
			ORDER BY a.descrip LIMIT ${desde}, ${limite}";

			//memowrite($mSQL);

			$retArray = $retorno = array();
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$link  = "<a href=\"javascript:void(0);\" onclick=\"window.open('".base_url();
					$link .= "reportes/ver/KARDEXMOV/".$row['id']."', '_blank', 'width=800,height=600,scrollbars=Yes,status=Yes,resizable=Yes,screenx='+((screen.availWidth/2)-400)+',screeny='+((screen.availHeight/2)-300)+'');\" heigth=\"600\">Mov</a>";
					$fact  = "<a href=\"javascript:void(0);\" onclick=\"window.open('".base_url();
					$fact .= "reportes/ver/KARDEXFACT/".$row['id']."', '_blank', 'width=800,height=600,scrollbars=Yes,status=Yes,resizable=Yes,screenx='+((screen.availWidth/2)-400)+',screeny='+((screen.availHeight/2)-300)+'');\" heigth=\"600\">Fac</a>";


					$retArray['codigo']    = $row['codigo'];
					//$retArray['base1']     = nformat(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
					$retArray['descrip']   = $this->en_utf8($row['descrip']);
					$retArray['iva']       = nformat($row['iva']);     //$row['iva'];
					$retArray['marca']     = $row['marca'];
					$retArray['unidad']    = $row['unidad'];
					$retArray['existen']   = nformat($row['existen'],0);
					$retArray['alma']      = $row['alma'];
					$retArray['link']      = $link; 
					$retArray['fact']      = $fact; 
					//$retArray['precio1']   = nformat($row['precio1']);
					//$retArray['precio1bss']= nformat($row['precio1']/1000);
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




	function movimiento(){
		echo 'Fino mano';
	}

	function en_utf8($str){
		if($this->config->item('charset')=='UTF-8' && $this->db->char_set=='latin1'){
			return utf8_encode($str);
		}else{
			return $str;
		}
	}
}
