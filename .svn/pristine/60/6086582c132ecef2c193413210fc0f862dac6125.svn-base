<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Mantenimiento extends Controller{

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		//$this->datasis->modulo_id('900',1);
	}

	function index(){
		$this->datasis->modulo_id('900',1);

		$contenido  = '<div class="mantenidiv" style="font-size:12px;">'."\n";
		$contenido .= '<div class="column">'."\n";

		$contenido .= $this->opciontb(
			'Actualizar Proteo',
			anchor('#',img(array('src'=>'images/proteo/logocabeza.png','border'=>'0','alt'=>'Actualizar', 'height'=>'60px')),array('onclick'=>'actualiza(\''.base_url().'supervisor/mantenimiento/actualizaproteo\');return false;')),
			'Actualiza a la &uacute;ltima vesi&oacute;n'
		);

		$contenido .= $this->opciontb(
			'Borrar Prefacturas',
			anchor('#',img(array('src'=>'images/proteo/borrar.png','border'=>'0','alt'=>'Actualizar', 'height'=>'60px')),array('onclick'=>'bobo(\''.base_url().'supervisor/mantenimiento/bprefac\');return false;')),
			'Borrar PreFacturas menores o iguales al d&iacute;a de ayer'
		);
/*
		$contenido .= $this->opciontb(
			'Descargar Puertos',
			anchor('supervisor/mantenimiento/puertosdir',img(array('src'=>'assets/default/images/download.png','border'=>'0','alt'=>'Descargar Puertos', 'height'=>'60px'))),
			'Descargar PUERTOS.DIR para DataSIS '.anchor('supervisor/mantenimiento/puertosdir/LPT1','LPT1').', '.anchor('supervisor/mantenimiento/puertosdir/LPT2','LPT2').', ' .anchor('supervisor/mantenimiento/puertosdir/OBJETO','OBJ')
		);
*/

		$contenido .= $this->opciontb(
			'Revisa CLientes',
			anchor('#',img(array('src'=>'images/proteo/clientes.png','border'=>'0','alt'=>'Inconsistencias','id'=>'inconsist', 'height'=>'60px'))),
			'Inconsistencias Clientes'
		);

		$contenido .= '</div>'."\n";
		$contenido .= '<div class="column">'."\n";

		$contenido .= $this->opciontb(
			'Centinelas',
			anchor('#',img(array('src'=>'images/proteo/centinela.png','border'=>'0','alt'=>'Centinelas','id'=>'centinelas', 'height'=>'60px'))),
			'Centinelas y Mensajes del sistema'
		);

		$contenido .= $this->opciontb(
			'Inconsistencias en Facturas',
			anchor('supervisor/mantenimiento/sfacdif',img(array('src'=>'images/proteo/facturasfalla.png','border'=>'0','alt'=>'Actualizar', 'height'=>'60px'))),
			'Detectar inconsistencias en Facturas'
		);

		$contenido .= $this->opciontb(
			'Vaciar ModBus',
			anchor('#',img(array('src'=>'images/proteo/vaciadb.png','border'=>'0','alt'=>'Vaciar tablas Temporales', 'height'=>'60px')),array('onclick'=>'bobo(\''.base_url().'supervisor/mantenimiento/bmodbus\');return false;')),
			'Vaciar tablas Temporales'
		);

		$contenido .= '</div>'."\n";
		$contenido .= '<div class="column">'."\n";


		$contenido .= $this->opciontb(
			'Reparar Tablas',
			anchor('#',
				img(
					array('src'=>'images/proteo/repararbd.png',
					'border'=>'0',
					'alt'=>'Reparar', 
					'height'=>'60px')),
					array('onclick'=>'bobo(\''.base_url().'supervisor/mantenimiento/reparatabla\');return false;')
			),
			'Reparar Todas las Tablas de la BD'
		);

		$contenido .= $this->opciontb(
			'Recalcular Inventario',
			anchor('#',
			img(array('src'=>'images/proteo/inventariocalc.png','border'=>'0','title'=>'Prepara, calcula y hace estadisticas', 'height'=>'60px')),
			array('onclick'=>'bobo(\''.base_url().'supervisor/mantenimiento/calcosto\');return false;')),
			
			anchor('#','1. Prepara datos',
			array('onclick'=>'bobo(\''.base_url().'supervisor/mantenimiento/calcopasa\');return false;')).'<br>'.
			
			anchor('#','2. Calcula existencias',
			array('onclick'=>'bobo(\''.base_url().'supervisor/mantenimiento/calcoinv\');return false;')).'<br>'.

			anchor('#','3. Genera estadisticas',
			array('onclick'=>'bobo(\''.base_url().'supervisor/mantenimiento/calcoestadis\');return false;'))
		
		);

		$this->datasis->traevalor('APAGAR','Apaga el Servidor');
		$contenido .= $this->opciontb(
			'Apagar Servidor',
			anchor('#',img(array('src'=>'images/proteo/apagarserv.png','border'=>'0','alt'=>'Apagar', 'height'=>'60px')),array('onclick'=>'bobo(\''.base_url().'supervisor/mantenimiento/apagar\');return false;')),
			'Apaga el servidor'
		);


		$contenido .= '</div>'."\n";
		$contenido .= '</div>'."\n";
		//$contenido .= '</center>'."\n";

		$style = '
<style>
.column { width: 255px; float: left; padding-bottom: 100px; }
.portlet { margin: 0 1em 1em 0; }
.portlet-header { margin: 0em; padding-bottom: 4px; padding-left: 0.2em; }
//.portlet-header { margin: 0.3em; padding-bottom: 4px; padding-left: 0.2em; }
.portlet-header .ui-icon { float: right; }
.portlet-content { padding: 0.4em; }
.portlet-content1 { padding: 0.4em; background-color:#C9D4D8; }
.portlet-content2 { padding: 0.4em; }
.ui-sortable-placeholder { border: 1px dotted black; visibility: visible !important; height: 50px !important; }
.ui-sortable-placeholder * { visibility: hidden; }
</style>
';

		$script = '
<script>
$(function() {
	$(".column").sortable({ connectWith: ".column" });
	$(".portlet").addClass("ui-widget ui-widget-content ui-helper-clearfix ui-corner-all" ).find(".portlet-header").addClass( "ui-widget-header ui-corner-all").prepend("<span class=\'ui-icon ui-icon-minusthick\'></span>").end().find( ".portlet-content" );
	$( ".portlet-header .ui-icon" ).click(function(){$( this ).toggleClass( "ui-icon-minusthick" ).toggleClass( "ui-icon-plusthick" );$( this ).parents( ".portlet:first" ).find( ".portlet-content" ).toggle();});
	$( ".column" ).disableSelection();
})

function bobo(url,mensa){'."
	$.blockUI({message: $('#displayBox'),css:{top:($(window).height()-400)/2+'px',left:($(window).width() -300)/2+'px',width:'400px'}".'});
	$.get(url, function(data){setTimeout($.unblockUI, 2);
	if ( !mensa ){ $.prompt(data); }

	});
	return false;
}

function actualiza(url,mensa){'."

	var r = confirm('Tenga presente que la actualización no toma en cuenta las personalizaciones de cada cliente y puede ser necesario actualizar otros sistemas dependientes como Cerix, Farmasis o PDVA, esta acción es bajo su propia responsabilidad, desea continuar?');
	if(r == true){
		$.blockUI({message: $('#displayBox'),css:{top:($(window).height()-400)/2+'px',left:($(window).width() -300)/2+'px',width:'400px'}".'});
		$.get(url, function(data){
			setTimeout($.unblockUI, 2);
			if(!mensa){
				$.prompt(data);
			}
		});
	}
	return false;
}

$("#centinelas").click( function() {
	$("#d900").load("supervisor/mantenimiento/centinelas");
})

$("#inconsist").click( function() {
	$("#d900").load("supervisor/mantenimiento/clinconsis");
})


</script>
';

		$contenido .= '<div id="displayBox" style="display:none" ><p>Disculpe por la espera.....</p><img  src="'.base_url().'images/doggydig.gif" width="131px" height="79px"  /></div>';
		echo $script.$style.$contenido;
	}


	function opciontb( $titulo, $url, $leyenda ){
		$contenido = '
	<div class="portlet">
		<div class="portlet-header">'.$titulo.'</div>
		<div class="portlet-content">
			<table width="100%">
				<tr>
					<td>'.$url.'</td>
					<td>'.$leyenda.'</td>
				</tr>
			</table>
		</div>
	</div>
		';
		return $contenido;
	}

	function reparatabla(){
		$resulta = heading('Tablas con Fallas:');
		$sifallo = false;
		$this->datasis->modulo_id('900',1);
		$this->load->dbutil();
		$tables = $this->db->list_tables();
		foreach ($tables as $table){
			if(preg_match('/^(view_[a-zA-Z]*|sp_[a-zA-Z]*)/i', $table)){
				continue;
			}

			$query = $this->db->query('CHECK TABLE '.$table);
			if($query->num_rows() > 0){
				$row = $query->row();
				if(($row->Msg_text=='OK') || ($row->Msg_text=='Table is already up to date')){
					continue;
				}else{
					if ($row->Msg_type=='error'){
						if(!$this->dbutil->repair_table($table)){
							$sifallo = true;
							$resulta .= $table."\n";
						}
					}
				}
			}
		}
		if ( !$sifallo) $resulta .= "<p>Todas las Tablas se repararon con Exito</p>";
		echo $resulta ;
	}

	function bprefac(){
		$this->datasis->modulo_id('900',1);
		$mSQL="DELETE FROM sitems WHERE MID(numa,1,1)='_' AND fecha<CURDATE()";
		$this->db->simple_query($mSQL);
		$mSQL="DELETE FROM sfac WHERE MID(numero,1,1)='_' AND fecha<CURDATE()";
		$this->db->simple_query($mSQL);
		echo '<h1>Borrado Realizado con Exito</h1>';
	}

	function bmodbus(){
		$this->datasis->modulo_id('900',1);
		$mSQL="TRUNCATE modbus";
		$this->db->simple_query($mSQL);
		echo '<h1>Vaciado de Tablas temporales Realizado</h1>';

	}

	//******************************************************************
	//
	function centinelas(){
		$this->datasis->modulo_id('900',1);
		$this->load->helper('directory');

		$dir = './system/logs/';
		$map = directory_map($dir);
		$lista=array();
		$mensajes = "<table width='100%'>";
		foreach($map as $file) {
			if($file!='index.html'){
				$dfile     = date ('Y-m-d H:i:s', filemtime($dir.$file));
				$mensajes .= '<tr><td><a href="#" onclick="elminacenti(\''.$file.'\')">'.img(array('src'=>'images/delete.jpg','border'=>'0','alt'=>'Elimina'))."</a><a href='javascript:void(0)' onclick=\"carga('${file}')\" >${file}</a> <br><b style='font-size:.8em'>${dfile}</b></td></tr>\n";
			}
		}
		$mensajes .= "</table>";

		$copy="<br><a href='javascript:void(0)' class='mininegro'  onclick=\"copiar()\" >Copiar texto</a>";
		$tadata = array('name' => 'sql','id'   => 'log','rows' => '20','cols' => '60');

		//$this->table->add_row(ul($lista), '<b id="fnom">Seleccione un archivo de centinela</b><br>'.$form);
		$link=site_url('supervisor/mantenimiento/vercentinela');


		$script ="
<script>
function carga(arch){
	link='$link'+'/'+arch;
	$('#fnom').text(arch);
	$('#log').load(link);
}

function cargamante() {
	$('#d900').load('supervisor/mantenimiento');
}

function elminacenti(cual){
	var url = '".site_url("supervisor/mantenimiento/borracentinela")."/'+cual;
	$.post(
		url,
		function(data){
			$('#d900').load('supervisor/mantenimiento/centinelas');
		}
	);
}

</script>";


		$contenido  = "<div>\n";
		$contenido .= "<table width='100%'>\n";
		$contenido .= "<tr><td>CENTINELAS</td><td align='right'>".image('go-previous.png','Regresar',array('onclick'=>'cargamante()','height'=>'30'))."</td></tr>";

		$contenido .= "<tr>\n";
		$contenido .= "<td style='valign:top;font-size:14px;'>\n";
		$contenido .= $mensajes;
		$contenido .= "</td>\n";
		$contenido .= "<td>\n";
		$contenido .= "<div id='log' style='font-size:12px;width:600px;height:300px;border:1px solid;'></div>\n";

		$contenido .= "</td>\n";
		$contenido .= "</tr>\n";

		$contenido .= "</table>\n";
		$contenido .= "</div>\n";

		echo $script.$contenido;
	}


	function vercentinela($file=NULL){
		$this->datasis->modulo_id('900',1);
		if(empty($file)) return FALSE;
		$this->load->helper('file');
		$string = read_file("./system/logs/$file");
		$string = $string;
		echo $string;
	}

	function borracentinela($file=NULL){
		$this->datasis->modulo_id('900',1);
		if(!empty($file)){
			$this->load->helper('file');
			unlink("./system/logs/$file");
		}
		redirect('supervisor/mantenimiento/centinelas');
	}
	function almainconsis(){

		$this->rapyd->load("datafilter","datagrid");
		$this->datasis->modulo_id('900',1);

		$filter = new DataFilter("Clientes inconsistentes");

		$filter->fechad = new dateonlyField('Desde','fechad');
		$filter->fechah = new dateonlyField('Hasta','fechah');
		$filter->fechad->clause  =$filter->fechah->clause="where";
		$filter->fechad->db_name =$filter->fechah->db_name="fecha";
		$filter->fechad->insertValue = date("Y-m-d");
		$filter->fechah->insertValue = date("Y-m-d");
		$filter->fechad->operator=">=";
		$filter->fechah->operator="<=";

		$filter->buttons("reset","search");
		$filter->build();

		if($this->rapyd->uri->is_set("search") AND $filter->is_valid()){
			$fechah=$filter->fechah->newValue;
			$fechad=$filter->fechad->newValue;

			$alma=$this->datasis->dameval("SELECT a.ubica FROM (`costos` as a) LEFT JOIN `caub` AS b ON `a`.`ubica`=`b`.`ubica` WHERE `b`.`ubica` = 'NULL' AND `origen` = '3I' AND a.fecha >= '$fechad' AND a.fecha <= '$fechah'");

			$uri = anchor('supervisor/mantenimiento/cambioalma/modify/<#tipo_doc#>/<#numero#>','Cambio');

			$grid = new DataGrid('Almacenes inconsistentes');
			$select=array('a.fecha','a.numero','a.cod_cli','a.tipo_doc','a.totalg','a.almacen');
			$grid->db->select($select);
			$grid->db->from('sfac as a');
			$grid->db->where("a.almacen",$alma);
			$grid->db->where("a.fecha >= ",$fechad);
			$grid->db->where("a.fecha <=",$fechah);
			$grid->per_page = 15;

			$grid->column('Fecha'      ,'<dbdate_to_human><#fecha#></dbdate_to_human>' ,'fecha');
			$grid->column('Numero'     ,'numero'  );
			$grid->column('Cliente'    ,'cod_cli' );
			$grid->column('Tipo'       ,'tipo_doc');
			$grid->column('Monto'      ,'totalg'  );
			$grid->column('Almacen'    ,'almacen' );
			$grid->column('Realizar'    ,$uri );

			$grid->build();

			$tabla=$grid->output;
		}else{
			$tabla='';
		}
		echo $filter->output.$tabla;

	}

	function cambioalma(){
		$this->datasis->modulo_id('900',1);
		$this->rapyd->load("dataedit");
		$edit = new DataEdit("Realizar cambio de almacen","sfac");
		$edit->back_url = site_url("supervisor/mantenimiento/almainconsis");

		$edit->fecha = new DateonlyField("Fecha", "fecha","d/m/Y");
		$edit->fecha->insertValue = date("Y-m-d");
		$edit->fecha->size = 10;
		$edit->fecha->mode="autohide";

		$edit->numero = new inputField("N&uacute;mero", "numero");
		$edit->numero->size = 10;
		$edit->numero->mode="autohide";

		$edit->tipo = new dropdownField("Tipo", "tipo_doc");
		$edit->tipo->option("D","D");
		$edit->tipo->option("F","F");
		$edit->tipo->option("X","X");
		$edit->tipo->mode="autohide";

		$edit->nombre = new inputField("Nombre", "nombre");
		$edit->nombre->size = 55;
		$edit->nombre->maxlength=40;
		$edit->nombre->mode="autohide";

		$edit->almacen = new  dropdownField ("Almacen", "almacen");
		$edit->almacen->option("","Todos");
		$edit->almacen->options("SELECT ubica, ubides FROM caub WHERE gasto='N' and invfis='N' ORDER BY ubides");

		$edit->buttons("modify", "save", "undo", "back");
		$edit->build();

		$data['content'] =$edit->output;
		$data['title']   = 'Almacen Inconsistente';
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// 
	function princonsis(){
		$this->rapyd->load('datafilter','datagrid');
		$this->rapyd->uri->keep_persistence();
		$this->datasis->modulo_id('900',1);

		$scli=array(
		'tabla'   =>'sprv',
		'columnas'=>array(
		'proveed' =>'C&oacute;digo ',
		'nombre'  =>'Nombre',
		'contacto'=>'Contacto'),
		'filtro'  =>array('proveed'=>'C&oacute;digo','nombre'=>'Nombre'),
		'retornar'=>array('proveed'=>'cod_prv'),
		'titulo'  =>'Buscar Proveedor');

		$boton=$this->datasis->modbus($scli);

		$filter = new DataFilter('');
		$select=array(
			'a.fecha',
			'a.tipo_doc',
			'a.cod_prv',
			'a.numero',
			'a.nombre',
			'a.monto',
			'(SUM(COALESCE(b.abono,0))+
			(SELECT COALESCE(SUM(d.monto),0) FROM `itcruc` AS d  JOIN cruc AS e ON d.numero=e.numero WHERE e.tipo LIKE "P%" AND e.proveed=a.cod_prv AND CONCAT(`a`.`tipo_doc`,`a`.`numero`)=`d`.`onumero`)+
			(SELECT COALESCE(SUM(d.monto),0) FROM `itcruc` AS d  JOIN cruc AS e ON d.numero=e.numero WHERE e.tipo LIKE "%P" AND e.cliente=a.cod_prv AND CONCAT(`a`.`tipo_doc`,`a`.`numero`)=`d`.`onumero`))
			AS abonoreal',
			'a.abonos AS inconsist','a.transac','GROUP_CONCAT(DISTINCT b.transac SEPARATOR ", ") transas');

		$filter->db->select($select);
		$filter->db->from('sprm AS a');
		$filter->db->join('itppro AS b','a.cod_prv=b.cod_prv AND ((a.numero=b.numero AND a.tipo_doc=b.tipo_doc) OR (a.numero=b.numppro AND a.tipo_doc=b.tipoppro))','LEFT');
		$filter->db->groupby('a.cod_prv, a.tipo_doc,a.numero');
		$filter->db->having('abonoreal  <>','inconsist');
		$filter->db->where('`a`.`tipo_doc` IN (\'FC\',\'GI\',\'ND\')');
		$filter->db->orderby('a.cod_prv','a.numero');

		$filter->fechad = new dateonlyField('Fecha Desde','fechad');
		$filter->fechah = new dateonlyField('Fecha Hasta','fechah');
		$filter->fechad->clause  =$filter->fechah->clause='where';
		$filter->fechad->db_name =$filter->fechah->db_name='a.fecha';
		$filter->fechad->operator='>=';
		$filter->fechah->operator='<=';
		$filter->fechad->rule='chfecha';
		$filter->fechah->rule='chfecha';

		$filter->cod_prv = new inputField('Proveedor', 'cod_prv');
		$filter->cod_prv->db_name='a.cod_prv';
		$filter->cod_prv->size = 30;
		$filter->cod_prv->append($boton);
		$filter->cod_prv->rule='required';

		$filter->buttons('reset','search');
		$filter->build();

		$addtit='';
		if(!$filter->is_valid()){
			$mktim  = mktime(0, 0, 0, date('n'), date('j')-200);
			$addtit.= ' a partir de '.date('d/m/Y', $mktim);
			$filter->db->where('a.fecha >= ',date('Y-m-d', $mktim));
		}

		function descheck($numero,$cod_cli,$tipo_doc,$fecha,$abonoreal){
			$pk=array($numero,$cod_cli,$tipo_doc,$fecha,$abonoreal);
			$str=htmlspecialchars(serialize($pk));
			$data = array(
			  'name'    => 'pk',
			  'value'   => $str,
			  'checked' => FALSE);
			return form_checkbox($data);
		}

		function diff($a,$b){
			$dif=$a-$b;
			if($dif>0){
				$color='blue';
			}else{
				$color='red';
			}
			return '<b style="color:'.$color.'">'.nformat($a-$b).'</b>';
		}

		function abon($monto,$abono){
			if($abono>$monto){
				$color='orange';
			}else{
				$color='black';
			}
			return '<b style="color:'.$color.'">'.nformat($abono).'</b>';
		}

		function tlink($transas){
			$arr_tran=explode(',',$transas);
			$arr_tran=array_unique($arr_tran);
			$atts = array(
				'width'      => '800',
				'height'     => '600',
				'scrollbars' => 'yes',
				'status'     => 'yes',
				'resizable'  => 'yes',
				'screenx'    => '0',
				'screeny'    => '0'
			);

			$rt=array();
			foreach($arr_tran as $transac){
				$transac=trim($transac);
				if(!empty($transac))
					$rt[] = anchor_popup('contabilidad/casi/localizador/transac/procesar/'.$transac, $transac, $atts);
			}
			return implode(', ',$rt);
		}

		$atts = array(
			'width'      => '800',
			'height'     => '600',
			'scrollbars' => 'yes',
			'status'     => 'yes',
			'resizable'  => 'yes',
			'screenx'    => '0',
			'screeny'    => '0'
		);

		$uri1 = anchor_popup('supervisor/mantenimiento/itprinconsis/<str_replace>/|:slach:|<#cod_prv#></str_replace>/<#numero#>/<#tipo_doc#>','<#cod_prv#>',$atts);

		$grid = new DataGrid('Lista de Proveedores'.$addtit);
		$grid->use_function('descheck','diff','abon','tlink');
		$grid->per_page = 15;
		$grid->use_function('str_replace');

		$grid->column_orderby('Proveedor'      ,$uri1 ,'cod_prv');
		$grid->column_orderby('Nombre'         ,'nombre'  ,'nombre');
		$grid->column('Transac. (NO CRUC)'     ,'<tlink><#transac#>, <#transas#></tlink>');
		$grid->column_orderby('Fecha'          ,'<dbdate_to_human><#fecha#></dbdate_to_human>' ,'fecha');
		$grid->column_orderby('N&uacute;mero'  ,'<#tipo_doc#><#numero#>'    ,'numero');
		$grid->column_orderby('Monto'          ,'<nformat><#monto#></nformat>'        ,'monto'     ,"align='right'");
		$grid->column_orderby('Abono Real'     ,'<abon><#monto#>|<#abonoreal#></abon>','abonoreal' ,"align='right'");
		$grid->column_orderby('Abono Inconsis.','<nformat><#inconsist#></nformat>'    ,'inconsist' ,"align='right'");
		$grid->column('Diferencia'             ,'<diff><#abonoreal#>|<#inconsist#></diff>',"align='right'");
		$grid->column('Ajustar Saldo'          ,'<descheck><#numero#>|<#cod_prv#>|<#tipo_doc#>|<#fecha#>|<#abonoreal#></descheck>',"align=center");

		$grid->build();

		$script='';
		$url=site_url('supervisor/mantenimiento/ajustesaldoprv');
		$data['script']='<script type="text/javascript">
			$(document).ready(function() {
				$("form :checkbox").click(function () {
				$.ajax({
					  type: "POST",
					  url: "'.$url.'",
					  data: $(this).serialize(),
					  success: function(msg){
					    if(msg==0)
					      alert("No se puedo ajustar el saldo");
					  }
					});
				}).change();
			});
			</script>';

		/*echo $filter->output;
		echo form_open('').$grid->output.form_close().$script;*/

		$data['content']  = $filter->output;
		$data['content'] .= form_open('').$grid->output.form_close().$script;
		$data['title']    = "<h1>Proveedores con problemas de incosistencias</h1>";
		$data['head']     = script("jquery.js");
		$data['head']    .= script("plugins/jquery.checkboxes.pack.js").$this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function itprinconsis($proveed='',$numero='',$tipo_doc){
		$this->datasis->modulo_id('900',1);
		$this->rapyd->load('datagrid2');
		$this->rapyd->uri->keep_persistence();

		$atts = array(
			'width'      => '800',
			'height'     => '600',
			'scrollbars' => 'yes',
			'status'     => 'yes',
			'resizable'  => 'yes',
			'screenx'    => '0',
			'screeny'    => '0'
		);
		$url = anchor_popup('contabilidad/casi/localizador/transac/procesar/<#transac#>', '<#transac#>', $atts);

		$select=array('numppro','tipoppro','fecha','abono','tipo_doc','transac');
		$grid = new DataGrid2('Movimientos derecha');
		$grid->per_page = 15;
		$grid->db->select($select);
		$grid->db->from('itppro');
		$grid->db->where('cod_prv' ,$proveed );
		$grid->db->where('tipo_doc',$tipo_doc);
		$grid->db->where('numero'  ,$numero  );

		$grid->column('Tipo'    ,'tipoppro' );
		$grid->column('Numero'  ,'numppro'  );
		$grid->column('Transac.',$url );
		$grid->column('Fecha'   ,'<dbdate_to_human><#fecha#></dbdate_to_human>');
		$grid->column('Monto'   ,'<nformat><#abono#></nformat>',"align='right'");

		$grid->totalizar('abono');
		$grid->build();

		$select=array('numero AS numccli','tipo_doc AS tipoccli','fecha','abono','tipo_doc','cod_cli','transac');
		$grid2 = new DataGrid2('Movimientos izquierda');
		$grid2->per_page = 15;
		$grid2->db->select($select);
		$grid2->db->from('itccli');
		$grid2->db->where('cod_cli' ,$proveed );
		$grid2->db->where('tipoccli',$tipo_doc);
		$grid2->db->where('numccli' ,$numero  );

		$grid2->column('Tipo'    ,'tipoccli' );
		$grid2->column('Numero'  ,'numccli'  );
		$grid2->column('Transac.',$url );
		$grid2->column('Fecha'   ,'<dbdate_to_human><#fecha#></dbdate_to_human>');
		$grid2->column('Monto'   ,'<nformat><#abono#></nformat>',"align='right'");

		$grid2->totalizar('abono');
		$grid2->build();
		if($grid2->recordCount==0){
			$grid2->output='';
		}

		$select=array('b.numero','b.fecha','a.monto','b.transac','b.tipo');
		$grid3 = new DataGrid2('Cruces');
		$grid3->per_page = 15;
		$grid3->db->select($select);
		$grid3->db->from('itcruc AS a');
		$grid3->db->join('cruc   AS b','a.numero=b.numero');
		$grid3->db->like('CONCAT_WS(\'-\',b.proveed,b.cliente)',$proveed);
		$grid3->db->where('a.onumero',$tipo_doc.$numero);
		$grid3->db->where('b.tipo LIKE "%P%"');
		$grid3->column('Tipo'    ,'tipo' );
		$grid3->column('Numero'  ,'numero'  );
		$grid3->column('Transac.',$url  );
		$grid3->column('Fecha'   ,'<dbdate_to_human><#fecha#></dbdate_to_human>');
		$grid3->column('Monto'   ,'<nformat><#monto#></nformat>',"align='right'");
		$grid3->totalizar('monto');
		$grid3->build();
		if($grid3->recordCount==0){
			$grid3->output='';
		}

		$data['content'] = $grid->output.$grid2->output.$grid3->output;
		$data['title']   = "<h1>Detalle de los Abonos del proveedor:${proveed}</h1>";
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Chequeo de Consistencia por movimiento
	function clinconsis(){
		$this->rapyd->load('datafilter','datagrid');
		$this->rapyd->uri->keep_persistence();
		$this->datasis->modulo_id('900',1);

		$scli=array(
			'tabla'   =>'scli',
			'columnas'=>array(
			'cliente' =>'C&oacute;digo Cliente',
			'nombre'  =>'Nombre',
			'contacto'=>'Contacto'),
			'filtro'  =>array('cliente'=>'C&oacute;digo Cliente','nombre'=>'Nombre'),
			'retornar'=>array('cliente'=>'cod_cli'),
			'titulo'  =>'Buscar Cliente'
		);

		$boton=$this->datasis->modbus($scli);

		$filter = new DataFilter('');
		$select=array(
			'a.fecha',
			'a.tipo_doc',
			'a.cod_cli',
			'a.numero',
			'a.nombre',
			'a.monto',
			'(SUM(COALESCE(b.abono,0))+
			(SELECT COALESCE(SUM(d.monto),0) FROM `itcruc` AS d  JOIN cruc AS e ON d.numero=e.numero WHERE e.tipo LIKE "C%" AND e.proveed=a.cod_cli AND CONCAT(`a`.`tipo_doc`,`a`.`numero`)=`d`.`onumero`)+
			(SELECT COALESCE(SUM(d.monto),0) FROM `itcruc` AS d  JOIN cruc AS e ON d.numero=e.numero WHERE e.tipo LIKE "%C" AND e.cliente=a.cod_cli AND CONCAT(`a`.`tipo_doc`,`a`.`numero`)=`d`.`onumero`))
			AS abonoreal',
			'a.abonos AS inconsist','a.transac','GROUP_CONCAT(DISTINCT b.transac SEPARATOR ", ") transas');

		$filter->db->select($select);
		$filter->db->from('smov AS a');
		$filter->db->join('itccli AS b','a.cod_cli=b.cod_cli AND ((a.numero=b.numero AND a.tipo_doc=b.tipo_doc) OR (a.numero=b.numccli AND a.tipo_doc=b.tipoccli))','LEFT');
		//$filter->db->join('itccli AS b','a.cod_cli=b.cod_cli AND a.numero=b.numero AND a.tipo_doc=b.tipo_doc');
		$filter->db->groupby('a.cod_cli, a.tipo_doc,a.numero');
		$filter->db->having('abonoreal  <>','inconsist');
		$filter->db->orderby('a.cod_cli','a.numero');
		$filter->db->where('a.tipo_doc IN ("FC","GI","ND")');
		$filter->db->where('a.cod_cli IN (SELECT cod_cli FROM (
	SELECT cod_cli, 
	sum(monto*if(tipo_doc IN ("FC","ND","GI"),1,-1)) - 
	(sum((monto-abonos)*(tipo_doc IN ("FC","ND","GI")))-sum((monto-abonos)*(tipo_doc IN ("NC","AN")))) dife
	FROM smov
	GROUP BY cod_cli
	HAVING abs(dife) > 1) aa )');
		$filter->db->having('monto > abonoreal');


		$filter->fechad = new dateonlyField('Fecha Desde','fechad');
		$filter->fechah = new dateonlyField('Fecha Hasta','fechah');
		$filter->fechad->clause  =$filter->fechah->clause='where';
		$filter->fechad->db_name =$filter->fechah->db_name='a.fecha';
		$filter->fechad->operator='>=';
		$filter->fechah->operator='<=';
		$filter->fechad->rule='chfecha';
		$filter->fechah->rule='chfecha';

		$filter->cliente = new inputField('Cliente', 'cod_cli');
		$filter->cliente->db_name='a.cod_cli';
		$filter->cliente->size = 30;
		$filter->cliente->append($boton);
		$filter->cliente->rule='required';

		$filter->buttons('reset','search');
		$filter->build();

		$addtit='';
		if(!$filter->is_valid()){
			$mktim  = mktime(0, 0, 0, date('n'), date('j')-200);
			$addtit.= ' a partir de '.date('d/m/Y', $mktim);
			$filter->db->where('a.fecha >= ',date('Y-m-d', $mktim));
		}

		function descheck($numero,$cod_cli,$tipo_doc,$fecha,$abonoreal){
			$pk=array($numero,$cod_cli,$tipo_doc,$fecha,$abonoreal);
			$str=htmlspecialchars(serialize($pk));
			$data = array(
			  'name'    => 'pk',
			  'value'   => $str,
			  'checked' => FALSE);
			return form_checkbox($data);
		}

		function diff($a,$b){
			$dif=$a-$b;
			if($dif>0){
				$color='blue';
			}else{
				$color='red';
			}
			return '<b style="color:'.$color.'">'.nformat($a-$b).'</b>';
		}

		function abon($monto,$abono){
			if($abono>$monto){
				$color='orange';
			}else{
				$color='black';
			}
			return '<b style="color:'.$color.'">'.nformat($abono).'</b>';
		}

		function tlink($transas){
			$arr_tran=explode(',',$transas);
			$arr_tran=array_unique($arr_tran);
			$atts = array(
				'width'      => '800',
				'height'     => '600',
				'scrollbars' => 'yes',
				'status'     => 'yes',
				'resizable'  => 'yes',
				'screenx'    => '0',
				'screeny'    => '0'
			);

			$rt=array();
			foreach($arr_tran as $transac){
				$transac=trim($transac);
				if(!empty($transac)){
					$rt[] = anchor_popup('contabilidad/casi/localizador/transac/procesar/'.$transac, $transac, $atts);
				}
			}
			return implode(', ',$rt);
		}

		$atts = array(
			'width'      => '800',
			'height'     => '600',
			'scrollbars' => 'yes',
			'status'     => 'yes',
			'resizable'  => 'yes',
			'screenx'    => '0',
			'screeny'    => '0'
		);

		$uri1 = anchor_popup('supervisor/mantenimiento/itclinconsis/<str_replace>/|:slach:|<#cod_cli#></str_replace>/<#numero#>/<#tipo_doc#>','<#cod_cli#>', $atts);

		$grid = new DataGrid('Lista de Clientes'.$addtit);
		$grid->use_function('descheck','diff','abon','tlink');
		$grid->per_page = 15;
		$grid->use_function('str_replace');

		$grid->column_orderby('Cliente',        $uri1,      'cod_cli');
		$grid->column_orderby('Nombre',         'nombre',   'nombre');
		$grid->column('Transac. (SIN CRUC)',    '<tlink><#transac#>, <#transas#></tlink>');
		$grid->column_orderby('Fecha',          '<dbdate_to_human><#fecha#></dbdate_to_human>' ,'fecha');
		$grid->column_orderby('N&uacute;mero',  '<#tipo_doc#><#numero#>',              'numero');
		$grid->column_orderby('Monto',          '<nformat><#monto#></nformat>',        'monto'     ,"align='right'");
		$grid->column_orderby('Abono Real',     '<abon><#monto#>|<#abonoreal#></abon>','abonoreal' ,"align='right'");
		$grid->column_orderby('Abono Inconsis.','<nformat><#inconsist#></nformat>',    'inconsist' ,"align='right'");
		$grid->column('Diferencia',             '<diff><#abonoreal#>|<#inconsist#></diff>',"align='right'");
		$grid->column('Ajustar Saldo',          '<descheck><#numero#>|<#cod_cli#>|<#tipo_doc#>|<#fecha#>|<#abonoreal#></descheck>',"align=center");

		$grid->build();
		//echo $this->db->last_query();

		$script='';
		$url=site_url('supervisor/mantenimiento/ajustesaldo');
		$data['script']='<script type="text/javascript">
			$(document).ready(function() {
				$("form :checkbox").click(function () {
				$.ajax({
					  type: "POST",
					  url: "'.$url.'",
					  data: $(this).serialize(),
					  success: function(msg){
					    if(msg==0)
					      alert("No se puedo ajustar el saldo");
					  }
					});
				}).change();
			});
			</script>';

		$gout='';
		$cliente=$filter->cliente->newValue;
		if(!empty($cliente)){
			$dbcliente = $this->db->escape($cliente);
			$id_scli=$this->datasis->dameval("SELECT id FROM scli WHERE cliente=${dbcliente}");
			if(!empty($id_scli)){
				$gout.='Si ya solventada la inconsistencia todavia presenta problema con el cliente '.$cliente.' puede ser que necesite evaluar '.anchor('supervisor/mantenimiento/clinconsissobreapl/'.$id_scli,'efectos sobre-aplicados');
			}
			$tipodos = trim($this->datasis->dameval("SELECT GROUP_CONCAT(DISTINCT tipo_doc) FROM smov WHERE cod_cli=${dbcliente}"));
			$gout   .= "(${tipodos})";
		}

		$data['content']  = $filter->output;
		$data['content'] .= form_open('').$gout.$grid->output.form_close().$script;
		$data['title']    = heading('Clientes con problemas de incosistencias');
		$data['head']     = script('jquery.js');
		$data['head']    .= script('plugins/jquery.checkboxes.pack.js').$this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}


	//******************************************************************
	// Chequeo de Consistencia por cliente
	function consistot(){
		$this->rapyd->load('datafilter','datagrid');
		$this->rapyd->uri->keep_persistence();
		$this->datasis->modulo_id('900',1);

		$scli=array(
			'tabla'   =>'scli',
			'columnas'=>array(
			'cliente' =>'C&oacute;digo Cliente',
			'nombre'  =>'Nombre',
			'contacto'=>'Contacto'),
			'filtro'  =>array('cliente'=>'C&oacute;digo Cliente','nombre'=>'Nombre'),
			'retornar'=>array('cliente'=>'cod_cli'),
			'titulo'  =>'Buscar Cliente'
		);

		$boton=$this->datasis->modbus($scli);

		$filter = new DataFilter('');

		$select=array(
			'a.cod_cli', 'b.nombre',
			'sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN"))) anticipos',
			'sum(a.monto*if(a.tipo_doc IN ("FC","ND","GI"),1,-1)) saldo',
			'(sum((a.monto-a.abonos)*(a.tipo_doc IN ("FC","ND","GI")))-sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN")))) saldoc',
			'sum(a.monto*if(a.tipo_doc IN ("FC","ND","GI"),1,-1)) - 
			(sum((a.monto-a.abonos)*(a.tipo_doc IN ("FC","ND","GI")))-sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN")))) dife'
		);

		$filter->db->select($select);
		$filter->db->from('smov AS a');
		$filter->db->join('scli AS b','a.cod_cli=b.cliente');
		$filter->db->groupby('a.cod_cli');
		//$filter->db->orderby('a.cod_cli');
		//$filter->db->where('a.tipo_doc IN ("FC","GI","ND")');
		$filter->db->having('abs(dife) > 0.1');

		$filter->cliente = new inputField('Cliente', 'cod_cli');
		$filter->cliente->db_name='a.cod_cli';
		$filter->cliente->size = 30;
		$filter->cliente->append($boton);
		$filter->cliente->rule='required';

		$filter->buttons('reset','search');
		$filter->build();

		$addtit='';
		if(!$filter->is_valid()){
			$mktim  = mktime(0, 0, 0, date('n'), date('j')-200);
			$addtit.= ' a partir de '.date('d/m/Y', $mktim);
			//$filter->db->where('a.fecha >= ',date('Y-m-d', $mktim));
		}


		function ajusta($cod_cli){
			$pk=array($cod_cli);
			$str=htmlspecialchars(serialize($pk));
			$data = array(
			  'name'    => 'pk',
			  'value'   => $str,
			  'checked' => FALSE);
			return form_checkbox($data);
		}
/*
		function diff($a,$b){
			$dif=$a-$b;
			if($dif>0){
				$color='blue';
			}else{
				$color='red';
			}
			return '<b style="color:'.$color.'">'.nformat($a-$b).'</b>';
		}

		function abon($monto,$abono){
			if($abono>$monto){
				$color='orange';
			}else{
				$color='black';
			}
			return '<b style="color:'.$color.'">'.nformat($abono).'</b>';
		}

		function tlink($transas){
			$arr_tran=explode(',',$transas);
			$arr_tran=array_unique($arr_tran);
			$atts = array(
				'width'      => '800',
				'height'     => '600',
				'scrollbars' => 'yes',
				'status'     => 'yes',
				'resizable'  => 'yes',
				'screenx'    => '0',
				'screeny'    => '0'
			);

			$rt=array();
			foreach($arr_tran as $transac){
				$transac=trim($transac);
				if(!empty($transac)){
					$rt[] = anchor_popup('contabilidad/casi/localizador/transac/procesar/'.$transac, $transac, $atts);
				}
			}
			return implode(', ',$rt);
		}
*/
		$atts = array(
			'width'      => '800',
			'height'     => '600',
			'scrollbars' => 'yes',
			'status'     => 'yes',
			'resizable'  => 'yes',
			'screenx'    => '0',
			'screeny'    => '0'
		);

		$uri1 = anchor_popup('supervisor/mantenimiento/itclinconsis/<str_replace>/|:slach:|<#cod_cli#></str_replace>/<#numero#>/<#tipo_doc#>','<#cod_cli#>', $atts);

		$grid = new DataGrid('Lista de Clientes'.$addtit);
		$grid->use_function('ajusta'); //,'diff','abon','tlink');
		$grid->per_page = 15;
		//$grid->use_function('str_replace');

		$grid->column_orderby('Cliente',     'cod_cli',  'cod_cli');
		$grid->column_orderby('Nombre',      'nombre',   'nombre');
		$grid->column_orderby('Anticipos',   '<nformat><#anticipos#></nformat>',  'anticipos',"align='right'");
		$grid->column_orderby('Saldo',       '<nformat><#saldo#></nformat>',      'abonoreal' ,"align='right'");
		$grid->column_orderby('Saldo Doc.',  '<nformat><#saldoc#></nformat>',     'inconsist' ,"align='right'");
		$grid->column('Diferencia',          '<nformat><#dife#></nformat>',                   "align='right'");
		$grid->column('Ajustar Saldo',       '<ajusta><#cod_cli#></ajusta>',"align=center");

		//$grid->column('Ajustar Saldo',          '<descheck><#numero#>|<#cod_cli#>|<#tipo_doc#>|<#fecha#>|<#abonoreal#></descheck>',"align=center");
		//$grid->column_orderby('Fecha',          '<dbdate_to_human><#fecha#></dbdate_to_human>' ,'fecha');
		//$grid->column_orderby('N&uacute;mero',  '<#cod_cli#>',              'numero');


		$grid->build();
		//echo $this->db->last_query();

		$script='';
		$url=site_url('supervisor/mantenimiento/ajustetot');
		$data['script']='<script type="text/javascript">
			$(document).ready(function() {
				$("form :checkbox").click(function () {
				$.ajax({
					  type: "POST",
					  url: "'.$url.'",
					  data: $(this).serialize(),
					  success: function(msg){
					    if(msg==0)
					      alert("No se puedo ajustar el saldo");
					  }
					});
				}).change();
			});
			</script>';

		$gout='';
		$cliente=$filter->cliente->newValue;
		if(!empty($cliente)){
			$dbcliente = $this->db->escape($cliente);
			$id_scli=$this->datasis->dameval("SELECT id FROM scli WHERE cliente=${dbcliente}");
			if(!empty($id_scli)){
				$gout.='Si ya solventada la inconsistencia todavia presenta problema con el cliente '.$cliente.' puede ser que necesite evaluar '.anchor('supervisor/mantenimiento/clinconsissobreapl/'.$id_scli,'efectos sobre-aplicados');
			}
			$tipodos = trim($this->datasis->dameval("SELECT GROUP_CONCAT(DISTINCT tipo_doc) FROM smov WHERE cod_cli=${dbcliente}"));
			$gout   .= "(${tipodos})";
		}

		$data['content']  = $filter->output;
		$data['content'] .= form_open('').$gout.$grid->output.form_close().$script;
		$data['title']    = heading('Clientes con problemas de incosistencias');
		$data['head']     = script('jquery.js');
		$data['head']    .= script('plugins/jquery.checkboxes.pack.js').$this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}


	//******************************************************************
	//
	function clinconsismasivo(){
		$this->datasis->modulo_id('900',1);
		$mSQL="SELECT a.fecha, a.tipo_doc, a.cod_cli, a.numero,
			(SUM(b.abono)+
			(SELECT COALESCE(SUM(d.monto),0) FROM `itcruc` AS d  JOIN cruc AS e ON d.numero=e.numero WHERE e.tipo LIKE \"C%\" AND e.proveed=a.cod_cli AND CONCAT(`a`.`tipo_doc`,`a`.`numero`)=`d`.`onumero`)+
			(SELECT COALESCE(SUM(d.monto),0) FROM `itcruc` AS d  JOIN cruc AS e ON d.numero=e.numero WHERE e.tipo LIKE \"%C\" AND e.cliente=a.cod_cli AND CONCAT(`a`.`tipo_doc`,`a`.`numero`)=`d`.`onumero`)) AS abonoreal,
			a.abonos AS inconsist
			FROM (smov AS a)
			JOIN `itccli` AS b ON `a`.`cod_cli`=`b`.`cod_cli` AND a.numero=b.numero AND a.tipo_doc=b.tipo_doc
			WHERE b.tipo_doc='FC'
			GROUP BY `a`.`cod_cli`, `a`.`tipo_doc`, `a`.`numero` HAVING `abonoreal` <> inconsist LIMIT 300";

		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				if(!$this->_sclisaldo($row->numero,$row->cod_cli,$row->tipo_doc,$row->fecha,$row->abonoreal)){
					echo "No se pudo cambiar ".$row->numero.' '.$row->cod_cli;
				}
			}
		}
	}

	//******************************************************************
	// Detecta los efectos sobreaplicados en clientes
	function clinconsissobreapl($id_scli){
		$this->rapyd->load('datagrid');

		$this->rapyd->uri->keep_persistence();
		$persistence = $this->rapyd->session->get_persistence('supervisor/mantenimiento/clinconsis', $this->rapyd->uri->gfid);
		$back  = (isset($persistence['back_uri'])) ?$persistence['back_uri'] : 'supervisor/mantenimiento/clinconsis';

		$dbid_scli = intval($id_scli);
		$cod_cli   = $this->datasis->dameval("SELECT TRIM(cliente) AS val FROM scli WHERE id=${dbid_scli}");
		if(empty($cod_cli )){ show_error('Error en los parametros'); /*redirect($back);*/ }
		$dbcod_cli=$this->db->escape($cod_cli);

		$mSQL = "SELECT
			aa.tipo_doc,aa.transac,aa.numero,aa.monto,bb.monto AS aplicado
			FROM smov AS aa
			JOIN
				(SELECT
					a.tipoccli,a.numccli,SUM(a.abono) AS monto
				FROM itccli AS a
				WHERE a.cod_cli=${dbcod_cli} AND a.tipoccli IN ('NC','AB','ND')
				GROUP BY a.tipoccli,a.numccli ) AS bb
			ON aa.tipo_doc=bb.tipoccli AND aa.numero=bb.numccli
			WHERE bb.monto>aa.monto";
		$query = $this->db->query($mSQL);

		$data=array();
		foreach ($query->result() as $row){
			$data[]=array(
				'tipo_doc'=> $row->tipo_doc,
				'transac' => $row->transac ,
				'numero'  => $row->numero  ,
				'monto'   => $row->monto   ,
				'aplicado'=> $row->aplicado
			);
		}

		$grid = new DataGrid('Lista',$data);
		$grid->per_page = 1000;
		//$grid->use_function('str_replace');

		$grid->column('Tipo Doc' ,'tipo_doc');
		$grid->column('Numero'   ,'numero'  );
		$grid->column('Monto'    ,'<nformat><#monto#></nformat>'   ,'align=\'right\'');
		$grid->column('Aplicado' ,'<nformat><#aplicado#></nformat>','align=\'right\'');

		$action = 'javascript:window.location=\''.site_url($back).'\'';
		$grid->button('btn_reg', 'Regresar', $action , 'TR');
		$grid->build();

		$data['content']  = $grid->output;
		$data['title']    = heading('Efectos sobre-aplicados al cliente '.$cod_cli);
		$data['head']     = script('jquery.js');
		$data['head']    .= script('plugins/jquery.checkboxes.pack.js').$this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	//Ajusta el saldo princonsis
	function ajustesaldoprv(){
		$this->datasis->modulo_id('900',1);
		$pk  = unserialize(htmlspecialchars_decode($this->input->post('pk')));
		if(count($pk)!=5){
			echo 0;
		}else{
			if($this->_sprvsaldo($pk[0],$pk[1],$pk[2],$pk[3],$pk[4]))
			echo 1;
			else
			echo 0;
		}
	}
	
	//******************************************************************
	//
	function _sprvsaldo($numero,$cod_prv,$tipo_doc,$fecha,$abono){
		$data = array('abonos' => $abono);

		$where  =' numero='.$this->db->escape($numero);
		$where .=' AND cod_prv ='.$this->db->escape($cod_prv);
		$where .=' AND tipo_doc='.$this->db->escape($tipo_doc);
		$where .=' AND fecha   ='.$this->db->escape($fecha);

		$mSQL = $this->db->update_string('sprm', $data, $where);

		return $this->db->simple_query($mSQL);
	}
	//Fin del ajuste de saldo princonsis

	//******************************************************************
	//Ajusta el saldo clinconsis
	function ajustesaldo(){
		$this->datasis->modulo_id('900',1);
		$pk  = unserialize(htmlspecialchars_decode($this->input->post('pk')));
		if(count($pk)!=5){
			echo 0;
		}else{
			if($this->_sclisaldo($pk[0],$pk[1],$pk[2],$pk[3],$pk[4]))
				echo 1;
			else
				echo 0;
		}
	}

	//******************************************************************
	//Ajusta el saldo consistot
	function ajustetot(){
		$this->datasis->modulo_id('900',1);
		$pk  = unserialize(htmlspecialchars_decode($this->input->post('pk')));
		if(count($pk) == 1 ){
			$dbcliente = $this->db->escape($pk[0]);
			$this->db->query('UPDATE smov SET abonos=monto WHERE abonos>monto AND cod_cli='.$dbcliente);
			
			$mSQL = '
			SELECT a.cod_cli, b.nombre, 
				sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN"))) anticipo, 
				sum(a.monto*if(a.tipo_doc IN ("FC","ND","GI"),1,-1)) saldo, 
				(sum((a.monto-a.abonos)*(a.tipo_doc IN ("FC","ND","GI")))-sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN")))) saldoc, 
				sum(a.monto*if(a.tipo_doc IN ("FC","ND","GI"),1,-1)) - (sum((a.monto-a.abonos)*(a.tipo_doc IN ("FC","ND","GI")))-sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN")))) dife 
			FROM smov AS a 
			JOIN scli AS b ON a.cod_cli=b.cliente 
			WHERE a.cod_cli = '.$dbcliente.' 
			GROUP BY a.cod_cli  ';
			$val = $this->datasis->damereg($mSQL);
			if ( $val['dife'] < 0 ){
				$monto  = -$val['dife'];
				$montot = $monto;
				$mSQL  = 'SELECT * FROM smov WHERE tipo_doc IN ("FC","ND","GI") AND monto>abonos AND cod_cli='.$dbcliente;
				$factu =  $this->datasis->dameareg($mSQL);
				if (!empty($factu)){
					foreach ( $factu as $row ){
						$saldo = $row['monto'] - $row['abonos'];
						if ( $saldo >= $montot ){
							$this->db->query('UPDATE smov SET abonos=abonos+'.$montot.' WHERE id='.$row['id']);
							$montot= 0;
						} else {
							$this->db->query('UPDATE smov SET abonos=monto WHERE id='.$row['id']);
							$montot -= $saldo;
						}
						if ($montot <= 0) break;
					}
				} else {  // No encontro una FC o ND busca una AN
					if ( $val['saldoc'] <> 0 ){
						$mSQL  = 'SELECT * FROM smov WHERE tipo_doc IN ("AN","NC") AND monto>abonos AND cod_cli='.$dbcliente;
						$factu =  $this->datasis->dameareg($mSQL);
						foreach ( $factu as $row ){
							$saldo = $row['monto'];
							if ( $saldo >= $montot ){
								$this->db->query('UPDATE smov SET abonos=abonos-'.$montot.' WHERE id='.$row['id']);
								$montot= 0;
							} else {
								$this->db->query('UPDATE smov SET abonos=monto WHERE id='.$row['id']);
								$montot -= $saldo;
							}
							if ($montot <= 0) break;
						}
					} else {
						$mSQL  = 'SELECT * FROM smov WHERE tipo_doc IN ("AN","NC") AND cod_cli='.$dbcliente.' ORDER BY tipo_doc, numero DESC LIMIT 5';;
						$factu =  $this->datasis->dameareg($mSQL);
						foreach ( $factu as $row ){
							$saldo = $row['monto'];
							if ( $saldo >= $montot ){
								$this->db->query('UPDATE smov SET abonos=abonos-'.$montot.' WHERE id='.$row['id']);
								$montot= 0;
							} else {
								$this->db->query('UPDATE smov SET abonos=0 WHERE id='.$row['id']);
								$montot -= $saldo;
							}
							if ($montot <= 0) break;
						}
					}
				}
			} else {
				$monto  = $val['dife'];
				$montot = $monto;
				if ( $val['saldoc'] == 0 ){
					$mSQL  = 'SELECT * FROM smov WHERE tipo_doc IN ("FC") AND cod_cli='.$dbcliente.' ORDER BY numero DESC LIMIT 5';
					$factu =  $this->datasis->dameareg($mSQL);
					foreach ( $factu as $row ){
						$saldo = $row['monto'];
						if ( $saldo >= $montot ){
							$this->db->query('UPDATE smov SET abonos=abonos-'.$montot.' WHERE id='.$row['id']);
							$montot= 0;
						} else {
							$this->db->query('UPDATE smov SET abonos=0 WHERE id='.$row['id']);
							$montot -= $saldo;
						}
						if ($montot <= 0) break;
					}
				} else {
					$mSQL  = 'SELECT * FROM smov WHERE tipo_doc IN ("FC","ND","GI") AND monto>abonos AND cod_cli='.$dbcliente;
					$factu =  $this->datasis->dameareg($mSQL);
					if(!empty($factu)){
						foreach ( $factu as $row ){
							$saldo = $row['monto'] - $row['abonos'];
							if ( $saldo >= $montot ){
								$this->db->query('UPDATE smov SET abonos=abonos-'.$montot.' WHERE id='.$row['id']);
								$montot= 0;
							} else {
								$this->db->query('UPDATE smov SET abonos=monto WHERE id='.$row['id']);
								$montot -= $saldo;
							}
							if ($montot <= 0) break;
						}
					} else {
						$mSQL  = 'SELECT * FROM smov WHERE tipo_doc IN ("AN","NC") AND cod_cli='.$dbcliente.' ORDER BY tipo_doc, numero DESC LIMIT 5';;
						$factu =  $this->datasis->dameareg($mSQL);
						foreach ( $factu as $row ){
							$saldo = $row['monto'];
							if ( $saldo >= $montot ){
								$this->db->query('UPDATE smov SET abonos=abonos+'.$montot.' WHERE id='.$row['id']);
								$montot= 0;
							} else {
								$this->db->query('UPDATE smov SET abonos=0 WHERE id='.$row['id']);
								$montot -= $saldo;
							}
							if ($montot <= 0) break;
						}
					}
				}
			}
			echo 1;
		}else{
			if($this->_sclisaldo($pk[0],$pk[1],$pk[2],$pk[3],$pk[4]))
				echo 1;
			else
				echo 0;
		}
	}


	//******************************************************************
	// Chequeo de Consistencia por cliente
	function consiscciud(){
		$this->rapyd->load('datafilter','datagrid');
		$this->rapyd->uri->keep_persistence();
		$this->datasis->modulo_id('900',1);

		$scli=array(
			'tabla'   =>'scli',
			'columnas'=>array(
			'cliente' =>'C&oacute;digo Cliente',
			'nombre'  =>'Nombre',
			'contacto'=>'Contacto'),
			'filtro'  =>array('cliente'=>'C&oacute;digo Cliente','nombre'=>'Nombre'),
			'retornar'=>array('cliente'=>'cod_cli'),
			'titulo'  =>'Buscar Cliente'
		);

		$boton=$this->datasis->modbus($scli);

		$filter = new DataFilter('');

		$select=array(
			'a.localiza','a.cod_cli', 'a.nombre',
			'sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN"))) anticipos',
			'sum(a.monto*if(a.tipo_doc IN ("FC","ND","GI"),1,-1)) saldo',
			'(sum((a.monto-a.abonos)*(a.tipo_doc IN ("FC","ND","GI")))-sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN")))) saldoc',
			'sum(a.monto*if(a.tipo_doc IN ("FC","ND","GI"),1,-1)) - 
			(sum((a.monto-a.abonos)*(a.tipo_doc IN ("FC","ND","GI")))-sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN")))) dife'
		);

		$filter->db->select($select);
		$filter->db->from('smov AS a');
		$filter->db->join('scli AS b','a.cod_cli=b.cliente');
		$filter->db->groupby('a.localiza');
		//$filter->db->orderby('a.cod_cli');
		$filter->db->where('a.cod_cli','CCIUD');
		$filter->db->having('abs(dife) > 0.1');

		$filter->cliente = new inputField('Cliente', 'cod_cli');
		$filter->cliente->db_name='a.cod_cli';
		$filter->cliente->size = 30;
		$filter->cliente->append($boton);
		$filter->cliente->rule='required';

		$filter->buttons('reset','search');
		$filter->build();

		$addtit='';
		if(!$filter->is_valid()){
			$mktim  = mktime(0, 0, 0, date('n'), date('j')-200);
			$addtit.= ' a partir de '.date('d/m/Y', $mktim);
			//$filter->db->where('a.fecha >= ',date('Y-m-d', $mktim));
		}


		function ajusta($cod_cli){
			$pk=array($cod_cli);
			$str=htmlspecialchars(serialize($pk));
			$data = array(
			  'name'    => 'pk',
			  'value'   => $str,
			  'checked' => FALSE);
			return form_checkbox($data);
		}

		$atts = array(
			'width'      => '800',
			'height'     => '600',
			'scrollbars' => 'yes',
			'status'     => 'yes',
			'resizable'  => 'yes',
			'screenx'    => '0',
			'screeny'    => '0'
		);

		$uri1 = anchor_popup('supervisor/mantenimiento/itclinconsis/<str_replace>/|:slach:|<#cod_cli#></str_replace>/<#numero#>/<#tipo_doc#>','<#cod_cli#>', $atts);

		$grid = new DataGrid('Lista de Clientes'.$addtit);
		$grid->use_function('ajusta'); //,'diff','abon','tlink');
		$grid->per_page = 15;
		//$grid->use_function('str_replace');

		$grid->column_orderby('Localizador',     'localiza',  'localiza');
		$grid->column_orderby('Nombre',      'nombre',   'nombre');
		$grid->column_orderby('Anticipos',   '<nformat><#anticipos#></nformat>',  'anticipos',"align='right'");
		$grid->column_orderby('Saldo',       '<nformat><#saldo#></nformat>',      'abonoreal' ,"align='right'");
		$grid->column_orderby('Saldo Doc.',  '<nformat><#saldoc#></nformat>',     'inconsist' ,"align='right'");
		$grid->column('Diferencia',          '<nformat><#dife#></nformat>',                   "align='right'");
		$grid->column('Ajustar Saldo',       '<ajusta><#localiza#></ajusta>',"align=center");

		//$grid->column('Ajustar Saldo',          '<descheck><#numero#>|<#cod_cli#>|<#tipo_doc#>|<#fecha#>|<#abonoreal#></descheck>',"align=center");
		//$grid->column_orderby('Fecha',          '<dbdate_to_human><#fecha#></dbdate_to_human>' ,'fecha');
		//$grid->column_orderby('N&uacute;mero',  '<#cod_cli#>',              'numero');


		$grid->build();
		//echo $this->db->last_query();

		$script='';
		$url=site_url('supervisor/mantenimiento/ajustecciud');
		$data['script']='<script type="text/javascript">
			$(document).ready(function() {
				$("form :checkbox").click(function () {
				$.ajax({
					  type: "POST",
					  url: "'.$url.'",
					  data: $(this).serialize(),
					  success: function(msg){
					    if(msg==0)
					      alert("No se puedo ajustar el saldo");
					  }
					});
				}).change();
			});
			</script>';

		$gout='';
		$cliente=$filter->cliente->newValue;
		if(!empty($cliente)){
			$dbcliente = $this->db->escape($cliente);
			$id_scli=$this->datasis->dameval("SELECT id FROM scli WHERE cliente=${dbcliente}");
			if(!empty($id_scli)){
				$gout.='Si ya solventada la inconsistencia todavia presenta problema con el cliente '.$cliente.' puede ser que necesite evaluar '.anchor('supervisor/mantenimiento/clinconsissobreapl/'.$id_scli,'efectos sobre-aplicados');
			}
			$tipodos = trim($this->datasis->dameval("SELECT GROUP_CONCAT(DISTINCT tipo_doc) FROM smov WHERE cod_cli=${dbcliente}"));
			$gout   .= "(${tipodos})";
		}

		$data['content']  = $filter->output;
		$data['content'] .= form_open('').$gout.$grid->output.form_close().$script;
		$data['title']    = heading('Clientes con problemas de incosistencias');
		$data['head']     = script('jquery.js');
		$data['head']    .= script('plugins/jquery.checkboxes.pack.js').$this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Chequeo de Consistencia por cliente
	function consiscciudmas(){
		$this->rapyd->load('datafilter','datagrid');
		$this->rapyd->uri->keep_persistence();
		$this->datasis->modulo_id('900',1);


		$mSQL= '
		SELECT 
			a.localiza,a.cod_cli, a.nombre,
			sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN"))) anticipos,
			sum(a.monto*if(a.tipo_doc IN ("FC","ND","GI"),1,-1)) saldo,
			(sum((a.monto-a.abonos)*(a.tipo_doc IN ("FC","ND","GI")))-sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN")))) saldoc,
			sum(a.monto*if(a.tipo_doc IN ("FC","ND","GI"),1,-1)) - 
			(sum((a.monto-a.abonos)*(a.tipo_doc IN ("FC","ND","GI")))-sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN")))) dife
		FROM smov AS a
		JOIN scli AS b ON a.cod_cli=b.cliente
		WHERE a.cod_cli="CCIUD" AND localiza>0
		GROUP BY a.localiza
		HAVING abs(dife) > 0.1';

		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$this->_ajustecciud(array($row->localiza));
			}
		}
	}



	//******************************************************************
	//Ajusta el saldo de cuenta ciudad
	function ajustecciud(){
		$this->datasis->modulo_id('900',1);
		$pk  = unserialize(htmlspecialchars_decode($this->input->post('pk')));
		$this->_ajustecciud($pk);
	}

	//******************************************************************
	//Ajusta el saldo de cuenta ciudad
	function _ajustecciud($pk){
		if(count($pk) == 1 ){
			$dblocaliza = $this->db->escape($pk[0]);
			$this->db->query('UPDATE smov SET abonos=monto WHERE abonos>monto AND localiza='.$dblocaliza);
			
			$mSQL = '
			SELECT a.cod_cli, a.nombre, 
				sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN"))) anticipo, 
				sum(a.monto*if(a.tipo_doc IN ("FC","ND","GI"),1,-1)) saldo, 
				(sum((a.monto-a.abonos)*(a.tipo_doc IN ("FC","ND","GI")))-sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN")))) saldoc, 
				sum(a.monto*if(a.tipo_doc IN ("FC","ND","GI"),1,-1)) - (sum((a.monto-a.abonos)*(a.tipo_doc IN ("FC","ND","GI")))-sum((a.monto-a.abonos)*(a.tipo_doc IN ("NC","AN")))) dife 
			FROM smov AS a 
			JOIN scli AS b ON a.cod_cli=b.cliente 
			WHERE a.cod_cli = "CCIUD" AND a.localiza='.$dblocaliza.' 
			GROUP BY a.localiza  ';
			$val = $this->datasis->damereg($mSQL);
			if ( $val['dife'] < 0 ){
				$monto  = -$val['dife'];
				$montot = $monto;
				$mSQL  = 'SELECT * FROM smov WHERE tipo_doc IN ("FC","ND","GI") AND monto>abonos AND cod_cli="CCIUD" AND localiza='.$dblocaliza;
				$factu =  $this->datasis->dameareg($mSQL);
				if (!empty($factu)){
					foreach ( $factu as $row ){
						$saldo = $row['monto'] - $row['abonos'];
						if ( $saldo >= $montot ){
							$this->db->query('UPDATE smov SET abonos=abonos+'.$montot.' WHERE id='.$row['id']);
							$montot= 0;
						} else {
							$this->db->query('UPDATE smov SET abonos=monto WHERE id='.$row['id']);
							$montot -= $saldo;
						}
						if ($montot <= 0) break;
					}
				} else {  // No encontro una FC o ND busca una AN
					if ( $val['saldoc'] <> 0 ){
						$mSQL  = 'SELECT * FROM smov WHERE tipo_doc IN ("AN","NC") AND monto>abonos AND cod_cli="CCIUD" AND localiza='.$dblocaliza;
						$factu =  $this->datasis->dameareg($mSQL);
						foreach ( $factu as $row ){
							$saldo = $row['monto'];
							if ( $saldo >= $montot ){
								$this->db->query('UPDATE smov SET abonos=abonos-'.$montot.' WHERE id='.$row['id']);
								$montot= 0;
							} else {
								$this->db->query('UPDATE smov SET abonos=monto WHERE id='.$row['id']);
								$montot -= $saldo;
							}
							if ($montot <= 0) break;
						}
					} else {
						$mSQL  = 'SELECT * FROM smov WHERE tipo_doc IN ("AN","NC") AND cod_cli="CCIUD" AND localiza='.$dblocaliza.'  ORDER BY tipo_doc, numero DESC LIMIT 5';;
						$factu =  $this->datasis->dameareg($mSQL);
						foreach ( $factu as $row ){
							$saldo = $row['monto'];
							if ( $saldo >= $montot ){
								$this->db->query('UPDATE smov SET abonos=abonos-'.$montot.' WHERE id='.$row['id']);
								$montot= 0;
							} else {
								$this->db->query('UPDATE smov SET abonos=0 WHERE id='.$row['id']);
								$montot -= $saldo;
							}
							if ($montot <= 0) break;
						}
					}
				}
			} else {
				$monto  = $val['dife'];
				$montot = $monto;
				if ( $val['saldoc'] == 0 ){
					$mSQL  = 'SELECT * FROM smov WHERE tipo_doc IN ("FC") AND cod_cli="CCIUD" AND localiza='.$dblocaliza.'  ORDER BY numero DESC LIMIT 5';
					$factu =  $this->datasis->dameareg($mSQL);
					foreach ( $factu as $row ){
						$saldo = $row['monto'];
						if ( $saldo >= $montot ){
							$this->db->query('UPDATE smov SET abonos=abonos-'.$montot.' WHERE id='.$row['id']);
							$montot= 0;
						} else {
							$this->db->query('UPDATE smov SET abonos=0 WHERE id='.$row['id']);
							$montot -= $saldo;
						}
						if ($montot <= 0) break;
					}
				} else {
					$mSQL  = 'SELECT * FROM smov WHERE tipo_doc IN ("FC","ND","GI") AND monto>abonos AND cod_cli="CCIUD" AND localiza='.$dblocaliza;
					$factu =  $this->datasis->dameareg($mSQL);
					if(!empty($factu)){
						foreach ( $factu as $row ){
							$saldo = $row['monto'] - $row['abonos'];
							if ( $saldo >= $montot ){
								$this->db->query('UPDATE smov SET abonos=abonos-'.$montot.' WHERE id='.$row['id']);
								$montot= 0;
							} else {
								$this->db->query('UPDATE smov SET abonos=monto WHERE id='.$row['id']);
								$montot -= $saldo;
							}
							if ($montot <= 0) break;
						}
					} else {
						$mSQL  = 'SELECT * FROM smov WHERE tipo_doc IN ("AN","NC") AND cod_cli="CCIUD" AND localiza='.$dblocaliza.' ORDER BY tipo_doc, numero DESC LIMIT 5';;
						$factu =  $this->datasis->dameareg($mSQL);
						foreach ( $factu as $row ){
							$saldo = $row['monto'];
							if ( $saldo >= $montot ){
								$this->db->query('UPDATE smov SET abonos=abonos+'.$montot.' WHERE id='.$row['id']);
								$montot= 0;
							} else {
								$this->db->query('UPDATE smov SET abonos=0 WHERE id='.$row['id']);
								$montot -= $saldo;
							}
							if ($montot <= 0) break;
						}
					}
				}
			}
			echo 1;
		}else{
			//if($this->_sclisaldo($pk[0],$pk[1],$pk[2],$pk[3],$pk[4]))
			//	echo 1;
			//else
				echo 0;
		}
	}

	//******************************************************************
	// Coloca el saldo de itccli si es menor a monto
	function _sclisaldo($numero,$cod_cli,$tipo_doc,$fecha,$abono){
		$where  =' numero='.$this->db->escape($numero);
		$where .=' AND cod_cli ='.$this->db->escape($cod_cli);
		$where .=' AND tipo_doc='.$this->db->escape($tipo_doc);
		$where .=' AND fecha   ='.$this->db->escape($fecha);

		$monto = $this->datasis->dameval('SELECT monto FROM smov WHERE '.$where);
		if ($abono > $monto){ 
			$abono = $monto;
			// Arreglar itccli
		}
		$data = array('abonos' => $abono);
		$mSQL = $this->db->update_string('smov', $data, $where);
		return $this->db->simple_query($mSQL);
	}
	//Fin del ajuste de saldo clinconsis


	//******************************************************************
	// Arregla consistencia por movimiento
	function itclinconsis($cliente='',$numero='',$tipo_doc=''){
		$this->datasis->modulo_id('900',1);
		$this->rapyd->load('datagrid2');
		$this->rapyd->uri->keep_persistence();

		$atts = array(
			'width'      => '800',
			'height'     => '600',
			'scrollbars' => 'yes',
			'status'     => 'yes',
			'resizable'  => 'yes',
			'screenx'    => '0',
			'screeny'    => '0'
		);
		$url = anchor_popup('contabilidad/casi/localizador/transac/procesar/<#transac#>', '<#transac#>', $atts);

		$select=array('numccli','tipoccli','fecha','abono','tipo_doc','cod_cli','transac');
		$grid = new DataGrid2('Movimientos derecha');
		$grid->per_page = 15;
		$grid->db->select($select);
		$grid->db->from('itccli');
		$grid->db->where('cod_cli' ,$cliente );
		$grid->db->where('tipo_doc',$tipo_doc);
		$grid->db->where('numero'  ,$numero  );

		$grid->column('Tipo'    ,'tipoccli' );
		$grid->column('Numero'  ,'numccli'  );
		$grid->column('Transac.',$url );
		$grid->column('Fecha'   ,'<dbdate_to_human><#fecha#></dbdate_to_human>');
		$grid->column('Monto'   ,'<nformat><#abono#></nformat>',"align='right'");

		$grid->totalizar('abono');
		$grid->build();

		$select=array('numero AS numccli','tipo_doc AS tipoccli','fecha','abono','tipo_doc','cod_cli','transac');
		$grid2 = new DataGrid2('Movimientos izquierda');
		$grid2->per_page = 15;
		$grid2->db->select($select);
		$grid2->db->from('itccli');
		$grid2->db->where('cod_cli' ,$cliente );
		$grid2->db->where('tipoccli',$tipo_doc);
		$grid2->db->where('numccli' ,$numero  );

		$grid2->column('Tipo'    ,'tipoccli' );
		$grid2->column('Numero'  ,'numccli'  );
		$grid2->column('Transac.',$url );
		$grid2->column('Fecha'   ,'<dbdate_to_human><#fecha#></dbdate_to_human>');
		$grid2->column('Monto'   ,'<nformat><#abono#></nformat>',"align='right'");

		$grid2->totalizar('abono');
		$grid2->build();
		if($grid2->recordCount==0){
			$grid2->output='';
		}

		$select=array('b.numero','b.fecha','a.monto','b.transac','b.tipo');
		$grid3 = new DataGrid2('Cruces');
		$grid3->per_page = 15;
		$grid3->db->select($select);
		$grid3->db->from('itcruc AS a');
		$grid3->db->join('cruc   AS b','a.numero=b.numero');
		$grid3->db->like('CONCAT_WS(\'-\',b.proveed,b.cliente)',$cliente);
		$grid3->db->where('a.onumero',$tipo_doc.$numero);
		$grid3->db->where('b.tipo LIKE "%C%"');
		$grid3->column('Tipo'    ,'tipo' );
		$grid3->column('Numero'  ,'numero'  );
		$grid3->column('Transac.',$url  );
		$grid3->column('Fecha'   ,'<dbdate_to_human><#fecha#></dbdate_to_human>');
		$grid3->column('Monto'   ,'<nformat><#monto#></nformat>',"align='right'");
		$grid3->totalizar('monto');
		$grid3->build();
		if($grid3->recordCount==0){
			$grid3->output='';
		}

		$data['content'] = $grid->output.$grid2->output.$grid3->output;
		$data['title']   = "<h1>Detalle de los Abonos del cliente:${cliente}</h1>";
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Diferencias
	function sfacdif(){
		$this->datasis->modulo_id('900',1);
		$this->rapyd->load('dataform','datagrid2');
		$this->rapyd->uri->keep_persistence();

		$edit = new DataForm('supervisor/mantenimiento/sfacdif/process');

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule       = 'chfecha';
		$edit->fecha->dbformat   = 'Ymd';
		$edit->fecha->size       = 10;
		$edit->fecha->insertValue= date('Y-m-d');
		$edit->fecha->maxlength  = 8;

		$edit->submit('btnsubmit','Procesar');
		$edit->build_form();

		$tabla='';
		if($edit->on_success()){
			$dbfecha = $this->db->escape($edit->fecha->newValue);
			$mSQL="CALL `sp_sfacdif`($dbfecha)";
			$query = $this->db->query($mSQL);
			$arr=array();
			foreach ($query->result_array() as $row){
				$arr[]=$row;
			}

			$grid = new DataGrid2('',$arr);
			//$grid->per_page = 15;

			$grid->column('Transac'        ,'transac' );
			$grid->column('Tipo'           ,'<#tipo_doc#><#numsfac#>' );
			$grid->column('Fecha'          ,'<dbdate_to_human><#fecha#></dbdate_to_human>');
			$grid->column('Referencia'     ,'ref' );
			$grid->column('N.fiscal'       ,'nfiscal' );
			$grid->column('N.sfac'         ,'numsfac' );
			$grid->column('N.sfpa'         ,'numsfpa' );
			$grid->column('N.sitems'       ,'numitem' );
			$grid->column('SFAC'           ,'<nformat><#sfac#></nformat>' );
			$grid->column('SFPA'           ,'<nformat><#sfpa#></nformat>' );
			$grid->column('SITEMS'         ,'<nformat><#sitems#></nformat>' );
			$grid->column('Dif.Pag'        ,'<nformat><#dife1#></nformat>' );
			$grid->column('Dif.ite'        ,'<nformat><#dife2#></nformat>' );
			$grid->column('Usuario sfac'   ,'ususfac' );
			$grid->column('Usuario sfpa'   ,'ususfpa' );
			$grid->column('Usuario sitems' ,'usuitem' );

			$grid->totalizar('dife1','dife2');
			$grid->build();
			$tabla=$grid->output;
		}

		$data['content'] = $edit->output.$tabla;
		$data['title']   = heading('Diferencia en facturaci&ocute;1n');
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}


	//******************************************************************
	// Contadores
	function contadores(){
		$this->datasis->modulo_id('900',1);
		if(!$this->datasis->essuper()) show_404();

		$this->rapyd->load('dataform');
		$edit = new DataForm('supervisor/mantenimiento/contadores/process');

		$edit->numero = new inputField("N&uacute;mero", "numero");
		$edit->numero->rule='required|numeric|max_length[8]';
		$edit->numero->size = 10;
		$edit->numero->maxlength=8;
		$edit->numero->append('El n&uacute;mero que coloque va a ser el pr&oacute;ximo n&uacute;mero que proporcione el contador');

		$edit->container = new containerField("alert","<div class='alert'>Haga uso de este modulo solo si sabe lo que esta haciendo, una cambio mal puede dejar inoperativo el sistema</div>");

		$_POST['confirma']='';
		$edit->confirma = new inputField('Escriba ACEPTO para confirmaci&oacute;n', 'confirma');
		$edit->confirma->rule='callback_confirma';
		$edit->confirma->size = 6;
		$edit->confirma->append('Sensible a las may&uacute;sculas');

		$edit->submit('btnm_submit','Aceptar');

		$edit->build_form();

		$sal='';
		if ($edit->on_success()){
			$num = $edit->numero->newValue;
			$sal=$this->_contadores($num);
		}

		$data['content'] = $edit->output.'<pre>'.$sal.'</pre>';
		$data['title']   = '<h1>Cambio en los contadores</h1>';
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function _contadores($num=null){
		$rt='';
		if(!empty($num) && is_numeric($num)){
			$tables = $this->db->list_tables();

			foreach ($tables as $table){
				$fields = $this->db->list_fields($table);
				if(count($fields)==3){
					if($fields[0]=='numero' && $fields[1]=='usuario' && $fields[2]=='fecha'){
						$mSQL="DELETE FROM `${table}` WHERE numero>=${num}";
						if($this->db->simple_query($mSQL)){
							$mSQL="ALTER TABLE `${table}` AUTO_INCREMENT=${num}";
							if (!$this->db->simple_query($mSQL)){
								$rt.= "Error cambiando el contador en ${table} \n";
							}else{
								$rt.= "${table} cambiado \n";
							}
						}
					}
				}
			}
		}
		return $rt;
	}


	function ampliar($campo='',$limit=50){
		if($campo=='nfiscal' || $campo=='serie'){
			$limit= intval($limit);
			if($limit<50 || $limit>99) return false;
			$rt='';
			$tables = $this->db->list_tables();
			foreach ($tables as $table){
				$fields = $this->db->list_fields($table);
				if(in_array($campo,$fields)){
					if($campo=='serie' && $table=='sucu') continue;
					$mSQL="ALTER TABLE `${table}` CHANGE COLUMN `${campo}` `${campo}` VARCHAR(${limit}) NULL DEFAULT NULL";
					if (!$this->db->simple_query($mSQL)){
						$rt.= "Error ampliando el campo: ${campo} en ${table} \n";
					}else{
						$rt.= "Campo ${campo} en ${table} cambiado \n";
					}
				}
			}
			echo $rt;
		}else{
			$rt = false;
		}
		return $rt;
	}

	function observa(){
		$rt='';
		$tables  = $this->db->list_tables();
		$ccampos = array('observa','observ1','observ2','oberv1','oberv2','observacion','observa1','observa2','condi1','concept1');
		foreach($tables as $table){
			$query = $this->db->query("SHOW COLUMNS FROM `${table}`");
			foreach ($query->result() as $field){
				$campo  = $field->Field;
				if(in_array($campo,$ccampos) && stripos($field->Type,'text')===false){
					$mSQL="ALTER TABLE `${table}` CHANGE COLUMN `${campo}` `${campo}` TEXT NULL DEFAULT NULL";
					if (!$this->db->simple_query($mSQL)){
						$rt.= "Error ampliando el campo: ${campo} en ${table} \n";
					}else{
						$rt.= "Campo ${campo} en ${table} cambiado \n";
					}
				}
			}
		}
		echo $rt;
	}

	function hora(){
		$rt='';
		$tables  = $this->db->list_tables();
		$ccampos = array('hora');
		foreach($tables as $table){
			$query = $this->db->query("SHOW COLUMNS FROM `${table}`");
			foreach ($query->result() as $field){
				$campo  = $field->Field;
				if($campo=='hora' && stripos($field->Type,'char')!==false){
					if(stripos($field->Type,'8')===false){
						$mSQL="ALTER TABLE `${table}` CHANGE COLUMN `${campo}` `${campo}` VARCHAR(8) NULL DEFAULT NULL";
						if(!$this->db->simple_query($mSQL)){
							$rt.= "Error ampliando el campo: ${campo} en ${table} \n";
						}else{
							$this->db->simple_query("UPDATE `${table}` SET hora=CONCAT(hora,'5:30') WHERE hora LIKE '__:_'");
							$this->db->simple_query("UPDATE `${table}` SET hora=CONCAT(hora,':30') WHERE hora LIKE '__:__'");
							$this->db->simple_query("UPDATE `${table}` SET hora=CONCAT(MID(hora,2),':',MID(hora,-2),':30') WHERE hora LIKE '____'");
							$rt.= "Campo ${campo} en ${table} cambiado \n";
						}
					}
				}
			}
		}
		echo $rt;
	}

	function statuscont(){
		$tables = $this->db->list_tables();

		foreach ($tables as $table){
			$fields = $this->db->list_fields($table);
			if(count($fields)==3){
				if($fields[0]=='numero' && $fields[1]=='usuario' && $fields[2]=='fecha'){
					$mSQL="SHOW TABLE STATUS LIKE '${table}'";
					 $query = $this->db->query($mSQL);
					if($query->num_rows() >0){
						$row = $query->row();
						echo '<b>'.$table.'</b>: '.$row->Auto_increment.br();
					}
				}
			}
		}
	}

	function confirma($par){
		if($par=='ACEPTO'){
			return true;
		}
		$this->validation->set_message('confirma', 'Debe escribir ACEPTO en la confirmaci&oacute;n');
		return false;
	}

	function tablas(){
		$this->datasis->modulo_id('900',1);
		$this->rapyd->load("dataform","datatable");
		$tables = $this->db->list_tables();

		$form = new DataForm("supervisor/mantenimiento/tablas/process");
		$form->free = new freeField("Lista de Tablas","free","Chequear|Reparar|Optimizar");
		foreach($tables as $tabla){
			$che="chequea_".$tabla;
			$re="repara_".$tabla;
			$op="optimi_".$tabla;
			$ob1="con_".$tabla;
			$ob2="con2_".$tabla;

			$form->$che = new checkboxField("$tabla", "$che","CHECK TABLE $tabla","no");
			$form->$ob1 = new containerField("","&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
			$form->$ob1->in="$che";
			$form->$re = new checkboxField("", "$re","REPAIR TABLE $tabla","no");
			$form->$re->in="$che";
			$form->$ob2 = new containerField("","&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
			$form->$ob2->in="$che";
			$form->$op = new checkboxField("", "$op","OPTIMIZE TABLE $tabla","no");
			$form->$op->in="$che";
		}

		$form->submit("btnsubmit","Aceptar");
		$form->build_form();

		if  ($form->on_show() || $form->on_error()) {
			$data["content"] =$form->output;
		}

		if ($form->on_success()){
			$data["content"] = "<h1>Procesos y Consultas generadas</h1><br>";
			$atras=anchor('supervisor/mantenimiento/tablas','Atras');
			//print_R($_POST);
			foreach($_POST as $nom=>$val){


				if($this->db->simple_query($val)){
					$data["content"].= "Se Proceso:".$nom." Con la consulta:(".$val.")<br>";
				}else{
					if($val=="Aceptar") break;
					$data["content"].= "Error en consulta:".$val."<br>";
				}
			}
			$data["content"].=$atras;
		}
		$data['title']   = "Mantenimiento de tablas";
		$data["rapyd_head"] = $this->rapyd->get_head();

		$this->load->view("view_ventanas", $data);
	}


	function sntealma(){
		$this->datasis->modulo_id('900',1);
		$this->rapyd->load("datafilter","datagrid");

		$filter = new DataFilter("Cambio de almac&eacute;n en notas de entrega",'snte');

		$filter->numero = new inputField('N&uacute;mero','numero');
		$filter->numero->size=10;

		$filter->fechad = new dateonlyField('Desde','fechad');
		$filter->fechah = new dateonlyField('Hasta','fechah');
		$filter->fechad->clause  =$filter->fechah->clause="where";
		$filter->fechad->db_name =$filter->fechah->db_name="fecha";
		$filter->fechad->insertValue = date("Y-m-d");
		$filter->fechah->insertValue = date("Y-m-d");
		$filter->fechad->operator=">=";
		$filter->fechah->operator="<=";

		$filter->buttons("reset","search");
		$filter->build();

		if($this->rapyd->uri->is_set('search') && $filter->is_valid()){

			$uri = anchor('supervisor/mantenimiento/sntecambioalma/modify/<#numero#>','<#almacen#>');

			$grid = new DataGrid('Notas de entrega');
			$grid->per_page = 15;

			$grid->column('Fecha'      ,'<dbdate_to_human><#fecha#></dbdate_to_human>');
			$grid->column('Almac&eacute;n'    ,$uri );
			$grid->column('Numero'     ,'numero'  );
			$grid->column('Cliente'    ,'cod_cli' );
			$grid->column('Nombre'    ,'nombre' );
			$grid->column('Monto'      ,'<nformat><#gtotal#></nformat>'  ,'align="right"');

			$grid->build();

			$tabla=$grid->output;
		}else{
			$tabla='';
		}
		$data['content']  = $filter->output.$tabla;
		$data['title']    = "<h1>Cambio de almac&eacute;n en notas de entrega</h1>";
		$data['head']     = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function sntecambioalma(){
		$this->datasis->modulo_id('900',1);
		$this->rapyd->load('dataedit');
		$edit = new DataEdit('Realizar cambio de almac&eacute;n','snte');
		$edit->back_url = site_url('supervisor/mantenimiento/sntealma');

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size = 10;
		$edit->numero->mode='autohide';

		$edit->nombre = new inputField('Nombre', 'nombre');
		$edit->nombre->size = 55;
		$edit->nombre->maxlength=40;
		$edit->nombre->mode='autohide';

		$edit->almacen = new  dropdownField ('Almac&eacute;n', 'almacen');
		$edit->almacen->option('','Todos');
		$edit->almacen->options("SELECT ubica,CONCAT_WS('-',ubica,ubides) AS val FROM caub WHERE gasto='N' and invfis='N' ORDER BY ubides");

		$edit->buttons('modify', 'save', 'undo', 'back');
		$edit->build();

		$data['content'] =$edit->output;
		$data['title']   = '<h1>Cambio de almac&eacute;n en nota de entrega</h1>';
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function secuencias(){
		$tables = $this->db->list_tables();
		foreach ($tables as $table){
			$fields = $this->db->list_fields($table);
			if(count($fields)==3){
				if($fields[0]=='numero' AND $fields[1]=='usuario' AND $fields[2]=='fecha'){
					$mSQL="SHOW TABLE STATUS LIKE '$table'";
					$query = $this->db->query($mSQL);
					if($query->num_rows() > 0){
						$row = $query->row();
						echo $table.' <b>'.$row->Auto_increment.'</b>'.br();
					}
				}
			}
		}
	}

	function actualizaproteo(){
		session_write_close();
		set_time_limit(3600);
		$responde = '<h1>Resultado de la Actualizacion</h1>';
		if (!extension_loaded('svn')) {
			$responde .= 'La extension svn no esta cargada, debe cargarla para poder usar estas opciones...';
		}else{
			$dir=getcwd();
			$svn=$dir.'/.svn';

			if(!is_writable($svn)){
				$responde .= 'No se tiene permiso al directorio .svn, comuniquese con soporte t&eacute;cnico...';
			}else{

				$antes = $this->datasis->traevalor('SVNVER','Version svn de proteo');
				if(empty($antes)) $aver=0; else $aver=intval($antes);

				$ver =@svn_update($dir);

				if($ver>0){
					if($ver>$aver){
						$responde .= 'Actualizado a la versi&oacute;n: '.$ver;
						$dbver = $this->db->escape($ver);
						$mSQL="UPDATE valores SET valor=${dbver} WHERE nombre='SVNVER'";
						$this->db->simple_query($mSQL);
						//$this->db->simple_query('TRUNCATE modbus');
						$usr=$this->session->userdata('usuario');
						if(empty($usr)){
							$usr='_NU_';
						}
						$dbusr= $this->db->escape($usr);
						$mSQL = "INSERT INTO logusu (usuario,fecha,hora,modulo,comenta) VALUES (${dbusr},CURDATE(),CURTIME(),'svnup','ACTUALIZADO A LA VERSION ${dbver} ANTERIOR ${antes}')";
						$this->db->simple_query($mSQL);

					}else{
						$responde .= 'Ya estaba la ultima versi&oacute;n instalada '.$aver;
					}
				}else{
					$responde .= 'Hubo problemas con la actualizaci&oacute;n, comuniquese con soporte t&eacute;cnico';
				}
			}
		}
		$host= $this->db->hostname;
		$db  = $this->db->database;
		$pwd = $this->db->password;
		$usr = $this->db->username;
		$file= tempnam('/tmp',$db.'.sql');
		echo $responde;
	}

	function respaldo(){
		$this->datasis->modulo_id('900',1);
		if(!$this->datasis->essuper()) show_404();
		$this->load->library('zip');
		$host= $this->db->hostname;
		$db  = $this->db->database;
		$pwd = $this->db->password;
		$usr = $this->db->username;
		$file= tempnam('/tmp',$db.'.sql');

		if(!empty($pwd)){
			$pwd = "-p ${pwd}";
		}

		$cmd="mysqldump -u ${usr} ${pwd} -h ${host} --opt --routines ${db} > ${file}";
		$sal=exec($cmd);

		$this->zip->read_file($file);
		$this->zip->download($db.'.zip');
		unlink($file);
	}

	//Recalcula los pesos en sfac y scst
	function calcopesos(){
		$mSQL="UPDATE sfac AS aa JOIN (
			SELECT a.tipoa,a.numa,ROUND(SUM(b.peso*a.cana),2) AS peso
			FROM sitems AS a
			JOIN sinv AS b ON a.codigoa=b.codigo
			WHERE a.fecha<=SUBDATE(CURDATE(),375)
			GROUP BY a.numa,a.tipoa) AS bb
		SET aa.peso=bb.peso
		WHERE aa.numero=bb.numa AND aa.tipo_doc=bb.tipoa AND aa.peso!=bb.peso";
		$this->db->simple_query($mSQL);

		$mSQL="UPDATE scst AS aa JOIN (
			SELECT a.control,ROUND(SUM(b.peso*a.cantidad),2) AS peso
			FROM itscst AS a
			JOIN sinv AS b ON a.codigo=b.codigo
			WHERE a.fecha<=SUBDATE(CURDATE(),375)
			GROUP BY a.control) AS bb
		SET aa.peso=bb.peso
		WHERE aa.control=bb.control AND aa.peso!=bb.peso";
		$this->db->simple_query($mSQL);
	}

	function puertosdir($obj=null){
		$this->load->helper('download');

		if (extension_loaded('dbase')) {
			$def = array(
			    array('FORMA'  , 'C',  10),
			    array('PUERTO' , 'C',  60),
			    array('DESCRIP', 'C',  200),
			);
			$temp =tempnam('/tmp', 'puertos');
			$db=dbase_create($temp, $def);
			if ($db){
				$query = $this->db->query('SELECT nombre FROM formatos UNION SELECT nombre FROM reportes');
				if ($query->num_rows() > 0){
					foreach ($query->result() as $row){
						if(is_null($obj)){
							$pivot=array($row->nombre,'C:\\spool\\'.$row->nombre.'.TXT','');
						}else{
							$pivot=array($row->nombre,$obj,'');
						}
						dbase_add_record($db, $pivot);
					}
				}
				dbase_close($db);
			}
			$data = file_get_contents($temp);
			force_download('PUERTOS.DIR', $data);
			unlink($temp);
			//echo "<h1>Archivo listo para descargar</h1><a>PUERTOS.DIR</a>";
		}else{
			echo '<h1>Falla de Sistema</h1>Debe cargar las librerias dbase para poder usar este modulo';
		}
	}

	//Elimina el acceso a los repores vacios o no utilizados
	function limpiarep($instancias=0){
		$this->datasis->modulo_id('900',1);
		if(!$this->datasis->essuper()) show_404();
		$instancias = intval($instancias);

		$mSQL = "UPDATE reportes AS a SET a.instancias=0, a.proteo=NULL WHERE (a.proteo IS NULL OR a.proteo='')";
		$ban  = $this->db->simple_query($mSQL);

		$arr_rep=array();
		$dir = './formrep/reportes/proteo/*';
		foreach(glob($dir) as $fn){
			$nom = basename($fn);
			$pto = strpos($nom, '.');
			if($pto!==false){
				$nom = substr($nom,0,$pto);
				$nom = strtoupper($nom);
				$arr_rep[] = $nom;
			}
		}
		$ww='';
		if($instancias>0) $ww .= " AND instancias >= ${instancias}";
		$mSQL = "SELECT nombre FROM reportes WHERE proteo IS NOT NULL ${ww} ORDER BY nombre";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$nom = strtoupper(trim($row->nombre));
				$arr_rep[] = $nom;
			}
		}

		$arr_rep = array_unique($arr_rep);
		sort($arr_rep);

		$i=0;
		$this->db->_escape_char='';
		$this->db->_protect_identifiers=false;
		$this->db->select("a.codigo, a.secu, a.titulo, a.mensaje, MID(a.ejecutar, 10,(LOCATE('\"',a.ejecutar,10)+LOCATE('\\'',a.ejecutar,10))-10) nombre");
		$this->db->from('tmenus    a');
		$this->db->join('reportes  d',"MID(a.ejecutar, 10,(LOCATE('\"',a.ejecutar,10)+LOCATE('\\'',a.ejecutar,10))-10)=d.nombre",'left');
		$this->db->like('a.ejecutar','REPOSQL', 'after');
		$this->db->orderby('nombre');
		$query = $this->db->get();
		//echo $this->db->last_query(); exit();
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$nom = strtoupper(trim($row->nombre));
				if(!in_array($nom, $arr_rep)){
					$codigo   = trim($row->codigo);
					$dbcodigo = $this->db->escape($codigo);
					$dbnom    = $this->db->escape($nom);

					$mSQL="DELETE FROM sida WHERE modulo=${dbcodigo}";
					$this->db->simple_query($mSQL);
					$affec = $this->db->affected_rows();
					$mSQL="UPDATE intrarepo SET activo='N' WHERE nombre=${dbnom}";
					$this->db->simple_query($mSQL);
					$affec += $this->db->affected_rows();
					if($affec>0) $i++;
				}
			}
		}

		$mSQL = "SELECT a.nombre
		FROM reportes AS a
		JOIN intrarepo AS b ON a.nombre=b.nombre
		WHERE b.activo='S' AND (a.proteo IS NULL OR a.proteo='')
			UNION
		SELECT b.nombre
		FROM reportes AS a
		RIGHT JOIN intrarepo AS b ON a.nombre=b.nombre
		WHERE b.activo='S' AND  a.proteo IS NULL";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$nom = strtoupper(trim($row->nombre));
			if(!in_array($nom, $arr_rep)){
				$dbnom  = $this->db->escape($nom);
				$mSQL="UPDATE intrarepo SET activo='N' WHERE nombre=${dbnom}";
				$this->db->simple_query($mSQL);
				$affec = $this->db->affected_rows();
				if($affec>0) $i++;
			}
		}

		echo "Limpiados: ${i}";
	}

	//Para reconstruir sfac a partir de sfpa, sitems,scli y sinv
	function ressfac(){
		$mSQL="INSERT INTO sfac
		SELECT aa.tipoa,aa.numa,aa.fecha,aa.fecha,aa.vendedor,aa.codigoa,aa.rifci,aa.nombre,aa.dire11,aa.dire12,'' AS orden,'' AS referen,SUM(aa.iva),0 AS inicial,SUM(aa.tota) AS totals,SUM(aa.tota*(1+(aa.iva/100)))AS totalg,'' AS status, '' AS observa,'' AS observ1,0 AS devolu,aa.cajero,'0001' AS almacen,0 AS peso,'' AS factura,'' AS pedido,aa.usuario,aa.estampa,aa.hora,aa.transac,'' AS nfiscal,'' AS zona,'' AS ciudad,0 AS comision,'N' AS pagada,'N' AS sepago,
		0  AS dias,
		'' AS fpago,
		0  AS comical,
		SUM(aa.tota*(aa.sinviva=0))  AS exento,
		SUM(aa.iva*(aa.sinviva=12))  AS tasa,
		SUM(aa.iva*(aa.sinviva=8))   AS reducida,
		SUM(aa.iva*(aa.sinviva=22))  AS sobretasa,
		SUM(aa.tota*(aa.sinviva=12)) AS montasa,
		SUM(aa.tota*(aa.sinviva=8))  AS monredu,
		SUM(aa.tota*(aa.sinviva=22)) AS monadic,
		'' AS notcred,'' AS fentrega,'' AS  fpagom,'' AS fdespacha,'' AS udespacha,'' AS numarma,'' AS maqfiscal,null AS id,'' AS dmaqfiscal,'' AS nromanual,'' AS fmanual,'' AS lleva
		FROM
		(SELECT b.*,c.iva AS sinviva,c.peso,e.cliente,e.nombre,e.dire11,e.dire12,e.rifci
		FROM sfac AS a
		RIGHT JOIN sitems AS b ON a.tipo_doc=b.tipoa AND a.numero=b.numa
		JOIN sinv AS c ON b.codigoa=c.codigo
		JOIN sfpa AS d ON b.tipoa=MID(d.tipo_doc,1,1) AND b.numa=d.numero
		JOIN scli AS e ON d.cod_cli=e.cliente WHERE a.numero IS NULL) AS aa
		GROUP BY aa.tipoa,aa.numa";
		echo $mSQL;
	}

/*
PARA CREAR SFAC A PARTIR DE LAS DEMAS TABLAS

INSERT IGNORE INTO sfac (tipo_doc,numero,fecha,vence,vd,cod_cli,rifci,nombre,direc,dire1,orden,referen,iva,inicial,totals,totalg,status,observa,observ1,devolu,cajero,almacen,peso,factura,pedido,usuario,estampa,hora,transac,nfiscal,zona,ciudad,comision,pagada,sepago,dias,fpago,comical,exento,tasa,reducida,sobretasa,montasa,monredu,monadic,notcred,fentrega,fpagom,fdespacha,udespacha,numarma,maqfiscal,id,dmaqfiscal,nromanual,fmanual)
SELECT
aa.tipoa                     AS tipo_doc    ,
aa.numa                      AS numero      ,
aa.fecha                     AS fecha       ,
aa.fecha                     AS vence       ,
aa.vendedor                  AS vd          ,
aa.cliente                   AS cod_cli     ,
aa.rifci                     AS rifci       ,
aa.nombre                    AS nombre      ,
aa.dire11                    AS direc       ,
aa.dire12                    AS dire1       ,
''                           AS orden       ,
'C'                          AS referen     ,
SUM(aa.iva)                  AS iva         ,
0                            AS inicial     ,
SUM(aa.tota)                 AS totals      ,
SUM(aa.tota+aa.iva)          AS totalg      ,
''                           AS status      ,
''                           AS observa     ,
'RC'                         AS observ1     ,
0                            AS devolu      ,
aa.cajero                    AS cajero      ,
'0001'                       AS almacen     ,
0                            AS peso        ,
''                           AS factura     ,
''                           AS pedido      ,
aa.usuario                   AS usuario     ,
aa.estampa                   AS estampa     ,
aa.hora                      AS hora        ,
aa.transac                   AS transac     ,
''                           AS nfiscal     ,
''                           AS zona        ,
''                           AS ciudad      ,
0                            AS comision    ,
'N'                          AS pagada      ,
'N'                          AS sepago      ,
0                            AS dias        ,
NULL                         AS fpago       ,
0                            AS comical     ,
SUM(aa.tota*(aa.sinviva=0))  AS exento      ,
SUM(aa.iva*(aa.sinviva=12))  AS tasa        ,
SUM(aa.iva*(aa.sinviva=8))   AS reducida    ,
SUM(aa.iva*(aa.sinviva=22))  AS sobretasa   ,
SUM(aa.tota*(aa.sinviva=12)) AS montasa     ,
SUM(aa.tota*(aa.sinviva=8))  AS monredu     ,
SUM(aa.tota*(aa.sinviva=22)) AS monadic     ,
''                           AS notcred     ,
''                           AS fentrega    ,
''                           AS fpagom      ,
''                           AS fdespacha   ,
''                           AS udespacha   ,
''                           AS numarma     ,
''                           AS maqfiscal   ,
null                         AS id          ,
''                           AS dmaqfiscal  ,
''                           AS nromanual   ,
''                           AS fmanual

FROM
(
SELECT b.*,c.iva AS sinviva,c.peso,e.cliente,e.nombre,e.dire11,e.dire12,e.rifci
FROM sfac AS a
RIGHT JOIN sitems AS b ON a.tipo_doc=b.tipoa AND a.numero=b.numa
JOIN sinv AS c ON b.codigoa=c.codigo
#JOIN sfpa AS d ON d.numero=b.numa AND d.tipo_doc='FE' AND b.tipoa='F'
JOIN smov AS d ON d.numero=b.numa AND d.tipo_doc='FC' AND b.tipoa='F'
JOIN scli AS e ON d.cod_cli=e.cliente WHERE a.numero IS NULL
AND b.fecha = 20150727
#BETWEEN  20100918 AND 20111231
) AS aa
GROUP BY aa.tipoa,aa.numa

*/

	function factraza($numero=null){
		$this->datasis->modulo_id('900',1);
		if(empty($numero)) show_error('Falta n&uacute;mero de factura');
		$this->rapyd->load('datafilter','datagrid');

		$sel=array('b.tipoa','a.fecha','b.codigoa','b.desca','b.despacha','b.udespacha','b.fdespacha','b.cana');
		$grid = new DataGrid('Productos de la factura '.$numero);
		$grid->db->select($sel);
		$grid->db->from('sfac AS a');
		$grid->db->join('sitems AS b', 'a.numero=b.numa AND a.tipo_doc=b.tipoa');
		$grid->db->where('a.numero',$numero);
		$grid->db->order_by('b.codigoa');
		$grid->column('C&oacute;digo','codigoa');
		$grid->column('Descripci&oacute;n','desca'  );
		$grid->column('Despachado' ,'<#despacha#> : <#udespacha#> <dbdate_to_human><#fdespacha#></dbdate_to_human>');
		$grid->column('Fecha'   ,'<dbdate_to_human><#fecha#></dbdate_to_human>');
		$grid->column('Cantidad', 'cana','align="left"');
		$grid->build();

		$sel=array('b.tipoa','b.numa','b.codigoa','b.desca','b.despacha','b.udespacha','b.fdespacha','b.cana');
		$grid2 = new DataGrid('Devoluciones de la factura '.$numero);
		$grid2->db->select($sel);
		$grid2->db->from('sfac AS a');
		$grid2->db->join('sitems AS b', 'a.numero=b.numa AND a.tipo_doc=b.tipoa');
		$grid2->db->where('a.factura',$numero);
		$grid2->db->order_by('b.numa','b.codigoa');
		$grid2->column('Tipo','tipoa');
		$grid2->column('N&uacute;mero','numa');
		$grid2->column('C&oacute;digo','codigoa');
		$grid2->column('Descripci&oacute;n','desca'  );
		//$grid2->column('Despachado' ,'<#despacha#> : <#udespacha#> <dbdate_to_human><#fdespacha#></dbdate_to_human>');
		$grid2->column('Cantidad', 'cana','align="rigth"');
		$grid2->build();

		$sel=array('b.codigo','b.numero','b.descrip','b.entrega','b.saldo','b.cant');
		$grid3 = new DataGrid('Notas de despacho '.$numero);
		$grid3->db->select($sel);
		$grid3->db->from('snot AS a');
		$grid3->db->join('itsnot AS b', 'a.numero=b.numero');
		$grid3->db->where('a.factura',$numero);
		$grid3->db->order_by('b.numero','b.codigo');
		$grid3->column('N&uacute;mero','numero');
		$grid3->column('C&oacute;digo'      ,'codigo');
		$grid3->column('Descripci&oacute;n' ,'descrip'  );
		$grid3->column('Cantidad', 'cant'   ,'align="rigth"');
		$grid3->column('Saldo'   , 'saldo'  ,'align="rigth"');
		$grid3->column('Entrega' , 'entrega','align="rigth"');
		$grid3->build();

		$tabla=$grid->output.br().br().$grid2->output.br().br().$grid3->output;
		$data['content']  = $tabla;
		$data['title']    = heading('Trazas de factura');
		$data['head']     = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function revivesfac(){
		$this->datasis->modulo_id('900',1);
		$this->rapyd->load('dataform','datagrid2');
		$this->rapyd->uri->keep_persistence();

		$edit = new DataForm('supervisor/mantenimiento/revivesfac/process');

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size = 10;
		$edit->numero->maxlength = 8;
		$edit->numero->rule='required';

		$edit->submit('btnsubmit','Procesar');
		$edit->build_form();

		$salida = '';
		if($edit->on_success()){
			$numero  = $edit->numero->newValue;
			if($numero[0] =='D') show_error('No se pueden revivir devoluciones');
			$dbnumero= $this->db->escape($numero);


			$referen = $this->datasis->dameval("SELECT referen FROM sfac WHERE numero=${dbnumero} AND tipo_doc='X'");
			if($referen=='C' || $referen=='E'){
				$mSQL="UPDATE sfac SET tipo_doc='F' WHERE tipo_doc='X' AND numero=${dbnumero}";
				$this->db->simple_query($mSQL);

				$mSQL="UPDATE sitems SET tipoa='F' WHERE tipoa='X' AND numa=${dbnumero}";
				$this->db->simple_query($mSQL);
				if($referen=='E'){
					$mSQL="INSERT INTO `sfpa`
					(`tipo_doc`, `numero`, `tipo`, `monto`, `fecha`, `f_factura`, `cod_cli`, `vendedor`, `cobrador`, `cobro`, `transac`, `usuario`, `estampa`, `hora`)
					SELECT
						'FE' AS tipo_doc,a.numero,'EF' AS tipo,
						a.totalg AS monto,a.fecha,
						a.fecha AS f_factura,a.cod_cli,a.vd,
						a.cajero AS cobrador,a.fecha  AS cobro,a.transac,a.usuario,a.estampa,a.hora
					FROM sfac AS a
					WHERE a.numero=${dbnumero} AND a.tipo_doc='F' ";
					$this->db->simple_query($mSQL);
				}

				$salida = 'Cambio realizado';
			}else{
				$salida = 'Factura no valida para el cambio';
			}
		}

		$data['content'] = $edit->output.$salida;
		$data['title']   = heading('Revive facturas anuladas');
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Calculo de kardex
	function calcosto(){
		$ram = rand (0 , 200);
		logusu('calcosto',"Reconteo iniciado (id:${ram})");
		$this->db->simple_query('CALL sp_calcopasa2()');
		$this->db->simple_query('CALL sp_calcoinv2()');
		$this->db->simple_query('CALL sp_calcoestadis2()');
		logusu('calcosto',"Reconteo finalizado (id:${ram})");
		echo '<h1>Recalculo Concluido</h1>';
	}

	function calcopasa(){
		$ram = rand (0 , 200);
		logusu('calcopasa',"Preparacion de inventario iniciada (id:${ram})");
		$this->db->simple_query('CALL sp_calcopasa2()');
		logusu('calcopasa',"Preparacion de inventario finalizado (id:${ram})");
		echo '<h1>Preparacion concluida</h1>';
	}

	function calcoinv(){
		$ram = rand (0 , 200);
		logusu('calcosto',"Recalculo de inventario iniciado (id:${ram})");
		$this->db->simple_query('CALL sp_calcoinv2()');
		logusu('calcoinv',"Recalculo de inventario (id:${ram})");
		echo '<h1>Recalculo de inventario concluido</h1>';
	}

	function calcoestadis(){
		$ram = rand (0 , 200);
		logusu('calcoestadis',"Estadisticas iniciado (id:${ram})");
		$this->db->simple_query('CALL sp_calcoestadis2()');
		logusu('calcoestadis',"Estadisticas (id:${ram})");

		echo '<h1>Estadisticas concluidas</h1>';
	}

	//******************************************************************
	// Marcar para apagar
	function apagar(){
		$mSQL="UPDATE valores SET valor='S' WHERE nombre='APAGAR'";
		$this->db->query($mSQL);
		echo '<h1>Apagado</h1>';
	}

	//******************************************************************
	//
	function invrlista($mes, $codigo){
		$sinv = $this->db->query('SELECT codigo FROM sinv WHERE MID(tipo,1,1)="A"');
		foreach ($sinv->result() as $inve){
			$codigo = $inve->codigo;
			$query  = $this->db->query('SELECT * FROM invrlista WHERE mes>=? AND codigo=?',[$mes,$codigo]);
			$minicial = 0;
			$inicial  = 0;
			if ($query->num_rows() > 0){
				foreach ($query->result() as $row){
					if($i==0){
						$minicial = $row->mfinal;
						$inicial  = $row->final;
					} else {
						$final  = $inicial +$row->entradas +$row->salidas  +$row->retiros -$row->autos;
						$mfinal = $minicial+$row->mentradas+$row->msalidas +$row->mretiros-$row->mautos;
						$data   = [$inicial,$minicial,$final,$mfinal,$row->mes,$codigo];
						$this->db->query('UPDATE invrlista SET inicial=?, minicial=?,final=?,mfinal=? WHERE mes=? AND codigo=?',$data);
						$minicial = $mfinal;
						$inicial  = $final;
					}
					$i++;
				}
			}
		}	
	}

	//******************************************************************
	// Reducidos los contadores
	function limpiarcontadores(){
		$rt='';
		$tables = $this->db->list_tables();
		foreach ($tables as $table){
			$fields = $this->db->list_fields($table);
			if(count($fields)==3){
				if($fields[0]=='numero' && $fields[1]=='usuario' && $fields[2]=='fecha'){
					$mSQL="DELETE FROM `${table}` WHERE fecha<SUBDATE(CURDATE(),2)";
					$this->db->simple_query($mSQL);
				}
			}
		}
		return $rt;
	}

}
