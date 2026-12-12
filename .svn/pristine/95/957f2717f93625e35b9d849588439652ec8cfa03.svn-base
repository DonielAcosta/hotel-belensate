<?php
echo $form_scripts;
echo $form_begin;
$tasa   = $this->datasis->tasadolar();
$tasae  = $this->datasis->tasaeuro();
$tasap  = $this->datasis->tasapeso();

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script type="text/javascript">
    $("#fecha").datepicker({dateFormat:"dd/mm/yy"});
    var today = new Date();
    $('#ffecha').val(today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2) + '-' + ('0' + today.getDate()).slice(-2));
    $('#tablaboton').hide();
    $('#espere').hide();
    $('#muestra').show();
    $('#tablacaja2').hide();
    $('#totales').hide();
    $('#mbenefi1').hide();
    $('#mbenefi2').hide();
    $('#dialog').hide();
    $('#monedareint').text('VES');
    $('#efectivodl').css("display", "none");
    $('#chequesdl').css("display", "none");

    const checkbox = document.getElementById('miCheckbox');

    $('#rifci').autocomplete({
	delay: 600,
	autoFocus: true,
	source: function(req, add){
	    $.ajax({
		url:  "<?php echo site_url('ajax/provocasprv'); ?>",
		type: "POST",
		dataType: "json",
		data: {"q":req.term},
		success:
		    function(data){
			var sugiere = [];
			if(data.length==0){
			    //$('#nombre').val('');
			    //$('#nombre_val').text('');
			    //$('#rifci').val('');
			    //$('#rifci_val').text('');
			    //$('#direc').val('');
			    //$('#direc_val').text('');
			}else{
			    $.each(data,
				function(i, val){
				    sugiere.push( val );
				});
			}
			add(sugiere);
		    },
	    })
	},
	minLength: 2,
	select: function( event, ui ) {
	    $('#cambista').attr("readonly", "readonly");
	    $('#cambista').val(ui.item.nombre);
	    $('#cambista').text(ui.item.nombre);
	    setTimeout(function() {  $("#cod_cli").removeAttr("readonly"); }, 1500);
	}
    });
    

	checkbox.addEventListener('change', function() {
	if (this.checked) {
		console.log('El checkbox está marcado');
		var tipo = $('#tipo').val();
		console.log(tipo);
		$('#numerortd').hide();
		$('#titulo').text("CAJA RECEPTORA");
			$.ajax({
				url: "<?php echo site_url('ajax/soloretirorec'); ?>",
				dataType: 'json',
				type: 'POST',
				success: function(response) {
				console.log(response);
				var select = $('#recibe');
				console.log(select);
				select.empty(); // Limpiar opciones existentes
	
				response.forEach(function(item) {
					var option = $('<option></option>');
					option.val(item.c);
					option.text(item.desca);
					select.append(option);
				});
				}
			});
	
			$.ajax({
				url: "<?php echo site_url('ajax/soloretiroenv'); ?>",
				dataType: 'json',
				type: 'POST',
				success: function(response) {
				console.log(response);
				var select = $('#envia');
				console.log(select);
				select.empty(); // Limpiar opciones existentes
				select.append($('<option></option>').val('').text('Seleccionar'));
				response.forEach(function(item) {
					var option = $('<option></option>');
					option.val(item.c);
					option.text(item.desca);
					select.append(option);
				});
				}
			});
		} else {
			$.ajax({
				url: "<?php echo site_url('ajax/banc'); ?>",
				dataType: 'json',
				type: 'POST',
				success: function(response) {
				console.log(response);
				var select = $('#envia');
				console.log(select);
				select.empty(); // Limpiar opciones existentes
	
				response.forEach(function(item) {
					var option = $('<option></option>');
					option.val(item.c);
					option.text(item.desca);
					select.append(option);
				});
				}
			});
			console.log('El checkbox está desmarcado');
			// Realizar las tareas adicionales que deseas hacer cuando el checkbox se desmarca
			$(document).ready(function() {
				var select = $('#recibe');
				select.empty(); // Elimina las opciones existentes
				// Agrega una opción vacía
				select.append($('<option>', {
					value: '',
					text: ''
				}));
			});
		}
	});

	function totamontoAA(){
		console.log('totamonto');
		var cheques   = Number($('#cheques').val());
		var efectivo  = Number($('#efectivo').val());
		var chequesd  = Number($('#chequesd').val());
		var efectivod = Number($('#efectivod').val());
		var moneda    = $('#moneda').text();
		var texto     = $("#fecha").val();
		var fecdoc    = texto.split('/').reverse().join('-');
		$.ajax({
			url: "<?php echo site_url('finanzas/bcaj/tasafechas'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'fecha': fecdoc},
			success: function(data){
				tasad = data.dolar;
			}
		});
	    if(moneda=='VES'){
			$('#efectivod').val(roundNumber(efectivo/tasad,2));
			$('#chequesd').val(roundNumber(cheques/tasad,2));
			$('#total_val').text(nformat(efectivo+cheques,2));
			$('#total_vald').text(nformat((efectivo+cheques)/tasad,2));
	    }else{
			$('#efectivo').val(roundNumber(efectivod*tasad,2));
			$('#cheques').val(roundNumber(chequesd*tasad,2));
			$('#total_val').text(nformat((chequesd+efectivod)*tasad,2));
			$('#total_vald').text(nformat(chequesd+efectivod,2));
		}
	}

	function totamonto(){
		console.log('totamonto');
		var cheques   = Number($('#cheques').val());
		var efectivo  = Number($('#efectivo').val());
		var chequesd  = Number($('#chequesd').val());
		var efectivod = Number($('#efectivod').val());
		var moneda    = $('#moneda').text();
		var texto     = $("#fecha").val();
		var fecdoc    = texto.split('/').reverse().join('-');
		var tasad     = 1;
		console.log('busca tasa '+moneda);

		$.ajax({
			url: "<?php echo site_url('finanzas/bcaj/tasafechas'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'fecha': fecdoc},
			success: function(data){
				tasad = data.dolar;
				if(moneda=='VES'){
					$('#efectivod').val(roundNumber(efectivo/tasad,2));
					$('#chequesd').val(roundNumber(cheques/tasad,2));
					$('#total_val').text(nformat(efectivo+cheques,2));
					$('#total_vald').text(nformat((efectivo+cheques)/tasad,2));
				}else{
					$('#efectivo').val(roundNumber(efectivod*tasad,2));
					$('#cheques').val(roundNumber(chequesd*tasad,2));
					$('#total_val').text(nformat((chequesd+efectivod)*tasad,2));
					$('#total_vald').text(nformat(chequesd+efectivod,2));
				}
console.log('tasad='+tasad+' efectivo='+efectivo+' Mone='+moneda);
			}
		});
	}

    function tipoopera(){
		var recibe =  $('#recibe').val();
		$.ajax({
			url: "<?php echo site_url('ajax/tipoopera'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'recibe': recibe},
			success: function(data){
				tipotra = data.tipotra;
				formaca = data.formaca;
				$('#tipoo_val').text(tipotra);
				$('#formaca_val').text(formaca);
			}
		});
    }

	function consiguemone(){
		console.log('consiguemone');
		var banco  = $('#envia').val();
		var tipor  = $('#tipor').val();
		var dolar  = $('#dolar').text().replace(',', '.');
	    var tasad  = parseFloat(dolar);
	    var euro   = $('#euro').text().replace(',', '.');
	    var tasae  = parseFloat(euro);
	    var peso   = $('#peso').text().replace(',', '.');
	    var tasap  = parseFloat(peso);
		var recibe = $('#recibe').val();
		var envia  = $('#envia').val();
		var monto  = $('#monto').val();
		var montoc = $('#montoc').val();
		$.ajax({
			url: "<?php echo site_url('ajax/tipoopera2'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'envia':envia,'recibe': recibe},
			success: function(data){
				tbanco  = data.tbanco;
				banco   = data.banco;
				proxch  = data.proxch;
				proxch2 = data.proxch2;
				moneda  = data.moneda;
				$('#monedae').val(moneda);
				if(tbanco=='CAJ'){
					$('#numeror').val(proxch);
					$('#numeror').attr("readonly", "readonly");
					$('#numeror').attr("readonly", "readonly");
				}else{
					$('#numeror').val('');
					$('#numeror').removeAttr("readonly", "readonly");
				}
				if(banco=='CAJ'){
					$('#numeroe').val(proxch2);
					$('#numeroe').attr("readonly", "readonly");
				}else{
					$('#numeroe').val('');
				}
				var monedae = $('#monedae').val();
				var moneda = $('#moneda').val();
				if(moneda=='USD' && monedae=='COP' ){
					cambio= montoc*tasad*tasap;
					$('#montoeq').val(roundNumber(cambio,2));
					$('#difcambio').val(roundNumber(cambio,2));
					var formateado = new Intl.NumberFormat('es-AR', {
						minimumFractionDigits: 2,
						maximumFractionDigits: 2
					}).format(cambio);
					$('#montoeqtx').text(formateado);
					$('#difcambiotx').text(formateado);
				}else if(moneda=='USD' && monedae=='EUR'){
					cambio= (montoc*tasad)/tasae;
					$('#montoeq').val(roundNumber(cambio,2));
					$('#difcambio').val(roundNumber(cambio,2));
					var formateado = new Intl.NumberFormat('es-AR', {
						minimumFractionDigits: 2,
						maximumFractionDigits: 2
					}).format(cambio);
					$('#montoeqtx').text(formateado);
					$('#difcambiotx').text(formateado);
				}else if(moneda=='COP' && monedae=='USD'){
					cambio= (montoc/tasap)/tasad;
					$('#montoeq').val(roundNumber(cambio,2));
					$('#difcambio').val(roundNumber(cambio,2));
					var formateado = new Intl.NumberFormat('es-AR', {
						minimumFractionDigits: 2,
						maximumFractionDigits: 2
					}).format(cambio);
					$('#montoeqtx').text(formateado);
					$('#difcambiotx').text(formateado);
				}else if(moneda=='COP' && monedae=='EUR'){
					cambio= (montoc/tasap)/tasae;
					$('#montoeq').val(roundNumber(cambio,2));
					$('#difcambio').val(roundNumber(cambio,2));
					var formateado = new Intl.NumberFormat('es-AR', {
						minimumFractionDigits: 2,
						maximumFractionDigits: 2
					}).format(cambio);
					$('#montoeqtx').text(formateado);
					$('#difcambiotx').text(formateado);
				}else if(moneda=='EUR' && monedae=='USD'){
					cambio= (montoc*tasae)/tasad;
					$('#montoeq').val(roundNumber(cambio,2));
					$('#difcambio').val(roundNumber(cambio,2));
					var formateado = new Intl.NumberFormat('es-AR', {
						minimumFractionDigits: 2,
						maximumFractionDigits: 2
					}).format(cambio);
					$('#montoeqtx').text(formateado);
					$('#difcambiotx').text(formateado);
				}else if(moneda=='EUR' && monedae=='COP'){
					cambio= (montoc*tasae)*tasap;
					$('#montoeq').val(roundNumber(cambio,2));
					$('#difcambio').val(roundNumber(cambio,2));
					var formateado = new Intl.NumberFormat('es-AR', {
						minimumFractionDigits: 2,
						maximumFractionDigits: 2
					}).format(cambio);
					$('#montoeqtx').text(formateado);
					$('#difcambiotx').text(formateado);
				}else if(moneda=='VES' && monedae=='COP'){
					cambio= montoc*tasap;
					$('#montoeq').val(roundNumber(cambio,2));
					$('#difcambio').val(roundNumber(cambio,2));
					var formateado = new Intl.NumberFormat('es-AR', {
						minimumFractionDigits: 2,
						maximumFractionDigits: 2
					}).format(cambio);
					$('#montoeqtx').text(formateado);
					$('#difcambiotx').text(formateado);
				}else if(moneda=='VES' && monedae=='EUR'){
					cambio= montoc/tasae;
					$('#montoeq').val(roundNumber(cambio,2));
					$('#difcambio').val(roundNumber(cambio,2));
					var formateado = new Intl.NumberFormat('es-AR', {
						minimumFractionDigits: 2,
						maximumFractionDigits: 2
					}).format(cambio);
					$('#montoeqtx').text(formateado);
					$('#difcambiotx').text(formateado);
				}else if(moneda=='VES' && monedae=='USD'){
					cambio= montoc/tasad;
					$('#montoeq').val(roundNumber(cambio,2));
					$('#difcambio').val(roundNumber(cambio,2));
					var formateado = new Intl.NumberFormat('es-AR', {
						minimumFractionDigits: 2,
						maximumFractionDigits: 2
					}).format(cambio);
					$('#montoeqtx').text(formateado);
					$('#difcambiotx').text(formateado);
				}	
			}
		});
		console.log('monedaaqui'+monedae);
    }

    function tipoopera2(){
		console.log('tipoopera');
		var recibe =  $('#recibe').val();
		var envia =  $('#envia').val();
		var monedae = $('#monedae').val();
		var moneda= $('#moneda').val();
		var opera = $('#opera').val();

		//console.log(moneda);
		if(moneda=='USD'){
			$("#monedae option[value='" + moneda + "']").prop("disabled", true);
		}else{
			$("#monedae option[value='" + moneda + "']").prop("disabled", false);
		}
		$.ajax({
			url: "<?php echo site_url('ajax/tipoopera2'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'envia':envia,'recibe': recibe},
			success: function(data){
				tbanco = data.tbanco;
				banco = data.banco;
				proxch = data.proxch;
				proxch2 = data.proxch2;
				moneda= data.moneda;
				if(tbanco=='CAJ'){
					$('#numeror').val(proxch);
					$('#numeror').attr("readonly", "readonly");
				}else{
					$('#numeror').val('');
					$('#numeror').removeAttr("readonly", "readonly");
				}
				if(banco=='CAJ'){
					$('#numeroe').val(proxch2);
					$('#numeroe').attr("readonly", "readonly");
				}else{
					//$("#numeroe").val('');
				}
			}
		});
    }

    function tipoopera3(){
		console.log('tipoopera3');
		var numeror = $('#numeror').val();
		var moneda =  $('#moneda').val();
		var monedae =  $('#monedae').val();
		var opera =   $('#opera').val();
		var dolar = <?php echo $this->datasis->tasadolar(); ?>;
		var euro = <?php echo $this->datasis->tasaeuro(); ?>;
		var peso = <?php echo $this->datasis->tasapeso(); ?>;
		$("#monedae option").prop("disabled", false);
		$("#monedae option[value='" + moneda + "']").prop("disabled", true);
		$.ajax({
			url: "<?php echo site_url('ajax/tipoopera3'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'moneda': moneda},
			success: function(response) {
				var select = $('#recibe');
				select.empty(); // Limpiar opciones existentes
				response.forEach(function(item) {
					var option = $('<option></option>');
					option.val(item.c);
					option.text(item.desca);
					select.append(option);
				});
			}
    	});
		consiguemone();
    }

    function tipoopera1(){
	    var moneda =  $('#monedae').val();
		var opera =   $('#opera').val();
		var dolar = <?php echo $this->datasis->tasadolar(); ?>;
		var euro = <?php echo $this->datasis->tasaeuro(); ?>;
		var peso = <?php echo $this->datasis->tasapeso(); ?>;	

		$.ajax({
			url: "<?php echo site_url('ajax/tipoopera3'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'moneda': moneda},
			success: function(response) {
				var select = $('#envia');
				select.empty(); // Limpiar opciones existentes
				response.forEach(function(item) {
					var option = $('<option></option>');
					option.val(item.c);
					option.text(item.desca);
					select.append(option);
				});
			}
		});
		consiguemone();
	}
    
    function sugeridor(){
	console.log('entra en sugeridor');
	    var opera =   $('#opera').val();
	    var dolar = $('#dolar').text().replace(',', '.');
	    var tasad = parseFloat(dolar);
	    var euro = $('#euro').text().replace(',', '.');
	    var tasae = parseFloat(euro);
	    var peso = $('#peso').text().replace(',', '.');
	    var tasap = parseFloat(peso);
	    console.log('suegeridor'+tasap);
		var cambio  = 0;
		var moneda  = $('#moneda').val();
	    var monedae = $('#monedae').val();
	    var monto   = $('#monto').val();
	    var montoc  = $('#montoc').val();
	    if(moneda=='USD' && monedae=='VES'){
			cambio = roundNumber(montoc*tasad,2);
			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
		    }).format(cambio);
			$('#montobr').val(cambio);
			$('#montoeq').val(cambio);
			$('#difcambio').val(cambio);
			$('#montoeqtx').text(formateado);
			$('#difcambiotx').text(formateado);
	    }else if(moneda=='USD' && monedae=='COP'){
			cambio = roundNumber((montoc*tasad*tasap),2);
			equivalente= roundNumber((montoc*tasad),2);
			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
		    }).format(cambio);
			$('#difcambio').val(cambio);
			$('#montoeq').val(cambio);		
			$('#montobr').val(equivalente);
			$('#montoeqtx').text(formateado);
			$('#difcambiotx').text(formateado);
	    }else if(moneda=='USD' && monedae=='EUR'){
			cambio = roundNumber((montoc*tasad/tasae),2);
			equivalente= roundNumber((montoc*tasad),2);
			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
		    }).format(cambio);
			$('#difcambio').val(cambio);
			$('#montoeq').val(cambio);
			$('#montobr').val(equivalente);

			$('#montoeqtx').text(formateado);
	        $('#difcambiotx').text(formateado);
		}else if(moneda=='COP' && monedae=='VES'){
			cambio = roundNumber(montoc/tasap,2);
			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
		    }).format(cambio);
		    $('#montoeqtx').text(formateado);
		    $('#difcambiotx').text(formateado);
			$('#difcambio').val(cambio);
			$('#montoeq').val(cambio);
			$('#montobr').val(cambio);
	    }else if(moneda=='COP' && monedae=='USD'){
			cambio = roundNumber(montoc/tasap/tasad,2);
			equivalente = roundNumber(montoc/tasap,2);
			$('#difcambio').val(cambio);
			$('#montoeq').val(cambio);
			$('#montobr').val(equivalente);
			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
		    }).format(cambio);
		    $('#montoeqtx').text(formateado);
		    $('#difcambiotx').text(formateado);
	    }else if(moneda=='COP' && monedae=='EUR'){
			cambio = roundNumber(montoc/tasap/tasae,2);
			equivalente = roundNumber(montoc/tasap,2);
			$('#difcambio').val(cambio);
			$('#montoeq').val(cambio);
			$('#montobr').val(equivalente);

			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(cambio);
			$('#montoeqtx').text(formateado);
			$('#difcambiotx').text(formateado);
	    }else if(moneda=='EUR' && monedae=='VES'){
			cambio = roundNumber(montoc*tasae,2);
			$('#difcambio').val(cambio);
			$('#montoeq').val(cambio);
			$('#montobr').val(cambio);
			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(cambio);
			$('#montoeqtx').text(formateado);
			$('#difcambiotx').text(formateado);
	    }else if(moneda=='EUR' && monedae=='COP'){
			cambio = roundNumber(montoc*tasae*tasap,2);
			equivalente = roundNumber(montoc*tasae,2);
			$('#difcambio').val(cambio);
			$('#montoeq').val(cambio);
			$('#montobr').val(equivalente);

			var formateado = new Intl.NumberFormat('es-AR', {
			minimumFractionDigits: 2,
			maximumFractionDigits: 2
			}).format(cambio);
			$('#montoeqtx').text(formateado);
			$('#difcambiotx').text(formateado);

	    }else if(moneda=='EUR' && monedae=='USD'){
			cambio = roundNumber(montoc*tasae/tasad,2);
			equivalente = roundNumber(montoc*tasae,2);
			$('#difcambio').val(cambio);
			$('#montoeq').val(cambio);
			$('#montobr').val(equivalente);
			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
		    }).format(cambio);
		    $('#montoeqtx').text(formateado);
		    $('#difcambiotx').text(formateado);
	    }else if(moneda=='VES' && monedae=='USD'){
			cambio = roundNumber(montoc/tasad,2);
			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
		    }).format(cambio);
			$('#montobr').val(montoc);
			$('#montoeq').val(montoc);
			$('#difcambio').val(cambio);
			$('#montoeqtx').text(formateado);
			$('#difcambiotx').text(formateado);
		}
	}

	function sugeridoe(){
		var monedae = $("#monedae").val();
		var moneda = $("#moneda").val();
		var monto  = $("#monto").val();
		console.log('monto'+monto);
		var dolar = $('#dolar').text().replace(',', '.');
		var tasad = parseFloat(dolar);
		var euro = $('#euro').text().replace(',', '.');
		var tasae = parseFloat(euro);
		var peso = $('#peso').text().replace(',', '.');
		var tasap = parseFloat(peso);
	    if(monedae=='USD'){
			$("#textbs").show();
		    var cambio = roundNumber(monto * tasad, 2);
		    var equivalente = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
		    }).format(cambio);
		    $('#textbs').text('Bs. ' + equivalente);
		    $('#montobe').val(cambio);
	    }else if(monedae=='EUR'){
			$("#textbs").show();
			cambio = roundNumber(monto*tasae,2);
			// var equivalente = cambio.toLocaleString('es-ES', { minimumFractionDigits: 2 });
		    var equivalente = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
		    }).format(cambio);
			$('#textbs').text('Bs. '+equivalente);
			$('#montobe').val(cambio);

	    }else if(monedae=='COP'){
			$("#textbs").show();
			cambio = roundNumber(monto/tasap,2);
			// var equivalente = cambio.toLocaleString('es-ES', { minimumFractionDigits: 2 });
		    var equivalente = new Intl.NumberFormat('es-AR', {
		    minimumFractionDigits: 2,
		    maximumFractionDigits: 2
		    }).format(cambio);
			console.log(cambio+'aqucam');
			$('#textbs').text('Bs. '+equivalente);
			$('#montobe').val(cambio);
	    }else if(monedae='VES'){
			$('#montobe').val(monto);
	    }
		diferencia();
	}

	function invertirTablas() {
		var opera =   $('#opera').val();
		var tabla1 = document.getElementById('tabla1');
		var tabla2 = document.getElementById('tabla2');

		// Obtener el contenedor padre de las tablas
		var contenedor = document.getElementById('contenedor');
		var espacio = document.createElement('div');
		espacio.style.height = '8px'; 
		if(opera=='VT'){
			// Mover tabla2 antes de tabla1
			contenedor.insertBefore(tabla2, tabla1);
			contenedor.insertBefore(espacio, tabla1);
		}else{
			contenedor.insertBefore(tabla1, tabla2);
			contenedor.insertBefore(espacio, tabla2);
		}
		const select = document.getElementById("monedae");
		const options = select.options;
		const sortedOptions = Array.from(options).sort(function(a, b) {
			return a.text.localeCompare(b.text);
		});
		select.innerHTML = "";
		sortedOptions.forEach(function(option) {
			select.appendChild(option);
		});
	}

	function cambiamone(){
		$('#moneda').val('VES');
		$('#monedae').val('USD');
		tipoopera3();
	}
	    
    function tipoopera4(){
		console.log('tipoopera4');
		var opera = $('#opera').val();
		if(opera=='CM'){
			var moneda =  $('#moneda').val();
			$.ajax({
				url: "<?php echo site_url('ajax/tipoopera4'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'moneda': moneda},
				success: function(response) {
					var select = $('#envia');
					select.empty(); // Limpiar opciones existentes
					response.forEach(function(item) {
						var option = $('<option></option>');
						option.val(item.c);
						option.text(item.desca);
						select.append(option);
					});
				}
			});
			tipoopera2();
		}
    }

    function tipooenvia(moneda,tipo){
		var moneda =  moneda;
		var tipoe = $('#tipoe').val();
		$('#moneda').val(moneda);
		$.ajax({
            url: "<?php echo site_url('ajax/tipooperaa'); ?>",
            dataType: 'json',
            type: 'POST',
            data: {'moneda': moneda,'tipo': tipo,'tipoe':tipoe},
            success: function(response) {
                var select = $('#recibe');
		
                select.empty(); // Limpiar opciones existentes
                
                response.forEach(function(item) {
                    var option = $('<option></option>');
                    option.val(item.c);
                    option.text(item.desca);
                    select.append(option);
                });
            }
        });
		//tipoopera2();
    }

    function diferencia(){
		var monto  = $("#monto").val();
		var montoeq  = $("#montoeq").val();
		var opera =  $('#opera').val();
		var montoc  = $("#montoc").val();
		var monedae = $("#monedae").val();
		var moneda = $("#moneda").val();

		var dolar = $('#dolar').text().replace(',', '.');
	    var tasad = parseFloat(dolar);
	    var euro = $('#euro').text().replace(',', '.');
	    var tasae = parseFloat(euro);
	    var peso = $('#peso').text().replace(',', '.');
	    var tasap = parseFloat(peso);

	    if(moneda=='USD' && monedae=='VES'){
			var diferencia = Number(montoeq) - Number(monto);
			$("#difcambio").val(roundNumber(diferencia,2));
			$("#difcambiobs").val(roundNumber(diferencia,2));

			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(diferencia);
		
			$("#difcambiobstx").text(formateado);
			$("#difcambiotx").text(formateado);

		}else if(moneda=='USD' && monedae=='COP'){
			var diferencia = Number(montoeq) - Number(monto);
			var difbs = diferencia/tasap;
			$("#difcambio").val(roundNumber(diferencia,2));
			$("#difcambiobs").val(roundNumber(diferencia/tasap,2));

			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(diferencia);
		
			var formateadobs = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(difbs);

			$("#difcambiobstx").text(formateadobs);
			$("#difcambiotx").text(formateado);

		}else if(moneda=='USD' && monedae=='EUR'){
			var diferencia = Number(montoeq) - Number(monto);
			var difbs = diferencia*tasad;
			$("#difcambio").val(roundNumber(diferencia,2));
			$("#difcambiobs").val(roundNumber(diferencia*tasad,2));


			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(diferencia);

			var formateadobs = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(difbs);

			$("#difcambiobstx").text(formateadobs);
			$("#difcambiotx").text(formateado);

		}else if(moneda=='COP' && monedae=='VES'){
			var diferencia = Number(montoeq) - Number(monto);
			$("#difcambio").val(roundNumber(diferencia,2));
			$("#difcambiobs").val(roundNumber(diferencia,2));

			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(diferencia);
		
			$("#difcambiobstx").text(formateado);
			$("#difcambiotx").text(formateado);

		}else if(moneda=='COP' && monedae=='USD'){
			var diferencia = Number(montoeq) - Number(monto);
			var difbs = diferencia*tasad;
			$("#difcambio").val(roundNumber(diferencia,2));
			$("#difcambiobs").val(roundNumber(diferencia*tasad,2));

			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(diferencia);
		
			var formateadobs = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(difbs);
		
			$("#difcambiobstx").text(formateadobs);
			$("#difcambiotx").text(formateado);

		}else if(moneda=='COP' && monedae=='EUR'){
			var diferencia = Number(montoeq) - Number(monto);
			var difbs = diferencia*tasae;
	
			$("#difcambio").val(roundNumber(diferencia,2));
			$("#difcambiobs").val(roundNumber(diferencia*tasae,2));

			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(diferencia);
		
			var formateadobs = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(difbs);

			$("#difcambiobstx").text(formateadobs);
			$("#difcambiotx").text(formateado);

		}else if(moneda=='EUR' && monedae=='VES'){
			var diferencia = Number(montoeq) - Number(monto);
	    
			$("#difcambio").val(roundNumber(diferencia,2));
			$("#difcambiobs").val(roundNumber(diferencia,2));

			var formateado = new Intl.NumberFormat('es-AR', {
			minimumFractionDigits: 2,
			maximumFractionDigits: 2
			}).format(diferencia);
		
			$("#difcambiobstx").text(formateado);
			$("#difcambiotx").text(formateado);

		}else if(moneda=='EUR' && monedae=='COP'){
			var diferencia = Number(montoeq) - Number(monto);
			var difbs = diferencia/tasap;
	    
			$("#difcambio").val(roundNumber(diferencia,2));
			$("#difcambiobs").val(roundNumber(diferencia/tasap,2));

			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(diferencia);
		
			var formateadobs = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(difbs);

			$("#difcambiobstx").text(formateadobs);
			$("#difcambiotx").text(formateado);

		}else if(moneda=='EUR' && monedae=='USD'){
			var diferencia = Number(montoeq) - Number(monto);
			var difbs = diferencia*tasad;
	    
			$("#difcambio").val(roundNumber(diferencia,2));
			$("#difcambiobs").val(roundNumber(diferencia*tasad,2));

			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(diferencia);
		
			var formateadobs = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(difbs);

			$("#difcambiobstx").text(formateadobs);
			$("#difcambiotx").text(formateado);

		}else if(moneda=='VES' && monedae=='USD'){
			var diferencia =  Number(montoc)-Number(monto*tasad);
			$("#difcambio").val(roundNumber(diferencia,2));
			$("#difcambiobs").val(roundNumber(diferencia,2));
			var diferenciabs= diferencia;

			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(diferencia);
		    

		    var formateadobs = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
		    }).format(diferenciabs);
		    $('#difcambiobstx').text(formateadobs);
		    $('#difcambiotx').text(formateado);

	    }else if(moneda=='VES' && monedae=='COP'){
			console.log(montoeq);
			var diferencia = Number(montoc)-Number(monto/tasap)  ;
			$('#difcambio').val(roundNumber(diferencia,2));
			$('#difcambiobs').val(roundNumber(diferencia,2));
			var diferenciabs= diferencia;
			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}).format(diferencia);

		    var formateadobs = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
		    }).format(diferenciabs);
		    $('#difcambiobstx').text(formateadobs);
		    $('#difcambiotx').text(formateado);

	    }else if(moneda=='VES' && monedae=='EUR'){
			console.log(montoeq);
			var diferencia = Number(montoc)-Number(monto*tasae) ;
			$('#difcambio').val(roundNumber(diferencia,2));
			$('#difcambiobs').val(roundNumber(diferencia,2));
			var diferenciabs= diferencia;

			var formateado = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
		    }).format(diferencia);

		    var formateadobs = new Intl.NumberFormat('es-AR', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
		    }).format(diferenciabs);
		    $('#difcambiobstx').text(formateadobs);
		    $('#difcambiotx').text(formateado);
	    }			
    }

	//Clic en fecha fecha cambio dolar
	function fechadocu(){
		console.log('entra');
		alert('Nota: Al cambiar la fecha se ajustara la tasa acorde a la misma para la diferencia en cambio, usted puede tambien cambiar dicha tasa manualmente');
		var texto  = $("#fecha").val();
		var fecdoc = texto.split('/').reverse().join('-');
		var opera =  $('#opera').val();
		$.ajax({
			url: "<?php echo site_url('finanzas/bcaj/tasafechas'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'fecha': fecdoc},
			success: function(data){
				dolar = data.dolar;
				euro  = data.euro;
				peso  = data.peso;
				$('#dolar').val(dolar);
				$('#euro').val(euro);
				$('#peso').val(peso);
				$('#dolar').text(dolar);
				$('#euro').text(euro);
				$('#peso').text(peso);
			}
		});
		var valorActual = $('#dolar').text();
	}

	function escribe(){	
	}

    function enviarecibe(){
		var envia =  $('#envia').val();
		var recibe =  $('#recibe').val();
		$.ajax({
			url: "<?php echo site_url('ajax/tipoopera2'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'envia':envia,'recibe': recibe},
			success: function(data){
				moneda= data.moneda;
				$('#moneda').text(moneda);
				if(moneda=='USD'){
					$('#monto').val('');					
					$('#efectivol').css("display", "none");
					$('#chequesl').css("display", "none");
					$('#efectivodl').show();
					$('#chequesdl').show();
				}else{
					$('#efectivodl').hide();
					$('#chequesdl').hide();
					$('#efectivol').show();
					$('#chequesl').show();
					$('#montod').val('');
				}
				$.ajax({
					url: "<?php echo site_url('ajax/tipoopera3'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'moneda': moneda},
					success: function(response) {
						var select = $('#recibe');
						select.empty(); // Limpiar opciones existentes
						response.forEach(function(item) {
							var option = $('<option></option>');
							option.val(item.c);
							option.text(item.desca);
							select.append(option);
						});
					}
				});
				console.log(moneda);
			}
		});
	}

    function procesarVariable(monedaa) {
		console.log('procesarVariable');
	    //var moneda = monedaa;
		console.log(monedaa+'monedaa');			
		var moneda = monedaa;
		    $.ajax({
		    url: "<?php echo site_url('ajax/tipoopera4'); ?>",
		    dataType: 'json',
		    type: 'POST',
		    data: {'moneda': moneda},
		    success: function(response) {
				var select = $('#recibe');
				console.log(select);
				select.empty(); // Limpiar opciones existentes
				response.forEach(function(item) {
					var option = $('<option></option>');
					option.val(item.c);
					option.text(item.desca);
					select.append(option);
				});
		    }
		});
	}

    function conceptoauto(){
		var moneda  = $('#moneda').val();
		var monedae = $('#monedae').val();
		var opera   = $('#opera').val();
		var montoc  = $('#montoc').val();
		var monto   = $('#monto').val();
		if(opera == 'CM'){
			var concep = 'CAMBIO MONETARIO COMPRA '+montoc+' '+moneda+'/'+monto+monedae;
		}else{
			var concep = 'CAMBIO MONETARIO VENTA '+monto+' '+monedae+'/'+montoc+moneda;
		}
		var concepto =  $('#concepto').val(concep);
		const monedaInput = document.getElementById("moneda");
		const monedaeInput = document.getElementById("monedae");
		const monedaValue = monedaInput.value;
		const monedaeValue = monedaeInput.value;
		console.log(monedaValue,monedaeValue+'concep');
    }
	
    function comisiontc(){
		var monto2 = Number($('#monto2').val());
		var tdcomi = Number($('#tdcomi').val());
		var islr2  = Number($('#islr2').val());
		var neto2  = Number($('#neto2').val());
		var monto  = Number($('#monto').val());
		var tccomi = Number($('#tccomi').val());
		var islr   = Number($('#islr').val());
		var neto   = Number($('#neto').val());
		var recibe =  $('#recibe').val();
		
		$.ajax({
			url: "<?php echo site_url('ajax/comisiontc'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'recibe': recibe, 'monto': monto},
			success: function(data){
				tipotra = data.tipotra;
				tccomi  = Number(data.tccomi);
				islr    = Number(data.islr);
				neto    = Number(data.neto);
				$('#tccomi').val(roundNumber(tccomi,2));
				$('#islr').val(roundNumber(islr,2));
				$('#neto').val(roundNumber(neto,2));
				$('#totamonto_val').text(nformat(monto+monto2,2));
				$('#totacomi_val').text(nformat(tccomi+tdcomi,2));
				$('#totaislr_val').text(nformat(islr+islr2,2));
				$('#totaneto_val').text(nformat(neto+neto2,2));
			}
		});
    }

    function comisiontd(){
		var monto  = Number($('#monto2').val());
		var tdcomi = Number($('#tdcomi').val());
		var islr2  = Number($('#islr2').val());
		var neto2  = Number($('#neto2').val());
		var monto2 = Number($('#monto').val());
		var tccomi = Number($('#tccomi').val());
		var islr   = Number($('#islr').val());
		var neto   = Number($('#neto').val());
		var recibe = $('#recibe').val();
	
		$.ajax({
			url: "<?php echo site_url('ajax/comisiontd'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'recibe': recibe, 'monto': monto},
			success: function(data){
				tipotra = data.tipotra;
				tdcomi  = Number(data.tdcomi);
				islr2   = Number(data.islr);
				neto2   = Number(data.neto);
				$('#tdcomi').val(roundNumber(tdcomi,2));
				$('#islr2').val(roundNumber(islr2,2));
				$('#neto2').val(roundNumber(neto2,2));
				$("#totamonto_val").text(nformat(monto+monto2,2));
				$("#totacomi_val").text(nformat(tccomi+tdcomi,2));
				$("#totaislr_val").text(nformat(islr+islr2,2));
				$("#totaneto_val").text(nformat(neto+neto2,2));
			}
		});
    }

    function tipoenvia(){
	var tipoe = $('#tipoe').val();
		if(tipoe=='ND'){
			var envia = $('#envia').val();
			$.ajax({
				url: "<?php echo site_url('ajax/tipoopera2'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'envia': envia},
				success: function(data){
					tipo   = data.banco;
					moneda = data.moneda;
					tipooenvia(moneda,tipo);
				}
			});
			$("#tipor").empty();
			$('#tipor').append('<option value="NC">Nota de Credito</option>');
			$("#mbenefi1").hide();
			$("#mbenefi2").hide();
		}
		if(tipoe=='CH'){
			var envia = $('#envia').val();
			$.ajax({
				url: "<?php echo site_url('ajax/tipoopera2'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'envia': envia},
				success: function(data){
					tipo   = data.banco;
					moneda = data.moneda;
					tipooenvia(moneda,tipo);
				}
			});
			$("#tipor").empty();
			$('#tipor').append('<option value="DP">Deposito</option>');
			$("#mbenefi1").show();
			$("#mbenefi2").show();
		}
    }
    
    function retiro(moneda){
		console.log('retiro');
		var moneda =  moneda;
		$('#moneda').val(moneda);
		console.log(moneda);
		$.ajax({
            url: "<?php echo site_url('ajax/soloretirorec'); ?>",
            dataType: 'json',
            type: 'POST',
            data: {'moneda': moneda},
            success: function(response) {
                var select = $('#recibe');
                select.empty(); // Limpiar opciones existentes
                response.forEach(function(item) {
                    var option = $('<option></option>');
                    option.val(item.c);
                    option.text(item.desca);
					select.append(option);
                });
            }
        });
    }

	function tipoenvia2(){
		console.log('tipoenvia2');
		var envia = $('#envia').val();
		const checkbox = document.getElementById('miCheckbox');
		if (checkbox.checked) {
			console.log('Checkbox is checked');
			$.ajax({
				url: "<?php echo site_url('ajax/tipoopera2'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'envia': envia},
				success: function(data){
				tipo = data.banco;
				moneda = data.moneda;
				if(tipo=='CAJ'){
					$('#tipoe').empty();
					$('#tipoe').append('<option value="ND">Nota de Debito</option>');
					$('#mbenefi1').hide();
					$('#mbenefi2').hide();
					$('#numeroetd').hide();
					$('#numerortd').hide();
				}else{
					$('#tipoe').empty();
					$('#tipoe').append('<option value="ND">Nota de Debito</option>');
					$('#tipoe').append('<option value="CH">Cheque</option>');
					$('#numeroetd').show();
					$('#numerortd').hide();
				}
				retiro(moneda);
				}
			});
			$('#concepto').val('');
		} else {
			console.log('Checkbox is NOT checked');
			$.ajax({
				url: "<?php echo site_url('ajax/tipoopera2'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'envia': envia},
				success: function(data){
					tipo = data.banco;
					moneda = data.moneda;
					if(tipo=='CAJ'){
						$("#tipoe").empty();
						$('#tipoe').append('<option value="ND">Nota de Debito</option>');
						$("#mbenefi1").hide();
						$("#mbenefi2").hide();
						$("#numeroetd").hide();
						$("#numerortd").hide();
					}else{
						$("#tipoe").empty();
						$('#tipoe').append('<option value="ND">Nota de Debito</option>');
						$('#tipoe').append('<option value="CH">Cheque</option>');
						$("#numeroetd").show();
						$("#numerortd").show();
					}
					tipooenvia(moneda,tipo);
				}
			});
		}
	}
    
    //Anexa reintegros
	function reintegros(){
		var banco = $("#envia").val();
		if(banco != ""){
			if(banco=='DF'){
			alert("No puede seleccionar la caja DF-Diferencia para esta operacion");
			}else{
			$.ajax({
				url: "<?php echo site_url('ajax/tablaanexosborra'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {},
				success: function(data){}
			});	
			cargainicial();
			$("#dialog").dialog( {height: 500, width: 550} );
			$("#dialog").html(data);
			$("#dialog").dialog( "open" );
			}
		}else{
			alert('Debe seleccionar el banco que envia');
		}
    }
    
	//Busca reintegros
	function buscarr(){
		var fecha = $("#dateanexo").val();
		var banco = $("#envia").val();
		var moneda = '';
		$.ajax({
			url: "<?php echo site_url('ajax/monebanco'); ?>",
			dataType: 'json',
			type: 'POST',
			async: false,
			data: {'banco': banco},
			success: function(data){
				moneda = data.bancomone;
			}
		});
		$.ajax({
			url:  '<?php echo site_url('ajax/reintegros'); ?>',
			dataType: 'json',
			type: 'POST',
			data: {'fecha': fecha, 'moneda': moneda},
			success: function(data){
				$('#tabladata tr').remove(); 
				var event_data = '';
				event_data += '<tr>';
				event_data += '<th style="border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Tipo</th>';
				event_data += '<th style="border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Numero</th>';
				event_data += '<th style="border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Fecha</th>';
				event_data += '<th style="border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Cliente</th>';
				event_data += '<th style="border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">MontoBs</th>';
				event_data += '<th style="border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Monto$</th>';
				event_data += '<th style="border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Anexar</th>';
				event_data += '</tr>';
				$.each(data.anexos, function(index, value){
					event_data += '<tr>';
					event_data +=  '<td style="border: 1px outset #000000;width:10px;">'+value.tipo_doc+'</td>';
					event_data +=  '<td style="border: 1px outset #000000;width:70px;text-align:right;">'+value.numero+'</td>';
					event_data +=  '<td style="border: 1px outset #000000;width:70px;">'+value.fecha+'</td>';
					event_data +=  '<td style="border: 1px outset #000000;width:70px;">'+value.cod_cli+'</td>';
					event_data +=  '<td style="border: 1px outset #000000;width:80px;text-align:right;font-weight:bold;">'+value.montob+'</td>';
					event_data +=  '<td style="border: 1px outset #000000;width:80px;text-align:right;font-weight:bold;">'+value.montod+'</td>';
					event_data +=  '<td style="border: 1px outset #000000;width:70px;text-align:center;"><input type="checkbox" id="vehicle1" name="vehicle1" value="Bike"></td>';
					event_data += '</tr>';
				});
				event_data += '<td><input type="button" value="Anexar" onclick="sobrante();"></td>'
				$('#tabladata').append(event_data);
			}
		});
    }
    
	//Clic en boton sobrantes
	function sobrante(moneda){
		var tasa   = <?php echo $this->datasis->tasadolar(); ?>;
		var banco  = $("#envia").val();
		var moneda = '';
		var monto  = 0;
		var suma   = 0;
		var grid   = document.getElementById("tabladata");
		var checkBoxes = grid.getElementsByTagName("INPUT");
		var numero = '';
		var fecha  = '';
	
		$.ajax({
			url: "<?php echo site_url('ajax/monebanco'); ?>",
			dataType: 'json',
			type: 'POST',
			async: false,
			data: {'banco': banco},
			success: function(data){
				moneda = data.bancomone;
			}
		});
	
		for (var i = 0; i < checkBoxes.length; i++) {
			if (checkBoxes[i].checked) {
				var row = checkBoxes[i].parentNode.parentNode;
				numero = row.cells[1].innerHTML;
				monto  = Number(row.cells[4].innerHTML);
				fecha  = row.cells[2].innerHTML;
				suma   = suma+monto;
				$.ajax({
					url: "<?php echo site_url('ajax/tablaanexos'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'numero': numero, 'fecha': fecha},
					success: function(data){}
				});	
			}
		}
	
		$("#monto").val(roundNumber(suma,2));
		if(moneda=='USD'){
			$('#monedareint').text('USD');
			$('#montodolar').text(nformat(suma/tasa,2));
			$('#montodolar').css('color','#183E62');
		}
		if(moneda=='VES'){
			$('#monedareint').text('USD');
			$('#montodolar').text(nformat(suma/tasa,2));
			$('#montodolar').css('color','#183E62');
		}
		$('#concepto').val('REINTEGRO DE SOBRANTE EN PAGO');
		$('#recibe').empty();
		$('#recibe').append('<option value="DF">DF-CAJA</option>');
		$('#dialog').dialog( "close" );
    }
    
	//Cambia monto
	function montocambia(){
		var moneda = $("#monedareint").text();
		var monto  = $("#monto").val();
		var tasa = <?php echo $this->datasis->tasadolar(); ?>;
		var cambio = 0;
		if(moneda=='USD'){
			cambio = nformat(monto/tasa,2);
		}
		if(moneda=='VES'){
			cambio = nformat(monto/tasa,2);
		}
		$("#montodolar").text(cambio);
    }
    
	//Carga inicial
	function cargainicial(){
		var moneda = '';
		var banco  = $("#envia").val();
		$.ajax({
			url: "<?php echo site_url('ajax/monebanco'); ?>",
			dataType: 'json',
			type: 'POST',
			async: false,
			data: {'banco': banco},
			success: function(data){
				moneda = data.bancomone;
			}
		});

		$.ajax({
			url:  '<?php echo site_url('ajax/bcajcargainicial'); ?>',
			dataType: 'json',
			type: 'POST',
			data: {'moneda': moneda},
			success: function(data){
				$('#tabladata tr').remove(); 
				var event_data = '';
				event_data += '<tr>';
				event_data += '<th style="border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Tipo</th>';
				event_data += '<th style="border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Numero</th>';
				event_data += '<th style="border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Fecha</th>';
				event_data += '<th style="border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Cliente</th>';
				event_data += '<th style="border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">MontoBs</th>';
				event_data += '<th style="border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Monto$</th>';
				event_data += '<th style="border: 1px outset #000000;background-color:#49677E;color:#FFFFFF;">Anexar</th>';
				event_data += '</tr>';
				$.each(data.anexos, function(index, value){
				event_data += '<tr>';
				event_data +=  '<td style="border: 1px outset #000000;width:10px;">'+value.tipo_doc+'</td>';
				event_data +=  '<td style="border: 1px outset #000000;width:70px;text-align:right;">'+value.numero+'</td>';
				event_data +=  '<td style="border: 1px outset #000000;width:70px;">'+value.fecha+'</td>';
				event_data +=  '<td style="border: 1px outset #000000;width:70px;">'+value.cod_cli+'</td>';
				event_data +=  '<td style="border: 1px outset #000000;width:80px;text-align:right;font-weight:bold;">'+value.montob+'</td>';
				event_data +=  '<td style="border: 1px outset #000000;width:80px;text-align:right;font-weight:bold;">'+value.montod+'</td>';
				event_data +=  '<td style="border: 1px outset #000000;width:70px;text-align:center;"><input type="checkbox" id="vehicle1" name="vehicle1" value="Bike"></td>';
				event_data += '</tr>';
				});
				event_data += '<td><input type="button" value="Anexar" onclick="sobrante();"></td>'
				$('#tabladata').append(event_data);
			}
		});
    }

	function bolivar(){
		var texto  = $("#fecha").val();
		var fecdoc = texto.split('/').reverse().join('-');
		$.ajax({
			url: "<?php echo site_url('finanzas/bcaj/tasafechas'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'fecha': fecdoc},
			success: function(data){
				dolar = data.dolar;
				euro  = data.euro;
				peso  = data.peso;
				console.log(dolar);
		
				var montod = $("#montod").val();
				var bs = roundNumber(montod*dolar,2);
				$("#monto").val(bs);
				var formattedNum = nformat(bs, 2);
				$("#ves").text('VES ' + formattedNum);
			}
		});
	}

    function dolares(){
		var texto  = $("#fecha").val();
		var fecdoc = texto.split('/').reverse().join('-');
		$.ajax({
		url: "<?php echo site_url('finanzas/bcaj/tasafechas'); ?>",
		dataType: 'json',
		type: 'POST',
		data: {'fecha': fecdoc},
		success: function(data){
			dolar = data.dolar;
			euro  = data.euro;
			peso  = data.peso;
			console.log(dolar);
			var monto  = $("#monto").val();
			var dl     = roundNumber(monto/dolar,2);
			$("#montod").val(dl);
			var formattedNum = nformat(dl, 2);
			$("#usd").text('USD '+formattedNum);
			}
		});
    }

	function validarepetido(){
		var numero = $('#numeror').val();
		var recibe = $('#recibe').val();
		if(recibe === ''){
			alert('Debe Seleccionar La Entidad Que Recibe');
			$('#numeror').val(0);
		}else{
			$.ajax({
			url: "<?php echo site_url('finanzas/bcaj/validarepetido'); ?>",
			dataType: 'json',
			type: 'POST',
			data: {'numero': numero, 'recibe': recibe},
			success: function(data){
				existe = data.existe;
				if(existe=='S'){
					alert('El Numero Ya Existe Para Ese Banco!!!!');
					$('#numeror').val(0);
				}
			}
			});
		}
	}
    
    //INGRESA CAMPOS TABLA ANEXOS AQUI 
    $('#tbl-refund tbody input[type="checkbox"]').change(function(E){
		var numero = '';
		var fecha  = ''; 
		var monto  = 0; 
    
		if (this.checked){
			numero = $(this).attr("data-numero"); 
			fecha = $(this).attr("data-fecha");
			monto = $(this).attr("data-monto");
			$.ajax({ 
				url: "<?php echo site_url('ajax/tablaanexos'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'numero': numero , 'fecha':fecha, 'monto': monto},
				success: function(data){}
			});
		} else { 
			numero = $(this).attr("data-numero");
			$.ajax({ 
				url: "<?php echo site_url('ajax/tablaborra');?>",
				dataType: 'json', 
				type: 'POST',
				data: {'numero': numero},
				success: function(data){}
			});
			var estado = 'Desmarcado';
			console.log('Checkbox', estado); 
			console.log("Valor del Checkbox:  " + $(this).val());
		}
    });
    
    //SUMA REINTEGROS SELECCIONADOS AQUI 
    function sumar(){
		var monto = 0;
		var suma = 0;
		var comision = 0; 
		var total = 0;
		var suma1= 0; 
		var totalc = 0;
		var total1= 0; 
		var grid = document.getElementById('tbl-refund');
		var checkBoxes = grid.getElementsByTagName('INPUT');

		for (var i = 0; i < checkBoxes.length; i++) {
			if (checkBoxes[i].checked){
				var row = checkBoxes[i].parentNode.parentNode;
				monto  = Number(row.cells[4].innerHTML);
				suma   = suma+monto;
				comision = suma*0.03; 
				total = suma+comision; 
			}
		}
		$("#comision").text(roundNumber(comision,2)); 
		$("#comision").val(roundNumber(comision,2)); 
		$("#mtotal").text(roundNumber(suma,2)); 
		$("#total").val(roundNumber(total,2));
		$("#totalm").text(roundNumber(total,2));

		var item = document.getElementById("comision");
		item.addEventListener('input', e=>{
			suma1  = $("#comision").val();
			total1 = roundNumber(suma,2);
			totalc = total1+Number(suma1);
			$("#total").val(roundNumber(totalc,2));
			$("#totalm").text(roundNumber(totalc,2));
		});
	}

    //ACTUALIZA ESTADO DESCARTADO AQUI 
    function actualizar(){
		var grid = document.getElementById('tbl-refund');
		var checkBoxes = grid.getElementsByTagName('INPUT');
		var numero = '';
		for (var i = 0; i < checkBoxes.length; i++) {
			if (checkBoxes[i].checked) {
				var row = checkBoxes[i].parentNode.parentNode;
				numero = row.cells[1].innerHTML;			   
				$.ajax({
					url: "<?php echo site_url('ajax/estadosfpa'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'numero': numero},
					success: function(data){
						location.reload();
					}
				});	   
			}
		}
    }

    //OBTIENE VALORES PARA ACTUALIZAR REINTEGROS PAGADOS AQUI 
    function agregar(id){
		var numero = $('input[id^=confi]').filter(function (){  //INGRESA EL VALOR CONFIRMACION
			return $(this).val();
		}).map(function (){
			var nconfirmacion = $(this).val();
			var id =document.getElementById("id").value;
			var fac =document.getElementById("factura").value;
			$.ajax({
				url: "<?php echo site_url('ajax/tpago'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'nconfirmacion': nconfirmacion, 'id': id},
				success: function(data){
					window.location.reload();
				}
			})
			console.log(nconfirmacion);
        });
	
		//INGRESA VALOR DE LA FECHA DE PAGO 
		var fecha = $('input[id^=date]').filter(function(){
			return $(this).val();
		}).map(function(){
			var fecha = $(this).val().toString();
			var fechap = fecha.replaceAll('-','');
			var id =document.getElementById("id").value;
			var fac =document.getElementById("factura").value;
			$.ajax({
				url: "<?php echo site_url('ajax/tfecha'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'fechap': fechap , 'id': id },
				success: function(data){}
			})
		});	
	}

    //DIAGLOS REGISTRAR REINTEGRO AQUI 
    function reintegro(){
		$('#dialog').dialog( {height: 450, width: 520} );
		$('#dialog').dialog( "open" );
		$('#dialog').dialog("widget")      // get the dialog widget element
		.find(".ui-dialog-titlebar-close") // find the close button for this dialog
		.hide();    

		$('#factura').autocomplete({
			source: function(request,response){
				$.ajax({
					url: "<?php echo site_url('ajax/buscard'); ?>",
					type: "POST",
					dataType: 'json',
					data:{"q":request.term},
					success: function(data){
						response(data);
					}
				});
			},
			minLength:4,
			select: function(event,ui){
				$('#factura').attr("readonly", "readonly");
				$('#factura').val(ui.item.value);
				$('#clienteT').val(ui.item.clienteT);
				$('#clienteT_val').text(ui.item.clienteT);
				$('#fechafa').val(ui.item.fecha);
				$('#fechafa_val').text(ui.item.fecha);
				$('#monto').val(ui.item.monto);
				$('#monto_val').text(ui.item.monto);
				$('#id').val(ui.item.id);
				$('#id_val').text(ui.item.id);
			}
		});
    }

    //ACCION CANCELAR DIALOG AQUI 
    function cerrar (){ 
		$('#dialog').dialog( "close" );
		$('#factura').val('');	
		$('factura').attr("readonly", false)
		$("#fechafa_val").html('');
		$("#monto_val").html('');
		$("#clienteT_val").html('');
		$('#confi').val('');	
		if ($('#factura').val()== ''){
			$("#factura").attr("readonly", false); 
		} else {
			$("#factura").attr("readonly", true); 
		}		
    }
    
    //BUSCA MOVIMIENTOS A DEPOSITAR AUTOMATICA
    function buscarm(){
		$('#movim').empty();
		var fecha = $('#ffecha').val();
		var event_data = '';
	
		$.ajax({
			url: "<?php echo site_url('finanzas/bcaj/buscarmovi'); ?>",
			type: "POST",
			dataType: 'json',
			data:{"fecha": fecha},
			success: function(data){
				sfpa = data.sfpa;
				cana = data.cana;
			
				if(cana==0){
					$('#movim tr').remove(); 
					event_data = '';
					event_data += '<table style="width:100%;height:100%;border: 0px outset #000000;" cellspacing="2" cellpadding="2">';
					event_data += '<tr><td style="color:#8E3434;font-weight:bold;font-size:16pt;text-align:center;">No Existen Transferecias Para la Fecha Seleccionada</td></tr>';
					event_data += '</table>';
					$('#movim').append(event_data);
					$("#tablaboton").hide();
					$("#tablacaja2").hide();
					$('#detalle').hide();
				}else{
					$("#tablaboton").show();
					$("#tablacaja2").show();
					$('#movim tr').remove();
					$('#detalle').hide();
					event_data = '';
					event_data += '<table style="width:100%;border: 0px outset #000000;overflow-y: auto;overflow-x: hidden;display: block;height: 190px;" cellspacing="0" cellpadding="0">';
					event_data += '<tr style="height:10%;">';
					event_data += '<th style="width:80px;background-color:#2D5984;color:#FFFFFF;font-weight:bold;font-size:9pt;text-align:center;">Id</th>';
					event_data += '<th style="width:80px;background-color:#2D5984;color:#FFFFFF;font-weight:bold;font-size:9pt;text-align:center;">FC Nro</th>';
					event_data += '<th style="width:40px;background-color:#2D5984;color:#FFFFFF;font-weight:bold;font-size:9pt;text-align:center;">Banco</th>';
					event_data += '<th style="width:90px;background-color:#2D5984;color:#FFFFFF;font-weight:bold;font-size:9pt;text-align:center;">Referencia</th>';
					event_data += '<th style="width:70px;background-color:#2D5984;color:#FFFFFF;font-weight:bold;font-size:9pt;text-align:center;">Monto</th>';
					event_data += '<th style="width:50px;background-color:#2D5984;color:#FFFFFF;font-weight:bold;font-size:9pt;text-align:center;">Cliente</th>';
					event_data += '<th style="width:50px;background-color:#2D5984;color:#FFFFFF;font-weight:bold;font-size:9pt;text-align:center;">Tipo</th>';
					event_data += '<th style="width:50px;background-color:#2D5984;color:#FFFFFF;font-weight:bold;font-size:9pt;text-align:center;cursor: pointer;"  title="Seleccionar Todos" onclick="selltodos();">X</th>';
					event_data += '</tr>';
					$.each(sfpa, function(index, value){
						event_data += '<tr>';
						event_data += '<td style="font-size:7pt;border: 1px outset #000000;text-align:center;cursor: pointer;" title="Modificar Datos" onclick="modifdatos('+value.id+');" id="id_'+value.id+'">'+value.id+'</td>';
						event_data += '<td style="font-size:7pt;border: 1px outset #000000;text-align:center;">'+value.numero+'</td>';
						event_data += '<td style="font-size:7pt;border: 1px outset #000000;text-align:left;">'+value.banco+'</td>';
						event_data += '<td style="font-size:7pt;border: 1px outset #000000;text-align:left;">'+value.num_ref+'</td>';
						event_data += '<td style="font-size:7pt;border: 1px outset #000000;text-align:right;">'+value.monto+'</td>';
						event_data += '<td style="font-size:7pt;border: 1px outset #000000;text-align:center;">'+value.cod_cli+'</td>';
						event_data += '<td style="font-size:7pt;border: 1px outset #000000;text-align:center;">'+value.lotetipo+'</td>';
						event_data += '<td style="font-size:7pt;border: 1px outset #000000;text-align:center;"><input onclick="cliccheck();" type="checkbox" id="check_'+value.id+'" name="check_'+value.id+'"></td>';
						event_data += '</tr>';
					});
					event_data += '</table>';
					$('#movim').append(event_data);
				}
			}
		});
    }
    
    //MODIFICA DATOS DE SFPA
    function modifdatos(id){
		$("#detalle").empty();
		var event_data = "";
		$.ajax({
			url: "<?php echo site_url('finanzas/bcaj/buscasfpa'); ?>",
			type: "POST",
			dataType: "json",
			data:{"id": id},
			success: function(data){
				banco 	= data.banco;
				num_ref = data.num_ref;
				bancos  = data.bancos;
				tipos   = data.tipos;
				tipo	= data.tipo;
				$('#detalle').show();
				event_data += '<table style="width:100%;border: 1px outset #000000;" cellspacing="2" cellpadding="2">';
				event_data += '<tr><td colspan="2" style="width:100px;background-color:#80A4C6;color:#FFFFFF;font-weight:bold;font-size:9pt;text-align:center;">Detalles Del Mov.</td></tr>';
				event_data += '<tr>';
				event_data += '<td>Id:</td>';
				event_data += '<td id="idnro">'+id+'</td>';
				event_data += '</tr>';
				event_data += '<tr>';
				event_data += '<td>Banco:</td>';
				event_data += '<td><select style="font-size:7pt;width:90px;" name="mbanc" id="mbanc">';
				$.each(bancos, function(index, value){
					if(banco === value.codbanc){
						event_data += '<option style="font-size:7pt;" selected="selected" value="'+value.codbanc+'">'+value.banco+'</option>';
					}else{
						event_data += '<option style="font-size:7pt;" value="'+value.codbanc+'">'+value.banco+'</option>';
					}
				});
				event_data += '</select></td>';
				event_data += '</tr>';
				event_data += '<tr>';
				event_data += '<td>Numero:</td>';
				event_data += '<td><input style="font-size:7pt;width:70px;" type="text" id="mref" name="mref" value="'+num_ref+'"></td>';
				event_data += '</tr>';
				event_data += '<tr>';
				event_data += '<td>Tipo:</td>';
				event_data += '<td><select style="font-size:7pt;width:90px;" name="mtipo" id="mtipo">';
				$.each(tipos, function(index, value){
					if(tipo === value.lotetipo){
						event_data += '<option style="font-size:7pt;" selected="selected" value="'+value.lotetipo+'">'+value.lotetipo+'</option>';
					}else{
						event_data += '<option style="font-size:7pt;" value="'+value.lotetipo+'">'+value.lotetipo+'</option>';
					}
				});
				event_data += '</select></td>';
				event_data += '</tr>';
				event_data += '<tr><td colspan="2" align="center">.</td></tr>';
				event_data += '<tr>';
				event_data += '<td><button style="font-size:7pt;width:50px;" type="button" onclick="mcanc();">Cerrar</button></td>';
				event_data += '<td><button style="font-size:7pt;width:50px;" type="button" onclick="majusta();">Ajustar</button></td>';
				event_data += '</tr>';
				event_data += '</table>';
				$('#detalle').append(event_data);
			}
		});
    }
    
    //TOTALIZA MOV. SELECCIONADOS
    function cliccheck(){
		var grid 		= document.getElementById("movim");
		var checkBoxes 	= grid.getElementsByTagName("INPUT");
		var banco		= "";
		var monto		= 0;
		var suma		= 0;
	
		for(var i = 0; i < checkBoxes.length; i++){
			if (checkBoxes[i].checked) {
			var row = checkBoxes[i].parentNode.parentNode;
			banco = row.cells[2].innerHTML;
			monto = parseFloat(row.cells[4].innerHTML);
			suma  = suma+monto;
			}
		}
	
		$("#totales").empty();
		var event_data = "";
		event_data += '<table style="width:100%;border: 0px outset #000000;" cellspacing="0" cellpadding="0">';
		event_data += '<tr>';
		event_data += '<td style="font-size:8pt;font-weight:bold;">Total Bs a Depositar:</td>';
		event_data += '<td style="font-size:14pt;font-weight:bold;">'+nformat(suma,2)+'</td>';
		event_data += '</tr>';
		event_data += '</table>';
		$('#totales').append(event_data);
	
		if(suma>0){
			$("#totales").show();
		}else{
			$("#totales").hide();
		}
    }
    
	//CIERRA CUADRO DE AJUSTE
	function mcanc(){
		$("#detalle").hide();
	}
    
	//AJUSTA SFPA
	function majusta(){
		var id  = $("#idnro").text();
		var ref = $("#mref").val();
		var bco = $("#mbanc").val();
		var tip = $("#mtipo").val();
		var grid 		= document.getElementById("movim");
		var checkBoxes 	= grid.getElementsByTagName("INPUT");
	
		for(var i = 0; i < checkBoxes.length; i++){
			var row = checkBoxes[i].parentNode.parentNode;
			numero  = row.cells[0].innerHTML;
			if(id === numero){
				row.cells[3].innerHTML = ref;
				row.cells[2].innerHTML = bco;
				row.cells[6].innerHTML = tip;
			}
		}
		$("#detalle").hide();
	}
    
	//SELECCIONAR TODOS LISTA AUTOMATICO DEPOSITO
	function selltodos(){
		var grid 		= document.getElementById("movim");
		var checkBoxes 	= grid.getElementsByTagName("INPUT");
		for(var i = 0; i < checkBoxes.length; i++){
			var row = checkBoxes[i].parentNode.parentNode;
			numero  = row.cells[0].innerHTML;
			$("#check_"+numero).prop( "checked", true );
		}
		cliccheck();
	}
    
	//DESMARCA TODOS DE LA LISTA
	function destodos(){
		var grid 		= document.getElementById("movim");
		var checkBoxes 	= grid.getElementsByTagName("INPUT");
		for(var i = 0; i < checkBoxes.length; i++){
			var row = checkBoxes[i].parentNode.parentNode;
			numero  = row.cells[0].innerHTML;
			$("#check_"+numero).prop( "checked", false );
		}
		cliccheck();
    }
    
    //CANCELA DP AUTOMATICOS
	function cancelar(){
		$("#fshow").dialog("close");
	}
    
    //ENVIA LOTE
    function lote(){
		var lote = getlot();
		setTimeout(savelote(lote), 6000);
    }
    
	function savelote(lote){
		$("#espere").show();
		$("#muestra").hide();
		var grid 		= document.getElementById("movim");
		var checkBoxes 	= grid.getElementsByTagName("INPUT");
		var banco		= "";
		var numero		= "";
		var monto		= "";
		var tipo		= "";
		var id			= 0;
		var fecha 		= $("#ffecha").val();
		var mcaj		= $("#mcaj").val();
		var r			= "";
		var cuenta		= 1;
		for(var i = 0; i < checkBoxes.length; i++){
			if (checkBoxes[i].checked) {
			var row = checkBoxes[i].parentNode.parentNode;
			id	  = row.cells[0].innerHTML;
			banco = row.cells[2].innerHTML;
			numero= row.cells[3].innerHTML;
			monto = row.cells[4].innerHTML;
			tipo  = row.cells[6].innerHTML;
			$.ajax({
				url: "<?php echo site_url('finanzas/bcaj/guardadpauto'); ?>",
				type: "POST",
				dataType: "json",
				data:{"banco": banco, "numero": numero, "monto": monto, "fecha": fecha, "mcaj": mcaj, "id": id, "lote": cuenta, "tipo": tipo},
				success: function(data){}
			});
			cuenta++;
			}
		}
		location.reload();
	}
    
	//DEVUELVE NUMERO DE LOTE
	function getlot(){
		var lote = '';
		$.ajax({
			url: "<?php echo site_url('finanzas/bcaj/getlotedp'); ?>",
			type: "POST",
			dataType: "json",
			async: false,
			data:{},
			success: function(data){
				lote = data.lote;
			}
		});
		return lote;
	}

</script>
<?php } ?>
<?php echo $form->tipo->output;
/*
<!--fieldset  style='border: 1px outset #000000; background: #132341;'>
<table width='100%' cellspacing='0' cellpadding='0'>
    <tr>
< ? php if ($form->tipo->insertValue == 'DE') {  ? >
	<td style='font-size:8pt;text-align:center;font-weight:bold;'><font color = '#FFFFFF'>CONSIGNACION PAGO ELECTRONICO</font></td>
< ? php } elseif ($form->tipo->insertValue == 'TR') { ? >
	<td style='font-size:8pt;text-align:center;font-weight:bold;'><font color = '#FFFFFF'>CONSIGNACION TARJETAS</font></td>
< ? php } elseif ($form->tipo->insertValue == 'RR') { ? >
	<td style='font-size:8pt;text-align:center;font-weight:bold;'><font color = '#FFFFFF'>CONSIGNACION DEPOSITO BANCARIO</font></td>
< ? php } elseif ($form->tipo->insertValue == 'TF') { ? >
		<td style='font-size:8pt;text-align:center;font-weight:bold;'><font color = '#FFFFFF'>TRANSFERENCIAS ENTRE CUENTAS</font></td>
< ? php } elseif ($form->tipo->insertValue == 'RS') {  ? >
	<td style='font-size:8pt;text-align:center;font-weight:bold;'><font color = '#FFFFFF'>REINTEGRO DE SOBRANTES</font></td>
< ? php } ? >
	</tr>
</table>
</fieldset-->
*/
?>
<?php if ($form->tipo->insertValue == 'AU') {  ?>
	<input type="checkbox" id="miCheckbox" style="display: none;">	

	<table style='position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;'>
		<tr style='height:10%;'>
			<td style='color:#FFFFFF;font-weight:bold;font-size:14pt;text-align:center;background-color:#2D5984;'>Transferencias Por Lotes<td>
		</tr>
		<tr id='espere'>
			<td align='center'><img src='../../images/doggydig.gif' style='width:50%;height:50%;'></td>
		</tr>
		<tr id='muestra' style='height:90%;'>
			<td style='border: 0px outset #000000;'>
			<table style='width:100%;height:100%;'>
				<tr style='height:10%;background-color:#80A4C6;'>
					<td style='font-weight:bold;font-size:9pt;text-align:center;color:#FFFFFF;'>Seleccione Una Fecha De Movimientos:</td>
					<td align='center'><input style='width:90%;text-align:center;' onchange = "buscarm();" type="date" id="ffecha" name="ffecha"></td>
				</tr>
				<tr style='height:90%;'>
					<td id='movim' style='vertical-align:top;'>
				
					</td>
					<td id='detalle' style='vertical-align:top;'></td>
				</tr>
				<tr>
					<td id='totales' style='background-color:#2D5984;color:#FFFFFF;'></td>
				</tr>
				<tr>
					<td>
						<table width='100%;' id='tablacaja2' style='background-color:#80A4C6;color:#FFFFFF;'>
							<tr>
								<td align='center' style='font-size:8pt;font-weight:bold;'>Envia:</td>
								<td>
									<select style="font-size:7pt;width:100%;" name="mcaj" id="mcaj">
										<?php
										$mSQL= "SELECT codbanc, CONCAT(codbanc,'-',banco) AS banco FROM banc WHERE tipocta='K' ORDER BY banco";
										$sql = $this->db->query($mSQL);
										foreach($sql->result() as $row){
											$codbanc = $row->codbanc;
											$banco   = $row->banco; ?>
											<option style="font-size:7pt;" value="<?php echo $codbanc ?>"><?php echo $banco ?></option> <?php
										}
										?>
									</select>
								</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td>
						<table width='100%;' id='tablaboton' style='background-color:#80A4C6;color:#FFFFFF;'>
							<tr>
								<td align='center'><input style='width:100%;vertical-align:top;' type="button" id="botonl" value="Enviar Depositos" onclick="savelote()"></td>
								<td align='center'><input style='width:100%;vertical-align:top;' type="button" id="botonm" value="Marcar Todos" onclick="selltodos()"></td>
								<td align='center'><input style='width:100%;vertical-align:top;' type="button" id="botond" value="Desmarcar Todos" onclick="destodos()"></td>
								<td align='center'><input style='width:100%;vertical-align:top;' type="button" id="botonc" value="Cancelar" onclick="cancelar()"></td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td></tr>
	</table>
<?php } ?>

<?php if ($form->tipo->insertValue == 'CA') {  ?>
	<input type="checkbox" id="miCheckbox" style="display: none;">	
	<table style='position:absolute;top:0;bottom:0;left:0;right:0;width:100%;'>
		<tr>
			<td style='color:#FFFFFF;font-weight:bold;font-size:14pt;text-align:center;background-color:#2D5984;'>Cambio Monetario<td>
		</tr>
		<tr id='espere'>
			<td align='center'><img src='../../images/doggydig.gif' style='width:50%;height:50%;'></td>
		</tr>
		<tr>
			<td>
				<table style='width:100%;font-size:12pt'>
					<tr>
						<td style='background: #008000;color: #FFFFFF;width:33%;text-align: center;'>
							US Dolar: <span id="dolar"><b><?php echo nformat($tasa,2); ?></b></span>
						</td>
						<td style='background: #4537C1;color: #FFFFFF;width:33%;text-align: center;'>
							Euro: <span id="euro"><b><?php echo nformat($tasae,2); ?></b></span>
						</td>
						<td style='background: #AD9014;color: #FFFFFF;text-align: center;'>
							Pesos: <span id="peso"><b><?php echo nformat($tasap,2); ?></b></span>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td>
				<table style='width:100%;border: 1px outset #92B8CB;border-style: solid;'>
					<tr>
						<td  style='width:100%;'>
							<table style='width:100%;' cellspacing='1' cellpadding='1'>
								<tr style='height:5px;border: 0px outset #000000;width:50%;'>
									<td class="littletablerowth"><?php echo $form->opera->label;  ?></td>
									<td class="littletablerow"  ><?php echo $form->opera->output;  ?></td>
									<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
									<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</td>
		<tr>
			<td>
				<table id='tabla1' style='width:100%;border: 1px outset #92B8CB;border-style: solid;' cellspacing='2' cellpadding='2'>
					<caption style='color:#FFFFFF;font-weight:bold;font-size:14pt;text-align:center;background-color:#2E4B77;width:100%;'>DIVISA RECIBIDA:</caption>
					<tr>
						<td  style='width:100%;'>
							<table style='width:100%;border-collapse:collapse;'>
								<tr>
									<td class="littletablerowth"><?php echo $form->moneda->label;  ?></td>
									<td class="littletablerow"  ><?php echo $form->moneda->output; ?></td>
									<td class="littletablerowth"><?php echo $form->montoc->label;  ?></td>
									<td class="littletablerow"  ><?php echo $form->montoc->output; ?></td>
								</tr>
								<tr>
									<td class="littletablerowth"><?php echo $form->recibe->label;  ?></td>
									<td class="littletablerow"  ><?php echo $form->recibe->output; ?></td>
									<td class="littletablerowth"><?php echo $form->tipor->label; ?></td>
									<td class="littletablerow"  ><?php echo $form->tipor->output; ?></td>
									<td id='recibee'  class="littletablerowth"><?php echo $form->numeror->label; ?></td>
									<td id='recibee2' class="littletablerow"  ><?php echo $form->numeror->output; ?></td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</td>
		<tr>
			<td>
				<table id='tabla2' style='width:100%;border: 1px outset #92B8CB;border-style: solid;border-collapse:collapse;'>
					<caption style='color:#FFFFFF;font-weight:bold;font-size:14pt;text-align:center;background-color:#2E4B77;width:100%;'>DIVISA ENTREGADAS:</caption>
					<tr>
						<td  style='width:100%;'>
							<table style='width:100%;'>
								<tr style='height:5px;border: 0px outset #000000;width:50%;'>
									<td class="littletablerowth"><?php echo $form->envia->label;  ?></td>
									<td class="littletablerow"  ><?php echo $form->envia->output; ?></td>
									<td class="littletablerowth"><?php echo $form->tipoe->label; ?></td>
									<td class="littletablerow"  ><?php echo $form->tipoe->output; ?></td>
									<td id='enviaa'  class="littletablerowth"><?php echo $form->numeroe->label; ?></td>
									<td id='enviaa2' class="littletablerow"  ><?php echo $form->numeroe->output; ?></td>
								</tr>
								<tr style='height:5px;border: 0px outset #000000;width:50%;'>
									<td class="littletablerowth"><?php echo $form->monedae->label;  ?></td>
									<td class="littletablerow"  ><?php echo $form->monedae->output; ?></td>
									<td colspan='3' class="littletablerowth"><?php echo $form->monto->label; ?> 
										<span id="textbs" style="text-align: right; font-weight: bold; color: #0056b3;"></span>
									</td>
									<td colspan='3' class="littletablerow"  ><?php echo $form->monto->output; ?></td>
								</tr>
							</table>
							<table style='width:100%;background:#CCEAF4;font-size:12pt;'>
								<tr>
									<td style="font-weight: bold;width:160px;"><?php echo $form->montoeq->label;  ?></td>
									<td style="font-weight: bold;color:blue;text-align: left;"><span id="montoeqtx" >0.00</span></td>
									<td style="font-weight: bold;width:140px;"><?php echo $form->difcambio->label; ?></td>
									<td style="font-weight: bold;color:red;text-align: right;"><span id="difcambiobstx" >0.00</span></td> 
									<!--td style="font-weight: bold;text-align: right;color:red;"><span id="difcambiotx" ></span> </td-->
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</td>
		<tr>
			<td>
				<table id='' style='width:100%;border: 1px outset #92B8CB;border-style: solid;' cellspacing='1' cellpadding='2'>
					<caption style="color:#1a397b; font-weight:bold; font-size:10pt; text-align:left;margin-top: 5px;">CAMBISTA:</caption>
					<tr>
						<td class="littletablerowth"><?php echo $form->rifci->label; ?></td>
						<td class="littletablerow"  ><?php echo $form->rifci->output; ?></td>
						<td class="littletablerowth"><?php echo $form->cambista->label;  ?></td>
						<td class="littletablerow"  ><?php echo $form->cambista->output; ?></td>
					</tr>
				</table>
			</td>
		<tr>
			<td>
				<table style='width:100%;border: 1px outset #92B8CB;border-style: solid;' cellspacing='2' cellpadding='2'>
					<tr>
						<td  style='width:100%;'>
							<table style='width:100%;' cellspacing='1' cellpadding='1'>
								<tr style='height:5px;border: 0px outset #000000;width:50%;'>
									<td class="littletablerowth"><?php echo $form->concepto->label;  ?></td>
									<td class="littletablerow"  ><?php echo $form->concepto->output; ?></td>
								</tr>
								<tr style="visibility: collapse;" >
									<td class="littletablerowth" ><?php echo $form->tasa->label;?></td>
									<td class="littletablerow"  ><?php echo $form->tasa->output;?></td>
								</tr>   
								<tr>
									<td class="littletablerow"><?php echo $form->montobr->output;  ?></td>
									<td class="littletablerow"><?php echo $form->montobe->output; ?></td>
								</tr> 
								<tr  style="display: none;">
									<td class="littletablerow"><?php echo $form->montoeq->output; ?></td>
									<td class="littletablerow"> <?php echo $form->difcambio->output; ?> </td>
									<td class="littletablerow"><b style='color:red;'>Bs-</bb> <?php echo $form->difcambiobs->output; ?> </td> 
								</tr>
							</table>
						</td>
					</tr>
				</table>	
			</td>
		</tr>
	</table
<?php } ?>

<?php if ($form->tipo->insertValue == 'DE') {  ?>
	<input type="checkbox" id="miCheckbox" style="display: none;">	
	<fieldset  style='border: 1px outset #000000;background: #F2F2F2;'>
<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->envia->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->envia->output; ?></td>
		<td id='moneda' style=' font-weight: bold;color: green;'></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->recibe->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->recibe->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
	</tr>

	<tr>
		<td class="littletablerowth"><?php echo $form->numeror->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->numeror->output; ?></td>
	</tr>
	<tr id="efectivol">
		<td class="littletablerowth"><?php echo $form->monto->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->monto->output; ?></td>
		<td style='font-weight:bold;color:green;' id="usd"></td>
	</tr>
	<tr id="efectivodl"> 
		<td class="littletablerowth"><?php echo $form->montod->label;  ?></td>
		<td class="littletablerow" > <?php echo $form->montod->output; ?></td>
		<td style='font-weight:bold;color:#012061;' id="ves"></td>
	</tr>
</table>
</fieldset>
<?php }


 if ($form->tipo->insertValue == 'RS') {  ?>
 <input type="checkbox" id="miCheckbox" style="display: none;">	
<fieldset  style='border: 1px outset #000000;background: #F2F2F2;'>

<table width="100%" align="center" id="tbl-refund" style="font-size: 14px;">
	
<col>
	<col class="colbg1">
	<col class="colbg1">
	<col class="colbg1">
	<col class="colbg2">
	<thead>
		<th align="center" class="littletableheaderdet" width="3%" ><b>Tipo</b></th>
		<th align="center" class="littletableheaderdet" width="12%" ><b>Numero</b></th>
		<th align="center" class="littletableheaderdet"width="12%"><b>Fecha</b></th>
		<th align="center" class="littletableheaderdet"width="50%"><b>Nombre Cliente</b></th>
		<th align="center" class="littletableheaderdet" width="13%" style="background-color:#007070;color:FFFFFF;"><b>Reintegro</b></th>
		<th align="right"  class="littletableheaderdet" width="13%" style="background-color:#007070;color:FFFFFF;"><b>Confirmacion</b></th>
		<th align="right"  class="littletableheaderdet" width="13%" style="background-color:#007070;color:FFFFFF;"><b>Abonar</b></th>
	</thead>
	<tbody>
<?php 

$mSQL = "SELECT COUNT(*) AS cana FROM sfpa WHERE tipo='RD' AND monto<0";
$cana = intval($this->datasis->dameval($mSQL));

$con = "SELECT tipo_doc,numero,fecha, ABS(monto) AS monto, nombre AS cliente , a.id, nconfirmacion
FROM sfpa AS a
JOIN scli AS b ON a.cod_cli= b.cliente
WHERE a.tipo='RD' AND a.monto< 0 AND a.estado='P' AND a.numero_bcaj is null ";
	$resultado = $this->db->query($con);
	$i= 0;


	foreach($resultado->result() as $roow){
		$i++;
		$tipon= $roow->tipo_doc;
		$numeron= $roow->numero;
		$fechan= $roow->fecha;
		$monton= $roow->monto;
		$nconfirmacion= $roow->nconfirmacion;
		$cliente= utf8_decode($roow->cliente);
		$identificador= $roow->id;
	?>
	
		<tr>
			<td class="littletablerow"                style="font-weight:bold;color:#35526A;background-color:#D9EAF4;border-width: 1px;border-style: none;" align="center" ><?php echo $roow->tipo_doc; ?></td>
			<td class="littletablerow"                style="font-weight:bold;color:#35526A;background-color:#D9EAF4;border-width: 1px;border-style: none;" align="center" ><?php echo $roow->numero; ?></td>
			<td class="littletablerow" align="center" style="font-weight:bold;color:#35526A;background-color:#D9EAF4;border-width: 1px;border-style: none;" ><?php echo $roow->fecha; ?></td>
			<td class="littletablerow" align="left"   style="font-weight:bold;color:#000000;background-color:#A8E0C1;border-width: 1px;border-style: none;" ><?php echo $cliente;?></td>
			<td class="littletablerow" align="center" style="font-weight:bold;color:#35526A;background-color:#D9EAF4;border-width: 1px;border-style: none;"  class="montos"><?php echo $roow->monto; ?></td>
			<td class="littletablerow" align="center" style="font-weight:bold;color:#000000;background-color:#A8E0C1;border-width: 1px;border-style: none;"  class="montos"><?php echo $nconfirmacion; ?></td>
			<td class="littletablerow" align="right"  style="font-weight:bold;color:#000000;background-color:#A8E0C1;border-width: 1px;border-style: none;" > <input class="mi_checkbox" type="checkbox" onclick="sumar();" data-numero="<?php echo $numeron?>" data-fecha="<?php echo $fechan?>" data-monto="<?php echo $monton?>" name="vehicle"></td>
		</tr>
		
		<?php  	
			}  ?>
			
	</tbody>
	<tfoot>
		<tr>
			<td colspan="5" align="left"  style='font-weight:bold;background-color:#D9EAF4;border-width: 1px;border-style: none;'>Total</td>
			<td colspan="2" align="right" style='font-weight:bold;background-color:#D9EAF4;border-width: 1px;border-style: none;' id="mtotal"></td>
		</tr>

		<tr>
			<td colspan="5" align="left" style='font-weight:bold;background-color:#D9EAF4;border-width: 1px;border-style: none;'><?php echo $form->comision->label ?></td>
			<td  class="littletablerow" colspan="2" align="right" style='font-weight:bold;background-color:#D9EAF4;border-width: 1px;border-style: none;font-size:12px;'> <?php echo $form->comision->output ?></td>
	
		</tr>
		<tr >
			<td colspan="5" align="left" style='background:#A3D9BB;font-size: 1.2em;font-weight: bold;'>Total Reintegros</td>
			<td colspan="2" align="right" style='background:#A3D9BB;font-size: 1.2em;font-weight: bold;' id="totalm"></td>
		</tr>	
	<!-- HASTA AQUI  -->	

	</tfoot>
	</table>
	
</fieldset>


<fieldset  style='border: 1px outset #000000; background: #132341;'>
<table width='100%' cellspacing='0' cellpadding='0'>
	<tr>
	<td style='font-size:8pt;text-align:center;font-weight:bold;'><font color = '#FFFFFF'>FORMA DE PAGO</font></td>
	</tr>
</table>
 </fieldset>

<fieldset  style='border: 1px outset #000000;background: #F2F2F2;'>
<table width='100%'>
	<tr>  
		<td class="littletablerowth"><?php echo $form->envia->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->envia->output; ?></td>
		<td class="littletablerowth"><?php echo $form->tipoe->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tipoe->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->numeroe->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->numeroe->output; ?></td>
		<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
	</tr>
	<tr>  
		<td class="littletablerowth"><?php echo $form->recibe->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->recibe->output; ?></td>
		<td class="littletablerowth"><?php echo $form->tipor->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->tipor->output; ?></td>
	</tr>	
	<tr>
		<td class="littletablerowth" ><?php echo $form->benefi->label;  ?></td>
		<td class="littletablerow"   ><?php echo $form->benefi->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->concepto->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->concepto->output; ?></td>
	</tr>
	<tr> 
		<td class="littletablerowth"><?php echo $form->total->label ?></td>
		<td class="littletablerow"> <?php echo $form->total->output ?></td>
	</tr>
</table>
	
</fieldset>
<!-- TABLA REGISTRO TPAGO-->
<table style="margin: 0 auto;">
	<tr>
		<td style='font-size:12pt;text-align:center;font-weight:bold;text-align:center;'>Registro Reintegros Sobrantes</td>
	</tr>
	<tr>
		<td style="text-align: center;"><input type="button" value="REINTEGRAR" onclick="reintegro();" style=" background-color: #A8E0C1;
  		border: 0;
  		cursor: pointer;
  		border-radius: 5px;
  		font-weight:bold;
  		box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  		color: #000000;
  		font-size: 14px;
  		padding: 10px 25px;"></td>
	</tr>
	</table>
<?php }

if ($form->tipo->insertValue == 'TR') {  ?>
<input type="checkbox" id="miCheckbox" style="display: none;">	

<table width='100%'>
	<caption style='font-size:12pt;text-align:center;font-weight:bold;color:white;background:#2E4B77;'>CONSIGNACION TARJETAS</td>
	<tr>
		<td class="littletablerowth"><?php echo $form->envia->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->envia->output; ?></td>
		<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->recibe->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->recibe->output; ?></td>
		<td class="littletablerowth"><?php echo $form->tipoo->label;  ?></td>
		<td class="littletablerow"    align='left' style='font-size:14px;color: #008A02;'><b id='tipoo_val'><?php echo $form->tipoo->value; ?></b><?php echo $form->tipoo->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->comprob->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->comprob->output; ?></td>
		<td class="littletablerowth"><?php echo $form->formaca->label;  ?></td>
		<td class="littletablerow"    align='left' style='font-size:14px;color: #008A02;'><b id='formaca_val'><?php echo $form->formaca->value; ?></b><?php echo $form->formaca->output; ?></td>
	</tr>
</table>


<table width='100%' border='0'>
	<caption style='font-size:12pt;text-align:center;font-weight:bold;color:white;background:#2E4B77;'>MONTOS DE TARJETAS</td>
	<tr>
		<th style='font-size:14px;'><b>Tarjeta</b>   </th>
		<th style='font-size:14px;'><b>Monto</b>     </th>
		<th style='font-size:14px;'><b>Comisi&oacute;n</b></th>
		<th style='font-size:14px;'><b>I.S.L.R.</b></th>
		<th style='font-size:14px;'><b>Neto</b></th>
	</tr>
	<tr>
		<td class="littletablerowth"><b>D&eacute;bito</b></td>
		<td class="littletablerow"  style='font-size:12px;'> <?php echo $form->monto2->output; ?></td>
		<td class="littletablerow"  style='font-size:12px;'><?php echo $form->tdcomi->output; ?></td>
		<td class="littletablerow"  style='font-size:12px;'><?php echo $form->islr2->output; ?></td>
		<td class="littletablerow"  style='font-size:12px;'><?php echo $form->neto2->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><b>Cr&eacute;dito</b></td>
		<td class="littletablerow"  style='font-size:12px;'><?php echo $form->monto->output; ?></td>
		<td class="littletablerow"  style='font-size:12px;'><?php echo $form->tccomi->output; ?></td>
		<td class="littletablerow"  style='font-size:12px;'><?php echo $form->islr->output; ?></td>
		<td class="littletablerow"  style='font-size:12px;'><?php echo $form->neto->output; ?></td>
	</tr>
	<tr style='background:#F2F2F2;'>
		<td class="littletablerowth"  style='font-size:14px;width:20px;'><b>Totales</b></td>
		<td class="littletablerow"    align='right' style='font-size:14px;width:20px;'><b id='totamonto_val'><?php echo nformat($form->totamonto->value); ?></b><?php echo $form->totamonto->output; ?></td>
		<td class="littletablerow"    align='right' style='font-size:14px;width:20px;'><b id='totacomi_val'><?php echo nformat($form->totacomi->value); ?></b><?php echo $form->totacomi->output; ?></td>
		<td class="littletablerow"    align='right' style='font-size:14px;width:20px;'><b id='totaislr_val'><?php echo nformat($form->totaislr->value); ?></b><?php echo $form->totaislr->output; ?></td>
		<td class="littletablerow"    align='right' style='font-size:14px;width:20px;'><b id='totaneto_val'><?php echo nformat($form->totaneto->value); ?></b><?php echo $form->totaneto->output; ?></td>
	</tr>

</table>

<!--fieldset  style='border: 1px outset #000000; background: #FF6500;'>
<table width='100%' cellspacing='0' cellpadding='0'>
	<tr>
		<td style='font-size:8pt;text-align:center;font-weight:bold;'><font color = '#FFFFFF'>TOTALES</font></td>
	</tr>
</table>
</fieldset>

<fieldset  style='border: 1px outset #000000; background: #E2D9A0;'>
<table width='100%' border = '0' cellspacing='0' cellpadding='0'>
	<tr>
		<td class="littletablerow"    align='center' style='font-size:14px;width:20px;'><b id='totamonto_val'><?php echo nformat($form->totamonto->value); ?></b><?php echo $form->totamonto->output; ?></td>
		<td class="littletablerow"    align='center' style='font-size:14px;width:20px;'><b id='totacomi_val'><?php echo nformat($form->totacomi->value); ?></b><?php echo $form->totacomi->output; ?></td>
		<td class="littletablerow"    align='center' style='font-size:14px;width:20px;'><b id='totaislr_val'><?php echo nformat($form->totaislr->value); ?></b><?php echo $form->totaislr->output; ?></td>
		<td class="littletablerow"    align='center' style='font-size:14px;width:20px;'><b id='totaneto_val'><?php echo nformat($form->totaneto->value); ?></b><?php echo $form->totaneto->output; ?></td>
	</tr>
</table>
</fieldset-->

<?php }

 if ($form->tipo->insertValue == 'RR') {  ?>
   <input type="checkbox" id="miCheckbox" style="display: none;">	
<fieldset  style='border: 1px outset #000000;background: #F2F2F2;'>
<table width='100%' cellpadding = '0.5' cellspacing = '0.5'>

	<tr>
		<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
		<td id='moneda' style=' font-weight: bold;color: green;'></td>

	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->envia->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->envia->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->recibe->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->recibe->output; ?></td>
	</tr>
	<tr>
		<td class="littletablerowth"><?php echo $form->numeror->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->numeror->output; ?></td>
	</tr>
		<tr id="efectivol">
		<td class="littletablerowth" ><?php echo $form->efectivo->label;  ?></td>
		<td class="littletablerow"   ><?php echo $form->efectivo->output; ?></td>
	</tr>
	<tr id="chequesl">
		<td class="littletablerowth"  ><?php echo $form->cheques->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->cheques->output; ?></td>
	</tr>

	<tr id="efectivodl">
		<td class="littletablerowth"><?php echo $form->efectivod->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->efectivod->output; ?></td>
	</tr>
	<tr id="chequesdl">
		<td class="littletablerowth"><?php echo $form->chequesd->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->chequesd->output; ?></td>
	</tr> 
	<tr>
		<td class="littletablerowth" align='left' style='font-size:14px;'><font color = '#000000'><b>Total:</b></font></td>
		<td class="littletablerow" align='left' style='font-size:14px;'><b id='total_val'>0.00</b></td>

			
		<td class="littletablerowth" align='rigth' style='font-size:14px;'><font color = '#000000'><b>USD:</b></font></td>
		<td class="littletablerow"   align='rigth' style='font-size:14px;color: green;'> <b id='total_vald'>0.00</b></td> 
	</tr>
	
</table>
</fieldset>
<?php }

if ($form->tipo->insertValue == 'TF') {  ?>

	<table>
		<tr>
			<td style='color:#FFFFFF;font-weight:bold;font-size:14pt;text-align:center;background-color:#2E4B77;width:100%;'>Cuenta a Debitar<td>
		</tr>
	</table>
	<table>
		<tr>
			<td class="littletablerowth">Modalidad</td>
			<td class="littletablerowth"  >Retiro: </td>
			<td class="littletablerow"><input type="checkbox" id="miCheckbox"></td>
		</tr>
	</table>
	<table class="" style="display: flex;justify-content: center;align-items: center;">
			<tr class="">
				<td class="littletablerowth"><?php echo $form->envia->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->envia->output; ?></td>
			</tr>
			<tr>
				<td class="littletablerowth"><?php echo $form->tipoe->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->tipoe->output; ?></td>
			</tr>
			<tr class="" id="numeroetd">
				<td class="littletablerowth"><?php echo $form->numeroe->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->numeroe->output; ?></td>
			</tr>
			<tr class="" id="mbenefi1">
				<td class="littletablerowth"><?php echo $form->benefi->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->benefi->output;  ?></td>
			</tr>
	</table>
	<br>
	<table>
		<tr>
			<td style='color:#FFFFFF;font-weight:bold;font-size:14pt;text-align:center;background-color:#2E4B77;width:100%;'>Datos de la Transferencia<td>
		</tr>
	</table>
	<table class="" style="display: flex;justify-content: center;align-items: center;">
		<tr>
			<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->fecha->output; ?></div</td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->recibe->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->recibe->output;  ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->tipor->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->tipor->output;  ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->monto->label; ?></td>
			<td class="littletablerow"  ><?php echo $form->monto->output;?></td>
		</tr>
		<tr id="numerortd">
			<td class="littletablerowth"><?php echo $form->numeror->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->numeror->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->concepto->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->concepto->output;  ?></td>
			<td class="littletablerow"  ><?php echo $form->moneda->output;  ?></td> 
	</table>
<?php }?>

<!-- CAMBIOS DEL DIALOG DESDE AQUI -->
<div id="dialog">
<fieldset  style='border: 1px outset #000000; background: #132341;'>
<table width='80%' cellspacing='0' cellpadding='0'>
	<tr>
		<td style='font-size:8pt;text-align:center;font-weight:bold;'><font color = '#FFFFFF'>REGISTRO REINTEGROS A CLIENTES</font></td>
	</tr>
</table>
</fieldset>

<div>
	<label style="font-size: 14px;" class="littletablerowth"  for="busqueda">Factura:</label>
	<input type="text" name="busqueda" id="factura"style="font-size:12px;"></input>
</div>

<table width='80%' style="margin: 0 auto;border: #007070 2px solid;height: 220px;" >
	<tr>
		<td  class="littletablerow"style="width:35px;font-weight:bold;color:#35526A;background-color:#D9EAF4;border-width: 1px;border-style: none;align:left; font-size:14px;font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;"><label for="">Fecha Factura</label></td>
		<td class="littletablerow" align="right"style=" width:30px;font-weight:bold;color:#000000;background-color:#A8E0C1;border-width: 1px;border-style: none;font-size:13px;font-size:12px;" ><span id="fechafa_val"></span></td>
	</tr>
	<tr>
		<td  class="littletablerow"style="font-weight:bold;color:#35526A;background-color:#D9EAF4;border-width: 1px;border-style: none;font-size:13px;font-size:14px;font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;" align="left"  ><label for="">Cliente</label></td>
		<td class="littletablerow" align="right"style="font-weight:bold;color:#000000;background-color:#A8E0C1;border-width: 1px;border-style: none;font-size:13px;font-size:12px;" ><span id="clienteT_val"></span></td>
	</tr>
	<tr>
		<td class="littletablerow"style="font-weight:bold;color:#35526A;background-color:#D9EAF4;border-width: 1px;border-style: none;font-size:13px;font-size:14px;font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;;" align="left" ><label for="">Monto Reintegro</label></td>
		<td class="littletablerow" align="right"style="font-weight:bold;color:#000000;background-color:#A8E0C1;border-width: 1px;border-style: none;font-size:12px;"  ><span id="monto_val"></span></td>
	</tr>
	<tr>
		<td class="littletablerow" style="font-weight:bold;color:#35526A;background-color:#D9EAF4;border-width: 1px;border-style: none;font-size:13px;font-size:14px;font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;" align="left"  ><label for="">Fecha Pago</label></td>
		<td class="littletablerow" align="right"style="font-weight:bold;color:#000000;background-color:#A8E0C1;border-width: 1px;border-style: none;font-size:12px;" ><input type='date' value="<?php echo date('Y-m-d')?>" id="date"></input> </td>
	</tr>
	<tr>
		<td class="littletablerow"style="font-weight:bold;color:#35526A;background-color:#D9EAF4;border-width: 1px;border-style: none;font-size:13px;font-size:14px;font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;" align="left"  ><label for="">No Confirmacion</label></td>
		<td class="littletablerow" align="right"style="font-weight:bold;color:#000000;background-color:#A8E0C1;border-width: 1px;border-style: none;font-size:12px;" ><input   type='text' id='confi' style="width:108px;"></td>
	</tr> 
</table> 
<input type="text" id="id" hidden>
<div style="margin-top: 10%; margin-left:67%">
	<button class="ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" aria-disabled="false" onclick="agregar();">
		<span class="ui-button-text">Guardar</span>
	</button>
	<button class="ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" aria-disabled="false">
		<span class="ui-button-text" onclick="cerrar();">Cancelar</span>
	</button>
</div>

<table id='tabladata'></table>

</div>
<!-- HASTA AQUI -->

