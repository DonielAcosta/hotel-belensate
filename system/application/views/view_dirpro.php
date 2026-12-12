<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">
</script>
<?php } ?>

<table style="width:100%;border-collapse: collapse;">
	<caption style='text-align:left;font-size:9px;background:#1F65B1;color:white;font-weight:bold;'>PROFESIONAL</caption>
	<tr>
		<td class="littletablerowth"><?php echo $form->nombre->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->nombre->output;  ?></td>
		<td class="littletablerowth"><?php echo $form->cedula->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->cedula->output;  ?></td>
		<td class="littletablerowth"><?php echo $form->matricula->label;?></td>
		<td class="littletablerow"  ><?php echo $form->matricula->output?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->especial1->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->especial1->output; ?></td>
		<td class="littletablerowth"><?php echo $form->estado->label;     ?></td>
		<td class="littletablerow"  ><?php echo $form->estado->output;    ?></td>
		<td class="littletablerowth"><?php echo $form->telefono1->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->telefono1->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->especial2->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->especial2->output; ?></td>
		<td class="littletablerowth"><?php echo $form->ciudad->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->ciudad->output; ?></td>
		<td class="littletablerowth"><?php echo $form->telefono2->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->telefono2->output; ?></td>
	</tr>
</table>
<table style="width:100%;border-collapse: collapse;background:#E6E6FA">
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->frecuencia->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->frecuencia->output; ?></td>
		<td class="littletablerowth"><?php echo $form->pacientes->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->pacientes->output; ?></td>
		<td class="littletablerowth"><?php echo $form->lider->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->lider->output; ?></td>
		<td class="littletablerowth"><?php echo $form->estatus->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->estatus->output; ?></td>
</table>

<table style="width:100%;border-collapse: collapse;">
	<caption style='text-align:left;font-size:9px;background:#1F65B1;color:white;font-weight:bold;'>REDES SOCIALES</caption>
	<tr>
		<td class="littletablerowth"><?php echo $form->email->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->email->output; ?></td>
		<td class="littletablerowth"><?php echo $form->instagram->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->instagram->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->twitter->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->twitter->output; ?></td>
		<td class="littletablerowth"><?php echo $form->facebook->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->facebook->output; ?></td>
	</tr>
</table>
<table style="width:100%;border-collapse: collapse;">
	<caption style='text-align:left;font-size:9px;background:#1F65B1;color:white;font-weight:bold;'>TRABAJO</caption>
	<tr>
		<td class="littletablerowth" wifth="270"><?php echo $form->secretaria->label; ?></td>
		<td class="littletablerow"  ><?php echo $form->secretaria->output;?></td>
		<td class="littletablerowth"><?php echo $form->secemail->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->secemail->output;  ?></td>
		<td class="littletablerowth"><?php echo $form->secretel->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->secretel->output;  ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->clinica1->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->clinica1->output; ?></td>
		<td class="littletablerowth"><?php echo $form->clicat1->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->clicat1->output;  ?></td>
		<td class="littletablerowth"><?php echo $form->clitel1->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->clitel2->output;  ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->clinica2->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->clinica2->output; ?></td>
		<td class="littletablerowth"><?php echo $form->clicat2->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->clicat2->output;  ?></td>
		<td class="littletablerowth"><?php echo $form->clitel2->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->clitel2->output;  ?></td>
	</tr>
</table>

<table style="width:100%;border-collapse: collapse;">
	<caption style='text-align:left;font-size:9px;background:#1F65B1;color:white;font-weight:bold;'>OTROS</caption>
	<tr>
		<td class="littletablerowth"><?php echo $form->observa->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->observa->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->evento->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->evento->output; ?></td>

	</tr>
</table>


<?php echo $form_end; ?>
