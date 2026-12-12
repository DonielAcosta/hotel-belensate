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
$(function() {
	/*
	$("#horadi").val("08:00:00");
	$("#horadf").val("12:00:00");
	$("#horati").val("08:00:00");
	$("#horatf").val("12:00:00");
	$("#horani").val("18:00:00");
	$("#horanf").val("00:00:00");*/
});	
	
function edades(){
	var fechaing = $("#fnacio").val();
	
	$.ajax({
		url:  "<?php echo site_url('ventas/scliclub/edad'); ?>",
		type: "POST",
		dataType: "json",
		data: {'fechaing': fechaing},
		success:
		function(data){
			edad = data.edad;
			$("#edad").val(edad);
		},
	});
}

function vehicambia(){
	var vehiculo = $("#vehiculo").val();

	if(vehiculo=='N'){
		$("#placa").val('');
		$("#estatusv").val('');
		$("#modelov").val('');

		$("#placa").hide();
		$("#estatusv").hide();
		$("#modelov").hide();
	}else{
		$("#placa").show();
		$("#estatusv").show();
		$("#modelov").show();
	}
}
</script>
<?php } ?>

<fieldset  style='border: 0px outset #FEB404;background: #FFFFFF;'>
<table width='100%'>
	<tr>
		<td style='width:100%;'>
			<table id='titulo' style='background-color:#E1E8F0;width:100%;border: 0px outset #000000;border-style: solid;'>
				<tr>
					<td style='text-align:center;font-size:10pt;font-weight:bold;color:#000000;'>DATOS PERSONA EXTERNA</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
	<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
		<td  style='width:100%;'>
			<table style='width:100%;border: 1px outset #5A788E;border-style: solid;'>
				<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
					<td style='font-size:8pt;border: 0px outset #1E90FF;text-align:center;background-color:#E1E8F0;color:#000000;font-weight:bold;' >DATOS OPERACIONALES</td>
				</tr>
				<tr>
					<td  style='width:100%;'>
						<table style='width:100%;' cellspacing='1' cellpadding='1'>
							<tr>
								<td style='text-align:center;'>Nro Carnet</td>
								<td>Tipo</td>
								<td><?php echo $form->tipo->output;  ?></td>
								<td>Fecha Ingreso</td>
								<td><?php echo $form->fechai->output;?></td>
								<td>Codigo</td>
								<td><?php echo $form->codigo->output;?></td>
							</tr>
							<tr>
								<td rowspan="3"><?php echo $form->carnet->output;   ?></td>
								<td>Condicion</td>
								<td><?php echo $form->condicion->output;?></td>
								<td>Estatus</td>
								<td><?php echo $form->estatus->output;  ?></td>
								<td>Fecha Retiro</td>
								<td><?php echo $form->fechar->output;   ?></td>
							</tr>
							<tr>
								<td>Area</td>
								<td><?php echo $form->area->output;   ?></td>
								<td>Motivo Retiro</td>
								<td><?php echo $form->motivor->output;?></td>
								<td>Sanciones</td>
								<td></td>
							</tr>
							<tr>
								<td>Actividad</td>
								<td><?php echo $form->actividad->output;?></td>
								<td>Cargo</td>
								<td><?php echo $form->cargo->output;  	?></td>
								<td>Descrip</td>
								<td><?php echo $form->descripc->output; ?></td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
		<td  style='width:100%;'>
			<table style='width:100%;border: 1px outset #5A788E;border-style: solid;'>
				<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
					<td style='font-size:8pt;border: 0px outset #1E90FF;text-align:center;background-color:#E1E8F0;color:#000000;font-weight:bold;' >DATOS PERSONALES</td>
				</tr>
				<tr>
					<td  style='width:100%;'>
						<table style='width:100%;' cellspacing='1' cellpadding='1'>
							<tr>
								<td>Apellidos</td>
								<td><?php echo $form->apellidos->output;?></td>
								<td>Cedula</td>
								<td><?php echo $form->cedula->output;?></td>
							</tr>
							<tr>
								<td>Nombres</td>
								<td><?php echo $form->nombres->output;?></td>
								<td>Edo Civil</td>
								<td><?php echo $form->edocivil->output;?></td>
							</tr>
							<tr>
								<td colspan="7">
									<table style='width:100%;' cellspacing='1' cellpadding='1'>
										<tr>
											<td style='text-align:center;'>Genero</td>
											<td style='text-align:center;'>Nacionalidad</td>
											<td style='text-align:center;'>Fecha N.</td>
											<td style='text-align:center;'>Edad</td>
											<td style='text-align:center;'>TLF. Fijo</td></td>
											<td style='text-align:center;'>TLF. Movil</td>
											<td style='text-align:center;'>Email</td>
										</tr>
										<tr>
											<td><?php echo $form->genero->output;?></td>
											<td><?php echo $form->nacionalidad->output;?></td>
											<td><?php echo $form->fnacio->output;?></td>
											<td><?php echo $form->edad->output;?></td>
											<td><?php echo $form->fijo->output;?></td>
											<td><?php echo $form->movil->output;?></td></td>
											<td><?php echo $form->email->output;?></td>
										</tr>
									</table>
								</td>
							</tr>
							<tr>
								<td>Direccion</td>
								<td colspan="6"><?php echo $form->direccion->output;?></td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
		<td  style='width:100%;'>
			<table style='width:100%;border: 1px outset #5A788E;border-style: solid;'>
				<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
					<td style='font-size:8pt;border: 0px outset #1E90FF;text-align:center;background-color:#E1E8F0;color:#000000;font-weight:bold;' >CONDICIONES MEDICAS</td>
				</tr>
				<tr>
					<td  style='width:100%;' colspan='7'>
						<table style='width:100%;' cellspacing='1' cellpadding='1'>
							<tr>
								<td>
									<table style='width:100%;' cellspacing='1' cellpadding='1'>
										<tr>
											<td>Tipo De Sangre</td>
											<td><?php echo $form->sangre->output;?></td>
											<td>Alergias</td>
											<td><?php echo $form->alergias->output;?></td>
										</tr>
									</table>
								</td>
							</tr>
							<tr>
								<td>
									<table style='width:100%;' cellspacing='1' cellpadding='1'>
										<tr>
											<td>Patologias</td>
											<td><?php echo $form->patologias->output;?></td>
											<td>Medicamentos</td>
											<td><?php echo $form->medicamentos->output;?></td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
		<td  style='width:100%;'>
			<table style='width:100%;border: 1px outset #5A788E;border-style: solid;'>
				<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
					<td style='font-size:8pt;border: 0px outset #1E90FF;text-align:center;background-color:#E1E8F0;color:#000000;font-weight:bold;' >HORARIOS</td>
				</tr>
				<tr>
					<td  style='width:100%;' colspan='7'>
						<table style='width:100%;' cellspacing='1' cellpadding='1'>
							<tr>
								<td>
									<table style='width:100%;' cellspacing='1' cellpadding='1'>
										<tr>
											<td>Turno</td>
											<td colspan='4' style='text-align:center;'>Manana</td>
											<td colspan='4' style='text-align:center;'>Tarde</td>
											<td colspan='4' style='text-align:center;'>Noche</td>
										</tr>
										<tr>
											<td><?php echo $form->turno->output; ?></td>
											<td>Desde:</td>
											<td><?php echo $form->horadi->output;?></td>
											<td>Hasta:</td>
											<td><?php echo $form->horadf->output;?></td>
											<td>Desde:</td>
											<td><?php echo $form->horati->output;?></td>
											<td>Hasta:</td>
											<td><?php echo $form->horatf->output;?></td>
											<td>Desde:</td>
											<td><?php echo $form->horani->output;?></td>
											<td>Hasta:</td>
											<td><?php echo $form->horanf->output;?></td>
										</tr>
									</table>
								</td>
							</tr>
							<tr>
								<td>
									<table style='width:100%;' cellspacing='1' cellpadding='1'>
										<tr>
											<td>Dias</td>
											<td>Lunes <?php echo $form->lunes->output;			?></td>
											<td>Martes <?php echo $form->martes->output;		?></td>
											<td>Miercoles <?php echo $form->miercoles->output;	?></td>
											<td>Jueves <?php echo $form->jueves->output;		?></td>
											<td>Viernes <?php echo $form->viernes->output;		?></td>
											<td>Sabado <?php echo $form->sabado->output;		?></td>
											<td>Domingo <?php echo $form->domingo->output;		?></td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr style='height:10px;border: 0px outset #FEB404;width:100%;'>
		<td  style='width:100%;'>
			<table style='width:100%;border: 1px outset #5A788E;border-style: solid;'>
				<tr style='height:5px;border: 0px outset #FEB404;width:100%;'>
					<td style='font-size:8pt;border: 0px outset #1E90FF;text-align:center;background-color:#E1E8F0;color:#000000;font-weight:bold;' >DATOS DEL VEHICULO</td>
				</tr>
				<tr>
					<td  style='width:100%;'>
						<table style='width:100%;' cellspacing='1' cellpadding='1'>
							<tr>
								<td>Vehiculo</td>
								<td><?php echo $form->vehiculo->output;	?></td>
								<td>Placa</td>
								<td><?php echo $form->placa->output;	?><td>
								<td>Estado</td>
								<td><?php echo $form->estatusv->output;	?></td>
							</tr>
							<tr>
								<td colspan="2"></td>
								<td>Modelo</td>
								<td><?php echo $form->modelov->output;	?></td>
								<td colspan="2"></td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
</table>
</fieldset>
<?php echo $form_end; ?>
