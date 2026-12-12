<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $titulo; ?></title>

<!-- ESTILOS -->
<?php
echo styledi("rapyd.css");
echo styledi('ventanas.css');
echo style('themes/proteo/proteo.css');
echo style('themes/darkness/darkness.css');
echo style('themes/anexos1/anexos1.css');
echo style('masonry.css');
?>

<!-- JQUERY -->
<?php
echo script('jquery-min.js');
echo script('jquery-migrate-min.js');
echo script('nformat.js');
echo script('jquery-ui.custom.min.js');
echo script('jquery.ui.selectmenu.js');
echo script('plugins/jquery.numeric.pack.js');
echo script('plugins/jquery.floatnumber.js');
echo script('plugins/jquery.maskedinput.min.js');
echo script('plugins/jquery.masonry.min.js');

echo style('jquery.timeentry.css');
echo script('jquery.plugin.js');
echo script('jquery.timeentry.min.js');

?>

<!-- Block Out -->
<?php
echo script('plugins/jquery.blockUI.js');
?>

<!-- Impromptu -->
<?php
echo script('jquery-impromptu.js');
echo style('impromptu/default.css');
echo script('apprise-1.5.min.js');
echo style('apprise.min.css');
?>

<!-- JQGRID -->
<?php
echo style('themes/ui.jqgrid.css');
echo script('i18n/grid.locale-es.js');
echo script('jquery.jqGrid.min.js');
?>
<!-- LAYOUT -->
<?php
echo script('jquery.layout.js');
?>
<!-- RAPYD -->
<?php
echo '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar.css" type="text/css">'."\n";
echo '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/elements/proteo/css/rapyd_components.css" type="text/css" />'."\n";
echo '<script language="javascript" type="text/javascript" src="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar.js"></script>'."\n";
echo '<script language="javascript" type="text/javascript" src="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar-setup.js"></script>'."\n";
?>
<script language="javascript" type="text/javascript">
	Calendar._DN  = new Array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo");
	Calendar._SMN = new Array("Ene", "Feb", "Mar", "Abr", "Mayo", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic");
	Calendar._SDN = new Array("Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa", "Do");
	Calendar._MN  = new Array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
	Calendar._TT  = {};
	Calendar._TT["TODAY"] = "Hoy";
</script>

<!-- USUARIO -->
<style>
.ui-autocomplete {max-height: 150px;overflow-y: auto;max-width: 600px;}
html.ui-autocomplete {height: 150px;width: 600px;}
html, body {margin: 0; padding: 0; overflow: auto; font-size: 10px; }
/*Splitter style */
</style>

<script type="text/javascript">
var base_url = '<?php echo base_url() ?>';
var site_url = '<?php echo site_url() ?>';
var url = '';
var idactual = 0;
$(function(){$(".inputnum").numeric(".");});$(function() {$( "input:submit, a, button", ".botones",".otros" ).button();});
$(document).ready(function() {
	var lastsel2=0;
	var _cargo = "";
	$('.clearsearchclass').css('padding-right','0');
	$('.clearsearchclass').css('padding-left' ,'0');
});
function esperar(url){$.blockUI({message: $('#displayBox'),css: {top:  ($(window).height()-400)/2+'px',left: ($(window).width()-400)/2+'px',width: '300px'}});$.get(url, function(data) {setTimeout($.unblockUI, 2);$.prompt(data);});return false;};

</script>
</head>
<body  id="dt_proteo">
<?php echo $tabla; ?>
<div id="displayBox" style="display:none" ><p>Disculpe por la espera.....</p><img  src="<?php echo base_url() ?>images/doggydig.gif" width="131px" height="79px"/></div>



<?php
if (isset($script)){ ?>
<script type="text/javascript">

<?php echo $script; ?>

</script>
<?php
}
?>
<div id='fedita' title='Agregar Registro'></div>
<div id='fshow'  title='Ver procedimiento'></div>
</body>
</html>

