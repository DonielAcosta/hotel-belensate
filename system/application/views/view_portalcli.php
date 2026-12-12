<?php
/**********************************************************************
* VIEW PARA PORTAL DE CLIENTE CON LAYOUT UI, JQGRID, BLOCKOUT E IMPROMPTU
*
*  $encabeza     => Titulo de la ventana y modulo
*  $temas        => Arreglo con los temas UI a cargar
*  $jquerys      => Pluggins de JQuery que se quieran cargar
*  $LayoutStyle  => Scripts de Style adicionales
*
* 
**********************************************************************/
$this->load->library('jsmin');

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


//<td align="left" width="80px" bgcolor="#2067B5"><img src="'.base_url().'assets/default/css/templete_01.png" width="120"></td>

$cintu = '
<div class="w3-small w3-hide-small w3-hide-medium">
<header>
<table style="width:100%;padding:0px;background:#001E41;" class="w3-border w3-border-white">
	<tr>
		<td style="text-align:left;width:100px;" nowrap="nowrap" valign="top"><img src="'.base_url().'supervisor/logo/traera/logo250x60.png" alt="Drocerca" title="Drocerca" style="width:200px;border:0;"></td>
		<td style="text-align:center"><span style="font-size:28px;font-weight:bold; color:#fff;" >'.$encabeza.'</span></td>
		<td style="text-align:left;width:100px;" nowrap="nowrap" class="w3-text-white w3-large"><b>Usuario: '.$this->secu->usuario().'<br/>'.$this->secu->getnombre().'</b></td>
		<!--td style="text-align:center;width:85px;background:#343E6B;"><img src="'.base_url().'images/proteo/logocabeza.png" alt="Proteo ERP" title="Proteo ERP" width="55"></td-->
	</tr>
</table>
</header></div>
';

if ( isset($LayoutStyle) == false ){
	$LayoutStyle = '
.ui-autocomplete {max-height: 150px;overflow-y: auto;max-width: 600px;}
html.ui-autocomplete {height: 150px;width: 600px;}
html, body {margin: 0; padding: 0;  font-size: 10px; height: 100%;}
#LeftPane  {padding: 2px; overflow: auto;}
#RightPane {padding: 2px; overflow: auto;}
.ui-layout-west .ui-jqgrid tr.jqgrow td { border-bottom: 1px solid;}
.pane ( display: none;)
';
}

if( isset($readyscript) == false ) $readyscript = '';
if( isset($WestSize)    == false)  $WestSize = 212;
if( isset($onclick)     == false)  $onclick = '';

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
	};
	function westonre (pane, $Pane){
		$("#west-grid").jqGrid(\'setGridWidth\',$Pane.innerWidth()-2);
	};
';
}
$readyLayout = JSMin::minify($readyLayout);

/* ***************************************************************************************************************** */
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es" lang="es">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ProteoERP Portal del Cliente</title>
<link rel="stylesheet" href="assets/css/w3.css?v=2">
<script>var baseUrl= "<?php echo base_url();?>";</script>
<script src="assets/js/jquery-3.3.1.min.js"></script>
<script src="assets/js/w3.js"></script>
<script src="assets/js/sweetalert.min.js"></script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js?2"></script>
<link rel="shortcut icon" href="<?php echo site_url('images/favicon.ico'); ?>" type="image/x-icon">
<link rel="icon" href="<?php echo site_url('images/favicon.ico'); ?>" type="image/x-icon">

<!-- ESTILOS -->
<?php
echo styledi('rapyd.css');
echo styledi('ventanas.css');
echo style('masonry.css');
?>
<?php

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
echo style('themes/redmond/redmond.css');
echo style('ui.multiselect.css');
echo style('themes/ui.jqgrid.css');
echo script('i18n/grid.locale-es.js');
echo script('jquery.jqGrid.min.js');
echo style('jquery.ui.selectmenu.css');
echo "\n";
/*
echo "<!-- DATAGRID -->";
echo script('datagrid/datagrid.js');
echo style('../datagrid/datagrid.css');
echo "\n";
*/

echo "<!-- DATATABLES -->";
echo script('datatables.min.js');
echo style('datatables.min.css');
echo "\n";

echo "\n<!-- LAYOUT -->\n";
echo script('jquery.layout.js');

echo "\n<!-- RAPYD -->\n";
echo '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar.css" type="text/css">'."\n";
echo '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/elements/proteo/css/rapyd_components.css" type="text/css" />'."\n";
echo '<script type="text/javascript" src="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar.js"></script>'."\n";
echo '<script type="text/javascript" src="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar-setup.js"></script>'."\n";

echo script('plugins/jquery.masonry.min.js');

?>
<script type="text/javascript">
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
var site_url = '<?php echo site_url() ?>';

var url = '';
var idactual = 0;

$(function(){
	$(".inputnum").numeric(".");
	$.jgrid.defaults = $.extend($.jgrid.defaults,{loadui:"enable"});
	$.jgrid.no_legacy_api = true;
	$.jgrid.useJSON       = true;
});

$(function() {
	$( "input:submit, a, button", ".botones",".otros" ).button();
});
$(document).ready(
	function() {
		var lastsel2=0;
		var _cargo = "";
<?php
if (isset($funciones))  echo JSMin::minify($funciones);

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

<style>
* {box-sizing: border-box;}
header {
  background-color: #666444;
  padding: 5px;
  text-align: center;
  font-size: 35px;
  color: white;
}
nav {
  float: left;
  width: 190px;
  height: 100%;
  background: #001E41;
  padding: 2px;
}
nav ul {
	list-style-type: none;
	padding: 0;
	height: 100%; 
}
#contexto {
	-webkit-flex: 3;
	-ms-flex: 3;
	flex: 3;
	padding: 2px;
	background-color: #F5F5F5;
	overflow: scroll;
	height: 100%; 
}
.swiper-slide-image {width: 50pt;height: auto;}
section:after {
  content: "";
  display: table;
  clear: both;
}
section {
	height: 100%;
}
footer {
  background-color: #001E41;
  padding: 10px;
  text-align: center;
  color: white;
}
@media (max-width: 600px) { nav, article { width: 100%; height: auto;}}

.mySlides {display:none;}

@media (max-width:1980px){ 
	#publicidad {
		width: 100%;
		height: 500px;
		overflow-x: auto; 
		overflow-y: auto;
		font-size: 10px;
	}
}

@media (max-width:1180px){ 
	#publicidad {
		width: 100%;
		height: 400px;
		overflow-x: auto; 
		overflow-y: auto;
		font-size: 10px;
	}

}

@media (max-width:600px){ 
	#publicidad {
		width: 100%;
		height: 300px;
		overflow-x: auto; 
		overflow-y: auto;
		font-size: 10px;
	}
	
}

</style>

</head>
<body  id="dt_proteo">
<?php echo $cintu;?>
<section >
	<div class="w3-hide-small w3-hide-large">
	<nav style="width: 110pt; height:500pt" class="w3-left">
		<?php echo (isset($WestPanel) == true)? $WestPanel:''; ?>
	</nav>	
	</div>

	<div class="w3-hide-medium w3-hide-small">
	<nav style="width: 140pt; height:665pt" class="w3-left-align">
		<?php echo (isset($WestPanel) == true)? $WestPanel:''; ?>
	</nav>
	</div>
	<div class="w3-hide-medium w3-hide-large">
	<nav>
		<?php echo (isset($WestPanel) == true)? $WestPanel:''; ?>
	</nav>
	</div>
	
	<div id='contexto' name='contexto'>
		<div class="w3-content w3-section" style="max-width: 80%">
		
		<div id="banner-B"></div>

		</div>	
		<?php echo (isset($centerpanel) == true)? $centerpanel:''; ?>
	</div>

	<div id="validarsesion"></div>
</section>

<footer>
<?php 
if (isset($SouthPanel) == true ){
	echo $SouthPanel;
}
?>
</footer>

<?php 
	if(isset($bodyscript)) echo JSMin::minify($bodyscript);
	// Busca las funciones plugins
	if ( isset($modulo) ){
		echo $this->datasis->jsplug($modulo);
	}
?>

<div id="displayBox" style="display:none" ><p>Disculpe por la espera.....</p><img  src="<?php echo base_url() ?>images/doggydig.gif" width="131px" height="79px"/></div>

<div id="imgzonag" class="w3-modal">
		<div class="w3-modal-content w3-card-4" style="width: 500px;">
			<header class="w3-container w3-white"> 
				<span onclick="document.getElementById('imgzonag').style.display='none';" class="w3-button w3-small w3-display-topright">&times;</span>
			</header><br><br>
			<a onclick="document.getElementById('imgzonag').style.display='none';publicidad();"> <div id="banner-C"></div> </a>
		</div>
</div>

<div id="info" class="w3-modal">
 <div class="w3-modal-content w3-card-4" style="width: 500px;">
				<header class="w3-container w3-barras"> 
					<span onclick="document.getElementById('info').style.display='none';" class="w3-button w3-display-topright w3-large">&times;</span>
					<h3>¡Ofertas!</h3>
				</header>
				<div class="w3-container w3-center w3-tiny" style="margin-left: 2.5%;" id="publicidad"></div>
				</div>
</div>


<div id="inforeg" class="w3-modal">
 <div class="w3-modal-content w3-card-4" style="width: 500px;">
				<header class="w3-container w3-barras"> 
					<span onclick="document.getElementById('inforeg').style.display='none';" class="w3-button w3-display-topright w3-large">&times;</span>
					<h3>¡Registro!</h3>
				</header>
				<div class="w3-container w3-center w3-large" id="formreg"><br>
				
					<table class="w3-table-all w3-hoverable w3-centered">
						<tr>
						<td class="w3-barras">Correo:</td>
						<td><input class="w3-input" type="email" name="emailreg" id="emailreg" placeholder="Ingresu su Correo"></td>
						</tr>
					</table><br>

					<button class="w3-button w3-round w3-green w3-border w3-border-green w3-hover-white" onclick="email()">Enviar</button><br><br>
				</div>
		</div>
</div>

<script src="assets/js/functions_user.js?v=3.0"></script>
<script type="text/javascript">
<?php
$usuario=$this->session->userdata('usuario');
$user=substr($usuario,1);
?>
var cli='<?php echo $user; ?>';
</script>
</body>
</html>
