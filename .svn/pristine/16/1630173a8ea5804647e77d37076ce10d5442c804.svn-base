<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
if($form->_status <> 'show'){ ?>

<script language="javascript" type="text/javascript">
	$(function() {
		$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
		$(".inputnum").numeric(".");

		$("#rifci").focusout(function(){
			rif=$(this).val();
			if(!chrif(rif)){
				alert("Al parecer el RIF colocado no es correcto, por favor verifique con el SENIAT.");
				return true;
			}else{
				$.ajax({
					type: "POST",
					url: "<?php echo site_url('ajax/traerif'); ?>",
					dataType: "json",
					data: {rifci: rif},
					success: function(data){
						if(data.error==0){
							if($("#nombre").val()==""){
								$("#nombre").val(data.nombre);
							}
						}
					}
				});
			}
		});
		function chrif(rif){
			rif.toUpperCase();
			var patt=/[EJPGV][0-9]{9} * /g;
			if(patt.test(rif)){
				var factor= new Array(4,3,2,7,6,5,4,3,2);
				var v=0;
				if(rif[0]=="V"){
					v=1;
				}else if(rif[0]=="E"){
					v=2;
				}else if(rif[0]=="J"){
					v=3;
				}else if(rif[0]=="P"){
					v=4;
				}else if(rif[0]=="G"){
					v=5;
				}
				acum=v*factor[0];
				for(i=1;i<9;i++){
					acum=acum+parseInt(rif[i])*factor[i];
				}
				acum=11-acum%11;
				if(acum>=10 || acum<=0){
					acum=0;
				}
				return (acum==parseInt(rif[9]));
			}else{
				return true;
			}
		}
	});

	$("#rifci").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function(req, add){
				$.ajax({
					url:  "<?php echo site_url('ventas/visitas/buscavisita'); ?>",
					type: "POST",
					dataType: "json",
					data: {"q":req.term},
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								//$("#nombre").val("");
								//$("#nombre_val").text("");
							}else{
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
							}
							add(sugiere);
						},
				})
			},
			minLength: 2,
			select: function( event, ui ) {
				$("#rifci").attr("readonly", "readonly");
				$("#nombre").val(ui.item.nombre);
				$("#empresa").val(ui.item.empresa);
				$("#telefono").val(ui.item.telefono);
				$("#direcc").val(ui.item.direcc);
				$("#nombre_val").text(ui.item.nombre);
				traer_visitas(ui.item.cedula);
				setTimeout(function() {  $("#rifci").removeAttr("readonly"); }, 1500);
			}
		});
		
		$("#nombre").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function(req, add){
				$.ajax({
					url:  "<?php echo site_url('ventas/visitas/buscasprv'); ?>",
					type: "POST",
					dataType: "json",
					data: {"q":req.term},
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$("#nombre").val("");
								$("#nombre_val").text("");
							}else{
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
							}
							add(sugiere);
						},
				})
			},
			minLength: 2,
			select: function( event, ui ) {
				$("#rifci").attr("readonly", "readonly");
				$("#nombre").val(ui.item.nombre);
				$("#rifci").val(ui.item.rif);
				$("#direcc").val(ui.item.direc);
				$("#empresa").val(ui.item.nombre);
				$("#nombre_val").text(ui.item.nombre);
				$("#telefono").focus();
				setTimeout(function() {  $("#rifci").removeAttr("readonly"); }, 1500);
			}
		});


	function traer_visitas(cedula){
		$('#nombre_val').text($('#nombre').val());
		var ci = $('#rifci').val();
		var name = $('#nombre').val();

		if(ci != ''){
			$.ajax({
				url: "<?php echo site_url('ventas/visitas/traevisitas'); ?>",
				dataType: 'json',
				type: 'POST',
				data: {'rifci' : cedula},
				success: function(data){
					if(data != null){
					var pant  = "<table id='tordc'></table>";

					var promt = $.prompt(pant, {
						position: { width: 570 },
						title: "Ultimas 5 visitas de "+name,
						buttons: { "Continuar": true},
						submit: function(e,v,m,f){
							var srows = jQuery("#tordc").jqGrid('getGridParam','selarrrow');
							if(srows.length>0){
								var arr_num = [];
								for(var i=0;i < srows.length;i++){
									ret  = $("#tordc").getRowData(srows[i]);
									if(ret.id.search(/^VI_[0-9]+$/i) >= 0){
										arr_num.push(ret.numero);
									}
								}
							}
						}
					});

					$("#tordc").jqGrid({
						datatype: "local",
						height: 140,
						colNames:["id","Fecha","Empresa","Concepto"],
						colModel:[
							{name:"id"      , index:"id"     , key: true, hidden: true },
							{name:"fecha"   , index:"tipo"   , width:100 , align:"center"},
							{name:"empresa" , index:"empresa", width:130 , align:"center"},
							{name:"cvisita" , index:"cvisita", width:310 , align:"left"}
						]
						//multiselect: true,
						//caption: "Seleccione los efectos que desee importar",
						//rowNum:20,
						//afterInsertRow:
						//	function( rid, aData, rowe){
						//		if(aData.tipo == 'OC'){
						//			$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#166D05" });
						//		}else{
						//			$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#95ACFE" });
						//		}
						//	},
					});

					for(var i=0;i<data.length;i++){
						$("#tordc").jqGrid('addRowData',data[i].id,data[i]);
					}
				}	
			}
		});
	}
}


</script>
<?php } ?>

<fieldset style='border: 1px outset #8A0808;background: #FFFBE9;'>
		<legend class="subtitulotabla" >Datos Principales </legend>
		<table width='100%'  border='0'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->rifci->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->rifci->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->nombre->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->nombre->output; ?></td>
			</tr>
			
			<tr>
				<td class="littletableheaderc"><?php echo $form->telefono->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->telefono->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->fecha->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->fecha->output; ?></td>
			</tr>
		</table>
		<table width='100%' border='0'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->direcc->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->direcc->output; ?></td>
			
			</tr>
		</table>

</fieldset>

<fieldset style='border: 1px outset #8A0808;background: #FFFBE9;'>
		<legend class="subtitulotabla" >Otros Datos </legend>
		<table width='100%'  border='0'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->empresa->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->empresa->output; ?></td>
				<td class="littletableheaderc"><?php echo $form->temp->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->temp->output; ?></td>
			</tr>
			<tr>
				<td class="littletableheaderc"><?php echo $form->dpto->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->dpto->output; ?></td>
			</tr>
		</table>
		<table width='100%' border='0'>
			<tr>
				<td class="littletableheaderc"><?php echo $form->cvisita->label;  ?></td>
				<td class="littletablerow"    ><?php echo $form->cvisita->output; ?></td>
			</tr>
		</table>
</fieldset>

<?php echo $form_end; ?>
