<head>
	
	<title>Materiales Los Andes C.A.</title>
	<link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>assets/images/uploads/favMla.ico">

	<meta  charset="utf-8" name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	


	<style>
	.input-group > .fa.input-group-addon.glyphicon-search {
    display: none !important;
}

th:nth-child(6) {
    background-color: rgba(255, 0, 0, 0.1);
}
tbody td:nth-child(6) {
    background-color: rgba(255, 0, 0, 0.1);
}
	</style>
	<script src="https://kit.fontawesome.com/18e932af55.js"></script>
	
	
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/default/css/bootstrap.min.css"/>
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/default/css/bootstrap-grid.min.css"/>
	<link href="<?php echo base_url(); ?>assets/default/css/estilos.css" rel="stylesheet">
	
</head>
<body>
	<header>
  <nav class="navbar navbar-expand-lg navbar-light bg-light" style="padding:0;">
    <div class="container-fluid d-flex align-items-center justify-content-center" style="background:#f8fbfd;">
      <img src="<?php echo base_url(); ?>images/logomla.png" alt="Logo" style="width: 80px; height:auto; margin-right: 20px;">
      <h2 class="m-0" style="font-weight:normal; font-size:2rem; ">LISTA DE EXISTENCIA</h2>
    </div>
  </nav>
</header>
<div data-role="content">
	<table width='100%' class="table table-condensed table-hover table-striped">
		<tr>
			<td width='1200'>
			<table id='tabladata'>
				<thead>
				<tr>
					<th data-column-id="codigo"    data-width='180px' data-identifier="true" >C&oacute;digo</th>
					<th data-column-id="descrip" >Descripci&oacute;n</th>
					<th data-column-id="unidad"     data-width='100px'>Medida</th>
					<th data-column-id="existen"   data-width='140px'  data-align='center'>Existencia</th>
					<th data-column-id="activo"    data-width='90px' >Activo</th>
					<th data-column-id="al0001"    data-width='110px'  data-headerAlign='right'>0001</th>
					<th data-column-id="al0007"    data-width='110px'  data-headerAlign='right'>0007</th>
					<th data-column-id="al8888"    data-width='110px'  data-headerAlign='right'>8888</th>
                    <th data-column-id="al9999"    data-width='110px'  data-headerAlign='right'>9999</th>
                    <th data-column-id="aldeca"    data-width='110px'  data-headerAlign='right'>DECA</th>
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
    rowCount: 18,
    columnSelection: false,
    url: '<?php echo site_url('inventario/despacho/buscasinv')?>',
    css: {
        icon: 'fa',             // clase base de iconos Font Awesome
        iconColumns: 'fa-th-list',
        iconDown: 'fa-sort-down',
        iconRefresh: 'fa-sync-alt',
        iconUp: 'fa-sort-up'
    },
    formatters: {
        "link": function(column, row){
            return "<a href=\"#\">" + column.id + ": " + row.id + "</a>";
        }
    }
});
var actObj='';

</script>
