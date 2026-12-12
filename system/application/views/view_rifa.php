<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
echo $form_scripts;
echo $form_begin;
$capt = 'text-align:left;font-size:12px;background:#1F65B1;color:white;font-weight:bold;';

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">
$(function(){
	$('#maintabcontainer').tabs();
	$('.inputnum').numeric('.');
	function vprevia(){
		var contenido = $('#descripcion').val();
		contenido = contenido.replace('<#nombre#>','Farmacia Preferida');
		contenido = contenido.replace('<#cupones#>','123, 456, 789');
		
		$('#vistap').html(contenido);
	}
	vprevia();

	$('#tab3').on("tabsbeforeload", function(ev,ui){
		vprevia();
		
	});

})

</script>
<?php } ?>

<style>
#maintabcontainer ul { font-size: 9px; }
</style>

<table width='100%' style='border: 1px solid #FAFAFA;'>
	<caption style='<?php echo $capt;?>'>DATOS DE LA RIFA</caption>
    <tr>
		<td class="littletablerowth"><?php echo $form->nombre->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->nombre->output; ?></td>
		<td class="littletablerowth"><?php echo $form->fsorteo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fsorteo->output; ?></td>
		<td class="littletablerowth"><?php echo $form->tipo->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tipo->output; ?></td>
	</tr>
</table>

<div id="maintabcontainer">
	<ul>
		<li><a href="#tab4">Condiciones</a></li>
		<li><a href="#tab1">Menasje del correo</a></li>
		<li><a href="#tab3">Vista Previa</a></li>
		<li><a href="#tab2">Consulta BD</a></li>
	</ul>

	<div id="tab4">
		<table width='100%'>
			<tr>
				<td valign='top'>
					<table width='100%' style='border: 1px solid #FAFAFA;'>
						<caption style='<?php echo $capt;?>'>DESCRIPCION DE LA RIFA</caption>
						<tr>
							<td class="littletablerow"  ><?php echo $form->condiciones->output; ?></td>
						</tr>
					</table>
				</td>
			</tr><tr>
				<td valign='top'>
					<table width='100%' style='border: 1px solid #FAFAFA;'>
						<caption style='<?php echo $capt;?>'>CONDICIONES</caption>
						<tr>
							<td class="littletablerowth" colspan='6'>Per&iacute;odo considerado:</td>
						</tr>
						<tr>
							<td class="littletablerowth"><?php echo $form->desde->label;  ?></td>
							<td class="littletablerow"   width='40'><?php echo $form->desde->output; ?></td>
							<td class="littletablerowth" width='40'><?php echo $form->hasta->label;  ?></td>
							<td class="littletablerow"   width='40'><?php echo $form->hasta->output; ?></td>
							<td class="littletablerowth"><?php echo $form->unidades->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->unidades->output; ?></td>
						</tr>
						<tr>
							<td class="littletablerowth"><?php echo $form->loteria->label;  ?></td>
							<td class="littletablerow" colspan='3'><?php echo $form->loteria->output; ?></td>
							<td class="littletablerowth"><?php echo $form->loteurl->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->loteurl->output; ?></td>
						</tr>
						<tr>
							<td class="littletablerowth"><?php echo $form->correo->label;  ?></td>
							<td class="littletablerow" colspan='3'><?php echo $form->correo->output; ?></td>
							<td class="littletablerowth"><?php echo $form->proveed->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->proveed->output; ?></td>
						</tr>

					</table>
				</td>
			</tr><tr>
				<td valign='top'>
					<table width='100%' style='border: 1px solid #FAFAFA;'>
						<caption style='<?php echo $capt;?>'>NUMEROS GANADORES</caption>
						<tr>
							<td class="littletablerowth"><?php echo $form->premio1->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->premio1->output; ?></td>
							<td class="littletablerowth"><?php echo $form->premio3->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->premio3->output; ?></td>
							<td class="littletablerowth"><?php echo $form->premio5->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->premio5->output; ?></td>
						</tr><tr>
							<td class="littletablerowth"><?php echo $form->premio2->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->premio2->output; ?></td>
							<td class="littletablerowth"><?php echo $form->premio4->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->premio4->output; ?></td>
							<td class="littletablerowth"><?php echo $form->premio6->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->premio6->output; ?></td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
	</div>

	<div id="tab1">
		<table width='100%'>
			<tr>
				<td valign='top'>
					<table width='100%' style='border: 1px solid #FAFAFA;'>
						<caption style='<?php echo $capt;?>'>CUERPO DEL CORREO</caption>
						<tr>
							<td class="littletablerow"  ><?php echo $form->descripcion->output; ?></td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
	</div>

	<div id="tab3">
		<div id="vistap"></div>
	</div>

	<div id="tab2">
		<table width='100%' style='border: 1px solid #FAFAFA;'>
			<caption style='<?php echo $capt;?>'>CONSULTA PARA GENERAR LOS CUPONES</caption>
			<tr>
				<td valign='top'>
				</td><td>
					<table width='100%'>
						<tr>
							<td class="littletablerow"  ><?php echo $form->consulta->output; ?></td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
	</div>

</div>
<?php echo $form_end; ?>
