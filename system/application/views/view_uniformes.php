<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
$ccampos=$form->detail_fields['ituniformes'];
$campos='<tr id="tr_ituniformes_<#i#>">';
$campos.=' <td class="littletablerow">'.$ccampos['descripuni']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['descripcion']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['cantidad']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['precio']['field'].'</td>';
$campos.=' <td class="littletablerow">'.$ccampos['costoanual']['field'].'</td>';
$campos.=' <td class="littletablerow" align="center"><a href=\'#\' onclick="del_ituniformes(<#i#>);return false;">'.img('images/delete.png').'</a></td></tr>';
$campos=$form->js_escape($campos);

echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>
<script language="javascript" type="text/javascript">

	$(function(){
		$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
		$(".inputnum").numeric(".");
		totalizaruniformes();
	});



	var uniformes_cont = <?php echo min($form->max_rel_count['ituniformes'], 5); ?>;
	var uniforme_cont = 0;

	function add_ituniformes() {
		if ($('#tr_ituniformes_0').length && uniforme_cont === 0) {
			uniforme_cont += 1;
		}
		
		var htm = <?php echo $campos; ?>;
		var can = uniforme_cont.toString();
		var con = (uniforme_cont + 1).toString();
		htm = htm.replace(/<#i#>/g, can);
		htm = htm.replace(/<#o#>/g, con);
		$("#__UTPL__").after(htm);
		
		uniforme_cont += 1; 
	}
	function del_ituniformes(id){
		id = id.toString();
		$('#tr_ituniformes_' + id).remove();
	}

	function importetotaluniformes(id) {
		var ind = id.toString();

		var cantidad = Number($("#cantidad_" + ind).val());
		var precio = Number($("#precio_" + ind).val());
		var costofinal = cantidad * precio;
		var trabajador = $("#descripcion_" + ind).val();

		$("#costoanual_" + ind).val(costofinal.toFixed(2));

		// Variables para almacenar los totales
		var totalGerente = 0;
		var totalAdmin = 0;
		var totalOperador = 0;
		var totalOperadorII = 0;
		var totalAyudante = 0;
		console.log(trabajador);

		if(trabajador==='004'||trabajador==='ADMISTRADORA'){//ADMISTRADORA
			totalAdmin += costofinal;

		}else if(trabajador==='10'||trabajador==='AYUDANTE'){//AYUDANTE
			totalAyudante += costofinal;

		}else if(trabajador==='001'||trabajador==='GERENTE GENERAL'){//GERENTE GENERAL
			totalGerente += costofinal;
			console.log('Total',totalGerente);
		}else if(trabajador==='08'||trabajador==='OPERADOR'){//OPERADOR
			totalOperador += costofinal;
		}else if(trabajador==='09'||trabajador==='OPERADOR II'){//operador2
			totalOperadorII += costofinal;

		}

		$("#totalger" + ind).val(totalGerente.toFixed(2));
		$("#adm" + ind).val(totalAdmin.toFixed(2));
		$("#operador" + ind).val(totalOperador.toFixed(2));
		$("#operador1" + ind).val(totalOperadorII.toFixed(2));
		$("#ayudante" + ind).val(totalAyudante.toFixed(2));


		// Llamar a la función de totalización
		totalizaruniformes();
	}

	function totalizaruniformes() {
		var totalGerente = 0;
		var totalAdmin = 0;
		var totalOperador = 0;
		var totalOperadorII = 0;
		var totalAyudante = 0;

		// Recorrer todas las filas de la tabla
		$("#tsalida4 tr").each(function () {
			var trabajador = $(this).find("[id^='descripcion_']").val();
			var costoanual = Number($(this).find("[id^='costoanual_']").val());

			if(trabajador==='004'||trabajador==='ADMISTRADORA'){//ADMISTRADORA
			totalAdmin += costoanual;

			}else if(trabajador==='10'||trabajador==='AYUDANTE'){//AYUDANTE
				totalAyudante += costoanual;

			}else if(trabajador==='001'||trabajador==='GERENTE GENERAL'){//GERENTE GENERAL
				totalGerente += costoanual;
				console.log('Total',totalGerente);
			}else if(trabajador==='08'||trabajador==='OPERADOR'){//OPERADOR
				totalOperador += costoanual;
			}else if(trabajador==='09'||trabajador==='OPERADOR II'){//operador2
				totalOperadorII += costoanual;

			}
		});

		// Actualizar los valores en los campos ocultos
		$("#totalger").text(totalGerente.toFixed(2));
		$("#adm").text(totalAdmin.toFixed(2));
		$("#operador").text(totalOperador.toFixed(2));
		$("#operador1").text(totalOperadorII.toFixed(2));
		$("#ayudante").text(totalAyudante.toFixed(2));
	}
</script>
<?php } ?>

<table style="width: 100%; border: 0px; height: auto; display: flex; justify-content: center;">
    <tr>
        <td valign="top" style="width: 80%;"> <!-- Ajusta el ancho según sea necesario -->
            <table style="width: 100%; border: 0px outset #EDDA4E; height: auto;" cellpadding="1" cellspacing="0">
                <tr>
                    <td style="vertical-align: top; height: 25px;">
                        <table style="width: 100%; border: 0;" cellpadding="0" cellspacing="0">
                            <tr>
                                <td class="littletablerowth" style="background: #4C6C84; text-align: center; font-size: 12pt; font-weight: bold; color: #FFFFFF; border: 1px solid #000000;">Uniformes</td>
                            </tr>
                            <tr>
                                <td style="vertical-align: top; height: 30px;">
                                    <table style="width: 100%; border: 1px outset #D6D8DA;">
                                        <tr>
                                            <td>
                                                <table style="width: 100%; border: 0px outset #FEB404; overflow-y: auto; display: block; height: 370px;" id="tsalida4">
                                                    <tr id="__UTPL__">
                                                        <td class="littletablerowth" style="color: #437BA5; font-size: 8pt; border: 1px solid #000000;" align="left">Descripcion</td>
                                                        <td class="littletablerowth" style="color: #437BA5; font-size: 8pt; border: 1px solid #000000;" align="left">Trabajador</td>
                                                        <td class="littletablerowth" style="color: #437BA5; font-size: 8pt; border: 1px solid #000000;" align="left">Cantidad</td>
                                                        <td class="littletablerowth" style="color: #437BA5; font-size: 8pt; border: 1px solid #000000;" align="left">Precio</td>
                                                        <td class="littletablerowth" style="color: #437BA5; font-size: 8pt; border: 1px solid #000000;" align="left">Costo Anual</td>
                                                        <td class="littletablerowth" style="text-align: center; border: 1px solid #000000;"><a href="#" onclick="add_ituniformes()" title="Agregar"><?php echo img(array('id' => 'addlinkc', 'src' => 'images/agrega4.png', 'height' => 14, 'alt' => 'Agregar', 'title' => 'Agregar', 'border' => '0')); ?></a></td>
                                                    </tr>
                                                    <?php
                                                    $max_iterations = min($form->max_rel_count['ituniformes'], 5); // Cambia 10 por el límite deseado
                                                    for ($i = 0; $i < $max_iterations; $i++) {
                                                        $it_descripuni = 'descripuni_' . $i;
                                                        $it_descripcion = 'descripcion_' . $i;
                                                        $it_cantidad = 'cantidad_' . $i;
                                                        $it_precio = 'precio_' . $i;
                                                        $it_costoanual = 'costoanual_' . $i;
                                                    ?>
                                                        <tr id="tr_ituniformes_<?php echo $i; ?>">
                                                            <td><?php echo $form->$it_descripuni->output; ?></td>
                                                            <td><?php echo $form->$it_descripcion->output; ?></td>
                                                            <td><?php echo $form->$it_cantidad->output; ?></td>
                                                            <td><?php echo $form->$it_precio->output; ?></td>
                                                            <td><?php echo $form->$it_costoanual->output; ?></td>
                                                            <td align="center"><a href="#" id="del_ituniformes<?php echo $i ?>" title="Eliminar fila" onclick="del_ituniformes(<?php echo $i ?>);return false;"> <?php echo img('images/delete.png'); ?></a></td>
                                                        </tr>
                                                    <?php } ?>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
            <table style="width: 100%; border: 0; margin-top: 10px;" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="vertical-align: top;">
                        <table style="width: 100%; border: 1px outset #D6D8DA;">
                            <tr>
                                <td>
                                    <table style="width: 100%; border: 0px outset #FEB404;">
                                        <tr>
										<tr>
										<!-- <td style="font-weight: bold; background-color: #F1C40F; border: 1px solid #FEB404;"><strong>Gerente&nbsp;</strong></td>
										<td style="font-size: 22px; font-weight: bold; text-align: right; background:#00FF00; border: 1px solid #FEB404;" id='totalger'><?php echo nformat($form->totalger->value) ?>&nbsp;</td> -->
											<td style='font-size:15px;text-align: left;'><strong>Gerente</strong></td>
											<td style='font-size:15px;text-align: left;'id='totalger'><strong><?php echo nformat($form->totalger->value) ?></strong>&nbsp;</td>

											<td style='font-size:15px;text-align: left;'><strong>Admin</strong></td>
											<td style='font-size:15px;text-align: left;'id='adm'><strong><?php echo nformat($form->adm->value) ?></strong>&nbsp;</td>

											<td style='font-size:15px;text-align: left;'><strong>Operador</strong></td>
											<td style='font-size:15px;text-align: left;'id='operador'><strong><?php echo nformat($form->operador->value) ?></strong>&nbsp;</td>

											<td style='font-size:15px;text-align: left;'><strong>OperadorII</strong></td>
											<td style='font-size:15px;text-align: left;'id='operador1'><strong><?php echo nformat($form->operador1->value) ?></strong>&nbsp;</td>

											<td style='font-size:15px;text-align: left;'><strong>Ayudante</strong></td>
											<td style='font-size:15px;text-align: left;'id='ayudante'><strong><?php echo nformat($form->ayudante->value) ?></strong>&nbsp;</td>
                                        </tr>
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
</table>



<?php echo $form_end; ?>