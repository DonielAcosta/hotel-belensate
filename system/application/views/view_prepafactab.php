<table width='100%'>
	<tr>
		<td style='height:40px;text-align:center;font-size:24pt;background:#2067B5;color:white;'><strong>CONSULTA DE PEDIDOS</strong></td>
	</tr>
</table>

<div data-role="content">
	<table width='100%' class="table table-condensed table-hover table-striped">
		<tr>
			<td width='1200'>
			<table id='tabladata'>
				<thead>
				<tr>
					<th data-column-id="numero"   data-align='center' data-headerAlign='center'>Numero</th>
					<th data-column-id="tomado"   data-align='center' data-headerAlign='center'>Tomado</th>
                    <th data-column-id="piquero"  data-align='center' data-headerAlign='center'>Piquero</th>
					<th data-column-id="fecha"    data-align='center' data-headerAlign='center'>Fecha</th>
					<th data-column-id="nombre"   data-align='center' data-headerAlign='center'>Zona</th>
					<th data-column-id="cana"     data-align='center' data-headerAlign='center'>Cantidad</th>
					<th data-column-id="prepara"  data-align='center' data-headerAlign='center'>Estatus</th>
					<th data-column-id="recole"   data-align='center' data-headerAlign='center'>Recol</th>
					<th data-column-id="fimpre"   data-align='center' data-headerAlign='center'>Hora</th>
				</tr>
				</thead>
			</table>
			</td>
		</tr>
	</table>
</div>
<div data-theme="a" data-role="footer" data-position="fixed">
	<?php echo (isset($footer))? $footer:''; ?>
</div>
<script type="text/javascript">

$('#tabladata').bootgrid({
	ajax: true,
	post: function (){
		return {id: "b0df282a-0d67-40e5-8558-c9e93b7befed"};
    },
    rowCount: 200,
    columnSelection: false,
    url: '<?php echo site_url('ventas/prepafactab/buscapfac')?>',
	formatters: {
		"link": function(column, row){
			return "<a href=\"#\">AA" + column.id + ": " + row.id + "</a>";
		}
	},
	labels: {
		all:        'Todos',
		infos:      'Muestra del {{ctx.start}} al {{ctx.end}} en total {{ctx.total}} entradas',
		loading:    'Cargando...',
		noResults: 	'Consulta vacia',
		refresh:    'Recargar',
		search:     'Buscar'
	}
}).on("loaded.rs.jquery.bootgrid", function (e)
	{
		var totrow = $("#tabladata").bootgrid("getTotalRowCount");
		if ( totrow < 2 ){
			$(".search-field").val('');
		}
	});

var actObj='';

</script>
