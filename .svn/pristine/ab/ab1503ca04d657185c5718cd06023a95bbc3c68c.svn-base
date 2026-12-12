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
		var contenido = $('#mensaje').val();
		//contenido = contenido.replace('<#nombre#>','Cliente Preferido');
		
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
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->asunto->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->asunto->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->remite->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->remite->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->adjuntos->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->adjuntos->output; ?></td>

	</tr>
</table>

<div id="maintabcontainer">
	<ul>
		<li><a href="#tab1">Menasje del correo</a></li>
		<li><a href="#tab3">Vista Previa</a></li>
		<li><a href="#tab2">Consulta Grupo</a></li>
		<li><a href="#tab4">Consulta Individual</a></li>
	</ul>

	<div id="tab1">
		<table width='100%'>
			<tr>
				<td valign='top'>
					<table width='100%' style='border: 1px solid #FAFAFA;'>
						<tr>
							<td class="littletablerow"  ><?php echo $form->mensaje->output; ?></td>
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
			<tr>
				<td valign='top'>
				</td><td>
					<table width='100%'>
						<tr>
							<td class="littletablerow"  ><?php echo $form->consulta1->output; ?></td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
	</div>

	<div id="tab4">
		<table width='100%' style='border: 1px solid #FAFAFA;'>
			<tr>
				<td valign='top'>
				</td><td>
					<table width='100%'>
						<tr>
							<td class="littletablerow"  ><?php echo $form->consulta2->output; ?></td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
	</div>

</div>
<?php echo $form_end; ?>
