<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
######################################
# ProteoERP							 #
# Description: Informe Gerencial	 #
# Author: Carlos Piña				 #
######################################
?>

<!DOCTYPE html>

<html style = "height: 95%;" lang = "es">
	<head>
		<script language='javascript' type='text/javascript' src='../assets/default/script/jquery.js'></script>
		<script>
			function buscar(){
				/* limpia tablas */
				$('#bancos').empty();
				$('#cxc').empty();
				$('#vence').empty();
				$('#invresu').empty();
				$('#ventas').empty();
				$('#compras').empty();
				$('#sprm').empty();
				$('#sprmvence').empty();
				
				/* Bancos */
				let desde 	= $('#desde').val();
				let hasta 	= $('#hasta').val();
				let n1 		= 0;
				let n2 		= 0;
				let n3 		= 0;
				let n4 		= 0;
				let n5 		= 0;
				let n6 		= 0;
				let n7 		= 0;
				let n8 		= 0;
				let sum1	= 0;
				let sum2	= 0;
				let sum3	= 0;
				let sum4	= 0;
				
				if(desde=='' || hasta==''){
					alert('Debe seleccionar un rago de fecha valido');
					return false;
				}
				
				$.ajax({
					url:  "<?php echo site_url('ventas/infgeren/buscar_bancos'); ?>",
					type: "POST",
					dataType: "json",
					data: {'desde': desde, 'hasta': hasta},
					success:
						function(data){
							bancos = data.bancos;
							
							$('#bancos tr').remove(); 
							var event_data = '';
							event_data += '<table style="width:100%;height:100%;">';
							event_data += '<tr>';
							event_data += '<td colspan="5" style="font-size:8pt;text-align:center;background-color:#325F8A;color:#FFFFFF;font-weight:bold;">Efectivo en Caja y Bancos</td>';
							event_data += '</tr>';
							event_data += '<tr>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Banco</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Saldo Inicial</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Ingresos</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Egresos</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Saldo Final</th>';
							event_data += '</tr>';
							$.each(bancos, function(index, value){
								event_data += '<tr>';
								event_data += '<td style="font-size:8pt;">'+value.banco+'</td>';
								n5 = parseFloat(value.saldoa);
								n6 = n5.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
								sum3 = n5+sum3;
								n7 = parseFloat(value.saldof);
								n8 = n7.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
								sum4 = n7+sum4;
								n1 = parseFloat(value.ingresos);
								n2 = parseFloat(value.egresos);
								n3 = n1.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
								n4 = n2.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
								sum1 = n1+sum1;
								sum2 = n2+sum2;
								event_data += '<td style="font-size:8pt;text-align:right;">'+n6+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+n3+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+n4+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+n8+'</td>';
								event_data += '</tr>';
							});
							event_data += '<tr>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:center;background-color:#8FAAC3;">Totales:</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum3.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum2.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum4.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '</tr>';
							event_data += '</table>';
							$('#bancos').append(event_data);
						},
				});
				
				/* cxc */
				let sum5	= 0;
				let sum6	= 0;
				let sum7	= 0;
				let sum8	= 0;
				
				$.ajax({
					url:  "<?php echo site_url('ventas/infgeren/buscar_cxc'); ?>",
					type: "POST",
					dataType: "json",
					data: {'desde': desde, 'hasta': hasta},
					success:
						function(data){
							ante= data.ante;
							cxc = data.cxc;
							
							$('#cxc tr').remove(); 
							var event_data = '';
							event_data += '<table style="width:100%;height:100%;">';
							event_data += '<tr>';
							event_data += '<td colspan="5" style="font-size:8pt;text-align:center;background-color:#325F8A;color:#FFFFFF;font-weight:bold;">Cuentas Por Cobrar Clientes</td>';
							event_data += '</tr>';
							event_data += '<tr>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Grupo</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Saldo Inicial</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Debitos</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Creditos</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Saldo Final</th>';
							event_data += '</tr>';
							
							event_data += '<tr>';
							event_data += '<td style="font-size:8pt;color:#1A1A70;font-weight:bold;">Saldo Anterior</td>';
							event_data += '<td style="font-size:8pt;color:#1A1A70;font-weight:bold;">'+ante+'</td>';
							event_data += '</tr>';
							
							$.each(cxc, function(index, value){
								event_data += '<tr>';
								event_data += '<td style="font-size:8pt;">'+value.gr_desc+'</td>';
								
								n1 = parseFloat(value.saldo);
								n2 = parseFloat(value.deber);
								n3 = parseFloat(value.haber);
								n4 = parseFloat(value.saldodoc);
								n5 = n1.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
								n6 = n2.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
								n7 = n3.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
								n8 = n4.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
								sum5 = n1+sum5;
								sum6 = n2+sum6;
								sum7 = n3+sum7;
								sum8 = n4+sum8;
								if(value.orden=='0'){
									event_data += '<td style="font-size:8pt;text-align:right;color:#1A1A70;font-weight:bold;">'+n5+'</td>';
									event_data += '<td style="font-size:8pt;text-align:right;color:#1A1A70;font-weight:bold;">'+n6+'</td>';
									event_data += '<td style="font-size:8pt;text-align:right;color:#1A1A70;font-weight:bold;">'+n7+'</td>';
									event_data += '<td style="font-size:8pt;text-align:right;color:#1A1A70;font-weight:bold;">'+n8+'</td>';
								}else{
									event_data += '<td style="font-size:8pt;text-align:right;">'+n5+'</td>';
									event_data += '<td style="font-size:8pt;text-align:right;">'+n6+'</td>';
									event_data += '<td style="font-size:8pt;text-align:right;">'+n7+'</td>';
									event_data += '<td style="font-size:8pt;text-align:right;">'+n8+'</td>';
								}
								
								
								event_data += '</tr>';
							});
							event_data += '<tr>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:center;background-color:#8FAAC3;">Totales:</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum5.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum6.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum7.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum8.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '</tr>';
							event_data += '</table>';
							$('#cxc').append(event_data);
						},
				});
				
				/* vencimientos */
				let sum9	= 0;
				let sum10	= 0;
				let sum11	= 0;
				let sum12	= 0;
				let sum13	= 0;
				let sum14	= 0;
				let sumto	= 0;
				
				$.ajax({
					url:  "<?php echo site_url('ventas/infgeren/buscar_vence'); ?>",
					type: "POST",
					dataType: "json",
					data: {'desde': desde, 'hasta': hasta},
					success:
						function(data){
							vence = data.vence;
							
							$('#vence tr').remove(); 
							var event_data = '';
							event_data += '<table style="width:100%;height:100%;">';
							event_data += '<tr>';
							event_data += '<td colspan="7" style="font-size:8pt;text-align:center;background-color:#325F8A;color:#FFFFFF;font-weight:bold;">Analisis de Vencimiento</td>';
							event_data += '</tr>';
							event_data += '<tr>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Grupo</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">No Vencidos</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Del 1 al 15</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Del 15 al 30</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Del 30 al 45</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Del 45 al 60</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Mas de 60</th>';
							event_data += '</tr>';
							$.each(vence, function(index, value){
								event_data += '<tr>';
								event_data += '<td style="font-size:8pt;">'+value.gr_desc+'</td>';
								n1 = parseFloat(value.nv);
								n2 = parseFloat(value.v15);
								n3 = parseFloat(value.v30);
								n4 = parseFloat(value.v45);
								n5 = parseFloat(value.v60);
								n6 = parseFloat(value.v6060);
								sum9  = n1+sum9;
								sum10 = n2+sum10;
								sum11 = n3+sum11;
								sum12 = n4+sum12;
								sum13 = n5+sum13;
								sum14 = n6+sum14;
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.nv).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.v15).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.v30).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.v45).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.v60).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.v6060).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '</tr>';
							});
							event_data += '<tr>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:center;background-color:#8FAAC3;">Totales:</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum9.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum10.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum11.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum12.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum13.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum14.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							sumto = sum10+sum11+sum12+sum13+sum14;
							event_data += '</tr>';
							event_data += '<tr>';
							event_data += '<td align="center" colspan="7" style="background-color:#325F8A;">';
							event_data += '<table style="style="width:100%;height:100%;">';
							event_data += '<tr>';
							event_data += '<td style="font-size:8pt;text-align:center;background-color:#325F8A;color:#FFFFFF;font-weight:bold;">Total Vencidos: '+sumto.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+' Total No Vencidos: '+sum9.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '</tr>';
							event_data += '</table>';
							event_data += '</td>';
							event_data += '</tr>';
							event_data += '</table>';
							$('#vence').append(event_data);
						},
				});
				
				/* Invresu */
				let sum15	= 0;
				let sum16	= 0;
				let sum17	= 0;
				let sum18	= 0;
				
				$.ajax({
					url:  "<?php echo site_url('ventas/infgeren/buscar_invresu'); ?>",
					type: "POST",
					dataType: "json",
					data: {'desde': desde, 'hasta': hasta},
					success:
						function(data){
							invresu = data.invresu;
							
							$('#invresu tr').remove(); 
							var event_data = '';
							event_data += '<table style="width:100%;height:100%;">';
							event_data += '<tr>';
							event_data += '<td colspan="5" style="font-size:8pt;text-align:center;background-color:#325F8A;color:#FFFFFF;font-weight:bold;">Inventarios</td>';
							event_data += '</tr>';
							event_data += '<tr>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Productos</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Saldo Inicial</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Entradas</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Salidas</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#8FAAC3;">Saldo Final</th>';
							event_data += '</tr>';
							$.each(invresu, function(index, value){
								event_data += '<tr>';
								event_data += '<td style="font-size:8pt;">'+value.descrip+'</td>';
								n1 = parseFloat(value.inicial);
								n2 = parseFloat(value.entradas);
								n3 = parseFloat(value.salidas);
								n4 = parseFloat(value.final);
								sum15 = n1+sum15;
								sum16 = n2+sum16;
								sum17 = n3+sum17;
								sum18 = n4+sum18;
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.inicial).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.entradas).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.salidas).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.final).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '</tr>';
							});
							event_data += '<tr>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:center;background-color:#8FAAC3;">Totales:</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum15.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum16.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum17.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#8FAAC3;">'+sum18.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '</tr>';
							event_data += '</table>';
							$('#invresu').append(event_data);
						},
				});
				
				/* Invresu */
				let sum19	= 0;
				let sum20	= 0;
				let sum21	= 0;
				let sum22	= 0;
				
				$.ajax({
					url:  "<?php echo site_url('ventas/infgeren/buscar_ventas'); ?>",
					type: "POST",
					dataType: "json",
					data: {'desde': desde, 'hasta': hasta},
					success:
						function(data){
							ventas = data.ventas;
							
							$('#ventas tr').remove(); 
							var event_data = '';
							event_data += '<table style="width:100%;height:100%;">';
							event_data += '<tr>';
							event_data += '<td colspan="5" style="font-size:8pt;text-align:center;background-color:#2C6E2C;color:#FFFFFF;font-weight:bold;">Ventas</td>';
							event_data += '</tr>';
							event_data += '<tr>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Productos</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Importe</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">UNDS</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">KGS</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Part%</th>';
							event_data += '</tr>';
							$.each(ventas, function(index, value){
								event_data += '<tr>';
								event_data += '<td style="font-size:8pt;">'+value.descrip+'</td>';
								n1 = parseFloat(value.tota);
								n2 = parseFloat(value.cana);
								n3 = parseFloat(value.peso);
								n4 = parseFloat(value.totad);
								sum19 = n1+sum19;
								sum20 = n2+sum20;
								sum21 = n3+sum21;
								sum22 = n4+sum22;
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.tota).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.cana).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.peso).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.totad).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '</tr>';
							});
							event_data += '<tr>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:center;background-color:#82A082;">Totales:</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum19.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum20.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum21.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum22.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '</tr>';
							event_data += '</table>';
							$('#ventas').append(event_data);
						},
				});
				
				/* Compras */
				let sum23	= 0;
				let sum24	= 0;
				let sum25	= 0;
				let sum26	= 0;
				
				$.ajax({
					url:  "<?php echo site_url('ventas/infgeren/buscar_compras'); ?>",
					type: "POST",
					dataType: "json",
					data: {'desde': desde, 'hasta': hasta},
					success:
						function(data){
							compras = data.compras;
							
							$('#compras tr').remove(); 
							var event_data = '';
							event_data += '<table style="width:100%;height:100%;">';
							event_data += '<tr>';
							event_data += '<td colspan="3" style="font-size:8pt;text-align:center;background-color:#2C6E2C;color:#FFFFFF;font-weight:bold;">Compras</td>';
							event_data += '<td colspan="2" style="font-size:8pt;text-align:center;background-color:#2C6E2C;color:#FFFFFF;font-weight:bold;">Insumos</td>';
							event_data += '</tr>';
							event_data += '<tr>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Productos</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Importe</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">KGS/UNID</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">KGS/UNID</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Importe</th>';
							event_data += '</tr>';
							$.each(compras, function(index, value){
								event_data += '<tr>';
								event_data += '<td style="font-size:8pt;">'+value.descrip+'</td>';
								n1 = parseFloat(value.importec);
								n2 = parseFloat(value.kgc);
								n3 = parseFloat(value.kgv);
								n4 = parseFloat(value.importev);
								sum23 = n1+sum23;
								sum24 = n2+sum24;
								sum25 = n3+sum25;
								sum26 = n4+sum26;
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.importec).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.kgc).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.kgv).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.importev).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '</tr>';
							});
							event_data += '<tr>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:center;background-color:#82A082;">Totales:</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum23.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum24.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum25.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum26.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '</tr>';
							event_data += '</table>';
							$('#compras').append(event_data);
						},
				});
				
				/* Sprm */
				let sum27	= 0;
				let sum28	= 0;
				let sum29	= 0;
				let sum30	= 0;
				
				$.ajax({
					url:  "<?php echo site_url('ventas/infgeren/buscar_sprm'); ?>",
					type: "POST",
					dataType: "json",
					data: {'desde': desde, 'hasta': hasta},
					success:
						function(data){
							sprm = data.sprm;
							
							$('#sprm tr').remove(); 
							var event_data = '';
							event_data += '<table style="width:100%;height:100%;">';
							event_data += '<tr>';
							event_data += '<td colspan="5" style="font-size:8pt;text-align:center;background-color:#2C6E2C;color:#FFFFFF;font-weight:bold;">Cuentas Por Pagar</td>';
							event_data += '</tr>';
							event_data += '<tr>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Grupo</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Saldo Inicial</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Debitos</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Creditos</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Saldo Final</th>';
							event_data += '</tr>';
							$.each(sprm, function(index, value){
								event_data += '<tr>';
								event_data += '<td style="font-size:8pt;">'+value.gr_desc+'</td>';
								n1 = parseFloat(value.saldoi);
								n2 = parseFloat(value.debitos);
								n3 = parseFloat(value.creditos);
								n4 = parseFloat(value.saldof);
								sum27 = n1+sum27;
								sum28 = n2+sum28;
								sum29 = n3+sum29;
								sum30 = n4+sum30;
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.saldoi).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.debitos).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.creditos).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.saldof).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '</tr>';
							});
							event_data += '<tr>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:center;background-color:#82A082;">Totales:</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum27.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum28.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum29.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum30.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '</tr>';
							event_data += '</table>';
							$('#sprm').append(event_data);
						},
				});
				
				/* sprm vence */
				let sum31	= 0;
				let sum32	= 0;
				let sum33	= 0;
				let sum34	= 0;
				let sum35	= 0;
				let sum36	= 0;
				
				$.ajax({
					url:  "<?php echo site_url('ventas/infgeren/buscar_sprm_vence'); ?>",
					type: "POST",
					dataType: "json",
					data: {'desde': desde, 'hasta': hasta},
					success:
						function(data){
							sprmvence = data.sprmvence;
							
							$('#sprmvence tr').remove(); 
							var event_data = '';
							event_data += '<table style="width:100%;height:100%;">';
							event_data += '<tr>';
							event_data += '<td colspan="7" style="font-size:8pt;text-align:center;background-color:#2C6E2C;color:#FFFFFF;font-weight:bold;">Analisis de Vencimiento</td>';
							event_data += '</tr>';
							event_data += '<tr>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Grupo</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">No Vencidos</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Del 1 al 15</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Del 15 al 30</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Del 30 al 45</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Del 45 al 60</th>';
							event_data += '<th style="font-size:8pt;text-align:center;background-color:#82A082;">Mas de 60</th>';
							event_data += '</tr>';
							$.each(vence, function(index, value){
								event_data += '<tr>';
								event_data += '<td style="font-size:8pt;">'+value.gr_desc+'</td>';
								n1 = parseFloat(value.nv);
								n2 = parseFloat(value.v15);
								n3 = parseFloat(value.v30);
								n4 = parseFloat(value.v45);
								n5 = parseFloat(value.v60);
								n6 = parseFloat(value.v6060);
								sum31  = n1+sum31;
								sum32 = n2+sum32;
								sum33 = n3+sum33;
								sum34 = n4+sum34;
								sum35 = n5+sum35;
								sum36 = n6+sum36;
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.nv).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.v15).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.v30).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.v45).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.v60).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '<td style="font-size:8pt;text-align:right;">'+parseFloat(value.v6060).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
								event_data += '</tr>';
							});
							event_data += '<tr>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:center;background-color:#82A082;">Totales:</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum31.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum32.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum33.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum34.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum35.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '<td style="font-size:8pt;font-weight:bold;text-align:right;background-color:#82A082;">'+sum36.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')+'</td>';
							event_data += '</tr>';
							event_data += '</table>';
							$('#sprmvence').append(event_data);
						},
				});
			}
		</script>
	</head>
	
	<body style='background-color:#FFFFFF;'>
		<table style='background-color:#BDCBD9;position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;' cellspacing='5' cellpadding='5'>
			<tr style='height:10%;background-color:#415F7C;'>
				<td style='color:#FFFFFF;border: 0px outset #000000;width:20%;font-weight:bold;font-size:16pt;text-align:center;font-family:Verdana,arial;'><img align='center' src='../images/logo.jpg'	width='60px' height='50px'/> <?php echo $titulo1; ?></td>
				<td style='color:#FFFFFF;border: 0px outset #000000;width:80%;font-weight:bold;font-size:18pt;text-align:center;font-family:Verdana,arial;'>Informe Gerencial</td>
			</tr>
			<tr>
				<td colspan='2'><b>Seleccione Rango de Fecha:</b> Desde: <input type="date" id="desde" name="desde"> Hasta: <input type="date" id="hasta" name="hasta"> <input type="button" value="Buscar" onclick="buscar()"></td>
			</tr>
			<tr style='height:85%;background-color:#FFFFFF;'>
				<td style='border: 0px outset #000000;' colspan='2' align='center'>
					<table style='width:80%;height:80%;'>
						<tr>
							<td style='border: 0px outset #000000;vertical-align:top;' id='bancos'></td>
							<td style='border: 0px outset #000000;vertical-align:top;' id='ventas'></td>
						</tr>
						<tr>
							<td style='border: 0px outset #000000;vertical-align:top;' id='cxc'></td>
							<td style='border: 0px outset #000000;vertical-align:top;' id='compras'></td>
						</tr>
						<tr>
							<td style='border: 0px outset #000000;vertical-align:top;' id='vence'></td>
							<td style='border: 0px outset #000000;vertical-align:top;' id='sprm'></td>
						</tr>
						<tr>
							<td style='border: 0px outset #000000;vertical-align:top;' id='invresu'></td>
							<td style='border: 0px outset #000000;vertical-align:top;' id='sprmvence'></td>
						</tr>
					</table>
				</td>
			</tr>
			<tr style='height:5%;background-color:#415F7C;'>
				<td style='border: 0px outset #000000;' colspan='2'>d</td>
			</tr>
		</table>
	</body>
</html>

