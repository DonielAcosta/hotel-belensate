<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
######################################
# MamutSoft							 #
# Descrip: Vista del mantenimiento	 #
# @autor   Carlos Piña				 #
# @ultima  modificacion 06/04/2021	 #
######################################
$fecha = date('Y-m-d');
//echo $fecha;
?>
<html lang="es">

<head>
	<link rel='shortcut icon' href='../images/proteo/logocabeza.png'>
	<title>Sistema de Tickets</title>
	<style type='text/css'>
		body {
			background-image: url(../images/fondo.png);
			no-repeat center center fixed;
			background-size: cover;
			background-size: cover;
		}

		.table-principal {
			margin-left: 2px;
			margin-top: 100px;
			width: 50px;
			background-color: rgba(255, 255, 255, 0.5);
		}

		.table-puestos {
			height: 100px;
			width: 550px;
			border-width: 0px;
			border-style: ridge;
			border-radius: 20px;
			background-color: #ffffff;
			margin: 0;
			margin-top: 10px;
			margin-left: 10px;
		}

		.table-puestos2 {
			height: 100px;
			width: 300px;
			border-width: 0px;
			border-style: ridge;
			border-radius: 20px;
			background-color: #ffffff;
			margin-left: 10px;
			margin-top: 10px;
		}

		.tdt {
			background-image: url(../images/fverde2.png);
			height: 80px;
			width: 50px;
			border-radius: 15px;
			font-weight: bold;
			font-size: 35px;
			color: #000000;
			font-family: Arial;
			text-align: center;
		}

		.titulo2 {
			background-color: #ffffff;
			height: 10px;
			width: 10px;
			border-radius: 3px;
			font-weight: bold;
			font-size: 45px;
			color: #000000;
			font-family: Arial;
			text-align: center;
		}

		.tdt2 {
			background-color: #ffffff;
			height: 40px;
			width: 80px;
			border-radius: 3px;
			font-weight: bold;
			font-size: 160px;
			color: #046F0C;
			font-family: Arial;
			text-align: center;
		}

		.titulo1 {
			background-color: #ffffff;
			height: 10px;
			width: 10px;
			border-radius: 15px;
			font-weight: bold;
			font-size: 40px;
			color: #000000;
			font-family: Arial;
			text-align: center;
		}

		.titulo2 {
			background-color: #ffffff;
			height: 1px;
			width: 10px;
			border-radius: 3px;
			font-weight: bold;
			font-size: 45px;
			color: #000000;
			font-family: Arial;
			text-align: center;
		}
	</style>
	<script language='javascript' type='text/javascript' src='../system/jquery/jquery-3.3.1.min.js'></script>
	<script>
		$(function() {
			refresca();
		});

		function refresca() {
			setTimeout(function() {
				location.reload();
			}, 2000);
		}
	</script>

<body>
	<!--Tabla principal-->
	<table class='table-principal'>
		<tr>
			<td>
				<table class='table-puestos' cellspacing='10' cellpadding='5'>
					<tr>
						<td class='titulo1'> Ticket en Atencion </td>
					</tr>
					<?php
					//Busca puestos
					$mSQL  = "SELECT * FROM ticketp WHERE status != 'F' ORDER BY codigo DESC";
					$query = $this->db->query($mSQL);

					//Recorre puestos
					foreach ($query->result() as $row) { ?>
						<tr>
							<td class='tdt'>
								<?php echo $row->descrip; ?>
							</td>
							<?php
							//Busca si hay ticket
							if ($row->tipo == 'F') {
								$sql = "SELECT a.ticket
										FROM tickett AS a
										JOIN ticketp AS b
										ON a.pfactura=b.codigo
										WHERE a.fecha = '$fecha'
										AND a.pfactura = '$row->codigo'
										AND b.status <> 'F'
										AND a.pcaja IS NULL
										ORDER BY a.factura DESC
										LIMIT 1
										";
							}

							if ($row->tipo == 'C') {
								$sql = "SELECT a.ticket
										FROM tickett AS a
										JOIN ticketp AS b
										ON a.pcaja=b.codigo
										WHERE a.fecha = '$fecha'
										AND a.pcaja = '$row->codigo'
										AND b.status <> 'F'
										ORDER BY a.caja DESC
										LIMIT 1
										";
							}
							$ticket = $this->datasis->dameval($sql);
							?>

							<td class='tdt'>
								<?php echo $ticket; ?>
							</td>
						</tr>
					<?php
					}
					?>

				</table>
			</td>
			<!--tabla2-->
			<td>
				<table class='table-puestos2'>
					<tr>
						<td class='titulo2'>
							<?php
							$mSQL = "SELECT b.descrip
										FROM tickett AS a
										JOIN ticketp AS b
										ON a.ufactura=b.codusuario
										WHERE a.status = 'F'
										AND a.ucaja IS NULL
										AND a.pcaja IS NULL
										AND a.tipo <> 'J'
										AND a.caja = '00:00:00'
										AND a.factura <> '00:00:00'
										ORDER BY a.factura DESC
										LIMIT 1
										";
							$descrip = $this->datasis->dameval($mSQL);
							echo $descrip;
							?>
						</td>
					<tr>
						<td class='tdt2'>
							<?php
							$mSQL = "SELECT ticket
										FROM tickett
										WHERE status = 'F'
										AND ucaja IS NULL
										AND pcaja IS NULL
										AND caja = '00:00:00'
										AND tipo <> 'J'
										AND factura <> '00:00:00'
										ORDER BY factura DESC
										LIMIT 1
										";
							$nroticket = $this->datasis->dameval($mSQL);

							echo $nroticket;
							$dbnum = $this->datasis->dameval("SELECT numero FROM ticketc");
							if ($dbnum != $nroticket) {
								$this->db->query("UPDATE ticketc SET numero = '$nroticket' WHERE numero != '$nroticket' OR numero = ' '");
							?>
								<script language='javascript' type='text/javascript'></script>
								<script>
									$(function() {
										var snd = new Audio("../images/sonidos/sonido.mp3");
										/*
										snd.play();
										*/
									});
								</script>
							<?php
							}
							?>
						</td>
					</tr>
					<tr>
						<td class='titulo2'>
							<?php
							$mSQL = "SELECT b.descrip
										FROM tickett AS a
										JOIN ticketp AS b
										ON a.ucaja=b.codusuario
										WHERE a.status = 'C'
										AND a.ucaja IS NOT NULL
										AND a.pcaja IS NOT NULL
										AND a.caja <> '00:00:00'
										AND a.factura <> '00:00:00'
										ORDER BY a.caja DESC
										LIMIT 1
										";
							$descrip = $this->datasis->dameval($mSQL);
							echo $descrip;
							?>
						</td>
					</tr>
					<td class='tdt2'>
						<?php
						$mSQL = "SELECT ticket
										FROM tickett
										WHERE status = 'C'
										AND ucaja IS NOT NULL
										AND pcaja IS NOT NULL
										AND caja <> '00:00:00'
										AND factura <> '00:00:00'
										ORDER BY caja DESC
										LIMIT 1
										";
						$nroticket = $this->datasis->dameval($mSQL);
						echo $nroticket;
						?>
					</td>
		</tr>
	</table>

	</td>
	<!--table 3-->
	<td>
		<table class='table-puestos' cellspacing='10' cellpadding='5'>
			<tr>
				<td class='titulo1'>Proximo ticket</td>
			</tr>
			<?php
			//Busca puestos
			$mSQL  = "SELECT ticket,pfactura,id
												FROM tickett
												WHERE pfactura IS null
												ORDER BY id asc
												limit 8";
			$query = $this->db->query($mSQL);
			//Recorre puestos
			$i = 0;
			foreach ($query->result() as $row) {
				$i = $i + 1;
			?>
				<tr>
					<td class='tdt'>
						<?php echo $row->ticket; ?>
					</td>
					<td class='tdt'>
						<?php echo $i; ?>
					</td>
				</tr>
			<?php
			}
			?>

		</table>
	</td>
	</tr>
	</table>
</body>
</head>

</html>