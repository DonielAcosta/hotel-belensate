<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es" lang="es">
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" />
<title>ProteoERP<?php if(isset($title)) echo ':'.preg_replace('/<[^>]*>/', '', $title); ?></title>
<link rel="shortcut icon" href="<?php echo site_url('images/favicon.ico'); ?>" type="image/x-icon"/>
<link rel="icon" href="<?php echo site_url('images/favicon.ico'); ?>" type="image/x-icon"/>
<?php
$ecol = $this->datasis->estilos();
echo styledi("ventanas.css");
if (isset($style))  echo $style;
if (!isset($target)) $target='popu';
if (isset($filtro)) { 
?>
<?php }; ?>

<?php if(!isset($tabla)) $tabla='';    ?>
<?php if(isset($head))   echo $head;   ?>
<?php if(isset($script)) echo $script; ?>

<?php if (isset($filtro)) { ?>
<script type="text/javascript">
$(function(){
	$("#mostrafiltro").click(function(event) {
		estado = $("#cajafiltro").css("display");
		if(estado == "none"){ $("#cajafiltro").show();
		}else{ $("#cajafiltro").hide();}
	});
	$("#cajafiltro").hide();
});
</script>
<?php }; ?>

<style type="text/css">
#cajafiltro   {width: 100%;display: block;padding: 5px;border-bottom: 1px solid <?php echo $ecol[0]; ?>;background-color: #EFF3FC;}
#mostrafiltro {display: block;width: 100%;padding: 5px;border-bottom: 1px solid <?php echo $ecol[0]; ?>;background-color: #F5F5F5;background:url(<?php echo base_url();?>images/huellaazul.gif);}
.tableheader          { background: <?php echo $ecol[2] ?>;}
.pagenav              { background: <?php echo $ecol[2] ?>;}
.littletableheaderdet { background: <?php echo $ecol[2] ?>;}
.tableheader10        { background: <?php echo $ecol[2] ?>;}
.tableheader_clean    { background:<?php echo $ecol[2] ?>;}
</style>
</head>
<body>
<?php
if ( $target != 'dialogo' ) {
?>
<?php if (isset($title)) { ?>
<div id='encabe'>
<table width="98%">
	<tr>
		<td style='color:white;font-weight: bold;' align='center'><?php echo $title ?></td>
		<td align="right" width="40"><?php echo image('cerrar.png','Cerrar Ventana',array('onclick'=>'window.close()','height'=>'20')); ?></td>
	</tr>
</table>
</div>
<?php }; ?>

<?php
}
if(isset($smenu)) echo '<div id="smenu">'.$smenu.'</div>';
?>
<div id='contenido'>
	<table width="100%" border="0" align="center">
		<?php if (isset($filtro)) { ?>
		<tr>
			<td colspan='2'>
				<div>
					<a style="text-decoration:none;color:#4F1010;font: bold 18px Verdana;" href="#" id="mostrafiltro"><?php echo image("huella.jpg", "#", array("border"=>"none")); ?> Buscar y Filtrar </a>
				</div>
				<div id="cajafiltro"><?php echo $filtro.$tabla; ?></div>
			</td>
		</tr>
		<?php } ?>

		<?php if (isset($subtitle)) { ?>
		<tr>
			<td colspan='2'><?php echo $subtitle; ?></td>
		</tr>
		<?php }; ?>
		<tr>
			<?php if (isset($lista)) { ?>
			<td valign="top"><?php if (isset($lista)) echo $lista; ?></td>
			<td><?php if(isset($content)) echo $content; ?></td>
			<?php } else { ?>
			<td colspan='2'><?php if(isset($content)) echo $content; ?></td>
			<?php }; ?>
		</tr>
	</table>
</div>
<div id="bajo">
	<?php if (isset($bajo)) echo $bajo; ?>
</div>
<?php if (isset($extras)) echo $extras; ?>
<div class="footer">
	<p>Proteo ERP </p>
</div>
</body>
</html>
