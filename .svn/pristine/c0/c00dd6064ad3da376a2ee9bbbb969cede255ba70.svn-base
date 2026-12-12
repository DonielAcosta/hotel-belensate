<?php
$container_bl=join('&nbsp;', $form->_button_container['BL']);
$container_br=join('&nbsp;', $form->_button_container['BR']);
$container_tr=join('&nbsp;', $form->_button_container['TR']);

if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';

echo $form_begin;
$vreduiva = $this->datasis->traevalor('REDUIVA');

if($form->_status!='show'){ ?>

<script language="javascript" type="text/javascript">
var tasa_general=<?php echo $alicuota['tasa'];     ?>;
var tasa_reducid=<?php echo $alicuota['redutasa']; ?>;
var tasa_adicion=<?php echo $alicuota['sobretasa'];?>;
var priva=<?php echo $priva ?>;

$(function(){
	$(".inputnum").numeric(".");

	var impu   = roundNumber(Number($("#cimpuesto").val()),2);
	var retiva = roundNumber(Number($("#reteiva").val()),2);
	if(retiva>0){
		var diff=roundNumber(impu-retiva,2);
		if(diff==0){
			priva=1;
		}
	}

	var fajuste=function(){
		if($('#alibre').is(':checked')){
			$("#cimpuesto_val").hide();
			$("#ctotal_val").hide();
			$("#cstotal_val").hide();

			$("#cimpuesto").show();
			$("#ctotal").show();
			$("#cstotal").show();

			$("#tbl_cxpmonto").css('background','#FF6A6A');
		}else{
			$("#cimpuesto_val").show();
			$("#ctotal_val").show();
			$("#cstotal_val").show();

			$("#cimpuesto").hide();
			$("#ctotal").hide();
			$("#cstotal").hide();

			$("#tbl_cxpmonto").css('background','transparent');
			ctotales();
		}
	}

	$('#alibre').change(fajuste);
	fajuste();
	ctotales();
});

function cporiva(){
	var retiva  = Number($("#reteiva").val());
	var impuesto= Number($("#cimpuesto").val());
	<?php if($vreduiva=='S'){ ?>
		var rebamonto = Number($("#rebamonto").val());
		impuesto = impuesto - rebamonto;
	<?php } ?>
	if(impuesto>0){
		$("#retporce").text(nformat(retiva*100/impuesto,2));
	}else{
		$("#retporce").text(nformat(0,2));
	}
}

//Calcula los montos que van a CxP
function ctotales(){
	if(!$('#alibre').is(':checked')){
		var base=0;
		var impu=0;
		var impg=0;
		basg  = Number($("#cgenera").val());
		base += Number($("#cexento").val());
		base += basg;
		base += Number($("#creduci").val());
		base += Number($("#cadicio").val());

		impu += Number($("#civaadi").val());
		impu += Number($("#civagen").val());
		impu += Number($("#civared").val());

		<?php if($vreduiva=='S'){ ?>
		var reduiva   = Number($("#reduiva").val());
		var rebamonto = roundNumber(basg*reduiva/100,2);
		$("#rebamonto").val(rebamonto);
		$("#rebamonto_val").text(nformat(rebamonto,2));
		$("#reteiva").val(roundNumber((impu-rebamonto)*priva,2));
		$("#ctotal").val(roundNumber(base+impu-rebamonto,2));
		<?php }else{ ?>
		$("#reteiva").val(roundNumber(impu*priva,2));
		$("#ctotal").val(roundNumber(base+impu,2));
		<?php } ?>
		$("#cstotal").val(roundNumber(base,2));
		$("#cimpuesto").val(roundNumber(impu,2));

		$("#cimpuesto_val").text(nformat(impu,2));
		$("#ctotal_val").text(nformat($("#ctotal").val(),2));
		$("#cstotal_val").text(nformat(base,2));
	}else{
		var impuesto= Number($("#cimpuesto").val());
		$("#reteiva").val(roundNumber(impuesto*priva,2));
	}

	cporiva();
}

function cal_base(iva,obj,imp){
	if(!$('#alibre').is(':checked')){
		$("#"+obj).val(roundNumber(imp*100/iva,2));
	}

	ctotales();
}

function cal_iva(iva,obj,base){
	if(!$('#alibre').is(':checked')){
		$("#"+obj).val(roundNumber(base*iva/100,2));
	}

	ctotales();
}
</script>
<?php } ?>
<?php echo $container_tr; ?>
<div style='text-align: justify'>
Base:  <b><?php echo $form->montotot->output; ?></b>
Imp.:  <b><?php echo $form->montoiva->output; ?></b>
Total: <b><?php echo $form->montonet->output; ?></b>
</div>
<table style='width:100%' class="ui-widget ui-widget-content ui-corner-all" id='tbl_cxpmonto'>
	<tr>
		<th class="ui-widget-header">Alicuota</th>
		<th class="ui-widget-header">Base</th>
		<th class="ui-widget-header">Impuesto</th>
	</tr>
	<tr>
		<td>Exento</td>
		<td align='right'><?php echo $form->cexento->output;   ?></td>
		<td></td>
	</tr>
	<tr>
		<td>General <?php echo $alicuota['tasa'];     ?>%</td>
		<td align='right'><?php echo $form->cgenera->output;   ?></td>
		<td align='right'><?php echo $form->civagen->output;   ?></td>
	</tr>
	<tr>
		<td>Reducida <?php echo $alicuota['redutasa']; ?>%</td>
		<td align='right'><?php echo $form->creduci->output;   ?></td>
		<td align='right'><?php echo $form->civared->output;   ?></td>
	</tr>
	<tr>
		<td>Adicional <?php echo $alicuota['sobretasa'];?>%</td>
		<td align='right'><?php echo $form->cadicio->output;   ?></td>
		<td align='right'><?php echo $form->civaadi->output;   ?></td>
	</tr>
	<tr>
		<td>Totales</td>
		<td align='right'><b id='cstotal_val'  ><?php echo nformat($form->cstotal->value);   ?></b><?php echo $form->cstotal->output;   ?></td>
		<td align='right'><b id='cimpuesto_val'><?php echo nformat($form->cimpuesto->value); ?></b><?php echo $form->cimpuesto->output; ?></td>
	</tr>
	<?php if($vreduiva=='S'){ ?>
	<tr>
		<td colspan='2'><?php echo $form->reduiva->label.$form->reduiva->output;?>%</td>
		<td align='right'><?php echo $form->rebamonto->output;   ?></td>
	</tr>
	<?php } ?>
	<tr>
		<td colspan='2'><?php echo $form->riva->label;?> <span id='retporce'></span>%</td>
		<td align='right'><?php echo $form->riva->output;   ?></td>
	</tr>
	<tr>
		<td><b>Total global</b></td>
		<td colspan='2' align='right'><b style='font-size:1.5em' id='ctotal_val'><?php echo nformat($form->ctotal->value);   ?></b><?php echo $form->ctotal->output;   ?></td>
	</tr>
	<tr>
		<td colspan='3'><?php echo $form->alibre->label.$form->alibre->output; ?> <b>Usar solo en caso de ser necesario</b></td>
	</tr>
</table>

<?php echo $form_end?>
<?php endif; ?>
