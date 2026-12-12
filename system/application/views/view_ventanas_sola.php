<html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>">
<title>ProteoERP <?php if(isset($titulo)) echo ':'.preg_replace('/<[^>]*>/', '', $titulo); ?></title>
<?php 
echo styledi('ventanas.css');
if (isset($head))   echo $head;   
if (isset($script)) echo $script; 
if (isset($style))  echo $style;
?>
</head>
<body>
<div id='contenido'>
	<table id="vtitulo" width="95%" border=0 align="center">
		<tr>
			<td><?php if (isset($title)) echo $title; ?></td>
		</tr>
	</table>

	<table id="vcontenido" width="95%" border=0 align="center">
		<tr>
			<td id="vlista" valign=top><?php if (isset($lista)) echo $lista; ?></td>
			<td id="vconten"><?php if (isset($content)) echo $content; ?></td>
		</tr>
	</table>
</div>
<?php if (isset($extras)) echo $extras; ?>
</body>
</html>
