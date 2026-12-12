<?php
if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record' || strlen($form->output)==0):
	echo $form->output;
else:

echo $form_scripts;
echo $form_begin;

if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';

if($form->_status <> 'show'){
$campos='\'\'';
?>
<script language="javascript" type="text/javascript">
$(document).ready(function() {
	$('.inputnum').numeric(".");
	$('#codofi').change(function()   { traerutas(); });
	$('#dtn').change(function()      { traerutas(); });
	$('#fecven').change(function()   { traerutas(); });
});

function traerutas(){
	var desde = $('#codofi').val();
	var hasta = $('#dtn').val();
	var fecha = $('#fecven').val();
	if(desde!='' && hasta!=''){
		$('#tbrutas').jqGrid('setGridParam',{url: '<?php echo site_url('pasajes/tbpasa/getbrutas'); ?>/'+desde+'/'+hasta+'/'+fecha }).trigger('reloadGrid');
	}
}

$(function() {
    traerutas();
});

function rchrifci(value, colname) {
	value.toUpperCase();
	var patt=/((^[VEJG][0-9])|(^[P][A-Z0-9]))/;
	if( !patt.test(value) )
		return [false,"El Rif colocado no es correcto, por favor verifique con el SENIAT."];
	else
		return [true,""];
};

$("#codcli").focusout(function(){
	rif = $(this).val();
	rif = rif.toUpperCase();
	rif = rif.replace('.','');
	rif = rif.replace('-','');
	rif = rif.replace(',','');
	$(this).val(rif);
	if(!rchrifci(rif)){
		alert("Al parecer el RIF colocado no es correcto, por favor verifique con el SENIAT.");
		return true;
	}else{
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('ajax/intelirifci'); ?>",
			dataType: "json",
			data: {rifci: rif},
			success: function(data){
				if(data.error==0){
					if( data.nombre!=""){
						$("#nomcli").val(data.nombre);
					}
					$("#nace").val(data.nacio);
					$("#telcli").val(data.telefono);
					
				}
			}
		});
	}
});

function limpiavacio(){

}

$("#tbrutas").jqGrid({
	ajaxGridOptions: { type: "POST"},
	jsonReader: { root: "data", repeatitems: false},
	ondblClickRow: puestos,
	url:     '<?php echo site_url('pasajes/tbpasa/getbrutas').'/'; ?>'+$('#codofi').val()+'/'+$('#dtn').val(),
	editurl: '<?php echo site_url('pasajes/tbpasa/'); ?>',
	datatype: "json",
	rowNum:  20,
	height: 140, 
	rowList:[],
	toolbar: [false],
	width:  500,
	hiddengrid: false,
	postdata: { tboficiid: "wapi"},
	colNames:['id', 'Ruta','Salida', 'Toque','Orden', 'Unidad', 'Origen', 'Destino', 'Precio'],
	colModel:[
		{name:'id',      index:'id',      width: 10, hidden:true},
		{name:'codrut',  index:'codrut',  width: 25, editable:false, search: true, align:'center' },
		{name:'horsal',  index:'horsal',  width: 30, editable:false, search: true, align:'center' },
		{name:'hora',    index:'hora',    width: 30, editable:false, search: true, align:'center' },
		{name:'orden',   index:'orden',   width: 25, editable:false, search: true, align:'center' },
		{name:'tipuni',  index:'tipuni',  width: 30, editable:false, search: true, align:'center' },
		{name:'origen',  index:'origen',  width: 30, editable:false, search: true, align:'center' },
		{name:'destino', index:'destino', width: 30, editable:false, search: true, align:'center' },
		{name:'precio',  index:'precio',  width: 40, editable:false, search: true, editoptions: {size:10,maxlength:10,dataInit:function(elem){$(elem).numeric();}},formatter:'number',formatoptions:{decimalSeparator:".",thousandsSeparator:",",decimalPlaces:2}, align:'right' },
	],
});

function puestos(){
	var id = $("#tbrutas").jqGrid('getGridParam','selrow');
	if(id){
		var ret  = $("#tbrutas").getRowData(id);
		$.post("<?php echo site_url('pasajes/tbpasa/puestos/'); ?>/"+id+"/"+$('#fecven').val(), function(data){
			$('#puestos').html(data);
			$('#puestos').buttonset();
			$('#codrut').val(ret.codrut);
		});
	}
}

//Cuenta los puestos seleccionados
function resepu( ppp, aaa ){ 
	var monto  = 0;
	var nropas = 0;
	var id = $('#tbrutas').jqGrid('getGridParam','selrow');
	var menores  = $('#menores').val();
	var ancianos = $('#ancianos').val();

	nropas = $("input:checked").length;

	if(id){
		var ret  = $('#tbrutas').getRowData(id);
		$('#nropas').html(nropas);
		$('#monto').html( moneyformat(ret.precio*nropas) );
		$('#efectivo').val( ret.precio*nropas );
		$('#tarjeta').val(0.00);
		$('#prepas').html( moneyformat(ret.precio) );
		$('#resumen').show();
	} else {
		$('#nropas').html(0.00);
		$('#monto').html(0.00);
		$('#efectivo').val(0.00);
		$('#tarjeta').val(0.00);
	}
}

$('#efectivo').change(function(){
	var monto    = $('#monto').html();
	var efectivo = $('#efectivo').val();
	var tarjeta;
	monto = monto.replace('.','');
	monto = monto.replace('.','');
	monto = monto.replace('.','');
	monto = monto.replace(',','.');
	if ( Number(efectivo) > Number(monto) ){
		efectivo = monto;
		$('#efectivo').val(monto);
	}
	tarjeta = monto - efectivo;
	$('#tarjeta').val(tarjeta);
})


function reserva(indice){
	alert("Indice="+indice);
}

function fmenores(mtipo){
	var mm  = +$("#menores").val();
	var aa  = +$("#ancianos").val();
	var id  = $("#tbrutas").jqGrid('getGridParam','selrow');
	var ret = $("#tbrutas").getRowData(id);
	var nropas = 0;
	var cc = mm+aa;

	nropas = $("input:checked").length;

	// Si tiene demasiados ninos
	if ( cc > nropas ){
		if ( aa == 0 ){ 
			mm = nropas;
			$("#menores" ).val(mm); 
		} else if ( mm == 0 ){ 
			aa = nropas;
			$("#ancianos" ).val(aa); 
		} else {
			$("#menores" ).val(0); 
			$("#ancianos" ).val(0); 
			alert('No pueden haber mas menores y ancianos que puestos');
		}
	}
	
	//No pueden viajar ninos solos
	if ( mm == nropas ){
		alert('Viajan solo Menores');
	}
	
	$('#monto').html( moneyformat(ret.precio*nropas) );
	$('#madulto').html(moneyformat(ret.precio*(nropas-mm-aa))); 
	$('#mmenor').html(moneyformat(ret.precio*mm));
	$('#manci').html(moneyformat(ret.precio*aa));

}
//display:none;
</script>
<?php } 
echo $form->codrut->output;
?>


<table width='100%'>
	<tr>
		<td class="littletablerowth"><?php echo $form->codofi->label;     ?></td>
		<td class="littletablerow"  ><?php echo $form->codofi->output;    ?></td>
		<td class="littletablerowth"><?php echo $form->dtn->label;     ?></td>
		<td class="littletablerow"  ><?php echo $form->dtn->output;    ?></td>
		<td class="littletablerowth"><?php echo $form->fecven->label;  ?></td>
		<td class="littletablerow"  ><?php echo $form->fecven->output; ?></td>
		<td><img src="<?php echo site_url('images').'/refresh.png'; ?>" id='bactua' onclick='traerutas()'></td>
	</tr>
</table>

<br>
<div class="tema1">
	<table width='100%'>
		<tr><td width='510'>
			<table id="tbrutas"></table>
		</td><td>
			<table id='resumen' style='font-size:8px;border: 1px solid grey;' width='95%'>
			<tr><td style='font-size:12px;'>Numero de Puestos:</td></tr>
			<tr><td style='font-size:18px;text-align:center;' class='littletablerow'><b><div id='nropas'>0</div></b></td></tr>
			<tr><td style='font-size:12px;'>Precio de Pasaje:</td></tr>
			<tr><td style='font-size:16px;text-align:right;' class='littletablerow'><div id='prepas'>0.00</div></td></tr>
			<tr><td style='font-size:12px;'>Monto Total:</td></tr>
			<tr><td style='font-size:22px;text-align:right;'><b><div id='monto'>0.00</div></b></td></tr>
			</table>
		</td></tr>
	</table>
</div>
<br>
<div id='puestos' name='puestos' style='margin-left:0em;' ></div>
<br>
<table>
	<tr><td>
		<table id='resumen' style='font-size:8px;border:1px solid grey;'>
			<tr>
				<td class="littletablerowth"><?php echo $form->codcli->label;  ?></td>
				<td class="littletablerow" colspan='3'><?php echo $form->codcli->output; ?></td>
			</tr><tr>
				<td class="littletablerowth"><?php echo $form->nomcli->label;  ?></td>
				<td class="littletablerow" colspan='3'><?php echo $form->nomcli->output; ?></td>
			</tr><tr>
				<td class="littletablerowth"><?php echo $form->nace->label;    ?></td>
				<td class="littletablerow"  ><?php echo $form->nace->output;   ?></td>
				<td class="littletablerowth"><?php echo $form->telcli->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->telcli->output; ?></td>
			</tr>
		</table>
	</td><td>
		<table id='resumen' style='font-size:8px;border:1px solid grey;width:100%;'>
			<tr>
				<td class="littletablerowth"><?php echo $form->efectivo->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->efectivo->output; ?></td>
				<td class="littletablerowth"><?php echo $form->tarjeta->label;   ?></td>
				<td class="littletablerow"  ><?php echo $form->tarjeta->output;  ?></td>
			</tr><tr>
				<td class="littletablerowth"><?php echo $form->tipopag->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->tipopag->output; ?></td>
				<td class="littletablerowth"><?php echo $form->descuento->label;  ?></td>
				<td class="littletablerow"  ><?php echo $form->descuento->output; ?></td>
			</tr><tr>
				<td class="littletablerowth"><?php echo $form->referen->label;    ?></td>
				<td class="littletablerow"  ><?php echo $form->referen->output;   ?></td>
				<td class="littletablerowth"><?php echo $form->bcambio->label;   ?></td>
				<td class="littletablerow"  ><?php echo $form->bcambio->output;  ?></td>
			</tr>
		</table>
	</td>
	</tr>
</table>
<?php
echo $form_end;
endif;
