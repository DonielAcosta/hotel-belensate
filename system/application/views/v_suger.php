<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/w3.css">
    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/w3.js"></script>
    <script>var baseUrl= "<?php echo base_url();?>";</script>
    <script src="assets/js/functions_user.js"></script>
    <script src="assets/js/sweetalert.min.js"> </script>
    <script>
$(document).ready(function(){ 
	
	noti_cmbioclave(); 

});</script>
</head>
<body>

<div class="w3-responsive w3-row w3-center ">
<div id="vistasugiere" class="w3-center">

  <h3 class="w3-barras"> Sugerencias & Observaciones</h3>
  <div class="w3-hide-small w3-hide-medium">
  <textarea name="sugiere" id="sugiere" maxlength="255" rows="10"  cols="80"></textarea><br><br>
  </div>
  <div class="w3-hide-small w3-hide-large">
    <textarea name="sugiere" id="sugiere" maxlength="255" rows="6"  cols="50"></textarea><br><br>

  </div>

  <div class="w3-hide-medium w3-hide-large">
      <textarea name="sugiere" id="sugiere" maxlength="255" rows="3"  cols="30"></textarea><br><br>
  </div>

<button onclick="regsugiere();" class="w3-button w3-greendrocerca w3-hover-white w3-border w3-hover-border-greendrocerca">Guardar</button>


</div><!--vistasugiere --> 
<!-- overflow2 -->

</div><!--w3-row--> 

<div id="info" class="w3-modal">
		<div class="w3-modal-content w3-card-4" style="width: 500px;">
			<header class="w3-container w3-barras w3-padding-large"> 
				<span onclick="document.getElementById('info').style.display='none';" class="w3-button w3-display-topright">&times;</span>
				<h3>¡Notificación!</h3>
			</header>
			<div class="w3-container w3-center" id="reporte"></div>
		</div>
	</div>

</body>
</html>