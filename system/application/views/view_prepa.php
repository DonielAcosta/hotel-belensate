<html>
<head>
<title>ProteoERP</title>
<?php echo style("ventanas.css");?>
<?php if (isset($head))   echo $head;   ?>
<?php if (isset($script)) echo $script; ?>
<?php 
	$servidor = $_SERVER['REMOTE_ADDR']; 
	if ( $servidor=='::1'){ 
		$estacion = '999';
	} else {
		$estacion = explode('.',$_SERVER['REMOTE_ADDR'])[3];
	} 
?>
<script>
	function facturar(){
		var numero = $('#Numero').val();
		$.prompt("<h1>Ajustar, enviar a Facturar y cerrar pedido "+numero+" ?</h1>",{
			buttons: { Aceptar: 1, Salir: 0},
			submit: function(e,v,m,f){
				if ( v == 1 ){
					$.post("<?php echo site_url($this->url.'facturar').'/'; ?>"+numero,
					function(data){
						alert('Orden Enviada '+data);
					});
				}
			}
		});
	}

	function imprimir(){
		var numero = $("#Numero").val();
		var estacion = "<?php echo $estacion; ?>";
		$.prompt("<h1>Imprimir Etiqueta</h1><br><center>Nro de Estacion:<b><input type='text' id='mini' name='mini' value='"+estacion+"' maxlengh='2' size='8'></center></b>",{
			buttons: { Seguir: 1, Cancelar: 0},
			submit: function(e,v,m,f){
				if ( v == 1 ){
					window.open('<?php echo site_url("formatos/ver/PREPAETIC/"); ?>/'+numero+'/'+f.mini, '_blank', 'width=800,height=600,scrollbars=yes,status=yes,resizable=yes');
				}
			}
		});
	}

	function acomenzar(){
		$('#Codigo').val('');
		$('#Numero').val('');
		$('#cana').val('1');
		$('#Bultos').val('1');
		$('#preparador').val('');
		$('#errores').val('0');
		$('#avance').html('');
		$('#tabla1').html('');
		$('#tabla2').html('');
		$('#factura').html('');
		$('form').submit();
	}

</script>
</head>
<body>
<?php if (isset($title)) { ?>
<div id='encabe'>
<table width="98%">
	<tr>
		<td style='text-align: center;color:white;font-size:16pt;font-weight:bold;'><?php echo $title ?></td>
		<td align="right" width="40"><?php echo image('cerrar.png','Cerrar Ventana',array('onclick'=>'window.close()','height'=>'20')); ?></td>
	</tr>
</table>
</div>
<?php }; 
	echo $form->form_open; 
?>  
<div id='contenido'>	
	<table style='width:95%;border:1px solid black;border-collapse:collapse;padding:0px;' align='center'>
		<tr>
			<td>
				<table>
					<tr>
						<td class="littletablerowth"><?php echo $form->numero->label;  ?></td>
						<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
					</tr>
				</table>
			</td>
			<td><div id='factura'><?php if(isset($factura)) echo $factura; ?></div></td>
			<td><div id='mensaje'></div></td>
			<td><div id='avance'><?php if(isset($avance))  echo $avance; ?></div></td>
			<td style='font-size:36pt;background:#FFED00;text-align:center;'><b><?php echo $estacion; ?></b></td>
		</tr>
	</table>
	<div styel='width:95%;align:center;'>
	<table style='width:95%;border:1px solid black;' align='center'>
		<tr>
			<td class="littletablerowth"><?php echo $form->codigo->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->codigo->output; ?></td>
			<td class="littletablerowth"><?php echo $form->cana->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->cana->output; ?></td>
			<td class="littletablerowth"><?php echo $form->bultos->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->bultos->output; ?></td>
			<td class="littletablerowth"><?php echo $form->preparador->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->preparador->output; ?></td>
			<td class="littletablerowth"><?php echo $form->errores->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->errores->output; ?></td>
			<td><input type="button" onclick="facturar()" value="Facturar"></td>
			<td><input type="button" onclick="imprimir()" value="Etiquetas"></td>
		</tr>
	</table>
	</div>
	<table width="95%" border=0 align="center">
		<tr>
			<td colspan="2"><div style="color:red;font-size:14pt;"><?php if (isset($error)) echo $error; ?></div></td>
		</tr>
		<tr>
			<td valign='top'><div id='tabla1'><?php if (isset($tabla))  echo $tabla; ?></div></td>
			<td valign='top'><div id='tabla2'><?php if (isset($tabla1)) echo $tabla1; ?></div></td>
		</tr>
	</table>        
	</div>
	<?php if (isset($extras)) echo $extras; ?>
	
<?php echo $form->form_close; ?>

<script>
$(function(){
	var numero = $("#Numero").val();
	var codigo = $("#Codigo").val();
	if ( numero == ''){
		$("#Numero").focus();
	} else {
		$("#Codigo").val('');
		$("#Codigo").focus();
		$("#cana").val('1');

		$('#Bultos').val(<?php if (isset($bultos)) echo $bultos; ?>);
		$('#preparador').val(<?php if (isset($preparador)) echo $preparador; ?>);
		$('#errores').val(<?php if (isset($errores)) echo $errores; ?>);
		$('#cana').val(<?php if (isset($cana)) echo $cana; ?>);

	}

<?php if (isset($error)){ 
	if ( $error != ''){?>
	new Audio("<?php echo site_url('/images/sonidos').'/RedAlert.mp3'; ?>").play();
	$.prompt('<h1>Error:</h1><textarea style="width:100%;font-size:20pt;color:red;"><?php echo $error; ?></textarea>');
<?php }} ?>

	$('#Bultos').change(
		function() {
			$.post( '<?php echo site_url("/ventas/prepa/cambia") ?>', { 'numero': $('#Numero').val(), 'bultos' : $('#Bultos').val(), 'preparador' : $('#preparador').val(), 'errores' : $('#errores').val() })
	});

	$('#preparador').change(
		function() {
			$.post( '<?php echo site_url("/ventas/prepa/cambia") ?>', { 'numero': $('#Numero').val(), 'bultos' : $('#Bultos').val(), 'preparador' : $('#preparador').val(), 'errores' : $('#errores').val() })
	});

	$('#errores').change(
		function() {
			$.post( '<?php echo site_url("/ventas/prepa/cambia") ?>', { 'numero': $('#Numero').val(), 'bultos' : $('#Bultos').val(), 'preparador' : $('#preparador').val(), 'errores' : $('#errores').val() })
	});


	$('#Codigo').keypress(
		function(event){
			var keycode = (event.keyCode ? event.keyCode : event.which);
			var codigo = $('#Codigo').val();
			if(keycode == '13'){
				enviar(codigo);
			} else if(keycode == '63'){
				$.post( '<?php echo site_url("/ventas/prepa/buscaj") ?>', { 'codigo' : codigo })
				.done(function( data ) {
					$('#mensaje').html(data);
				});
			}
		}
	);

	$('#cana').keypress(
		function(event){
			var keycode = (event.keyCode ? event.keyCode : event.which);
			var codigo = $('#Codigo').val();
			if(keycode == '13'){
				enviar(codigo);
				$('#cana').val('1');
				$("#Codigo").focus();
			}
		}
	);

	
	$('#Numero').keypress(
		function(event){
			var keycode = (event.keyCode ? event.keyCode : event.which);
			var codigo = '';
			if(keycode == '13'){
				$('form').on('submit', function(e) { return false; });
				numero = $('#Numero').val();
				$.post( '<?php echo site_url("/ventas/prepa/busnum") ?>', { 'numero': $('#Numero').val() })
				.done(function( data ) {
					var json = JSON.parse(data);
					if(json.status == "A"){
						$('#factura').html(json.factura);
						$('#avance').html(json.avance);
						$('#tabla1').html(json.tabla1);
						$('#tabla2').html(json.tabla2);
						$('#Bultos').val(json.bultos);
						$('#preparador').val(json.preparador);
						$('#errores').val(json.errores);
						$('#Codigo').val('');
						return true;
					}else if(json.status == "B") {
						new Audio("<?php echo site_url('/images/sonidos').'/RedAlert.mp3'; ?>").play();
						$.prompt('<h1>Error:</h1><textarea style="width:100%;font-size:20pt;color:red;">'+json.mensaje+'</textarea>');
					}
				});
			}
		}
	);

	function enviar(codigo){
		$('form').on('submit', function(e) { return false; });
		$('#Codigo').val('');
		cana = $('#cana').val();
		$.post( '<?php echo site_url("/ventas/prepa/buscod") ?>', { 'numero': $('#Numero').val() , 'codigo' : codigo, 'cana': cana })
		.done(function( data ) {
			var json = JSON.parse(data);
			if(json.status == "A"){
				$('#avance').html(json.avance);
				$('#tabla1').html(json.tabla1);
				$('#tabla2').html(json.tabla2);
				$('#Codigo').val('');
				return true;
			}else if(json.status == "B") {
				new Audio("<?php echo site_url('/images/sonidos').'/RedAlert.mp3'; ?>").play();
				$.prompt('<h1>Error:</h1><textarea style="width:100%;font-size:20pt;color:red;">'+json.mensaje+'</textarea>');
			}
		});
	}
});

</script>

	</body>
</html>
