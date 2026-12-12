//function roundNumber(num, dec) {
//	var result = Math.round(num*Math.pow(10,dec))/Math.pow(10,dec);
//	return result;
//}

//**********************************************************************
// dec: 0=decimal, 1 = unidades, 2 =decenas, 3=centenas
//
function roundSup(num,dec){
	var base = Math.pow(10,dec-1);
	var nnum = Math.trunc(num/base)*base;
	var mmod = roundNumber(num % base,2);

	if(mmod>7*mmod){
		nnum = nnum+mmod;
	}else if(mmod>3*mmod){
		nnum = nnum+(mmod/2);
	}
	return nnum;
}

//**********************************************************************
//Aviso al intentar cambiar la tasa
//
function cambiotasa(tasa){
	//alert('La tasa no puede ser modificada por este modulo, la misma debe ser cambiada por el modulo de monedas');
	$('#tasad').val(tasa);
}

//**********************************************************************
//Click en moneda
//
function mone(tasa){
	var tasa   = Number(tasa);
	var moneda = $('#moneda').val();
	//alert('mone');
	
	//Valida que exista tasa en caso de moneda ser dolar
	if(moneda=='USD'){
		if(tasa==0){
			alert('Si desea trabajar con moneda Dolar debe introducir una tasa en el modulo de monedas previamente');
			$("#moneda").val('VES');
			$("#tasad").val(0);
			//Bloqueados
			$("#ultimod").attr("readonly", "readonly");
			$("#pondd").attr("readonly", "readonly");
			$("#standardd").attr("readonly", "readonly");
			$("#cotizaciond").attr("readonly", "readonly");
			$("#based1").attr("readonly", "readonly");
			$("#preciod1").attr("readonly", "readonly");
			$("#based2").attr("readonly", "readonly");
			$("#preciod2").attr("readonly", "readonly");
			$("#based3").attr("readonly", "readonly");
			$("#preciod3").attr("readonly", "readonly");
			$("#based4").attr("readonly", "readonly");
			$("#preciod4").attr("readonly", "readonly");
			//Abiertos
			$("#ultimo").removeAttr("readonly");
			$("#pond").removeAttr("readonly");
			$("#standard").removeAttr("readonly");
			$("#cotizacion").removeAttr("readonly");
			$("#base1").removeAttr("readonly");
			$("#precio1").removeAttr("readonly");
			$("#base2").removeAttr("readonly");
			$("#precio2").removeAttr("readonly");
			$("#base3").removeAttr("readonly");
			$("#precio3").removeAttr("readonly");
			$("#base4").removeAttr("readonly");
			$("#precio4").removeAttr("readonly");
		}else{
			$("#tasad").val(tasa);
			//Bloqueados
			$("#ultimo").attr("readonly", "readonly");
			$("#pond").attr("readonly", "readonly");
			$("#standard").attr("readonly", "readonly");
			$("#cotizacion").attr("readonly", "readonly");
			$("#base1").attr("readonly", "readonly");
			$("#precio1").attr("readonly", "readonly");
			$("#base2").attr("readonly", "readonly");
			$("#precio2").attr("readonly", "readonly");
			$("#base3").attr("readonly", "readonly");
			$("#precio3").attr("readonly", "readonly");
			$("#base4").attr("readonly", "readonly");
			$("#precio4").attr("readonly", "readonly");
			//Abiertos
			$("#ultimod").removeAttr("readonly");
			$("#pondd").removeAttr("readonly");
			$("#standardd").removeAttr("readonly");
			$("#cotizaciond").removeAttr("readonly");
			$("#based1").removeAttr("readonly");
			$("#preciod1").removeAttr("readonly");
			$("#based2").removeAttr("readonly");
			$("#preciod2").removeAttr("readonly");
			$("#based3").removeAttr("readonly");
			$("#preciod3").removeAttr("readonly");
			$("#based4").removeAttr("readonly");
			$("#preciod4").removeAttr("readonly");
		}
	}
	if(moneda=='VES'){
		$("#tasad").val(tasa);
		//Bloqueados
		$("#ultimod").attr("readonly", "readonly");
		$("#pondd").attr("readonly", "readonly");
		$("#standardd").attr("readonly", "readonly");
		$("#cotizaciond").attr("readonly", "readonly");
		$("#based1").attr("readonly", "readonly");
		$("#preciod1").attr("readonly", "readonly");
		$("#based2").attr("readonly", "readonly");
		$("#preciod2").attr("readonly", "readonly");
		$("#based3").attr("readonly", "readonly");
		$("#preciod3").attr("readonly", "readonly");
		$("#based4").attr("readonly", "readonly");
		$("#preciod4").attr("readonly", "readonly");
		//Abiertos
		$("#ultimo").removeAttr("readonly");
		$("#pond").removeAttr("readonly");
		$("#standard").removeAttr("readonly");
		$("#cotizacion").removeAttr("readonly");
		$("#base1").removeAttr("readonly");
		$("#precio1").removeAttr("readonly");
		$("#base2").removeAttr("readonly");
		$("#precio2").removeAttr("readonly");
		$("#base3").removeAttr("readonly");
		$("#precio3").removeAttr("readonly");
		$("#base4").removeAttr("readonly");
		$("#precio4").removeAttr("readonly");
	}
	colores();
}

//**********************************************************************
//Colores
//
function colores(){
	var moneda  = $('#moneda').val();
	var formcal = $('#formcal').val();
	var ultimo  = Number($("#ultimo").val());
	var pond    = Number($("#pond").val());
	var ultimod = Number($("#ultimod").val());
	var pondd   = Number($("#pondd").val());
	//alert('colores');

	//Si la moneda es Bolivar
	if(moneda=='VES'){
		//Si la base de calculo es standard
		if(formcal=='S'){
			$('#ultimo').css('background-color','#FFFFFF');
			$('#pond').css('background-color','#FFFFFF');
			$('#standard').css('background-color','#F4F449');
			$('#standard').focus();
			$('#standard').select();
			$('#cotizacion').css('background-color','#FFFFFF');
		}
		
		//Si la base de calculo es ultimo
		if(formcal=='U'){
			$('#ultimo').css('background-color','#F4F449');
			$('#ultimo').focus();
			$('#ultimo').select();
			$('#pond').css('background-color','#FFFFFF');
			$('#standard').css('background-color','#FFFFFF');
			$('#cotizacion').css('background-color','#FFFFFF');
		}
		
		//Si la base de calculo es promedio
		if(formcal=='P'){
			$('#ultimo').css('background-color','#FFFFFF');
			$('#pond').css('background-color','#F4F449');
			$('#pond').focus();
			$('#pond').select();
			$('#standard').css('background-color','#FFFFFF');
			$('#cotizacion').css('background-color','#FFFFFF');
		}
		//Si la base de calculo es mayor
		if(formcal=='M'){
			if(ultimo > pond){
				$('#ultimo').css('background-color','#F4F449');
				$('#ultimo').focus();
				$('#ultimo').select();
				$('#pond').css('background-color','#FFFFFF');
				$('#standard').css('background-color','#FFFFFF');
				$('#cotizacion').css('background-color','#FFFFFF');
			}
			if(ultimo < pond){
				$('#ultimo').css('background-color','#FFFFFF');
				$('#pond').css('background-color','#F4F449');
				$('#pond').focus();
				$('#pond').select();
				$('#standard').css('background-color','#FFFFFF');
				$('#cotizacion').css('background-color','#FFFFFF');
			}
		}
		
		//Si la base de calculo es cotizacion
		if(formcal=='C'){
			$('#ultimo').css('background-color','#FFFFFF');
			$('#pond').css('background-color','#FFFFFF');
			$('#standard').css('background-color','#FFFFFF');
			$('#cotizacion').css('background-color','#F4F449');
			$('#cotizacion').focus();
			$('#cotizacion').select();
		}
		
		$('#base1').css('background-color','#F4F449');
		$('#base2').css('background-color','#F4F449');
		$('#base3').css('background-color','#F4F449');
		$('#base4').css('background-color','#F4F449');
		$('#precio1').css('background-color','#F4F449');
		$('#precio2').css('background-color','#F4F449');
		$('#precio3').css('background-color','#F4F449');
		$('#precio4').css('background-color','#F4F449');
		
		$('#based1').css('background-color','#FFFFFF');
		$('#based2').css('background-color','#FFFFFF');
		$('#based3').css('background-color','#FFFFFF');
		$('#based4').css('background-color','#FFFFFF');
		$('#preciod1').css('background-color','#FFFFFF');
		$('#preciod2').css('background-color','#FFFFFF');
		$('#preciod3').css('background-color','#FFFFFF');
		$('#preciod4').css('background-color','#FFFFFF');
		
		
		$('#ultimod').css('background-color','#FFFFFF');
		$('#pondd').css('background-color','#FFFFFF');
		$('#standardd').css('background-color','#FFFFFF');
		$('#cotizaciond').css('background-color','#FFFFFF');
	}
	
	//Si la moneda es Dolar
	if(moneda=='USD'){
		//Si la base de calculo es standard
		if(formcal=='S'){
			$('#ultimod').css('background-color','#FFFFFF');
			$('#pondd').css('background-color','#FFFFFF');
			$('#standardd').css('background-color','#F4F449');
			$('#standardd').focus();
			$('#standardd').select();
			$('#cotizaciond').css('background-color','#FFFFFF');
		}
		
		//Si la base de calculo es ultimo
		if(formcal=='U'){
			$('#ultimod').css('background-color','#F4F449');
			$('#ultimod').focus();
			$('#ultimod').select();
			$('#pondd').css('background-color','#FFFFFF');
			$('#standardd').css('background-color','#FFFFFF');
			$('#cotizaciond').css('background-color','#FFFFFF');
		}
		
		//Si la base de calculo es promedio
		if(formcal=='P'){
			$('#ultimod').css('background-color','#FFFFFF');
			$('#pondd').css('background-color','#F4F449');
			$('#pondd').focus();
			$('#pondd').select();
			$('#standardd').css('background-color','#FFFFFF');
			$('#cotizaciond').css('background-color','#FFFFFF');
		}
		
		//Si la base de calculo es mayor
		if(formcal=='M'){
			if(ultimod > pondd){
				$('#ultimod').css('background-color','#F4F449');
				$('#ultimod').focus();
				$('#ultimod').select();
				$('#pondd').css('background-color','#FFFFFF');
				$('#standardd').css('background-color','#FFFFFF');
				$('#cotizaciond').css('background-color','#FFFFFF');
			}
			if(ultimod < pondd){
				$('#ultimod').css('background-color','#FFFFFF');
				$('#pondd').css('background-color','#F4F449');
				$('#pondd').focus();
				$('#pondd').select();
				$('#standardd').css('background-color','#FFFFFF');
				$('#cotizaciond').css('background-color','#FFFFFF');
			}
		}
		
		//Si la base de calculo es cotizacion
		if(formcal=='C'){
			$('#ultimod').css('background-color','#FFFFFF');
			$('#pondd').css('background-color','#FFFFFF');
			$('#standardd').css('background-color','#FFFFFF');
			$('#cotizaciond').css('background-color','#F4F449');
			$('#cotizaciond').focus();
			$('#cotizaciond').select();
		}
		
		$('#base1').css('background-color','#FFFFFF');
		$('#base2').css('background-color','#FFFFFF');
		$('#base3').css('background-color','#FFFFFF');
		$('#base4').css('background-color','#FFFFFF');
		$('#precio1').css('background-color','#FFFFFF');
		$('#precio2').css('background-color','#FFFFFF');
		$('#precio3').css('background-color','#FFFFFF');
		$('#precio4').css('background-color','#FFFFFF');
		
		$('#based1').css('background-color','#F4F449');
		$('#based2').css('background-color','#F4F449');
		$('#based3').css('background-color','#F4F449');
		$('#based4').css('background-color','#F4F449');
		$('#preciod1').css('background-color','#F4F449');
		$('#preciod2').css('background-color','#F4F449');
		$('#preciod3').css('background-color','#F4F449');
		$('#preciod4').css('background-color','#F4F449');
		
		$('#ultimo').css('background-color','#FFFFFF');
		$('#pond').css('background-color','#FFFFFF');
		$('#standard').css('background-color','#FFFFFF');
		$('#cotizacion').css('background-color','#FFFFFF');
	}
}

function cost(pertenece){
	var moneda = $('#moneda').val();
	var ccosto = 0;
	if(moneda=='VES'){
		if(pertenece=='M'){
			var fcalc =$("#fcalc").val();
			var costo=parseFloat($("#costo").val());
		}else{
			var fcalc =$("#formcal").val();
			var costo=parseFloat($("#pond").val());
		}
	
		var ultimo=parseFloat($("#ultimo").val());
		
		if(fcalc=="P"){
			ccosto=costo;
		}else if(fcalc=="U"){
			ccosto=ultimo;
		}else if(fcalc=="S"){
			ccosto=parseFloat($("#standard").val());
		}else if(fcalc=="C"){
			ccosto=parseFloat($("#cotizacion").val());
		}else{
			if (ultimo>costo)
				ccosto=ultimo;
			else
				ccosto=costo;
		}
	}
	if(moneda=='USD'){
		if(pertenece=='M'){
			var fcalc =$("#fcalc").val();
			var costo=parseFloat($("#costo").val());
		}else{
			var fcalc =$("#formcal").val();
			var costo=parseFloat($("#pondd").val());
		}
	
		var ultimo=parseFloat($("#ultimod").val());
		
		if(fcalc=="P"){
			ccosto = costo;
		}else if(fcalc=="U"){
			ccosto=ultimo;
		}else if(fcalc=="S"){
			ccosto=parseFloat($("#standardd").val());
		}else if(fcalc=="C"){
			ccosto=parseFloat($("#cotizaciond").val());
		}else{
			if (ultimo>costo)
				ccosto=ultimo;
			else
				ccosto=costo;
		}
	}
	return ccosto;
}

//Calcula los precios respetando el margen
function calculos(pertenece){
	if (pertenece=='M') v=6; else v=5;

	var iva         = parseFloat($("#iva").val());
	var costo       = cost(pertenece);
	var pond        = parseFloat($("#pond").val());
	var pondd       = parseFloat($("#pondd").val());
	var ultimo      = parseFloat($("#ultimo").val());
	var ultimod     = parseFloat($("#ultimod").val());
	var standard    = parseFloat($("#standard").val());
	var standardd   = parseFloat($("#standardd").val());
	var cotizacion  = parseFloat($("#cotizacion").val());
	var cotizaciond = parseFloat($("#cotizaciond").val());
	var tasa	    = parseFloat($("#tasad").val());
	var moneda  	= $('#moneda').val();
	var npreciod = 0;
	var nbased   = 0;
	var nbase    = 0;
	var nprecio  = 0;
	var desdolar = parseFloat($("#desdolar").val());
	var tasades  = tasa;

	tasades = roundNumber(tasa*(100-desdolar)/100,2);

console.log('Tasades='+tasades+' Desdolar='+desdolar);

	if (isNaN(pond)){
		pond  = 0;
		$("#pond").val(pond);
	}

	if (isNaN(pondd)){
		pondd = 0;
		$("#pondd").val(pondd);
	}

	if (isNaN(standard)) {
		standard = 0; 
		$("#standard").val(standard);
	}

	if (isNaN(standardd) ){
		standardd = 0;
		$("#standardd").val(standardd);
	}

	var nultimod	 = ultimod;
	var npondd		 = pondd;
	var nstandardd	 = standardd;
	var ncotizaciond = cotizaciond;
	
	var nultimo		 = ultimo;
	var npond		 = pond;
	var nstandard	 = standard;
	var ncotizacion  = cotizacion;
	
	if(moneda=='VES'){
		for(i=1;i<v;i++){
			margen=parseFloat($("#margen"+i).val());
			if (isNaN(margen) ){
				margen = 30;
				$("#margen"+i).val(margen);
			}
			if(margen>=100){ margen=99.99; }
			if(margen=='' || margen==null){
				nbase=nprecio=0;
			}else{
				if(modocal == 'S'){
					nmargen  = roundNumber(margen,2);
					nbase    = roundNumber(costo*100/(100-margen),2);
					nprecio  = roundNumber(nbase*((iva+100)/100),2);
					if(tasades>0){
						nbased       = roundNumber(nbase/toficial,2);
						npreciod     = roundNumber(nprecio/toficial,2);
						nultimod     = roundNumber(ultimo/tasades,2);
						npondd       = roundNumber(pond/tasades,2);
						nstandardd   = roundNumber(standard/tasades,2);
						ncotizaciond = roundNumber(cotizacion/tasades,2);
					}else{
						nbased   = 0;
						npreciod = 0;
					}
				} else {
					nmargen  = roundNumber(margen,2);
					nbase    = roundNumber(costo*100/(100-margen),2);
					nprecio  = roundNumber(nbase*((iva+100)/100),2);
					if(tasades>0){
						nbased       = roundNumber(nbase/tasades,2);
						npreciod     = roundNumber(nprecio/tasades,2);
						nultimod     = roundNumber(ultimo/tasades,2);
						npondd       = roundNumber(pond/tasades,2);
						nstandardd   = roundNumber(standard/tasades,2);
						ncotizaciond = roundNumber(cotizacion/tasades,2);
					}else{
						nbased   = 0;
						npreciod = 0;
					}
				}
			}
			$("#base"+i).val(nbase);
			$("#precio"+i).val(nprecio);
			
			$("#based"+i).val(nbased);
			$("#preciod"+i).val(npreciod);
			
			
			$("#ultimod").val(nultimod);
			$("#pondd").val(npondd);
			$("#standardd").val(nstandardd);
			$("#cotizaciond").val(ncotizaciond);
		}
	}
	if(moneda=='USD'){
		for(i=1;i<v;i++){
			margen=parseFloat($("#margen"+i).val());
			if (isNaN(margen) ){
				margen = 30;
				$("#margen"+i).val(margen);
			}
			if(margen>=100){ margen=99.99; }
			if(margen=='' || margen==null){
				nbased=npreciod=0;
			}else{
				if(modocal == 'S'){
					nmargen  = roundNumber(margen,2);
					nbase    = roundNumber(costo*tasades*100/(100-margen),2);
					nprecio  = roundNumber(nbase*((iva+100)/100),2);
					if(tasades>0){
						nbased      = roundNumber(nbase/toficial,2);
						npreciod    = roundNumber(nprecio/toficial,2);
	
						nultimo     = roundNumber(ultimod*tasades,2);
						npond       = roundNumber(pondd*tasades,2);
						nstandard   = roundNumber(standardd*tasades,2);
						ncotizacion = roundNumber(cotizaciond*tasades,2);
					}else{
						nbase   = 0;
						nprecio = 0;
					}
				} else {
					nmargen  = roundNumber(margen,2);
					nbased   = roundNumber(costo*100/(100-margen),2);
					npreciod = roundNumber(nbased*((iva+100)/100),2);
					if(tasades>0){
						nbase       = roundNumber(nbased*tasades,2);
						nprecio     = roundNumber(npreciod*tasades,2);

						nultimo     = roundNumber(ultimod*tasades,2);
						npond       = roundNumber(pondd*tasades,2);
						nstandard   = roundNumber(standardd*tasades,2);
						ncotizacion = roundNumber(cotizaciond*tasades,2);
					}else{
						nbase   = 0;
						nprecio = 0;
					}
				}
			}
			$("#base"+i).val(nbase);
			$("#precio"+i).val(nprecio);
			$("#based"+i).val(nbased);
			$("#preciod"+i).val(npreciod);
			$("#ultimo").val(nultimo);
			$("#pond").val(npond);
			$("#standard").val(nstandard);
			$("#cotizacion").val(ncotizacion);
		}
	}
	redon(pertenece);

}


//Calcula el margen respetando el precio
function cambioprecio(pertenece){
	var i=0;
	var costo=cost(pertenece);
	var iva    = parseFloat($("#iva").val());
	var tasa   = parseFloat($("#tasad").val());
	var moneda = $('#moneda').val();
	var npreciod = 0;
	var nbased   = 0;
	var nprecio  = 0;
	var nbase    = 0;
	
	var desdolar = parseFloat($("#desdolar").val());
	var tasades  = tasa;
	tasades = roundNumber(tasa*(100-desdolar)/100,2);

	if(pertenece=='M') v=6; else v=5;
	
	if(moneda=='VES'){
		for(i=1;i<v;i++){
			if(modocal == 'S'){
				precio = parseFloat($("#precio"+i).val());
				base   = precio*100/(100+iva);
				if(base!=0){
					nbase   = roundNumber(base,2);
					margen  = 100-(costo*100)/nbase;
					nmargen = roundNumber(margen,2);
					
					if(toficial>0){
						nbased   = roundNumber(base/toficial,2);
						npreciod = roundNumber(precio/toficial,2);
					}else{
						nbased   = 0;
						npreciod = 0;
					}
					
				}else{
					nmargen=nbase=0;
				}
			} else {
				precio=parseFloat($("#precio"+i).val());
				base=precio*100/(100+iva);
				if(base!=0){
					nbase=roundNumber(base,2);
					margen=100-(costo*100)/nbase;
					nmargen=roundNumber(margen,2);
					
					if(tasades>0){
						nbased   = roundNumber(base/tasades,2);
						npreciod = roundNumber(precio/tasades,2);
					}else{
						nbased   = 0;
						npreciod = 0;
					}
					
				}else{
					nmargen=nbase=0;
				}
			}
			$("#base"+i).val(nbase);
			$("#margen" + i).val(nmargen);
			$("#based"+i).val(nbased);
			$("#preciod"+i).val(npreciod);
		}
	}
	if(moneda=='USD'){
		for(i=1;i<v;i++){
			if(modocal == 'S'){
				preciod = parseFloat($("#preciod"+i).val());
				based   = preciod*100/(100+iva);
				if(based!=0){
					precio = parseFloat($("#precio"+i).val());
					base   = precio*100/(100+iva);

					nbased  = roundNumber(based,2);
					margen  = 100-(costo*tasades*100)/(base);
					nmargen = roundNumber(margen,2);
					if(tasades>0){
						nbase   = roundNumber(based*toficial,2);
						nprecio = roundNumber(preciod*toficial,2);
					}else{
						nbase   = 0;
						nprecio = 0;
					}
					
				}else{
					nmargen=nbase=0;
				}
			}else{
				preciod=parseFloat($("#preciod"+i).val());
				based=preciod*100/(100+iva);
				if(based!=0){
					nbased  = roundNumber(based,2);
					margen  = 100-(costo*100)/nbased;
					nmargen = roundNumber(margen,2);
					
					if(tasades>0){
						nbase   = roundNumber(based*tasades,2);
						nprecio = roundNumber(preciod*tasades,2);
					}else{
						nbase   = 0;
						nprecio = 0;
					}
					
				}else{
					nmargen=nbase=0;
				}
			}
			$("#based"+i).val(nbased);
			$("#margen" + i).val(nmargen);
			$("#base"+i).val(nbase);
			$("#precio"+i).val(nprecio);
		}
	}

}

//Calcula el margen respetando la base
function cambiobase(pertenece){
	var i = 0;
	var costo    = cost(pertenece);
	var iva      = parseFloat($("#iva").val());
	var tasa     = parseFloat($("#tasad").val());
	var moneda   = $('#moneda').val();
	var desdolar = parseFloat($("#desdolar").val());
	var npreciod = 0;
	var nbased   = 0;
	var nprecio  = 0;
	var nbase    = 0;
	var desdolar = parseFloat($("#desdolar").val());
	var tasades  = tasa;
	tasades = roundNumber(tasa*(100-desdolar)/100,2);

	if(pertenece=='M') v=6; else v=5;

	if(moneda=='VES'){
		for(i=1;i<v;i++){
			if(modocal == 'S'){
				base=parseFloat($("#base"+i).val());
				if(base!=0){
					precio=(base*(iva+100)/100);
					nprecio=roundNumber(precio,2);
					if(toficial>0){
						nbased   = roundNumber(base/toficial,2);
						npreciod = roundNumber(precio/toficial,2);
					}else{
						nbased   = 0;
						npreciod = 0;
					}
					margen=100-(costo*100)/base;
					nmargen=roundNumber(margen,2);
					document.getElementById("margen"+i).value = nmargen;
				}else{
					nmargen=nprecio=0;
				}
			} else {
				base=parseFloat($("#base"+i).val());
				if(base!=0){
					precio=(base*(iva+100)/100);
					nprecio=roundNumber(precio,2);
					if(tasades>0){
						nbased   = roundNumber(base/tasades,2);
						npreciod = roundNumber(precio/tasades,2);
					}else{
						nbased   = 0;
						npreciod = 0;
					}
					margen=100-(costo*100)/base;
					nmargen=roundNumber(margen,2);
					document.getElementById("margen"+i).value = nmargen;
				}else{
					nmargen=nprecio=0;
				}
			}
			$("#margen" + i).val(nmargen);
			$("#precio"+i).val(nprecio);
			$("#based"+i).val(nbased);
			$("#preciod"+i).val(npreciod);
		}
	} else if(moneda=='USD'){
		for(i=1;i<v;i++){
			if(modocal == 'S'){
				based=parseFloat($("#based"+i).val());
				if(based!=0){
					preciod=(based*(iva+100)/100);
					npreciod=roundNumber(preciod,2);
					if(toficial>0){
						nbase   = roundNumber(based*toficial,2);
						nprecio = roundNumber(preciod*toficial,2);
					}else{
						nbase   = 0;
						nprecio = 0;
					}
					margen  = 100-(costo*tasades*100)/(nbase);
					nmargen=roundNumber(margen,2);
					document.getElementById("margen"+i).value = nmargen;
				}else{
					nmargen=nprecio=0;
				}
			} else {
				based=parseFloat($("#based"+i).val());
				if(based!=0){
					preciod=(based*(iva+100)/100);
					npreciod=roundNumber(preciod,2);
					
					if(tasades>0){
						nbase   = roundNumber(based*tasades,2);
						nprecio = roundNumber(preciod*tasades,2);
					}else{
						nbase   = 0;
						nprecio = 0;
					}
		
					margen=100-(costo*100)/based;
					nmargen=roundNumber(margen,2);
					document.getElementById("margen"+i).value = nmargen;
				}else{
					nmargen=nprecio=0;
				}
			}
			$("#margen" + i).val(nmargen);
			$("#precio"+i).val(nprecio);
			$("#base"+i).val(nbase);
			$("#preciod"+i).val(npreciod);
		}
	}
}

function redon(pertenece){
	var redondeo = $("#redecen").val();
	var moneda   = $("#moneda").val();
	var i=0;
	var costo = cost(pertenece);
 	var iva=parseFloat($("#iva").val());
	//alert('redon');
 	if(redondeo!="N"){
		if (moneda=='VES'){
			for(i=1;i<5;i++){
				precio=Number($("#precio"+i).val());
				if(isNaN(precio)) continue;
	
				if(redondeo=="M"){ //Solo un Decimal
					nprecio=roundNumber(precio,1);
					$("#precio"+i).val(nprecio);
	
				}else if(redondeo=="F"){ //Sin Decimales
					nprecio=Math.round(precio);
					nprecio=roundNumber(nprecio,2);
					$("#precio"+i).val(nprecio);
	
				}else if(redondeo=="D" && precio>10){ //Decenas
					nprecio=roundSup(precio,2);
					nprecio=roundNumber(nprecio,2);
					$("#precio"+i).val(nprecio);
	
				}else if(redondeo=="C" && precio>100){ //Centenas
					nprecio=roundSup(precio,3);
					$("#precio"+i).val(nprecio);
				}
			}
		} else {
			for(i=1;i<5;i++){
				precio=Number($("#preciod"+i).val());
				if(isNaN(precio)) continue;
	
				if(redondeo=="M"){ //Solo un Decimal
					nprecio=roundNumber(precio,1);
					$("#preciod"+i).val(nprecio);
	
				}else if(redondeo=="F"){ //Sin Decimales
					nprecio=Math.round(precio);
					nprecio=roundNumber(nprecio,2);
					$("#preciod"+i).val(nprecio);
	
				}else if(redondeo=="D" && precio>10){ //Decenas
					nprecio=roundSup(precio,2);
					nprecio=roundNumber(nprecio,2);
					$("#preciod"+i).val(nprecio);
	
				}else if(redondeo=="C" && precio>100){ //Centenas
					nprecio=roundSup(precio,3);
					$("#preciod"+i).val(nprecio);
				}
			}
		}
		cambioprecio(pertenece);
	}

}

function redonde(pertenece){
	var redondeo = $("#redecen").val();
	var i=0;
	var dec=parseInt(redondeo[1]);
	var costo=cost(pertenece);
	var iva=parseFloat($("#iva").val());
	//alert('redonde');
	if(redondeo!="N"){
		 if(redondeo[0]=="P"){
		 	for(i=1;i<6;i++){
		 		precio=parseFloat($("#precio"+i).val());
		 		if (precio!=0){
					nprecio=roundSup(precio, dec);
					nprecio=roundNumber(nprecio,2);
					base=nprecio*100/(100+iva);
					nbase=roundNumber(base,2);
					margen=100-(costo*100/nbase);
					nmargen=roundNumber(margen,2);
					$("#base" + i).val(nbase);
					$("#precio" + i).val(nprecio);
					$("#margen" + i).val(nmargen);
				}
			}
		}else if(redondeo[0]=="B"){
			for(i=1;i<6;i++){
				base=parseFloat($("#base"+i).val());
				if (precio!=0){
					nbase=roundSup(base, dec);
					nbase=roundNumber(nbase,2);
					precio=(nbase*(iva+100)/100);
					nprecio=roundNumber(precio,2);
					margen=100-(costo*100/nbase);
					nmargen=roundNumber(margen,2);
					$("#base" + i).val(nbase);
					$("#precio" + i).val(nprecio);
					$("#margen" + i).val(nmargen);
				}
			}
		}
	}
}

function requeridos(load){
	var ultimo  	= Number($("#ultimo").val());
	var pond    	= Number($("#pond").val());
	var standard    = parseFloat($("#standard").val());
	var cotizacion  = parseFloat($("#cotizacion").val());
	var ultimod 	= Number($("#ultimod").val());
	var pondd   	= Number($("#pondd").val());
	var standardd   = parseFloat($("#standardd").val());
	var cotizaciond = parseFloat($("#cotizaciond").val());
	var moneda  = $('#moneda').val();
	//alert('requeridos');
	switch($("#formcal").val()){
		case 'U':{
			if(moneda=='VES'){
				if(ultimo > 0){
					//bloquea_precios(false);
				}else{
					//bloquea_precios(true);
					if(!load)
					alert("Si en Forma de cálculo selecciona ULTIMO, debe de completar el valor del campo ULTIMO con un valor válido");
					$('#ultimo').focus();
					$('#ultimo').select();
				}
			} else if(moneda=='USD'){
				if(ultimod > 0){
					//bloquea_precios(false);
				}else{
					//bloquea_precios(true);
					//if(!load)
					alert("Si en Forma de cálculo selecciona ULTIMO, debe de completar el valor del campo ULTIMO $ con un valor válido");
					$('#ultimod').focus();
					$('#ultimod').select();	
				}
			}
			break;
		}
		case 'P':{
			if(moneda=='VES'){
				if (pond > 0){
					//bloquea_precios(false);
				}else{
					//bloquea_precios(true);
					if(!load)
					alert("Si en Forma de cálculo selecciona PROMEDIO, debe de completar el valor del campo PROMEDIO con un valor válido");
					$('#pond').focus();
					$('#pond').select();
				}
			}
			if(moneda=='USD'){
				if (pondd > 0){
					//bloquea_precios(false);
				}else{
					//bloquea_precios(true);
					//if(!load)
					alert("Si en Forma de cálculo selecciona PROMEDIO, debe de completar el valor del campo PROMEDIO $ con un valor válido");
					$('#pondd').focus();
					$('#pondd').select();
				}
			}
			break;
		}
		case 'M':{
			if(moneda=='VES'){
				if ((ultimo > 0) || (pond > 0)){
					//bloquea_precios(false);
					if(pond > ultimo){
						$('#pond').focus();
						$('#pond').select();
					}else{
						$('#ultimo').focus();
						$('#ultimo').select();
					}
				}else{
					//bloquea_precios(true);
					if(!load)
					alert("Si en Forma de cálculo selecciona MAYOR, debe de completar el valor del campo PROMEDIO ó ULTIMO con un valor válido");
					if(pond > ultimo){
						$('#pond').focus();
						$('#pond').select();
						
					}else{
						$('#ultimo').focus();
						$('#ultimo').select();
					}
				}
				break;
			}
			if(moneda=='USD'){
				if ((ultimod > 0) || (pondd > 0)){
					//bloquea_precios(false);
					if(pondd > ultimod){
						$('#pondd').focus();
						$('#pondd').select();
					}else{
						$('#ultimod').focus();
						$('#ultimod').select();
					}
				}else{
					//bloquea_precios(true);
					if(!load)
					alert("Si en Forma de cálculo selecciona MAYOR, debe de completar el valor del campo PROMEDIO $ ó ULTIMO $ con un valor válido");
					if(pondd > ultimod){
						$('#pondd').focus();
						$('#pondd').select();
					}else{
						$('#ultimod').focus();
						$('#ultimod').select();
					}
				}
				break;
			}
		}
		case 'S':{
			if(moneda=='VES'){
				if(standard > 0){
					//bloquea_precios(false);
				}else{
					//bloquea_precios(true);
					if(!load)
					alert("Si en Forma de cálculo selecciona STANDARD, debe de completar el valor del campo STANDARD con un valor válido");
					$('#standard').focus();
					$('#standard').select();
				}
			}
			if(moneda=='USD'){
				if(standardd > 0){
					//bloquea_precios(false);
				}else{
					//bloquea_precios(true);
					//if(!load)
					alert("Si en Forma de cálculo selecciona STANDARD $, debe de completar el valor del campo STANDARD $ con un valor válido");
					$('#standardd').focus();
					$('#standardd').select();
				}
			}
			break;
		}
		case 'C':{
			if(moneda=='VES'){
				if(cotizacion > 0){
					//bloquea_precios(false);
				}else{
					//bloquea_precios(true);
					if(!load)
					alert("Si en Forma de cálculo selecciona COTIZACION, debe de completar el valor del campo COTIZACION con un valor válido");
					$('#cotizacion').focus();
					$('#cotizacion').select();
				}
			}
			if(moneda=='USD'){
				if(cotizaciond > 0){
					//bloquea_precios(false);
				}else{
					//bloquea_precios(true);
					//if(!load)
					alert("Si en Forma de cálculo selecciona COTIZACION $, debe de completar el valor del campo COTIZACION $ con un valor válido");
					$('#cotizaciond').focus();
					$('#cotizaciond').select();
				}
			}
			break;
		}
		default:{
			//bloquea_precios(false);
		}
	}
}

function bloquea_precios(ban){
	if(ban){
		$('input[id^="margen"]').attr('disabled','disabled');
		$('input[id^="base"]'  ).attr('disabled','disabled');
		$('input[id^="precio"]').attr('disabled','disabled');
	}else{
		$('input[id^="margen"]').removeAttr('disabled');
		$('input[id^="base"]'  ).removeAttr('disabled');
		$('input[id^="precio"]').removeAttr('disabled');
	}
}
