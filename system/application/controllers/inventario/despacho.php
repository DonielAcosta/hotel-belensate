<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Despacho extends Controller {
	var $mModulo='Despacho';
	var $titp='Listado Existencia';
	var $tits='Listado Existencia';
	var $url ='inventario/despacho/';
	var $genesal  = true;
	var $_creanfac= false;

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
	}

	function index(){
		$data=array();
		$data['header']  = '';
		$data['content'] = $this->load->view('view_despacho', $data, true );
		$data['footer']  = '';

		$data['script']  = script('jquery-min.js');
		$data['script'] .= phpscript('nformat.js');
		$data['script'] .= script('jquery.bootgrid.min.js');
		$data['script'] .= script('jquery-3.3.1.min.js');
		$data['script'] .= script('bootstrap.min.js');
		$data['script'] .= script('jquery.bootgrid.min.js');
		$data['style']   = style('jquery.bootgrid.min.css');
		
		$data['panel']   = '';
		$data['title']   = heading('Listado Productos');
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
		//$qdb  = $this->db->escape($mid.'%');
		$qdb  = $this->db->escape('%'.$mid.'%');
		$qba  = $this->db->escape($mid);

		$data = '{"current": 1, "rowCount": '.$limite.', "rows":[], "total": 0 }';

		if($mid == false) $mid = 'A';

		if($mid !== false){

			if(strlen($mid) >= 4 ){
				//$fulltext= " OR MATCH(a.descrip) AGAINST (${qba})";
				$fulltext= "WHERE 
                (a.codigo LIKE ${qdb} OR a.barras 
                LIKE ${qdb} OR a.descrip LIKE ${qdb} ) ";

			}else{
				//$fulltext= " a.descrip LIKE ${qdb}";
				$fulltext= "WHERE a.activo='S' AND  a.descrip LIKE ${qdb} ";
			}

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
			SELECT IFNULL((SELECT existen FROM itsinv
                    WHERE alma='0001' AND codigo=a.codigo ),0) as al0001, 
                    IFNULL((SELECT existen FROM itsinv WHERE alma='0007'
                    AND codigo=a.codigo ),0) as al0007, 
                 
                    COALESCE(SUM(d.existen),0) AS existen,
                    a.prov1, a.codigo, 
                    TRIM(a.descrip) AS descrip, a.activo,REPLACE(a.unidad, '¥', 'Ñ') AS unidad,
                    IFNULL((SELECT existen FROM itsinv WHERE alma='8888'
                    AND codigo=a.codigo ),0) as al8888, 
                    IFNULL((SELECT existen FROM itsinv WHERE alma='9999'
                    AND codigo=a.codigo ),0) as al9999, 
                    IFNULL((SELECT existen FROM itsinv WHERE alma='DECA'
                    AND codigo=a.codigo ),0)as aldeca 
                   
			FROM sinv AS a
            JOIN grup AS b ON a.grupo=b.grupo
            JOIN line AS c ON b.linea=c.linea
			LEFT JOIN  itsinv AS d ON d.codigo=a.codigo ${fulltext} ";

			$mSQL .= "
			AND a.activo='S'
			
			AND MID(a.tipo,1,1) IN ('A','F')
			GROUP BY a.codigo
			ORDER BY b.nom_grup LIMIT ${desde}, ${limite}";

			//memowrite($mSQL);

			$retArray = $retorno = array();
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					
				
					$retArray['codigo']    = $row['codigo'];
					
					$retArray['descrip']   = $this->en_utf8($row['descrip']);
					//$retArray['iva']       = nformat($row['precio1'] - $retArray['base1']);     //$row['iva'];
					   //$row['iva'];
					
					$retArray['unidad']    = $this->en_utf8($row['unidad']);
                    
					$retArray['existen']   = $row['existen'];
				    $retArray['activo']   = $row['activo'];
                    $retArray['prov1']   = $row['prov1'];
                    $retArray['al0001']   = $row['al0001'];
                    $retArray['al0007']   = $row['al0007'];
					$retArray['al8888']   = $row['al8888'];
					$retArray['al9999']   = $row['al9999'];
			        $retArray['aldeca']   = $row['aldeca'];
					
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
