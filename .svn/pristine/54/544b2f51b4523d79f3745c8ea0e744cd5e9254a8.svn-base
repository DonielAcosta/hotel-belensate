<?php

$container_bl=join('&nbsp;', $form->_button_container['BL']);
$container_br=join('&nbsp;', $form->_button_container['BR']);
$container_tr=join('&nbsp;', $form->_button_container['TR']);

if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:

if(isset($form->error_string))echo '<div class="alert">'.$form->error_string.'</div>';

echo $form_scripts;
echo $form_begin
?>
<script type="text/javascript" charset="utf-8">
	$("#nacimi").datepicker({  dateFormat: "dd/mm/yy" });
	$("#vence").datepicker({   dateFormat: "dd/mm/yy" });
	$("#ingreso").datepicker({ dateFormat: "dd/mm/yy" });
	$("#retiro").datepicker({  dateFormat: "dd/mm/yy" });
	$("#vari5").datepicker({   dateFormat: "dd/mm/yy" });

	$("#maintabcontainer").tabs();

	function creascli(id){
		<?php
		$codigo=$form->get_from_dataobjetct('codigo');
		if(!empty($codigo)){
			$codigo=trim($codigo);
		?>
		var enlace = $('#enlace').val().toUpperCase();
		enlace = enlace.replace(/^\s*|\s*$/g,"");
		var rt= $.ajax({ type: "POST", data: {codigo: enlace},url: "<?php echo site_url('ventas/scli/creafrompers/insert') ?>/"+id, async: false }).responseText;
		if(rt==''){
			if(enlace==''){
				$('#enlace').val('E<?php echo $codigo ?>');
			}else{
				$('#enlace').val(enlace);
			}
			$.prompt("<h1>Cliente guardado</h1>");
		}else{
			$.prompt("<h1>"+rt+"</h1>");
		}
		<?php } ?>
	}

	function get_depto(){
		var divi=$("#divi").val();
		$.ajax({
			url: "<?php echo site_url('nomina/pers/depto'); ?>"+'/'+divi,
			success: function(msg){
				$("#td_depto").html(msg);
			}
		});
	}

	function estado_change( mun ){
		$.post("<?php echo site_url('ajax/traemunicipio'); ?>", 
			{ estado:$("#estado").val() },
			function(data){
				$("#municipio").html(data);
				if ( mun > 0 ){
					$("#municipio").val(mun);
				}
		})
	}

	function municipio_change( par ){
		$.post("<?php echo site_url('ajax/traeparroquia'); ?>",
			{ municipio:$("#municipio").val() },
			function(data){
				$("#parroquia").html(data);
				if ( par > 0 ){
					$("#parroquia").val(par);
				}
		})
	}

	$("#estado").change(function(){ estado_change(0);    });
	$("#municipio").change(function(){ municipio_change(0);    });

</script>


		<fieldset style='border: 1px outset #8A0808;background: #FFFBE9;'>
		<legend class="subtitulotabla" >Datos del Trabajador </legend>
		<table  style='width:100%;border-collapse:collapse;padding:0px;'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->codigo->label  ?></td>
				<td class="littletablerow"    ><?php echo $form->codigo->output ?></td>
				<td class="littletablerow"    ><!-- ?php echo $form->tipo->label .' '.$form->tipo->output  ?--></td>
				<td class="littletableheaderc"><?php echo $form->nombre->label  ?></td>
				<td class="littletablerow"    ><?php echo $form->nombre->output ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->nacional->label; ?></td>
				<td class="littletablerow"    ><?php echo $form->nacional->output ?></td>
				<td class="littletablerow"    ><?php echo $form->cedula->output ?></td>
				<td class="littletableheaderc"><?php echo $form->apellido->label  ?></td>
				<td class="littletablerow"    ><?php echo $form->apellido->output ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->rif->label   ?></td>
				<td class="littletablerow"    ><?php echo $form->rif->output  ?></td>
				<td><a href="javascript:consulrif();" title="Consultar RIF en el SENIAT" onclick="">Consultar RIF en el SENIAT</a></td>
				<td class="littletableheaderc"><?php echo $form->telefono->label  ?></td>
				<td class="littletablerow"    ><?php echo $form->telefono->output ?></td>
			</tr>
		</table>
		</fieldset>

		<fieldset style='border: 1px outset #8A0808;background: #FFFBE9;'>
		<table style='width:100%;border-collapse:collapse;padding:0px;'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->contrato->label  ?></td>
				<td  class="littletablerow"    ><?php echo $form->contrato->output ?></td>
				<td class="littletableheaderc"><?php echo $form->vencimiento->label  ?></td>
				<td class="littletablerow"    ><?php echo $form->vencimiento->output ?></td>
				
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->cargo->label  ?></td>
				<td class="littletablerow"    ><?php echo $form->cargo->output ?></td>
				<td class="littletableheaderc"><?php echo $form->tipo->label    ?></td>
				<td class="littletablerow"    ><?php echo $form->tipo->output   ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->sueldo->label  ?></td>
				<td>
					<table style='border-collapse: collapse;'><tr>
						<td class="littletablerow"    ><?php echo $form->sueldo->output ?></td>
						<td class="littletablerow"    ><?php echo $form->moneda->output ?></td>
					</tr></table>
				</td>
				<td class="littletableheaderc"><?php echo $form->gsal->label  ?></td>
				<td class="littletablerow"    ><?php echo $form->gsal->output ?></td>
			</tr>
		</table>
		</fieldset>

<div id="maintabcontainer">
	<ul>
		<li><a href="#tab1">Relaci&oacute;n Laboral</a></li>
		<li><a href="#tab2">Valores</a></li>
		<li><a href="#tab3">Variables</a></li>
		<li><a href="#tab4">Horarios</a></li>
		<li><a href="#tab6">Salud</a></li>
		<li><a href="#tab7">Contacto</a></li>
	</ul>
	<div id="tab1" style='background:#EEFFFF'>
		<fieldset style='border: 1px outset #8A0808;'>
		<table style='width:100%;border-collapse:collapse;padding:0px;'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->estado->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->estado->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->municipio->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->municipio->output; ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->parroquia->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->parroquia->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->cpostal->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->cpostal->output; ?></td>	
			</tr>
		</table>
		<table  style='width:100%;border-collapse:collapse;padding:0px;'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->direc1->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->direc1->output; ?></td>
			</tr>
		</table>
		</fieldset>
		<fieldset style='border: 1px outset #8A0808;'>
		<table  style='width:100%;border-collapse:collapse;padding:0px;'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->email->label;   ?></td>
				<td class="littletablerow"    ><?php echo $form->email->output;  ?></td>	
				<td class="littletableheaderc" ><?php echo $form->sexo->label;    ?></td>
				<td class="littletablerow"     ><?php echo $form->sexo->output;  ?></td>
				<td class="littletableheaderc"><?php echo $form->sucursal->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->sucursal->output; ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->divi->label;      ?></td>
				<td class="littletablerow"    ><?php echo $form->divi->output;     ?></td>
				<td class="littletableheaderc"><?php echo $form->civil->label;   ?></td>
				<td class="littletablerow"    ><?php echo $form->civil->output;  ?></td>
				<td class="littletableheaderc"><?php echo $form->evalua->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->evalua->output; ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc" ><?php echo $form->depa->label;   ?></td>
				<td class="littletablerow" id='td_depto'><?php echo $form->depa->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->nacimi->label;   ?></td>
				<td class="littletablerow"    ><?php echo $form->nacimi->output;  ?></td>
				<td class="littletableheaderc"><?php echo $form->evaluador->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->evaluador->output; ?></td>
			</tr>
		</table>
		</fieldset>
	</div>

	<div id="tab2" style='background:#EEFFFF'>
		<fieldset style='border: 1px outset #8A0808;'>
		<table style='width:100%;border-collapse:collapse;padding:0px;'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->enlace->label  ?>
				<?php
				if($form->_status!='show' && $form->_status!='create'){
					$id=$form->get_from_dataobjetct('id');
				?>
				<a href="javascript:creascli(<?php echo $id ?>);" title="Crear empleado como cliente"><?php echo image('list_plus.png','Crear empleado como cliente',array('border'=>'0')); ?></a></td>
				<?php } ?>

				</td>
				<td class="littletablerow"    ><?php echo $form->enlace->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->carnet->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->carnet->output; ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->ingreso->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->ingreso->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->retiro->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->retiro->output;  ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->dialib->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->dialib->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->dialab->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->dialab->output; ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->status->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->status->output; ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->cuentab->label;    ?></td>
				<td class="littletablerow" colspan='3'><?php echo $form->banco->output.' '.$form->tipocuent->output.' '.$form->cuentab->output; ?></td>
			</tr>
		</table>
		</fieldset>
		<br>
		<fieldset style='border: 1px outset #8A0808;'>
		<table style='width:100%;border-collapse:collapse;padding:0px;'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->titulo->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->titulo->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->educacion->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->educacion->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->profes->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->profes->output; ?></td>
			</tr>
		</table>
		
		</fieldset>
	</div>
	<div id="tab3" style='background:#EEFFFF'>
		<fieldset style='border: 1px outset #8A0808;'>
		<table style='width:100%;border-collapse:collapse;padding:0px;'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->vari1->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->vari1->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->vari2->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->vari2->output; ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->vari3->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->vari3->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->vari4->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->vari4->output; ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->vari5->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->vari5->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->vari6->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->vari6->output; ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->cuotafija->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->cuotafija->output; ?></td>
			</tr>
		</table>
		</fieldset>
		<br>
		<fieldset style='border: 1px outset #8A0808;'>
		<table style='width:100%;border-collapse:collapse;padding:0px;'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->mac->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->mac->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->uuid->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->uuid->output; ?></td>
			</tr>
		</table>
		</fieldset>


	</div>

	<div id="tab4" style='background:#EEFFFF'>
		<fieldset style='border: 1px outset #8A0808;'>
		<table style='width:100%;border-collapse:collapse;padding:0px;'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->turno->label;      ?></td>
				<td class="littletablerow"    ><?php echo $form->turno->output;     ?></td>
				<td class="littletableheaderc">&nbsp;</td>
				<td class="littletablerow"    >&nbsp;</td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->horame->label.' Desde' ; ?></td>
				<td class="littletablerow"    ><?php echo $form->horame->output; ?></td>
				<td class="littletableheaderc"><?php echo 'Hasta'; ?></td>
				<td class="littletablerow"    ><?php echo $form->horams->output; ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->horate->label.' Desde';  ?></td>
				<td class="littletablerow"    ><?php echo $form->horate->output; ?></td>
				<td class="littletableheaderc"><?php echo 'Hasta'; ?></td>
				<td class="littletablerow"    ><?php echo $form->horats->output; ?></td>
			</tr>
		</table>
		</fieldset>
	</div>

	
	<div id="tab6" style='background:#EEFFFF'>
		<fieldset style='border: 1px outset #8A0808;'>
		<table style='width:100%;border-collapse:collapse;padding:0px;'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->alergias->label;  ?></td>
				<td class="littletableheaderc"><?php echo $form->enfermedades->label;  ?></td>
				<td class="littletableheaderc"><?php echo $form->antefam->label; ?></td>
			</tr>
			<tr>
				<td class="littletablerow"  ><?php echo $form->alergias->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->enfermedades->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->antefam->output; ?></td>
			</tr>
		</table>
		<br>
		<table style='width:100%;border-collapse:collapse;padding:0px;'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->hmotriz->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->hmotriz->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->tsangre->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->tsangre->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->discapacidad->label; ?></td>
				<td class="littletablerow"    ><?php echo $form->discapacidad->output;?></td>
			</tr>
		</table>
		</fieldset>
	</div>

	<div id="tab7" style='background:#EEFFFF'>
		<fieldset style='border: 1px outset #8A0808;'>
		<table style='width:100%;border-collapse:collapse;padding:0px;'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->tipofamil1->label;  ?></td>
				<td class="littletableheaderc"><?php echo $form->cifamil1->label;  ?></td>
				<td class="littletableheaderc"><?php echo $form->nombref1->label;  ?></td>
				<td class="littletableheaderc"><?php echo $form->tlffamil1->label;  ?></td>
			</tr>
			<tr>
				<td class="littletablerow"    ><?php echo $form->tipofamil1->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->cifamil1->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->nombref1->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->tlffamil1->output; ?></td>
			</tr>
			<tr>
				<td class="littletablerow"    ><?php echo $form->tipofamil2->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->cifamil2->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->nombref2->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->tlffamil2->output; ?></td>
			</tr>
			<tr>
				<td class="littletablerow"    ><?php echo $form->tipofamil3->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->cifamil3->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->nombref3->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->tlffamil3->output; ?></td>
			</tr>
			<tr>
				<td class="littletablerow"    ><?php echo $form->tipofamil4->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->cifamil4->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->nombref4->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->tlffamil4->output; ?></td>
			</tr>
			<tr>
				<td class="littletablerow"    ><?php echo $form->tipofamil5->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->cifamil5->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->nombref5->output; ?></td>
				<td class="littletablerow"    ><?php echo $form->tlffamil5->output; ?></td>
			</tr>
		</table>
		</fieldset>
	</div>
</div>
<?php echo $form_end?>
<?php echo $container_bl ?>
<?php echo $container_br ?>
<?php endif; ?>
