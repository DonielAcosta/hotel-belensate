<?php
/**********************************************************************
* VIEW PARA PORTAL DE PROVEEDOR CON LAYOUT UI, JQGRID, BLOCKOUT E IMPROMPTU
*
*  $encabeza     => Titulo de la ventana y modulo
*  $temas        => Arreglo con los temas UI a cargar
*  $jquerys      => Pluggins de JQuery que se quieran cargar
*  $LayoutStyle  => Scripts de Style adicionales
*
*
**********************************************************************/
 $this->load->library('jsmin');

$cintu = '
<table style="width:100%;border-collapse:collapse;padding:0px;background:#2067B5;">
	<tr>
		<td style="text-align:center;width:100px;" nowrap="nowrap" valign="top"><img src="'.base_url().'images/web/logoportal.png" alt="Drocerca" title="Drocerca"  width="180"></td>
		<td style="text-align:center"><span style="font-size:28px;font-weight:bold; color:#FFFF;" >'.$encabeza.'</span></td>
		<td style="text-align:left;width:100px;" nowrap="nowrap"><font style="color:#FFFF;font-size:12px">'.$this->secu->usuario().'<br/>'.$this->secu->getnombre().'</font></td>
		<td style="text-align:center;width:180px;"><img src="'.base_url().'/assets/default/css/templete_02.png" alt="Proteo ERP" title="Proteo ERP" width="200"></td>
	</tr>
	<tr>
	<table style="width:100%;border-collapse:collapse;padding:0px;background:#0000;">
	</table>
	</tr>
</table>
';


/* ***************************************************************************************************************** */
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es" lang="es">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ProteoERP Portal del Proveedor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script type="text/javascript" src="assets/js/jquery-3.3.1.min.js"></script>
    <link rel="stylesheet" href="assets/css/prv.css">
    <script src="assets/js/portprv.js"></script>
</head>


<!-- ESTILOS -->
<?php
/* echo style('rapyd.css');
echo style('ventanas.css');
echo style('masonry.css'); */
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

echo "<!-- DATAGRID -->";
echo script('datagrid/datagrid.js');
echo style('../datagrid/datagrid.css');
echo "\n";

echo "\n<!-- LAYOUT -->\n";
echo script('jquery.layout.js');

echo "\n<!-- RAPYD -->\n";
echo '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar.css" type="text/css">'."\n";
//echo '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/elements/proteo/css/rapyd_components.css" type="text/css" />'."\n";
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
var base_url = '<?php echo base_url() ?>';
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

</head>
<body>
        <?php echo (isset($WestPanel) == true)? $WestPanel:''; ?>
        <?php echo (isset($WestPanel2) == true)? $WestPanel2:''; ?>
        
    <div id='contexto' name='contexto' style="margin-top:5%;">
        
    </div>
                    
    <footer>
        <a class="logop" target="blank"><img src="images/Proteoblanco.png" alt="Logop"></a>
    </footer>

    <?php
        if(isset($bodyscript)) echo JSMin::minify($bodyscript);

        // Busca las funciones plugins
        if ( isset($modulo) ){
            echo $this->datasis->jsplug($modulo);
        }
    ?>

    <div id="displayBox" style="display:none" ><p>Disculpe por la espera.....</p><img  src="<?php echo base_url() ?>images/doggydig.gif" width="131px" height="79px"/></div>
</body>
</html>
