<html>
<head>
<title>ProteoERP<?php if(isset($title)) echo ':'.trim(preg_replace('/<[^>]*>/', '', $title)); ?></title>
<link rel="shortcut icon" href="<?php echo site_url('images/favicon.ico'); ?>" type="image/x-icon"/>
<link rel="icon" href="<?php echo site_url('images/favicon.ico'); ?>" type="image/x-icon"/>
<?php if (isset($head))   echo $head;
if (isset($script)) echo $script; ?>
</head>
<body>
<?php
if (isset($content)) echo $content;
if (isset($extras))  echo $extras;
?>
</body>
</html>
