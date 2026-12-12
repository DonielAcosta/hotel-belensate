<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Prepafactab extends Controller {
	var $mModulo='prepafactab';
	var $titp='Consulta de Pedidos Tablet';
	var $tits='Consulta de Pedidos Tablet';
	var $url ='ventas/prepafactab/';
	var $genesal  = true;
	var $_creanfac= false;
	var $diasde = 15;

	function __construct(){
		parent::__construct();
		$this->datasis->creaintramenu(array('modulo'=>'156','titulo'=>'Monitor de Pedidos Tablet','mensaje'=>'Monitor de Pedidos Tablet','panel'=>'PREPARACION','ejecutar'=>'ventas/prepafactab','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
		$this->load->library('rapyd');
		$this->instalar();
		//$this->datasis->modulo_nombre( 'PREPAFACTAB', $ventana=0 );
	}

	function index(){
		$diasd  = $this->datasis->traevalor('PREPADIASD','Numero de dias maximo para traer pedidos');
		if( $diasd > 0 ) $this->diasde = $diasd;

		$mSQL = "
		SELECT round(sum(d.cana+COALESCE(d.bonifica,0)),0) canat
		FROM itpfac d 
		JOIN pfac a ON a.numero  = d.numa 
		WHERE a.autoriza='S' AND a.fecha >= DATE_ADD(CURDATE(), INTERVAL -15 DAY) AND a.prepara !='S' AND ( a.factura = '' OR a.factura IS NULL ) 
		AND ((a.referen IS NULL OR a.referen='' ) OR (a.referen='P' AND MID(a.observa,1,7) = '#SACS: '))";
		$canatot = $this->datasis->dameval($mSQL);

		$mSQL = "
			SELECT count(*) canti, if(a.piqini > 0, if(a.piqfin>0, 'F','P'),'N') recole
			FROM pfac a
			JOIN scli b ON a.cod_cli = b.cliente
			JOIN zona c ON b.zona  = c.codigo
			WHERE a.autoriza='S' AND a.fecha >= DATE_ADD(CURDATE(), INTERVAL -".$this->diasde." DAY) AND a.prepara !='S' AND ( a.factura = '' OR a.factura IS NULL ) 
			AND ((a.referen IS NULL OR a.referen='' ) OR (a.referen='P' AND MID(a.observa,1,7) = '#SACS: '))
			GROUP BY recole";
		$portipo = $this->datasis->dameareg($mSQL);
		$ptest = '<table width="95%"><tr><td>Desde: '.$this->diasde.' dias</td><td>Total Unidades: '.$canatot.'</td>';
		foreach($portipo AS $ct ){
			$ptest .= '<td> Tipo: '.$ct['recole'].' = '.nformat($ct['canti'],0).'</td>';
		}
		$ptest .= '</tr></table>';
		$data=array();
		$data['header']  = '';//'<meta http-equiv="refresh" content="600" >';
		$data['content'] = $this->load->view('view_prepafactab', $data, true ).$ptest;
		$data['footer']  = '';

		$data['script']  = script('jquery-min.js');
		$data['script'] .= phpscript('nformat.js');
		$data['script'] .= script('jquery.bootgrid.min.js');

		$script = '<script>
		function imprime(num){
			$.post("'.site_url('ventas/prepafactab/ponelote').'/", { numped: num }).done(
				function(data){
					window.open(\''.site_url('formatos/ver/PREPARA/').'/\'+num, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
					$("#tabladata").bootgrid("reload");
			});
		}

		function enpapel(nid){
			$.post("'.site_url('ventas/prepafactab/enpapel').'/"+nid, 
			function( data ) {
				alert( "Cambiado: " + data );
				$("#tabladata").bootgrid("reload");
			});	
		}

		function traeinfo(num){
			window.location.href = "'.site_url('ventas/prepafactab/traeinfo').'/"+num;
		}

		</script>';
		$data['script'] .= $script;
		$data['style']   = style('jquery.bootgrid.min.css');
		$data['panel']   = '';
		$data['title']   = heading('Consulta de Pedidos Dias'.$this->diasde);

		$this->load->view('view_ventanasjq', $data);
	}

	//******************************************************************
	// Pone lotes
	function ponelote(){
		if ( $this->datasis->sidapuede('PREPAFACTAB','MODIFICA%') ){
			$num    = $this->input->post('numped');
			$dbnum  = $this->db->escape(str_pad($num, 8, '0', STR_PAD_LEFT));
			$pfac   = $this->datasis->damereg('SELECT * FROM pfac WHERE id='.$dbnum);
			$numero = $this->db->escape($pfac['numero']);
			$mSQL   = 'SELECT * FROM itpfac WHERE numa='.$numero;
			$query  = $this->db->query($mSQL); 
			if($query->num_rows() > 0){
				foreach ($query->result() as $row){
					$hay = 0;
					if( !empty($row->lote) ){
						// Busca si existe 
						$mSQL  = 'SELECT count(*) FROM lotesinv WHERE lote='.$this->db->escape($row->lote).' AND codigo='.$this->db->escape($row->codigoa).' ';
						$hay   = $this->datasis->dameval($mSQL); 
						if ( $hay == 0){
							$mSQL  = 'SELECT * FROM lotesinv WHERE existen>0 AND codigo='.$this->db->escape($row->codigoa).' ORDER BY vence LIMIT 1';
							$lotes = $this->datasis->damereg($mSQL);
							if ( !empty($lotes) ){
								$mSQL  = 'UPDATE itpfac SET lote="'.$lotes['lote'].'" WHERE id='.$row->id;
								$this->db->query($mSQL);
							} else {
								echo 'Lote no encontrado '.$row->codigoa;
							}
						}
					}
				}
			}
		} else 
			echo 'No tiene acceso a modificar prepafactab';

	}

	//******************************************************************
	//
	function buscapfac(){
		session_write_close();
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('searchPhrase');
		$pagina = $this->input->post('current');
		$limite = $this->input->post('rowCount');
		$sort   = $this->input->post('sort');
		$orden  = ' ORDER BY tomado DESC';

		$diasd  = $this->datasis->traevalor('PREPADIASD','Numero de dias maximo para traer pedidos');
		if( $diasd > 0 ) $this->diasde = $diasd;


		if ( !empty($sort)) {
			$campo = array_keys($sort)[0];
			$valor = $sort[$campo];
			$orden = ' ORDER BY '.$campo.' '.$valor;
		}
		$desde = ($pagina-1)*$limite;

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		if($mid == false){
			$qdb  = '';
			$qba  = '';
		} else {
			$qdb  = $this->db->escape($mid.'%');
			$qba  = $this->db->escape($mid);
		}

		$data = '{"current": 1, "rowCount": '.$limite.', "rows":[], "total": 0 }';

		if($mid == false) $mid = 'A';

		if($mid !== false){
			
			$fulltext= ''; //"WHERE (numero LIKE ${qdb} OR zona LIKE ${qdb} OR a.descrip LIKE ${qdb} ) ";

			$rtotal = 1;
			if ( $qdb == '' )
				$fulltext= "";
			else
				$fulltext= " AND ( a.numero LIKE ${qdb} OR c.nombre LIKE ${qdb} ) ";


			$mSQL = "
			SELECT count(*) numero
			FROM pfac a
			JOIN scli b ON a.cod_cli = b.cliente
			JOIN zona c ON b.zona  = c.codigo
			WHERE a.autoriza='S' AND a.fecha >= DATE_ADD(CURDATE(), INTERVAL -".$this->diasde." DAY) AND a.prepara !='S' AND ( a.factura = '' OR a.factura IS NULL ) 
			AND ((a.referen IS NULL OR a.referen='' ) OR (a.referen='P' AND MID(a.observa,1,7) = '#SACS: '))
			${fulltext}
			";
			$rtotal = $this->datasis->dameval($mSQL);

			$mSQL = "
			SELECT a.numero, a.tomado, a.piquero, a.fecha, a.prepara, b.zona, c.nombre, a.id, a.prepara, a.imprepa, 
			       DATE_FORMAT(fimpre,' %d %I:%i') fimpre, a.hora, a.impfis, 
			       DATE_FORMAT(a.hautoriza,'%d %I:%i') hautoriza,
			      (SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE a.numero=itpfac.numa) cana, 
			      if(a.piqini > 0, if(a.piqfin>0, 'F','P'),'N') recole
			FROM pfac a
			JOIN scli b ON a.cod_cli = b.cliente
			JOIN zona c ON b.zona  = c.codigo
			WHERE a.autoriza='S' AND a.fecha >= DATE_ADD(CURDATE(), INTERVAL -".$this->diasde." DAY) AND a.prepara !='S' AND ( a.factura = '' OR a.factura IS NULL ) 
			AND ((a.referen IS NULL OR a.referen='' ) OR (a.referen='P' AND MID(a.observa,1,7) = '#SACS: '))
			${fulltext}
			${orden} 
			LIMIT ${desde}, ${limite}";

			$retArray = $retorno = array();
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
				
					$num    = "<a href=\"javascript:void(0);\" onclick=\"traeinfo(".$row['numero'].")\">".$row['numero']."</a>";

					$retArray['numero']  = $num;
                    $retArray['tomado']  = $row['tomado'];
                    $retArray['piquero'] = $row['piquero'];
					$retArray['fecha']   = dbdate_to_human($row['fecha']);
					$retArray['hora']    = $row['hora'];
					$retArray['hauto']   = $row['hautoriza'];
					$retArray['fimpre']  = $row['fimpre'];
					$retArray['nombre']  = $row['nombre'];
					$retArray['cana']    = nformat($row['cana'],0);
					$retArray['prepara'] = $row['prepara'];
					$retArray['recole']  = $row['recole'];
					$retArray['imprepa'] = $row['imprepa'];
					
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
				$data = '{"current": '.$pagina.', "rowCount": '.$limite.', "rows":'.$data.', "total": '.$rtotal.' }';
			}
		}
		echo $data;
	}

	//******************************************************************
	//
	function buscasfac(){
		session_write_close();
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('searchPhrase');
		$pagina = $this->input->post('current');
		$limite = $this->input->post('rowCount');
		$sort   = $this->input->post('sort');
		$orden = ' ORDER BY zona';
		if ( !empty($sort)) {
			$campo = array_keys($sort)[0];
			$valor = $sort[$campo];
			$orden = ' ORDER BY '.$campo.' '.$valor;
		}
		$desde = ($pagina-1)*$limite;

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		if($mid == false){
			$qdb  = '';
			$qba  = '';
		} else {
			$qdb  = $this->db->escape($mid.'%');
			$qba  = $this->db->escape($mid);
		}

		if($mid == false) $mid = 'A';

		if($mid !== false){
			
			$fulltext= "WHERE (numero LIKE ${qdb} OR zona LIKE ${qdb} OR a.descrip LIKE ${qdb} ) ";

			$rtotal = 1; //$this->datasis->dameval($mSQL);
			if ( $qdb == '' )
				$fulltext= "";
			else
				$fulltext= " AND ( a.numero LIKE ${qdb} OR c.nombre LIKE ${qdb} ) ";

			$mSQL = "
			SELECT a.tipo_doc, a.numero, a.tomado, a.piquero, a.fecha, a.prepara, b.zona, c.nombre, a.id, a.prepara, a.imprepa, DATE_FORMAT(fimpre,'Dia: %d %I:%i') fimpre, a.hora, 
			(SELECT sum(cana) FROM sitems WHERE a.tipo_doc=sitems.tipoa AND a.numero=sitems.numa) cana, 
			if(a.piqini > 0, if(a.piqfin>0, 'F','P'),'N') recole
			FROM pfac a
			JOIN scli b ON a.cod_cli = b.cliente
			JOIN zona c ON b.zona = c.codigo
			WHERE tipo_doc='F' AND a.fecha >= DATE_ADD(CURDATE(), INTERVAL -".$this->diasde." DAY) AND a.prepara !='S' 
			${fulltext}
			${orden} 
			LIMIT ${desde}, ${limite}";

			$retArray = $retorno = array();
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {

					$retArray['tipo_doc'] = $row['tipo_doc'];
					$retArray['numero']   = $row['numero'];
                    $retArray['tomado']   = $row['tomado'];
                    $retArray['piquero']  = $row['piquero'];
					$retArray['fecha']    = dbdate_to_human($row['fecha']);
					$retArray['hora']     = $row['hora'];
					$retArray['nombre']   = $row['nombre'];
					$retArray['cana']     = nformat($row['cana'],0);
					$retArray['prepara']  = $row['prepara'];
					$retArray['recole']   = $row['recole'];
					$retArray['imprepa']  = $row['imprepa'];
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
				$data = '{"current": '.$pagina.', "rowCount": '.$limite.', "rows":'.$data.', "total": '.$rtotal.' }';
			}
		}
		echo $data;
	}

	//******************************************************************
	// Detalle de pedido
	function traeinfo(){
		$numero   = $this->uri->segment(4);
		$dbusr = $this->db->escape($this->session->userdata('usuario'));

		$mSQL = $this->db->query('SELECT a.numa, a.codigoa, a.desca, TRUNCATE(a.cana,0) cana, 0 as encontrado, a.lote, a.fecha, a.creal
		FROM itpfac a
		JOIN pfac   b ON a.numa = b.numero
		WHERE b.numero = '.$numero. ' 
		ORDER BY a.desca');

        $data = array();
		$tomado  = $this->datasis->dameval('SELECT tomado FROM pfac WHERE numero = '.$numero);
		$piquero = $this->datasis->dameval('SELECT piquero FROM pfac WHERE numero = '.$numero);
		$nombre  = $this->datasis->dameval('SELECT b.us_nombre FROM pfac a JOIN usuario b ON a.piquero = b.us_codigo WHERE a.numero = '.$numero);
		
		if($tomado == 'N'){
			$this->db->query('UPDATE pfac SET piqini  = NOW() WHERE numero =   '.$numero);
			$this->db->query('UPDATE pfac SET tomado  = "S" WHERE numero =   '.$numero);
		}
		
		if ($tomado !=='C' || $piquero == '') {
			$this->db->query('UPDATE pfac SET piquero ='.$dbusr.' WHERE numero = '.$numero);
			$salida ="
				<table width='100%'>
					<tr>
						<td style='height:20px;text-align:center;font-size:16pt;background:#2067B5;color:white;'><strong>Detalle de pedido</strong></td>
					</tr>
				</table>
				<h4 style='text-align: center;'>Cerrar el pedido solo cuando se hayan verificado las unidades</h4>
				<div style = 'margin:8px'>
				<div style= 'background: #ffffff'>
				<table width='100%' class='table table-condensed table-hover table-striped'>
					<tr>
						<th style = 'text-align: left; font-size: 12px;'>Numero</th>
						<th style = 'text-align: left; font-size: 12px;'>Codigo</th>
						<th style = 'text-align: left; font-size: 12px;'>Descrip</th>
						<th style = 'text-align: left; font-size: 12px;'>Cantidad</th>
						<th style = 'text-align: left; font-size: 12px;'>Encontrado</th>
						<th style = 'text-align: left; font-size: 12px;'>Lote</th>
						<th style = 'text-align: left; font-size: 12px;'>Fecha</th>
						<th style = 'text-align: left; font-size: 12px;'></th>
					</tr>";
			$i = 0;
			if ($mSQL->num_rows() > 0) {
				foreach( $mSQL->result_array() as  $row ) {
					$salida .= "<tr>";
					$salida .= "<td style='font-size:11px;'><input type = 'hidden' value = '".$row['numa']."' id = 'num'>".$row['numa']. "</td>";
					$salida .= "<td style='font-size:11px;'><input type = 'hidden' value ='".$row['codigoa']."' id = 'codigo".$i."'>".$row['codigoa']. "</td>";
					$salida .= "<td style='font-size:11px;'>".$row['desca']. "</td>";
					$salida .= "<td style='font-size:11px;'>".$row['cana']. "</td>";
					$salida .= "<td style='font-size:11px;'> 
                    <input type='text' pattern=\"[0-9]*\" inputmode=\"numeric\" onchange=\"enviar($('#cantidad".$i."').val(), '".$row['codigoa']."', $('#num').val())\" id ='cantidad".$i."' style='width:50px' value='".$row['creal']."' min='0' max='".$row['cana']."'></td>";
					$salida .= 
					"<td style='font-size:11px;'>";
						$mSQL = 'SELECT lote, CONCAT(lote," ",vence," ",existen) descrip FROM lotesinv WHERE codigo='.$this->db->escape($row['codigoa']).' ORDER BY vence DESC';
						$opti = $this->datasis->llenaopciones($mSQL, false, 'l'.$row['codigoa'].'" onchange="lote(this,|'.$row['codigoa'].'|,|'.$row['numa'].'|)','', array(), 'N');
						$opti = str_replace('"',"'",$opti);
						$opti = str_replace('|','"',$opti);
						$salida .= "\n".$opti."\n"; 
					$salida .= "
					</td>";

					$salida .= "<td style = 'font-size:11px;'>".$row['fecha']. "</td>";
					$salida .= "</tr>";
                    $i++;
				}
				//$this->db->query('UPDATE itpfac SET lote ='.. ' WHERE codigoa ='.$row['codigoa']);
				$salida .= "</table>
				</div>
				<input type = 'submit' value = 'Cerrar' style = 'margin-top:5px; float:right; align:right; padding: 1px' onclick = \"cerrar($('#num').val())\">
				<input type = 'submit' value = 'Regresar' style = 'margin-top:5px; padding: 1px' onclick = \"regresar()\">";
			}
			//echo $salida;
		}elseif($tomado == 'C'){
			$salida = '<h2>Este pedido ya ha cerrado por '.$nombre. '('.$piquero.')'.', por favor seleccione otro.</h2>';
			//echo $salida;
		}else{
			$salida = '<h2>Este pedido ya ha sido tomado por '.$nombre. '('.$piquero.')'.', por favor seleccione otro.</h2>';
			//echo $salida;
		}

		$data=array();
		$data['header']  = '';//'<meta http-equiv="refresh" content="600" >';
		$data['content'] = $salida;
		$data['footer']  = '';

		$data['script']  = script('jquery-min.js');
		$data['script'] .= phpscript('nformat.js');
		$data['script'] .= script('jquery.bootgrid.min.js');

		$script ="
		<script src='/proteoerp/assets/default/script/jquery-min.js' type='text/javascript' charset='UTF-8'></script>
		<script src='/proteoerp/recursos/scripts/nformat.js' type='text/javascript' charset='UTF-8'></script>
		<script src='/proteoerp/assets/default/script/jquery.bootgrid.min.js' type='text/javascript' charset='UTF-8'></script>";

		$script ="
		<script>
			function cerrar(num, lote){
				$.post('".site_url('ventas/prepafactab/cerrar')."/',{ numero: num}).done( 
					function(data){
						alert('Pedido Cerrado');
						$('#tabladata').bootgrid('reload');
						window.location.replace('".site_url('ventas/prepafactab')."');
				});
			}
		
			function enviar(cantidad, codigo, num){
				$.post('".site_url('ventas/prepafactab/enviar')."/',{ cana: cantidad, cod: codigo, numa: num});
			}

			function lote(este, codigo, numero){
				$.post('".site_url('ventas/prepafactab/lotes')."/',{ lote: este.value, cod: codigo, numa: numero});
			}

			function regresar(){
				window.location.replace('".site_url('ventas/prepafactab')."');
				
			}
		
		</script>";

		$data['script'] .= $script;
		$data['style']   = style('jquery.bootgrid.min.css');
		$data['panel']   = '';
		$data['title']   = heading('Detalle de Pedidos');

		$this->load->view('view_ventanasjq', $data);

	}

	//******************************************************************
	//
    function cerrar(){

		$newURL = site_url().'ventas/prepafactab';
        $num = $this->input->post('numero');

        $this->db->query('UPDATE pfac SET tomado = "C" WHERE numero ='.$num);
        $this->db->query('UPDATE pfac SET piqfin = NOW() WHERE numero ='.$num);

		
		
        
    }

	//******************************************************************
	// Cambia la cantidades
    function enviar(){
        $cod  = $this->db->escape($this->input->post('cod'));
        $cana = $this->input->post('cana');
        $numa = $this->db->escape($this->input->post('numa'));
        $this->db->query('UPDATE itpfac SET creal ='.$cana.' WHERE numa ='. $numa.' AND codigoa ='. $cod);
    }

	//******************************************************************
	// Cambia lote
    function lotes(){
        $cod  = $this->db->escape($this->input->post('cod'));
        $lote = $this->db->escape($this->input->post('lote'));
        $numa = $this->input->post('numa');
        $this->db->query('UPDATE itpfac SET lote ='.$lote.' WHERE numa ='. $numa.' AND codigoa ='. $cod);
        echo 'Lote cambiado';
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

	//******************************************************************
	// Instalar
	function instalar(){
		
		$campos = array();
		$fields  = $this->db->field_data('pfac');
		$fields2 = $this->db->field_data('itpfac');

		foreach ($fields as $field){
			$campos[]=$field->name;
		}

		foreach ($fields2 as $field2){
			$campos2[]=$field2->name;
		}

		if(!in_array('creal',    $campos2)) $this->db->query('ALTER TABLE itpfac ADD COLUMN creal     DECIMAL(12,3) NULL DEFAULT NULL');
		if(!in_array('tomado',   $campos))  $this->db->query('ALTER TABLE pfac   ADD COLUMN tomado    VARCHAR(1) NULL DEFAULT "N" COLLATE "utf8_general_ci"');

	}
}

// Para imprimir las guias     314356275
// http://www.sicm.gob.ve/g_4cguia.php?id_guia=21134485
//
