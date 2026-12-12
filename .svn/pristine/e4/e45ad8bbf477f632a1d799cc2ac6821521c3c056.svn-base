<?php
	

?>
<style>

html, body {
     min-height: 100%;
}
#table {
  width: 80%; /* Ajusta el ancho según sea necesario */
  height: 620px; /* Ajusta la altura para mostrar aproximadamente 20 filas */
  overflow: auto; /* Agrega scroll si hay más de 20 filas */
  margin: 0 auto; /* Centra el contenedor horizontalmente */
}
#total{
	width: 80%;
	margin: 0 auto;
	margin-left: 74%;
}
#reten-table {
  width: 100%; /* La tabla ocupa el ancho del contenedor */
  border-collapse: collapse; /* Opcional: Colapsa los bordes de la tabla */
}

#reten-table th, #products-table td {
  padding: 8px;
  text-align: left;
  border-bottom: 1px solid #ddd; /* Opcional: Separa las filas con un borde */
}

/* Estilos para navegadores WebKit (Chrome, Safari, Edge) */
/* Ponemos un color de fondo y redondeamos las esquinas del thumb */
#reten-table::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 4px;
}

/* Cambiamos el fondo y agregamos una sombra cuando esté en hover */
#reten-table::-webkit-scrollbar-thumb:hover {
    background: #b3b3b3;
    box-shadow: 0 0 2px 1px rgba(0, 0, 0, 0.2);
}

/* Cambiamos el fondo cuando esté en active */
#reten-table::-webkit-scrollbar-thumb:active {
    background-color: #999999;
}

</style>
<script language="javascript" type="text/javascript">


function getsem(){

		var link2 =  "<?php echo site_url('finanzas/pgrivc/getsemanas'); ?>";
		var ano = document.getElementById("year").value;
		var mes = document.getElementById("mes").value;
		$.post(link2,{ "ano": ano, "mes": mes },
						function(data){
							$("select[name=\'sema\']").html(data);
					});
	}	


function buscar(){
	$('#table').empty();
		var ano = document.getElementById("year").value;
		var mes = document.getElementById("mes").value;
		var sema = document.getElementById("sema").value;

		var event_data = '';
		$('#table').html('<p>Cargando...</p>');
		$.ajax({
			url: "<?php echo site_url('finanzas/pgrivc/getretenciones'); ?>",
			type: "POST",
			dataType: 'json',
			data:{"ano": ano, "mes": mes, "sema": sema},
			success: function(data){
				pgrete = data.pgrivc;
				console.log(pgrete);
				//cana = data.cana;
				$('#table').empty();
				if (pgrete && pgrete.length > 0) {
					event_data = '';
					event_data += '<table id="reten-table" style="width:100%;margin-top:25px;">';
					event_data += '<tr style="height:10%;background-color: #f9f9f9;">';
					event_data += '<th style="background-color: #f4f4f4;padding: 12px 15px;text-align: left;border-bottom: 2px solid #ddd;cursor: pointer;"  title="Seleccionar Todos" onclick="toggleAllCheckboxes();">X</th>';
					//event_data += '<th style=" background-color: #f4f4f4;padding: 12px 15px;text-align: left;border-bottom: 2px solid #ddd;">Seleccionar</th>';
					event_data += '<th style="background-color: #f4f4f4;padding: 12px 15px;text-align: left;border-bottom: 2px solid #ddd;">Emision</th>';
					event_data += '<th style="background-color: #f4f4f4;padding: 12px 15px;text-align: left;border-bottom: 2px solid #ddd;">Codigo</th>';
					event_data += '<th style="background-color: #f4f4f4;padding: 12px 15px;text-align: left;border-bottom: 2px solid #ddd;">Nombre</th>';
					event_data += '<th style="background-color: #f4f4f4;padding: 12px 15px;text-align: left;border-bottom: 2px solid #ddd;">Factura</th>';
					event_data += '<th style="background-color: #f4f4f4;padding: 12px 15px;text-align: left;border-bottom: 2px solid #ddd;">Numero</th>';
					event_data += '<th style="background-color: #f4f4f4;padding: 12px 15px;text-align: left;border-bottom: 2px solid #ddd;">Retencion</th>';
					event_data += '<th style="background-color: #f4f4f4;padding: 12px 15px;text-align: left;border-bottom: 2px solid #ddd;">Comprobante</th>';
					event_data += '<th style="background-color: #f4f4f4;padding: 12px 15px;text-align: left;border-bottom: 2px solid #ddd;">Monto</th>';
				
					/*event_data += '<td id="detalle"></td>';*/
					event_data += '</tr>';
					
					$.each(pgrete, function(index, value){
						event_data += '<tr  id="identified">';
						event_data += '<td style="padding: 10px 15px;border-bottom: 1px solid #ddd;text-align:center;"><input onclick="selecciona();" type="checkbox" name="campo_<#id#>"  data-numero='+value.numero+'  data-fecha='+value.emision+'  data-saldo='+value.saldo+' data-numsmov='+value.numsmov+'   "></td>';
						//event_data += '<td style="font-size:7pt;border: 1px outset #000000;text-align:center;cursor: pointer;" title="Modificar Datos" onclick="modifdatos('+value.id+');" id="id_'+value.id+'">'+value.id+'</td>';
						event_data += '<td style="padding: 10px 15px;border-bottom: 1px solid #ddd;">'+value.emision+'</td>';
						event_data += '<td style="padding: 10px 15px;border-bottom: 1px solid #ddd;">'+value.cod_cli+'</td>';
						event_data += '<td style="padding: 10px 15px;border-bottom: 1px solid #ddd;">'+value.nombre+'</td>';
						event_data += '<td style="padding: 10px 15px;border-bottom: 1px solid #ddd;">'+value.tipo_ref+'</td>';
						event_data += '<td style="padding: 10px 15px;border-bottom: 1px solid #ddd;">'+value.numero+'</td>';
						event_data += '<td style="padding: 10px 15px;border-bottom: 1px solid #ddd;">'+value.tipo_doc+'</td>';
						event_data += '<td style="padding: 10px 15px;border-bottom: 1px solid #ddd;">'+value.nrocomp+'</td>';
						event_data += '<td style="padding: 10px 15px;border-bottom: 1px solid #ddd; text-align:right;">'+value.saldo+'</td>';
						
						//event_data += '<td style="font-size:7pt;border: 1px outset #000000;text-align:center;"><input onclick="cliccheck();" type="checkbox" id="check_'+value.id+'" name="check_'+value.id+'"></td>';
						event_data += '</tr>';
					});
					$("#totaltl").show();
					$("#totalSaldo").show();
					$("#btntxt").show();
					$("#btnpago").show();
					event_data += '</table>';
					$('#table').append(event_data);
				}else{
					$('#table').html('<p>No se encontraron datos para los criterios de búsqueda.</p>'); // Muestra un mensaje en la tabla
						$("#totaltl").hide(); // Oculta elementos si no hay datos
						$("#totalSaldo").hide();
						$("#btntxt").hide();
						$("#btnpago").hide();
				}
			}
			
		});
	
	}


		
function selecciona(){
		const checkboxes1 = document.querySelectorAll("input[type=\"checkbox\"]");

			checkboxes1.forEach(checkbox => {
				checkbox.addEventListener("change", handleCheckboxChange);
			});
	}
	

				
function handleCheckboxChange(event) {
					const checkbox = event.target;
					const isChecked = checkbox.checked;

					
					if (isChecked) {
					
					console.log("Checkbox seleccionado");
						var numero = $(this).attr("data-numero"); 
						var fecha = $(this).attr("data-fecha"); 
						

						 var saldo = parseFloat($(checkbox).attr("data-saldo")); 
						 console.log(saldo);

						 var totalSaldo = parseFloat($("#totalSaldo").text().replace(/\./g, '').replace(',', '.')) || 0;
						
				
							totalSaldo += saldo;
							console.log(totalSaldo);
							$("#totalSaldo").val(totalSaldo.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
						
							$("#totalSaldo").text(totalSaldo.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));

					}else {
					
						var numero = $(this).attr("data-numero");
 						var saldo = parseFloat($(checkbox).attr("data-saldo")); 
						 console.log(saldo);

						 var totalSaldo = parseFloat($("#totalSaldo").text().replace(/\./g, '').replace(',', '.')) || 0;
							totalSaldo -= saldo;
							$("#totalSaldo").text(totalSaldo.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
						

						
					}
				}


	
function toggleAllCheckboxes() {
					
					const checkboxes1 = document.querySelectorAll("input[type=\"checkbox\"]");
					console.log(checkboxes1);
						checkboxes1.forEach((checkbox) => {
						checkbox.checked = !checkbox.checked;
						var numero = $(checkbox).attr("data-numero");
						var fecha = $(checkbox).attr("data-fecha");
						var saldo = parseFloat($(checkbox).attr("data-saldo")); 
						 
					

					if (checkbox.checked) {
						var totalSaldo = parseFloat($("#totalSaldo").text().replace(/\./g, '').replace(',', '.')) || 0;
						
						totalSaldo += saldo;
						$("#totalSaldo").val(totalSaldo.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
						
						$("#totalSaldo").text(totalSaldo.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
						
						}else{
						
					
						var totalSaldo = parseFloat($("#totalSaldo").text().replace(/\./g, '').replace(',', '.')) || 0;
							totalSaldo -= saldo;
							$("#totalSaldo").val(totalSaldo.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
						
							$("#totalSaldo").text(totalSaldo.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
						}
						});
									
}

function generatxt() {
 
    const selectedCheckboxes = $("input[type=\"checkbox\"]:checked");
    let selectedData = [];
	var mes = document.getElementById("mes").value;
	var ano = document.getElementById("year").value;
    var sema = document.getElementById("sema").value;
    var fechadbd;
    var fechadbh;

  
    if (selectedCheckboxes.length > 0) {
        
        selectedCheckboxes.each(function() {
            var dbnumero = $(this).attr("data-numero");
            var value = $(this).val();

            selectedData.push({
                dbnumero: dbnumero
            });
        });
		console.log(mes+ano);
		var periodo = ano+mes;
		console.log(periodo);
     
       /* $.ajax({
            url: "<?php echo site_url('finanzas/pgrete/valorsemana'); ?>",
            dataType: 'json',
            type: 'POST',
            data: {'sema': sema},
            success: function(data){
                fechadbd = data.fechad;
                fechadbh = data.fechah;

                $('#fechad').val(fechadbd);
                $('#fechah').val(fechadbh);

              
                var fechad = $("#fechad").val().split("-").join("");
                var fechah = $("#fechah").val().split("-").join("");

                console.log(fechad);
                console.log(fechah);

                var cargando = true;
                var mensajeCargando = "Generando archivo, por favor espere...";
                window.alert(mensajeCargando);
				*/
                $.ajax({ 
                    url: "<?php echo site_url('finanzas/pgrivc/genetxt'); ?>",
                    dataType: "text",
                    type: "POST",
                    data: { dbnumero: selectedData,periodo: periodo},
                    success: function(data) {
                        var blob = new Blob([data], { type: "text/plain" });
                        var link = document.createElement("a");
                        link.href = window.URL.createObjectURL(blob);
                        var nombre = periodo.replace("-", "");
                        link.download = "Reten"+nombre+".txt";
                        
                        link.click();
                        
                        var mensajeDescarga = "Archivo descargado.";
                        window.alert(mensajeDescarga);

                       
						window.location.reload();
                    }
                });
       
    } else {
        var mensajeNoSeleccionados = "No hay registros seleccionados.";
        window.alert(mensajeNoSeleccionados);
    }
}
function generaxml() {
 
 const selectedCheckboxes = $("input[type=\"checkbox\"]:checked");
 let selectedData = [];
 var mes = document.getElementById("mes").value;
 var ano = document.getElementById("year").value;
 var sema = document.getElementById("sema").value;
 var fechadbd;
 var fechadbh;


 var rif     ="<?php echo preg_replace('/[^A-Za-z0-9]+/','',trim($this->datasis->traevalor('RIF'))); ?>";

 if (selectedCheckboxes.length > 0) {
	 
	 selectedCheckboxes.each(function() {
		 var dbnumero = $(this).attr("data-numero");
		 var value = $(this).val();

		 selectedData.push({
			 dbnumero: dbnumero
		 });
	 });
	 var periodo = ano+mes;
	 console.log(rif);

			$.ajax({ 
				 url: "<?php echo site_url('finanzas/pgrivc/genexml'); ?>",
				 dataType: "text",
				 type: "POST",
				 data: { dbnumero: selectedData,periodo: periodo},
				 success: function(data) {
					 var blob = new Blob([data], { type: "text/plain" });
					 var link = document.createElement("a");
					 link.href = window.URL.createObjectURL(blob);
					 var nombre = periodo.replace("-", "");
					
			
					 link.download = "retIslr" + nombre + "-" + rif + ".xml";
					
					 link.click();
					 
					 var mensajeDescarga = "Archivo descargado.";
					 window.alert(mensajeDescarga);

					
					 window.location.reload();
				 }
			 });
	
 } else {
	 var mensajeNoSeleccionados = "No hay registros seleccionados.";
	 window.alert(mensajeNoSeleccionados);
 }
}
function generapago() {
	//console.log("Ejecutando generapago...");
	const selectedCheckboxes = $("input[type=\"checkbox\"]:checked");
    // console.log(selectedCheckboxes);
	let selectedData = [];
    totalSaldo = 0;

			if (selectedCheckboxes.length > 0) {
				var totalSaldo = parseFloat($("#totalSaldo").text().replace(/\./g, '').replace(',', '.')) || 0;
				selectedCheckboxes.each(function() {	
						

				var numero = $(this).attr("data-numero");
				var numsmov = $(this).attr("data-numsmov");
				var saldo = parseFloat($(this).attr("data-saldo")); 
								
								// console.log(numero);

							// Agregar cada registro al array
				selectedData.push({
							numero: numero,
							numsmov: numsmov,
							saldo: saldo
											
				});

					

				})
					console.log(selectedData);
					console.log(totalSaldo);
						$.ajax({ 
						url: "<?php echo site_url('finanzas/pgrivc/ordenpago'); ?>",
						dataType: "json", 
						type: "POST",
						data: { registros: selectedData,totalSaldo: totalSaldo }, 
						success: function(response) {
							if (response && response.success === true) {
								alert("Registro actualizado");
								window.location.reload();
							} else {
								alert("Error al actualizar");
							}
						}
					});
	
			}else{
			var mensajeNoSeleccionados = "No hay registros seleccionados.";
			window.alert(mensajeNoSeleccionados);
			}

}

function realizarPeticion(data){
	console.log(data);

}

</script>
<?php  ?>
<table style="width:100%;border-collapse:collapse;padding:0px;">
	<div class="date-selector" >
		<label for="" style="font-family:AmstelvarAlpha;">Retenciones para el mes</label>
		<select name="mes" id="mes" onchange="getsem()" style="flex: 1;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-size: 14px;
            background-color: #f9f9f9;">
			<option value="">Todos</option>
			<?php
										$mSQL= "SELECT mes,nombre AS value FROM meses  GROUP BY mes";
										$sql = $this->db->query($mSQL);
										foreach($sql->result() as $row){
											$mes = $row->mes;
											$nombre   = $row->value; ?>
											<option style="font-size:9pt;" value="<?php echo $mes ?>"><?php echo $nombre ?></option> <?php
										}
										?>

		</select>


		<?php
			for($i=date('Y'); $i>=date('Y')-6;$i--) $anhos[$i]=$i;
			$years = $anhos;?>

		<label for="year">Del Año</label>
		<select name="" id="year" onchange="getsem()" style="flex: 1;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-size: 14px;
            background-color: #f9f9f9;">
			<option value="">Todos</option>
			<?php
			foreach($years as $key => $value){ ?>
			<option style="font-size:9pt;" value="<?php echo $key ?>"><?php echo $value ?></option> <?php
			}
			?>
		</select>



		<label for="">Si es por semana indique cual</label>
		<select name="sema" id="sema" style="flex: 1;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-size: 14px;
            background-color: #f9f9f9;  margin-right: 280px;">
			<option value="">Semanas</option></select>
		
		<button onclick="buscar();" style=" padding: 8px 15px;
				background-color: #2067B5;
				color: white;
				border: none;
				border-radius: 5px;
				font-size: 14px;
				cursor: pointer;
				white-space: nowrap;">BUSCAR</button>
		</div>
		
		<div id="table"></div>

			
		
		<div id="total">
			<h3 hidden id="totaltl" >Total Seleccionado: <span id="totalSaldo" hidden>0.00</span></h3>
		<!-- <h3 hidden id="totaltl"  >Total Seleccionado: <span style="text-align: right; justify-content: right;aling-items: right;" id="totalSaldo" hidden>0.00</span></h3>  -->
		</div>
	
		
		<div style="text-align: center;">
		
			<button hidden style=" padding: 12px 18px;
            background-color: #2067B5;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            white-space: nowrap;" type="button" id="btntxt" onclick="generaxml();">GENERAR XML</button>
					<button hidden  style=" padding: 12px 18px;
            background-color: #2067B5;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            white-space: nowrap;" type="button" id="btnpago" onclick="generapago();" style="margin-left: 10px;">ORDEN DE PAGO</button>
					<input type="hidden" id="fechad" value="" style="display:none;">
						<input type="hidden" id="fechah" value="" style="display:none;">
				</div>

			
			
		
</table>
<?php  ?>

 