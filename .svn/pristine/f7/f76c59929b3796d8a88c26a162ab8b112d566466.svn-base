<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
require_once(BASEPATH.'application/controllers/validaciones.php');
class Rcaj extends validaciones {
	var $mModulo   = 'RCAJ';
	var $target    = 'popu';
	var $titp      = 'Recepcion de Caja';
	var $tits      = 'Recepcion de Caja';
	var $url       = 'ventas/rcaj/';
	var $precierre = 'precierre';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
	}

	function index(){
		$this->instalar();
		$this->target = $this->datasis->dameval('SELECT target FROM intramenu WHERE ejecutar="ventas/rcaj" OR ejecutar="ventas/rcaj/"');
		$tipo = $this->datasis->traevalor('RCAJHOTEL','Si trabaja 24 horas');
		if ($tipo=='S') $this->precierre='precierreh';
		redirect('ventas/rcaj/cajas');
	}

	//******************************************************************
	//
	function cajas($ncierre=''){
		$this->rapyd->load('datafilter');
		$data['content'] = '';
		$atts=array('align'=>'LEFT','border'=>'0','width'=>'20px');

		$precierre='precierre';
		$tipo = $this->datasis->traevalor('RCAJHOTEL','Si trabaja 24 horas');
		if ($tipo=='S') $precierre='precierreh';

		// Trae Todos los cierres pendientes
		if ($tipo=='S'){  // Trabaja 24H
			$mSQL = '
			SELECT 	c.cobrador AS cajero,c.f_factura AS fecha, d.nombre,d.caja, 
					MAX(c.f_factura) maxf, MIN(c.f_factura) minf
			FROM sfpa AS c
			JOIN scaj AS d ON c.cobrador=d.cajero
			JOIN tarjeta e ON c.tipo=e.tipo
			WHERE (c.cierre IS NULL OR c.cierre="" ) AND  
			      c.tipo NOT IN ("PH","DE","NC") AND 
			      e.dbanco<>"S" AND
				  e.cierre="S"
			GROUP BY c.cobrador
			ORDER BY minf';
		} else {
			$mSQL = '
			SELECT 	c.cobrador AS cajero,c.f_factura AS fecha, d.nombre,d.caja, 
					MAX(c.f_factura) maxf, MIN(c.f_factura) minf
			FROM sfpa AS c
			JOIN scaj AS d ON c.cobrador=d.cajero
			LEFT JOIN tarjeta e ON c.tipo=e.tipo
			WHERE c.f_factura >= ADDDATE(CURDATE(), -30) AND e.cierre="S"
			GROUP BY c.f_factura, c.cobrador
			ORDER BY c.f_factura
			LIMIT 20
			';
		}

		$query = $this->db->query($mSQL);
	
		$salida = '';
		if($query->num_rows()>0){
			$salida .= '
			<table width="100%">
				<caption>Cajeros abiertos</caption>
				<tr>
					<th class="tableheader">*</th>
					<th class="tableheader">Cajero</th>
					<th class="tableheader">Nombre</th>
					<th class="tableheader">Desde</th>
					<th class="tableheader">Hasta</th>
					
					<th class="tableheader" width="30"></th>

					<th class="tableheader">*</th>
					<th class="tableheader">Cajero</th>
					<th class="tableheader">Nombre</th>
					<th class="tableheader">Desde</th>
					<th class="tableheader">Hasta</th>

				</tr>
			';
			$par = 0;
			foreach ($query->result() as $row){
				$imagen  = image('caja_abierta.gif',"Cajero Abierto: ".$row->cajero,$atts);
				$pcierra = anchor("ventas/rcaj/".$precierre."/".$row->caja."/".$row->cajero."/".str_replace('-','',$row->fecha), $imagen);
				if ($par==0) $salida .= '<tr>';

				$salida .= '
					<td class="littletablerow" style="text-align:center;"><center>'.$pcierra.'</center></td>
					<td class="littletablerow">'.$row->cajero.'</td>
					<td class="littletablerow">'.$row->nombre.'</td>
					<td class="littletablerow">'.dbdate_to_human($row->minf).'</td>
					<td class="littletablerow">'.dbdate_to_human($row->maxf).'</td>
				';

				if ($par==0) {
					$salida .= '<td class="littletablerow">&nbsp;</td>';
					$par=1;
				} else {
					$salida .= '</tr>';
					$par=0;
				}

			}
			$salida .= '</table>';
		}


		// Trae Todos los pre cierres pendientes
		$mSQL = "
		SELECT c.cobrador AS cajero,c.f_factura AS fecha, d.nombre,d.caja, MAX(c.f_factura) maxf, MIN(c.f_factura) minf, a.numero, a.transac
		FROM sfpa AS c
		JOIN scaj AS d ON c.cobrador=d.cajero
		JOIN rcaj AS a ON c.cierre = a.numero
		WHERE c.cierre IS NOT NULL AND c.tipo <> 'PH' AND a.tipo='T'
		GROUP BY c.cierre
		ORDER BY c.cierre";
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$salida .= '
			<table style="width:100%;">
				<caption>Cajeros en Precierre</caption>
				<tr>
					<th class="tableheader">*</th>
					<th class="tableheader">Imp.</th>
					<th class="tableheader">-</th>
					<th class="tableheader">Numero</th>
					<th class="tableheader">Cajero</th>
					<th class="tableheader">Nombre</th>
					<th class="tableheader">Desde</th>
					<th class="tableheader">Hasta</th>

					<th class="tableheader" width="30"></th>

					<th class="tableheader">*</th>
					<th class="tableheader">Imp.</th></th>
					<th class="tableheader">-</th>
					<th class="tableheader">Numero</th>
					<th class="tableheader">Cajero</th>
					<th class="tableheader">Nombre</th>
					<th class="tableheader">Desde</th>
					<th class="tableheader">Hasta</th>
				</tr>
			';

			$par = 0;
			foreach ($query->result() as $row){
				$imagen  = image('caja_precerrada.gif',"Cerrar",$atts);
				$imager  = image('process-stop32.png',"Reversar",$atts);
				$imagei  = image('print.png',"Imprimir",$atts);

				$cierra  = anchor('ventas/rcaj/forcierre/'.$row->numero,$imagen);
				$reversa = anchor('ventas/rcaj/reversar/'.$row->numero, $imager);
				$imprime = anchor('formatos/ver/RECAJA/'.$row->numero,  $imagei);

				$resalta = '';
				if($ncierre==$row->numero)
					$resalta = 'style="background:#FFFF00;"';
				if ($par==0) $salida .= '<tr>';
				$salida .= '
					<td class="littletablerow" '.$resalta.'>'.$cierra.'</td>
					<td class="littletablerow" '.$resalta.'>'.$imprime.'</td>
					<td class="littletablerow" '.$resalta.'>'.$reversa.'</td>
					<td class="littletablerow"><a href="#" onclick="tconsulta(\''.$row->transac.'\');">'.$row->numero.'</a></td>
					<td class="littletablerow" '.$resalta.'>'.$row->cajero.'</td>
					<td class="littletablerow" '.$resalta.'>'.$row->nombre.'</td>
					<td class="littletablerow" '.$resalta.'>'.dbdate_to_human($row->minf).'</td>
					<td class="littletablerow" '.$resalta.'>'.dbdate_to_human($row->maxf).'</td>
				';
				if ($par==0) {
					$salida .= '<td class="littletablerow">&nbsp;</td>';
					$par=1;
				} else {
					$salida .= '</tr>';
					$par=0;
				}
			}
			$salida .= '</table>';
		}

		// Trae Todos cierres concluidos
		$mSQL = '
		SELECT c.cobrador AS cajero,c.f_factura AS fecha, d.nombre,d.caja, 
			   MAX(c.f_factura) maxf, MIN(c.f_factura) minf, a.numero, a.transac
		FROM sfpa AS c
		JOIN scaj AS d ON c.cobrador=d.cajero
		JOIN rcaj AS a ON c.cierre = a.numero
		WHERE c.cierre IS NOT NULL AND c.tipo <> "PH" AND a.tipo="F" 
		      AND c.fecha >= ADDDATE(CURDATE(),-180)
		GROUP BY c.cierre
		ORDER BY minf DESC';
		$query = $this->db->query($mSQL);

		if($query->num_rows()>0){
			$salida .= '
			<table style="width:100%;" >
				<caption>Cajeros Cerrados</caption>
				<tr>
					<th class="tableheader">Imp.</th>
					<th class="tableheader">-</th>
					<th class="tableheader">Numero</th>
					<th class="tableheader">Cajero</th>
					<th class="tableheader">Nombre</th>
					<th class="tableheader">Fecha</th>
					<th class="tableheader" width="30"></th>
					<th class="tableheader">Imp.</th>
					<th class="tableheader">-</th>
					<th class="tableheader">Numero</th>
					<th class="tableheader">Cajero</th>
					<th class="tableheader">Nombre</th>
					<th class="tableheader">Fecha</th>

				</tr>
			';
			//$atts=array('align'=>'LEFT','border'=>'0','height'=>'30px');
			$par = 0;
			foreach ($query->result() as $row){
				$imagen  = image('caja_cerrada.gif',  'Cerrar',   $atts);
				$imager  = image('process-stop32.png','Reversar', $atts);
				$imagei  = image('print.png',         'Imprimir', $atts);

				$cierra  = anchor('ventas/rcaj/forcierre/'.$row->numero, $imagen);
				$reversa = anchor('ventas/rcaj/reversar/'. $row->numero, $imager);
				$imprime = anchor('formatos/ver/RECAJA/'.  $row->numero, $imagei);

				if ($par==0) $salida .= '<tr>';
//					<td class="littletablerow">'.$cierra.     '</td>

				$salida .= '
					<td class="littletablerow">'.$imprime.    '</td>
					<td class="littletablerow">'.$reversa.    '</td>
					<td class="littletablerow"><a href="#" onclick="tconsulta(\''.$row->transac.'\');">'.$row->numero.'</a></td>
					<td class="littletablerow">'.$row->cajero.'</td>
					<td class="littletablerow">'.$row->nombre.'</td>
					<td class="littletablerow">'.dbdate_to_human($row->minf).'</td>
				';
				if ($par==0) {
					$salida .= '<td class="littletablerow" style="background:#D0D00C;">&nbsp;</td>';
					$par=1;
				} else {
					$salida .= '</tr>';
					$par=0;
				}
			}
			$salida .= '</table>';
		}

		$script = '<script>';

		if (!empty($ncierre)){
			$script = '
$(function(){
	window.open(\''.site_url('formatos/ver/RECAJA').'/'.$ncierre.'\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
});
';
		}
		$script .= '
function tconsulta(transac){
	if(transac){
		window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
	} else {
		$.prompt("<h1>Transacci&oacute;n invalida</h1>");
	}
};
';
		
		$script .= '</script>';
		$data['content'] .= $salida;
		//$data['content'] .= $script;
		$data['title']    = '<h1>Recepci&oacute;n de Caja</h1>';
		$data['head']     = $this->rapyd->get_head();
		$data['head']    .= script('jquery.min.js');
		$data['target']   = $this->target;
		$this->load->view('view_ventanas', $data);
	
	}

	//******************************************************************
	//
	function filteredgrid(){
		redirect('ventas/rcaj/cajas');

		$this->rapyd->load('datafilter','datagrid');
		$this->target = $this->datasis->dameval('SELECT target FROM intramenu WHERE ejecutar="ventas/rcaj" OR ejecutar="ventas/rcaj/"');

		$atts = array(
			'width'      => '800',
			'height'     => '600',
			'scrollbars' => 'yes',
			'status'     => 'yes',
			'resizable'  => 'yes',
			'screenx'    => '0',
			'screeny'    => '0');

		$recep = anchor('ventas/rcaj/forcierre/','Recepcion de Caja');
		$filter = new DataFilter('');
		$filter->fecha = new dateonlyField('Fecha','fecha','d/m/Y');
		$filter->fecha->db_name='c.f_factura';
		$filter->fecha->size =11;
		$filter->fecha->clause='WHERE';
		$filter->fecha->operator='=';
		$filter->fecha->insertValue=date('Y-m-d');

		$filter->buttons('reset','search');
		$filter->build();

		$data['content'] = $filter->output;

		$tipo = $this->datasis->traevalor('RCAJHOTEL','Si trabaja 24 horas');
		if ($tipo=='S') $this->precierre='precierreh';


		//DIE('tipo='.$this->precierre);

		function iconcaja($cajero,$fecha,$numero='',$tipo='',$caja,$reve=0){
			$CI =& get_instance();
			$cajero=trim($cajero);
			$fecha =trim($fecha);
			$numero=trim($numero);
			$caja  =trim($caja);
			if(empty($caja)) $caja='99';

			$atts=array('align'=>'LEFT','border'=>'0');
			$fecha=str_replace('-','',$fecha);
			$atRI = array(
				'width'     => '800','height' => '600',
				'scrollbars'=> 'yes','status' => 'yes',
				'resizable' => 'yes','screenx'=> '0',
				'screeny'   => '0');

			$precierre = $CI->precierre;

			if(empty($numero)){
				return image('caja_abierta.gif',"Cajero Abierto: $cajero",$atts).'<h3>Abierto</h3><center>'.anchor("ventas/rcaj/".$precierre."/${caja}/${cajero}/${fecha}", 'Pre-cerrar cajero').'</center>';
			}else{
				$reversar=($reve==1) ? anchor('ventas/rcaj/reversar/'.$numero, 'Reversar'):'';
				if($tipo=='T'){
					return image('caja_precerrada.gif',"Cajero Pre-Cerrado: ${cajero}",$atts).'<h3>'.anchor("ventas/rcaj/forcierre/${numero}/", 'Cerrar cajero').'</h3><center>'.anchor('formatos/ver/RECAJA/'.$numero, ' Ver cuadre de caja').br().$reversar.'</center>';
				}else{
					return image('caja_cerrada.gif',"Cajero Cerrado: ${cajero}",$atts).'<h3>Cerrado</h3><center>'.anchor('formatos/ver/RECAJA/'.$numero, ' Ver cuadre de caja').br().$reversar.'</center>';
				}
			}
		}

		function verpan( $numero='', $tipo='', $url){
			$numero=trim($numero);
			$CI =& get_instance();
			if(empty($numero)){
				return '-----';
			}else{
				if($tipo=='T'){
					return '-----';
				}else{
					return $url;
				}
			}
		}

		$data['forma'] ='';
		if($this->rapyd->uri->is_set('search') && !empty($filter->fecha->value)){
			$fecha=$filter->fecha->value;

			$urip = anchor('formatos/ver/RECAJA/<#numero#>','Descargar html');
			$urih = anchor_popup('formatos/verhtml/RECAJA/<#numero#>', ' Ver cuadre pantalla',$atts);
			//anchor('formatos/ver/RECAJA/<#numero#>'    ,'Descargar pdf');
			$grid = new DataGrid('Lista de Cierres de caja');
			$grid->order_by('fecha','desc');
			$grid->per_page=15;
			$grid = new DataGrid('Recepci&oacute;n de cajas para la fecha: '.$filter->fecha->value);

			$select=array('c.cobrador AS cajero','c.f_factura AS fecha','a.tipo','a.recibido','a.numero','d.nombre','d.caja','max(c.f_factura) mfecha');
			$grid->db->select($select);
			$grid->db->from('sfpa AS c');
			$grid->db->join('scaj AS d','c.cobrador=d.cajero');
			$grid->db->join('rcaj AS a','a.cajero=c.cobrador AND a.fecha=c.f_factura','LEFT');
			$grid->db->where('c.f_factura >=', substr(human_to_dbdate($fecha),0,10));
			$grid->db->where('c.cierre IS NULL');
			$grid->db->groupby('c.f_factura, c.cobrador');
			//$grid->db->having('mfecha < "'.substr(human_to_dbdate($fecha),0,10).'"');

			$grid->use_function('iconcaja');
			$grid->use_function('verpan');

			$reve=intval($this->secu->puede('12A0'));
			$grid->column('Numero'     ,'<sinulo><#numero#>|---</sinulo>','align=\'center\'');
			$grid->column('Fecha'      ,'<dbdate_to_human><#fecha#></dbdate_to_human>');
			$grid->column('Cajero'     ,'<#cajero#>-<#nombre#>','align=\'center\'');
			$grid->column('Total Entregado','<sinulo><nformat><#recibido#></nformat>|0.00</sinulo>','align=\'right\'');
			$grid->column('Status/Caja','<iconcaja><#cajero#>|<#fecha#>|<#numero#>|<#tipo#>|<#caja#>|'.$reve.'</iconcaja>','align="center"');
			//$grid->column('Ver html'   ,"<siinulo><#numero#>|---|$urih</siinulo>",'align=\'center\'');
			$grid->column('Ver html'   ,"<verpan><#numero#>|<#tipo#>|$urih</verpan>",'align=\'center\'');
			$grid->build();
			$data['content'] .= $grid->output;
		}
		$data['title']   = '<h1>Recepci&oacute;n de Caja</h1>';
		$data['head']    = $this->rapyd->get_head();
		$data['target']  = $this->target;
		$this->load->view('view_ventanas', $data);
	}


	//******************************************************************
	// Precierre Hotelero
	function precierre($caja=NULL, $cajero=NULL){
		//Para cuando venga de PDV y sin parametros lo lee del usuario
		if( is_null($cajero)){
			$redir=false;
			$usuario = $this->session->userdata('usuario');
			$mSQL = '
				SELECT a.cajero,b.caja 
				FROM usuario AS a LEFT 
				JOIN scaj AS b ON a.cajero=b.cajero 
				WHERE us_codigo='.$this->db->escape($usuario);
			$musu    = $this->datasis->damereg($mSQL);

			$cajero  = trim($musu['cajero']);
			$caja    = trim($musu['caja']);
			if(empty($caja )) $caja = '99';
			$fecha   = date('Ymd');
			$url_submit="ventas/rcaj/precierreh/$caja/${cajero}/process";
			if(empty($cajero)) return;
		} else {
			//Valida que existe el cajero
			$mSQL   = '
				SELECT COUNT(*) 
				FROM scaj 
				WHERE cajero='.$this->db->escape($cajero);
			$existe = $this->datasis->dameval($mSQL);
			if( $existe != 1 ) {
				echo 'Cajero no existe '.$cajero.' '.$mSQL;
				return;
			}
			$url_submit = "ventas/rcaj/precierreh/${caja}/${cajero}/process";
			$redir=true;
		}
		$caja  = '99';
		$dbcajero = $this->db->escape($cajero);
		$this->rapyd->load('dataform');

		$mSQL = '
			SELECT max(a.fecha) AS fecha 
			FROM sfpa a 
			JOIN tarjeta b ON a.tipo = b.tipo
			WHERE a.cobrador='.$dbcajero.' AND 
				  (a.cierre IS NULL OR a.cierre="") AND 
				  a.tipo<>"PH" AND
				  b.cierre = "S"
		';
		$fecha   = $this->datasis->dameval($mSQL);
		$dbfecha = $this->db->escape($fecha);

		//Chequea que tenga movimientos
		$mSQL = '
			SELECT COUNT(*) AS cana 
			FROM sfpa a
			JOIN tarjeta b ON a.tipo = b.tipo
			WHERE a.cobrador='.$dbcajero.' AND 
				  (a.cierre IS NULL OR a.cierre="") AND 
				  a.tipo<>"PH" AND
				  b.cierre = "S"
				  ';
		$cana = $this->datasis->dameval($mSQL); 
		if($cana == 0){
			$data['content'] = '<h1>Cajero '.$cajero.' no tiene movimientos para la fecha '.dbdate_to_human($fecha).'</h1>';
			if($redir) $data['content'] .= anchor('ventas/rcaj/cajas','Regresar');
			$data['title']   = '<h1>Recepci&oacute;n de cajas</h1>';
			$data['head']    = $this->rapyd->get_head().script('jquery.pack.js');
			$this->load->view('view_ventanas', $data);
			return ;
		}

		$form = new DataForm($url_submit);
		$attr=array(
			'class'  => 'ui-state-default ui-corner-all',
			'onclick'=> 'javascript:window.location="'.site_url('ventas/rcaj/cajas').'"',
			'value'  => 'Regresar'
		);

		$nomval = [];
		$mSQL   = '
			SELECT TRIM(a.tipo) AS tipo, a.nombre, a.efectivo, a.moneda
			FROM tarjeta a 
			WHERE a.cierre="S" AND 
				  a.activo="S"
			ORDER BY moneda DESC, efectivo, tipo
		';
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$obj = $row->efectivo.$row->moneda.$row->tipo;
			$nomval[] = $obj;
			$form->$obj = new inputField($row->nombre, $obj);
			$form->$obj->style='text-align:right';
			$form->$obj->size=10;
			$form->$obj->rule='numeric';
			$form->$obj->autocomplete=false;
		}
		//Fin otras formas de pago

		$mSQL = '
		SELECT a.moneda, b.descrip
		FROM tarjeta a 
		JOIN mone    b ON a.moneda=b.moneda
		WHERE a.activo="S"
		GROUP BY moneda
		ORDER BY moneda DESC';
		$monedas = $this->datasis->dameareg($mSQL);

		$form->submit('btnsubmit','Cerrar cajero');
		$form->build_form();

		$this->rapyd->jquery[]='$(":input").numeric(".");';

		foreach($nomval as $nv){
			$this->rapyd->jquery[]='$(\'input[name^="'.$nv.'"]\').bind("keyup",function() { gtotal(); });';
		}

		$this->rapyd->jquery[]='
		$("#df1").submit(
			function() { 
				gg = confirm("Estas seguro de realizar el Pre-Cierre?"); 
				return gg; 
			}
		)';

		$totales = '';
		$sumas   = '';
		$totot   = '';
		foreach($monedas as $mm){
			$mone     = $mm['moneda'];
			$totales .= 'T'.$mone."=0;";
			$sumas   .= '
			$(\'input[name*="'.$mone.'"]\').each(function(i,e){
				if($(this).val().length>0) T'.$mone.' = T'.$mone.'+parseFloat($(this).val());
			});';
			$totot .= '
			$("#T'.$mone.'").text(nformat(T'.$mone.',2));
			';
		}

		$this->rapyd->jquery[]='
		function gtotal(){
			'.$totales.'
			'.$sumas.'
			'.$totot.'
		}';

		$this->rapyd->jquery[]='gtotal();';

		//----------------------------------------
		// Guarda el precierre
		if ($form->on_success()){
			$dbfecha  = $this->db->escape($fecha);
			$dbcajero = $this->db->escape($cajero);

			//Toma en cuenta los retiros
			$rret = array();
			if ($this->db->table_exists('rret')){
				$mSQL = '
					SELECT TRIM(tipo) AS tipo,SUM(monto) AS monto 
					FROM rret 
					WHERE cajero = '.$dbcajero.' AND 
						  fecha  = '.$dbfecha.'  AND 
						  cierre IS NULL 
					GROUP BY tipo';
				$retiquery = $this->db->query($mSQL);
				foreach ($retiquery->result() as $rreti){
					$rret[$rreti->tipo] = $rreti->monto;
				}
			}

			//Toma en cuenta los cambios de cheque
			$ccheq = 0;
			$ccquery = $this->db->query("SELECT SUM(d.monto) AS monto FROM sfpa AS d WHERE d.f_factura=${dbfecha} AND d.cobrador=${dbcajero} AND d.tipo_doc='CC'");
			foreach ($ccquery->result() as $ccrow){
				$ccheq += $ccrow->monto;
			}

			$mSQL1="
			SELECT IF(aa.fecha IS NULL,${dbfecha}, aa.fecha) fecha, TRIM(c.tipo) tipo, IFNULL(SUM(aa.monto),0) monto, COALESCE(aa.moneda,c.moneda) moneda, SUM(COALESCE(aa.montod,0)) montod, c.caja, c.cierre, c.efectivo
			FROM (
				SELECT b.fecha, TRIM(b.tipo) AS tipo, b.monto AS monto, b.moneda, b.montod
				FROM sfac AS a
				JOIN sfpa AS b ON a.transac=b.transac AND a.numero=b.numero
				WHERE b.cierre IS NULL AND (a.referen='E' OR a.inicial>0) AND b.cobrador=${dbcajero} AND a.tipo_doc<>'X' AND MID(a.numero,1,1)<>'_' AND b.tipo NOT IN ('RP','FD', 'PH') 
			UNION ALL
				SELECT e.fecha, TRIM(e.tipo),e.monto AS monto, e.moneda, e.montod
				FROM sfpa AS e
				WHERE e.cierre IS NULL AND e.cobrador=${dbcajero} AND e.tipo_doc IN ('AB','AN') AND e.tipo NOT IN ('NC','DE', 'PH') 
			UNION ALL
				SELECT d.fecha, TRIM(d.tipo),d.monto AS monto, d.moneda, d.montod
				FROM sfpa AS d
				WHERE d.cierre IS NULL AND d.cobrador=${dbcajero} AND d.tipo_doc = 'CC' AND d.tipo<>'PH'
			) AS aa
			RIGHT JOIN tarjeta AS c ON aa.tipo=c.tipo
			WHERE c.activo = 'S' AND c.tipo NOT IN ('PH','PI','TX') AND c.dbanco<>'S' 
			GROUP BY c.tipo
			";

			$query = $this->db->query($mSQL1);
			if ($query->num_rows() > 0){
				$str      = '';
				$ingreso  = $rrecibido = $parcial = 0;
				$numero   = $this->datasis->fprox_numero('ningreso');
				$transac  = $this->datasis->fprox_numero('ntransa');
				$arr      = array('numero'=>$numero);
				$fechahoy = ('Y-m-d');
				
				foreach ($query->result() as $row){
					$recibido = 0.00;
					foreach($nomval AS $reci ){
						if ($reci==$row->efectivo.$row->moneda.$row->tipo){
							$recibido = floatval($form->$reci->newValue);
						}
					}

					if($row->cierre == 'N'){
						if($row->moneda=='VES'){
							$recibido  = $row->monto;
							$recibidod = $row->montod;
						} else {
							$recibido  = $row->montod;
							$recibidod = $row->monto;
						}
					}

					if($row->monto!=0 || $recibido!=0){
						$monto       = $row->monto;
						$str        .= $row->tipo.' '.$recibido.'  ';
						$arr['tipo'] = $row->tipo;

						$calculo = $this->datasis->dameval('SELECT calculo FROM mone WHERE moneda=?',$row->moneda);

						$arr['sistema']  = $monto;
						$arr['sistemad'] = $row->montod;
						$arr['moneda']   = $row->moneda;

						$fsql       = $row->fecha;
						$tasadivisa = $this->datasis->tasafechaeu($fsql,'oficial',$row->moneda);

						if($row->moneda=='VES'){
							$tasadivisa = $this->datasis->tasafechaeu($fsql,'oficial','USD');
							$calculo    = $this->datasis->dameval('SELECT calculo FROM mone WHERE moneda=?','USD');
							$arr['recibido']   = $recibido;
							$arr['diferencia'] = $recibido-$monto;

							if ($calculo=='D')
								$arr['recibidod']  = round($recibido/$tasadivisa,2);
							else
								$arr['recibidod']  = round($recibido*$tasadivisa,2);

							$arr['diferenciad']= $arr['recibidod']-$row->montod;

						} else {  // Trata las demas monedas
							$arr['recibidod']   = $recibido;
							if ($calculo=='D')
								$arr['recibido']  = round($recibido*$tasadivisa,2);
							else
								$arr['recibido']  = round($recibido/$tasadivisa,2);
							
							$arr['cambio']      = $tasadivisa;
							$arr['diferenciad'] = $recibido-$row->montod;
							$arr['diferencia']  = $arr['recibido']-$monto;
						}

						$ingreso   += $monto;
						$rrecibido += $recibido;

						$mSQL = $this->db->insert_string('itrcaj', $arr);
						$this->db->query($mSQL);
					}
				}
				
				$arr = array(
					'numero'  => $numero,
					'transac' => $transac,
					'fecha'   => $fecha,
					'cajero'  => $cajero,
					'caja'    => $caja,
					'observa' => $str,
					'usuario' => $this->secu->usuario(),
					'tipo'    => ($rrecibido+$ingreso == 0)? 'F':'T',
					'recibido'=> $rrecibido,
					'ingreso' => $ingreso,
					'parcial' => $parcial
				);
				$mSQL = $this->db->insert_string('rcaj', $arr);
				$this->db->query($mSQL);

				$dbnumero=$this->db->escape($numero);

				$mSQL='
					UPDATE sfpa a 
					JOIN   tarjeta b ON a.tipo=b.tipo
					SET a.cierre='.$dbnumero.'
					WHERE SUBSTRING(a.tipo_doc,2,1)!="X" AND 
						  a.cobrador='.$dbcajero.' AND 
						  (a.cierre IS NULL OR a.cierre="") AND
						  b.dbanco<>"S" 
				';
				$this->db->query($mSQL);

				if($this->db->table_exists('rret')){
					$mSQL="UPDATE rret SET cierre=${dbnumero} WHERE cajero=${dbcajero} AND fecha=${dbfecha} AND cierre IS NULL";
					$this->db->query($mSQL);
				}
			}
			logusu('rcaj',"Pre-cerro cajero ${cajero} de ${fecha}, Ingreso: ${ingreso}, Recibido: ${rrecibido}, Parcial: ${parcial}");

			if($redir){
				redirect('ventas/rcaj/cajas/'.$numero);
			}else{
				redirect('formatos/ver/RECAJA/'.$numero);
			}
		} else {

			$attr=array(
				'class'  => 'ui-state-default ui-corner-all',
				'onclick'=> "javascript:window.close()",
				'value'  => 'Regresar'
			);

			$nombre          = $this->datasis->dameval('SELECT nombre FROM scaj WHERE cajero='.$dbcajero);
			$cont['form']    = &$form;
			$cont['monedas'] = $monedas;
			$cont['regresa'] = form_button($attr,'Regresar');
			$data['content'] = $this->load->view('view_rcaj',$cont, true);
			$data['title']   = '<h1>Recepci&oacute;n de cajero '.$nombre.' ('.$cajero.')</h1>'; //.' Fecha '.dbdate_to_human($fecha).'</h1>';
			$data['head']    = $this->rapyd->get_head();
			$data['head']   .= phpscript('nformat.js');
			$data['head']   .= script('plugins/jquery.numeric.pack.js');
			$data['head']   .= script('plugins/jquery.floatnumber.js');
			$data['head']   .= style('jquery.calculator.css');
			$data['head']   .= script('plugins/jquery.calculator.min.js');
			$data['head']   .= script('plugins/jquery.calculator-es.js');
			$this->load->view('view_ventanas', $data);
		}
	}


	//******************************************************************
	// Precierre
	function precierreVIEJO($caja=NULL,$cajero=NULL,$fecha=NULL){
		//$this->datasis->modulo_id('145',1);

		//Para cuando venga de datasis y sin parametros
		if(is_null($caja) || is_null($cajero) || is_null($fecha)){
			$redir=false;
			$usuario = $this->session->userdata('usuario');
			$mSQL    = 'SELECT a.cajero,b.caja FROM usuario AS a LEFT JOIN scaj AS b ON a.cajero=b.cajero WHERE us_codigo= ?';
			$query   = $this->db->query($mSQL,array($usuario));
			$rrow    = $query->first_row();
			$cajero  = trim($rrow->cajero);
			$caja    = trim($rrow->caja);
			if(empty($caja )) $caja = '99';
			$fecha   = date('Ymd');
			$url_submit='ventas/rcaj/precierre/process';
			if(empty($cajero)) return;
		}else{
			$url_submit="ventas/rcaj/precierre/${caja}/${cajero}/${fecha}/process";
			$redir=true;
		}

		$dbcajero = $this->db->escape($cajero);
		$dbfecha  = $this->db->escape($fecha);
		$this->rapyd->load('dataform');
		$cana=$this->datasis->dameval('SELECT COUNT(*) AS cana FROM rcaj WHERE cajero='.$dbcajero.' AND fecha='.$dbfecha);
		if($cana>0){
			$data['content'] = 'Cajero '.$cajero.' ya fue cerrado para la fecha '.dbdate_to_human($fecha).' ';
			if($redir) $data['content'] .= anchor('ventas/rcaj/filteredgrid/search','Regresar');
			$data['title']   = '<h1>Recepci&oacute;n de cajas</h1>';
			$data['head']    = $this->rapyd->get_head().script('jquery.pack.js');
			$this->load->view('view_ventanas', $data);
			return ;
		}

		//Chequea que tenga movimientos
		$cana=$this->datasis->dameval('SELECT COUNT(*) AS cana FROM sfpa WHERE cobrador='.$dbcajero.' AND f_factura='.$dbfecha);
		if($cana==0){
			$data['content'] = 'Cajero '.$cajero.' no tiene movimientos para la fecha '.dbdate_to_human($fecha).' ';
			if($redir) $data['content'] .= anchor('ventas/rcaj/filteredgrid/search','Regresar');
			$data['title']   = '<h1>Recepci&oacute;n de cajas</h1>';
			$data['head']    = $this->rapyd->get_head().script('jquery.pack.js');
			$this->load->view('view_ventanas', $data);
			return ;
		}

		//Chequea que exista la caja
		$cana=$this->datasis->dameval('SELECT COUNT(*) AS cana FROM banc WHERE codbanc='.$this->db->escape($caja));
		if(empty($cana)){
			$data['content'] = 'La caja de ventas y cobro '.$caja.' no existe, debe crearla o asignarle una caja existente al cajero '.$cajero.' para poder realizar el cierre.';
			if($redir) $data['content'] .= br().anchor('ventas/rcaj/filteredgrid/search','Regresar');
			$data['title']   = '<h1>Recepci&oacute;n de cajas</h1>';
			$data['head']    = $this->rapyd->get_head().script('jquery.pack.js');
			$this->load->view('view_ventanas', $data);
			return ;
		}
		//Fin de la existencia de la caja

		$form = new DataForm($url_submit);

		$attr=array(
			'class'  => 'ui-state-default ui-corner-all',
			'onclick'=> "javascript:window.location='".site_url('ventas/rcaj/filteredgrid')."'",
			'value'  => 'Regresar'
		);

		//Inicio del efectivo
		$denomi=array();
		$c_efe=0;
		$query = $this->db->query('SELECT a.tipo,a.denomina,b.cambiobs*a.denomina equivalencia,a.nombre FROM monebillet a JOIN mone b ON a.moneda=b.moneda ORDER BY a.tipo,a.moneda,a.denomina DESC');
		foreach ($query->result() as $i=>$row){
			$arr=array('EFE','cEFE');
			$nn=$arr[0];
			$denomi[$nn]=$row->denomina;
			$c_efe++;
			foreach($arr as $o=>$nobj){
				$obj = $nobj.$i;
				$denomi[$obj]=$row->denomina;
				$form->$obj = new inputField($row->nombre, $obj);
				$form->$obj->group=($row->tipo=='BI') ? 'Billetes': 'Monedas';
				$form->$obj->size=5+5*$o;
				$form->$obj->style='text-align:right';
				$form->$obj->rule='numeric';
				$form->$obj->autocomplete=false;
				if($o==1){
					$form->$obj->in=$sobj;
					$form->$obj->readonly=true;
					$form->$obj->type='inputhidden';
				}else{
					$form->$obj->css_class='cefectivo';
				}
				$sobj=$obj;
			}
		}
		$arr=array('OEFE'=>'Otras denominaciones','FEFE'=>'Fondo de caja (-)');
		foreach($arr AS $obj=>$titulo){
			$form->$obj = new inputField($titulo, $obj);
			$form->$obj->style='text-align:right';
			$form->$obj->css_class='efectivo';
			$form->$obj->rule='numeric';
			$form->$obj->size=10;
			$form->$obj->autocomplete=false;
		}
		//Fin del efectivo

		//Calculo del monto en retenciones e ISLR
		$retenciones=array();
		$sel=array('TRIM(tipo) AS tipo','SUM(monto) AS monto');
		$this->db->select($sel);
		$this->db->from('sfpa');
		$this->db->where('cobrador',$cajero);
		$this->db->where('fecha',$fecha);
		$this->db->where_in('tipo',array('RI','IR'));
		$this->db->group_by('tipo');
		$query = $this->db->get();
		foreach ($query->result() as $row){
			$retenciones[$row->tipo] = $row->monto;
		}

		//Inicio otras formas de pago
		$c_otrp=0;
		$mSQL='SELECT TRIM(a.tipo) AS tipo,a.nombre FROM tarjeta a WHERE a.tipo NOT IN (\'EF\',\'RP\',\'ND\',\'FD\') AND a.activo=\'S\'';
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $i=>$row){
			$c_otrp++;
			$arr=array('cOTR');
			foreach($arr as $o=>$nobj){
				$obj = $nobj.$row->tipo;
				$form->$obj = new inputField($row->nombre, $obj);
				$form->$obj->style='text-align:right';
				$form->$obj->size=10;
				$form->$obj->rule='numeric';
				$form->$obj->autocomplete=false;
				if(in_array($row->tipo,array('RI','IR','RP'))){
					$form->$obj->readonly=true;
					$form->$obj->type='inputhidden';
					$form->$obj->showformat='decimal';
					$form->$obj->insertValue=(isset($retenciones[$row->tipo]))? $retenciones[$row->tipo] : 0;
				}
			}
		}
		//Fin otras formas de pago

		$mSQL = '
		SELECT a.moneda, b.descrip
		FROM tarjeta a 
		JOIN mone    b ON a.moneda=b.moneda
		WHERE a.activo="S"
		GROUP BY moneda
		ORDER BY moneda DESC';
		$monedas = $this->datasis->dameareg($mSQL);



		//Inicio tabla Resumen
		$arr=array('TOTR'=>'Total de otras formas de pago','TEFE'=>'Total Efectivo','TGLOB'=>'Total Global','UFAC'=>'Ultima Factura');
		foreach($arr as $obj=>$titulo){
			$form->$obj = new inputField($titulo, $obj);
			$form->$obj->style='text-align:right';
			$form->$obj->css_class='efectivo';
			$form->$obj->rule='numeric';
			$form->$obj->readonly=true;
			$form->$obj->size=10;
			$form->$obj->autocomplete=false;
			$form->$obj->type='inputhidden';
		}
		$form->$obj->type='';

		$form->$obj->readonly=false;
		//$form->$obj->rule='required';
		$form->$obj->insertValue='';
		//fin Resumen

		$form->submit('btnsubmit','Cerrar cajero');
		$form->build_form();

		$this->rapyd->jquery[]='var denomi='.json_encode($denomi).';';
		$this->rapyd->jquery[]='$(":input").numeric(".");';
		$this->rapyd->jquery[]='$(":input").focus(function (){ $(this).select(); } );';
		$this->rapyd->jquery[]='$(":input").click(function (){ $(this).select(); } );';
		$this->rapyd->jquery[]='$(\'input[name^="cEFE"]\').bind("keyup",function() { gtotal(); });';
		$this->rapyd->jquery[]='$(\'input[name^="cOTR"]\').bind("keyup",function() { gtotal(); });';
		$this->rapyd->jquery[]='$(\'input[name^="FEFE"]\').bind("keyup",function() { gtotal(); });';
		$this->rapyd->jquery[]='$(\'input[name^="OEFE"]\').bind("keyup",function() { gtotal(); });';
		$this->rapyd->jquery[]='$("#df1").submit(function() { return confirm("Estas seguro de realizar el Pre-Cierre?"); })';
		$this->rapyd->jquery[]='$(".cefectivo").bind("keyup",
			function() {
				obj=this.name;
				mul=eval("denomi."+obj);
				valor=$(this).val();
				val=mul*valor;
				$("#c"+obj).val(roundNumber(val,2));
				$("#c"+obj+"_val").text(nformat(val,2));
				gtotal();
			});';
		$this->rapyd->jquery[]='
			function gtotal(){
				TEFE=TOTR=0;
				$(\'input[name^="cEFE"]\').each(function(i,e){
					if($(this).val().length>0)    TEFE = TEFE+parseFloat($(this).val());
				});
				$(\'input[name^="cOTR"]\').each(function(i,e){
					if($(this).val().length>0)
						TOTR = TOTR+parseFloat($(this).val());
				});
				if($("#OEFE").val().length>0) TEFE=TEFE+parseFloat($("#OEFE").val());
				if($("#FEFE").val().length>0) TEFE=TEFE-parseFloat($("#FEFE").val())

				$("#TEFE").val(roundNumber(TEFE,2));
				$("#TOTR").val(roundNumber(TOTR,2));
				$("#TGLOB").val(roundNumber(TOTR+TEFE,2));

				$("#TEFE_val").text(nformat(TEFE,2));
				$("#TOTR_val").text(nformat(TOTR,2));
				$("#TGLOB_val").text(nformat(TOTR+TEFE,2));
			}';
		$this->rapyd->jquery[]='$("input[name^=\'cOT\']").not("input[id$=\'IR\']").not("input[id$=\'RI\']").not("input[id$=\'RP\']").calculator( {showOn: "button",useThemeRoller:true,onClose: function(value, inst) { gtotal(); }, onClose: function(value, inst) { gtotal(); }} );';
		$this->rapyd->jquery[]='gtotal();';

		//hace el precierre
		if ($form->on_success()){
			$dbfecha  = $this->db->escape($fecha);
			$dbcajero = $this->db->escape($cajero);
			/*
			$mSQL="SELECT TRIM(c.tipo) AS tipo, IFNULL(SUM(aa.monto),0) AS monto, aa.moneda, SUM(aa.montod) AS montod,
				c.caja FROM
				(SELECT TRIM(b.tipo) AS tipo, b.monto AS monto, b.moneda, b.montod
				FROM sfac AS a
				JOIN sfpa AS b ON a.transac=b.transac AND a.numero=b.numero
				WHERE a.fecha=${dbfecha} AND (a.referen='E' OR a.inicial>0) AND b.cobrador=${dbcajero} AND a.tipo_doc<>'X' AND MID(a.numero,1,1)<>'_' AND b.tipo NOT IN ('RP','FD')
				UNION ALL
				SELECT a.fecha,TRIM(e.tipo),e.monto AS monto, e.moneda, e.montod
				FROM sfpa AS e
				WHERE e.f_factura=${dbfecha} AND e.cobrador=${dbcajero} AND e.tipo_doc IN ('AB','AN') AND e.tipo NOT IN ('NC','DE')
				UNION ALL
				SELECT TRIM(d.tipo),d.monto AS monto, d.moneda, d.montod
				FROM sfpa AS d
				WHERE d.f_factura=${dbfecha} AND d.cobrador=${dbcajero} AND d.tipo_doc = 'CC'
				) AS aa
				RIGHT JOIN tarjeta AS c ON aa.tipo=c.tipo GROUP BY c.tipo"; */
			//echo $mSQL;
			//exit();
			
			$mSQL="
			SELECT aa.fecha, TRIM(c.tipo) AS tipo, IFNULL(SUM(aa.monto),0) AS monto, aa.moneda, SUM(aa.montod) AS montod, c.caja
			FROM (
				SELECT b.fecha, TRIM(b.tipo) AS tipo, b.monto AS monto, b.moneda, b.montod
				FROM sfac AS a
				JOIN sfpa AS b ON a.transac=b.transac AND a.numero=b.numero
				WHERE a.fecha=${dbfecha} AND 
					  (a.referen='E' OR a.inicial>0) AND 
					  b.cobrador=${dbcajero} AND 
					  a.tipo_doc<>'X' AND 
					  MID(a.numero,1,1)<>'_' AND 
					  b.tipo NOT IN ('RP','FD') 
				UNION ALL
				SELECT e.fecha, TRIM(e.tipo),e.monto AS monto, e.moneda, e.montod
				FROM sfpa AS e
				WHERE e.f_factura=${dbfecha} AND 
					  e.cobrador=${dbcajero} AND 
					  e.tipo_doc IN ('AB','AN') AND 
					  e.tipo NOT IN ('NC','DE') 
				UNION ALL
				SELECT d.fecha, TRIM(d.tipo),d.monto AS monto, d.moneda, d.montod
				FROM sfpa AS d
				WHERE d.f_factura=${dbfecha} AND 
					  d.cobrador=${dbcajero} AND 
					  d.tipo_doc = 'CC'
			) AS aa
			RIGHT JOIN tarjeta AS c ON aa.tipo=c.tipo
			GROUP BY c.tipo
			HAVING monto > 0
			";

			//Toma en cuenta los retiros
			$rret=array();
			if ($this->db->table_exists('rret')){
				$retiquery = $this->db->query("SELECT TRIM(tipo) AS tipo,SUM(monto) AS monto FROM rret WHERE cajero=${dbcajero} AND fecha=${dbfecha} AND cierre IS NULL GROUP BY tipo");
				foreach ($retiquery->result() as $rreti){
					$rret[$rreti->tipo] = $rreti->monto;
				}
			}

			//Toma en cuenta los cambios de cheque
			$ccheq=0;
			$ccquery = $this->db->query("SELECT SUM(d.monto) AS monto FROM sfpa AS d WHERE d.f_factura=${dbfecha} AND d.cobrador=${dbcajero} AND d.tipo_doc = 'CC'");
			foreach ($ccquery->result() as $ccrow){
				$ccheq += $ccrow->monto;
			}

			
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				$str='';
				$ingreso= $rrecibido=$parcial=0;
				$numero = $this->datasis->fprox_numero('ningreso');
				$transac= $this->datasis->fprox_numero('ntransa');
				$arr    = array('numero'=>$numero);
				$fechahoy = ('Y-m-d');
				
				foreach ($query->result() as $row){
					if($row->tipo == 'EF'){
						$nobj='TEFE';
					}else{
						$nobj='cOTR'.$row->tipo;
					}

					$recibido = (isset($form->$nobj))? (empty($form->$nobj->newValue))? 0.00 :floatval($form->$nobj->newValue) : 0.00;
					if(array_key_exists($row->tipo, $rret)) $recibido += $rret[$row->tipo];
					if($row->monto!=0 || $recibido!=0){
						$monto = ($row->tipo=='EF')? $row->monto-$ccheq : $row->monto;
						$str.= $row->tipo.' '.$recibido.'  ';
						$arr['tipo']       = $row->tipo;
						$arr['recibido']   = $recibido;
						$arr['sistema']    = $monto;
						$arr['diferencia'] = $recibido-$monto;
						$arr['sistemad']   = $row->montod;
						$arr['diferenciad']= $recibido-$row->montod;
						$arr['moneda']     = $row->moneda;
						$fsql = $row->fecha;
						if($row->moneda=='USD'){
							$tasadivisa = $this->datasis->dameval("
							SELECT
							IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fsql' AND moneda = 'USD' LIMIT 1) IS NULL,
							(SELECT cambio FROM monecam WHERE fecha < '$fsql' AND moneda = 'USD' ORDER BY fecha DESC LIMIT 1),
							(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fsql' AND moneda = 'USD' LIMIT 1))
							FROM monecam LIMIT 1
							");
							$arr['recibidod']  = $recibido*$tasadivisa;
							$arr['cambio']     = $tasadivisa;
						}
						if($row->moneda=='EUR'){
							$tasadivisa = $this->datasis->dameval("
							SELECT
							IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fsql' AND moneda = 'EUR' LIMIT 1) IS NULL,
							(SELECT cambio FROM monecam WHERE fecha < '$fsql' AND moneda = 'EUR' ORDER BY fecha DESC LIMIT 1),
							(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fsql' AND moneda = 'EUR' LIMIT 1))
							FROM monecam LIMIT 1
							");
							$arr['recibidod']  = $recibido*$tasadivisa;
							$arr['cambio']     = $tasadivisa;
						}
						if($row->moneda=='COP'){
							$tasadivisa = $this->datasis->dameval("
							SELECT
							IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fsql' AND moneda = 'COP' LIMIT 1) IS NULL,
							(SELECT cambio FROM monecam WHERE fecha < '$fsql' AND moneda = 'COP' ORDER BY fecha DESC LIMIT 1),
							(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fsql' AND moneda = 'COP' LIMIT 1))
							FROM monecam LIMIT 1
							");
							$arr['recibidod']  = $recibido/$tasadivisa;
							$arr['cambio']     = $tasadivisa;
						}
						
						if($row->moneda=='VES'){
							$tasadivisa = 1;
						}
						$ingreso   += $monto;
						$rrecibido += $recibido;
						$mSQL = $this->db->insert_string('itrcaj', $arr);
						$this->db->query($mSQL);
					}
				}
				
				$arr = array(
					'numero'  => $numero,
					'transac' => $transac,
					'fecha'   => $fecha,
					'cajero'  => $cajero,
					'caja'    => $caja,
					'observa' => $str,
					'usuario' => $this->secu->usuario(),
					'tipo'    => ($rrecibido+$ingreso == 0)? 'F':'T',
					'recibido'=> $rrecibido,
					'ingreso' => $ingreso,
					'parcial' => $parcial
				);
				$mSQL = $this->db->insert_string('rcaj', $arr);
				$this->db->query($mSQL);

				$dbnumero=$this->db->escape($numero);

				$mSQL="
				UPDATE sfpa 
				JOIN sfac ON sfac.numero=sfpa.numero AND sfpa.tipo_doc=CONCAT(sfac.tipo_doc, IF(sfac.referen='M','E',sfac.referen))
				SET sfpa.cierre=${dbnumero}
				WHERE sfpa.f_factura = ${dbfecha} AND 
					  SUBSTRING(sfpa.tipo_doc,2,1)!='X' AND 
					  sfpa.cobrador = ${dbcajero} ";
				$this->db->query($mSQL);

				if($this->db->table_exists('rret')){
					$mSQL="
						UPDATE rret 
						SET cierre=${dbnumero} 
						WHERE cajero=${dbcajero} AND fecha=${dbfecha} AND cierre IS NULL";
					$this->db->query($mSQL);
				}
			}
			logusu('rcaj',"Pre-cerro cajero ${cajero} de ${fecha}, Ingreso:  ${ingreso}, Recibido: ${rrecibido}, Parcial: ${parcial}");
			
			if($redir){
				redirect('ventas/rcaj');
			}else{
				redirect('ventas/rcaj/precierre');
			}
		}

		$attr=array(
			'class'  => 'ui-state-default ui-corner-all',
			'onclick'=> "javascript:window.location='".site_url('ventas/rcaj')."'",
			'value'  => 'Regresar'
		);

		$cont['form']    = &$form;
		$cont['c_efe']   = $c_efe*2;
		$cont['c_otrp']  = $c_otrp;
		$cont['monedas'] = $monedas;
		$cont['regresa'] = form_button($attr,'Regresar');
		$data['content'] = $this->load->view('view_rcaj',$cont, true);
		$data['title']   = '<h1>Recepci&oacute;n de cajero '.$cajero.' Fecha '.dbdate_to_human($fecha).'</h1>';
		$data['head']    = $this->rapyd->get_head().phpscript('nformat.js').script('plugins/jquery.numeric.pack.js').script('plugins/jquery.floatnumber.js');
		$data['head']   .= style('jquery.calculator.css');
		$data['head']   .= script('plugins/jquery.calculator.min.js');
		$data['head']   .= script('plugins/jquery.calculator-es.js');
		$this->load->view('view_ventanas', $data);
	}


	function precierre1($caja=NULL,$cajero=NULL,$fecha=NULL){
		//$this->datasis->modulo_id('145',1);

		//Para cuando venga de datasis y sin parametros
		if(is_null($caja) || is_null($cajero) || is_null($fecha)){
			$redir=false;
			$usuario = $this->session->userdata('usuario');
			$mSQL    = 'SELECT a.cajero,b.caja FROM usuario AS a LEFT JOIN scaj AS b ON a.cajero=b.cajero WHERE us_codigo= ?';
			$query   = $this->db->query($mSQL,array($usuario));
			$rrow    = $query->first_row();
			$cajero  = trim($rrow->cajero);
			$caja    = trim($rrow->caja);
			if(empty($caja )) $caja = '99';
			$fecha   = date('Ymd');
			$url_submit='ventas/rcaj/precierre/process';
			if(empty($cajero)) return;
		}else{
			$url_submit="ventas/rcaj/precierre/${caja}/${cajero}/${fecha}/process";
			$redir=true;
		}

		$dbcajero = $this->db->escape($cajero);
		$dbfecha  = $this->db->escape($fecha);
		$this->rapyd->load('dataform');
		$cana=$this->datasis->dameval('SELECT COUNT(*) AS cana FROM rcaj WHERE cajero='.$dbcajero.' AND fecha='.$dbfecha);
		if($cana>0){
			$data['content'] = 'Cajero '.$cajero.' ya fue cerrado para la fecha '.dbdate_to_human($fecha).' ';
//			if($redir) $data['content'] .= anchor('ventas/rcaj/filteredgrid/search','Regresar');
			if($redir) $data['content'] .= anchor('ventas/rcaj/cajas','Regresar');

			$data['title']   = '<h1>Recepci&oacute;n de cajas</h1>';
			$data['head']    = $this->rapyd->get_head().script('jquery.pack.js');
			$this->load->view('view_ventanas', $data);
			return ;
		}

		//Chequea que tenga movimientos
		$cana=$this->datasis->dameval('SELECT COUNT(*) AS cana FROM sfpa WHERE cobrador='.$dbcajero.' AND f_factura='.$dbfecha);
		if($cana==0){
			$data['content'] = 'Cajero '.$cajero.' no tiene movimientos para la fecha '.dbdate_to_human($fecha).' ';
			//if($redir) $data['content'] .= anchor('ventas/rcaj/filteredgrid/search','Regresar');
			if($redir) $data['content'] .= anchor('ventas/rcaj/cajas','Regresar');
			$data['title']   = '<h1>Recepci&oacute;n de cajas</h1>';
			$data['head']    = $this->rapyd->get_head().script('jquery.pack.js');
			$this->load->view('view_ventanas', $data);
			return ;
		}

		//Chequea que exista la caja
		$cana=$this->datasis->dameval('SELECT COUNT(*) AS cana FROM banc WHERE codbanc='.$this->db->escape($caja));
		if(empty($cana)){
			$data['content'] = 'La caja de ventas y cobro '.$caja.' no existe, debe crearla o asignarle una caja existente al cajero '.$cajero.' para poder realizar el cierre.';
			//if($redir) $data['content'] .= br().anchor('ventas/rcaj/filteredgrid/search','Regresar');
			if($redir) $data['content'] .= br().anchor('ventas/rcaj/cajas','Regresar');
			$data['title']   = '<h1>Recepci&oacute;n de cajas</h1>';
			$data['head']    = $this->rapyd->get_head().script('jquery.pack.js');
			$this->load->view('view_ventanas', $data);
			return ;
		}
		//Fin de la existencia de la caja

		$form = new DataForm($url_submit);

		$attr=array(
			'class'  => 'ui-state-default ui-corner-all',
//			'onclick'=> "javascript:window.location='".site_url('ventas/rcaj/filteredgrid')."'",
			'onclick'=> "javascript:window.location='".site_url('ventas/rcaj/cajas')."'",
			'value'  => 'Regresar'
		);

		//Inicio del efectivo
		$denomi=array();
		$c_efe=0;
		$query = $this->db->query('SELECT a.tipo,a.denomina,b.cambiobs*a.denomina equivalencia,a.nombre FROM monebillet a JOIN mone b ON a.moneda=b.moneda ORDER BY a.tipo,a.moneda,a.denomina DESC');
		foreach ($query->result() as $i=>$row){
			$arr=array('EFE','cEFE');
			$nn=$arr[0];
			$denomi[$nn]=$row->denomina;
			$c_efe++;
			foreach($arr as $o=>$nobj){
				$obj = $nobj.$i;
				$denomi[$obj]=$row->denomina;
				$form->$obj = new inputField($row->nombre, $obj);
				$form->$obj->group=($row->tipo=='BI') ? 'Billetes': 'Monedas';
				$form->$obj->size=5+5*$o;
				$form->$obj->style='text-align:right';
				$form->$obj->rule='numeric';
				$form->$obj->autocomplete=false;
				if($o==1){
					$form->$obj->in=$sobj;
					$form->$obj->readonly=true;
					$form->$obj->type='inputhidden';
				}else{
					$form->$obj->css_class='cefectivo';
				}
				$sobj=$obj;
			}
		}
		$arr=array('OEFE'=>'Otras denominaciones','FEFE'=>'Fondo de caja (-)');
		foreach($arr AS $obj=>$titulo){
			$form->$obj = new inputField($titulo, $obj);
			$form->$obj->style='text-align:right';
			$form->$obj->css_class='efectivo';
			$form->$obj->rule='numeric';
			$form->$obj->size=10;
			$form->$obj->autocomplete=false;
		}
		//Fin del efectivo

		//Calculo del monto en retenciones e ISLR
		$retenciones=array();
		$sel=array('TRIM(tipo) AS tipo','SUM(monto) AS monto');
		$this->db->select($sel);
		$this->db->from('sfpa');
		$this->db->where('cobrador',$cajero);
		$this->db->where('fecha',$fecha);
		$this->db->where_in('tipo',array('RI','IR'));
		$this->db->group_by('tipo');
		$query = $this->db->get();
		foreach ($query->result() as $row){
			$retenciones[$row->tipo] = $row->monto;
		}

		//Inicio otras formas de pago
		$c_otrp=0;
		$mSQL='SELECT TRIM(a.tipo) AS tipo,a.nombre FROM tarjeta a WHERE a.tipo NOT IN (\'EF\',\'RP\',\'ND\',\'FD\') AND a.activo=\'S\'';
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $i=>$row){
			$c_otrp++;
			$arr=array('cOTR');
			foreach($arr as $o=>$nobj){
				$obj = $nobj.$row->tipo;
				$form->$obj = new inputField($row->nombre, $obj);
				$form->$obj->style='text-align:right';
				$form->$obj->size=10;
				$form->$obj->rule='numeric';
				$form->$obj->autocomplete=false;
				if(in_array($row->tipo,array('RI','IR','RP'))){
					$form->$obj->readonly=true;
					$form->$obj->type='inputhidden';
					$form->$obj->showformat='decimal';
					$form->$obj->insertValue=(isset($retenciones[$row->tipo]))? $retenciones[$row->tipo] : 0;
				}

			}
		}
		//Fin otras formas de pago

		//Inicio tabla Resumen
		$arr=array('TOTR'=>'Total de otras formas de pago','TEFE'=>'Total Efectivo','TGLOB'=>'Total Global','UFAC'=>'Ultima Factura');
		foreach($arr as $obj=>$titulo){
			$form->$obj = new inputField($titulo, $obj);
			$form->$obj->style='text-align:right';
			$form->$obj->css_class='efectivo';
			$form->$obj->rule='numeric';
			$form->$obj->readonly=true;
			$form->$obj->size=10;
			$form->$obj->autocomplete=false;
			$form->$obj->type='inputhidden';
		}
		$form->$obj->type='';

		$form->$obj->readonly=false;
		//$form->$obj->rule='required';
		$form->$obj->insertValue='';
		//fin Resumen

		$form->submit('btnsubmit','Cerrar cajero');
		$form->build_form();

		$this->rapyd->jquery[]='var denomi='.json_encode($denomi).';';
		$this->rapyd->jquery[]='$(":input").numeric(".");';
		$this->rapyd->jquery[]='$(":input").focus(function (){ $(this).select(); } );';
		$this->rapyd->jquery[]='$(":input").click(function (){ $(this).select(); } );';
		$this->rapyd->jquery[]='$(\'input[name^="cEFE"]\').bind("keyup",function() { gtotal(); });';
		$this->rapyd->jquery[]='$(\'input[name^="cOTR"]\').bind("keyup",function() { gtotal(); });';
		$this->rapyd->jquery[]='$(\'input[name^="FEFE"]\').bind("keyup",function() { gtotal(); });';
		$this->rapyd->jquery[]='$(\'input[name^="OEFE"]\').bind("keyup",function() { gtotal(); });';
		$this->rapyd->jquery[]='$("#df1").submit(function() { return confirm("Estas seguro de realizar el Pre-Cierre?"); })';
		$this->rapyd->jquery[]='$(".cefectivo").bind("keyup",
			function() {
				obj=this.name;
				mul=eval("denomi."+obj);
				valor=$(this).val();
				val=mul*valor;
				$("#c"+obj).val(roundNumber(val,2));
				$("#c"+obj+"_val").text(nformat(val,2));
				gtotal();
			});';
		$this->rapyd->jquery[]='function gtotal(){
			TEFE=TOTR=0;
			$(\'input[name^="cEFE"]\').each(function(i,e){
				if($(this).val().length>0)    TEFE = TEFE+parseFloat($(this).val());
			});
			$(\'input[name^="cOTR"]\').each(function(i,e){
				if($(this).val().length>0)
					TOTR = TOTR+parseFloat($(this).val());
			});
			if($("#OEFE").val().length>0) TEFE=TEFE+parseFloat($("#OEFE").val());
			if($("#FEFE").val().length>0) TEFE=TEFE-parseFloat($("#FEFE").val())

			$("#TEFE").val(roundNumber(TEFE,2));
			$("#TOTR").val(roundNumber(TOTR,2));
			$("#TGLOB").val(roundNumber(TOTR+TEFE,2));

			$("#TEFE_val").text(nformat(TEFE,2));
			$("#TOTR_val").text(nformat(TOTR,2));
			$("#TGLOB_val").text(nformat(TOTR+TEFE,2));
		}';
		$this->rapyd->jquery[]='$("input[name^=\'cOT\']").not("input[id$=\'IR\']").not("input[id$=\'RI\']").not("input[id$=\'RP\']").calculator( {showOn: "button",useThemeRoller:true,onClose: function(value, inst) { gtotal(); }, onClose: function(value, inst) { gtotal(); }} );';
		$this->rapyd->jquery[]='gtotal();';

		//hace el precierre
		if ($form->on_success()){
			$dbfecha  = $this->db->escape($fecha);
			$dbcajero = $this->db->escape($cajero);
			
			$mSQL="
			SELECT aa.fecha, TRIM(c.tipo) AS tipo, IFNULL(SUM(aa.monto),0) AS monto, aa.moneda, SUM(aa.montod) AS montod, c.caja
			FROM (
			SELECT b.fecha, TRIM(b.tipo) AS tipo, b.monto AS monto, b.moneda, b.montod
			FROM sfac AS a
			JOIN sfpa AS b ON a.transac=b.transac AND a.numero=b.numero
			WHERE a.fecha=${dbfecha} AND (a.referen='E' OR a.inicial>0) AND b.cobrador=${dbcajero} AND a.tipo_doc<>'X' AND MID(a.numero,1,1)<>'_' AND b.tipo NOT IN ('RP','FD') UNION ALL
			SELECT e.fecha, TRIM(e.tipo),e.monto AS monto, e.moneda, e.montod
			FROM sfpa AS e
			WHERE e.f_factura=${dbfecha} AND e.cobrador=${dbcajero} AND e.tipo_doc IN ('AB','AN') AND e.tipo NOT IN ('NC','DE') UNION ALL
			SELECT d.fecha, TRIM(d.tipo),d.monto AS monto, d.moneda, d.montod
			FROM sfpa AS d
			WHERE d.f_factura=${dbfecha} AND d.cobrador=${dbcajero} AND d.tipo_doc = 'CC') AS aa
			RIGHT JOIN tarjeta AS c ON aa.tipo=c.tipo
			GROUP BY c.tipo
			HAVING monto > 0
			";

			//Toma en cuenta los retiros
			$rret=array();
			if ($this->db->table_exists('rret')){
				$retiquery = $this->db->query("SELECT TRIM(tipo) AS tipo,SUM(monto) AS monto FROM rret WHERE cajero=${dbcajero} AND fecha=${dbfecha} AND cierre IS NULL GROUP BY tipo");
				foreach ($retiquery->result() as $rreti){
					$rret[$rreti->tipo] = $rreti->monto;
				}
			}

			//Toma en cuenta los cambios de cheque
			$ccheq=0;
			$ccquery = $this->db->query("SELECT SUM(d.monto) AS monto FROM sfpa AS d WHERE d.f_factura=${dbfecha} AND d.cobrador=${dbcajero} AND d.tipo_doc = 'CC'");
			foreach ($ccquery->result() as $ccrow){
				$ccheq += $ccrow->monto;
			}

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				$str='';
				$ingreso= $rrecibido=$parcial=0;
				$numero = $this->datasis->fprox_numero('ningreso');
				$transac= $this->datasis->fprox_numero('ntransa');
				$arr    = array('numero'=>$numero);
				$fechahoy = ('Y-m-d');
				
				foreach ($query->result() as $row){
					if($row->tipo == 'EF'){
						$nobj='TEFE';
					}else{
						$nobj='cOTR'.$row->tipo;
					}

					$recibido = (isset($form->$nobj))? (empty($form->$nobj->newValue))? 0.00 :floatval($form->$nobj->newValue) : 0.00;
					if(array_key_exists($row->tipo, $rret)) $recibido += $rret[$row->tipo];
					if($row->monto!=0 || $recibido!=0){
						$monto = ($row->tipo=='EF')? $row->monto-$ccheq : $row->monto;
						$str.= $row->tipo.' '.$recibido.'  ';
						$arr['tipo']       = $row->tipo;
						$arr['recibido']   = $recibido;
						$arr['sistema']    = $monto;
						$arr['diferencia'] = $recibido-$monto;
						$arr['sistemad']   = $row->montod;
						$arr['diferenciad']= $recibido-$row->montod;
						$arr['moneda']     = $row->moneda;
						$fsql = $row->fecha;
						if($row->moneda=='USD'){
							$tasadivisa = $this->datasis->dameval("
							SELECT
							IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fsql' AND moneda = 'USD' LIMIT 1) IS NULL,
							(SELECT cambio FROM monecam WHERE fecha < '$fsql' AND moneda = 'USD' ORDER BY fecha DESC LIMIT 1),
							(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fsql' AND moneda = 'USD' LIMIT 1))
							FROM monecam LIMIT 1
							");
							$arr['recibidod']  = $recibido*$tasadivisa;
							$arr['cambio']     = $tasadivisa;
						}
						if($row->moneda=='EUR'){
							$tasadivisa = $this->datasis->dameval("
							SELECT
							IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fsql' AND moneda = 'EUR' LIMIT 1) IS NULL,
							(SELECT cambio FROM monecam WHERE fecha < '$fsql' AND moneda = 'EUR' ORDER BY fecha DESC LIMIT 1),
							(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fsql' AND moneda = 'EUR' LIMIT 1))
							FROM monecam LIMIT 1
							");
							$arr['recibidod']  = $recibido*$tasadivisa;
							$arr['cambio']     = $tasadivisa;
						}
						if($row->moneda=='COP'){
							$tasadivisa = $this->datasis->dameval("
							SELECT
							IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fsql' AND moneda = 'COP' LIMIT 1) IS NULL,
							(SELECT cambio FROM monecam WHERE fecha < '$fsql' AND moneda = 'COP' ORDER BY fecha DESC LIMIT 1),
							(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fsql' AND moneda = 'COP' LIMIT 1))
							FROM monecam LIMIT 1
							");
							$arr['recibidod']  = $recibido/$tasadivisa;
							$arr['cambio']     = $tasadivisa;
						}
						
						if($row->moneda=='VES'){
							$tasadivisa = 1;
						}
						$ingreso   += $monto;
						$rrecibido += $recibido;
						$mSQL = $this->db->insert_string('itrcaj', $arr);
						$this->db->query($mSQL);
					}
					
				}
				
				$arr = array(
					'numero'  => $numero,
					'transac' => $transac,
					'fecha'   => $fecha,
					'cajero'  => $cajero,
					'caja'    => $caja,
					'observa' => $str,
					'usuario' => $this->secu->usuario(),
					'tipo'    => ($rrecibido+$ingreso == 0)? 'F':'T',
					'recibido'=> $rrecibido,
					'ingreso' => $ingreso,
					'parcial' => $parcial
				);
				$mSQL = $this->db->insert_string('rcaj', $arr);
				$this->db->query($mSQL);

				$dbnumero=$this->db->escape($numero);

				$mSQL="
				UPDATE sfpa 
				SET cierre=${dbnumero}
				WHERE f_factura=${dbfecha} 
					AND SUBSTRING(tipo_doc,2,1)!='X' 
					AND cobrador=${dbcajero} 
					AND (cierre IS NULL OR cierre='') ";


				$this->db->query($mSQL);

				if($this->db->table_exists('rret')){
					$mSQL="UPDATE rret SET cierre=${dbnumero} WHERE cajero=${dbcajero} AND fecha=${dbfecha} AND cierre IS NULL";
					$this->db->query($mSQL);
				}
			}
			logusu('rcaj',"Pre-cerro cajero ${cajero} de ${fecha}, Ingreso:  ${ingreso}, Recibido: ${rrecibido}, Parcial: ${parcial}");
			redirect('formatos/ver/RECAJA/'.$numero);
			
			if($redir){
				redirect('ventas/rcaj');
			}else{
				redirect('ventas/rcaj/precierre');
			}
		}

		$attr=array(
			'class'  => 'ui-state-default ui-corner-all',
			'onclick'=> "javascript:window.location='".site_url('ventas/rcaj')."'",
			'value'  => 'Regresar'
		);

		$cont['form']    = &$form;
		$cont['c_efe']   = $c_efe*2;
		$cont['c_otrp']  = $c_otrp;
		$cont['regresa'] = form_button($attr,'Regresar');
		$data['content'] = $this->load->view('view_rcaj',$cont, true);
		$data['title']   = '<h1>Recepci&oacute;n de cajero '.$cajero.' Fecha '.dbdate_to_human($fecha).'</h1>';
		$data['head']    = $this->rapyd->get_head().phpscript('nformat.js').script('plugins/jquery.numeric.pack.js').script('plugins/jquery.floatnumber.js');
		$data['head']   .= style('jquery.calculator.css');
		$data['head']   .= script('plugins/jquery.calculator.min.js');
		$data['head']   .= script('plugins/jquery.calculator-es.js');
		$this->load->view('view_ventanas', $data);
	}


	//******************************************************************
	// Precierre Hotelero
	function precierreh($caja=NULL, $cajero=NULL){
		//Para cuando venga de PDV y sin parametros lo lee del usuario
		if( is_null($cajero)){
			$redir=false;
			$usuario = $this->session->userdata('usuario');
			$mSQL = '
				SELECT a.cajero,b.caja 
				FROM usuario AS a LEFT 
				JOIN scaj AS b ON a.cajero=b.cajero 
				WHERE us_codigo='.$this->db->escape($usuario);
			$musu    = $this->datasis->damereg($mSQL);

			$cajero  = trim($musu['cajero']);
			$caja    = trim($musu['caja']);
			if(empty($caja )) $caja = '99';
			$fecha   = date('Ymd');
			$url_submit="ventas/rcaj/precierreh/$caja/${cajero}/process";
			if(empty($cajero)) return;
		} else {
			//Valida que existe el cajero
			$mSQL   = '
				SELECT COUNT(*) 
				FROM scaj 
				WHERE cajero='.$this->db->escape($cajero);
			$existe = $this->datasis->dameval($mSQL);
			if( $existe != 1 ) {
				echo 'Cajero no existe '.$cajero.' '.$mSQL;
				return;
			}
			$url_submit = "ventas/rcaj/precierreh/${caja}/${cajero}/process";
			$redir=true;
		}
		$caja  = '99';
		$dbcajero = $this->db->escape($cajero);
		$this->rapyd->load('dataform');

		$mSQL = '
			SELECT max(a.fecha) AS fecha 
			FROM sfpa a 
			JOIN tarjeta b ON a.tipo = b.tipo
			WHERE a.cobrador='.$dbcajero.' AND 
				  (a.cierre IS NULL OR a.cierre="") AND 
				  a.tipo<>"PH" AND
				  b.cierre = "S"
		';
		$fecha   = $this->datasis->dameval($mSQL);
		$dbfecha = $this->db->escape($fecha);

		//Chequea que tenga movimientos
		$mSQL = '
			SELECT COUNT(*) AS cana 
			FROM sfpa a
			JOIN tarjeta b ON a.tipo = b.tipo
			WHERE a.cobrador='.$dbcajero.' AND 
				  (a.cierre IS NULL OR a.cierre="") AND 
				  a.tipo<>"PH" AND
				  b.cierre = "S"
				  ';
		$cana = $this->datasis->dameval($mSQL); 
		if($cana == 0){
			$data['content'] = '<h1>Cajero '.$cajero.' no tiene movimientos para la fecha '.dbdate_to_human($fecha).'</h1>';
			if($redir) $data['content'] .= anchor('ventas/rcaj/cajas','Regresar');
			$data['title']   = '<h1>Recepci&oacute;n de cajas</h1>';
			$data['head']    = $this->rapyd->get_head().script('jquery.pack.js');
			$this->load->view('view_ventanas', $data);
			return ;
		}

		$form = new DataForm($url_submit);
		$attr=array(
			'class'  => 'ui-state-default ui-corner-all',
			'onclick'=> 'javascript:window.location="'.site_url('ventas/rcaj/cajas').'"',
			'value'  => 'Regresar'
		);

		$nomval = [];
		$mSQL   = '
			SELECT TRIM(a.tipo) AS tipo, a.nombre, a.efectivo, a.moneda
			FROM tarjeta a 
			WHERE a.cierre="S" AND 
				  a.activo="S"
			ORDER BY moneda DESC, efectivo, tipo
		';
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$obj = $row->efectivo.$row->moneda.$row->tipo;
			$nomval[] = $obj;
			$form->$obj = new inputField($row->nombre, $obj);
			$form->$obj->style='text-align:right';
			$form->$obj->size=10;
			$form->$obj->rule='numeric';
			$form->$obj->autocomplete=false;
		}
		//Fin otras formas de pago

		$mSQL = '
		SELECT a.moneda, b.descrip
		FROM tarjeta a 
		JOIN mone    b ON a.moneda=b.moneda
		WHERE a.activo="S"
		GROUP BY moneda
		ORDER BY moneda DESC';
		$monedas = $this->datasis->dameareg($mSQL);

		$form->submit('btnsubmit','Cerrar cajero');
		$form->build_form();

		$this->rapyd->jquery[]='$(":input").numeric(".");';

		foreach($nomval as $nv){
			$this->rapyd->jquery[]='$(\'input[name^="'.$nv.'"]\').bind("keyup",function() { gtotal(); });';
		}

		$this->rapyd->jquery[]='
		$("#df1").submit(
			function() { 
				gg = confirm("Estas seguro de realizar el Pre-Cierre?"); 
				return gg; 
			}
		)';

		$totales = '';
		$sumas   = '';
		$totot   = '';
		foreach($monedas as $mm){
			$mone     = $mm['moneda'];
			$totales .= 'T'.$mone."=0;";
			$sumas   .= '
			$(\'input[name*="'.$mone.'"]\').each(function(i,e){
				if($(this).val().length>0) T'.$mone.' = T'.$mone.'+parseFloat($(this).val());
			});';
			$totot .= '
			$("#T'.$mone.'").text(nformat(T'.$mone.',2));
			';
		}

		$this->rapyd->jquery[]='
		function gtotal(){
			'.$totales.'
			'.$sumas.'
			'.$totot.'
		}';

		$this->rapyd->jquery[]='gtotal();';

		//----------------------------------------
		// Guarda el precierre
		if ($form->on_success()){
			$dbfecha  = $this->db->escape($fecha);
			$dbcajero = $this->db->escape($cajero);

			//Toma en cuenta los retiros
			$rret = array();
			if ($this->db->table_exists('rret')){
				$mSQL = '
					SELECT TRIM(tipo) AS tipo,SUM(monto) AS monto 
					FROM rret 
					WHERE cajero = '.$dbcajero.' AND 
						  fecha  = '.$dbfecha.'  AND 
						  cierre IS NULL 
					GROUP BY tipo';
				$retiquery = $this->db->query($mSQL);
				foreach ($retiquery->result() as $rreti){
					$rret[$rreti->tipo] = $rreti->monto;
				}
			}

			//Toma en cuenta los cambios de cheque
			$ccheq = 0;
			$ccquery = $this->db->query("SELECT SUM(d.monto) AS monto FROM sfpa AS d WHERE d.f_factura=${dbfecha} AND d.cobrador=${dbcajero} AND d.tipo_doc='CC'");
			foreach ($ccquery->result() as $ccrow){
				$ccheq += $ccrow->monto;
			}

			$mSQL1="
			SELECT IF(aa.fecha IS NULL,${dbfecha}, aa.fecha) fecha, TRIM(c.tipo) tipo, IFNULL(SUM(aa.monto),0) monto, COALESCE(aa.moneda,c.moneda) moneda, SUM(COALESCE(aa.montod,0)) montod, c.caja, c.cierre, c.efectivo
			FROM (
				SELECT b.fecha, TRIM(b.tipo) AS tipo, b.monto AS monto, b.moneda, b.montod
				FROM sfac AS a
				JOIN sfpa AS b ON a.transac=b.transac AND a.numero=b.numero
				WHERE b.cierre IS NULL AND (a.referen='E' OR a.inicial>0) AND b.cobrador=${dbcajero} AND a.tipo_doc<>'X' AND MID(a.numero,1,1)<>'_' AND b.tipo NOT IN ('RP','FD', 'PH') 
			UNION ALL
				SELECT e.fecha, TRIM(e.tipo),e.monto AS monto, e.moneda, e.montod
				FROM sfpa AS e
				WHERE e.cierre IS NULL AND e.cobrador=${dbcajero} AND e.tipo_doc IN ('AB','AN') AND e.tipo NOT IN ('NC','DE', 'PH') 
			UNION ALL
				SELECT d.fecha, TRIM(d.tipo),d.monto AS monto, d.moneda, d.montod
				FROM sfpa AS d
				WHERE d.cierre IS NULL AND d.cobrador=${dbcajero} AND d.tipo_doc = 'CC' AND d.tipo<>'PH'
			) AS aa
			RIGHT JOIN tarjeta AS c ON aa.tipo=c.tipo
			WHERE c.activo = 'S' AND c.tipo NOT IN ('PH','PI','TX') AND c.dbanco<>'S' 
			GROUP BY c.tipo
			";

			$query = $this->db->query($mSQL1);
			if ($query->num_rows() > 0){
				$str      = '';
				$ingreso  = $rrecibido = $parcial = 0;
				$numero   = $this->datasis->fprox_numero('ningreso');
				$transac  = $this->datasis->fprox_numero('ntransa');
				$arr      = array('numero'=>$numero);
				$fechahoy = ('Y-m-d');
				
				foreach ($query->result() as $row){
					$recibido = 0.00;
					foreach($nomval AS $reci ){
						if ($reci==$row->efectivo.$row->moneda.$row->tipo){
							$recibido = floatval($form->$reci->newValue);
						}
					}

					if($row->cierre == 'N'){
						if($row->moneda=='VES'){
							$recibido  = $row->monto;
							$recibidod = $row->montod;
						} else {
							$recibido  = $row->montod;
							$recibidod = $row->monto;
						}
					}

					if($row->monto!=0 || $recibido!=0){
						$monto       = $row->monto;
						$str        .= $row->tipo.' '.$recibido.'  ';
						$arr['tipo'] = $row->tipo;

						$calculo = $this->datasis->dameval('SELECT calculo FROM mone WHERE moneda=?',$row->moneda);

						$arr['sistema']  = $monto;
						$arr['sistemad'] = $row->montod;
						$arr['moneda']   = $row->moneda;

						$fsql       = $row->fecha;
						$tasadivisa = $this->datasis->tasafechaeu($fsql,'oficial',$row->moneda);

						if($row->moneda=='VES'){
							$tasadivisa = $this->datasis->tasafechaeu($fsql,'oficial','USD');
							$calculo    = $this->datasis->dameval('SELECT calculo FROM mone WHERE moneda=?','USD');
							$arr['recibido']   = $recibido;
							$arr['diferencia'] = $recibido-$monto;

							if ($calculo=='D')
								$arr['recibidod']  = round($recibido/$tasadivisa,2);
							else
								$arr['recibidod']  = round($recibido*$tasadivisa,2);

							$arr['diferenciad']= $arr['recibidod']-$row->montod;

						} else {  // Trata las demas monedas
							$arr['recibidod']   = $recibido;
							if ($calculo=='D')
								$arr['recibido']  = round($recibido*$tasadivisa,2);
							else
								$arr['recibido']  = round($recibido/$tasadivisa,2);
							
							$arr['cambio']      = $tasadivisa;
							$arr['diferenciad'] = $recibido-$row->montod;
							$arr['diferencia']  = $arr['recibido']-$monto;
						}

						$ingreso   += $monto;
						$rrecibido += $recibido;

						$mSQL = $this->db->insert_string('itrcaj', $arr);
						$this->db->query($mSQL);
					}
				}
				
				$arr = array(
					'numero'  => $numero,
					'transac' => $transac,
					'fecha'   => $fecha,
					'cajero'  => $cajero,
					'caja'    => $caja,
					'observa' => $str,
					'usuario' => $this->secu->usuario(),
					'tipo'    => ($rrecibido+$ingreso == 0)? 'F':'T',
					'recibido'=> $rrecibido,
					'ingreso' => $ingreso,
					'parcial' => $parcial
				);
				$mSQL = $this->db->insert_string('rcaj', $arr);
				$this->db->query($mSQL);

				$dbnumero=$this->db->escape($numero);

				$mSQL='
					UPDATE sfpa a 
					JOIN   tarjeta b ON a.tipo=b.tipo
					SET a.cierre='.$dbnumero.'
					WHERE SUBSTRING(a.tipo_doc,2,1)!="X" AND 
						  a.cobrador='.$dbcajero.' AND 
						  (a.cierre IS NULL OR a.cierre="") AND
						  b.dbanco<>"S" 
				';
				$this->db->query($mSQL);

				if($this->db->table_exists('rret')){
					$mSQL="UPDATE rret SET cierre=${dbnumero} WHERE cajero=${dbcajero} AND fecha=${dbfecha} AND cierre IS NULL";
					$this->db->query($mSQL);
				}
			}
			logusu('rcaj',"Pre-cerro cajero ${cajero} de ${fecha}, Ingreso: ${ingreso}, Recibido: ${rrecibido}, Parcial: ${parcial}");

			if($redir){
				redirect('ventas/rcaj/cajas/'.$numero);
			}else{
				redirect('formatos/ver/RECAJA/'.$numero);
			}
		} else {

			$attr=array(
				'class'  => 'ui-state-default ui-corner-all',
				'onclick'=> "javascript:window.close()",
				'value'  => 'Regresar'
			);

			$nombre          = $this->datasis->dameval('SELECT nombre FROM scaj WHERE cajero='.$dbcajero);
			$cont['form']    = &$form;
			$cont['monedas'] = $monedas;
			$cont['regresa'] = form_button($attr,'Regresar');
			$data['content'] = $this->load->view('view_rcaj',$cont, true);
			$data['title']   = '<h1>Recepci&oacute;n de cajero '.$nombre.' ('.$cajero.')</h1>'; //.' Fecha '.dbdate_to_human($fecha).'</h1>';
			$data['head']    = $this->rapyd->get_head();
			$data['head']   .= phpscript('nformat.js');
			$data['head']   .= script('plugins/jquery.numeric.pack.js');
			$data['head']   .= script('plugins/jquery.floatnumber.js');
			$data['head']   .= style('jquery.calculator.css');
			$data['head']   .= script('plugins/jquery.calculator.min.js');
			$data['head']   .= script('plugins/jquery.calculator-es.js');
			$this->load->view('view_ventanas', $data);
		}
	}

	//******************************************************************
	// Termino de Cierre 
	function forcierre($numero){
		$this->rapyd->load('dataform');
		$dbnumero = $this->db->escape($numero);
		$cana     = $this->datasis->dameval('SELECT COUNT(*) FROM rcaj WHERE tipo="T" AND numero='.$dbnumero);

		if($cana<1){
			$data['content'] = 'El efecto a cerrar es inv&aacute;lido o ya fue cerrado '.anchor('ventas/rcaj/cajas','Regresar');
			$data['title']   = '<h1>Recepci&oacute;n de cajas</h1>';
			$data['head']    = $this->rapyd->get_head().script('jquery.pack.js').script('plugins/jquery.numeric.pack.js').script('plugins/jquery.floatnumber.js');
			$this->load->view('view_ventanas', $data);
			return ;
		} else {
			$caja=$this->datasis->dameval('SELECT caja FROM rcaj WHERE tipo="T" AND numero='.$dbnumero);
			if(empty($caja)){
				$data['content'] = 'Falta registro de la caja '.anchor('ventas/rcaj/cajas','Regresar');
				$data['title']   = '<h1>Recepci&oacute;n de cajas</h1>';
				$data['head']    = $this->rapyd->get_head().script('jquery.pack.js').script('plugins/jquery.numeric.pack.js').script('plugins/jquery.floatnumber.js');
				$this->load->view('view_ventanas', $data);
				return ;
			}
		}

		$mSQL = '
			SELECT CONCAT(TRIM(a.cajero)," ",b.nombre) cajero 
			FROM rcaj a 
			JOIN scaj b ON a.cajero=b.cajero 
			WHERE a.tipo="T" AND a.numero='.$dbnumero;
		$nomcajero = $this->datasis->dameval($mSQL);
		$form      = new DataForm("ventas/rcaj/forcierre/${numero}/process");

		$attr=array(
			'class'  => 'ui-state-default ui-corner-all',
			'onclick'=> "javascript:window.location='".site_url('ventas/rcaj/cajas')."'",
			'value'  => 'Regresar'
		);

		$totales  = array(0,0,0,0);
		$totalesd = array(0,0,0,0);
		$totalese = array(0,0,0,0);
		$totalesp = array(0,0,0,0);
		$retiros  = array();

		// Totaliza Retiros
		$sel = ['TRIM(a.tipo) AS tipo','SUM(a.monto) AS monto', 'b.moneda'];
		$this->db->select($sel);
		$this->db->from('rret    a');
		$this->db->join('tarjeta b', 'a.tipo=b.tipo');
		$this->db->where('a.cierre',$numero);
		$this->db->where('b.efectivo','S');
		$this->db->group_by('tipo');
		$query = $this->db->get();
		foreach ($query->result() as $row){
			$retiros[$row->tipo] = $row->monto;
		}

		$mSQL='
		SELECT tipo, nombre, moneda, fecha, proveed, caja, cajat,
			   SUM(retiro)       retiro,
			   SUM(recibido)     recibido, 
			   SUM(sistema)      sistema, 
			   SUM(diferencia)   diferencia, 
		       SUM(recibidod)    recibidod, 
		       SUM(sistemad)     sistemad, 
		       SUM(diferenciad)  diferenciad
		FROM (
		SELECT TRIM(c.tipo) tipo, c.nombre, c.moneda, a.fecha, c.proveed, a.caja, c.caja cajat, 
		       0 retiro,
			   b.recibido,
			   b.sistema, 
			   b.diferencia, 
		       b.recibidod, 
		       b.sistemad, 
		       b.diferenciad 
		FROM rcaj    a
		JOIN itrcaj  b ON a.numero = b.numero
		JOIN tarjeta c ON c.tipo   = b.tipo
		WHERE a.numero = '.$dbnumero.' AND c.cierre = "S"
		UNION ALL 
		SELECT TRIM(c.tipo) tipo, 
			   c.nombre, 
			   c.moneda, 
			   curdate() 
			   fecha, 
			   c.proveed, 
			   "99" caja, 
			   c.caja cajat, 
		       0 retiro,
			   0 recibido,
			   0 sistema, 
			   0 diferencia, 
		       0 recibidod, 
		       0 sistemad, 
		       0 diferenciad 
		FROM tarjeta c
		WHERE c.cierre="S" AND c.activo="S" 
		) fpag
		GROUP BY tipo
		';

		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			//VES
			$arr = array('retiro','recibido','sistema','diferencia','moneda');
			foreach ($query->result() as $i=>$row){
				if($row->moneda=='VES'){
					foreach($arr as $o=>$nobj){
						$obj = $nobj.$row->tipo;
						if($nobj   != 'moneda') $totales[$o] += $row->$nobj;
						$form->$obj = new inputField('('.$row->tipo.') '.$row->nombre, $obj);
						$form->$obj->style = 'text-align:right';
						if($nobj!='moneda') $form->$obj->css_class ='inputnum';
						if($nobj=='retiro'){
							$form->$obj->insertValue = (isset($retiros[$row->tipo]))? $retiros[$row->tipo] : '0.00' ;
							$form->$obj->showformat  = 'decimal';
						}else{
							if( $nobj != 'moneda' ){
								$form->$obj->insertValue = round($row->$nobj,2);
								$form->$obj->rule = 'numeric';
							} else {
								$form->$obj->insertValue = $row->$nobj;
							}
						}
						$form->$obj->size = 18;
						$form->$obj->autocomplete = false;

						if( $o != 1 ) {
							$form->$obj->readonly = true;
							$form->$obj->type = 'inputhidden';
						}
						$form->$obj->onkeyup = "escribebs($obj);";
					}
				}
			}

			foreach($arr as $o=>$nobj){
				$obj = 't'.$nobj;
				$form->$obj = new inputField('<b>Totales Bolivares:</b>', $obj);
				$form->$obj->style = 'text-align:right;bgcolor="#E4E4E4"';
				$form->$obj->size  = 18;
				if($nobj!='moneda') $form->$obj->insertValue = round($totales[$o],2);
				$form->$obj->rule = 'numeric';
				$form->$obj->autocomplete = false;
				if($o==0) 
					$sobj = $obj; 
				else 
					$form->$obj->in=$sobj;
				$form->$obj->readonly = true;
				$form->$obj->type = 'inputhidden';
			}

			//USD
			$arr = array('retiro','recibidod','sistemad','diferenciad','moneda');
			foreach ($query->result() as $i=>$row){
				if($row->moneda=='USD'){
					foreach($arr as $o=>$nobj){
						$obj = $nobj.$row->tipo;
						if($nobj != 'moneda') 
							$totalesd[$o] += round($row->$nobj,2);
						$form->$obj = new inputField('('.$row->tipo.') '.$row->nombre, $obj);
						$form->$obj->style='text-align:right';
						if($nobj!='moneda') $form->$obj->css_class ='inputnum';
						if($nobj=='retiro'){
							$form->$obj->insertValue= (isset($retiros[$row->tipo]))? round($retiros[$row->tipo],2) : '0' ;
							$form->$obj->showformat='decimal';
						}else{
							if($nobj!='moneda'){
								$form->$obj->insertValue=round($row->$nobj,2);
								$form->$obj->rule='numeric';
							} else {
								//var_dump($row->$nobj);die($nobj);
								$form->$obj->insertValue = $row->$nobj;
							}
						}
				
						$form->$obj->size=18;
						$form->$obj->autocomplete=false;
				
						if( $o != 1 ) {
							$form->$obj->readonly=true;
							$form->$obj->type='inputhidden';
						}

						$form->$obj->onkeyup = "escribedo($obj);";
					}
				}
			}

			foreach($arr as $o=>$nobj){
				$obj = 'd'.$nobj;
				$form->$obj = new inputField('<b>Totales Dolares:</b>', $obj);
				$form->$obj->style='text-align:right';
				$form->$obj->size=18;
				if($nobj!='moneda')$form->$obj->insertValue=round($totalesd[$o],2);
				$form->$obj->rule='numeric';
				$form->$obj->autocomplete=false;
				if($o==0) $sobj=$obj; else $form->$obj->in=$sobj;
				$form->$obj->readonly=true;
				$form->$obj->type='inputhidden';
			}

			//EUR
			$arr=array('retiro','recibido','sistemad','diferenciad','moneda');
			foreach ($query->result() as $i=>$row){
				if($row->moneda=='EUR'){
					foreach($arr as $o=>$nobj){
						$obj = $nobj.$row->tipo;
						if($nobj!='moneda')$totalese[$o]+=$row->$nobj;
						$form->$obj = new inputField('('.$row->tipo.') '.$row->nombre, $obj);
						$form->$obj->style='text-align:right';
						$form->$obj->css_class ='inputnum';
						if($nobj=='retiro'){
							$form->$obj->insertValue= (isset($retiros[$row->tipo]))? $retiros[$row->tipo] : '0' ;
							$form->$obj->showformat='decimal';
						}else{
							$form->$obj->insertValue=$row->$nobj;
							if($nobj!='moneda')$form->$obj->rule='numeric';
						}
						$form->$obj->size=18;
						$form->$obj->autocomplete=false;
						$form->$obj->onkeyup = "escribeer($obj);";
					}
				}
			}

			foreach($arr as $o=>$nobj){
				$obj = 'e'.$nobj;
				$form->$obj = new inputField('<b>Totales Euros:</b>', $obj);
				$form->$obj->style='text-align:right';
				$form->$obj->size=18;
				if($nobj!='moneda')$form->$obj->insertValue=$totalese[$o];
				$form->$obj->rule='numeric';
				$form->$obj->autocomplete=false;
				if($o==0) $sobj=$obj; else $form->$obj->in=$sobj;
				$form->$obj->readonly=true;
				$form->$obj->type='inputhidden';
			}

			//COP
			$arr=array('retiro','recibido','sistemad','diferenciad','moneda');
			foreach ($query->result() as $i=>$row){
				if($row->moneda=='COP'){
					foreach($arr as $o=>$nobj){
						$obj = $nobj.$row->tipo;
						if($nobj!='moneda')$totalesp[$o]+=$row->$nobj;
						$form->$obj = new inputField('('.$row->tipo.') '.$row->nombre, $obj);
						$form->$obj->style='text-align:right';
						$form->$obj->css_class ='inputnum';
						if($nobj=='retiro'){
							$form->$obj->insertValue= (isset($retiros[$row->tipo]))? $retiros[$row->tipo] : '0' ;
							$form->$obj->showformat='decimal';
						}else{
							$form->$obj->insertValue=$row->$nobj;
							if($nobj!='moneda')$form->$obj->rule='numeric';
						}
				
						$form->$obj->size=18;
						$form->$obj->autocomplete=false;
						$form->$obj->onkeyup = "escribepe($obj);";
					}
				}
			}

			foreach($arr as $o=>$nobj){
				$obj = 'p'.$nobj;
				$form->$obj = new inputField('<b>Totales Pesos:</b>', $obj);
				$form->$obj->style='text-align:right';
				$form->$obj->size=18;
				if($nobj!='moneda') $form->$obj->insertValue=$totalesp[$o];
				$form->$obj->rule='numeric';
				$form->$obj->autocomplete=false;
				if($o==0) $sobj=$obj; else $form->$obj->in=$sobj;
				$form->$obj->readonly=true;
				$form->$obj->type='inputhidden';
			}
		}

		$b_fiscal=$this->datasis->traevalor('USAMAQFISCAL','Activa el modo fiscal en el cierre de caja');
		if($b_fiscal=='S'){
			$form->x_venta = new inputField('Total Venta seg&uacute;n cierre fiscal','xventa');
			$form->x_venta->rule      ='max_length[17]|numeric|required';
			$form->x_venta->css_class ='inputnum';
			$form->x_venta->size      =19;
			$form->x_venta->maxlength =17;
			$form->x_venta->autocomplete=false;

			$form->x_viva = new inputField('Total IVA seg&uacute;n cierre fiscal','xviva');
			$form->x_viva->rule      ='max_length[17]|numeric|required';
			$form->x_viva->css_class ='inputnum';
			$form->x_viva->size      =19;
			$form->x_viva->maxlength =17;
			$form->x_viva->autocomplete=false;

			$form->x_devo = new inputField('Total de notas de cr&eacute;dito seg&uacute;n cierre fiscal','xdevo');
			$form->x_devo->rule      ='max_length[17]|numeric|required';
			$form->x_devo->css_class ='inputnum';
			$form->x_devo->size      =19;
			$form->x_devo->maxlength =17;
			$form->x_devo->autocomplete=false;

			$form->x_diva = new inputField('Total de IVA seg&uacute;n cierre fiscal','xdiva');
			$form->x_diva->rule      ='max_length[17]|numeric|required';
			$form->x_diva->css_class ='inputnum';
			$form->x_diva->size      =19;
			$form->x_diva->maxlength =17;
			$form->x_diva->autocomplete=false;

			$form->x_maqfiscal = new inputField('Serial M&aacute;quina F&iacute;scal','maqfiscal');
			$form->x_maqfiscal->rule      ='max_length[17]|strtoupper|required';
			$form->x_maqfiscal->size      =19;
			$form->x_maqfiscal->maxlength =17;
			$form->x_maqfiscal->autocomplete=false;

			$form->x_ultimafc = new inputField('N&uacute;mero &uacute;ltima Factura','ultimafc');
			$form->x_ultimafc->rule      ='max_length[10]|required';
			$form->x_ultimafc->size      =12;
			$form->x_ultimafc->maxlength =10;
			$form->x_ultimafc->autocomplete=false;

			$form->x_ultimanc = new inputField('N&uacute;mero &uacute;ltima NC','ultimanc');
			$form->x_ultimanc->rule      ='max_length[10]|required';
			$form->x_ultimanc->size      =12;
			$form->x_ultimanc->maxlength =10;
			$form->x_ultimanc->autocomplete=false;
		}

		$form->button('btn_reg', 'Regresar',"javascript:window.location='".site_url('ventas/rcaj')."'", 'BL');
		$form->submit('btnsubmit','Cerrar cajero');
		$form->build_form();

		$this->rapyd->jquery[]='$(".inputnum").numeric(".");';
		$this->rapyd->jquery[]='$(":input").click(function (){ $(this).select(); } );';
		$this->rapyd->jquery[]='$(":input").focus(function (){ $(this).select(); } );';
		$this->rapyd->jquery[]='$(\'input[name^="recibido"]\').bind("keyup",function() { gtotal(); });';
		$this->rapyd->jquery[]='$(\'input[name^="recibido"]\').bind("mouseleave",function() { gtotal(); });';
		$this->rapyd->jquery[]='$("#df1").submit(function() { return confirm("Estas seguro de realizar el Cierre?"); })';

		//------------------------------------
		//       Guarda Cierre de caja       -
		//------------------------------------
		if ($form->on_success()){
			$usuario = $this->secu->usuario();
			$estampa = date('Y-m-d');
			$hora    = date('H:i:s');

			// Prepara las tasas de cambio
			$fsql  = $this->datasis->dameval("SELECT fecha FROM rcaj WHERE numero=${dbnumero}");
			$tasad = $this->datasis->tasafechaeu($fsql,'oficial','USD');
			$tasae = $this->datasis->tasafecha($fsql,'oficial','EUR');
			$tasap = $this->datasis->tasafecha($fsql,'oficial','COP');

			$mSQL = '
			SELECT	TRIM(c.tipo) AS tipo,0 AS retiro, c.nombre, a.caja, b.moneda, 
					b.recibido, b.sistema, b.diferencia, b.recibidod, b.sistemad, 
					b.diferenciad, a.fecha, c.proveed, c.caja cajat, c.cierre
			FROM rcaj    AS a
			JOIN itrcaj  AS b ON a.numero = b.numero
			JOIN tarjeta AS c ON c.tipo   = b.tipo
			WHERE a.numero='.$dbnumero.' AND c.tipo<>"TX"';
			$query = $this->db->query($mSQL);

			if($query->num_rows()>0){
				$str       = '';
				$arr       = array();
				$rrecibido = 0;
				$sistema   = 0;
				$depositos = 0;

				$rcaj      = $this->datasis->damereg('SELECT cajero, transac  FROM rcaj WHERE numero='.$dbnumero);
				$cajero    = $rcaj['cajero'];
				$transac   = $rcaj['transac'];

				//Busca la fecha inicial
				$mSQL = '
				SELECT MIN(c.f_factura) minf
				FROM sfpa AS c
				JOIN scaj AS d ON c.cobrador=d.cajero
				JOIN rcaj AS a ON c.cierre = a.numero
				WHERE c.cierre IS NOT NULL AND 
					  c.tipo    <> "PH" AND 
					  a.tipo     = "T"  AND 
					  c.cobrador = "'.$cajero.'"
				GROUP BY c.cierre';
				$fechamin = $this->datasis->dameval($mSQL);
				$fecha    = $fechamin;
				$this->db->query('UPDATE rcaj SET fecha="'.$fecha.'" WHERE numero='.$dbnumero);
//die($mSQL.'   '.$fechamin);

				$dbcajero  = $this->db->escape($cajero);
				foreach ($query->result() as $i=>$row){
					$nobj     = 'recibido'.$row->tipo;
					if ( $row->cierre == 'S'){
						if (isset($form->$nobj)){
							if(empty($form->$nobj->newValue))
								$recibido = 0.00;
							else
								$recibido = floatval($form->$nobj->newValue);
						}else{
							$recibido = 0.00;
						}
					} else {
						$recibido = $row->sistema;
					}
					//$recibido = (isset($form->$nobj))? (empty($form->$nobj->newValue))? 0.00 :floatval($form->$nobj->newValue) : 0.00;

					$nobjd     = 'recibidod'.$row->tipo;
					
					if ( $row->cierre == 'S'){
						if (isset($form->$nobjd)){
							if(empty($form->$nobjd->newValue))
								$recibidod = 0.00;
							else
								$recibidod = floatval($form->$nobjd->newValue);
						}else{
							$recibidod = 0.00;
						}
					} else {
						$recibidod = $row->sistemad;
					}
					
					//$recibidod = (isset($form->$nobjd))? (empty($form->$nobjd->newValue))? 0.00 :floatval($form->$nobjd->newValue) : 0.00;
					if($row->sistema>0 || $recibido>0){
						$str.= $row->tipo.' '.$recibido.'  ';
						if($row->moneda=='VES'){
							$arr['recibido']   = $recibido;
							$arr['sistema']    = $row->sistema;
							$arr['diferencia'] = $recibido-$row->sistema;
							$arr['sistemad']   = $row->sistemad;
							$arr['recibidod']  = round($recibido/$tasad,2);
							$arr['diferenciad']= $arr['recibidod']-$row->sistemad;
							$rrecibido        += $recibido;
						}
						if($row->moneda=='USD'){
							$arr['recibido']   = $recibidod*$tasad;
							$arr['sistema']    = $row->sistema;
							$arr['diferencia'] = ($recibidod*$tasad)-$row->sistema;
							$arr['recibidod']  = $recibidod;
							$arr['sistemad']   = $row->sistemad;
							$arr['diferenciad']= $recibidod-$row->sistemad;
							$rrecibido        += $recibidod*$tasad;
						}
						if($row->moneda=='EUR'){
							$arr['recibido']   = $recibido*$tasae;
							$arr['sistema']    = $row->sistema;
							$arr['diferencia'] = ($recibido*$tasae)-$row->sistema;
							$arr['recibidod']  = $recibidod;
							$arr['sistemad']   = $row->sistemad;
							$arr['diferenciad']= $recibidod-$row->sistemad;
							$rrecibido        += $recibido*$tasae;
						}
						if($row->moneda=='COP'){
							$arr['recibido']   = $recibido/$tasap;
							$arr['sistema']    = $row->sistema;
							$arr['diferencia'] = ($recibido/$tasap)-$row->sistema;
							$arr['recibidod']  = $recibidod;
							$arr['sistemad']   = $row->sistemad;
							$arr['diferenciad']= $recibidod-$row->sistemad;
							$rrecibido        += $recibido/$tasap;
						}

						$arr['numero']  = $numero;
						$arr['cierre']  = 'S';
						$arr['tipo']    = $row->tipo;
						$arr['moneda']  = $row->moneda;

						$sistema += $row->sistema;

						$mmSQL = $this->db->insert_string('itrcaj', $arr);
						$this->db->query($mmSQL);
					}
				}
				$rcajfecha = $fsql;

				$arr = array(
					'tipo'     => 'F',
					'recibido' => $rrecibido+$depositos,
					'observa'  => $str,
					'usuario'  => $usuario
				);

				if($b_fiscal=='S'){
					$arr['xventa']    = $form->x_venta->newValue;
					$arr['xviva']     = $form->x_viva->newValue;
					$arr['xdevo']     = $form->x_devo->newValue;
					$arr['xdiva']     = $form->x_diva->newValue;
					$arr['maqfiscal'] = $form->x_maqfiscal->newValue;
					$arr['ultimafc']  = $form->x_ultimafc->newValue;
					$arr['ultimanc']  = $form->x_ultimanc->newValue;
				}
				$where = 'numero='.$this->db->escape($numero);
				$mmSQL = $this->db->update_string('rcaj', $arr, $where);
				$this->db->query($mmSQL);

				// Actualiza rcaj por si acaso esta mal rcaj
				$this->db->query("UPDATE rcaj SET ingreso=${sistema} WHERE numero=${dbnumero}");
				
				// Cierra el cajero
				//$sifact   = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfac WHERE cajero  =${dbcajero} AND fecha > ${rcajfecha}"));
				//$sifact  += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfpa WHERE cobrador=${dbcajero} AND fecha > ${rcajfecha}"));
				$sifact   = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfac WHERE cajero  =${dbcajero} AND fecha > ${fsql}"));
				$sifact  += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfpa WHERE cobrador=${dbcajero} AND fecha > ${fsql}"));

				if($sifact == 0){
					$arr= array(
						'status' => 'C',
						'fechac' => date('Ymd'),
						'horac'  => date('h:i:s'),
						'cierre' => $rrecibido+$depositos,
						'caja'   => $caja
					);

					$where = 'cajero='.$this->db->escape($cajero);
					$mmSQL = $this->db->update_string('scaj', $arr, $where);
					$ban   = $this->db->query($mmSQL);
					if($ban==false) memowrite($mmSQL,'rcaj');
				}

				// Calcula monto de AN
				$mSQL  = '
					SELECT sum(monto) monto, sum(igtf) igtf 
					FROM sfpa 
					WHERE tipo_doc="AN" AND tipo NOT IN ("PI","TX") AND cierre='.$dbnumero;
				$totan = $this->datasis->damereg($mSQL);
				if(empty($totan)) $totan = ['monto'=>0,'igtf'=>0];
				
				//Inicio de lmpuesto IGTF
/*				$mmSQL = "
					SELECT c.proveed, SUM(b.sistema) monto, d.nombre, a.fecha
					FROM rcaj    a
					JOIN itrcaj  b ON a.numero=b.numero
					JOIN tarjeta c ON c.tipo=b.tipo
					JOIN sprv    d ON c.proveed = d.proveed
					WHERE c.proveed<>'' AND a.numero=${dbnumero}  
					GROUP BY c.proveed";
*/
				$mmSQL = "
					SELECT c.proveed, SUM(a.monto) monto, d.nombre, a.f_factura fecha
					FROM sfpa   a
					JOIN tarjeta c ON c.tipo=a.tipo
					JOIN sprv    d ON c.proveed = d.proveed
					WHERE c.proveed<>'' AND a.cierre=${dbnumero} 
					GROUP BY c.proveed";
					
				$qquery = $this->db->query($mmSQL);
				foreach ($qquery->result() as $rrow){
					$monto = -1*floatval($rrow->monto);
					if($monto <> 0 ){
						if ($rrow->proveed == 'PIGTF'){
							$monto -= $totan['igtf'];
							continue;
						}
						if($monto == 0)
							continue;
						
						$XNUMERO = 'P'.$this->datasis->fprox_numero(strtolower('n'.$rrow->proveed),-1);
						$data = [];
						$data['tipo_doc'] = 'ND';
						$data['numero']   = $XNUMERO;
						$data['cod_prv']  = $rrow->proveed;
						$data['nombre']   = $rrow->nombre;
						$data['fecha']    = $rrow->fecha;
						$data['monto']    = $monto;
						$data['impuesto'] = 0;
						$data['vence']    = date('Ymd',mktime(0, 0, 0, substr($rrow->fecha,5,2)+1, 3, substr($rrow->fecha,0,4)));
						$data['observa1'] = $rrow->proveed.' VTAS M.E Cajero:'.$cajero.'Cierre:'.$numero;
						$data['tipo_op']  = '';

						$data['reten']    = 0 ;
						$data['ppago']    = 0 ;
						$data['control']  = '';
						$data['cambio']   = 0 ;
						$data['mora']     = 0 ;
						$data['abonos']   = 0 ;
						$data['transac']  = $transac;
						$data['usuario']  = $usuario;
						$data['estampa']  = $estampa;
						$data['hora']     = $hora;

						$mSQL = $this->db->insert_string('sprm', $data);
						$ban  = $this->db->query($mSQL);
						if($ban==false) memowrite($mSQL,'rcaj');
					}
				} 

				//Inicio de las transacciones ISLR
				$mmSQL = "
				SELECT a.monto,a.fecha,a.numero,c.nombre,a.transac
				FROM sfpa AS a
				JOIN rcaj AS b ON a.fecha=b.fecha AND a.cobrador=b.cajero
				JOIN scli AS c ON a.cod_cli=c.cliente
				WHERE b.numero=${dbnumero} AND a.tipo='IR'";
				$qquery = $this->db->query($mmSQL);

				foreach ($qquery->result() as $rrow){
					$XNUMERO = 'I'.$this->datasis->fprox_numero('ndint',-1);
					$data = [];
					$data['tipo_doc'] = 'ND';
					$data['numero']   = $XNUMERO;
					$data['cod_cli']  = 'RETEN';
					$data['nombre']   = 'RETENCION DE ISLR';
					$data['fecha']    = $rrow->fecha;
					$data['monto']    = $rrow->monto;
					$data['impuesto'] = 0;
					$data['vence']    = date('Ymd',mktime(0, 0, 0, substr($rrow->fecha,5,2)+1, 3, substr($rrow->fecha,0,4)));
					$data['observa1'] = 'RET/ISLR DE FE '.$rrow->numero;
					$data['observa2'] = 'CLIENTE '.$rrow->nombre;
					$data['banco']    = '';
					$data['tipo_op']  = '';
					$data['num_op']   = '';
					$data['reten']    = 0 ;
					$data['ppago']    = 0 ;
					$data['control']  = '';
					$data['cambio']   = 0 ;
					$data['mora']     = 0 ;
					$data['abonos']   = 0 ;
					$data['transac']  = $rrow->transac;
					$data['usuario']  = $usuario;
					$data['estampa']  = $estampa;
					$data['hora']     = $hora;

					$mSQL = $this->db->insert_string('smov', $data);
					$ban=$this->db->query($mSQL);
					if($ban==false) memowrite($mSQL,'rcaj');
				}
				//Fin de las retenciones ISLR

				
				//Crea el movimiento en bmov
				$mSQL2="
				SELECT  a.fecha,TRIM(c.tipo) AS tipo,c.nombre ,b.recibido,b.sistema,b.diferencia, a.transac,
						b.moneda,b.sistemad, b.diferenciad, c.caja, b.cierre, b.recibidod
				FROM rcaj    AS a
				JOIN itrcaj  AS b ON a.numero=b.numero
				JOIN tarjeta AS c ON c.tipo=b.tipo
				WHERE a.numero=${dbnumero} AND b.cierre='S' AND c.moneda!='VES' ";
				$query1 = $this->db->query($mSQL2);
				foreach($query1->result() as $rows){
					$mSQL   = 'SELECT fecha, cajero FROM rcaj WHERE numero='.$dbnumero;
					$query  = $this->db->query($mSQL);
					$row    = $query->first_row();
					$fecha  = $row->fecha;
					$sfecha = str_replace('','-',$fecha);
	
					$nbmov=$this->_banprox($caja);
					$mSQL = 'SELECT moneda, numcuent,banco,saldo FROM banc WHERE codbanc=? ';
					$query= $this->db->query($mSQL,array($caja));
					$row  = $query->first_row();
					
					$data = array();
					$data['codbanc']  = $rows->caja;
					$data['moneda']   = $rows->moneda;
					$data['numcuent'] = $row->numcuent;

					$data['banco']    = $this->datasis->dameval("SELECT banco FROM banc WHERE codbanc='$rows->caja'");
					$data['saldo']    = $row->saldo;
					$data['tipo_op']  = 'NC';
					$data['numero']   = $nbmov;
					$data['fecha']    = $fechamin; //$fecha;
					$data['clipro']   = 'O';
					$data['codcp']    = 'VENT';
					$data['nombre']   = 'INGRESOS DIARIOS';

					if($rows->moneda=='USD')
						$recibidodivi = $this->datasis->dameval("SELECT SUM(recibido) FROM itrcaj WHERE numero = ${dbnumero} AND moneda='USD' AND cierre='S'");
					if($rows->moneda=='EUR')
						$recibidodivi = $this->datasis->dameval("SELECT SUM(recibido) FROM itrcaj WHERE numero = ${dbnumero} AND moneda='EUR' AND cierre='S'");
					if($rows->moneda=='COP')
						$recibidodivi = $this->datasis->dameval("SELECT SUM(recibido) FROM itrcaj WHERE numero = ${dbnumero} AND moneda='COP' AND cierre='S'");

					$data['monto']    = $rows->recibido;
					$data['concepto'] = "ENTREGA FINAL CAJERO ${cajero} DIA ".dbdate_to_human($fecha);
					$data['transac']  = $transac;
					$data['usuario']  = $usuario;
					$data['estampa']  = $estampa;
					$data['hora']     = $hora;
					$data['montod']   = $rows->recibidod;
					$data['mdivisa']  = $rows->recibidod;

					if($rows->recibido>0){
						$mSQL = $this->db->insert_string('bmov', $data);
						$ban=$this->db->query($mSQL);
						if($ban==false) memowrite($mSQL,'rcaj');
					}
				}

				$query  = $this->datasis->damereg('SELECT fecha, cajero FROM rcaj WHERE numero='.$dbnumero);
				$fecha  = str_replace('-','',$query['fecha']);
				$cajero = $query['cajero'];

				$mSQL2="
				SELECT a.fecha, TRIM(c.tipo) tipo, c.nombre, sum(b.recibido) recibido, b.sistema, b.diferencia, 
				       a.transac, b.moneda, b.sistemad, b.diferenciad, c.caja, b.cierre, sum(b.recibidod) recibidod,
				       e.banco, e.numcuent
				FROM rcaj    a
				JOIN itrcaj  b ON a.numero = b.numero
				JOIN tarjeta c ON c.tipo   = b.tipo
				JOIN banc    e ON c.caja   = e.codbanc
				WHERE a.numero=${dbnumero} AND b.cierre='S' AND c.moneda='VES'
				GROUP BY c.caja
				";
				$query1 = $this->db->query($mSQL2);

				foreach($query1->result() as $rows){
					$query  = $this->datasis->damereg('SELECT fecha, cajero FROM rcaj WHERE numero='.$dbnumero);
					$fecha  = $query['fecha'];
					$sfecha = str_replace('-','',$fecha);
					$cajero = $query['cajero'];
	
					$nbmov = $this->_banprox($caja);
					$row   = $this->datasis->damereg('SELECT moneda, numcuent, banco, saldo FROM banc WHERE codbanc="'.$cajero.'"');

					$data = array();
					$data['codbanc']  = $rows->caja;
					$data['moneda']   = $rows->moneda;
					$data['numcuent'] = $rows->numcuent;
					$data['banco']    = $rows->banco;
					$data['saldo']    = $row->saldo;
					$data['tipo_op']  = 'NC';
					$data['numero']   = $nbmov;
					$data['fecha']    = $fechamin;  //$fecha;
					$data['clipro']   = 'O';
					$data['codcp']    = 'VENT';
					$data['nombre']   = 'INGRESOS DIARIOS';
					$data['monto']    =  $rows->recibido;
					$data['concepto'] = "ENTREGA FINAL CAJERO ${cajero} DIA ".dbdate_to_human($fecha);
					$data['transac']  = $transac;
					$data['usuario']  = $usuario;
					$data['estampa']  = $estampa;
					$data['hora']     = $hora;
					$data['montod']   = $rows->recibidod;
					$data['mdivisa']  = $rows->recibidod;

					if($rows->recibido>0){
						$mSQL = $this->db->insert_string('bmov', $data);
						$ban=$this->db->query($mSQL);
						if($ban==false) memowrite($mSQL,'rcaj');
					}
				}
				//Fin del monto por deposito

				//Actualiza el saldo en la caja
				$this->datasis->actusal($caja, $sfecha, $rrecibido+$depositos);

				//Crea la diferencia en caja si la hay
				$dif = round($rrecibido+$depositos-$sistema,0);
				if( $dif != 0 ){
					$mSQL = 'SELECT COUNT(*) AS n  FROM banc WHERE codbanc="DF"';
					$query= $this->db->query($mSQL);
					$row  = $query->first_row();
					if($row->n==0){
						$data=array();
						$data['codbanc']  = 'DF';
						$data['tbanco']   = 'CAJ';
						$data['moneda']   = 'VES';
						$data['banco']    = 'CAJA';
						$data['numcuent'] = 'DIFERENCIA EN CAJA';
						$data['activo']   = 'S';
						$data['tipocta']  = 'C';
						$data['saldo']    =  0;

						$mSQL = $this->db->insert_string('banc', $data);
						$ban  = $this->db->query($mSQL);
						if($ban==false) memowrite($mSQL,'rcaj');
					}

					$nbmov = $this->_banprox('DF');
					$mSQL  = 'SELECT moneda, numcuent,banco,saldo FROM banc WHERE codbanc="DF"';
					$query = $this->db->query($mSQL);
					$row   = $query->first_row();

					if($dif<0){ // crea la NC a causa del faltante de caja
						$data = array();
						$data['codbanc']    = 'DF';
						$data['moneda']     = $row->moneda;
						$data['numcuent']   = $row->numcuent;
						$data['banco']      = $row->banco;
						$data['saldo']      = $row->saldo;
						$data['tipo_op']    = 'NC';
						$data['numero']     = $nbmov;
						$data['fecha']      = $fechamin; //$fecha;
						$data['clipro']     = 'O';
						$data['codcp']      = 'VENT';
						$data['nombre']     = 'INGRESOS DIARIOS';
						$data['monto']      = abs($dif);
						$data['concepto']   = "FALTANTE EN CAJA ${caja} CAJERO ${cajero} DIA ".dbdate_to_human($fecha);
						$data['transac']    = $transac;
						$data['usuario']    = $usuario;
						$data['estampa']    = $estampa;
						$data['hora']       = $hora;
						
						if(abs($dif)>0){
							$mSQL = $this->db->insert_string('bmov', $data);
							$ban=$this->db->query($mSQL);
							if($ban==false) memowrite($mSQL,'rcaj');
						}
						

					}else{ //Crea la ND a causa del sobrante de caja
						$data = array();
						$data['codbanc']    = 'DF';
						$data['moneda']     = $row->moneda;
						$data['numcuent']   = $row->numcuent;
						$data['banco']      = $row->banco;
						$data['saldo']      = $row->saldo;
						$data['tipo_op']    = 'ND';
						$data['numero']     = $nbmov;
						$data['fecha']      = $fechamin; //$fecha;
						$data['clipro']     = 'O';
						$data['codcp']      = 'VENT';
						$data['nombre']     = 'INGRESOS DIARIOS';
						$data['monto']      = abs($dif);
						$data['concepto']   = "SOBRANTE EN CAJA ${caja} CAJERO ${cajero} DIA ".dbdate_to_human($fecha);
						$data['transac']    = $transac;
						$data['usuario']    = $usuario;
						$data['estampa']    = $estampa;
						$data['hora']       = $hora;
						
						if(abs($dif)>0){
							$mSQL = $this->db->insert_string('bmov', $data);
							$ban  = $this->db->query($mSQL);
							if($ban==false) memowrite($mSQL,'rcaj');
						}
						
					}

					//$this->datasis->actusal('DF', $sfecha, (-1)*$dif);
					$this->datasis->actusal('DF', $fechamin, (-1)*$dif);
					
				}
				logusu('rcaj',"Cerro cajero ${cajero} de ${fecha}");
				redirect('ventas/rcaj');
			}
		}

		$attr = array(
			'class'  => 'ui-state-default ui-corner-all',
			'onclick'=> "javascript:window.location='".site_url('ventas/rcaj')."'",
			'value'  => 'Regresar'
		);

		$mSQL = "
		SELECT SUM((a.totalg-a.inicial)*IF(a.tipo_doc='D',-1,1)) AS credito
		FROM sfac AS a
		JOIN rcaj AS b ON a.fecha=b.fecha AND b.cajero=a.cajero
		WHERE a.referen='C' AND a.tipo_doc<>'X' AND b.numero=${dbnumero}";
		$credito=$this->datasis->dameval($mSQL);

		$rp = 0;
		$mSQL = "
		SELECT SUM(a.monto) AS rp
		FROM sfpa AS a JOIN rcaj AS b ON a.fecha=b.fecha AND a.cobrador=b.cajero
		WHERE b.numero=${dbnumero} AND a.tipo='RP'";
		$rp += $this->datasis->dameval($mSQL);

		//Toma en cuenta los cambios de cheque
		$ccheq = 0;
		$mSQL = "
		SELECT SUM(d.monto) AS monto
		FROM sfpa AS d JOIN rcaj AS b ON d.fecha=b.fecha AND d.cobrador=b.cajero
		WHERE b.numero=${dbnumero} AND d.tipo_doc = 'CC' AND d.monto>0";
		$ccquery = $this->db->query($mSQL);
		foreach ($ccquery->result() as $ccrow){
			$ccheq += $ccrow->monto;
		}

		// Muestra los no marcados para cierre
		$mSQL="
		SELECT TRIM(c.tipo) AS tipo,0 AS retiro,c.nombre,b.recibido,b.sistema, b.diferencia, 
		       a.caja, b.moneda, b.sistemad, b.diferenciad, a.fecha, c.proveed, c.caja cajat
		FROM rcaj    a
		JOIN itrcaj  b ON a.numero=b.numero
		JOIN tarjeta c ON c.tipo=b.tipo
		WHERE a.numero=${dbnumero} AND c.cierre!='S'
		ORDER BY moneda, tipo";
		
		$nocierre = '
		<table class="ui-widget ui-widget-content ui-corner-all" width="100%">
			<caption style="background:#2E4B77;color:white;">Movimientos que no necesitan cierre</caption>
		';
		$query    = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$totnc  = ['sistema'=>0,'sistemad'=>0];
			$alinea = 'class="ui-widget-header"';
			$nocierre .= '
			<tr>
				<th '.$alinea.'>Tipo     </th>
				<th '.$alinea.'>Nombre   </th>
				<th '.$alinea.'>Monto Bs </th>
				<th '.$alinea.'>Moneda   </th>
				<th '.$alinea.'>Monto $  </th>
				<th '.$alinea.'>Fecha    </th>
				<th '.$alinea.'>Proveed  </th>
				<th '.$alinea.'>Caja</th>
			</tr>';
			$alinea = 'style="font-size:10pt;font-family:Verdana,arial"';
			$i = 0;
			foreach ($query->result() as $row){
				if($i%2)
					$bgc = ' style="background:#EBF2F4;"';
				else
					$bgc = ' style="background:#FFFFFF;"';
			
				$nocierre .= '
				<tr '.$bgc.'>
					<td align="center" '.$alinea.'>'.$row->tipo.             '</td>
					<td                '.$alinea.'>'.$row->nombre.           '</td>
					<td align="right"  '.$alinea.'>'.nformat($row->sistema). '</td>
					<td align="center" '.$alinea.'>'.$row->moneda.           '</td>
					<td align="right"  '.$alinea.'>'.nformat($row->sistemad).'</td>
					<td align="center" '.$alinea.'>'.$row->fecha.            '</td>
					<td align="center" '.$alinea.'>'.$row->proveed.          '</td>
					<td align="center" '.$alinea.'>'.$row->cajat.            '</td>
				</tr>';
				$totnc['sistema']  += $row->sistema;
				$totnc['sistemad'] += $row->sistemad;
				$i++;
			}
			$alinea = 'style="font-size:12pt;font-family:Verdana,arial;font-weight:bold;"';
			$alinea = ' class="ui-widget-header"';
			$nocierre .= '
			<tr>
				<td align="center" '.$alinea.'></td>
				<td                '.$alinea.'>Totales</td>
				<td align="right"  '.$alinea.'>'.nformat($totnc['sistema']).'</td>
				<td align="center" '.$alinea.'>&nbsp;</td>
				<td align="right"  '.$alinea.'>'.nformat($totnc['sistemad']).'</td>
				<td align="center" '.$alinea.'>&nbsp;</td>
				<td align="center" '.$alinea.'>&nbsp;</td>
				<td align="center" '.$alinea.'>&nbsp;</td>
			</tr>';
		}
		$nocierre .= '</table>';


		$cont['b_fiscal'] = $b_fiscal;
		$cont['rp']       = $rp    ;
		$cont['cc']       = $ccheq ;
		$cont['retiros']  = $retiros;
		$cont['credito']  = (empty($credito))? 0 : $credito;
		$cont['nocierre'] = $nocierre;
		$cont['form']     = &$form;

		$data['content'] = $this->load->view('view_rcajcierre',$cont, true);
		$data['title']   = heading('Recepci&oacute;n de Caja '.$nomcajero);
		$data['head']    = $this->rapyd->get_head();
		$data['head']   .= script('plugins/jquery.numeric.pack.js');
		$data['head']   .= script('plugins/jquery.floatnumber.js');
		$data['head']   .= phpscript('nformat.js');
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Reversar
	function reversar($numero){
		if($this->secu->puede('12A0')){
			$this->rapyd->uri->keep_persistence();
			$persistence = $this->rapyd->session->get_persistence('ventas/rcaj/cajas', $this->rapyd->uri->gfid);
			$back= (isset($persistence['back_uri'])) ? $persistence['back_uri'] : 'ventas/rcaj/cajas';
			$rt=$this->_reversar($numero);
		}
		redirect($back);
	}

	//******************************************************************
	// Reversar cierre
	function _reversar($numero){
		if(!$this->secu->puede('12A0')) return false;
		$dbnumero = $this->db->escape($numero);
		$er       = 0;
		
		$mSQL  = '
			SELECT tipo, transac, cajero, recibido, ingreso, fecha, observa, transac 
			FROM rcaj 
			WHERE numero='.$dbnumero;
		$query = $this->db->query($mSQL);

		if($query->num_rows() > 0){
			$row      = $query->row();
			// Revisa si estan pagas las cxp generadas (propinas e igtf)
			$transac  = $row->transac;
			$mSQL = '
				SELECT sum(monto) tmonto,sum(abonos) tabonos 
				FROM sprm
				WHERE transac = '.$transac;
			$aver = $this->datasis->damereg($mSQL); 
			if($aver['tabonos'] > 0){
				echo 'Los pasivos fueron pagados, elimine los pagos e intente de nuevo!';
				return false;
			}

			$cajero   = trim($row->cajero);
			$recibido = $row->recibido;
			$ingreso  = $row->ingreso;
			$fecha    = $row->fecha;
			$observa  = trim($row->observa);
			$tipo     = $row->tipo;
			if($tipo=='F'){ // Reversa cierre final
				//Reversa las ISLR
				$mmSQL = "
				SELECT a.monto,a.fecha,a.numero,a.transac
				FROM sfpa AS a
				JOIN rcaj AS b ON a.fecha=b.fecha AND a.cobrador=b.cajero
				WHERE b.numero=${dbnumero} AND a.tipo='IR'";
				$qquery = $this->db->query($mmSQL);
				foreach ($qquery->result() as $rrow){
					$this->db->where('cod_cli' , 'RETEN');
					$this->db->where('tipo_doc', 'ND');
					$this->db->where('fecha'   , $rrow->fecha);
					$this->db->where('transac' , $rrow->transac);
					$this->db->where('monto'   , $rrow->monto);
					$this->db->delete('smov');
				}
				//Fin del reverso de las ISLR

				$transac   = $row->transac;
				$dbtransac = $this->db->escape($transac);
				$sfecha    = date('Ymd');

				//Reversa los movimientos de caja
				$mmSQL  = 'SELECT codbanc,monto,tipo_op FROM bmov WHERE transac='.$dbtransac;
				$qquery = $this->db->query($mmSQL);
				if($qquery->num_rows() > 0){
					foreach ($qquery->result() as $rrow){
						$caja = $rrow->codbanc;
						$monto= ($rrow->tipo_op=='NC') ? (-1)*abs($rrow->monto) : abs($rrow->monto);
						$this->datasis->actusal($caja, $sfecha, $monto);
					}
				}
				$mSQL = 'DELETE FROM bmov WHERE transac='.$dbtransac;
				$ban  = $this->db->query($mSQL);
				if($ban==false) memowrite($mSQL,'rcaj');
				$er +=$ban;

				$mSQL = 'DELETE FROM sprm WHERE transac='.$dbtransac;
				$ban  = $this->db->query($mSQL);
				if($ban==false) memowrite($mSQL,'rcaj');
				$er +=$ban;

				$mSQL='DELETE FROM itrcaj WHERE cierre="S" AND numero='.$dbnumero;
				$ban =$this->db->query($mSQL);
				if($ban==false) memowrite($mSQL,'rcaj');
				$er +=$ban;

				$mSQL='UPDATE rcaj SET tipo="T" WHERE numero='.$dbnumero;
				$ban =$this->db->query($mSQL);
				if($ban==false) memowrite($mSQL,'rcaj');
				$er +=$ban;
			} else { //Reversa cierre parcial
				$mSQL='DELETE FROM rcaj  WHERE numero='.$dbnumero;
				$ban =$this->db->query($mSQL);
				if($ban==false) memowrite($mSQL,'rcaj');
				$er +=$ban;

				$mSQL='DELETE FROM itrcaj WHERE numero='.$dbnumero;
				$ban =$this->db->query($mSQL);
				if($ban==false) memowrite($mSQL,'rcaj');
				$er +=$ban;

				$mSQL='UPDATE rret SET cierre=NULL WHERE cierre='.$dbnumero;
				$ban =$this->db->query($mSQL);
				if($ban==false) memowrite($mSQL,'rcaj');
				$er +=$ban;

				$mSQL='UPDATE sfpa SET cierre=NULL WHERE cierre='.$dbnumero;
				$ban =$this->db->query($mSQL);
				if($ban==false) memowrite($mSQL,'rcaj');
				$er +=$ban;
			}
			
			if($fecha==date('Y-m-d')){
				$arr= array(
					'status'=>'C',
				);
				$where = 'cajero='.$this->db->escape($cajero);
				$mmSQL = $this->db->update_string('scaj', $arr, $where);
				if($ban==false) memowrite($mSQL,'rcaj');
				$er +=$ban;
			}
			logusu('rcaj',"REVERSO DE CIERRE DE CAJA ${tipo}${numero}, cajero ${cajero}, fecha ${fecha}, Obs: ${observa}");
		}
		return ($er>0) ? false: true;
	}

	function _banprox($codban){
		$nom      = 'nBAN'.$codban;
		$dbcodban = $this->db->escape($codban);
		$proxch   = intval($this->datasis->dameval('SELECT TRIM(proxch) AS val FROM banc WHERE codbanc='.$dbcodban));
		while(1){
			$numero  = $this->datasis->fprox_numero($nom,12);
			$inumero = intval($numero);
			if($proxch>$inumero){
				$this->db->query("INSERT INTO ${nom} VALUES(${proxch}, '_USR', NOW())");
				continue;
			}
			$dbnumero= $this->db->escape($numero);

			$mSQL = 'SELECT COUNT(*) AS n FROM bmov WHERE numero='.$dbnumero;
			$query= $this->db->query($mSQL);
			$row  = $query->first_row('array');
			if($row['n']==0) break;
		}
		return $numero;
	}

	//******************************************************************
	// Layout en la Ventana
	function jqdatag(){

		$grid = $this->defgrid();
		$grid->setHeight('185');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('190');
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$grid->wbotonadd(array("id"=>"imprime",  "img"=>"assets/default/images/print.png","alt" => 'Reimprimir', "label"=>"Reimprimir Documento"));
		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = "radicional", $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']    = $WestPanel;
		$param['script']       = script('plugins/jquery.ui.autocomplete.autoSelectOne.js');
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('RCAJ', 'JQ');
		$param['otros']        = $this->datasis->otros('RCAJ', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;
		$param['tamano']       = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);

	}

	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript( $grid0, $grid1 ){
		$bodyscript = '		<script type="text/javascript">';

		$bodyscript .= '
		function rcajadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function rcajedit(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function rcajshow(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/show').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function rcajdel() {
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								apprise("Registro eliminado");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}else{
								apprise("Registro no se puede eliminado");
							}
						}catch(e){
							$("#fborra").html(data);
							$("#fborra").dialog( "open" );
						}
					});
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';
		//Wraper de javascript
		$bodyscript .= '
		$(function() {
			$("#dialog:ui-dialog").dialog( "destroy" );
			var mId = 0;
			var montotal = 0;
			var ffecha = $("#ffecha");
			var grid = $("#newapi'.$grid0.'");
			var s;
			var allFields = $( [] ).add( ffecha );
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');
			';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 500, width: 700, modal: true,
			buttons: {
				"Guardar": function() {
					var bValid = true;
					var murl = $("#df1").attr("action");
					allFields.removeClass( "ui-state-error" );
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if (json.status == "A"){
									apprise("Registro Guardado");
									$( "#fedita" ).dialog( "close" );
									grid.trigger("reloadGrid");
									'.$this->datasis->jwinopen(site_url('formatos/ver/RCAJ').'/\'+json.pk.id+\'/id\'').';
									return true;
								} else {
									apprise(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
					})
				},
				"Cancelar": function() {
					$("#fedita").html("");
					$( this ).dialog( "close" );
				}
			},
			close: function() {
				$("#fedita").html("");
				allFields.val( "" ).removeClass( "ui-state-error" );
			}
		});';

		$bodyscript .= '
		$("#fshow").dialog({
			autoOpen: false, height: 500, width: 700, modal: true,
			buttons: {
				"Aceptar": function() {
					$("#fshow").html("");
					$( this ).dialog( "close" );
				},
			},
			close: function() {
				$("#fshow").html("");
			}
		});';

		$bodyscript .= '
		$("#fborra").dialog({
			autoOpen: false, height: 300, width: 400, modal: true,
			buttons: {
				"Aceptar": function() {
					$("#fborra").html("");
					$("#newapi'.$grid0.'").trigger("reloadGrid");
					$( this ).dialog( "close" );
				},
			},
			close: function() {
				$("#newapi'.$grid0.'").trigger("reloadGrid");
				$("#fborra").html("");
			}
		});';

		$bodyscript .= '});'."\n";

		$bodyscript .= "\n</script>\n";
		$bodyscript .= "";
		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('cajero');
		$grid->label('Cajero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('caja');
		$grid->label('Caja');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('recibido');
		$grid->label('Recibido');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('ingreso');
		$grid->label('Ingreso');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('parcial');
		$grid->label('Parcial');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('observa');
		$grid->label('Observa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:250, maxlength: 250 }',
		));


		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('transac');
		$grid->label('Transac');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('estampa');
		$grid->label('Estampa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('xventa');
		$grid->label('Xventa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('xviva');
		$grid->label('Xviva');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('xdevo');
		$grid->label('Xdevo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('xdiva');
		$grid->label('Xdiva');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('maqfiscal');
		$grid->label('Maqfiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 170,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:17, maxlength: 17 }',
		));


		$grid->addField('ultimafc');
		$grid->label('Ultimafc');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('ultimanc');
		$grid->label('Ultimanc');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){
				if (id){
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
				}
			}'
		);
		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('RCAJ','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('RCAJ','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('RCAJ','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('RCAJ','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: rcajadd, editfunc: rcajedit, delfunc: rcajdel, viewfunc: rcajshow");

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if ($deployed) {
			return $grid->deploy();
		} else {
			return $grid;
		}
	}

	/**
	* Busca la data en el Servidor por json
	*/
	function getdata()
	{
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('rcaj');

		$response   = $grid->getData('rcaj', array(array()), array(), false, $mWHERE, 'id','desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData()
	{
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = "??????";
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM rcaj WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('rcaj', $data);
					echo "Registro Agregado";

					logusu('RCAJ',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM rcaj WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM rcaj WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE rcaj SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("rcaj", $data);
				logusu('RCAJ',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('rcaj', $data);
				logusu('RCAJ',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM rcaj WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM rcaj WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM rcaj WHERE id=$id ");
				logusu('RCAJ',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('cierre');
		$grid->label('Cierre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('recibido');
		$grid->label('Recibido');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('sistema');
		$grid->label('Sistema');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('diferencia');
		$grid->label('Diferencia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('recibidod');
		$grid->label('Recibidod');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('sistemad');
		$grid->label('Sistemad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('diferenciad');
		$grid->label('Diferenciad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('cambio');
		$grid->label('Cambio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('moneda');
		$grid->label('Moneda');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->setShrinkToFit('false');
		#Set url
		$grid->setUrlput(site_url($this->url.'setdatait/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdatait/'));

		if ($deployed) {
			return $grid->deploy();
		} else {
			return $grid;
		}
	}

	/**
	* Busca la data en el Servidor por json
	*/
	function getdatait( $id = 0 )
	{
		if ($id === 0 ){
			$id = $this->datasis->dameval("SELECT MAX(id) FROM rcaj");
		}
		if(empty($id)) return "";
		$numero   = $this->datasis->dameval("SELECT numero FROM rcaj WHERE id=$id");
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itrcaj WHERE numero='$numero' ";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setDatait()
	{
	}

	//******************************************************************
	// DataEdit  
	//
	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('rcaj');

		$do->rel_one_to_many('itrcaj','itrcaj','numero');
		$edit = new DataDetails($this->tits, $do );

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process('insert', '_pre_insert' );
		$edit->pre_process('update', '_pre_update' );
		$edit->pre_process('delete', '_pre_delete' );

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->cajero = new inputField('Cajero','cajero');
		$edit->cajero->rule='';
		$edit->cajero->size =7;
		$edit->cajero->maxlength =5;

		$edit->tipo = new inputField('Tipo','tipo');
		$edit->tipo->rule='';
		$edit->tipo->size =3;
		$edit->tipo->maxlength =1;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->caja = new inputField('Caja','caja');
		$edit->caja->rule='';
		$edit->caja->size =4;
		$edit->caja->maxlength =2;

		$edit->recibido = new inputField('Recibido','recibido');
		$edit->recibido->rule='numeric';
		$edit->recibido->css_class='inputnum';
		$edit->recibido->size =19;
		$edit->recibido->maxlength =17;

		$edit->ingreso = new inputField('Ingreso','ingreso');
		$edit->ingreso->rule='numeric';
		$edit->ingreso->css_class='inputnum';
		$edit->ingreso->size =19;
		$edit->ingreso->maxlength =17;

		$edit->parcial = new inputField('Parcial','parcial');
		$edit->parcial->rule='numeric';
		$edit->parcial->css_class='inputnum';
		$edit->parcial->size =19;
		$edit->parcial->maxlength =17;

		$edit->observa = new inputField('Observa','observa');
		$edit->observa->rule='';
		$edit->observa->size =252;
		$edit->observa->maxlength =250;

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;

		$edit->transac = new inputField('Transac','transac');
		$edit->transac->rule='';
		$edit->transac->size =10;
		$edit->transac->maxlength =8;

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->xventa = new inputField('Xventa','xventa');
		$edit->xventa->rule='numeric';
		$edit->xventa->css_class='inputnum';
		$edit->xventa->size =19;
		$edit->xventa->maxlength =17;

		$edit->xviva = new inputField('Xviva','xviva');
		$edit->xviva->rule='numeric';
		$edit->xviva->css_class='inputnum';
		$edit->xviva->size =19;
		$edit->xviva->maxlength =17;

		$edit->xdevo = new inputField('Xdevo','xdevo');
		$edit->xdevo->rule='numeric';
		$edit->xdevo->css_class='inputnum';
		$edit->xdevo->size =19;
		$edit->xdevo->maxlength =17;

		$edit->xdiva = new inputField('Xdiva','xdiva');
		$edit->xdiva->rule='numeric';
		$edit->xdiva->css_class='inputnum';
		$edit->xdiva->size =19;
		$edit->xdiva->maxlength =17;

		$edit->maqfiscal = new inputField('Maqfiscal','maqfiscal');
		$edit->maqfiscal->rule='';
		$edit->maqfiscal->size =19;
		$edit->maqfiscal->maxlength =17;

		$edit->ultimafc = new inputField('Ultimafc','ultimafc');
		$edit->ultimafc->rule='';
		$edit->ultimafc->size =12;
		$edit->ultimafc->maxlength =10;

		$edit->ultimanc = new inputField('Ultimanc','ultimanc');
		$edit->ultimanc->rule='';
		$edit->ultimanc->size =12;
		$edit->ultimanc->maxlength =10;


		//******************************************************************
		// Detalle 
		$edit->numero = new inputField('Numero','numero_<#i#>');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;
		$edit->numero->rel_id ='itrcaj';

		$edit->tipo = new inputField('Tipo','tipo_<#i#>');
		$edit->tipo->rule='';
		$edit->tipo->size =17;
		$edit->tipo->maxlength =15;
		$edit->tipo->rel_id ='itrcaj';

		$edit->cierre = new inputField('Cierre','cierre_<#i#>');
		$edit->cierre->rule='';
		$edit->cierre->size =3;
		$edit->cierre->maxlength =1;
		$edit->cierre->rel_id ='itrcaj';

		$edit->recibido = new inputField('Recibido','recibido_<#i#>');
		$edit->recibido->rule='numeric';
		$edit->recibido->css_class='inputnum';
		$edit->recibido->size =19;
		$edit->recibido->maxlength =17;
		$edit->recibido->rel_id ='itrcaj';

		$edit->sistema = new inputField('Sistema','sistema_<#i#>');
		$edit->sistema->rule='numeric';
		$edit->sistema->css_class='inputnum';
		$edit->sistema->size =19;
		$edit->sistema->maxlength =17;
		$edit->sistema->rel_id ='itrcaj';

		$edit->diferencia = new inputField('Diferencia','diferencia_<#i#>');
		$edit->diferencia->rule='numeric';
		$edit->diferencia->css_class='inputnum';
		$edit->diferencia->size =19;
		$edit->diferencia->maxlength =17;
		$edit->diferencia->rel_id ='itrcaj';

		$edit->recibidod = new inputField('Recibidod','recibidod_<#i#>');
		$edit->recibidod->rule='numeric';
		$edit->recibidod->css_class='inputnum';
		$edit->recibidod->size =21;
		$edit->recibidod->maxlength =19;
		$edit->recibidod->rel_id ='itrcaj';

		$edit->sistemad = new inputField('Sistemad','sistemad_<#i#>');
		$edit->sistemad->rule='numeric';
		$edit->sistemad->css_class='inputnum';
		$edit->sistemad->size =21;
		$edit->sistemad->maxlength =19;
		$edit->sistemad->rel_id ='itrcaj';

		$edit->diferenciad = new inputField('Diferenciad','diferenciad_<#i#>');
		$edit->diferenciad->rule='numeric';
		$edit->diferenciad->css_class='inputnum';
		$edit->diferenciad->size =21;
		$edit->diferenciad->maxlength =19;
		$edit->diferenciad->rel_id ='itrcaj';

		$edit->cambio = new inputField('Cambio','cambio_<#i#>');
		$edit->cambio->rule='numeric';
		$edit->cambio->css_class='inputnum';
		$edit->cambio->size =30;
		$edit->cambio->maxlength =28;
		$edit->cambio->rel_id ='itrcaj';

		$edit->moneda = new inputField('Moneda','moneda_<#i#>');
		$edit->moneda->rule='';
		$edit->moneda->size =5;
		$edit->moneda->maxlength =3;
		$edit->moneda->rel_id ='itrcaj';

		//******************************************************************

		$edit->buttons('add_rel');

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			$conten['form']  =& $edit;
			$this->load->view('view_rcaj', $conten);
		}
	}

	function _pre_insert($do){
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
		$do->error_message_ar['pre_del']='';
		return false;
	}

	function _post_insert($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}



	//******************************************************************
	// Instalar
	function instalar(){

		if(!$this->db->table_exists('rret')){
			$mSQL="
			CREATE TABLE rret (
				id      INT(20)       unsigned NOT NULL AUTO_INCREMENT,
				cierre  VARCHAR(8)    DEFAULT NULL,
				cajero  VARCHAR(5)    DEFAULT NULL,
				tipo    CHAR(2)       DEFAULT NULL,
				monto   DECIMAL(12,2) DEFAULT NULL,
				fecha   DATE          DEFAULT NULL,
				estampa TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (`id`),
			KEY tipopcaj (`tipo`,`cajero`)
			) 
			ENGINE=MyISAM COMMENT='Retiros de caja'";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('itrcaj')){
			$mSQL="
			CREATE TABLE itrcaj (
				numero      VARCHAR(8)    NOT NULL DEFAULT '',
				tipo        VARCHAR(15)   NOT NULL DEFAULT '',
				cierre      CHAR(1)       NOT NULL DEFAULT 'N',
				recibido    DECIMAL(17,2)     NULL DEFAULT NULL,
				sistema     DECIMAL(17,2)     NULL DEFAULT NULL,
				diferencia  DECIMAL(17,2)     NULL DEFAULT NULL,
				PRIMARY KEY (numero, tipo, cierre)
			)
			ENGINE=MyISAM;";
			$this->db->query($mSQL);
		}
		
		//Añade campos en divisa
		$campos = $this->db->list_fields('itrcaj');
		if(!in_array('recibidod', 	$campos)) $this->db->query("ALTER TABLE itrcaj ADD COLUMN recibidod   DECIMAL(19,4) NOT NULL COMMENT 'Monto en divisa recibido'");
		if(!in_array('sistemad', 	$campos)) $this->db->query("ALTER TABLE itrcaj ADD COLUMN sistemad    DECIMAL(19,4) NOT NULL COMMENT 'Monto en divisa'");
		if(!in_array('diferenciad', $campos)) $this->db->query("ALTER TABLE itrcaj ADD COLUMN diferenciad DECIMAL(19,4) NOT NULL COMMENT 'Monto en divisa'");
		if(!in_array('cambio',  	$campos)) $this->db->query("ALTER TABLE itrcaj ADD COLUMN cambio      DECIMAL(28,4) NOT NULL COMMENT 'Cambio de la divisa'");
		if(!in_array('moneda',  	$campos)) $this->db->query("ALTER TABLE itrcaj ADD COLUMN moneda      CHAR(3)       NOT NULL COMMENT 'Moneda'");

		$campos=$this->db->list_fields('rcaj');

		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE rcaj DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE rcaj ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id) ');
			$this->db->simple_query('ALTER TABLE rcaj ADD UNIQUE INDEX numero (numero)');
		}


		if(!in_array('xventa',   $campos)) $this->db->query('ALTER TABLE rcaj ADD COLUMN xventa DECIMAL(17,2) NULL DEFAULT 0');
		if(!in_array('xviva',    $campos)) $this->db->query('ALTER TABLE rcaj ADD COLUMN xviva DECIMAL(17,2) NULL DEFAULT 0');
		if(!in_array('xdevo',    $campos)) $this->db->query('ALTER TABLE rcaj ADD COLUMN xdevo DECIMAL(17,2) NULL DEFAULT 0');
		if(!in_array('xdiva',    $campos)) $this->db->query('ALTER TABLE rcaj ADD COLUMN xdiva DECIMAL(17,2) NULL DEFAULT 0');
		if(!in_array('maqfiscal',$campos)) $this->db->query('ALTER TABLE rcaj ADD COLUMN maqfiscal VARCHAR(17) NULL ');
		if(!in_array('ultimafc', $campos)) $this->db->query('ALTER TABLE rcaj ADD COLUMN ultimafc VARCHAR(10) NULL ');
		if(!in_array('ultimanc', $campos)) $this->db->query('ALTER TABLE rcaj ADD COLUMN ultimanc VARCHAR(10) NULL ');


		$itcampos=$this->db->list_fields('itrcaj');
		if(!in_array('cierre',$itcampos)){
			$mSQL="ALTER TABLE `itrcaj`  ADD COLUMN `cierre` CHAR(1) NOT NULL DEFAULT 'N' AFTER `tipo`";
			$this->db->query($mSQL);
		}

		if( !$this->db->field_exists('cierre', 'sfpa')){
			$mSQL="ALTER TABLE sfpa  ADD COLUMN cierre CHAR(8) DEFAULT '' AFTER hora";
			$this->db->query($mSQL);
		}
	}
}
