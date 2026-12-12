<?php
$titulo = $this->datasis->traevalor('TITULO1');
$monemas = 'USD:';
$eurodolar  = $this->datasis->traevalor('USAEURO','Expresar los montos en euros','SFAC');
if ($eurodolar=='S') $monemas = 'EUR:';

?>
<div data-role="page" id='mainpage'>
	<div data-role="header" data-position="fixed" style="background:#2066B4;">
		<h1 style="color:white;text-align:center">Mesa: <?php echo $nmesa; ?> Usuario <?php echo $usuario; ?></h1>
		<div><?php 
		$img_p = array('src'=>'assets/default/css/templete_01.png','alt' =>'ProteoERP','class'=>'ui-btn-left','height'=>'40','title'=>'ProteoERP');
		echo img($img_p); 
		?></div>
	<a href="<?php echo site_url($ruta.'principal/'.$mesa); ?>" class="ui-btn ui-corner-all ui-shadow ui-mini ui-icon-delete ui-btn-icon-left ui-btn-right">Regresar</a>
	</div>

<?php
?>

<div data-role="panel" id="presumen" data-display="overlay" style='width:350px;'>
	<div>
	<table style='width: 100%;font-size:0.8em'>
		<tr>
			<td style='text-align:center;'>Total Bs:</td>
			<td style='text-align:center;font-size:1.8em;font-weight:bold;' id='resutota'></td>
			<td style='text-align:center;background:#C2F6C1;'>Total <?php echo $monemas; ?></td>
			<td style='text-align:center;font-size:1.8em;font-weight:bold;;background:#C2F6C1;' id='resutotad'></td>
		</tr>
	</table>
	</div>
	<p>
		<?php //<a href="#" class="ui-btn ui-btn-inline ui-icon-action ui-btn-icon-left ui-shadow-icon ui-mini" onclick='prefact()'>Pre-Fact.</a> ?>
		<a href="#" class="ui-btn ui-btn-inline ui-icon-delete ui-btn-icon-left ui-shadow-icon ui-mini" onclick='descarta();'>Descartar</a>
		<a href="#" class="ui-btn ui-btn-inline ui-icon-delete ui-btn-icon-left ui-shadow-icon ui-mini" onclick='actualizarpanel();'>Actualizar</a>
	</p>
	<p>
		<ul data-role="listview" id='sinvlist'>
			<li>Lista de productos</li>
		</ul>
	</p>
</div>

<div data-role="popup" id="popuplogin" data-theme="a" class="ui-corner-all" data-position-to="#header" data-dismissible="false">
	<form>
		<div style="padding:10px 20px;">
			<h3>Por favor ingrese</h3>
			<div class='alert' style='color:red;padding-bottom:0px;font-size:0.6em'></div>
			<label for='un' class='ui-hidden-accessible'>Usuario:</label>
			<input name='usr' id='un' value='' placeholder='usuario' data-theme='a' type='text'>
			<label for="pw" class="ui-hidden-accessible">Clave:</label>
			<input name="pws" id="pw" value="" placeholder="clave" data-theme="a" type="password">
			<a href="#" class="ui-btn ui-corner-all ui-shadow ui-btn-inline ui-btn-b ui-btn-icon-left ui-icon-check" onclick='login()'>Acceder</a>
		</div>
	</form>
</div>

<div data-role="popup" id="dialogfac" data-overlay-theme="b" data-theme="b" data-dismissible="false" style="max-width:500px;">
	<div data-role="header" data-theme="a">
	<h1>Pre-Facturar pedido</h1>
	</div>
	<div role="main" class="ui-content">
		<h3 class="ui-title"></h3>
		<div style='color:red;padding-bottom:0px;font-size:0.6em' id='alertscli'></div>
		<form id='sclidialog'>
		<input type="hidden" name="sclidialogcliente" id="sclidialogcliente" >

		<label for="sclidialogrifci">Rif/CI:</label>
		<input name="sclidialogrifci" id="sclidialogrifci" placeholder="Ej: V12345678 J0000000...." value="" type="text" />

		<label for="sclidialognombre">Nombre:</label>
		<input name="sclidialognombre" id="sclidialognombre" placeholder="Nombre" value="" type="text" />

		<div id='sclires'>
			<label for="sclidialogdire11">Direcci&oacute;n:</label>
			<input name="sclidialogdire11" id="sclidialogdire11" placeholder="" value="" type="text" />

			<label  for="sclitelefono">Tel&eacute;fono:</label>
			<input name="sclitelefono" id="sclitelefono" placeholder="" value="" type="text" />
<?php
/*
			<label for="sclidialogciudad1">Ciudad:</label>
			<?php
			$query = $this->db->query('SELECT TRIM(ciudad) codigo, ciudad FROM ciud ORDER BY ciudad');
			$options = array(''=>'SELECCIONAR');
			foreach ($query->result() as $row){
				$options[$row->codigo]=$row->ciudad;
			}
			$defecto=$this->datasis->traevalor('CIUDAD');
			echo form_dropdown('sclidialogciudad1', $options, $defecto);
			?>
*/
?>
			<label for="sclidialoggrupo">Grupo:</label>
			<?php
			$query = $this->db->query('SELECT TRIM(grupo) AS grupo, CONCAT(grupo," ",gr_desc) gr_desc FROM grcl ORDER BY gr_desc');
			$options = array(''=>'SELECCIONAR');
			foreach ($query->result() as $row){
				$options[$row->grupo]=$row->gr_desc;
			}
			$defecto=$this->datasis->dameval('SELECT grupo FROM grcl WHERE gr_desc like "CONSUMIDOR FINAL%"');
			echo form_dropdown('sclidialoggrupo', $options, $defecto);
			?>

			<label for="sclidialogtiva">Tipo F&iacute;scal:</label>
			<?php
			$options = array(
				'N'=>'No Contribuyente',
				'C'=>'Contribuyente',
				'E'=>'Especial',
				'R'=>'Regimen Exento',
				'O'=>'Otro'
			);

			$defecto='N';
			echo form_dropdown('sclidialogtiva', $options, $defecto);
			?>

			<label for="sclidialogzona">Zona:</label>
			<?php
			$query = $this->db->query('SELECT TRIM(codigo) AS codigo, CONCAT(codigo," ", nombre) nombre FROM zona ORDER BY nombre');
			$options = array(''=>'SELECCIONAR');
			foreach ($query->result() as $row){
				$options[$row->codigo]=$row->nombre;
			}
			$defecto=$this->datasis->traevalor('ZONAXDEFECTO');
			echo form_dropdown('sclidialogzona', $options, $defecto);
			?>

			<label for="sclidialogemail">E-mail:</label>
			<input name="sclidialogemail" id="sclidialogemail" placeholder="" value="" type="email"/>
		</div>
		</form>
		<a href="#" class="ui-btn ui-corner-all ui-shadow ui-btn-inline ui-btn-b" onclick="$('#dialogfac').popup('close');return false">Cancelar</a>
		<a href="#" class="ui-btn ui-corner-all ui-shadow ui-btn-inline ui-btn-b" onclick='guarda()'>Aceptar</a>
	</div>
</div>

<div data-role="content">
	<a href="#presumen" class="ui-btn ui-icon-bars ui-btn-icon-left ui-shadow-icon" >Ver Cuenta</a>
	<div id='menugrupos' style='text-align:justify;background:#1C3D94'>
		<div data-role="collapsible-set" data-theme="c" data-content-theme="d">
<?php
	$ordena = 'xx11xx22';
	foreach($grupos as $grupo){ 
		if( $grupo['ordena']<>$ordena){
			if ($ordena != 'xx11xx22')
				echo '</div>';
			echo '<div data-role="collapsible">';
			echo '<h3>'.$grupo['ordena'].'</h3>';
			$ordena = $grupo['ordena'];
		}
?>
		
				<input data-inline="true"  value="<?php echo $grupo['descgru']; ?>" type="button" onclick='buscaxgrup("<?php echo $grupo['grupo']?>")'>





<?php } ?>

		</div>
	</div>
	<form class="ui-filterable">
		<ul id="autocomplete" data-role="listview" data-inset="true" data-filter="true" data-input="#autocomplete-input"></ul>
	</form>
</div>

<div data-theme="a" data-role="footer" data-position="fixed">
	<?php echo (isset($footer))? $footer:''; ?>
</div>

<script type="text/javascript">
var db_data = {};
var db_scli = {};
var vgrupo  = '';
var tipop='1';
$(document).on("pagecreate", "#mainpage", 
function(){
	if(typeof(Storage) !== "undefined"){
		if(localStorage.getItem("data") !== null){
			try{
				db_data = JSON.parse(localStorage.getItem("data"));
			}catch(e){
				db_data = {};
				localStorage.setItem("data",JSON.stringify(db_data));
			}
		}
		if(localStorage.getItem("scli") !== null){
			try{
				db_scli = JSON.parse(localStorage.getItem("scli"));
			}catch(e){
				db_scli = {};
				localStorage.setItem("scli",JSON.stringify(db_scli));
			}
		}
	}else{
		alert('Su navegador no soporta esta aplicacion');
	}

	$("#sclidialogrifci").focusout(function(){

		rif=$(this).val().toUpperCase().replace(/[^VEPJG0-9]+/g, '');
		$(this).val(rif);
		$("#sclidialogrifci").val(rif);
		if(!chrif(rif)){
			alert("Al parecer el RIF colocado no es correcto, por favor verifiquelo.");
			return true;
		}else{
			$.mobile.loading('show');
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('ajax/intelirifci') ?>",
				dataType: "json",
				data: {rifci: rif},
				success: function(response){
					if(response.error==0){

						if(response.data.length==1){
							$("#sclidialognombre").val(response.data[0].nombre);
							$("#sclidialogcliente").val(response.data[0].codigo);
							if(response.data[0].codigo!=''){
								$('#sclires').hide();
							}else{
								$('#sclires').show();
							}
						}else{
							//Implementar cuando son varios
							$('#sclires').show();
						}

					}else{ //si no consigue el cliente
						$('#sclires').show();
					}
					$.mobile.loading('hide');
				}
			}).fail(function(){
				$('#sclires').show();
				$.mobile.loading('hide');
			});
		}
	});

	$('#popuplogin').on({
		popupafterclose: function() {
			chlogin();
		},
		popupafteropen: function () {
			var center = ($(document).width() - $('.ui-popup-container').width()) / 2;
			$('.ui-popup-container').css({top: 0,left: center});
		}
	});

	$('#dialogfac').on({
		popupafteropen: function (){
			$('.ui-popup-container').css({top: 0});
			if($('#sclicliente').val()!=''){
				$('#sclires').hide();
			}else{
				$('#sclires').show();
			}
		}
	});

	chlogin();

	if($('#autocomplete-input').val()!=''){
		$('#autocomplete-input').keyup();
	}

});

function buscaxgrup(grupo){
	vgrupo=grupo;
	var $ul = $("#autocomplete");
	var html='';
	$ul.html("");
	$ul.html("<li><div class='ui-loader'><span class='ui-icon ui-icon-loading'></span></div></li>" );
	$ul.listview("refresh");
	$.ajax({
		url: "<?php echo site_url($ruta.'getmenu/'); ?>"+"/"+vgrupo,
		dataType: "json",
		type: "POST",
		crossDomain: false,
		data: {
			mesa : '<?php echo $mesa; ?>'
		}
	}).then(function(response){
		$.each(response, function (i,val){
			ccodigo= val.codigo.replace(/[\\"']/g, '\\$&').replace(/\u0000/g, '\\0');
			html += "<li><a href='#'>";
			html += "<table>";
			html += "<tr><td colspan='2'><h2>"+val.descrip+"</h2></td><td style='font-size:0.6em;'>"+val.descgru+"</td></tr>";
			html += "<tr style='font-size:0.7em;'><td>C&oacute;digo: <b>"+val.codigo+"</b></td><td> Precio: <b>"+nformat(val.precio,2)+" </b></td><td><?php echo $monemas; ?> <b>"+nformat(val.preciod,2)+"</b></td></tr>";
			html += "";
			html += "<tr><td colspan='3'>Instrucciones <textarea id='instru_"+val.id+"' value='' cols='40'></textarea></td></tr>";
			html += "<tr><td>Cantidad: <span id='ritems_"+val.id+"' style='font-weight: bold;'>"+val.cantidad+"</span>";
			html += "</td><td><input data-inline='true' data-icon='plus'  data-iconpos='notext' value='+' onclick='items("+val.id+", 1);' type='button'>";
			html += "</td><td><input data-inline='true' data-icon='minus' data-iconpos='notext' value='-' onclick='items("+val.id+",-1);' type='button'>";
			html += "</td></tr></table></a></li>";
		});
		$ul.html(html);
		$ul.trigger('create').listview('refresh');
		$ul.trigger('updatelayout');
	});
}

function items(id,cana){
	var iid     = "#ritems_"+id;
	var instruc = "#instru_"+id;
	$.ajax({
		url: "<?php echo site_url($ruta.'guardar/'); ?>",
		dataType: "json",
		type: "POST",
		crossDomain: false,
		data: {'id' : id, 'cantidad' : cana, 'numero' : '<?php echo $mesa; ?>', 'instruc' :$(instruc).val() }
	}).then(function(response){
		if(response.status=='A'){
			$(iid).text(response.cana);
			//alert('Error '+response.msj);
		} else {
			alert('Error '+response.msj);
		}
	});
	return false;
}

function buscaart(codigo){
	$('#autocomplete-input').val(codigo);
	$('#autocomplete-input').keyup();
	$('#presumen').panel('close');
}

function descarta(){
	if(confirm("Seguro desea descartar el pedido?")){
		limpiar();
	}
}

function limpiar(){
	db_data=db_scli= {};
	localStorage.setItem("data",JSON.stringify(db_data));
	localStorage.setItem("scli",JSON.stringify(db_scli));
	$('#presumen').panel('close');
	tipop=1;
	$('input[data-type="search"]').val("");
	$('input[data-type="search"]').trigger("keyup");
	$('#sclidialog')[0].reset();
}

function cana_add(este,id,row){
	precio=row.base1*(1+(row.iva/100));
	if(Number(este.value)>0){
		db_data[id]={
			'cana'    :este.value,
			'descrip' :row.descrip,
			'base1'   :row.base1,
			'base2'   :row.base2,
			'base3'   :row.base3,
			'base4'   :row.base4,
			'iva'     :row.iva,
			'codigo'  :row.codigo,
			'sinvpeso':row.peso,
			'sinvtipo':row.tipo
		};
		$('#tot_'+row.id).text(nformat(precio*Number(este.value),2));
	}else{
		if(typeof db_data[id] != 'undefined'){
			delete db_data[id];
		}
		$('#tot_'+id).text(nformat(0,2));
	}
	localStorage.setItem("data",JSON.stringify(db_data));
}

function logout(){
	$.getJSON( "<?php echo site_url($ruta.'cese'); ?>", function( data ) {
		if(data){
			$('#usrnom').text('');
			chlogin();
		}
	});
}

function prefact(){
	if(chlogin()){
		if(Object.keys(db_data).length > 0){
			$('#alertscli').html('');
			$('#dialogfac').popup('open');
		}
	}
}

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

function guarda(){
	var cod_cli=$('#sclidialogcliente').val();
	if(cod_cli==null || cod_cli=='' || cod_cli==false){
		$.mobile.loading('show');
		$.ajax({
			type: "POST", dataType: "json", async: false,
			url: '<?php echo site_url('ventas/scli/dataeditdialog/insert'); ?>',
			data: $("#sclidialog").serialize(),
			success: function(r,s,x){
				if(r.status=="B"){
					$('#alertscli').html(r.mensaje);
				}else{
					db_scli={
						'cliente'  : r.data.cliente,
						'nombre'   : r.data.nombre,
						'rifci'    : r.data.rifci,
						'tipo'     : r.data.tipo,
						'direc'    : r.data.direc,
						'descuento': 0
					}
					tipop = r.data.tipo;
					localStorage.setItem("scli",JSON.stringify(db_scli));
					prefac();
					$.mobile.loading('hide');
					return true;
				}
			}
		}).fail(function(){
				$.mobile.loading('hide');
		});
	}else{
		db_scli={
			'cliente'  : $('#sclidialogcliente').val(),
			'nombre'   : $('#sclidialognombre').val(),
			'rifci'    : $('#sclidialogrifci').val(),
			'tipo'     : tipop,
			'direc'    : $('#sclidialogdire11').val(),
			'descuento': 0
		}
		localStorage.setItem("scli",JSON.stringify(db_scli));
		prefac();
	}
	return false;
}
<?php
/*
function prefac(){
	if(chlogin()){
		$.mobile.loading('show');
		$.ajax({
			type: "POST", dataType: "json", async: false,
			url: '<?php echo site_url('ventas/sfac/creafrommovil/N/insert'); ?>',
			data: {'scli': db_scli ,'sitems': db_data},
			success: function(r,s,x){
				if(r.status=="B"){
					$('#alertscli').html(r.mensaje);
				}else{
					limpiar();
					$('#dialogfac').popup('close');
					return true;
				}
				$.mobile.loading('hide');
			}
		}).fail(function(){
			$.mobile.loading('hide');
		});
	}
}


function login(){
	$.mobile.loading('show');
	$.ajax({
		type: "POST", dataType: "json", async: false,
		url: '<?php echo site_url($this->url.'autentificar'); ?>',
		data: $('#popuplogin').find("form").serialize(),
		success: function(r,s,x){
			$.mobile.loading('hide');
			if(!r.autent){
				$('#popuplogin').find(".alert").html('Usuario o clave no valida');
				return false;
			}else{
				$('#popuplogin').find("form")[0].reset();
				$('#popuplogin').popup('close');
				$('#usrnom').text(r.nombre);
				return true;
			}

		}
	}).fail(function( jqXHR, textStatus ) {
		$("#popuplogin").find(".alert").html('Sin respuesta del servidor');
		$.mobile.loading('hide');
		return false;
	});
}
*/
?>
function chlogin(){
	return true;
	var rt;
	$.ajax({
		type: "POST", dataType: "json", async: false,
		url: '<?php echo site_url($this->url.'chlogin'); ?>',
		data: $("#popuplogin").find("form").serialize(),
		success: function(r,s,x){
			if(!r){
				$('#popuplogin').popup('open');
				$('#dialogfac').popup('close');
				$('#presumen').panel('close');
				$('#usrnom').text('');
				rt=false;
				return false;
			}else{
				rt=true;
				return true;
			}
		}
	});
	return rt;
}

$("#presumen").panel({
	beforeopen: function( event, ui ) {
		actualizarpanel();
	}
});

// Actualiza el Panel
function actualizarpanel() {
	var html='';
	var base=0, precio=0,iva=0,tiva=0,tota=0,totad=0,tsubtota=0, based=0, preciod=0,tsubtotad=0;
	$.ajax({
		url: "<?php echo site_url($ruta.'getcuenta/'.$mesa); ?>",
		dataType: "json",
		type: "POST",
		//crossDomain: false,
		data: { }
	}).done(function(response){
		$.each(response, function (i,val){
			precio  = val.base * (1+(val.iva/100));
			ccodigo = val.codigo.replace(/[\\"']/g, '\\$&').replace(/\u0000/g, '\\0');
			html += "<li><a href='#' onclick='buscaart(\""+ccodigo+"\")'>";
			html += "<h2 style='font-size:0.8em'>"+val.descrip+"";
			html += "</h2>";
			html += "<p>Cod: <b>"+val.codigo+"</b> Cant.:<b>"+val.cana+"</b> Precio: <b>"+nformat(val.precio,2)+"</b> <b style='background:#C2F6C1;'><?php echo $monemas; ?> "+nformat(val.preciod,2)+"</b></p>";
			html += "Importe: <b id='tot_"+val.id+"'>"+nformat(val.base*val.cana,2)+"</b><b style='background:#C2F6C1;'> (<?php echo $monemas; ?>"+nformat(val.based*val.cana,2)+")</b>";
			html += "</li>";
			
			tiva      += Number(val.cimpuesto);
			tota      += Number(val.importe)+Number(val.cimpuesto);
			totad     += Number(val.imported)+Number(val.cimpuestod);
			tsubtota  += Number(val.importe);
			tsubtotad += Number(val.imported);
		});
	
		$('#resuiva'    ).text(nformat(tiva,    2));
		$('#resusubtota').text(nformat(tsubtota,2));
		$('#resutota'   ).text(nformat(tota,    2));
		$('#resutotad'  ).text(nformat(totad,    2));
		$('#sinvlist').html(html);
		$('#sinvlist').listview( "refresh" );
		$('#sinvlist').trigger( "updatelayout");
	
	});
}
</script>
<div data-role="footer" data-position="fixed"><h4>ProteoERP Sistemas de Gestion</h4></div>
</div>
