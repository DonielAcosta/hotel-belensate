<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/w3.css?v=9">
	<script>var baseUrl= "<?php echo base_url();?>"; var saldocli='<?php if(isset($saldo)) echo $saldo; ?>';</script>
    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/w3.js"></script>
    <script src="assets/js/sweetalert.min.js"> </script>
<style>
.w3-input{padding:0px;display:block;border:none;border-bottom:1px solid #4CAF50;width:40px}
.w3-input2{padding:0px;display:block;border:none;border-bottom:1px solid #4CAF50;width:100%}

#overflow1 {
	width: 90%;
	overflow-y: auto;
	overflow-x: auto;
	margin-left: 5%;
}

#table {
	margin-left: 10%;
}
 
datalist[name="pactivo"]{width: 20px;}

</style>

</head>
	<div class="w3-row-padding">
	<div id="overflow1" class="w3-center w3-sombra w3-margin-bottom">
	<div class="w3-right w3-margin-bottom"> 
	<a class="w3-btn" onclick="w3.show('#factura');"><img src="images/web/carsped.png" alt="facturas" style="width:50px;height:50px;"><b><label id="carsped" class="w3-text-red w3-xlarge"></label></b></a>
	</div>
	<div class="w3-left w3-margin-top">
	<a class="w3-btn w3-round-xxlarge w3-barras w3-border w3-border-greendrocerca w3-hover-white" onclick="searchbtn('0003');">Medicamentos</a>
	<a class="w3-btn w3-round-xxlarge w3-barras w3-border w3-border-greendrocerca w3-hover-white" onclick="searchbtn('zonag');">Ofertas</a>
	<a class="w3-btn w3-round-xxlarge w3-barras w3-border w3-border-greendrocerca w3-hover-white" onclick="searchbtn('new');">Nuevos</a>	
	<a class="w3-btn w3-round-xxlarge w3-barras w3-border w3-border-greendrocerca w3-hover-white" onclick="searchbtn('0014');">Descartables</a>
	<a class="w3-btn w3-round-xxlarge w3-barras w3-border w3-border-greendrocerca w3-hover-white" onclick="searchbtn('0045');">Misceláneos</a>
	<input type="hidden" id="searchbtn">
	<label class="w3-xlarge">Buscar <img src="images/buscar.png" alt="Buscar" title="Buscar" style="width:24px;height:24px;border:0;">:<input type="text" id="like_med" onkeydown="search_med();" value="" class="w3-greendrocerca w3-hover-white w3-border w3-hover-border-greendrocerca" placeholder="Productos..."></label><br><br>
	</div>

		<table class="w3-table-all w3-centered w3-hoverable " >
			<tr class="w3-fondodroid">
				<th>Categoría</th>
				<th>Créditos</th>
				<th>Laboratorio</th>
				<th>Marca</th>
				<th>Principio Activo</th>
			</tr><tr class="w3-large">
				<td>
					<select class="w3-select" id="id_tipo" name="id_tipo" onchange="limpiar();search_med()" required>
						<option value="" disabled selected>Todo</option>
						<option value="">Todo</option>
						<option value="zonag">OFERTAS!!!</option>
						<?php foreach ($tipmed as $dtipmed): ?>
						<option value="<?php echo $dtipmed['cod_tipo']?>"><?php echo $dtipmed['tipo']?></option>
						<?php endforeach ?>
					</select>
				</td>
				<td>
					<select class="w3-select" id="dcredito" name="dcredito" onchange="limpiar();search_med()" required>
						<option value="" disabled selected>Dias</option>
						<option value="">Todos</option>
						<?php foreach ($dtcredito as $dcredito): ?>
						<option value="<?php echo $dcredito['dcredito']?>"><?php echo $dcredito['dcredito']?></option>
						<?php endforeach ?>
					</select>
				</td>
				<td>
					<input type="text" id="lab" class="w3-input2" onchange="search_med();" value="" placeholder="Laboratorio..." list="listlab">
					<datalist id="listlab">
						<?php foreach ($labmed as $dtlabmed) {?>
						<option value="<?php echo $dtlabmed['nombre']; ?>">
						<?php } ?>
					</datalist></td>
				<td>
					<input type="text" id="id_marca" class="w3-input2" onchange="search_med();" value="" placeholder="Marca..." list="listmarca">
					<datalist id="listmarca">
						<?php foreach ($marcmed as $dtmarcmed) {?>
						<option value="<?php echo $dtmarcmed['marca']; ?>">
						<?php } ?>
					</datalist></td>
				<td><input type="text" id="id_cpactivo" class="w3-input2" onchange="search_med();" value="" placeholder="Principio Activo..." list="pactivo">
					<datalist id="pactivo">
						<?php foreach ($pactivo as $dtpactivo) {?>
						<option value="<?php echo $dtpactivo['descrip']; ?>">
						<?php } ?>
					</datalist>
				</td>
			</tr>
		</table><br>
		<div id="resp_like_med"></div>
	</div>


	<div id="factura" class="w3-modal">
		<div class="w3-modal-content w3-card-4" style="width: 80%;">
			<header class="w3-container w3-barras w3-padding-large"> 
				<span onclick="w3.hide('#factura');" class="w3-button w3-display-topright">&times;</span>
				<h3><label class="w3-xlarge">Pedidos <img src="images/compras.png" alt="Compras" title="Compras" style="width:30px;height:30px;border:0;">:</label></h3>
			</header>
			<div class="w3-container w3-center w3-margin-bottom" id="overflow2">

		<div id="pedido_temp" class="w3-margin-top w3-center" style="width:80%;">
  
<?php
			
			$dt2=0;
			$sudtbs=0;
			$sudtd=0;
			$iva=0;
			$ivad=0;
			$tdesbs=0;
			$tdesd=0;
			$totalbs=0;
			$totald=0;
			$totvipbs=0;
			$totvipd=0;
			
?>

			<table class="w3-table-all w3-left-align w3-hoverable" id="table">
				<tr class="w3-fondodroid">
					<th>Medicamento</th>
					<th>Precio</th>
					<th>Cantidad</th>
					<th>Iva</th>
					<th>Desc</th>
					<th>VIP</th>
					<th>Sud.Total</th>
					<th>Total</th>
					<th>&nbsp;</th>
				</tr>
<?php 
	$tasa=$this->db->query("SELECT oficial FROM monecam ORDER BY fecha desc")->row();

	foreach ($pedidostemp as $dt2):
		$cont           = $cont+1;
		$elim_id_pedido = 'elim_id_pedido'.$cont.'';
				$sudtbs+=$dt2->bssiniva;
				$sudtd+=round($dt2->bssiniva/$tasa->oficial,2);
				$iva+=$dt2->tivabs;
				$ivad+=round($dt2->tivabs/$tasa->oficial,2);
				$tdesbs+=$dt2->tdescbs;
				$tdesd+=round($dt2->tdescbs/$tasa->oficial,2);
				$totalbs+=$dt2->totalbs;
				$totald+=round($dt2->totalbs/$tasa->oficial,2);
				$totvipbs+=$dt2->dvipbs;
				$totvipd+=round($dt2->dvipbs/$tasa->oficial,2);
?> 

				<tr>
				<td><?php echo $dt2->descrip; ?></td>
				<td class="w3-right-align"><?php echo $dt2->precio;?> Bs <?php echo round($dt2->precio/$tasa->oficial,2);?> $</td>
				<td class="w3-center"><?php echo $dt2->cant;?></td>
				<td class="w3-right-align"><?php echo $dt2->tivabs;?> Bs <?php echo round($dt2->tivabs/$tasa->oficial,2);?> $</td>
				<td class="w3-right-align"><?php echo $dt2->tdescbs;?> Bs <?php echo round($dt2->tdescbs/$tasa->oficial,2);?> $</td>
				<td class="w3-right-align"><p class="w3-round-medium w3-fondodroid"><b><?php echo $dt2->dvipbs;?> Bs <?php echo round($dt2->dvipbs/$tasa->oficial,2);?> $</b></p></td>
				<td class="w3-right-align"><?php echo $dt2->bssiniva;?> Bs <?php echo round($dt2->bssiniva/$tasa->oficial,2);?> $</td>
				<td class="w3-right-align"><?php echo ROUND($dt2->totalbs-$dt2->dvipbs);?> Bs <?php echo round(($dt2->totalbs/$tasa->oficial)-($dt2->dvipbs/$tasa->oficial),2);?> $</td>
				<input type="hidden" id="<?php echo $elim_id_pedido;?>" value="<?php echo $dt2->id_pedido;?>">
				<td><a onclick="elim_pedido($('#<?php echo $elim_id_pedido;?>').val());return false;"><img src="images/borrar.png" alt="Eliminar" title="Eliminar" style="width:16px;height:16px;border:0;"></a></td>
				</tr>
<?php 
	
	endforeach;
	 
	$usuario=$this->session->userdata('usuario');
	$user=substr($usuario,1);
	$credito=$this->db->query("SELECT f.mmargen FROM scli AS f WHERE f.cliente='$user'")->row();
	If($credito->mmargen>0) {
		$margen=$credito->mmargen/100; $tcreditobs=$totalbs*$margen; $tcreditod=$totald*$margen;
	} else {
		$tcreditobs=0; $tcreditod=0;
	}

	$tbs=$totalbs-ROUND($tcreditobs,2);
	$tdol=$totald-ROUND($tcreditod,2);
	?>	
			</table>
  
			<table class="w3-table-all w3-left-align w3-hoverable" style="font-size: 14px" id="table">
			<tr>
			<td>Sub.Total</td>
			<td class="w3-fondodroid w3-right-align"><?php echo $sudtbs;?> Bs</td>
			<td class="w3-fondodroid w3-right-align"><?php echo $sudtd;?> $</td>
			</tr>
			<tr>
			<td>Iva</td>
			<td class="w3-fondodroid w3-right-align">+ <?php echo $iva;?> Bs</td>
			<td class="w3-fondodroid w3-right-align">+ <?php echo $ivad;?> $</td>
			</tr>
			<tr>
			<td>Descuento Proveedor</td>
			<td class="w3-fondodroid w3-right-align">- <?php echo $tdesbs;?> Bs</td>
			<td class="w3-fondodroid w3-right-align">- <?php echo $tdesd;?> $</td>
			</tr>
			<tr>
			<td>Descuento Drocerca <?php echo $credito->mmargen; ?>%</td>
			<td class="w3-fondodroid w3-right-align">- <?php echo ROUND($tcreditobs,2);?> Bs</td>
			<td class="w3-fondodroid w3-right-align">- <?php echo ROUND($tcreditod,2);?> $</td>
			</tr>
			<tr>
			<td>Total</td>
			<td class="w3-fondodroid w3-right-align"> <?php echo $tbs;?> Bs</td>
			<td class="w3-fondodroid w3-right-align"> <?php echo $tdol;?> $</td>
			</tr>
			</table>
			<br>
<?php if ($dt2 > 0):?>
			<input type="submit" name="Submit" onclick="alerta();" value="Enviar Factura" class="w3-button w3-round-xxlarge w3-centered w3-greendrocerca w3-hover-white w3-border w3-hover-border-greendrocerca" style="margin-left:15%"/>
<?php endif ?>
			<h4 class="w3-barras" style="margin-left:10%;width:100%"> Ultimo 10 Movimientos: </h4>
			<table class="w3-table-all w3-left-align w3-hoverable" style="margin-left:10%" id="table">
				<tr class="w3-fondodroid">
					<th>ID</th>
					<th>Fecha</th>
					<th>Sub Total</th>
					<th>IVA</th>
					<th>Importe</th>
					<th>Unidades</th>
					<th>Estatus</th>
					<th></th>
				</tr>
<?php 
	$cont=0; 
	foreach ($historial as $dt3): 
		$fecha   = $dt3['fecha'];
		$ftotals = number_format($dt3['totals'],'2',',','.');
		$fiva    = number_format($dt3['iva'],'2',',','.');
		$ftotalg = number_format($dt3['totalg'],'2',',','.');
		$cont    = $cont+1;
		$elim_id_wfac= 'elim_id_wfac'.$cont.'';
		if ($dt3['status']=='E') {
			$status = 'Enviado';
			$color  = 'w3-yellow';
		}elseif ($dt3['status']=='N') {
			$status = 'Pendiente';
			$color  = 'w3-red';
		} elseif ($dt3['status']=='A') {
			$status = 'Autorizada';
			$color  = 'w3-orange';
		} elseif ($dt3['status']=='P') {
			$status = 'Preparada';
			$color  = 'w3-blue';
		} elseif ($dt3['status']=='D') {
			$status = 'Despachada';
			$color  = 'w3-green';
		} elseif ($dt3['status']=='C') {
			$status='Cerrado';
			$color='w3-dark-grey';
		   }
?>
				<tr>
					<td><?php echo $dt3['numero'];?></td>
					<td><?php echo date_format(new DateTime ($fecha), "d/m/Y"); ?></td>
					<td class="w3-right-align"><?php echo $ftotals;?></td>
					<td class="w3-right-align"><?php echo $fiva;?></td>
					<td class="w3-right-align"><?php echo $ftotalg;?></td>
					<td class="w3-right-align"><?php echo $dt3['unidades'];?></td>
					<td class="<?php echo $color;?>"><?php echo $status;?></td>
					<input type="hidden" id="<?php echo $elim_id_wfac; ?>" name="id[]" value="<?php echo $dt3['numero']; ?>">
					<td class="<?php echo $color;?>"><a onclick="veritwfac($('#<?php echo $elim_id_wfac; ?>').val());document.getElementById('info').style.display='block';"><img src="images/buscar.png" alt="Ver" title="Ver" style="width:20px;height:20px;border:0;"></a></td>
				</tr>
<?php 
endforeach; ?>
			</table><br>

		<div class="w3-content w3-section" style="max-width:360px"> 
		<div id="banner-D"></div>
			</div>

		</div>
	

			</div>
		</div>
	</div>
	
	<div id="info" class="w3-modal">
		<div class="w3-modal-content w3-card-4" style="width: 500px;">
			<header class="w3-container w3-barras w3-padding-large"> 
				<span onclick="document.getElementById('info').style.display='none';" class="w3-button w3-display-topright">&times;</span>
				<h3>¡Notificación!</h3>
			</header>
			<div class="w3-container w3-center" id="reporte"></div>
		</div>
	</div>

	<div id="infoimg" class="w3-modal">
		<div class="w3-modal-content w3-card-4" style="width: 380px;height: 320px">
			<header class="w3-container w3-white"> 
				<span onclick="document.getElementById('infoimg').style.display='none';" class="w3-button w3-small w3-display-topright">&times;</span>
			</header><br><br>
			<div class="w3-container w3-center" id="verimg"></div>
		</div>
	</div>
</div> <!-- row -->
<script src="assets/js/functions_user.js?v=9"></script>
<script>
$(document).ready(function(){ 
	
	search_med();
	noti_cmbioclave(); 
	carsped();

});
</script>
</body>
</html>