<!doctype html>
<html lang="es">
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" />
<title>ProteoERP<?php if(isset($title)) echo ':'.preg_replace('/<[^>]*>/', '', $title); ?></title>
<link rel="shortcut icon" href="<?php echo site_url('images/favicon.ico'); ?>" type="image/x-icon"/>
<link rel="icon" href="<?php echo site_url('images/favicon.ico'); ?>" type="image/x-icon"/>

<?php
$mdolar  = $this->datasis->tasafecha('','oficial');
$monemas = 'USD:';
$eurodolar  = $this->datasis->traevalor('USAEURO','Expresar los montos en euros','SFAC');
if ($eurodolar=='S') $monemas = 'EUR:';
$fdolar  = nformat($mdolar);

$mSQL = '
	SELECT checkin, checkout, lista, concat(nombre," ",apellido) hnombre, cod_cli 
	FROM hres 
	WHERE id='.$hresid;
$hres    = $this->datasis->damereg($mSQL);
$hnombre = $hres['hnombre']; 
$pnombre = $hres['hnombre']; 
if (!empty($hres['cod_cli']))
	$pnombre = $this->datasis->dameval('SELECT nombre FROM scli WHERE cliente="'.$hres['cod_cli'].'"');

$lista   = $hres['lista']; 
$dblista = $this->db->escape($lista);

echo styledi('rapyd.css');
echo styledi('ventanas.css');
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
echo style('themes/proteo/proteo.css');
echo script('jquery.plugin.js');

echo "\n<!-- Impromptu -->\n";
echo script('jquery-impromptu.js');
echo style('impromptu/default.css');

echo "\n<!-- DataTables -->\n";
echo style('jquery.dataTables.min.css');
echo script('datatables.min.js');

echo "\n<!-- RAPYD -->\n";
echo '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/elements/proteo/css/rapyd_components.css" type="text/css" />'."\n";


?>
<script type="text/javascript">
var base_url = '/proteoerp/';
var site_url = '/proteoerp/';
var url = '';
var idactual = 0;

<?php

if($menude  == 'H' ){
	if ($hres['checkin'] == 0){ ?>
alert('No es correcto el checkin'.$hres['checkin']);
window.close();
<?php
	}
} else {
	if ($hres['checkin'] > 0){ ?>
alert('No tiene checkin '.$hres['checkin']);
window.close();
<?php
	}
}
?>


$(function(){
	$(".inputnum").numeric(".");
});

function esperar(url){
	$.blockUI({
		message: $('#displayBox'),
		css: {
			top:  ($(window).height()-400)/2+'px',
			left: ($(window).width()-400)/2+'px',
			width: '300px'
		}
	});
	$.get(url, function(data) {setTimeout($.unblockUI, 2);$.prompt(data);});
	return false;
};

function isJSON(str) {
	try { JSON.parse(str);} catch (e) { return false;}
	return true;
}


</script>

<?php
echo style("ventanas.css");
if (isset($style))  echo $style;
if (!isset($target)) $target='popu';
?>
<style type="text/css">
div.dataTables_wrapper {
       width: 900px;
       margin: 0 auto;
}
ul {
    list-style-type: none;
    margin: 0;
    padding: 0;
    overflow: hidden;
    background-color: #333;
    position: -webkit-sticky; /* Safari */
    position: sticky;
    top: 0;
}
li {float: left;}
li a {
    display: block;
    color: white;
    text-align: center;
    padding: 14px 16px;
    text-decoration: none;
}
li a:hover { background-color: #111; }
.active { background-color: #4CAF50; }
#detalle {
	font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
	border-collapse: collapse;
	width: 100%;
}
#detalle td, #customers th {
	border: 1px solid #ddd;
	padding: 8px;
}
#detalle tr:nth-child(even){background-color: #f2f2f2;}
#detalle tr:hover {background-color: #ddd;}
#detalle th {
	padding-top: 12px;
	padding-bottom: 12px;
	text-align: left;
	font-weight:900;
	background-color: #4CAF50;
	color: white;
}

</style>

<?php if(!isset($tabla)) $tabla='';    ?>
<?php if(isset($head))   echo $head;   ?>
<?php if(isset($script)) echo $script; ?>


<script type="text/javascript">
$(document).ready(function() {
    $('#track').DataTable( {
        "scrollY": 400,
        "scrollX": true,
		"searching": false,
        "paging": false,
        "bInfo" : false,
        "ordering": false
    });

	$("#fedita").dialog({
		autoOpen:false, height:500, width:600, modal:true,
		buttons:{
		"Guardar":
		function(){
			$("div[aria-describedby='fedita'] .ui-dialog-buttonpane button:contains('Guardar')").button("disable");
			var murl=$("#df1").attr("action");
			$.ajax({
				type:"POST",
				dataType:"html",
				async:false,
				url:murl,
				data:$("#df1").serialize(),
				error:
					function(xhr,ajaxOptions,thrownError){
						$("div[aria-describedby='fedita'] .ui-dialog-buttonpane button:contains('Guardar')").button("enable");
					},
				success:
					function(r,s,x){
						$("div[aria-describedby='fedita'] .ui-dialog-buttonpane button:contains('Guardar')").button("enable");
						try{
							var json=JSON.parse(r);
							if(json.status=="A"){
								$("#fedita").dialog("option","beforeClose",null);
								$("#fedita").dialog("close");
								imprihues(json.pk.id);
								window.opener.mueve();
								window.location.reload();
								return true;
							}else{
								$.prompt(json.mensaje);}
							}
						catch(e){
							$("#fedita").html(r);
						}
					}
			})
		},
		"Cancelar":
			function(){
				$("#fedita").html("");
				var fnclose=$("#fedita").dialog("option","beforeClose");
				$("#fedita").dialog("option","beforeClose",null);
				$("#fedita").dialog("close");
				$("#fedita").dialog("option","beforeClose",fnclose);
		}
	},
	close:	function(){	$("#fedita").html("");},
	beforeClose:function(event,ui){return confirm("Seguro desea cerrar?");},
	open:
		function(event,ui){
			$("div[aria-describedby='fedita'] .ui-dialog-buttonpane button:contains('Guardar')").button("enable");
		}
	});
});

<?php
$mSQL = "SELECT tipo, nombre FROM tarjeta WHERE medioe<>'N' AND activo='S' AND tipo NOT IN ('DE','NC') AND tipo<>'PH' ORDER BY nombre";
$tarjeta = $this->datasis->llenaopciones($mSQL, true, 'mtarjeta');
$tarjeta = str_replace('"',"'",$tarjeta);

$mSQL = "SELECT tipo, nombre FROM tarjeta WHERE efectivo='S' AND activo='S' AND tipo NOT IN ('DE','NC') AND tipo<>'PH' ORDER BY nombre";
$tarjefe = $this->datasis->llenaopciones($mSQL, true, 'mtarjefe');
$tarjefe = str_replace('"',"'",$tarjefe);

$mSQL = "SELECT tipo, nombre FROM tarjeta WHERE activo='S' AND tipo IN ('DE','NC') ORDER BY nombre DESC";
$ncde = $this->datasis->llenaopciones($mSQL, false, 'mncde');
$ncde = str_replace('"',"'",$ncde);

$mSQL = "SELECT cod_banc, nomb_banc FROM tban ORDER BY nomb_banc";
$bancos = $this->datasis->llenaopciones($mSQL, true, 'mbanco');
$bancos = str_replace('"',"'",$bancos);

$mSQL = "SELECT codbanc, banco FROM banc WHERE tbanco <> 'CAJ' AND activo='S' ORDER BY codbanc";
$cuentas = $this->datasis->llenaopciones($mSQL, true, 'mcuenta');
$cuentas = str_replace('"',"'",$cuentas);

$cuentat = str_replace('mcuenta','mcuentat',$cuentas);
$mfecha = $this->datasis->dameval('SELECT curdate()');

$mSQL = "SELECT cod_gas, CONCAT(cod_gas,' ',descrip) descrip FROM hgas WHERE cargo='S' AND (grupo IS NULL OR grupo='') ";
$cargos = $this->datasis->llenaopciones($mSQL, true, 'mcargo');
$cargos = str_replace('"',"'",$cargos);

$mSQL = "SELECT cod_gas, CONCAT(cod_gas,' ',descrip) descrip FROM hgas WHERE cargo='S' AND (grupo IS NULL OR grupo='') AND reser='S'";
$creser = $this->datasis->llenaopciones($mSQL, true, 'mcargo');
$crecer = str_replace('"',"'",$creser);

$mSQL = "SELECT grupo, CONCAT(cod_gas,' ',descrip) descrip FROM hgas WHERE grupo IS NOT NULL AND grupo <> ''";
$cgrupo = $this->datasis->llenaopciones($mSQL, true, 'mgrupo');
$cgrupo = str_replace('"',"'",$cgrupo);

$mSQL = "SELECT habit, concat(habit,' ',descrip) desca FROM habi WHERE status='A' ORDER BY habit";
$habita = $this->datasis->llenaopciones($mSQL, true, 'mhabita');
$habita = str_replace('"',"'",$habita);

$habita1 = $this->datasis->llenaopciones($mSQL, true, 'mhabita1');
$habita1 = str_replace('"',"'",$habita1);


// Habitaciones ocupadas
$mSQL = "SELECT habit, concat(habit,' ',descrip) desca FROM habi WHERE status='A' AND ocupada='S'  ORDER BY habit";
$habio = $this->datasis->llenaopciones($mSQL, true, 'mhabio');
$habio = str_replace('"',"'",$habio);

$mSQL = "SELECT habit, concat(habit,' ',descrip) desca FROM habi WHERE status='A' AND ocupada='S'  ORDER BY habit";
$habio1 = $this->datasis->llenaopciones($mSQL, true, 'mhabio1');
$habio1 = str_replace('"',"'",$habio1);

$hres = $this->datasis->damereg('SELECT * FROM hres WHERE id='.$hresid);

$mSQL = 'SELECT a.codigo, concat(a.codigo, " Precio: ", format(a.precio,2)) desca FROM prec a WHERE (a.precio>0 OR a.codigo="FOL") AND lista='.$dblista.' ORDER BY codigo';
$tarifa = $this->datasis->llenaopciones($mSQL, true, 'mtarifa');
$tarifa = str_replace('"',"'",$tarifa);

?>

//**********************************************************************
// Anticipos
function anticipo(localiza){
	var saldod = 0;
	var saldob = 0;
	var ayuda = "\
	<table>\
	<tr style='background:#ADD5DC;'><td><b>TRANSFERENCIA</b></td><td>Transferencia bancaria efectuada por el hu&eacute;sped como anticipo para confirmar la reservaci&oacute;n o pagar consumos.</td></tr>\
	<tr style='background:#C53950;color:white;'><td><b>EFECTIVO</b></td><td>Todo cobro al contado hecho presencialmente en billetes (bol&iacute;vares o divisas con cargo de IGTF).</td></tr>\
	<tr style='background:#ADD5DC;'><td><b>TARJETA</b></td><td>Todo cobro al contado hecho presencialmente: pago m&oacute;vil, tarjeta de d&eacute;bito.</td></tr>\
	<tr style='background:#F7F7F7;'><td><b>GARANT&Iacute;A</b></td><td>Valor en custodia entregado por el hu&eacute;sped, para garantizar el pago, el mismo ser&aacute; reintegrado al momento del pago final y el checkout.</td></tr>\
	<tr style='background:#ADD5DC;'><td><b>AJUSTE</b>:</td><td>Para ajustar c&eacute;ntimos en divisas y/o bol&iacute;vares seg&uacute;n el monto presupuestado.</td></tr>\
	<tr style='background:#F7F7F7;'><td><b>REINTEGRO</b></td><td>Devoluci&oacute;n de dinero cuando el hu&eacute;sped no consumi&oacute; todo lo abonado.</td></tr>\
	</table>";

<?php if ($menude != 'R') { ?>
	var mhtml  = "<h1>Cobros, Garant&iacute;a y reintegros</h1>"+ayuda;

<?php } else { ?>
	var mhtml  = "<h1>Adelantos, Garant&iacute;a y reintegros</h1>"+ayuda;

<?php } ?>
	var mhtml1 = "<h1>Transferencia/Deposito</h1><br/><center><table>\
		<tr><td>Cuentas Bancarias: </td><td><?php echo $cuentas; ?></td></tr>\
		<tr><td>Tipo:        </td><td><?php echo $ncde; ?></td></tr>\
		<tr><td>Referencia:  </td><td><input class='input' type='text' id='mrefe1' name='mrefe1' value='' maxlengh='20' size='20' ></td></tr>\
		<tr><td>Fecha:       </td><td><input class='input' type='text' id='mfecha1' name='mfecha1' value='<?php echo dbdate_to_human($mfecha); ?>' size='10' /></td></tr>\
		<tr><td>Monto US$:   </td><td><input class='inputnum' type='text' id='mmontod1' name='mmontod1' value='0.00' maxlengh='15' size='12'></td></tr>\
		<tr><td>Monto Bs:    </td><td><input class='inputnum' type='text' id='mmontob1' name='mmontob1' value='0.00' maxlengh='15' size='12' ></td></tr>\
		<tr><td>Tasa Aplicada</td><td><div id='tasa'></div></td></tr>\
		</table></center><br/><br>";

	var mhtml2 = "<h1>Punto de Ventas</h1><br/><center><table>\
		<tr><td>Forma de Pago:</td><td><?php echo $tarjeta; ?></td></tr>\
		<tr><td>Bancos: </td><td><?php echo $bancos; ?></td></tr>\
		<tr><td>Cuentas Bancarias: </td><td><?php echo $cuentat; ?></td></tr>\
		<tr><td>Lote/Referencia:</td><td><input class='input' type='text' id='mrefe2' name='mrefe2' value='' maxlengh='20' size='20' ></td></tr>\
		<tr><td>Fecha:</td><td><input class='input' type='text' id='mfecha2' name='mfecha2' value='<?php echo dbdate_to_human($mfecha); ?>' size='10' /></td></tr>\
		<tr><td>Monto:</td><td><input class='inputnum' type='text' id='mmontod2' name='mmontod2' value='0.00' maxlengh='15' size='12'></td></tr>\
		<tr><td>Monto Bs:</td><td><input class='inputnum' type='text' id='mmontob2' name='mmontob2' value='0.00' maxlengh='15' size='12' ></td></tr>\
		<tr><td>Tasa Aplicada</td><td><div id='tasa'></div></td></tr>\
		</table></center><br/><br>";

	var mhtml3 = "<h1>Garantia</h1><br/><center><table><tr><td>Referencia:</td><td><input class='input' type='text' id='mrefe3' name='mrefe3' value='' maxlengh='20' size='20' ></td></tr><tr><td>Fecha:</td><td><input class='input' type='text' id='mfecha3' name='mfecha3' value='<?php echo dbdate_to_human($mfecha); ?>' size='10' /></td></tr><tr><td>Monto:</td><td><input class='inputnum' type='text' id='mmontod3' name='mmontod3' value='0.00' maxlengh='15' size='12'></td></tr><tr><td>Monto Bs:</td><td><input class='inputnum' type='text' id='mmontob3' name='mmontob3' value='0.00' maxlengh='15' size='12' ></td></tr></table></center><br/><br>";
	var mhtml4 = "<h1>Diferencia por Cambio</h1><br/><center><table><tr><td>Referencia:</td><td><input class='input' type='text' id='mrefe4' name='mrefe4' value='' maxlengh='20' size='20' ></td></tr><tr><td>Fecha:</td><td><input class='input' type='text' id='mfecha4' name='mfecha4' value='<?php echo dbdate_to_human($mfecha); ?>' size='10' /></td></tr><tr><td>Monto:</td><td><input class='inputnum' type='text' id='mmontod4' name='mmontod4' value='0.00' maxlengh='15' size='12'></td></tr><tr><td>Monto Bs:</td><td><input class='inputnum' type='text' id='mmontob4' name='mmontob4' value='0.00' maxlengh='15' size='12' ></td></tr></table></center><br/><br>";
	var mhtml5 = "<h1>Hacer un Reintegro</h1><br/><center>\
		<table><tr>\
			<td>Descripcion:</td>\
			<td><input class='input' type='text' id='mdescrip5' name='mdescrip5' value='' maxlengh='40' size='30' ></td>\
		</tr><tr>\
			<td>Fecha:</td>\
			<td><input class='input' type='text' id='mfecha5' name='mfecha5' value='<?php echo dbdate_to_human($mfecha); ?>' size='10' /></td>\
		</tr><tr>\
			<td>Monto:</td>\
			<td><input class='inputnum' type='text' id='mmonto5' name='mmonto5' value='0.00' maxlengh='15' size='15' ></td>\
		</tr><tr>\
			<td>Monto Bs:</td>\
			<td><input class='inputnum' type='text' id='mmontob5' name='mmontob5' value='0.00' maxlengh='15' size='15' ></td>\
		</tr><tr>\
			<td>Tasa Aplicada</td>\
			<td><div id='tasa'></div></td>\
		</tr></table></center><br/><br>";

	var mhtml6 = "<h1>Efectivo o Divisas con percepcion de IGTF</h1><br/><center><table>\
		<tr><td>Forma de Pago:</td><td colspan='2'><?php echo $tarjefe; ?></td></tr>\
		<tr><td>Fecha:</td><td><input    class='input'    type='text' id='mfecha6'  name='mfecha6'  value='<?php echo dbdate_to_human($mfecha); ?>' size='10' /></td><td><b>MONTOS NETOS</b></td>\</tr>\
		<tr><td>Monto:</td><td><input    class='inputnum' type='text' id='mmontod6' name='mmontod6' value='0.00' maxlengh='15' size='12'></td><td style='text-align:right;font-size:12px;'><span id='montoefe' ></span></td></tr>\
		<tr><td>Monto Bs:</td><td><input class='inputnum' type='text' id='mmontob6' name='mmontob6' value='0.00' maxlengh='15' size='12'></td><td style='text-align:right;font-size:12px;'><span id='montoefeb'></span></td></tr>\
		<tr><td>IGTF Bs:</td><td><input  class='inputnum' type='text' id='migtf6'   name='migtf6'   value='0.00' maxlengh='15' size='12'></td><td style='text-align:right;font-size:12px;'><span id='porper'   ></span></td></tr>\
		<tr><td>Tasa Aplicada</td><td><div id='tasa'><?php nformat($mdolar); ?></div></td></tr>\
		</table></center><br/><br>";

	var percep = 0;
	var estados = {
	state0: {
		html : mhtml, 
		position: { width: 700 },
		buttons: { "Transferencia":1, "Efectivo":6, "Tarjeta":2, "Garantia":3, "Ajuste":4, "Reintegro":5, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v==0){ 
				$.prompt.close();
			} else if (v==1) {
				e.preventDefault();
				$.prompt.goToState('state1');
			} else if (v==2){
				e.preventDefault();
				$.prompt.goToState('state2');
			} else if (v==3){
				e.preventDefault();
				$.prompt.goToState('state3');
			} else if (v==4){
				e.preventDefault();
				$.prompt.goToState('state4');
			} else if (v==5){
				e.preventDefault();
				$.prompt.goToState('state5');
			} else if (v==6){
				e.preventDefault();
				$.prompt.goToState('state6');
			}
		}
	},
	state1: {
		html: mhtml1,
		buttons: { "Aplicar": 1, "Volver": -1, "Salir": 0  },
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if ( v == 1 ){
				$.post('<?php echo site_url('hospitalidad/hres/anticipo'); ?>', 
				{ "tipo":"D", "cuenta":f.mcuenta, "tarjeta":f.mncde, "referen":f.mrefe1, "fecha":f.mfecha1, "montob":f.mmontob1, "montod":f.mmontod1, "localiza":localiza })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							alert(json.mensaje);
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("Error al agregar pago 1");
					}
				})
			} else 
				$.prompt.goToState("state0");
			e.preventDefault();
		}
	},	
	state2: {
		html: mhtml2,
		buttons: { "Aplicar": 1, "Volver": -1, "Salir": 0  },
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if ( v == 1 ){
				$.post('<?php echo site_url('hospitalidad/hres/anticipo'); ?>', 
				{	"tipo":"E", "tarjeta":f.mtarjeta,"banco":f.mbanco, "referen":f.mrefe2,	"fecha":f.mfecha2, "montob":f.mmontob2, "montod":f.mmontod2, "localiza":localiza, "cuenta":f.mcuentat })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							alert(json.mensaje);
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro 2");
					}
				})
			} else 
				$.prompt.goToState("state0");
			e.preventDefault();
		}
	},	
	state3: {
		html: mhtml3,
		buttons: { "Aplicar": 1, "Volver": -1, "Salir": 0  },
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if ( v == 1 ){
				$.post('<?php echo site_url('hospitalidad/hres/garantia'); ?>', 
				{ "referen":f.mrefe3, "fecha":f.mfecha3, "montob":f.mmontob3, "montod":f.mmontod3, "localiza":localiza })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							alert("Registro agregado");
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
			} else 
				$.prompt.goToState("state0");
			e.preventDefault();
		}
	},	
	state4: {
		html: mhtml4,
		buttons: { "Aplicar": 1, "Volver": -1, "Salir": 0  },
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if ( v == 1 ){
				$.post('<?php echo site_url('hospitalidad/hres/difc'); ?>', 
				{ "referen":f.refe34,  "montob":f.mmontob4, "montod":f.mmontod4, "localiza":localiza })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							alert("Registro agregado");
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
			} else 
				$.prompt.goToState("state0");
			e.preventDefault();
		}
	},
	state5: {
		html : mhtml5, 
		buttons: { "Aplicar": 1, "Volver": -1, "Salir": 0  },
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				$.post('<?php echo site_url('hospitalidad/hres/reintegro'); ?>', 
				{   "descrip":f.mdescrip5, 
					"fecha":f.mfecha5, 
					"monto":f.mmonto5, 
					"montob":f.mmontob5, 
					"localiza":localiza })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							alert("Reintegro aplicado");
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo aplicar el reintegro");
					}
				})
				$.prompt.goToState('state0');
			} else 
				$.prompt.goToState('state0');
			e.preventDefault();
		}
	},
	state6: {
		html: mhtml6,
		buttons: { "Aplicar": 1, "Volver": -1, "Salir": 0  },
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if ( v == 1 ){
				$.post('<?php echo site_url('hospitalidad/hres/anticipo'); ?>', 
				{ "tipo":"E", "tarjeta":f.mtarjefe, "referen":f.mrefe6, "fecha":f.mfecha6, "montob":f.mmontob6, "montod":f.mmontod6, "localiza":localiza })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							alert(json.mensaje);
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el pago 3");
					}
				})
			} else 
				$.prompt.goToState("state0");
			e.preventDefault();
		}
	}
	};
	$.prompt(estados);
	$("#mfecha1").datepicker({dateFormat:"dd/mm/yy"});
	$("#mfecha2").datepicker({dateFormat:"dd/mm/yy"});
	$("#mfecha3").datepicker({dateFormat:"dd/mm/yy"});
	$("#mfecha5").datepicker({dateFormat:"dd/mm/yy"});
	$("#mfecha6").datepicker({dateFormat:"dd/mm/yy"});

	$("#mmontod1").change(function(){
		var cambio = 0;
		var monto  = Number($("#mmontod1").val());
		var fecha  = $("#mfecha1").val();
		$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+fecha.replace(/\//g, "")+"/oficial", 
		function( data ) {
			var json = JSON.parse(data);
			cambio = json.cambio;
			monto  = roundNumber(monto*cambio,2);
			$("#mmontob1").val(monto);
			$("#tasa").html(cambio);
		});
	});

	$("#mmontob1").change(function(){
		var cambio = 0;
		var monto  = Number($("#mmontob1").val());
		var fecha  = $("#mfecha1").val();
		if(Number($("#mmontod1").val())==0){
			$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+fecha.replace(/\//g, "")+"/oficial", 
			function( data ) {
				var json = JSON.parse(data);
				cambio   = json.cambio;
				monto    = roundNumber(monto/cambio,2);
				$("#mmontod1").val(monto);
				$("#tasa").html(cambio);
			});
		}
	});

	$("#mmontod2").change(function(){
		var cambio = 0;
		var monto  = Number($("#mmontod2").val());
		var fecha  = $("#mfecha2").val();
		$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+fecha.replace(/\//g, "")+"/oficial", 
		function( data ) {
			var json = JSON.parse(data);
			cambio   = json.cambio;
			monto    = roundNumber(monto*cambio,2);
			$("#mmontob2").val(monto);
			$("#tasa").html(cambio);
		});
	});
	$("#mmontob2").change(function(){
		var cambio = 0;
		var monto  = Number($("#mmontob2").val());
		var fecha  = $("#mfecha2").val();
		if(Number($("#mmontod2").val())==0){
			$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+fecha.replace(/\//g, "")+"/oficial", 
			function( data ) {
				var json = JSON.parse(data);
				cambio   = json.cambio;
				monto    = roundNumber(monto/cambio,2);
				$("#mmontod2").val(monto);
				$("#tasa").html(cambio);
			});
		}
	});

	$("#mmontod3").change(function(){
		var cambio = 0;
		var monto  = Number($("#mmontod3").val());
		var fecha  = $("#mfecha3").val();
		$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+fecha.replace(/\//g, "")+"/oficial", 
		function( data ) {
			var json = JSON.parse(data);
			cambio   = json.cambio;
			monto  = roundNumber(monto*cambio,2);
			$("#mmontob3").val(monto);
			$("#tasa").html(cambio);
		});
	});
	$("#mmontob3").change(function(){
		var cambio = 0;
		var monto  = Number($("#mmontob3").val());
		var fecha  = $("#mfecha3").val();
		if(Number($("#mmontod3").val())==0){
			$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+fecha.replace(/\//g, "")+"/oficial", 
			function( data ) {
				var json = JSON.parse(data);
				cambio   = json.cambio;
				monto    = roundNumber(monto/cambio,2);
				$("#mmontod3").val(monto);
				$("#tasa").html(cambio);
			});
		}
	});

	$("#mmontod6").change(function(){
		var cambio = 1;
		var monto  = Number($("#mmontod6").val());
		var fecha  = $("#mfecha6").val();
		$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+fecha.replace(/\//g, "")+"/oficial", 
		function( data ) {
			var json = JSON.parse(data);
			cambio   = json.cambio;
			montoef  = roundNumber(monto*100/(100+percep),2);  // Neto en dolares
			montob   = roundNumber(monto*cambio,2);            // Monto Bs
			montoefb = roundNumber(montob*100/(100+percep),2); // Neto Bs
			igtf     = roundNumber(montob-montoefb,2);
			$("#mmontob6").val(montob);
			$("#montoefe").html(montoef);
			$("#montoefeb").html(montoefb);
			$("#migtf6").val(igtf);
			$("#tasa").html(cambio);
		});
	});

	$("#mmontob6").change(function(){
		var cambio = 0;
		var monto  = Number($("#mmontob6").val());
		var fecha  = $("#mfecha6").val();
		if(Number($("#mmontod6").val())==0){
			$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+fecha.replace(/\//g, "")+"/oficial", 
			function( data ) {
				var json = JSON.parse(data);
				cambio   = json.cambio;
				monto    = roundNumber(monto/cambio,2);
				//console.log('m='+monto+' p='+percep);
				$("#mmontod6").val(monto);
				$("#tasa").html(cambio);
			});
		}
	});

	$("#mmonto5").change(function(){
		var cambio = 0;
		var monto  = Number($("#mmonto5").val());
		var fecha  = $("#mfecha5").val();
		$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+fecha.replace(/\//g, "")+"/oficial", 
		function( data ) {
			var json = JSON.parse(data);
			cambio   = json.cambio;
			monto    = roundNumber(monto*cambio,2);
			$("#mmontob5").val(monto);
			$("#tasa").html(cambio);
		});
	});

	$("#mtarjefe").change(
		function(){
			$.post('<?php echo site_url('ajax/tarjetamoneda'); ?>',{'tipo': this.value},
			function(data){
				moneda = data.moneda;
				percep = Number(data.percep);
				$("#porper").html('<b> '+data.percep+'%</b>');
			},"json");
	});
}


//**********************************************************************
// Editar Reservacion
function editarr(localiza){
	var mhtml = "<h1>Editar Reservacion </h1>\
      <table width='100%'>\
      <tr style='background:#ADD5DC;'><td><b>FECHAS</b></td><td>Permite cambiar las fechas de entrada y salida.</td></tr>\
      <tr style='background:#F7F7F7;'><td><b>HABITACI&Oacute;N</b></td><td>Mueve la reservaci&oacute;n a otra habitaci&oacute;n.</td></tr>\
      <tr style='background:#ADD5DC;'><td><b>EDITAR</b></td><td>Edita los datos de la ficha de la reservaci&oacute;n.</td></tr>\
      <tr style='background:#F7F7F7;'><td><b>ASOCIAR</b></td><td>Asociar otras habitaciones ocupadas o reservadas.</td></tr>\
      <tr style='background:#ADD5DC;'><td><b>DUPLICAR</b></td><td>Duplicar esta reservaci&oacute;n en otra habitaci&oacute;n.</td></tr>\
      </table>";
	
	var mhtml1 = "<h1>Cambiar fechas de Salida y/o Entrada</h1><br/><center><table>\
		<tr><td>Fecha de Llegada (Check IN):</td><td><input class='input' type='text' id='mfechae' name='mfechae' value='<?php echo dbdate_to_human($hres['fecha_in']); ?>' size='10' /></td></tr>\
		<tr><td>Fecha de Salida (Check Out):</td><td><input class='input' type='text' id='mfechas' name='mfechas' value='<?php echo dbdate_to_human($hres['fecha_ou']); ?>' size='10' /></td></tr>\
		<tr><td>Incluir habitaciones asociadas</td><td><input type='checkbox' checked id='msocios' name='msocios' value='S'></td></tr><tr><td colspan='2'>Observaciones:</td></tr>\
		<tr><td colspan='2'><textarea id='mobserva1' name='mobserva1' rows='3' cols='50'></textarea></td></tr></table></center><br/><br>";

	var mhtml3 = "<h1>Cambio de habitaci&oacute;n</h1><br/><center><table>\
		<tr><td>Habitacion: </td><td><?php echo $habita; ?></td></tr>\
		<tr><td colspan='2'>Motivo:</td></tr>\
		<tr><td colspan='2'><textarea id='mobserva3' name='mobserva3' rows='3' cols='50'></textarea></td>\
		</table></center><br/><br>";
	
	var mhtml4 = "<h1>Asociar habitaciones</h1><br/><center><table>\
		<tr><td>Habitacion: </td><td id='habvin'></td></tr>\
		<tr><td colspan='2'>Motivo:</td></tr>\
		<tr><td colspan='2'><textarea id='mobserva4' name='mobserva4' rows='3' cols='50'></textarea></td></tr>\
		</table></center><br/><br>";

	var mhtml5 = "<h1>Asociar habitaciones</h1><br/><center><table>\
		<tr><td>Habitacion: </td><td id='habdes'></td></tr>\
		<tr><td colspan='2'>Motivo:</td></tr>\
		<tr><td colspan='2'><textarea id='mobserva5' name='mobserva5' rows='3' cols='50'></textarea></td></tr>\
		</table></center><br/><br>";

	var estados = {
	state0: {
		html : mhtml, 
		position: { width: 500 },
		buttons: { "Fechas": 1, "Habitacion":3, "Editar":2, "Asociar":4, "Duplicar":5, "Regresar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){
				$.prompt.close();
				window.location.reload();
			} else if (v==1) {
				e.preventDefault();
				$.prompt.goToState('state1');
			} else if (v==2){
				$.prompt.close();
				resemod(<?php echo $hresid; ?>);
			} else if (v==3){
				e.preventDefault();
				$.prompt.goToState('state3');
			} else if (v==4){
				e.preventDefault();
				$.prompt.goToState('state4');
			} else if (v==5){
				e.preventDefault();
				$.prompt.goToState('state5');
			}
		}
	},
	state1: {
		html: mhtml1,
		buttons: { "Aceptar": 1, "Volver": -1, "Salir": 0  },
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if ( v == 1 ){
				$.post('<?php echo site_url('hospitalidad/hres/resefecha'); ?>', 
				{ "observa":f.mobserva1, "fechae":f.mfechae, "fechas":f.mfechas, "localiza":localiza, "socios":f.msocios, "huesped":"N" })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							window.opener.mueve();
							alert(json.mensaje);
							$.prompt.goToState("state0");
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("Error al cambiar la fecha");
					}
				})
			} else 
				$.prompt.goToState("state0");
			e.preventDefault();
		}
	},
	state3: {
		html: mhtml3,
		buttons: { "Aplicar": 1, "Volver": -1, "Salir": 0  },
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if ( v == 1 ){
				$.post('<?php echo site_url('hospitalidad/hres/resehabi'); ?>', 
				{ "habit":f.mhabita, "observa":f.mobserva3, "localiza":localiza, "huesped":"N" })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							window.opener.mueve();
							alert(json.mensaje);
							$.prompt.goToState("state0");
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
			} else 
				$.prompt.goToState("state0");
			e.preventDefault();
		}
	},
	state4: {
		html: mhtml4,
		buttons: { "Aplicar": 1, "Volver": -1, "Salir": 0  },
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if ( v == 1 ){
				$.post('<?php echo site_url('hospitalidad/hres/asocia'); ?>', 
				{ "habit":f.mhabita1, "observa":f.mobserva4, "localiza":localiza, "huesped":"N" })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							window.opener.mueve();
							alert(json.mensaje);
							$.prompt.goToState("state4");
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
			} else 
				$.prompt.goToState("state0");
			e.preventDefault();
		}
	},
	state5: {
		html: mhtml5,
		buttons: { "Aplicar": 1, "Volver": -1, "Salir": 0  },
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if ( v == 1 ){
				$.post('<?php echo site_url('hospitalidad/hres/creayasocia'); ?>', 
				{ "habit":f.mhabita2, "observa":f.mobserva5, "localiza":localiza, "huesped":"N" })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							window.opener.mueve();
							alert(json.mensaje);
							$.prompt.goToState("state5");
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
			} else 
				$.prompt.goToState("state0");
			e.preventDefault();
		}
	}};
	$.prompt(estados);
	$("#mfechae").datepicker({dateFormat:"dd/mm/yy"});
	$("#mfechas").datepicker({dateFormat:"dd/mm/yy"});
	// Busca las vinculables
	$.post('<?php echo site_url('hospitalidad/hres/asociables'); ?>/'+localiza, 
		function(data) {$('#habvin').html(data);});
	$.post('<?php echo site_url('hospitalidad/hres/habides'); ?>/'+localiza, 
		function(data) {$('#habdes').html(data);});

	
}

//**********************************************************************
// Editar Reservacion
function editarh(localiza){
	var mhtml = "<h1>Editar ficha</h1>\
      <table>\
      <tr style='background:#ADD5DC;'><td><b>FECHAS</b>:</td><td>Permite cambiar la fecha de salida.</td></tr>\
      <tr style='background:#F7F7F7;'><td><b>HABITACI&Oacute;N</b>:</td><td>Mudar a los huespedes a otra habitaci&oacute;n.</td></tr>\
      <tr style='background:#ADD5DC;'><td><b>EDITAR</b>:</td><td>Cambiar los datos de la ficha del hu&eacute;sped y de sus acompañantes, asi como la informacion comercial y la empresa patrocinadora.</td></tr>\
      <tr style='background:#F7F7F7;'><td><b>VINCULAR</b>:</td><td>Permite vincular otras habitaciones a la actual, agrup&aacute;ndolas en una sola cuenta para consolidar la facturaci&oacute;n.</td></tr>\
      <tr style='background:#ADD5DC;'><td><b>CANCELAR</b>:</td><td>Salir del men&uacute;.</td></tr>\
      </table>";

	var mhtml1 = "<h1>Cambiar fechas de Salida y/o Entrada</h1><br/><center><table>\
		<tr><td>Fecha de Llegada <span style='color:red;'>(No editable)</span>:</td><td><input class='input' type='text' id='mfechae' name='mfechae' value='<?php echo dbdate_to_human($hres['fecha_in']); ?>' size='10' readonly/></td></tr>\
		<tr><td>Fecha de Salida (Check Out):</td><td><input class='input' type='text' id='mfechas' name='mfechas' value='<?php echo dbdate_to_human($hres['fecha_ou']); ?>' size='10' /></td></tr>\
		<tr><td colspan='2'>Observaciones:</td></tr>\
		<tr><td colspan='2'><textarea id='mobserva1' name='mobserva1' rows='3' cols='50'></textarea></td></tr>\
		</table></center><br/><br/>";

	var mhtml2 = "<h1>Editar datos del cliente</h1><br/><center><table>\
		</tr><tr><td colspan='2'>Observaciones:</td></tr>\
		<tr><td colspan='2'><textarea id='mobserva2' name='mobserva2' rows='3' cols='50'></textarea></td></tr>\
		</table></center><br/><br/>";

	var mhtml3 = "<h1>Cambio de habitacion</h1><br/><center><table>\
		<tr><td>Habitacion: </td><td><?php echo $habita; ?></td></tr>\
		<tr><td colspan='2'>Observaciones:</td></tr>\
		<tr><td colspan='2'><textarea id='mobserva3' name='mobserva3' rows='3' cols='50'></textarea></td></tr>\
		</table></center><br/><br/>";

	var mhtml4 = "<h1>Asociar habitaciones</h1><br/><center><table>\
		<tr><td>Habitacion: </td><td id='habvin'></td></tr>\
		<tr><td colspan='2'>Motivo:</td></tr>\
		<tr><td colspan='2'><textarea id='mobserva4' name='mobserva4' rows='3' cols='50'></textarea></td></tr>\
		</table></center><br/><br/>";

	var estados = {
	state0: {
		html : mhtml, 
		position: { width: 500 },
		buttons: { "Fechas": 1, "Habitacion":3, "Editar":2, "Vincular":4, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){
				$.prompt.close();
			} else if (v==1) {
				e.preventDefault();
				$.prompt.goToState('state1');
			} else if ( v==2){
				$.prompt.close();
				checkin(<?php echo $hresid; ?>);
			} else if ( v==3){
				e.preventDefault();
				$.prompt.goToState('state3');
			} else if ( v==4 ){
				e.preventDefault();
				$.prompt.goToState('state4');
			}
		}
	},
	state1: {
		html: mhtml1,
		buttons: { "Aceptar": 1, "Volver": -1, "Salir": 0  },
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if ( v == 1 ){
				$.post('<?php echo site_url('hospitalidad/hres/resefecha'); ?>', 
				{ "observa":f.mobserva1, "fechae":f.mfechae, "fechas":f.mfechas, "localiza":localiza, "huesped":"S" })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							window.opener.mueve();
							alert(json.mensaje);
							$.prompt.goToState("state0");
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
			} else 
				$.prompt.goToState("state0");
			e.preventDefault();
		}
	},	
	state3: {
		html: mhtml3,
		buttons: { "Aplicar": 1, "Volver": -1, "Salir": 0  },
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if ( v == 1 ){
				$.post('<?php echo site_url('hospitalidad/hres/resehabi'); ?>', 
				{ "habit":f.mhabita, "observa":f.mobserva3, "localiza":localiza, "huesped":"S" })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							window.opener.mueve();
							alert(json.mensaje);
							$.prompt.goToState("state0");
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
			} else 
				$.prompt.goToState("state0");
			e.preventDefault();
		}
	},
	state4: {
		html: mhtml4,
		buttons: { "Aplicar": 1, "Volver": -1, "Salir": 0  },
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if ( v == 1 ){
				$.post('<?php echo site_url('hospitalidad/hres/vincula'); ?>', 
				{ "habit":f.mhabita1, "observa":f.mobserva4, "localiza":localiza, "huesped":"S" })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							window.opener.mueve();
							alert(json.mensaje);
							$.prompt.goToState("state0");
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
			} else 
				$.prompt.goToState("state0");
			e.preventDefault();
		}
	}};
	$.prompt(estados);
	$("#mfechaeX").datepicker({dateFormat:"dd/mm/yy"});
	$("#mfechas").datepicker({dateFormat:"dd/mm/yy"});
	$.post('<?php echo site_url('hospitalidad/hres/vinculables'); ?>/'+localiza, 
		function(data) {$('#habvin').html(data);});
}


//**********************************************************************
// Editar Reservacion
function fusiona(id){
	var mhtml = "<h1>Traer cuenta de la habitaci&oacute;n </h1><center>\
	<p style='background:#ADD5DC;font-size:12pt;'><b>Seleccione la habitaci&oacute;n cuyos cargos desea fusionar a la actual, una vez fusionada quedar&aacute; desocupada (checkout).</p>\
	<table>\
	<tr><td>Habitaci&oacute;n: </td><td><?php echo $habio; ?></td></tr>\
	<tr><td colspan='2'>Observaciones:</td></tr>\
	<tr><td colspan='2'><textarea id='mobserv' name='mobserv' rows='3' cols='50'></textarea></td></tr>\
	</table></center><br/><br>";
	var estados = {
	state0: {
		html : mhtml, 
		position: { width: 500 },
		buttons: { "Aceptar": 1, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				e.preventDefault();
				$.post('<?php echo site_url('hospitalidad/hres/fusiona'); ?>', 
				{  "observa":f.observ, "mhabio":f.mhabio, "idhres":id })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							alert("Registro agregado");
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo completar la operacion");
					}
				})
				$.prompt.goToState('state1');
			}
		}
	}};
	$.prompt(estados);

}


//**********************************************************************
// Nota de Credito
function ncredito(id,tota,totab){
	var mhtml1 = "<h1>Aplicar Nota de Cr&eacute;dito</h1><br/><center><table><tr><td>Descripcion:</td><td><input class='input' type='text' id='mdescrip' name='mdescrip' value='' maxlengh='40' size='30' ></td></tr><tr><td>Fecha:</td><td><input class='input' type='text' id='mfecha' name='mfecha' value='<?php echo dbdate_to_human($mfecha); ?>' size='10' /></td></tr><tr><td>Monto $:</td><td><input class='inputnum' type='text' id='mmonto' name='mmonto' value='0.00' maxlengh='15' size='15' ></td></tr><tr><td>Monto Bs:</td><td><input class='inputnum' type='text' id='mmontob' name='mmontob' value='0.00' maxlengh='15' size='15' ></td></tr><tr><td>Tasa Aplicada</td><td><div id='tasa'></div></td></tr></table></center><br/><br>";
	var estados = {
	state0: {
		html : mhtml1, 
		position: { width: 500 },
		buttons: { "Guardar": 1, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				e.preventDefault();
				$.post('<?php echo site_url('hospitalidad/hres/ncredito'); ?>', 
				{  "descrip":f.mdescrip, "fecha":f.mfecha, "monto":f.mmonto, "montob":f.mmontob, "id":id })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							alert("Registro agregado");
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
				$.prompt.goToState('state1');
			}
		}
	}};

	$.prompt(estados);
	$("#mmonto").val(tota);
	$("#mmontob").val(totab);
	$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
	$("#mmonto").change(function(){
		var cambio = roundNumber(totab/tota,2);
		var monto  = Number($("#mmonto").val());
		var fecha  = $("#mfecha").val();
		monto      = roundNumber(monto*cambio,2);
		$("#mmontob").val(monto);
		$("#tasa").html(cambio);

	});

}

//**********************************************************************
// Confirmar habitacion
function confirma(localiza){
	var estados = {
	state0: {
		html : "<h1>Cambiar estatus a Confirmada?</h1><br>", 
		position: { width: 500 },
		buttons: { "Confirmar": 1, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				$.post('<?php echo site_url('hospitalidad/hres/confirma'); ?>', 
				{  "localiza":localiza })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							window.opener.mueve();
							alert(json.mensaje);
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo cambiar el estatus");
					}
				})
			}
		}
	}};
	$.prompt(estados);
	$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
}

//**********************************************************************
// Eliminar asociacion
function deasoc(id){
	var mhtml1 = "<h1>Eliminar Asociacion</h1><br/><center><table><tr><td>Descripcion:</td><td><input class='input' type='text' id='mdescrip1' name='mdescrip1' value='Elimina Asociacion' maxlengh='40' size='30' ></td></tr></table></center><br/><br>";
	var easoc = {
	state0: {
		html : mhtml1, 
		position: { width: 500 },
		buttons: { "Proceder": 1, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				e.preventDefault();
				$.post('<?php echo site_url('hospitalidad/hres/desasoc'); ?>', 
				{  'descrip':f.mdescrip, 'id':id })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == 'A'){
							alert(json.mensaje);
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo completar la operacion");
					}
				})
				$.prompt.goToState('state1');
			}
		}
	}};
	$.prompt(easoc);
}

//**********************************************************************
// Tarifa
function tarifa(id){
	var estados = {
	state0: {
		html : "<h1>Cambiar Tarifa?</h1>Lista Aplicada: <?php echo $lista; ?> <br><center>Tarifa: <?php echo $tarifa; ?> <center>", 
		position: { width: 500 },
		buttons: { "Cambiar": 1, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				$.post('<?php echo site_url('hospitalidad/hres/tarifa'); ?>', 
				{  "id":id, "tarifa":f.mtarifa })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							alert("Estatus Cambiado");
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo cambiar el estatus");
					}
				})
			}
		}
	}};
	$.prompt(estados);
	$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
}


//**********************************************************************
// Reintegro
function reintegro(localiza){
	var mhtml1 = "<h1>Otorgar un Reintegro</h1><br/><center><table><tr><td>Descripcion:</td><td><input class='input' type='text' id='mdescrip' name='mdescrip' value='' maxlengh='40' size='30' ></td></tr><tr><td>Fecha:</td><td><input class='input' type='text' id='mfecha' name='mfecha' value='<?php echo dbdate_to_human($mfecha); ?>' size='10' /></td></tr><tr><td>Monto:</td><td><input class='inputnum' type='text' id='mmonto' name='mmonto' value='0.00' maxlengh='15' size='15' ></td></tr><tr><td>Monto Bs:</td><td><input class='inputnum' type='text' id='mmontob' name='mmontob' value='0.00' maxlengh='15' size='15' ></td></tr><tr><td>Tasa Aplicada</td><td><div id='tasa'></div></td></tr></table></center><br/><br>";
	var estados = {
	state0: {
		html : mhtml1, 
		position: { width: 500 },
		buttons: { "Guardar": 1, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				e.preventDefault();
				$.post('<?php echo site_url('hospitalidad/hres/reintegro'); ?>', 
				{  "descrip":f.mdescrip, "fecha":f.mfecha, "monto":f.mmonto, "montob":f.mmontob, "localiza":localiza })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							alert("Registro agregado");
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
				$.prompt.goToState('state1');
			}
		}
	}};
	$.prompt(estados);
	$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
	$("#mmonto").change(function(){
		var cambio = 0;
		var monto  = Number($("#mmonto").val());
		var fecha  = $("#mfecha").val();
		$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+fecha.replace(/\//g, "")+"/oficial", 
		function( data ) {
			var json = JSON.parse(data);
			cambio   = json.cambio;
			monto    = roundNumber(monto*cambio,2);
			$("#mmontob").val(monto);
			$("#tasa").html(cambio);
		});
	});
}

function rgarantia(id){
	var mhtml1 = "<h1>Reintegro Garantia</h1><br/><center><table><tr><td>Descripcion:</td><td><input class='input' type='text' id='mdescrip' name='mdescrip' value='DEVOLUCION DE GARANTIA' maxlengh='40' size='30' ></td></tr><tr><td>Fecha:</td><td><input class='input' type='text' id='mfecha' name='mfecha' value='<?php echo dbdate_to_human($mfecha); ?>' size='10' /></td></tr><td>Tasa Aplicada</td><td><div id='tasa'></div></td></tr></table></center><br/><br>";
	var estados = {
	state0: {
		html : mhtml1, 
		position: { width: 500 },
		buttons: { "Guardar": 1, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				e.preventDefault();
				$.post('<?php echo site_url('hospitalidad/hres/rgarantia'); ?>', 
				{  'descrip':f.mdescrip, 'fecha':f.mfecha, 'hconid':id })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == 'A'){
							alert("Registro agregado");
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
				$.prompt.goToState('state1');
			}
		}
	}};
	$.prompt(estados);
	$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
	$("#mmonto").change(function(){
		var cambio = 0;
		var monto  = Number($("#mmonto").val());
		var fecha  = $("#mfecha").val();
		$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+fecha.replace(/\//g, "")+"/oficial", 
		function( data ) {
			var json = JSON.parse(data);
			cambio   = json.cambio;
			monto    = roundNumber(monto*cambio,2);
			$("#mmontob").val(monto);
			$("#tasa").html(cambio);
		});
	});
}

function rdifc(id){
	var mhtml1 = "<h1>Eliminar ajuste</h1><br/><center><table><tr><td>Descripcion:</td><td><input class='input' type='text' id='mdescrip1' name='mdescrip1' value='Eliminar diferenca' maxlengh='40' size='30' ></td></tr></table></center><br/><br>";
	var difec = {
	state0: {
		html : mhtml1, 
		position: { width: 500 },
		buttons: { "Guardar": 1, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				e.preventDefault();
				$.post('<?php echo site_url('hospitalidad/hres/rdifc'); ?>', 
				{  'descrip':f.mdescrip, 'hconid':id })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == 'A'){
							alert("Registro agregado");
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
				$.prompt.goToState('state1');
			}
		}
	}};
	$.prompt(difec);
}


function rncre(id){
	var mhtml1 = "<h1>Eliminar credito</h1><br/><center><table><tr><td>Descripcion:</td><td><input class='input' type='text' id='mdescrip1' name='mdescrip1' value='Eliminar credito' maxlengh='40' size='30' ></td></tr></table></center><br/><br>";
	var difec = {
	state0: {
		html : mhtml1, 
		position: { width: 500 },
		buttons: { "Guardar": 1, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				e.preventDefault();
				$.post('<?php echo site_url('hospitalidad/hres/rncre'); ?>', 
				{  'descrip':f.mdescrip, 'hconid':id })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == 'A'){
							alert("Registro agregado");
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
				$.prompt.goToState('state1');
			}
		}
	}};
	$.prompt(difec);
}


function cargo(localiza){
<?php if($menude=='R'){ ?>
	var mhtml = "<h1>Cargos?</h1>\
	 <table>\
     <tr style='background:#ADD5DC;'><td><b>CARGOS SIMPLES</b>:</td><td>Cargos simples a la cuenta, por ejemplo cargo por cama adicional, caja fuerte, etc.</td></tr>\
     </table>";
<?php } else { ?>
	var mhtml = "<h1>Cargos?</h1>\
	 <table>\
     <tr style='background:#ADD5DC;'><td><b>CARGOS SIMPLES</b>:</td><td>Cargos simples a la cuenta, por ejemplo cargo por cama adicional, caja fuerte, etc.</td></tr>\
     <tr style='background:#F7F7F7;'><td><b>CARGOS COMPUESTOS</b>:</td><td>Cargos compuestos por items. </td></tr>\
     </table>";
<?php } ?>

	mhtml1 = "<h1>Cargo Simple</h1>\
		<p style='background:#ADD5DC;font-size:12pt;'>Selecciones un cargo de la lista, coloque una descripci&oacute;n, la fecha y el monto en Bs y <?php echo $monemas; ?>, para agregarla a la cuenta.</p>\
		<center><table>";
<?php if($menude=='R'){ ?>
		mhtml1 += "<tr><td>Cargo: </td><td><?php echo $crecer; ?></td></tr>";
<?php } else { ?>
		mhtml1 += "<tr><td>Cargo: </td><td><?php echo $cargos; ?></td></tr>";
<?php } ?>
	mhtml1 += "<tr><td>Descripcion:</td><td><input class='input' type='text' id='mdescrip' name='mdescrip' value='' maxlengh='40' size='30' ></td></tr>\
		<tr><td>Fecha:</td><td><input class='input' type='text' id='mfecha' name='mfecha' value='<?php echo dbdate_to_human($mfecha); ?>' size='10' /></td></tr>\
		<tr><td>Monto $:</td><td><input class='inputnum' type='text' id='mmonto' name='mmonto' value='0.00' maxlengh='15' size='15' ></td></tr>\
		<tr><td>Monto Bs:</td><td><input class='inputnum' type='text' id='mmontob' name='mmontob' value='0.00' maxlengh='15' size='15' ></td></tr>\
		<tr><td>Tasa Aplicada</td><td><div id='tasa'></div></td></tr>\
		</table></center><br/><br>";

	var mhtml2 = "<h1>Cargo Compuesto</h1>\
		<p style='background:#ADD5DC;font-size:12pt;'>Seleccione el grupo de Cargo.</p>\
		<center><table>\
		<tr><td>Cargo: </td><td><?php echo $cgrupo; ?></td></tr>\
		</table></center><br/><br>";

	var estados = {
	state0: {
		html : mhtml, 
		position: { width: 500 },
<?php if($menude=='R'){ ?>
		buttons: { "Cargo simple": 1, "Cancelar": 0 },
<?php } else { ?>
		buttons: { "Cargo simple": 1, "Cargo Compuesto": 2, "Cancelar": 0 },
<?php } ?>
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				e.preventDefault();
				$.prompt.goToState('state1');
			} else if (v==2){
				e.preventDefault();
				$.prompt.goToState('state2');
			}
		}
	},
	state1: {
		html : mhtml1, 
		position: { width: 500 },
		buttons: { "Guardar": 1, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				e.preventDefault();
				$.post('<?php echo site_url('hospitalidad/hres/cargo'); ?>', 
				{  "descrip":f.mdescrip, "cargo":f.mcargo, "fecha":f.mfecha, "monto":f.mmonto, "montob":f.mmontob, "localiza":localiza })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							alert("Registro agregado");
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
				$.prompt.goToState('state1');
			}
		}
	},
	state2: {
		html : mhtml2, 
		position: { width: 500 },
		buttons: { "Guardar": 1, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				e.preventDefault();
				window.open('<?php echo site_url('hospitalidad/hres/cargocomp'); ?>'+'/'+f.mgrupo+'/'+localiza, '_blank', 'width=480,height=620,scrollbars=yes,status=yes,resizable=yes');
				$.prompt.close();
			}
		}
	}
	};
	$.prompt(estados);
	$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
	$("#mmonto").change(function(){
		var cambio = 0;
		var monto  = Number($("#mmonto").val());
		var fecha  = $("#mfecha").val();
		$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+fecha.replace(/\//g, "")+"/oficial", 
		function( data ) {
			var json = JSON.parse(data);
			cambio   = json.cambio;
			monto    = roundNumber(monto*cambio,2);
			$("#mmontob").val(monto);
			$("#tasa").html(cambio);
		});
	});
}

function salida(id,sale){
	$.post('<?php echo site_url('hospitalidad/hres/checkout'); ?>', 
	{ "id":id, 'sale':sale, 'nota':'N' })
	.done(function(data){
		try{
			var json = JSON.parse(data);
			if(json.status == "A"){
				$.post('<?php echo site_url('ventas/sfac/creafromhres/N')."/"; ?>'+json.snte+'/insert')
				.done(
					function(data){
						if( isJSON(data) ){
							var json1 = JSON.parse(data);
							if(json1.status == "A"){
								window.open('<?php echo site_url('ventas/sfac/dataprint/modify'); ?>'+'/'+json1.pk.id, '_blank', 'width=400,height=420,scrollbars=yes,status=yes,resizable=yes');
								window.opener.mueve();
								window.close();
								return true;
							} else if(json1.status == "C"){
								alert(json1.mensaje);
								window.opener.mueve();
								window.close();
								return true;
							}else{
								apprise(json1.mensaje);
							}
						} else {
							$("#fedita").html(data);
							$("#fedita").dialog( "open" );
						}
					});
			}else{
				alert(json.mensaje);
			}
		}catch(e){
			alert("No se pudo hacer el checkout");
		}
	})
}



function cargon(localiza){
	var mhtml1 = "<h1>Aplicar Cargo</h1>\
		<p style='background:#ADD5DC;font-size:12pt;'>Selecciones un cargo de la lista, coloque una descripci&oacute;n, la fecha y el monto en Bs y <?php echo $monemas; ?> $, para agregarla a la cuenta.</p>\
		<center><table>\
		<tr><td>Cargo: </td><td><?php echo $cargos; ?></td></tr>\
		<tr><td>Descripcion:</td><td><input class='input' type='text' id='mdescrip' name='mdescrip' value='' maxlengh='40' size='30' ></td></tr>\
		<tr><td>Fecha:</td><td><input class='input' type='text' id='mfecha' name='mfecha' value='<?php echo dbdate_to_human($mfecha); ?>' size='10' /></td></tr>\
		<tr><td>Monto $:</td><td><input class='inputnum' type='text' id='mmonto' name='mmonto' value='0.00' maxlengh='15' size='15' ></td></tr>\
		<tr><td>Monto Bs:</td><td><input class='inputnum' type='text' id='mmontob' name='mmontob' value='0.00' maxlengh='15' size='15' ></td></tr>\
		<tr><td>Tasa Aplicada</td><td><div id='tasa'></div></td></tr>\
		</table></center><br/><br>";

	var estados = {
	state0: {
		html : mhtml1, 
		position: { width: 500 },
		buttons: { "Guardar": 1, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				e.preventDefault();
				$.post('<?php echo site_url('hospitalidad/hres/cargo'); ?>', 
				{  "descrip":f.mdescrip, "cargo":f.mcargo, "fecha":f.mfecha, "monto":f.mmonto, "montob":f.mmontob, "localiza":localiza })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							alert("Registro agregado");
							window.location.reload();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo agregar el registro");
					}
				})
				$.prompt.goToState('state1');
			}
		}
	}};
	$.prompt(estados);
	$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
	$("#mmonto").change(function(){
		var cambio = 0;
		var monto  = Number($("#mmonto").val());
		var fecha  = $("#mfecha").val();
		$.post( "<?php echo site_url('ajax/tasafecha'); ?>/"+fecha.replace(/\//g, "")+"/oficial", 
		function( data ) {
			var json = JSON.parse(data);
			cambio   = json.cambio;
			monto    = roundNumber(monto*cambio,2);
			$("#mmontob").val(monto);
			$("#tasa").html(cambio);
		});
	});
}


function trascargo(localiza){
	var mhtml = "<h1>Traslado de Cargos<h1>\
	<p style='background:#ADD5DC;font-size:12pt;'><b><b>Esta opcion permite enviar los cargos seleccionados a la cuenta de la habitaci&oacute;n elegida.</p><table>\
	<tr><td>Habitacion:</td><td><?php echo $habio; ?></td></tr>\
	<tr><td colspan='2'>Observaciones:</td></tr><tr><td colspan='2'><textarea id='mobserva5' name='mobserva5' rows='3' cols='50'></textarea></td></tr></table>";
	$.prompt(mhtml,{
		position: { width: 500 },
		buttons: { Trasladar: true, Cancelar: false },
		submit: function(e,v,m,f){
			if(v){
				$.post('<?php echo site_url('hospitalidad/hres/trascargo'); ?>', 
				{ "observa":f.mobserva5, "localiza":localiza, "huesped":"N", "habit":f.mhabio })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							window.opener.mueve();
							alert(json.mensaje);
							$.prompt.goToState("state0");
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("Error al trasladar");
					}
				})			
			}
		}
	});	
}

function reservar(habi,dia){
	$.post("<?php echo site_url('hospitalidad/hres/dataedit/create'); ?>/"+habi+"/"+dia, 
		function(data){
			$("#fedita").html(data);
			$("#fedita").dialog("option", "width", 650 );
			$("#fedita").dialog("option", "height", 450 );
			$("#fedita").dialog("open");
	});
}

function resemod(id){
	$.post("<?php echo site_url('hospitalidad/hres/dataedit/modify'); ?>/"+id, 
		function(data){
			$("#fedita").html(data);
			$("#fedita").dialog("option", "width", 750 );
			$("#fedita").dialog("option", "height",500 );
			$("#fedita").dialog("open");
	});
}

function checkin(id){
	$.post("<?php echo site_url('hospitalidad/hres/checkin/modify/'); ?>/"+id,
		function(data){
			$("#fedita").html(data);
			$("#fedita").dialog("option", "width", 770 );
			$("#fedita").dialog("option", "height", 550 );
			$("#fedita").dialog("open");
	});
}

function early(id){
	$.post("<?php echo site_url('hospitalidad/hres/checkin/modify/'); ?>/"+id,
		function(data){
			$("#fedita").html(data);
			$("#fedita").dialog("option", "width", 770 );
			$("#fedita").dialog("option", "height", 550 );
			$("#fedita").dialog("open");
	});
}


function imprihues(id){
	var r = confirm("Imprimir Tarjeta?");
	if (r == true){
		window.open("<?php echo site_url('formatos/ver/CHECKIN'); ?>/"+id, '_blank', 'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)');
	};
}

function imprires(id){
	$.prompt('<h1>Imprimir</h1>', {
		buttons: { Tarjeta: 1, Presupuesto:2, Cancelar: false },
		submit: function(e,v,m,f){
			if(v==1){
				window.open("<?php echo site_url('formatos/ver/RESERVA'); ?>/"+id, '_blank', 'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)');
			} else if (v==2){
				window.open("<?php echo site_url('formatos/ver/RESPRESU'); ?>/"+id, '_blank', 'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)');
			} 
		}
	});	

}

function impriabo(id){
	window.open("<?php echo site_url('formatos/ver/HCONABO'); ?>/"+id, '_blank', 'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)');
}

function impriedo(localiza){
	window.open("<?php echo site_url('reportes/ver/HCONEDO'); ?>/"+localiza, '_blank', 'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)');
}

function refresca(){
	window.location.reload();
}

function imprinco(id){
	$.prompt('<h1>Nota de consumo de Restaurante</h1>', {
		buttons: { Imprimir: 1, Reversar: 2, Cancelar: 0 },
		submit: function(e,v,m,f){
			if(v==1){
				window.open("<?php echo site_url('formatos/ver/SNTE'); ?>/"+id+"/N", '_blank', 'width=600,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)');
			} else if (v==2) {
				$.post("<?php echo site_url('hospitalidad/hres/reversfac'); ?>/"+id, 
				function(data){
					alert( "Resultado: " + data );
					window.location.reload();
				});
			}
		}
	});	
}

function cargodiario(){
	$.prompt('<h1>Ejecutar Cargo del Dia</h1>', {
		buttons: { Proceder: true, Cancelar: false },
		submit: function(e,v,m,f){
			if(v){
				$.post( "<?php echo site_url('hospitalidad/hres/cargodiario'); ?>", function( data ) {
					alert( "Resultado: " + data );
				});
			}
		}
	});	
}

function menuhues(id){
	//alert('Menu de Huesped');
	window.location.href = '<?php echo site_url("hospitalidad/frontdesk/menuhues") ?>/'+id;
}

function menures(id){
	alert('Menu de Reservado');
}

function checkout(id){
	var mhtml1 = "<h1>Como se va a facturar el checkout?</h1>\
	<table>\
	<tr style='background:#ADD5DC;'><td><b>FACTURAR TODO Y SALIR</b>:</td><td>Facturaci&oacute;n final, con desocupaci&oacute;n de habitaci&oacute;n (checkout)</td></tr>\
	<tr style='background:#F7F7F7;'><td><b>FACTURA PARCIAL</b>:</td><td>Factura solo los items seleccionados de forma parcial a nombre de la compa&ntilde;ia/persona pagadora \"<b style='color:red;'><?php echo $pnombre;?></b>\". La habitaci&oacute;n sigue ocupada.</td></tr>\
<?php if($hnombre != $pnombre){?>
	<tr style='background:#F7F7F7;'><td><b>FACTURA PARCIAL HUESPED</b>:</td><td>Factura solo los items seleccionados parcial a nombre del huesped \"<b style='color:red;'><?php echo $hnombre;?></b>\". La habitaci&oacute;n sigue ocupada.</td></tr>\
<?php } ?>
	<tr style='background:#ADD5DC;'><td><b>NOTA DE CONSUMO</b>:</td><td>Para dar salida a las habitaciones complementarias y las habitaciones cuyo pago debe ser establecido posteriormente.</td></tr>\
	</table>";

	var estados = {
	state0: {
		html : mhtml1, 
		position: { width: 700 },
<?php if($hnombre != $pnombre){?>
		buttons: { "Facturar Todo": 1, "Factura parcial":3, "Factura parcial huesped":4, "Enviar a N/Consumo ": 2, "Cancelar": 0 },
<?php } else { ?>
		buttons: { "Facturar Todo": 1, "Factura parcial":3, "Enviar a N/Consumo ": 2, "Cancelar": 0 },
<?php } ?>
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				e.preventDefault();
				salida(id,'S');
				$.prompt.goToState('state1');
			} else if (v==2){
				e.preventDefault();
				$.post('<?php echo site_url('hospitalidad/hres/checkout'); ?>', 
				{ 'id':id, 'sale':'S', 'nota':'S' })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							window.opener.mueve();
							alert('Habitacion enviada a nota de consumo');
							window.close();
							return true;
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo hacer el checkout");
					}
				})
				$.prompt.goToState('state1');
			} else if (v==3){
				e.preventDefault();
				salida(id,'N');
				$.prompt.goToState('state1');
			} else if (v==4){
				e.preventDefault();
				salida(id,'H');
				$.prompt.goToState('state1');
			}
		}
	}};
	$.prompt(estados);
	$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
}

//**********************************************************************
function salida(id,sale){
	$.post('<?php echo site_url('hospitalidad/hres/checkout'); ?>', 
	{ "id":id, 'sale':sale, 'nota':'N' })
	.done(function(data){
		try{
			var json = JSON.parse(data);
			if(json.status == "A"){
				$.post('<?php echo site_url('ventas/sfac/creafromhres/N')."/"; ?>'+json.snte+'/insert')
				.done(
					function(data){
						if( isJSON(data) ){
							var json1 = JSON.parse(data);
							if(json1.status == "A"){
								window.open('<?php echo site_url('ventas/sfac/dataprint/modify'); ?>'+'/'+json1.pk.id, '_blank', 'width=400,height=420,scrollbars=yes,status=yes,resizable=yes');
								window.opener.mueve();
								window.close();
								return true;
							} else if(json1.status == "C"){
								alert(json1.mensaje);
								window.opener.mueve();
								window.close();
								return true;
							}else{
								apprise(json1.mensaje);
							}
						} else {
							$("#fedita").html(data);
							$("#fedita").dialog( "open" );
						}
					});
			}else{
				alert(json.mensaje);
			}
		}catch(e){
			alert("No se pudo hacer el checkout");
		}
	})
}


//**********************************************************************
function cerrarr(id){
	$.post('<?php echo site_url('hospitalidad/hres/cerrarr'); ?>', 
	{ "id":id, 'sale':'S', 'nota':'N' })
	.done(function(data){
		try{
			var json = JSON.parse(data);
			if(json.status == "A"){
				$.post('<?php echo site_url('ventas/sfac/creafromhres/N')."/"; ?>'+json.snte+'/insert')
				.done(
					function(data){
						if( isJSON(data) ){
							var json1 = JSON.parse(data);
							if(json1.status == "A"){
								window.open('<?php echo site_url('ventas/sfac/dataprint/modify'); ?>'+'/'+json1.pk.id, '_blank', 'width=400,height=420,scrollbars=yes,status=yes,resizable=yes');
								window.opener.mueve();
								window.close();
								return true;
							} else if(json1.status == "C"){
								alert(json1.mensaje);
								window.opener.mueve();
								window.close();
								return true;
							}else{
								apprise(json1.mensaje);
							}
						} else {
							$("#fedita").html(data);
							$("#fedita").dialog( "open" );
						}
					});
			}else{
				alert(json.mensaje);
			}
		}catch(e){
			alert("No se pudo hacer la factura");
		}
	})
}


//******************************************************************
function eliminar(id){
	var confirma = "<?php echo $hres['confirma']; ?>";
	var cierre = {
	state0: {
		html : "<h1>Eliminar Reservacion?</h1><br>Motivo u observaciones:<br><textarea id='meliobs' name='meliobs' rows='3' cols='65'></textarea>", 
		position: { width: 500 },
		buttons: { "Eliminar": 1, "Cancelar": 0 },
		focus: 1,
		submit: function(e,v,m,f){
			if ( v == 0){ 
				$.prompt.close();
			} else if (v==1) {
				$.post('<?php echo site_url('hospitalidad/hres/eliminar'); ?>', 
				{  "hresid": "<?php echo $hresid; ?>", "eliobs":f.meliobs })
				.done(function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							alert("Reservacion eliminada");
							window.opener.mueve();
							window.close();
						}else{
							alert(json.mensaje);
						}
					}catch(e){
						alert("No se pudo eliminar");
					}
				})
			}
		}
	}};
	$.prompt(cierre);
}

function marcahcon(id){
	$.post("<?php echo site_url('hospitalidad/hres/marcahcon'); ?>/"+id);
}

</script>

</head>
<body>
<?php if ( $target != 'dialogo' ) {?>
<div id='encabe'>
<?php if (isset($title)) { ?>
<table width="98%">
	<tr>
		<td><?php echo $title ?></td>
		<td align="right" width="40"><?php echo image('cerrar.png','Cerrar Ventana',array('onclick'=>'window.close()','height'=>'20')); ?></td>
	</tr>
</table>
<?php }; ?>
</div>
<?php
}
if(isset($menusup)) echo '<div id="smenu">'.$menusup.'</div>';
?>

<div id='contenido' >
	<table width="100%" border="0" align="center">
		<tr>
			<td width='40%' valign='top'>
				<?php if (isset($content)) echo $content; ?>
			</td>
			<td valign="top">
				<div id='dvdetalle' style='overflow:auto;border: 1px solid #0B3861;background: #FAFAFA;height:450px;width:100%;'>
				<?php if (isset($detalle)) echo $detalle; ?>
				</div>
			</td>
		</tr>
	</table>
</div>
<div class="footer">
	<!--p>Tiempo de la consulta {elapsed_time} seg | Proteo ERP </p-->
</div>
<?php if (isset($extras)) echo $extras; ?>
<div id='fedita' title='Agregar/Editar Registro'></div>

<div id="displayBox" style="display:none" ><p>Disculpe por la espera.....</p><img  src="/proteoerp/images/doggydig.gif" width="131px" height="79px"/></div>

<?php //print_r($rack);  
// Estado de cuenta por tipo de cargo
// NCRED al cambio del mov originario
// Enviar cargos a otra habitacion
// Facturar por cargos


?>
</body>
</html>
