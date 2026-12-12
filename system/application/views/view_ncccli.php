<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
//ob_start('comprimir_pagina');

$container_bl = join('&nbsp;', $form->_button_container['BL']);
$container_br = join('&nbsp;', $form->_button_container['BR']);
$container_tr = join('&nbsp;', $form->_button_container['TR']);

if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'):
	echo $form->output;
else:

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';

echo $form_begin;

$vreduiva = $this->datasis->traevalor('REDUIVA');
if($form->getstatus()!='show'){
?>
<script type="text/javascript">
var retepasa=true;

$(function(){
	$(".inputnum").numeric(".");

	$('form').submit(function() {
		var r=confirm("Confirma guardar las transacciones?");
		return r;
	});

	$('#fecha').datepicker({   dateFormat: "dd/mm/yy" });
	$('#posdata').datepicker({ dateFormat: "dd/mm/yy" });

	$('#montasa'  ).focus(function (){ totaliza('montasa','tasa'     ,Number($("#ptasa"     ).val())/100); });
	$('#monredu'  ).focus(function (){ totaliza('monredu','reducida' ,Number($("#preducida" ).val())/100); });
	$('#monadic'  ).focus(function (){ totaliza('monadic','sobretasa',Number($("#padicional").val())/100); });
	$('#tasa'     ).focus(function (){ totaliza('montasa','tasa'     ,Number($("#ptasa"     ).val())/100); });
	$('#reducida' ).focus(function (){ totaliza('monredu','reducida' ,Number($("#preducida" ).val())/100); });
	$('#sobretasa').focus(function (){ totaliza('monadic','sobretasa',Number($("#padicional").val())/100); });
	$('#exento'   ).focus(function (){ totaliza('exento' ,'E'        ,0);     });


	$('#montasa').keyup(function (){
		var ptasa = Number($("#ptasa").val())/100;
		var base  = Number($('#montasa').val());
		$('#tasa').val(roundNumber(base*ptasa,2));
		totaliza();
	});

	$('#monredu').keyup(function (){
		var ptasa = Number($("#preducida").val())/100;
		var base  = Number($('#monredu').val());
		$('#reducida').val(roundNumber(base*ptasa,2));
		totaliza();
	});

	$('#monadic').keyup(function (){
		var ptasa = Number($("#padicional").val())/100;
		var base  = Number($('#monadic').val());
		$('#sobretasa').val(roundNumber(base*ptasa,2));
		totaliza();
	});

	$('#tasa').keyup(function (){
		var ptasa    = Number($("#ptasa").val())/100;
		var impuesto = Number($('#tasa').val());
		$('#montasa').val(roundNumber(impuesto*ptasa,2));
		totaliza();
	});

	$('#reducida').keyup(function (){
		var ptasa    = Number($("#preducida").val())/100;
		var impuesto = Number($('#reducida').val());
		$('#monredu').val(roundNumber(impuesto*ptasa,2));
		totaliza();
	});

	$('#sobretasa').keyup(function (){
		var ptasa    = Number($("#padiciona").val())/100;
		var impuesto = Number($('#sobretasa').val());
		$('#monadic').val(roundNumber(impuesto*ptasa,2));
		totaliza();
	});


	totaliza();
});

function calretiva(){
	var reiva=0;
	if(retepasa){
		<?php if($vreduiva=='S'){ ?>
		var rebamonto = Number($('#rebamonto').val());
		<?php }else{ ?>
		var rebamonto = 0;
		<?php } ?>

		var montasa   = Number($('#montasa'  ).val());
		var monredu   = Number($('#monredu'  ).val());
		var monadic   = Number($('#monadic'  ).val());
		var tasa      = Number($('#tasa'     ).val());
		var reducida  = Number($('#reducida' ).val());
		var sobretasa = Number($('#sobretasa').val());
		var preteiva  = Number($('#sprvreteiva').val());

		reiva=roundNumber((tasa+reducida+sobretasa-rebamonto)*(preteiva/100),2);
	}else{
		reiva=0;
	}
	$('#reteiva').val(reiva);
}

function totaliza(){
	var stota =0;
	var actualmontasa  = Number($('#montasa'  ).val());
	<?php if($vreduiva=='S'){ ?>
	var reduiva   = Number($('#reduiva').val());
	var rebamonto = roundNumber(actualmontasa*reduiva/100,2);
	$('#rebamonto').val(rebamonto);
	$('#rebamonto_val').text(snformat(rebamonto,2));
	<?php }else{ ?>
	var rebamonto = 0;
	<?php } ?>

	var actualmonredu  = Number($('#monredu'  ).val());
	var actualmonadic  = Number($('#monadic'  ).val());
	var actualtasa     = Number($('#tasa'     ).val());
	var actualreducida = Number($('#reducida' ).val());
	var actualsobretasa= Number($('#sobretasa').val());
	var actualexento   = Number($('#exento'   ).val());
	var actualtot      = actualmontasa+actualmonredu+actualmonadic+actualtasa+actualreducida+actualsobretasa+actualexento-rebamonto;

	$('#monto').val(roundNumber(actualtot  ,2));
	$('#monto_val').text(nformat(actualtot ,2));

	calretiva()
}


</script>
<?php } ?>

<p style='text-align:center'>
<table>
	<tr>
		<td>
		<table>
			<tr>
				<td colspan='2'><h3>Datos de la factura afectada</h3></td>
			</tr><tr>
				<td><?php echo $form->num_ref->label;   ?>*</td>
				<td><?php echo $form->num_ref->output;  ?></td>
			</tr><tr>
				<td><?php echo $form->cod_cli->label;   ?>*</td>
				<td><?php echo $form->cod_cli->output.' '.$form->nombre->output;  ?></td>
			</tr><tr>
				<td><?php echo $form->sfacmonto->label;  ?>*</td>
				<td><b><?php echo $form->sfacmonto->output; ?></b></td>
			</tr>
			<tr>
				<td style='font-size: 1.1em;'><b><?php echo $form->monto->label; ?></b></td>
				<td style='font-size: 1.6em;font-weight: bold;'><?php echo $form->monto->output; ?></td>
			</tr>
		</table>
		</td>

		<td>
		<table style='background:#F2E69D;margin-left:auto;margin-right:auto;'>
			<tr>
				<td class="littletableheaderdet">Tasa</td>
				<td class="littletableheaderdet">Base</td>
				<td class="littletableheaderdet">Impuesto</td>
			</tr><tr>
				<td align="right"><?php echo $form->ptasa->output;      ?></td>
				<td align="right"><?php echo $form->montasa->output;    ?></td>
				<td align="right"><?php echo $form->tasa->output;       ?></td>
			</tr><tr>
				<td align="right"><?php echo $form->preducida->output;  ?></td>
				<td align="right"><?php echo $form->monredu->output;    ?></td>
				<td align="right"><?php echo $form->reducida->output;   ?></td>
			</tr><tr>
				<td align="right"><?php echo $form->padicional->output; ?></td>
				<td align="right"><?php echo $form->monadic->output;    ?></td>
				<td align="right"><?php echo $form->sobretasa->output;  ?></td>
			</tr><tr>
				<td align="right">Exento</td>
				<td align="right"><?php echo $form->exento->output;  ?></td>
				<td align="right"></td>
			</tr>
			<?php if($vreduiva=='S'){ ?>
			<tr>
				<td align="right" colspan='2'>Rebaja IVA <?php echo $form->reduiva->output; ?>%</td>
				<td align="right">-<?php echo $form->rebamonto->output;  ?></td>
			</tr>
			<?php } ?>
		</table>
		</td>
	</tr>
</table>
</p>

<table width='100%'>
	<tr>
		<td><?php echo $form->codigo->label;  ?>*</td>
		<td><?php echo $form->codigo->output; ?></td>
	</tr><tr>
		<td><?php echo $form->observa1->label; ?>*</td>
		<td><?php echo $form->observa1->output; ?></td>
	</tr>
</table>
<?php echo $form_end; ?>
<?php endif; ?>
