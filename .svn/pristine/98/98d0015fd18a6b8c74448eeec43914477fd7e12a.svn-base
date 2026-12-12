<?php
$fmax = $this->datasis->dameval('SELECT date_format(max(fecha),"%Y%m%d") fecha FROM monecam WHERE moneda="USD"');

$tasad = $this->datasis->tasafecha('','oficial');
$tasae = $this->datasis->tasafecha($fmax,'oficial','EUR');
$tasap = $this->datasis->tasafecha($fmax,'oficial','COP');
?>
<div>
<table align='center' width='100%' border='0'>
	<tr>
		<td>
			<table width='100%' bgcolor='#FAFFFB'>
				<tr><td align='center'><b style="font-size:18pt"><?php echo $descrip; ?></b></td></tr>
				<?php if(isset($corta)){ ?>
				<tr><td align='center'><b style="font-size:16pt;"><?php echo $corta; ?> </b></td></tr>
				<?php }?>
			</table>
		</td>
	</tr>
</table>

<table style="width:800px;margin-left:auto;margin-right:auto;border:1px solid #5D66F1;border-collapse:collapse;padding:0px;">
	<tr style="font-size:12pt;color:blue;text-align:center;background:#E5E5E5;">
		<th></th>
		<th style='padding: 5px;cellspacing:10px;'>Bolivares </th>
		<th style='padding: 5px;width:200px;'>REF COP</th>
		<th style='padding: 5px;width:150px;'>REF USD$</th>
	</tr>
	<tr style="font-size:20pt;text-align:right;">
		<td>Precio:</td>
		<td style="color:#52528A;text-align:right;"><?php echo nformat($precio2*100/(100+$iva)); ?>&nbsp;</td>
		<td style="color:#52528A;text-align:right;"><?php echo nformat($precio2*100/(100+$iva)*$tasap); ?>&nbsp;</td>
		<td style="color:#52528A;text-align:right;"><?php echo nformat($preciod2*100/(100+$iva)); ?>&nbsp;</td>
	</tr> 

<?php 
if (!isset($descufijo)) $descufijo = 0;
$descufijo=floatval($descufijo);
if($descufijo>0){?>
	<tr>
		<td align='center'><b STYLE="font-size:24pt;color:red">Descuento <?php echo $descufijo; ?>%:</b> &nbsp;<b STYLE="font-size:30pt;color:red"><?php echo $pdescu; ?></b><b STYLE="font-size:16pt;color:red"> <?php echo $moneda;?></b></td>
	</tr><tr>
		<td align='center'><b STYLE="font-size:8pt;color:red"> <?php echo $descurazon;?></td>
	</tr>
<?php } else { ?>
	<tr style="font-size:20pt;color:black;text-align:right;">
		<td>I.V.A. <?php echo nformat($iva,0); ?>%: </td>
		<td style="color:#52528A;text-align:right;"><?php echo nformat($precio2-$precio2*100/(100+$iva));          ?></td>
		<td style="color:#52528A;text-align:right;"><?php echo nformat(($precio2-$precio2*100/(100+$iva))*$tasap); ?></td>
		<td style="color:#52528A;text-align:right;"><?php echo nformat(($preciod2-$preciod2*100/(100+$iva)));      ?></td>
	</tr>
	<tr style="font-size:20pt;color:#294269;text-align:right;background:#E5E5E5;font-weight:bold;">
		<td >Precio + IVA: </td>
		<td style="color:BLUE;text-align:right;"><?php echo nformat($precio2); ?>&nbsp;</td>
		<td style="color:BLUE;text-align:right;"><?php echo nformat($precio2*$tasap); ?>&nbsp;</td>
		<td style="color:BLUE;text-align:right;"><?php echo nformat($preciod2); ?>&nbsp;</td>
	</tr>
<?php } ?>
<?php if(isset($dvolum1) && $dvolum1>0){ ?>
	<tr><td align='right' colspan=2 ><b STYLE="font-size:20pt;color:green">+ de <?php echo $dvolum1 ?> unidades: <?php echo $precio3 ?></b> <b><?php echo $moneda  ?></b></td></tr>
	<tr><td align='right' colspan=2 ><b STYLE="font-size:20pt;color:green">+ de <?php echo $dvolum2 ?> unidades: <?php echo $precio4 ?></b> <b><?php echo $moneda  ?></b></td></tr>
<?php } ?>
</table>
</div>
<table style='margin-left: auto;margin-right: auto;width:800px;' border='0'>
	<tr style="font-size:14pt;">
		<td><b>C&oacute;digo:</b> <?php echo $codigo ?> </td>
		<td style="font-size:14pt;" rowspan=1 ><b>Marca:</b> <?php echo $marca ?></td>
	</tr>
	<tr>
		<td style="font-size:14pt;"><b>C&oacute;digo Barras:</b> <?php echo $barras ?></td>
		<td style="font-size:14pt;"><b>Referencia:</b> <?php echo $referen ?></td>
	</tr>
	<tr>
		<td style="font-size:18pt;" align='left'>
			<?php
				$chexisten=$this->datasis->traevalor('CONSULTAEXIST','Muestra la existencia en el modulo de consultas');
				if($chexisten=='S'){
			?>
				<b>Existencia:</b> <?php echo $existen; ?>
			<?php } ?>
			</td>
		<td style="font-size:14pt;" align='left'><b>Fecha:</b> <?php echo substr(dbdate_to_human($fecha),3,8); ?></td>
	</tr>
</table>
<?php if(isset($img)){ echo "$img";} 	?>
