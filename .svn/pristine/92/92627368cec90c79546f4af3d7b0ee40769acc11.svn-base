<?php
/**********************************************************************
* VIEW DE JQGRID CON LAYOUT UI, JQGRID, BLOCKOUT E IMPROMPTU
*
*  $encabeza     => Titulo de la ventana y modulo
*  $temas        => Arreglo con los temas UI a cargar
*  $jquerys      => Pluggins de JQuery que se quieran cargar
*  $LayoutStyle  => Scripts de Style adicionales
*
*
**********************************************************************/
$this->load->library('jsmin');

$minimizar = true;
$ecol = $this->datasis->estilos();
//Por compatibilidad con version anterior
if( isset($tema)   == false) $tema    = 'proteo';
if( isset($temas)  == false) $temas[] = $tema;
if( isset($target) == false) {
	// Trata de adivinar
	$ejecutar = $this->uri->segment(1).'/'.$this->uri->segment(2);
	$mSQL = 'SELECT target FROM intramenu WHERE ejecutar="'.$ejecutar.'" OR ejecutar="/'.$ejecutar.'"';
	$target  = $this->datasis->dameval($mSQL);
}
if( isset($tema1))  $temas[] = $tema1;
if( isset($anexos)) $temas[] = $anexos;
$tituLo = $this->datasis->traevalor('TITULO1');
$cintu = '
<table width="100%" bgcolor="'.$ecol[0].'">
	<tr>
		<td align="left"  width="70px"><img src="'.base_url().'assets/default/css/templete_01.png" width="90"/></td>
		<td align="center" valign="top" style="font-size: 22px; color: #FFF;font-weight:bold;" >'.$encabeza.'<br>
		<font style="color:#FFFFFF;font-size:10px;font-weight:bold;">'.$tituLo.'</font><br>
		<font style="color:#FFFFFF;font-size:10px;font-weight:bold;">Usuario: '.$this->secu->usuario().' '.$this->secu->getnombre().'</font>
		</td>
		<td style="align:right;width:20%;" background="'.base_url().'images/logo250x60.png" >&nbsp;</td>
	</tr>
</table>
';

//		<td align="right" width="28px" ><img src="'.base_url().'assets/default/images/cerrar.png" alt="Cerrar Ventana" title="Cerrar Ventana" onclick="parent.window.close()" width="25"></td>

if ( isset($LayoutStyle) == false ){
	$LayoutStyle = '
.ui-autocomplete {max-height: 150px;overflow-y: auto;max-width: 600px;}
html.ui-autocomplete {height: 150px;width: 600px;}
html, body {margin: 0; padding: 0; overflow: hidden; font-size: 10px; }
/*Splitter style */
#LeftPane  {padding: 2px; overflow: auto;}
#RightPane {padding: 2px; overflow: auto;}
.ui-layout-west .ui-jqgrid tr.jqgrow td { border-bottom: 1px solid;}
.pane ( display: none;)
';
}

if( isset($readyscript) == false ) $readyscript = '';
if( isset($WestSize) == false)  $WestSize = 212;
if( isset($onclick)  == false)  $onclick = '';

//Layout por defecto
if ( isset($readyLayout) == false ){
	$readyLayout = '
	$(\'body\').layout({
		minSize: 30,
		north__size: 60,
		resizerClass: \'ui-state-default\',
		west__size: '.$WestSize.',
		west__onresize: function (pane, $Pane){
			$("#west-grid").jqGrid(\'setGridWidth\',$Pane.innerWidth()-2);},
		center__onresize: centeronre
	});
	function centeronre ( pane, $Pane, paneState ) {
		$("#newapi'.$grids[0]['gridname'].'").jqGrid(\'setGridWidth\', $Pane.innerWidth()-6);
		$("#newapi'.$grids[0]['gridname'].'").jqGrid(\'setGridHeight\',$Pane.innerHeight()-'.$grids[0]['menosalto'].');
	};
	function westonre (pane, $Pane){
		$("#west-grid").jqGrid(\'setGridWidth\',$Pane.innerWidth()-2);
	};
';
}
if($minimizar) $readyLayout = JSMin::minify($readyLayout);

// Procesa los grids
if ( isset($grids) == false ) $grids = array();

$depgrids = '';
if ( count($grids) > 0 ){
	$i = 1;
	foreach ($grids as $gridi){
		$depgrids .= '
	var gridId'.$i.' = "#newapi'.$gridi['gridname'].'";
	var grid'.$i.'   = $(gridId'.$i.').jqGrid({
		ajaxGridOptions : {type:"POST"}
		,jsonReader : {root:"data", repeatitems: false}';
		if ($gridi['onClick']) $depgrids .= "\n\t\t".$gridi['onClick'];
		if ($gridi['ondblClickRow']) $depgrids .= "\n\t\t".$gridi['ondblClickRow'];

		$depgrids .= '
		'.$gridi['table'].'
	})
	'.$gridi['pager'].'
';
		$i++;
	}
}
if($minimizar) $depgrids = JSMin::minify($depgrids);


if (isset($listados)) {
	if (!empty($listados)) {
		$ListGrid ='
	//Listados del Modulo
	$("#listados").jqGrid({
		datatype: "local",
		height: \'200\',
		colNames:["","", ""],
		colModel:[
			{name:"id",    index:"id",     width: 15},
			{name:"titulo",index:"titulo", width:165},
			{name:"nombre",index:"proteo", hidden:true}
		],
		multiselect: false,
		rowNum:40,
		hiddengrid: true,
		width: 190,
		caption: "Reportes",
		ondblClickRow: function(id, row, col, e){
			var ret = $("#listados").getRowData(id);
			window.open("'.base_url().'reportes/ver/"+ret.nombre, "_blank", "width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400)),screeny=((screen.availWidth/2)-300)");
		}
	});
	'.$listados.'
	for(var i=0;i<=datalis.length;i++) jQuery("#listados").jqGrid(\'addRowData\',i+1,datalis[i]);
	$("#gview_listados > .ui-jqgrid-hdiv").hide();
';
	} else $ListGrid = '';
} else $ListGrid = '';
if($minimizar) $ListGrid = JSMin::minify($ListGrid);


if (isset($otros)) {
	if (!empty($otros)) {
		$OtrGrid='
	//Otras Funciones
	$("#otros").jqGrid({
		datatype: "local",
		height: \'200\',
		colNames:["","",""],
		colModel:[
			{name:"id",    index:"id",     width:15},
			{name:"titulo",index:"titulo", width:165},
			{name:"proteo",index:"proteo", hidden:true}
		],
		multiselect: false,
		hiddengrid: true,
		width: 190,
		caption: "Funciones",
		ondblClickRow: function(id, row, col, e){
			var ret = $("#otros").getRowData(id);
			if (ret.proteo) {
				eval(ret.proteo+"()");
			} else {
				alert("Funcion no Definida");
			}
		}
	});
	'.$otros.'
	for(var i=0;i<=dataotr.length;i++) jQuery("#otros").jqGrid(\'addRowData\',i+1,dataotr[i]);
';
	} else $OtrGrid  = '';
} else $OtrGrid  = '';
if($minimizar) $OtrGrid = JSMin::minify($OtrGrid);


/* ***************************************************************************************************************** */
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!doctype html>
<html lang="es">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $encabeza ?></title>
<link rel="shortcut icon" href="<?php echo site_url('images/favicon.ico'); ?>" type="image/x-icon">
<link rel="icon" href="<?php echo site_url('images/favicon.ico'); ?>" type="image/x-icon">
<!-- ESTILOS -->
<?php
echo styledi('rapyd.css');
echo styledi('ventanas.css');
$temas[0] = $tema;
if ( isset($temas) ) {
	foreach( $temas as $temaco ){echo style('themes/'.$temaco.'/'.$temaco.'.css');}
}
//var_dump($temas);die($tema);
echo "\n<!-- JQUERY -->\n";
echo script('jquery-min.js');
echo script('jquery-migrate-min.js'); //SOLO PARA JQUERY 1.9 - 2.0
echo phpscript('nformat.js');
echo script('jquery-ui.custom.min.js');
echo script('jquery.ui.selectmenu.js');
echo style('jquery.ui.selectmenu.css');
echo "\n";
echo script('plugins/jquery.numeric.pack.js');
echo script('plugins/jquery.floatnumber.js');
echo script('plugins/jquery.maskedinput.min.js');

echo style('jquery.timeentry.css');
echo script('jquery.plugin.js');
echo script('jquery.timeentry.min.js');

echo "\n";
if ( isset($jquerys) ) {
	foreach( $jquerys as $jq ){ echo script($jq); }
}

echo "\n<!-- Block Out -->\n";
echo script('plugins/jquery.blockUI.js');

echo "\n<!-- Impromptu -->\n";
echo script('jquery-impromptu.js');
echo style('impromptu/default.css');

echo script('apprise-1.5.min.js');
echo style('apprise.min.css');

echo "\n<!-- JQGRID -->\n";
echo style('themes/ui.jqgrid.css');
echo script('i18n/grid.locale-es.js');
echo script('jquery.jqGrid.min.js');

echo "\n<!-- LAYOUT -->\n";
echo script('jquery.layout.js');

echo "\n<!-- RAPYD -->\n";
echo '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar.css" type="text/css">'."\n";
echo '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/elements/proteo/css/rapyd_components.css" type="text/css" />'."\n";
echo '<script language="javascript" type="text/javascript" src="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar.js"></script>'."\n";
echo '<script language="javascript" type="text/javascript" src="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar-setup.js"></script>'."\n";

?>
<script language="javascript" type="text/javascript">
	Calendar._DN = new Array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo");
	Calendar._SMN = new Array("Ene", "Feb", "Mar", "Abr", "Mayo", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic");
	Calendar._SDN = new Array("Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa", "Do");
	Calendar._MN = new Array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
	Calendar._TT = {};
	Calendar._TT["TODAY"] = "Hoy";
</script>
<?php
echo "\n<!-- USUARIO -->\n";

if( isset($style)) echo $style;

if( isset($script)) echo $script;

echo "\n";
?>
<style>
<?php echo $LayoutStyle; ?>
</style>

<script type="text/javascript">
var base_url = '<?php echo base_url() ?>';
var site_url = '<?php echo site_url() ?>';
var url = '';
var idactual = 0;
<?php
	$i = 1;
	foreach ($grids as $gridi){
		echo 'var gridId'.$i.' = "#newapi'.$gridi['gridname'].'";';
		$i++;
	}
?>

$(function(){$(".inputnum").numeric(".");});$(function() {$( "input:submit, a, button", ".botones",".otros" ).button();});
$(document).ready(function() {var lastsel2=0;var _cargo = "";<?php
	echo $readyscript;
	//Layout por defecto
	echo $readyLayout;
	//Grids
	echo $depgrids;
	echo $ListGrid;
	echo $OtrGrid;
if (isset($funciones))  {
	if($minimizar) 
		echo JSMin::minify($funciones);
	else
		echo $funciones;
}
//Busca Tamano
if ( isset($tamano) )
	if ( count($tamano) == 2 )
		echo "\n\twindow.resizeTo(".$tamano[0].",".$tamano[1].");\n";

?>
$('.clearsearchclass').css('padding-right','0');$('.clearsearchclass').css('padding-left' ,'0');});
<?php if (isset($postready))  echo $postready;
//Funcion para bloquear y esperar ?>
function esperar(url){$.blockUI({message: $('#displayBox'),css: {top:  ($(window).height()-400)/2+'px',left: ($(window).width()-400)/2+'px',width: '300px'}});$.get(url, function(data) {setTimeout($.unblockUI, 2);$.prompt(data);});return false;};
</script>
</head>
<body  id="dt_proteo">

<audio id="audioclick">
    <source src="<?php echo base_url(); ?>assets/default/audio/click.mp3" type="audio/mpeg">
    <source src="<?php echo base_url(); ?>assets/default/audio/click.wav" type="audio/wav" >
</audio>

<?php
if ( $target <> 'dialogo')
	echo '<div class="ui-layout-north" >'.$cintu.'</div>';
	echo (isset($WestPanel) == true)? $WestPanel:'';

if(isset($centerpanel) == true) {
	echo $centerpanel;
} else{?>
<div id="RightPane" class="ui-layout-center ui-helper-reset ui-widget-content" align="center"><!-- Tabs pane -->
	<table id="newapi<?php echo $grids[0]['gridname'];?>"></table>
	<div   id="pnewapi<?php echo $grids[0]['gridname'];?>"></div>
</div> <!-- #RightPane -->
<?php }

if (isset($SouthPanel) == true ){
	if($target == 'dialogo'){
		echo substr($SouthPanel,strpos($SouthPanel,'-->')+3);
	}else{
		echo $SouthPanel;
	}
}
?>
<div id="dtg_dialog" title="Exporta Datos">
	<ul>
       <?php echo (isset($grid['export']['pdf'])   && $grid['export']['pdf']   == true)?"<li><a href='javascript:void(0);' onClick=\"dtgExport('pdf'," . $grid['querystring'] . ");\" >Pdf</a></li>":''; ?>
       <?php echo (isset($grid['export']['csv'])   && $grid['export']['csv']   == true)?"<li><a href='javascript:void(0);' onClick=\"dtgExport('csv'," . $grid['querystring'] . ");\" >Csv</a></li>":''; ?>
       <?php echo (isset($grid['export']['excel']) && $grid['export']['excel'] == true)?"<li><a href=\"#\">Excel</a></li>":''; ?>
       <?php echo (isset($grid['export']['print']) && $grid['export']['print'] == true)?"<li><a href=\"#\">Print</a></li>":''; ?>
       <?php echo (isset($grid['export']['xml'])   && $grid['export']['xml']   == true)?"<li><a href='javascript:void(0);' onClick=\"dtgExport('xml'," . $grid['querystring'] . ");\" >Xml</a></li>":''; ?>
	</ul>
</div>

<?php 
	if(isset($bodyscript)) {
		if($minimizar) 
			echo JSMin::minify($bodyscript);
		else
			echo $bodyscript;
	}

	// Busca las funciones plugins
	if ( isset($modulo) ){
		echo $this->datasis->jsplug($modulo);
	}
?>

<div id="displayBox" style="display:none" ><p>Disculpe por la espera.....</p><img  src="<?php echo base_url() ?>images/doggydig.gif" width="131px" height="79px"/></div>
</body>
</html>
