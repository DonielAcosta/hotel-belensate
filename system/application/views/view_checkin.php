<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
$capt = 'text-align:left;font-size:12px;background:#1F65B1;color:white;font-weight:bold;';
echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">
$(function(){
	$('#maintabcontainer').tabs();
	$('#acompa').change(
		function(){
			calocupa();
		}
	);
	$('#ninos').change(
		function(){
			calocupa();
		}
	);
	$('#infantes').change(
		function(){
			calocupa();
		}
	);

	function calocupa(){
		var adultos = Number($('#acompa').val());
		var ninos   = Number($('#ninos').val());
		var infant  = Number($('#infantes').val());
		var tot     = 0;
		tot = adultos+ninos+infant+tot;
		$('#ocupantes').text(tot);
	}
	calocupa();
})

</script>
<?php } ?>

<style>
#maintabcontainer ul { font-size: 9px; }
</style>

<table width='100%' style='border: 1px solid #FAFAFA;'>
	<caption style='<?php echo $capt; ?>'>DATOS DE LA HABITACION</caption>
	<tr>
		<td class="littletablerowth"><?php echo $form->fecha_in->label;  ?></td>
		<td class="littletablerow"  style="font-size:14pt;"><?php echo $form->fecha_in->output; ?></td>
		<td class="littletablerowth"><?php echo $form->fecha_ou->label;  ?></td>
		<td class="littletablerow"  style="font-size:14pt;"><?php echo $form->fecha_ou->output; ?></td>
		<td class="littletablerowth"><?php echo $form->habit->label;  ?></td>
		<td class="littletablerow"  style="font-size:14pt;"><?php echo $form->habit->output; ?></td>
		<td class="littletablerowth"><?php echo $form->confirma->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->confirma->value; ?></td>
	</tr>
</table>

<div id="maintabcontainer">
	<ul>
		<li><a href="#tab1">DATOS DEL HUESPED</a></li>
		<li><a href="#tab2">CONDICIONES COMERCIALES</a></li>
		<li><a href="#tab3">OCUPANTES</a></li>
		<li><a href="#tab4">CARGOS FIJOS</a></li>
	</ul>
	<div id="tab1">
		<table width='100%' style='border: 1px solid #FAFAFA;'>
			<tr>
				<td>
					<table width='100%'>
						<tr>
							<td class="littletablerowth"><?php echo $form->cedula->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->cedula->output; ?></td>
						</tr><tr>
							<td class="littletablerowth"><?php echo $form->nombre->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->nombre->output; ?></td>
						</tr><tr>
							<td class="littletablerowth"><?php echo $form->apellido->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->apellido->output; ?></td>
						</tr><tr>
							<td class="littletablerowth"><?php echo $form->nacional->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->nacional->output; ?></td>
						</tr><tr>
							<td class="littletablerowth"><?php echo $form->visa->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->visa->output; ?></td>
						</tr><tr>
							<td class="littletablerowth"><?php echo $form->nacio->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->nacio->output; ?> <span id='edad' style='background:#FFFF00;font-weight:bold;'></span></td>
						</tr>
					</table>
				</td>
				<td>
					<table width='100%'>
						<tr>
							<td class="littletablerowth"><?php echo $form->proceden->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->proceden->output; ?></td>
							<td class="littletablerowth"><?php echo $form->transpor->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->transpor->output; ?></td>
						</tr><tr>
							<td class="littletablerowth"><?php echo $form->destino->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->destino->output; ?></td>
							<td class="littletablerowth"><?php echo $form->telefono->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->telefono->output; ?></td>
						</tr><tr>
							<td class="littletablerowth"><?php echo $form->email->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->email->output; ?></td>
							<td class="littletablerowth"><?php echo $form->civil->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->civil->output; ?></td>
						</tr><tr>
							<td class="littletablerowth"><?php echo $form->profesion->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->profesion->output; ?></td>
							<td class="littletablerowth"><?php echo $form->tipoh->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->tipoh->output; ?></td>
						</tr><tr>
							<td class="littletablerowth"><?php echo $form->motivo->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->motivo->output; ?></td>
							<td class="littletablerowth"><?php echo $form->vehiculo->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->vehiculo->output; ?></td>
						</tr><tr>
							<td class="littletablerowth"><?php echo $form->grupo->label;   ?></td>
							<td class="littletablerow"  ><?php echo $form->grupo->output;  ?></td>
							<td class="littletablerowth"><?php echo $form->equipaje->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->equipaje->output; ?></td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
		<table width='100%' style='border: 1px solid #FAFAFA;'>
			<tr>
				<td>
					<table width='100%' style='border: 1px solid #FAFAFA;'>
						<tr>
							<td class="littletablerowth"><?php echo $form->dire1->label;  ?></td>
							<td class="littletablerowth"><?php echo $form->origenrs->label;  ?></td>
							<td class="littletablerow"  ><?php echo $form->origenrs->output; ?></td>
						</tr><tr>
							<td class="littletablerow"  ><?php echo $form->dire1->output; ?></td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
	</div>
	<div id="tab2">
		<table width='100%' style='border: 1px solid #FAFAFA;'>
		<tr>
			<td class="littletablerowth"><?php echo $form->lista->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->lista->output; ?></td>
			<td class="littletablerowth"><?php echo $form->tarifa->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->tarifa->output; ?></td>
			<td class="littletablerowth"><?php echo $form->descu->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->descu->output; ?>%</td>
			<td class="littletablerowth"><?php echo $form->credito->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->credito->output; ?></td>
		</tr>
		</table>
		<table width='100%' style='border: 1px solid #FAFAFA;'>
		<tr>
			<td class="littletablerowth"><?php echo $form->formap->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->formap->output; ?></td>
			<td class="littletablerowth"><?php echo $form->imptur->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->imptur->output; ?></td>
			<td class="littletablerowth"><?php echo $form->limite->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->limite->output; ?></td>
		</tr>
		</table>
		<table width='100%'>
			<tr>
				<td class="littletablerowth" colspan='4' >Asociar huesped a un cliente regular:</td>
			</tr>
			<tr>
				<td class="littletablerowth"><?php echo $form->cod_cli->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->cod_cli->output; ?></td>
				<td class="littletablerowth"><?php echo $form->nom_cli->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->nom_cli->output; ?></td>
				<td class="littletablerowth"><?php echo $form->clipaga->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->clipaga->output; ?></td>
			</tr>
		</table>
		<br>
		<table width='100%' style=''>
			<tr>
				<td class="littletablerowth" rowspan='2'>OBSERVACIONES</td>
			</tr><tr>
				<td class="littletablerow"  ><?php echo $form->observa1->output; ?></td>
			</tr>
		</table>
	</div>
	<div id="tab3">
		<table width='100%' style='border:1px solid grey;'>
			<tr>
				<td class="littletablerowth">Adultos: </td>
				<td class="littletablerow"  ><?php echo $form->acompa->output; ?></td>
				<td class="littletablerowth"><?php echo $form->ninos->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->ninos->output; ?></td>
				<td class="littletablerowth"><?php echo $form->infantes->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->infantes->output; ?></td>
				<td class="littletablerowth">Total Ocupantes</td>
				<td class="littletablerow"  ><div id='ocupantes'>1</div></td>
			</tr>
		</table>
		<br />
		<table width='100%' style='border:1px solid grey;'>
			<caption style='<?php echo $capt; ?>'>ACOMPA&Ntilde;ANTES</caption>
			<tr>
				<td class="littletablerow"  >Ced/Pas/Id</td>
				<td class="littletablerow"  >Nombre</td>
				<td class="littletablerow"  >Apellido</td>
				<td class="littletablerow"  >Edad</td>
				<td class="littletablerow"  >Nacionalidad</td>
				<td class="littletablerow"  >Visa</td>
			</tr>
			<tr>
				<td class="littletablerow"  ><?php echo $form->acoc1->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acon1->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoa1->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoe1->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoi1->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acov1->output; ?></td>
			</tr>
			<tr>
				<td class="littletablerow"  ><?php echo $form->acoc2->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acon2->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoa2->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoe2->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoi2->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acov2->output; ?></td>
			</tr>
			<tr>
				<td class="littletablerow"  ><?php echo $form->acoc3->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acon3->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoa3->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoe3->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoi3->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acov3->output; ?></td>
			</tr>
			<tr>
				<td class="littletablerow"  ><?php echo $form->acoc4->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acon4->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoa4->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoe4->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoi4->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acov4->output; ?></td>
			</tr>
			<tr>
				<td class="littletablerow"  ><?php echo $form->acoc5->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acon5->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoa5->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoe5->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acoi5->output; ?></td>
				<td class="littletablerow"  ><?php echo $form->acov5->output; ?></td>
			</tr>
		</table>
	</div>
	<div id="tab4">
		<table style='width:100%;border: 1px solid #FAFAFA;background:#E5E5E5;'>
			<caption style='<?php echo $capt; ?>'>CARGOS FIJOS</caption>
			<tr>
				<td class="littletablerowth"><?php echo $form->camaad->label;    ?></td>
				<td class="littletablerow"  ><?php echo $form->camaad->output;   ?></td>
				<td class="littletablerowth"><?php echo $form->desayuno->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->desayuno->output; ?></td>
				<td class="littletablerowth"><?php echo $form->codesa->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->codesa->output; ?></td>
			</tr>
			<tr>
				<td class="littletablerowth"></td>
				<td class="littletablerow"  ></td>
				<td class="littletablerowth"><?php echo $form->desayunon->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->desayunon->output; ?></td>
				<td class="littletablerowth"><?php echo $form->codesan->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->codesan->output; ?></td>
			</tr>
		</table>


		<table width='100%' style='border:1px solid grey;'>
			<caption style='<?php echo $capt; ?>'>OTROS CARGOS FIJOS</caption>
			<tr>
				<td class="littletablerow" >Cargo</td>
				<td class="littletablerow" >Monto</td>
				<td class="littletablerow" >Cargo</td>
				<td class="littletablerow" >Monto</td>
			</tr>
			<tr>
				<td class="littletablerow" >1 <?php echo $form->codigo1->output; ?></td>
				<td class="littletablerow" ><?php echo $form->precio1->output; ?></td>
				<td class="littletablerow" >2 <?php echo $form->codigo2->output; ?></td>
				<td class="littletablerow" ><?php echo $form->precio2->output; ?></td>
			</tr>
			<tr>
				<td class="littletablerow" >3 <?php echo $form->codigo3->output; ?></td>
				<td class="littletablerow" ><?php echo $form->precio3->output; ?></td>
				<td class="littletablerow" >4 <?php echo $form->codigo4->output; ?></td>
				<td class="littletablerow" ><?php echo $form->precio4->output; ?></td>
			</tr>
		</table>
	</div>
</div>
<?php echo $form_end; ?>
