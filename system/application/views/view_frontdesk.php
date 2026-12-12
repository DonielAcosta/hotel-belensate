<!doctype html>
<html lang="es">
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" />
<title>ProteoERP<?php if(isset($title)) echo ':'.preg_replace('/<[^>]*>/', '', $title); ?></title>
<link rel="shortcut icon" href="<?php echo site_url('images/favicon.ico'); ?>" type="image/x-icon"/>
<link rel="icon" href="<?php echo site_url('images/favicon.ico'); ?>" type="image/x-icon"/>

<?php
echo styledi('rapyd.css');
echo styledi('ventanas.css');
?>

<?php
echo "\n<!-- JQUERY -->\n";
echo script('jquery-min.js');
echo script('jquery-migrate-min.js');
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

echo style("ventanas.css");
if (isset($style))  echo $style;
if (!isset($target)) $target='popu';
?>
<style type="text/css">
	div.dataTables_wrapper {
        width: 1050px;
        margin: 0 auto;
    }
   .tooltip{position: absolute;color: #FFFFFF;border-radius:5px;font-family: "Lucida Grande", Lucida, Verdana, sans-serif;font-weight: bold;padding: 10px;margin-top: -10px;margin-left: 10px;z-index: 3;display: none;background-color: #B45F04;}
</style>

<?php if(!isset($tabla)) $tabla='';    ?>
<?php if(isset($head))   echo $head;   ?>
<?php if(isset($script)) echo $script; ?>


<script type="text/javascript">
$(document).ready(function() {
    $('#track').DataTable( {
        "scrollY": 550,
        "scrollX": true,
		"searching": false,
        "paging": false,
        "bInfo" : false,
        "ordering": false
    });

	$("#target").on( "contextmenu", function() {
		alert( "Handler for `contextmenu` called." );
	});

	$("#fedita").dialog({
		autoOpen:false,
		height:400,
		width:600,
		modal:true,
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
								mueve();
								window.open('<?php echo site_url("hospitalidad/frontdesk/menures"); ?>/'+json.pk.id, '_blank', 'width=900, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)');
								//window.location.reload();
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

function limpiaha(habi){
	$.prompt('<h1>Marcar como limpia la habitacion '+habi+'</h1>', {
		buttons: { Proceder: true, Cancelar: false },
		submit: function(e,v,m,f){
			if(v){
				$.post("<?php echo site_url('hospitalidad/hres/limpia'); ?>/"+habi, function(data){
					alert( "Resultado: " + data );
					mueve();
				});
			}
		}
	});	
}

function reservar(habi,dia){
	$.post("<?php echo site_url('hospitalidad/hres/dataedit/create'); ?>/"+habi+"/"+dia, 
		function(data){
			$("#fedita").html(data);
			$("#fedita").dialog("option", "width", 700 );
			$("#fedita").dialog("option", "height", 500 );
			$("#fedita").dialog("open");
	});
}


function checkin(id){
	$.post("<?php echo site_url('hospitalidad/hres/checkin/modify/'); ?>/"+id,
		function(data){
			$("#fedita").html(data);
			$("#fedita").dialog("option", "width", 700 );
			$("#fedita").dialog("option", "height", 550 );
			$("#fedita").dialog("open");
	});
}

function walkin(habi,dia){
	$.prompt('<h1>Tipo de operacion</h1>', {
		buttons: { Walkin: 1, Reservar: 2, Cancelar:false },
		submit: function(e,v,m,f){
			if(v==1){
				$.post("<?php echo site_url('hospitalidad/hres/walkin'); ?>/"+habi+"/"+dia+"/create", 
					function(data){
						$("#fedita").html(data);
						$("#fedita").dialog("option", "width", 750 );
						$("#fedita").dialog("option", "height", 550 );
						$("#fedita").dialog("open");
				});
			} else if(v==2){
				$.post("<?php echo site_url('hospitalidad/hres/dataedit/create'); ?>/"+habi+"/"+dia, 
					function(data){
						$("#fedita").html(data);
						$("#fedita").dialog("option", "width", 700 );
						$("#fedita").dialog("option", "height", 500 );
						$("#fedita").dialog("open");
				});
			} 
		}
	});	
}


function refresca(){
	mueve();
}

function cargodiario(){
	$.prompt('<h1>Ejecutar Cargo del Dia</h1>', {
		buttons: { Proceder: true, Cancelar: false },
		submit: function(e,v,m,f){
			if(v){
				$.post( "<?php echo site_url('hospitalidad/hres/cargodiario'); ?>", function( data ) {
					alert( "Resultado: " + data );
					window.location.reload();
				});
			}
		}
	});	
}

function listados(){
	window.open('<?php echo site_url("reportes/index/frontd"); ?>/', '_blank', 'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-100), screeny=((screen.availWidth/2)-100)');
}

function cierre(){
	window.open('<?php echo site_url("/ventas/rcaj/precierreh/"); ?>/', '_blank', 'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-100), screeny=((screen.availWidth/2)-100)');
}

function menuhues(id){
	window.open('<?php echo site_url("hospitalidad/frontdesk/menuhues"); ?>/'+id, '_blank', 'width=1200, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-100), screeny=((screen.availWidth/2)-100)');
}

function menures(id){
	//alert('hospitalidad/frontdesk/menures/'+id);
	window.open('<?php echo site_url('hospitalidad/frontdesk/menures'); ?>/'+id, '_blank', 'width=900, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)');
}

function checkout(id){
	alert('Check out');
}

function novedades(){
	window.open("<?php echo site_url('hospitalidad/hnove/'); ?>/", '_blank', 'width=600,height=500,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)');
}

function estado(){
	window.open("<?php echo site_url('hospitalidad/frontdesk/detaestado/'); ?>/", '_blank', 'width=900,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)');
}

function limpia(){
	var d = new Date();
	$("#mdesde").val(d.toISOString().substr(0, 10));
	$("#mtari").val('-');
	$("#mtipo").val('-');
	$("#mestatus").val('-');
	$("#mbusca").val('');
	mueve();
}

function mueve(){
	var url    = '';
	var desde  = '';
	var tarifa = '';
	var tipo   = '';
	desde   = $("#mdesde").val();
	tarifa  = $("#mtari").val();
	tipo    = $("#mtipo").val();
	estatus = $("#mestatus").val();
	busca   = $("#mbusca").val();

	desde = desde.replace("/", "");
	desde = desde.replace("/", "");
	desde = desde.substr(4, 4)+desde.substr(2, 2)+desde.substr(0, 2);
	url = "<?php echo site_url('hospitalidad/frontdesk/generap'); ?>/"+desde;
		
	$.post( url, {"tarifa":tarifa,"tipo":tipo,"estatus":estatus,"busca":busca}).done( 
		function( data ) { 
			$("#irack").html(data); 
			$(document).ready(function() {
				$('#track').DataTable( {
					"scrollY": 600,
					"scrollX": true,
					"searching": false,
					"paging": false,
					"bInfo" : false,
					"ordering": false
				});
		});
	});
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
if(isset($smenu)) echo '<div id="smenu">'.$smenu.'</div>';
?>
		<?php if (isset($filtro)) { ?>
		<tr>
			<td colspan='2'>
				<div>
					<a style="text-decoration:none;color:#4F1010;font: bold 18px Verdana;" href="#" id="mostrafiltro"><?php echo image("huella.jpg", "#", array("border"=>"none")); ?> Buscar y Filtrar </a>
				</div>
				<div id="cajafiltro"><?php echo $filtro.$tabla; ?></div>
			</td>
		</tr>
		<?php } ?>

<div id='contenido'>
	<table width="100%" border="0" align="center">
		<tr>
			<td>
				<div id='irack'>
					<?php if (isset($content)) echo $content; ?>
				</div>
			</td>
			<td valign="top"><?php 
				if(isset($lista)) echo $lista; 
				echo $leyenda ?>
			</td>
		</tr>
	</table>
</div>
<div class="footer">

</div>
<?php if (isset($extras)) echo $extras; ?>
<div id='fedita' title='Agregar/Editar Registro'></div>

<div id="displayBox" style="display:none" ><p>Disculpe por la espera.....</p><img  src="/proteoerp/images/doggydig.gif" width="131px" height="79px"/></div>

</body>
</html>
