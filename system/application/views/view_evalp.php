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
/*
function totalizar(){
	var resultado  = 0;
	var porcentaje = -1;
	var tnota      = 0;
	var tbase      = 0;
	var arr=$('input[name^="nota_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf("_");
		if(pos>0){
			ind = this.name.substring(pos+1);
			if ( porcentaje == -1){
				porcentaje = Number($("#porcentaje_"+ind).val());
			}
			if ( porcentaje != Number($("#porcentaje_"+ind).val())){
				
				porcentaje = Number($("#porcentaje_"+ind).val());
				resultado  = resultado+((tnota*porcentaje)/tbase);
				tnota = 0;
				tbase = 0;
			}
			tnota  = tnota+Number($("#nota_"+ind).val());
			tbase  = tbase+Number($("#base_"+ind).val());
		}
	});
	resultado  = nformat(resultado+(tnota*porcentaje),2);
	$("#resultado").val(resultado);
};
*/

/*
function totalizar(){
	var resultado  = 0;
	var porcentaje = -1;
	var tnota      = 0;
	var tbase      = 0;
	var arr=$('input[name^="nota_"]');
	$.each(arr, function() {
		nom=this.name
		pos=this.name.lastIndexOf("_");
		if(pos>0){
			ind = this.name.substring(pos+1);
			if ( porcentaje == -1){
				porcentaje = Number($("#porcentaje_"+ind).val());
			}
			if ( porcentaje != Number($("#porcentaje_"+ind).val())){
				
				porcentaje = Number($("#porcentaje_"+ind).val());
				resultado  = resultado+((tnota*porcentaje)/tbase);
				tnota = 0;
				tbase = 0;
			}
			tnota  = tnota+Number($("#nota_"+ind).val());
			tbase  = tbase+Number($("#base_"+ind).val());
			porcentaje  = Number($("#porcentaje_"+ind).val());
			
		}
	});
	resultado  = nformat(((tnota*porcentaje)/tbase),2);
	$("#resultado").val(resultado);
};

*/

function eleccion(){

	if($("#resultado").val().length < 1){
		alert('Primero selecione un evaluado y un evaluador validos');
	}else{
		totalizar();
	}
}

function totalizar(){
	var arr=$('input[name^="nota_"]');
	var nota = 0;
	var total = 0;
	var porciento = 0;
	var nom = 0;
	var pos = 0;
	var ind = 0;
	var resultado = 0;
	var porc_total = 0;
	var porc_total2 = 0;
	$.each(arr, function() {

		nom=this.name
		pos=this.name.lastIndexOf("_");
		ind = this.name.substring(pos+1);
		nota =     	Number($("#nota_"+ind).val());
		porciento = Number($("#porcentaje_"+ind).val());
		porc_total += Number($("#porcentaje_"+ind).val());
		porc_total2 = nformat(porc_total,2);
		base = 		Number($("#base_"+ind).val());
		total+= (nota * porciento)/base;
		resultado = nformat(total,2);	
	});

	if (porc_total2 != '100,00'){
		alert("Los porcentajes de evaluación para este cargo estan errados. Consulte con Talento Humano");
	}

	$("#resultado").val(resultado);

	
}

$("input[name*='nota_']").keyup(function (){
	totalizar();

});



</script>
<?php } 

//Busca los nombres
$nevaluador  = "";
$ntrabajador = "";

if (!empty($form->evaluador->value) ){
	$nevaluador = $this->datasis->dameval('SELECT CONCAT(nombre," ",apellido) nombre FROM pers WHERE codigo='.$this->db->escape($form->evaluador->value));
}
if (!empty($form->evaluado->value) ){
	$ntrabajador = $this->datasis->dameval('SELECT CONCAT(nombre," ",apellido) nombre FROM pers WHERE codigo='.$this->db->escape($form->evaluado->value));
}
?>
<table width='100%'>
	<tr>
		<td class="littletablerowth" style='width:35pt;'><?php echo $form->numero->label;  ?></td>
		<td class="littletablerow"   style='width:50pt;'><?php echo $form->numero->output;  ?></td>
		<td class="littletablerowth" style='width:50pt;'><?php echo $form->evaluador->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->evaluador->output; ?></td>
		<td class="littletablerow"  ><div id='nevaluador' name='nevaluador'><?php echo $nevaluador;  ?></div></td>
		<td class="littletablerowth" style='width:50pt;'><?php echo $form->fecha->label;  ?></td>
		<td class="littletablerow"   style='width:50pt;'><?php echo $form->fecha->output;  ?></td>
	</tr>
	<tr>
		<td class="littletablerowth" style='width:35pt;'><?php echo $form->periodo->label;  ?></td>
		<td class="littletablerow"   style='width:50pt;'><?php echo $form->periodo->output;  ?></td>
		<td class="littletablerowth"><?php echo $form->evaluado->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->evaluado->output; ?></td>
		<td class="littletablerow"  ><div id='ntrabajador' name='ntrabajador'><?php echo $ntrabajador;  ?></div></td>
		<td class="littletablerowth"><a id='btn_calcular' href="#" onclick='eleccion()' style='border-style: solid;border-width : 1px 1px 1px 1px;text-decoration:none;padding:4px;border-color:#000000;background:#008000;color:#ffffff;'><b>Calcular!</b></a></td>
		<td class="littletablerow"  ><?php echo $form->resultado->output; ?></td>
	</tr>
</table>
<div id='funciones' name='funciones' style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:240px'>
<?php 
if($form->max_rel_count['itevalp']>0)
	echo $detalle; 
?>
</div>

<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->comenta1->label;  ?></td>
		<td class="littletablerowth"><?php echo $form->comenta2->label;  ?></td>
	</tr><tr>
		<td class="littletablerow"  ><?php echo $form->comenta1->output; ?></td>
		<td class="littletablerow"  ><?php echo $form->comenta2->output; ?></td>
	</tr>
</table>
<?php echo $form_end; 
 
?>
