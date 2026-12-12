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

function scliadd(){
	$.post("<?php echo site_url('ventas/scli/dataeditdialog/create') ?>", function(data){
		$('#scliexp').html(data);
		$('#scliexp').dialog('open');
	});
};

$("#scliexp").dialog({
	autoOpen:false, modal:true, width:500, height:350, closeOnEscape: false,
	buttons: {
		"Guardar": function(){
			if($("#sclidialog")[0]!== undefined){
				var murl = $("#sclidialog").attr("action");
				$.ajax({
					type: "POST", dataType: "json", async: false,
					url: murl,
					data: $("#sclidialog").serialize(),
					success: function(r,s,x){
						if(r.status=="B"){
							$("#sclidialog").find(".alert").html(r.mensaje);
							$("#sclidialogrifci").focus();
						}else{
							$("#scliexp").dialog( "close" );
							$("#cod_cli").val(r.data.cliente);
							$("#nom_cli").val(r.data.nombre);
							$("#nom_cli_val").text(r.data.nombre);

							$('input[id^="codigoa_"]').first().focus();
							return true;
						}
					}
				});
			}
		},
		"Cancelar": function(){
			$("#scliexp").html("");
			$(this).dialog("close");
			$("#cod_cli").focus();
		}
	},
	close: function(){
		$("#scliexp").html("");
		$("#cod_cli").focus();
	}
});


</script>
<?php } 
$habit = $form->habit->value;
$descriph = $this->datasis->dameval('SELECT CONCAT(a.descrip, " (",a.tarifa,") Precio: ",b.precio) descrip FROM habi a JOIN prec b ON a.tarifa=b.codigo WHERE b.lista="GENERAL" AND a.habit="'.$habit.'"');
?>

<table width='100%' style='border: 1px solid #FAFAFA;'>
	<caption style='<?php echo $capt; ?>'>DATOS DE LA HABITACION</caption>
	<tr>
		<td class="littletablerowth"><?php echo $form->habit->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->habit->output; ?></td>
		<td class="littletablerowth"><?php echo $form->fecha_in->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fecha_in->output; ?></td>
		<td class="littletablerowth"><?php echo $form->fecha_ou->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fecha_ou->output; ?></td>
		<td class="littletablerowth"><?php echo $form->vence->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->vence->output; ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->lista->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->lista->output; ?></td>
		<td class="littletablerowth"><?php echo $form->tarifa->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tarifa->output; ?></td>
		<td class="littletablerowth"><?php echo $form->descu->label;  ?>%</td>
		<td class="littletablerow"  ><?php echo $form->descu->output; ?>%</td>
		<td class="littletablerowth"><?php echo $form->origenrs->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->origenrs->output; ?></td>
	</tr><tr>
		<td class="littletablerowth" colspan='6' ><div id='descriph'><?php echo $descriph; ?></div></td>
	</tr>
</table>

<table width='100%' style='border: 1px solid #FAFAFA;'>
	<caption style='<?php echo $capt; ?>'>DATOS DEL HUESPED</caption>
	<tr>
		<td class="littletablerowth"><?php echo $form->cedula->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cedula->output; ?></td>
		<td class="littletablerowth"><?php echo $form->nombre->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->nombre->output; ?></td>
		<td class="littletablerowth"><?php echo $form->grupo->label;   ?></td>
		<td class="littletablerow"  ><?php echo $form->grupo->output;  ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->telefono->label; ?></td>
		<td class="littletablerow"  ><?php echo $form->telefono->output;?></td>
		<td class="littletablerowth"><?php echo $form->apellido->label; ?></td>
		<td class="littletablerow"  ><?php echo $form->apellido->output;?></td>
		<td class="littletablerowth"><?php echo $form->email->label;    ?></td>
		<td class="littletablerow"  ><?php echo $form->email->output;   ?></td>
	</tr><tr>
		<td class="littletablerowth"><?php echo $form->acompa->label;    ?></td>
		<td class="littletablerow"  ><?php echo $form->acompa->output;   ?></td>
		<td class="littletablerowth"><?php echo $form->ninos->label;     ?></td>
		<td class="littletablerow"  ><?php echo $form->ninos->output;    ?></td>
		<td class="littletablerowth"><?php echo $form->infantes->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->infantes->output; ?></td>
	</tr>
</table>


<table style='width:100%;border: 1px solid #FAFAFA;background:#E5E5E5;'>
	<caption style='<?php echo $capt; ?>'>SERVICIOS ADICIONALES</caption>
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


<table width='100%'>
	<caption style='<?php echo $capt; ?>'>CLIENTE PAGADOR</caption>
	<tr>
		<td class="littletablerowth"><?php echo $form->cod_cli->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cod_cli->output; ?>
			<a href="#" title="Agregar nuevo cliente" onClick="scliadd();" ><?php echo image('add1-.png','Agregar nuevo cliente',array('title'=>'Agregar nuevo cliente','width'=>'12')); ?></a>
		</td>
		<td class="littletablerowth"><?php echo $form->nom_cli->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->nom_cli->output; ?></td>
	</tr>
</table>
<br>
<table width='100%'>
	<caption style='<?php echo $capt; ?>'>OBSERVACIONES</caption>
	<tr>
		<td class="littletablerow"  ><?php echo $form->observa1->output; ?></td>
		<td><div id='totald'></div></td>
	</tr>
</table>

<div id='scliexp'></div>

<?php echo $form_end; ?>
