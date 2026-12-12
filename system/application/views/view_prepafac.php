<?php
$ecol = $this->datasis->estilos();
echo 
'<table style="width:100%;background:'.$ecol[0].';">
	<tr>
		<td style="text-align:left;width:70px;"><img src="'.base_url().'assets/default/css/templete_01.png" width="90"/></td>
		<td valign="top" style="text-align:center;font-size:22px;color: #FFF;font-weight:bold;" >CONSULTA DE PEDIDOS<br>
		<font style="color:#FFFFFF;font-size:10px;font-weight:bold;">Usuario: '.$this->secu->usuario().' '.$this->secu->getnombre().'</font>
		</td>
		<td align="right" width="28px"><img src="'.base_url().'assets/default/images/cerrar.png" alt="Cerrar Ventana" title="Cerrar Ventana" onclick="parent.window.close()" width="25"></td>
	</tr>
</table>';
?>

<div data-role="content">
	<table width='100%' class="table table-condensed table-hover table-striped">
		<tr>
			<td width='1200'>
			<table id='tabladata' style="table-layout: auto;">
				<thead>
				<tr>
					<th data-column-id="prioridad" data-align='left'   data-headerAlign='center' data-width='30pt;'>*</th>
					<th data-column-id="numero"    data-align='left'   data-headerAlign='center'>Numero</th>
					<th data-column-id="link1"     data-align='left'   data-headerAlign='center' data-width='40pt;'>Imp.</th>
					<th data-column-id="fecha"     data-align='center' data-headerAlign='center'>Fecha</th>
					<th data-column-id="hora"      data-align='center' data-headerAlign='center'>Creado</th>
					<th data-column-id="hautoriza" data-align='center' data-headerAlign='center'>Autorizado</th>
					<th data-column-id="ncliente"  data-align='center' data-headerAlign='center'>Cliente</th>
					<th data-column-id="cana"      data-align='center' data-headerAlign='center'>Cant.</th>
					<th data-column-id="prepara"   data-align='center' data-headerAlign='center'>Estatus</th>
					<th data-column-id="recole"    data-align='center' data-headerAlign='center'>Recol</th>
					<th data-column-id="link"      data-align='center' data-headerAlign='center'>Imprimir</th>
					<th data-column-id="fimpre"    data-align='center' data-headerAlign='center'>Hora</th>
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
    url: '<?php echo site_url('ventas/prepafac/buscapfac')?>',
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
