<?php
/**
 * ProteoERP
 *
 * @autor    Eros Rangel
 * @license  GNU GPL v3
*/
class Prepafac extends Controller {
	var $mModulo='prepafac';
	var $titp='Consulta de Pedidos';
	var $tits='Consulta de Pedidos';
	var $url ='ventas/prepafac/';
	var $genesal  = true;
	var $_creanfac= false;
	var $diasde = 150;

	function __construct(){
		parent::__construct();
		$this->datasis->creaintramenu(array('modulo'=>'152','titulo'=>'Monitor de Pedidos','mensaje'=>'Monitor de Pedidos','panel'=>'PREPARACION','ejecutar'=>'ventas/prepafac','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
		$this->load->library('rapyd');
		$this->datasis->modulo_nombre( 'PREPAFAC', $ventana=0 );
	}

	function index(){

		
		$diasd  = intval($this->datasis->traevalor('PREPADIASD','Numero de dias maximo para traer pedidos'));
		if( $diasd > 0 ) $this->diasde = $diasd;

		/*$mSQL = "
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
		$ptest .= '</tr></table>';*/
		$data=array();

		$data['script']  = script('jquery-min.js');
		$data['script'] .= phpscript('nformat.js');
		$data['script'] .= script('jquery.bootgrid.min.js');
		$data['buscacaub'] = $this->bdcaub();

		$this->load->view('view_prepafac',$data );

		/*$script = '<script>
		function imprime(num){
			$.ajax({
				data:{num:num},url:\'prepafac/limpiar_repetidos\', type:\'post\', success: function(r){ console.log(r);
					$.post("'.site_url('ventas/prepafac/ponelote').'/", { numped: num }).done(
						function(data){
							window.open(\''.site_url('formatos/ver/PREPARA/').'/\'+num, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
							$("#tabladata").bootgrid("reload");
					});
				}
			});

		}

		function enpapel(nid){
			$.post("'.site_url('ventas/prepafac/enpapel').'/"+nid, 
			function( data ) {
				alert( "Cambiado: " + data );
				$("#tabladata").bootgrid("reload");
			});	
		}


		function traeinfo(num){
			window.open("'.site_url('ventas/prepafac/traeinfo').'/"+num,\'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
		}
		</script>';
		$data['script'] .= $script;

		$data['style']   = style('jquery.bootgrid.min.css');
		$data['panel']   = '';
		$data['title']   = heading('Consulta de Pedidos Dias'.$this->diasde);

		$this->load->view('view_ventanasjq', $data);*/
	}

	//******************************************************************
	// Busca pedidos por preparar
	/*function buscapfac(){
		session_write_close();
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('searchPhrase');
		$pagina = $this->input->post('current');
		$limite = $this->input->post('rowCount');
		$sort   = $this->input->post('sort');
		$orden  = ' ORDER BY zona';
		$diasd  = $this->datasis->traevalor('PREPADIASD','Numero de dias maximo para traer pedidos');

		$alMa    = $this->input->post("alMa");
		$page      = $this->input->post('page'); // Número de página solicitada
		$limit     = $this->input->post('length'); // Límite de registros por página (DataTables lo envía)
		$start     = $this->input->post('start'); // Inicio del rango (DataTables lo envía)
		$proveeds = $this->traeprovs();
		// Obtener el valor de búsqueda
		$searchValue = $this->input->post('search')['value'];
	
		// Cálculo del offset
		$offset = $start;
	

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
			
			$fulltext= '';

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
			AND ((a.referen IS NULL OR a.referen='' ) OR (a.referen='P' AND MID(a.observa,1,7) = '#SACS: ')) AND a.almacen='".$almacenp."'
			${fulltext}
			";
			$rtotal = $this->datasis->dameval($mSQL);

			$mSQL = "
			SELECT b.prioridad,a.numero, a.fecha, a.prepara, b.zona, c.nombre, a.id, a.prepara, a.imprepa, IF(a.almacen = '0001' OR a.almacen IS NULL, 'MATURIN', 'GUARENAS') almacen, 
			       b.nombre ncliente, DATE_FORMAT(fimpre,' %d %I:%i') fimpre, a.hora, a.impfis, 
			       DATE_FORMAT(a.hautoriza,'%d %I:%i') hautoriza,
			      (SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE a.numero=itpfac.numa) cana, 
			      if(a.piqini > 0, if(a.piqfin>0, 'F','P'),'N') recole
			FROM pfac a
			JOIN scli b ON a.cod_cli = b.cliente
			JOIN zona c ON b.zona  = c.codigo
			WHERE a.autoriza='S' AND a.fecha >= DATE_ADD(CURDATE(), INTERVAL -".$this->diasde." DAY) AND a.prepara !='S' AND ( a.factura = '' OR a.factura IS NULL ) 
			AND ((a.referen IS NULL OR a.referen='' ) OR (a.referen='P' AND MID(a.observa,1,7) = '#SACS: '))  AND a.almacen='".$almacenp."'
			${fulltext}
			${orden} 
			LIMIT ${desde}, ${limite}";

			$retArray = $retorno = array();
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					
					$link  = "<a href=\"javascript:void(0);\" onclick=\"imprime(".$row['id'].")\">";
					if ( $row['imprepa'] == 'N' )
						$link .= image('print.png','Imprimir',array('title'=>'Imprimir','width'=>'20'));
					else
						$link .= image('check.png','Imprimir ya impresa',array('title'=>'Imprimir ya impresa','width'=>'20'));

					$link .= "</a>";
					$link1  = "<a href=\"javascript:void(0);\" onclick=\"enpapel(".$row['id'].")\">".$row['impfis']."</a>";
					$num    = "<a href=\"javascript:void(0);\" onclick=\"traeinfo(".$row['id'].")\">".$row['numero']."</a>";

					$retArray['prioridad'] = $row['prioridad'];
					$retArray['almacen']   = $row['almacen'];

					$retArray['numero']    = $num;
					$retArray['fecha']     = dbdate_to_human($row['fecha']);
					$retArray['hora']      = $row['hora'];
					$retArray['hautoriza'] = $row['hautoriza'];
					$retArray['fimpre']    = $row['fimpre'];
					$retArray['nombre']    = $row['nombre'];
					$retArray['ncliente']  = $row['ncliente'];
					$retArray['cana']      = nformat($row['cana'],0);
					$retArray['prepara']   = $row['prepara'];
					$retArray['recole']    = $row['recole'];
					$retArray['imprepa']   = $row['imprepa'];
					$retArray['link']      = $link;
					$retArray['link1']     = $link1;
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
				$data = '{"current": '.$pagina.', "rowCount": '.$limite.', "rows":'.$data.', "total": '.$rtotal.' }';
			}
		}
		echo $data;
	}*/

	/* function traepedidos() {
		$almacenp = $this->input->post('almacen');
		$page = $this->input->post('page'); // Número de página solicitada
		$limit = (int) $this->input->post('length'); // Límite de registros por página
		$start = (int) $this->input->post('start'); // Inicio del rango
		$searchValue = $this->input->post('search')['value']; // Valor de búsqueda

		$offset = $start;
		
		// Construir la consulta base con bindings para `almacen`
		$mSQL = "
			SELECT b.prioridad,a.numero, a.fecha, a.prepara, b.zona, c.nombre, a.id, a.prepara, a.imprepa, IF(a.almacen = '0001' OR a.almacen IS NULL, 'MATURIN', 'GUARENAS') almacen, 
				b.nombre ncliente, DATE_FORMAT(fimpre,' %d %I:%i') fimpre, a.hora, a.impfis, 
				DATE_FORMAT(a.hautoriza,'%d %I:%i') hautoriza,
				(SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE a.numero=itpfac.numa) cana, 
				if(a.piqini > 0, if(a.piqfin>0, 'F','P'),'N') recole
			FROM pfac a
			JOIN scli b ON a.cod_cli = b.cliente
			JOIN zona c ON b.zona  = c.codigo
			WHERE a.autoriza = 'S' 
			AND a.fecha >= DATE_ADD(CURDATE(), INTERVAL -? DAY)
			AND a.prepara !='S' AND ( a.factura = '' OR a.factura IS NULL ) 
			AND ((a.referen IS NULL OR a.referen IN ('','X','P') ) OR (a.referen='P' AND MID(a.observa,1,7) = '#SACS: '))
			AND a.almacen = ?
		";

		$bindings = [$this->diasde, $almacenp];

		// Añadir filtro de búsqueda
		if (!empty($searchValue)) {
			$mSQL .= " AND (a.numero LIKE ? OR a.cod_cli LIKE ? OR c.nombre LIKE ?)";
			$bindings = array_merge($bindings, ["%$searchValue%", "%$searchValue%", "%$searchValue%"]);
		}

		$mSQL .= " ORDER BY a.imprepa LIMIT ? OFFSET ?";
		$bindings = array_merge($bindings, [$limit, $offset]);

		// Ejecutar la consulta
		$db = $this->db->query($mSQL, $bindings)->result();

		// Consulta para contar el total de registros sin paginación
		$countSQL = "
			SELECT COUNT(*) AS total
			FROM pfac a
			JOIN scli b ON a.cod_cli = b.cliente
			JOIN zona c ON b.zona = c.codigo
			WHERE a.autoriza = 'S'
			AND a.fecha >= DATE_ADD(CURDATE(), INTERVAL -? DAY)
			 AND a.prepara !='S' AND ( a.factura = '' OR a.factura IS NULL ) 
			AND ((a.referen IS NULL OR a.referen IN ('','X','P') ) OR (a.referen='P' AND MID(a.observa,1,7) = '#SACS: '))
			AND a.almacen = ?
		";

		$countBindings = [$this->diasde, $almacenp];

		// Si hay un valor de búsqueda, agregarlo al conteo
		if (!empty($searchValue)) {
			$countSQL .= " AND (a.numero LIKE ? OR a.cod_cli LIKE ? OR c.nombre LIKE ?)";
			$countBindings = array_merge($countBindings, ["%$searchValue%", "%$searchValue%", "%$searchValue%"]);
		}

		$totalRecords = $this->db->query($countSQL, $countBindings)->row()->total;

		// Respuesta para DataTables
		$output = array(
			"draw" => intval($this->input->post('draw')),
			"recordsTotal" => intval($totalRecords),
			"recordsFiltered" => intval($totalRecords),
			"data" => $db
		);

		echo json_encode($output);
	} */

	function traepedidos() {
		$almacenp = $this->input->post('almacen');
		$page = $this->input->post('page');
		$limit = (int) $this->input->post('length');
		$start = (int) $this->input->post('start');
		$searchValue = $this->input->post('search')['value'];
		$offset = $start;
	
		// Obtener información de ordenamiento o establecer un ordenamiento predeterminado
		if (isset($_POST['order']) && !empty($_POST['order'])) {
			$orderColumnIndex = $this->input->post('order')[0]['column'];
			$orderDirection = $this->input->post('order')[0]['dir'];
		} else {
			// Ordenamiento predeterminado si no hay información de ordenamiento
			$orderColumnIndex = 3; // Por ejemplo, ordenar por fecha (índice 3)
			$orderDirection = 'DESC'; // Ordenar por fecha descendente
		}
	
		// Mapeo de índices de columnas a nombres de columnas de la base de datos
		$columns = array(
			0 => 'prioridad',
			1 => 'promotor',
			2 => 'almacen',
			3 => 'numero',
			4 => 'fecha',
			5 => 'hora',
			6 => 'hautoriza',
			7 => 'ncliente',
			8 => 'nomzona',
			9 => 'cana',
			10 => 'prepara',
			11 => 'imprepa',
		);
	
		// Obtener el nombre de la columna para ordenar
		$orderColumn = $columns[$orderColumnIndex];
	
		// Construir la consulta base con bindings para `almacen`
		$mSQL = "
			SELECT b.prioridad, a.numero, a.fecha, a.prepara, b.zona, c.nombre AS nomzona, a.id, a.prepara, a.imprepa, 
			IF(a.almacen = '0001' OR a.almacen IS NULL, 'MATURIN', 'GUARENAS') almacen, 
			b.nombre ncliente, DATE_FORMAT(fimpre,' %d %I:%i') fimpre, a.hora, a.impfis, 
			DATE_FORMAT(a.hautoriza,'%d %I:%i') hautoriza,IF(a.promotor='EXPO',a.promotor,'OTROS') promotor,
			(SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE a.numero=itpfac.numa) cana, 
			if(a.piqini > 0, if(a.piqfin>0, 'F','P'),'N') recole
			FROM pfac a
			JOIN scli b ON a.cod_cli = b.cliente
			JOIN zona c ON b.zona  = c.codigo
			WHERE a.autoriza = 'S' 
			AND a.fecha >= DATE_ADD(CURDATE(), INTERVAL -? DAY)
			AND a.prepara !='S' AND ( a.factura = '' OR a.factura IS NULL ) 
			AND ((a.referen IS NULL OR a.referen IN ('','X','P') ) OR (a.referen='P' AND MID(a.observa,1,7) = '#SACS: '))
			AND a.almacen = ?
		";
	
		$bindings = [$this->diasde, $almacenp];
	
		// Añadir filtro de búsqueda
		if (!empty($searchValue)) {
			$mSQL .= " AND (a.numero LIKE ? OR a.cod_cli LIKE ? OR c.nombre LIKE ? OR IF(a.promotor='EXPO',a.promotor,'OTROS') LIKE ?)";
			$bindings = array_merge($bindings, ["%$searchValue%", "%$searchValue%", "%$searchValue%","%$searchValue%"]);
		}
	
		// Añadir ordenamiento
		$mSQL .= " ORDER BY $orderColumn $orderDirection LIMIT ? OFFSET ?";
		$bindings = array_merge($bindings, [$limit, $offset]);
	
		// Ejecutar la consulta
		$db = $this->db->query($mSQL, $bindings)->result();
	
		// Consulta para contar el total de registros sin paginación
		$countSQL = "
			SELECT COUNT(*) AS total
			FROM pfac a
			JOIN scli b ON a.cod_cli = b.cliente
			JOIN zona c ON b.zona = c.codigo
			WHERE a.autoriza = 'S'
			AND a.fecha >= DATE_ADD(CURDATE(), INTERVAL -? DAY)
			AND a.prepara !='S' AND ( a.factura = '' OR a.factura IS NULL ) 
			AND ((a.referen IS NULL OR a.referen IN ('','X','P') ) OR (a.referen='P' AND MID(a.observa,1,7) = '#SACS: '))
			AND a.almacen = ?
		";
	
		$countBindings = [$this->diasde, $almacenp];
	
		// Si hay un valor de búsqueda, agregarlo al conteo
		if (!empty($searchValue)) {
			$countSQL .= " AND (a.numero LIKE ? OR a.cod_cli LIKE ? OR c.nombre LIKE ?)";
			$countBindings = array_merge($countBindings, ["%$searchValue%", "%$searchValue%", "%$searchValue%"]);
		}
	
		$totalRecords = $this->db->query($countSQL, $countBindings)->row()->total;
	
		// Respuesta para DataTables
		$output = array(
			"draw" => intval($this->input->post('draw')),
			"recordsTotal" => intval($totalRecords),
			"recordsFiltered" => intval($totalRecords),
			"data" => $db
		);
	
		echo json_encode($output);
	}
		//******************************************************************
	// Busca pedidos por preparar
	function buscapfac(){
		session_write_close();
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('searchPhrase');
		$pagina = $this->input->post('current');
		$limite = $this->input->post('rowCount');
		$sort   = $this->input->post('sort');
		$orden  = ' ORDER BY zona';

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
			
			$fulltext= '';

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
			AND ((a.referen IS NULL OR a.referen IN ('','X','P')) OR (a.referen='P' AND MID(a.observa,1,7) = '#SACS: '))
			${fulltext}
			";
			$rtotal = $this->datasis->dameval($mSQL);

			$mSQL = "
			SELECT b.prioridad,a.numero, a.fecha, a.prepara, b.zona, c.nombre, a.id, a.prepara, a.imprepa, IF(a.almacen = '0001' OR a.almacen IS NULL, 'MATURIN', 'GUARENAS') almacen, 
			       b.nombre ncliente, DATE_FORMAT(fimpre,' %d %I:%i') fimpre, a.hora, a.impfis, 
			       DATE_FORMAT(a.hautoriza,'%d %I:%i') hautoriza,
			      (SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE a.numero=itpfac.numa) cana, 
			      if(a.piqini > 0, if(a.piqfin>0, 'F','P'),'N') recole
			FROM pfac a
			JOIN scli b ON a.cod_cli = b.cliente
			JOIN zona c ON b.zona  = c.codigo
			WHERE a.autoriza='S' AND a.fecha >= DATE_ADD(CURDATE(), INTERVAL -".$this->diasde." DAY) AND a.prepara !='S' AND ( a.factura = '' OR a.factura IS NULL ) 
			AND ((a.referen IS NULL OR a.referen IN ('','X','P') ) OR (a.referen='P' AND MID(a.observa,1,7) = '#SACS: '))
			${fulltext}
			${orden} 
			LIMIT ${desde}, ${limite}";

			$retArray = $retorno = array();
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					
					$link  = "<a href=\"javascript:void(0);\" onclick=\"imprime(".$row['id'].")\">";
					if ( $row['imprepa'] == 'N' )
						$link .= image('print.png','Imprimir',array('title'=>'Imprimir','width'=>'20'));
					else{
						if($this->datasis->sidapuede('PFACOTR', 'impprepa'))
							$link .= image('check.png','Imprimir ya impresa',array('title'=>'Imprimir ya impresa','width'=>'20'))."</a>";
						else
							$link = image('check.png','Imprimir ya impresa',array('title'=>'Imprimir ya impresa','width'=>'20'));
					}
					//$link .= "</a>";

					$link1  = "<a href=\"javascript:void(0);\" onclick=\"enpapel(".$row['id'].")\">".$row['impfis']."</a>";
					$num    = "<a href=\"javascript:void(0);\" onclick=\"traeinfo(".$row['id'].")\">".$row['numero']."</a>";

					$retArray['prioridad'] = $row['prioridad'];
					$retArray['almacen']   = $row['almacen'];

					$retArray['numero']    = $num;
					$retArray['fecha']     = dbdate_to_human($row['fecha']);
					$retArray['hora']      = $row['hora'];
					$retArray['hautoriza'] = $row['hautoriza'];
					$retArray['fimpre']    = $row['fimpre'];
					$retArray['nombre']    = $row['nombre'];
					$retArray['ncliente']  = $row['ncliente'];
					$retArray['cana']      = nformat($row['cana'],0);
					$retArray['prepara']   = $row['prepara'];
					$retArray['recole']    = $row['recole'];
					$retArray['imprepa']   = $row['imprepa'];
					$retArray['link']      = $link;
					$retArray['link1']     = $link1;
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
				$data = '{"current": '.$pagina.', "rowCount": '.$limite.', "rows":'.$data.', "total": '.$rtotal.' }';
			}
		}
		echo $data;
	}

	// Consultar almacenes
	function bdcaub() {		
		$almacen = $this->session->userdata('almacen');
		$mSQL  = "SELECT ubica, CONCAT('(',ubica,') ', ubides) nombre FROM caub WHERE gasto = 'N' AND tipo = 'S' ORDER BY CASE WHEN ubica = '$almacen' THEN 0 ELSE 1 END, ubica";
		$almas = $this->datasis->llenaopciones($mSQL, false, 'almacenSelect', "class='table-container__select' onchange='cargarTablaPedidos();'");
		$almas = str_replace('"',"'",$almas);
		return $almas;
	}

	//******************************************************************
	// Limpiar Repetido
	function limpiar_repetidos() {
		$id     = intval($this->input->post('num'));
		$numero = $this->datasis->dameval("SELECT numero FROM pfac WHERE id=${id}");
		$mSQL   = "
			SELECT a.codigoa, a.lote, a.cana, count(*) cue 
			FROM itpfac a 
			WHERE a.numa='${numero}'
			GROUP BY a.codigoa, a.cana, a.lote
			HAVING cue > 1 "; 
		$pfac = $this->datasis->dameareg($mSQL);

		$i=0;
		if(!empty($pfac)){
			foreach($pfac as $rp ) {
				$para = [$numero, $rp['codigoa'],$rp['lote'],$rp['cana'],$rp['cue']-1];
				$this->db->query("DELETE FROM itpfac WHERE numa=? AND codigo=? AND lote=? AND cana=? LIMIT ? ",$para);
			}
			$i += $rp['cue']-1;
		}
		echo "Productos Repetidos. ".$i." Registros.";
		$this->ajuste_pedidos($numero);
	}

	//******************************************************************
	// Ajuste de Pedido
	function ajuste_pedidos($numero) {
		$this->db->query("DELETE FROM logped WHERE cana=0;");
		$mSQL = "
			SELECT numa, codigoa, desca, cana, preca, tota, iva, fecha, costo, pvp, mostrado, 
				   usuario, estampa, hora, transac, dxapli, producido, lote, bonifica, 
				   bonifica, vendedor, consig, SUM(a.cana) canafull 
			FROM itpfac a 
			WHERE a.numa='${numero}' 
			GROUP BY a.codigoa";

		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			foreach($query->result() as $row) {
				$logped = $this->datasis->damereg("SELECT cana, monto FROM logped WHERE pedido='$row->numa' AND codigoa='$row->codigoa'"); 
				if(!empty($logped)) {
					if($row->canafull != $logped['cana']) {
						$this->db->query('DELETE FROM itpfac WHERE numa=? AND codigoa=?',[$row->numa,$row->codigoa]);
						$data = [
							'numa'      => $row->numa,
							'codigoa'   => $row->codigoa,
							'desca'     => $row->desca,
							'cana'      => $row->cana,
							'preca'     => $row->preca,
							'tota'      => $row->monto,
							'iva'       => $row->iva,
							'fecha'     => $row->fecha,
							'costo'     => $row->costo,
							'pvp'       => $row->pvp,
							'mostrado'  => $row->monto,
							'usuario'   => $row->usuario,
							'estampa'   => $row->estampa,
							'hora'      => $row->hora,
							'transac'   => $row->transac,
							'dxapli'    => $row->dxapli,
							'producido' => $row->producido,
							'lote'      => $row->lote,
							'bonifica'  => $row->bonifica,
							'vendedor'  => $row->vendedor,
							'consig'    => $row->consig
						];
						$this->db->insert('itpfac',$data);
					}
				}
			}
		}
		$this->loteconsig();
	}



	//******************************************************************
	//
	/*function loteconsig() {
		$mSQL = "
		SELECT a.id,a.codigo, a.lote, SUM(a.existen) existen,a.vence,a.precio
		FROM lotesinv a
		WHERE a.codigo IN (SELECT codigo FROM lotesinv WHERE existen>0) AND 
			  a.lote   IN (SELECT lote   FROM lotesinv WHERE existen>0) AND 
			  (a.consig='S' OR a.consig IS NULL)
		GROUP BY a.codigo, a.lote
		HAVING COUNT(*)>1";

		$bd = $this->db->query($mSQL);

		if($bd->num_rows()>0) {
			foreach($bd->result() as $dt) {
				$this->db->query('DELETE FROM lotesinv WHERE codigo=? AND lote=?',[$dt->codigo,$dt->lote]);
				if($this->db->affected_rows()){
					$data = [
						'codigo'  => $dt->codigo,
						'alma'    => '0001',
						'lote'    => $dt->lote,
						'vence'   => $dt->vence,
						'existen' => $dt->existen,
						'precio'  => $dt->precio,
						'consig'  => 'S'
					];
					$this->db->insert("lotesinv",$data);
				}
			}
		}
	}*/


	function enpapel($id){
			$id = intval($id);
			if ($id>0){
				$this->db->where('id',$id);
				$this->db->update('pfac',array('impfis'=>'S','imprepa'=>'S'));
				echo 'Pedido cambiado';
			} else {
				echo 'Error de id='.$id;
			}
	}

	function en_utf8($str){
		if($this->config->item('charset')=='UTF-8' && $this->db->char_set=='latin1'){
			return utf8_encode($str);
		}else{
			return $str;
		}
	}
}

// Para imprimir las guias     314356275
// http://www.sicm.gob.ve/g_4cguia.php?id_guia=21134485
//
