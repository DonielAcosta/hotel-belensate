<script>
function marcar(numfac){
	$.post("<?php echo site_url('ventas/reparto/actufac'); ?>", { numero: numfac, opr: 1 },
		function(data){
			try{
				alert(data);
			}catch(e){
				alert('Error: '+data);
			}
	});
}
</script>

<div data-role="page" id='mainpage'>
	<div data-role="header" style="background:#1F65B0;background-image:url('<?php echo site_url('images/proteo/logocabeza.png'); ?>'); background-repeat: no-repeat;background-size: 40px;color:white;">
		<h3><?php echo $title; ?></h3>
	</div>
	<div role="main" class="ui-content">
		<form class="user" novalidate action="<?php echo site_url('ventas/reparto/buscarmb') ?>" method="post" >
			<fieldset class="ui-grid-a">
				<div class="ui-block-a" style="width:30%;">
					<label for="select-native-2">Tipo de Busqueda:</label>
				</div>
				<div class="ui-block-b" style="width:70%;">
					<select name="oper" id="oper">
						<option value="2">Pedido</option>
						<option value="1">Factura</option>
					</select>
				</div>
				<div class="ui-block-a" style="width:30%;">
					<label for="numero">Numero:</label>
				</div>
				<div class="ui-block-b" style="width:70%;">
					<input type="search" name="numero" id="numero" value="" required maxlength="20" />
				</div>
			</fieldset>
			<input type="submit" value="Buscalo" />
		</form>
<?php echo $content; ?>
	</div>
</div>

