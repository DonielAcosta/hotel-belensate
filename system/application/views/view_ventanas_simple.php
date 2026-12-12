<!doctype html>
<html lang="es">
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?=$this->config->item('charset'); ?>" >
<title>ProteoERP<?php if(isset($title)) echo ':'.preg_replace('/<[^>]*>/', '', $title); ?></title>
<?php 
//echo style("ventanas.css");
if (isset($style))  echo $style;
if( !isset($tabla) )   $tabla='';
if (isset($head))   echo $head;
if (isset($script)) echo $script; 
?>

</head>
<body>
<?php
echo $form_scripts;
echo $form_begin;
if (isset($content)) echo $content; 
?>
</div>
<?php echo $form_end; ?>
</body>
</html>
