<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Recibe extends Controller{

	function __construct() {
		parent::__construct(); 
		$this->load->library('rapyd');
		$this->datasis->creaintramenu(array('modulo'=>'212','titulo'=>'Recepcion de Mercancia','mensaje'=>'Recepcion de Mercancia','panel'=>'TRANSACCIONES','ejecutar'=>'compras/recibe','target'=>'popu','visible'=>'S','pertenece'=>'2','ancho'=>900,'alto'=>700));
	}

	function index(){
		$this->instalar();

		$this->rapyd->load('datafilter','datagrid');
		$meses=$this->datasis->traevalor("RECIBEMES","n meses de historial de recepcion de mercancia defecto 3");
		if(empty($meses)){
			$meses=3;
		} else {
			$meses = intval($meses);
			if($meses == 0) $meses=3;
		}
		$filter = new DataFilter("Pedidos por Recibir");
		$filter->db->select('*');  
		$filter->db->from('ordc');
		$filter->db->where("fecha>=date_sub(curdate(), interval ${meses} month)");
		$filter->db->order_by("fecha","desc");

		$filter->proveed = new inputField('Proveedor', 'proveed');
		$filter->proveed->db_name='proveed';
		$filter->proveed->size=20;

		$filter->nombre = new inputField('Nombre', 'nombre');
		$filter->nombre->db_name='nombre';
		$filter->nombre->size=20;

		$filter->buttons('reset','search');
		$filter->build('dataformfiltro');

		$link1  = "<a href=\"javascript:void(0);\" onclick=\"window.open('".base_url();
		$link1 .= "formatos/ver/ORDCREC/<#id#>', '_blank', 'width=800,height=600,scrollbars=Yes,status=Yes,resizable=Yes,screenx='+((screen.availWidth/2)-400)+',screeny='+((screen.availHeight/2)-300)+'');\" heigth=\"600\">";
		$link1 .= image('print.png','Imprimir',array('width'=>'20')).'</a>';
		$link2  = "<a href=\"javascript:void(0);\" onclick=\"cierrav(<#id#>)\">";
		$link2 .= image('apply.png','Cerrar Recepcion de productos',array('width'=>'20')).'</a>';
		$link3  = '<span><img src="'.site_url('images').'/<#recibida#>.gif"  alt="Rec" title="Rec" width="20" /></span>';
		$link = anchor('/compras/recibe/articulos/<#id#>','Recibir');

		$grid = new DataGrid('Pedidos por recibir');
		$grid->order_by("recibida,proveed,fecha");                          
		$grid->per_page = 20;

		$grid->column("Fecha",    'fecha',    'align="center"');
		$grid->column("Numero",   'numero',   'align="left"');
		$grid->column("Proveed",  'proveed',  'align="left"');
		$grid->column("Nombre",   'nombre',   'align="left"');

		$grid->column('', $link3,             'align="center"');
		$grid->column('', $link,              'align="center"');
		$grid->column('', $link1,             'align="center"');
		$grid->column('', $link2,             'align="center"');

		$grid->build();
		$cgrid=$grid->output;

		$script = '
		<script>
		function cierrav(id){
			$.prompt("<h1>Cerrar Recepcion o Factura?</h1><br/><center>Nro.<input type=\'text\' id=\'mnumero\' name=\'mnumero\' value=\'\' maxlengh=\'20\' size=\'20\' ></center><br/>",{
				buttons: { Factura: 1, Recepcion: 2, Cancelar: 0},
				submit: function(e,v,m,f){
					if ( v == 2 ){
						$.post("'.site_url('compras/recibe/cierrav').'/"+id,
							function(data){ 
								alert(data);
								location.reload();
							})
					} else if ( v == 1 ){
						$.post("'.site_url('compras/recibe/cierraf').'/"+id,
							{ numero: f.mnumero },
							function(data){ 
								alert(data);
								location.reload();
							})
					}
				}
			});
		}
		</script>';
		
		$data['content'] = '<p>Pedidos por recibir, &uacute;ltimos '.$meses.' meses</p>';
		$data['content'] .= $cgrid;
		$data['filtro']  = $filter->output;
		$data['script']   = $script;
		
		$data['title']   = '<h1>Pedidos pendientes</h1>';
		// Jquery
		$data['head']    = script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		// Impromptu
		$data['head']   .= script('jquery-impromptu.js');
		$data['head']   .= style('impromptu/default.css');
		$data['head']   .= $this->rapyd->get_head();

		$this->load->view('view_ventanas', $data);	
	}			

	//******************************************************************
	// Cierra todo la recpcion
	function cierrav(){
		$id = intval($this->uri->segment($this->uri->total_segments()));
		$idordc   = $this->db->escape($id);
		$numero   = $this->datasis->dameval('SELECT numero FROM ordc WHERE id='.$idordc);
		$dbnumero = $this->db->escape($numero);
		$completa = $this->datasis->dameval('SELECT sum(ABS(cantidad-COALESCE(recalma,0))) FROM itordc WHERE numero='.$dbnumero);
		if ( $completa == 0 ){
			// Guardo sin errores
			$this->db->query('UPDATE ordc SET recibida="S", recfecha=CURDATE() WHERE id='.$idordc);
		} else {
			$this->db->query('UPDATE ordc SET recibida="P" WHERE id='.$idordc);
		}
		echo 'Orden Actualizada '.$id;
	}

	//******************************************************************
	// Cierra una factura de la recpcion
	function cierraf(){
		$id       = intval($this->uri->segment($this->uri->total_segments()));
		$idordc   = $this->db->escape($id);

	    $msj = 'Error al crear orden';

		$factura   = $this->input->post('numero');
		$dbfactura = $this->db->escape($factura);

		$numero   = $this->datasis->dameval('SELECT numero FROM ordc WHERE id='.$idordc);
		$dbnumero = $this->db->escape($numero);

		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM ordclote WHERE numero='.$dbnumero.' AND factura='.$dbfactura);
		if ( $hay > 0 ){
			//Inserta una orden nueva
			$numeron = $this->datasis->fprox_numero('nordc');
			$transac = $this->datasis->fprox_numero('ntransa');
			$mSQL = '
				SELECT 
				SUM(round(b.costo*a.cantidad,2)) montotot, 
				SUM(round(b.costo*a.cantidad*c.iva/100,2)) montoiva, 
				SUM(round(b.costo*a.cantidad,2) + round(b.costo*a.cantidad*c.iva/100,2)) montonet
				FROM ordclote a
				JOIN itordc   b ON a.numero = b.numero AND a.codigo = b.codigo 
				JOIN sinv     c ON a.codigo = c.codigo
				WHERE a.numero='.$dbnumero.' AND a.factura='.$dbfactura;
			$totales = $this->datasis->damereg($mSQL);

			// Encabezado
			$mSQL = "
			INSERT INTO ordc (fecha, numero, status, almacen, proveed, nombre, 
				montotot, montoiva, montonet, condi, factura, dolar,peso, transac, 
				estampa, usuario, hora, recibida, geneauto)
			SELECT curdate() fecha, '${numeron}' numero, 'PE' status, almacen, proveed, nombre, 
				".$totales['montotot']." montotot, 
				".$totales['montoiva']." montoiva, 
				".$totales['montonet']." montonet, 
				CONCAT('Derivado de Nro ',${dbnumero}) condi, factura, dolar,
				peso, '${transac}' transac, curdate() estampa, usuario, curtime() hora, 
				'S' recibida, 'N' geneauto
			FROM ordc
			WHERE numero = ${dbnumero}";
			$this->db->query($mSQL);

			// Articulos
			$mSQL = "
			INSERT INTO itordc (fecha, numero, proveed, depo, codigo, descrip, cantidad, recibido,  costo, importe, iva, transac, hora, usuario, recalma )
			SELECT curdate() fecha, '${numeron}' numero, b.proveed, b.depo, b.codigo, 
			b.descrip, sum(a.cantidad) cantidad, b.recibido, b.costo, b.costo*SUM(a.cantidad) importe, 
			c.iva, '${transac}' transac, curtime() hora, usuario, SUM(a.cantidad) recalma
			FROM ordclote a
			JOIN itordc   b ON a.numero = b.numero AND a.codigo = b.codigo 
			JOIN sinv     c ON a.codigo = c.codigo
			WHERE a.numero=${dbnumero} AND a.factura=${dbfactura}
			GROUP BY a.codigo";
			$this->db->query($mSQL);

			// Descuenta de la orden original
			$mSQL = "
			UPDATE itordc a JOIN ordclote b ON a.numero=b.numero AND a.codigo=b.codigo
			SET a.cantidad = a.cantidad - (SELECT sum(cantidad) FROM ordclote WHERE numero=a.numero AND factura=${dbfactura} AND codigo=a.codigo),
			    a.recalma  = a.recalma  - (SELECT sum(cantidad) FROM ordclote WHERE numero=a.numero AND factura=${dbfactura} AND codigo=a.codigo)
			WHERE a.numero=${dbnumero} AND b.factura = ${dbfactura} ";
			$this->db->query($mSQL);

			// Lotes cambia de numero
			$mSQL = "UPDATE ordclote SET numero='${numeron}' WHERE numero=${dbnumero} AND factura=${dbfactura}";
			$this->db->query($mSQL);

			// Elimina los que quedaron en 0
			$mSQL = "DELETE FROM itordc WHERE cantidad <= 0 AND numero=${dbnumero}";
			$this->db->query($mSQL);
		    $msj = 'Nueva Orden Creada '.$numeron;
		} else {
		    $msj = 'SELECT COUNT(*) FROM ordclote WHERE numero='.$dbnumero.' AND factura='.$dbfactura;
		}
		echo $msj;
	}

	//******************************************************************
	// Quita Lotes mal ingresados
	function quitalote(){
		$id       = intval($this->uri->segment($this->uri->total_segments()));
		$dbid     = $this->db->escape($id);

		$ordclote = $this->datasis->damereg('SELECT * FROM ordclote WHERE id='.$dbid);
		$codigo   = $this->db->escape($ordclote['codigo']);
		$numero   = $this->db->escape($ordclote['numero']);

		$geneauto = $this->datasis->dameval('SELECT geneauto FROM ordc WHERE numero ='.$numero);

		if($geneauto == 'S'){
			$this->db->query('DELETE FROM itordc WHERE numero='.$numero.' AND codigo='.$codigo);
		}

		$this->db->query('UPDATE itordc SET recalma=recalma-'.$ordclote['cantidad'].' WHERE numero='.$numero.' AND codigo='.$codigo);
		$this->db->query('DELETE FROM ordclote WHERE id='.$dbid);

	
		echo 'Entrada eliminada '.$id;
	}

	//******************************************************************
	// Recepcion de Articulos de Ordenes de Compra
	function articulos($id){
		$codigo = '';
		$conteo = 0;
		$mensaje = $this->input->post('mesaje');
		$ordc = $this->datasis->damereg('SELECT * FROM ordc WHERE id='.$this->db->escape($id));
		$descrip = '';
		$factura = '';
		$usu = $this->session->userdata('usuario');
		
		if (!empty($_POST)){
			$codigo    = $this->input->post('codigo');
			$conteo    = $this->input->post('conteo');
			$lote      = $this->input->post('lote');
			$mes       = $this->input->post('mes');
			$ano       = $this->input->post('ano');
			$factura   = $this->input->post('factura');
			$dbfactura = $this->db->escape($factura);


			$guarda   = true;
			$dbcodigo = $this->db->escape($codigo);
			$numero   = $ordc['numero'];

			$geneauto = $ordc['geneauto'];
			
			if ( empty($codigo)){
				$mensaje .= ' Codigo vacio ';
				$guarda = false;
			} else {
				//Resuelve codigo de barras
				$codigo  = $this->datasis->dameval('SELECT codigo from sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo);
				if ( !empty($codigo)){
					$descrip = $this->datasis->dameval('SELECT descrip from sinv WHERE codigo='.$this->db->escape($codigo));
					$guarda = true;
				} else {
					$mensaje .= ' Codigo no encontrado en el inventario ';
					$guarda = false;
				}
			}
			if ( empty($codigo)){
				$mensaje .= ' Codigo errado ';
				$guarda = false;
			} else {
				$sinv = $this->datasis->damereg('SELECT * FROM sinv WHERE codigo='.$dbcodigo);
				if (empty($sinv)){
					$mensaje .= ' Codigo no encontrado '.$dbcodigo;
					$guarda = false;
				} else {
					// Pregunta si esta
					$hay  = $this->datasis->dameval('SELECT count(*) FROM itordc WHERE numero="'.$numero.'" AND codigo='.$dbcodigo);
					if ( $hay == 0){
						if ($geneauto=='N'){ 
							$mensaje .= ' El codigo no esta en el pedido ';
							$guarda = false;
						}
					}
					if ( empty($conteo) ){
						$mensaje .= ' Conteo debe ser mayor que 0 ';
						$guarda = false;
					}
					if ( empty($lote)){
						// Busca si existe
						$mensaje .= ' Lote vacio ';
						$guarda = false;
					}
				}
				if ( $guarda ){
					$dbcodigo = $this->db->escape($codigo);
					$_POST    = array();
					$numero   = $ordc['numero'];
					// Si se esta creando en vivo
					if ($geneauto=='S'){
						// Revisa si existe
						$hay  = $this->datasis->dameval('SELECT count(*) FROM itordc WHERE numero="'.$numero.'" AND codigo='.$dbcodigo);
						if ( $hay == 0) {
							$data = array(
								'fecha'    => $ordc['fecha'],
								'numero'   => $ordc['numero'],
								'proveed'  => $ordc['proveed'],
								'depo'     => $ordc['almacen'],
								'codigo'   => $codigo,
								'descrip'  => $sinv['descrip'],
								'cantidad' => 0,
								'recibido' => 0,
								'costo'    => $sinv['ultimo'],
								'importe'  => 0,
								'iva'      => $sinv['iva'],
								'montoiva' => 0,
								'precio1'  => $sinv['precio1'],
								'precio2'  => $sinv['precio2'],
								'precio3'  => $sinv['precio3'],
								'precio4'  => $sinv['precio4'],
								'transac'  => $ordc['transac'],
								'estampa'  => $ordc['estampa'],
								'hora'     => $ordc['hora'],
								'usuario'  => $ordc['usuario'],
								'existen'  => $sinv['existen'],
								'recalma'  => 0,
								'codprv'   => '',
							);
							$this->db->insert('itordc',$data);
						}
						$mSQL = '
						UPDATE itordc 
						SET cantidad=cantidad+'.$conteo.', 
							recalma=recalma+'.$conteo.',
							factura='.$dbfactura.',
							importe=costo*(cantidad+'.$conteo.')
						WHERE numero="'.$numero.'" AND codigo='.$dbcodigo;
						$this->db->query($mSQL);
						// Si tiene lote lo guarda
						if ( !empty($lote) ){
							$data = array();
							$data['numero']   = $numero;
							$data['codigo']   = $codigo;
							$data['lote']     = $lote;
							$data['vence']    = $ano.$mes.'25';
							$data['cantidad'] = $conteo;
							$data['factura']  = $factura;
							$data['usuarior']  = $usu;
							$this->db->insert('ordclote',$data);
							$codigo = '';
						}
					} else {
						$recibido  = $this->datasis->dameval('SELECT cantidad-COALESCE(recalma,0) saldo FROM itordc WHERE numero='.$numero.' AND codigo='.$dbcodigo);
						if ( $recibido < $conteo ){
							$mensaje .= '<p style="color:red;"><b>Cantidad introducida es mayor que lo pedido en la Orden</b></p>';
						}
						$this->db->query('UPDATE itordc SET recalma = COALESCE(recalma,0)+'.$conteo.', factura = '.$dbfactura.'
							WHERE numero ='.$numero.' AND codigo ='.$dbcodigo);
						// Si tiene lote lo guarda
						if ( !empty($lote) ) {
							$data = array();
							$data['numero']   = $numero;
							$data['codigo']   = $codigo;
							$data['lote']     = $lote;
							$data['vence']    = $ano.$mes.'25';
							$data['cantidad'] = $conteo;
							$data['factura']  = $factura;
							$data['usuarior']  = $usu;
							$this->db->insert('ordclote',$data);
							$codigo = '';
						}
					}
				}
			}
		}

		$renglones = $this->datasis->dameval('SELECT COUNT(*) tantos FROM itordc WHERE cantidad<>recalma AND numero="'.$ordc['numero'].'"');
		$unidades  = $this->datasis->dameval('SELECT format(sum(cantidad-recalma),0) FROM itordc WHERE numero="'.$ordc['numero'].'"');
		$tunidades = $this->datasis->dameval('SELECT format(sum(cantidad),0) FROM itordc WHERE numero="'.$ordc['numero'].'"');

		$this->rapyd->load('datagrid','fields');
		$grid = new DataGrid("Lista de Art&iacute;culos");

		function elimina($id){
			$rt='<a href="#" onclick="borra('.$id.')">'.img('images/delete.png').'</a>';
			return $rt;
		}
		$grid->use_function('elimina');

		$grid->db->select(array('a.id','d.codigo', 'b.descrip', 'd.cantidad pedido', 'a.lote', 'a.vence', 'a.cantidad', 'b.barras', 'b.marca', 'c.fecha', 'c.proveed', 'a.factura'));
		$grid->db->from('ordclote a');
		$grid->db->join('itordc   d', 'a.numero=d.numero AND a.codigo = d.codigo');
		$grid->db->join('sinv b', 'a.codigo=b.codigo');
		$grid->db->join('ordc c', 'a.numero=c.numero');
		$grid->db->where("a.numero",$ordc['numero']);
		$grid->order_by("factura, codigo");                          

		$script = '';
		$grid->per_page = 50;

		$grid->column('Factura',  'factura',            'align="left"');

		$grid->column_orderby('Codigo',     'codigo',  'align="left"');
		$grid->column_orderby('Barras',     'barras',  'align="left"');
		$grid->column_orderby('Descripcion','descrip', 'align="left"');
		$grid->column_orderby('Lote',       'lote',    'align="left"');
		$grid->column_orderby('Vence',      'vence',   'align="left"');

		$grid->column('Cantidad', 'cantidad',           'align="right"');
		$grid->column('X',  '<elimina><#id#></elimina>','align="center"');
		$grid->build();

		$data['script']  = '
<script>
$(function(){
	$("#codigo").autocomplete({
		source: function( req, add){
			$.ajax({
				url:  "'.site_url('/ajax/buscasinvart/N').'",
				type: "POST",
				dataType: "json",
				data: {"q":req.term,"alma":$("#envia").val(), "clipro":'.$this->db->escape($ordc['proveed']).'},
				success:
					function(data){
						if(data.length==1){
							$("#codigo").data("ui-autocomplete")._trigger("select", "autocompleteselect", {item : data[0]});
							$("#codigo").autocomplete("close");
						} else {
							var sugiere = [];
							$.each(data,
								function(i, val){
									sugiere.push( val );
								}
							);
							add(sugiere);
						}
					},
			});
		},
		open: function(){
			$(".ui-autocomplete").css("width", "400px");
		},
		minLength: 2,
		select: function( event, ui ) {
			$("#codigo").attr("readonly","readonly");

			$("#codigo").val(ui.item.codigo);
			$("#descrip").text(ui.item.descrip);
			$("#conteo").focus();
			$("#conteo").select();
			setTimeout(function(){ $("#codigo").removeAttr("readonly"); }, 1500);
		}
	}).data("ui-autocomplete")._renderItem = function( ul, item ){
		return $("<li>")
		.append( "<a><table style=\'width:100%;border-collapse:collapse;padding:0px;\'><tr><td colspan=\'6\' style=\'font-size:12px;color:#0B0B61;\'><b>" + item.descrip + "</b></td></tr><tr><td>Codigo:</td><td>" + item.codigo + "</td><td>Precio: </td><td><b>" + item.base1 + "</b></td><td>Existencia:</td><td style=\'text-align:right\'><b>" + item.existen + "</b></td><td></td></tr></table></a>" )
		.appendTo( ul );
	}

';

if ( !empty($descrip) ) 
	$data['script']  .= '
	$("#conteo").focus();';
else
	$data['script']  .= '
	$("#codigo").focus();';

$data['script']  .= '
});

function borra(id){
	$.prompt( "<h1>Eliminar entrada?</h1>", {
		buttons: { Eliminar: true, Cancelar: false },
		submit: function(e,v,m,f){
			if(v){
				$.post("'.site_url('compras/recibe/quitalote').'/"+id, function(data){
					//alert("Entrada Eliminada");
					window.location.replace("'.site_url('compras/recibe/articulos').'/'.$id.'");
				});
			}
		}
	})
}
</script>
';

		$data['content']  = '<h1 style="color:green;">Orden de Compra Nro:'.$ordc['numero'].'</h1>';
		$data['content'] .= '<div>'.$mensaje.'</div>';

		$data['content'] .= '
		<table style="width:100%;font-size:14px;">
			<tr>
				<td style="width:300px;">
					<table style="width:100%">
						<tr>
							<td>Fecha:</td>
							<td><b>'.dbdate_to_human($ordc['fecha']).'</b></td>
						</tr>
						<tr>
							<td>Proveedor:</td>
							<td><b>('.$ordc['proveed'].')</b></td>
						</tr>
						<tr>
							<td>Proveedor:</td>
							<td><b>'.$ordc['nombre'].'</b></td>
						</tr>
					</table>
				</td>
				<td>
					<form action="'.site_url('compras/recibe/articulos/'.$id).'" method="post" id="df1"><div class="alert"></div>
					<fieldset  style="border: 1px outset #BFBFBF;background: #FFFFFF;">
					<table width="100%">
					<tr>
						<td class="littletablerowth" style="width:90px">C&oacute;digo</td>
						<td class="littletablerow"   style="width:110px">
							<input type="text" name="codigo" value="'.$codigo.'" id="codigo" class="input" size="20" style=""  />
						</td>
						<td class="littletablerowth" colspan="2"><div id="descrip">'.$descrip.'</div></td>
					</tr>
					<tr>
						<td class="littletablerowth">Conteo</td>
						<td class="littletablerow"  >
							<input type="text" name="conteo" value="" id="conteo" class="inputonlynum" size="13" style="background:#F5F6CE;"  />
						</td>
						<td class="littletablerowth" style="text-align:center" colspan="2">Faltan <b>'.$renglones.'</b> renglones con <b>'.$unidades.'/'.$tunidades.'</b> und</td>
					</tr>
					<tr>
						<td class="littletablerowth">Lote</td>
						<td class="littletablerow"  >
							<input type="text" name="lote" value="" id="lote" class="input" size="13" style="background:#F5F6CE;"  />
						</td>
						<td class="littletablerowth" style="text-align:right"> </td>
						<td class="littletablerow"></td>
					</tr>
					<tr>
						<td class="littletablerowth">Vence</td>
						<td class="littletablerow"  >
							<input type="text" name="mes" value="'.date('m').'" id="mes" class="input" size="2" style="background:#F5F6CE;"  />
							-<input type="text" name="ano" value="'.date('Y').'" id="ano" class="input" size="4" style="background:#F5F6CE;"  />
						</td>
						<td class="littletablerowth" style="text-align:right">Unidades</td>
						<td class="littletablerow"></td>
					</tr>
					<tr>
						<td class="littletablerowth">Nro. Factura</td>
						<td class="littletablerow"  >
							<input type="text" name="factura" value="'.$factura.'" id="factura" class="input" size="13" style="background:#F5F6CE;"  />
						</td>
						<td class="littletablerowth" style="text-align:right"> </td>
						<td class="littletablerow"></td>
					</tr>
					</table>
					<input type="submit" value="Guardar">
					</form>
				</td>
			</tr>
		</table>
		';

		$cgrid=$grid->output;

		//$data['content'] .= '<form action="'.site_url('compras/recibe/guarda/').'" method="post">';
		$data['content'] .= $cgrid;
		//$data['content'] .= '<input type="submit" value="Guardar"></form>';
		$data['content'] .= '<button style="float: right;" id="Cancelar" onclick="window.location.href=\''.site_url('compras/recibe').'\'">Regresar</button>';

		$data['title']   = '<h1>Recepcion de Pedido</h1>';

		$data['head']  = $this->rapyd->get_head();

		$data['head'] .= styledi('rapyd.css');
		$data['head'] .= styledi('ventanas.css');
		$data['head'] .= style('themes/proteo/proteo.css');
		$data['head'] .= script('jquery-min.js');
		$data['head'] .= script('jquery-migrate-min.js');
		$data['head'] .= script('jquery-ui.custom.min.js');
		$data['head'] .= script('jquery-impromptu.js');
		$data['head'] .= script('jquery.ui.selectmenu.js');
		$data['head'] .= script('i18n/grid.locale-sp.js');
		$data['head'] .= script('jquery.plugin.js');

		$data['head'] .= style('impromptu/default.css');
		$data['head'] .= style('jquery.ui.selectmenu.css');
		$data['head'] .= style('themes/ui.jqgrid.css');

		$this->load->view('view_ventanas', $data);	
	}

	//******************************************************************
	//
	function guarda(){
		$campos = $_POST;
		$mensaje = '';
			foreach ($campos as $clave => $valor) {
			$id = str_replace('campo_','',$clave);
			$this->db->where('id',$id);
			$pedido = $this->datasis->damereg('SELECT * FROM itordc WHERE id='.$id);
			if ( $pedido['cantidad'] < $valor ) {
				$mensaje = 'La cantidad recibida no puede ser mayor que la pedida para el producto '.$pedido['codigo'].' <hr>';
				$valor = 0; //$pedido;
			}
			if ( $pedido['cantidad'] > $valor ) {
				$mensaje = 'Cantidad deficitaria para el producto '.$pedido['codigo'].' <hr>';
				$valor = 0; 
			}
			
			$this->db->update('itordc', array('recalma'=>$valor));
		}
		$idordc = $this->datasis->dameval('SELECT numero FROM itordc WHERE id='.$id);
		$idordc = $this->datasis->dameval('SELECT id FROM ordc WHERE numero='.$idordc);
		if ( $mensaje == ''){
			// Guardo sin errores
			$this->db->query('UPDATE ordc SET recibida="S", recfecha=CURDATE() WHERE id='.$idordc);
			redirect('compras/recibe');
		} else {
			$this->db->query('UPDATE ordc SET recibida="P" WHERE id='.$idordc);
			redirect('compras/recibe/articulos/'.$idordc);
		}
	}

	//******************************************************************
	//
	function instalar(){
		$itcampos=$this->db->list_fields('ordc');
		if(!in_array('geneauto' ,$itcampos)) $this->db->query('ALTER TABLE ordc ADD COLUMN geneauto CHAR(1) NULL DEFAULT "N"  COMMENT "Genera orden con la recepcion"');

		if(!$this->db->table_exists('ordclote')){
			$mSQL='
			CREATE TABLE ordclote (
				numero   VARCHAR(8)    NOT NULL DEFAULT "",
				codigo   VARCHAR(15)   NOT NULL DEFAULT "",
				lote     VARCHAR(12)   NOT NULL DEFAULT "",
				vence    DATE          NOT NULL,
				cantidad DECIMAL(13,3)     NULL DEFAULT "0.000",
				precio   DECIMAL(17,2)     NULL DEFAULT "0.00",
				id       INT(11) NOT       NULL AUTO_INCREMENT,
				factura  VARCHAR(20)       NULL DEFAULT NULL COMMENT "factura de recepcion",
				usuarior VARCHAR(12)       NULL DEFAULT NULL COMMENT "Usuario Recepcion",
				PRIMARY KEY (id),
				INDEX codigolote (numero, codigo, lote)
			)
			ENGINE=MyISAM
			';
			$this->db->query($mSQL);
		}

		$itcampos = $this->db->list_fields('ordclote');
		if(!in_array('usuarior', $itcampos)) $this->db->query('ALTER TABLE ordclote ADD COLUMN usuarior  VARCHAR(12) NULL DEFAULT NULL COMMENT "Usuario Recepcion"');
		if(!in_array('factura',  $itcampos)) $this->db->query('ALTER TABLE ordclote ADD COLUMN factura   VARCHAR(20) NULL DEFAULT NULL COMMENT "factura de recepcion"');

		if($this->db->table_exists('ordi')){
			$itcampos = $this->db->list_fields('ordi');
			if(!in_array('recibida', $itcampos)) $this->db->query('ALTER TABLE ordi ADD COLUMN recibida CHAR(1) NULL DEFAULT "N" COMMENT "Recibida"');
			if(!in_array('geneauto' ,$itcampos)) $this->db->query('ALTER TABLE ordi ADD COLUMN geneauto CHAR(1) NULL DEFAULT "N"  COMMENT "Genera orden con la recepcion"');

			$itcampos = $this->db->list_fields('itordi');
			if(!in_array('recalma',  $itcampos)) $this->db->query('ALTER TABLE itordi ADD COLUMN recalma DECIMAL(13,3) NULL DEFAULT "0.000" COMMENT "Recibida"');
			if(!in_array('factura',  $itcampos)) $this->db->query('ALTER TABLE itordi ADD COLUMN factura VARCHAR(20)   NULL DEFAULT NULL    COMMENT "Factura"');
		}
	}

}
