function camclave(){
	$.get('<?php echo site_url('supervisor/usuarios/ccclave/'); ?>' ,
	function(data){
		$.prompt(data,{
			buttons: { Guardar: true, Cancelar: false },
			focus: 1,
			submit: function(e,v,m,f){
				if ( v == true ){
					alert("Claves: "+$("#us_clave1").val()+" ccc:"+f.us_clave1);
					if ( $("#us_clave1").val() == $("#us_clave").val() ){
						$.ajax({
							type: "POST",
							url: '<?php echo site_url('supervisor/usuarios/ccclaveg');?>',	
							//dataType: "json",
							data: { us_clave:f.us_clave, us_clave1:f.us_clave1, us_actual:f.us_actual, especial:f.especial  },   //$("#fclave").serialize()
						}).done( function(msg){ 
							alert(msg);
						});
						//$('#fclave').submit();
				} else {
						m.children('#error').html("ERROR: Claves Diferentes!!! intente de nuevo...");
						return false;
					}
				}
			}
		});
	})
};

function uactuali(){
	$.prompt("<h1>Opciones del Usuario</h1><table style='width:100%'><tr><td><button onclick='camclave()' style='width:100%'>Cambio de Clave</button></td></tr><tr><td><button onclick='udatos()' style='width:100%'>Datos del Usuario, correos, direccion, telefonos</button></td></tr><tr><td><button onclick='usolicitud()' style='width:100%'>Hacer solicitudes de permisos, vcaciones y anticipos, etc</button></td></tr></table>");
};

function udatos(){
	window.open('<?php echo site_url('supervisor/usuarios/personal/'); ?>', '_blank', 'width=600,height=400,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-300),screeny=((screen.availWidth/2)-400)');
};

function usolicitud(){
	window.open('<?php echo site_url('nomina/solicitud/'); ?>', '_blank', 'width=750,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-300),screeny=((screen.availWidth/2)-400)');
};

function chequeo(){
	$.prompt("<h1>Chequeos para Despachos</h1><table style='width:100%'><tr><td><button onclick='precarga()' style='width:100%'>Chequeo de Bultos (Precarga)</button></td></tr><tr><td><button onclick='cargabulto()' style='width:100%'>Chequeo de Bultos (Carga)</button></td></tr><tr><td><button onclick='documentos()' style='width:100%'>Chequeo de Documentos (Precarga)</button></td></tr><tr><td><button onclick='cargadoc()' style='width:100%'>Chequeo de Documentos (Carga)</button></td></tr><tr><td><button onclick='buscatrans()' style='width:100%'>Chequeo de Transbordo (Precarga)</button></td></tr><tr><td><button onclick='cargatrans()' style='width:100%'>Chequeo de Transbordo (Carga)</button></td></tr></table>");
};

function precarga(){
	window.open('<?php echo site_url('ventas/repaliado/buscabulto'); ?>', '_blank', 'fullscreen=yes');
};

function documentos(){
	window.open('<?php echo site_url('ventas/repaliado/buscadoc'); ?>', '_blank', 'fullscreen=yes');
};

function cargabulto(){
	window.open('<?php echo site_url('ventas/repaliado/buscacarga'); ?>', '_blank', 'fullscreen=yes');
};

function cargadoc(){
	window.open('<?php echo site_url('ventas/repaliado/cargadoc'); ?>', '_blank', 'fullscreen=yes');
};

function buscatrans(){
	window.open('<?php echo site_url('ventas/repaliado/buscatrans'); ?>', '_blank', 'fullscreen=yes');
};

function cargatrans(){
	window.open('<?php echo site_url('ventas/repaliado/cargatrans'); ?>', '_blank', 'fullscreen=yes');
};