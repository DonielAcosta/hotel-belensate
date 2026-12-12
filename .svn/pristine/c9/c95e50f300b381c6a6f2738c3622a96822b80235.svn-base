<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Portal Clientes</title>
<link rel="stylesheet" href="<?php echo base_url()?>assets/css/w3.css?v=2">
<script>var siteurl= "<?php echo site_url('c_droid/');?>";</script>  
<script>var baseurl= "<?php echo base_url();?>";</script>
<style>

	body {
		background-image:linear-gradient(to right, #c4d04c 0%, #fff 50%, #001E41 100%);
		height: 780px;
	}

	#overflow1 {
		width: 40%;
		
	}

	#overflow2 {
		margin-top: 5%;
		width: 60%;
	}

	#overflow3 {
		width: 100%;
		
	}

	#overflow4 {
		margin-top: 5%;
		width: 100%;
	}

</style>
</head>

<body>


<div class="w3-row-padding w3-hide-medium w3-hide-small">

<div id="overflow1" class="w3-col s4">

<div class="login-box w3-border w3-border-droid">
			<img class="w3-image avatar w3-border w3-border-droid" src="<?php echo base_url();?>images/web/logodrocerca.jpg" alt="Logo de Drocerca">
			<h1> Ingresar Usuario</h1>

			<?php 
			if (isset($formlogin)) echo $formlogin; 
			if (isset($alert)) echo $alert;
			?>
</div>

</div>

<div id="overflow2" class="w3-col s8 w3-center">
<img class="w3-image w3-round w3-border w3-border-greendrocerca" src="images/web/cerrando.jpg" style="width: 100%;">
</div>

</div>

<div class="w3-hide-large">

<div id="overflow3">

<div class="login-box2 w3-border w3-border-droid">
			<img class="w3-image avatar w3-border w3-border-droid" src="<?php echo base_url();?>images/web/logodrocerca.jpg" alt="Logo de Drocerca">
			<h1> Ingresar Usuario</h1>

			<?php 
			if (isset($formlogin)) echo $formlogin; 
			if (isset($alert)) echo $alert;
			?>
</div>

</div><br>

<div id="overflow4" class="w3-center">
<img class="w3-image w3-round w3-border w3-border-greendrocerca" src="images/web/cerrando.jpg" style="width: 100%;">
</div>

</div>



<div id="inforeg" class="w3-modal">
 <div class="w3-modal-content w3-card-4" style="width: 500px;">
				<header class="w3-container w3-barras w3-center"> 
					<span onclick="document.getElementById('inforeg').style.display='none';" class="w3-button w3-display-topright w3-large">&times;</span>
					<h3>¡Registro!</h3>
				</header>
				<div class="w3-container w3-center w3-large" id="formreg"><br>
				
					<table class="w3-table-all w3-hoverable w3-centered">
						<tr>
						<td class="w3-barras">Correo:</td>
						<td><input class="w3-input" type="email" name="emailreg" id="emailreg" placeholder="Ingresu su Correo"></td>
						</tr>
					</table><br>

					<button class="w3-button w3-round w3-green w3-border w3-border-green w3-hover-white" onclick="email()">Enviar</button><br><br>
				</div>
		</div>
</div>

		<div id="info_reguser" class="w3-modal">
			<div class="w3-modal-content w3-card-4 w3-center" style="width: 600px;">
						<header class="w3-container w3-barras"> 
							<span onclick="document.getElementById('info_reguser').style.display='none';" class="w3-button w3-display-topright w3-large">&times;</span>
							<h3>¡Registro!</h3>
						</header>
						<div class="w3-container w3-center w3-small" id="formreg"><br>
						
							<table class="w3-table-all w3-hoverable w3-centered">
								<tr class="w3-barras">
								<th>Tipo Doc</th>
								<th>Cedula</th>
								<th>Nombre y Apellido</th>
								<th>Fecha Nacimiento</th>
								</tr>
								<tr>
								<td><select class="w3-select" id="doc">
								<option value="" selected disabled>Seleccione</option>
								<option value="V">Venezolano</option>
								<option value="E">Extrangero</option>
								</select></td>
								<td><input class="w3-input" type="txt" id="ci" placeholder="Ingrese Cedula"></td>
								<td><input class="w3-input" type="txt" id="nomape" placeholder="Ingrese Nombre Completo"></td>
								<td><input class="w3-input" type="date" id="nac"></td>
								</tr>
							</table><br>

							<table class="w3-table-all w3-hoverable w3-centered">
							<tr class="w3-barras">
							<th>Estado</th>
							<th>Municipio</th>
							<th>Parroquia</th>
							</tr>
							<tr>
							<td><select class="w3-select" id="est">
							<?php if($est) echo $est; ?>
							</select></td>
							<td><select class="w3-select" id="munic">
							<option value="" selected disabled>Seleccione</option>
							</select></td>
							<td><select class="w3-select" id="parroq">
							<option value="" selected disabled>Seleccione</option>
							</select></td>
							</tr>
							</table><br>

							<table class="w3-table-all w3-hoverable w3-centered">
							<tr class="w3-barras">
							<th>Sector</th>
							<th>Direccion</th>
							</tr>
							<tr>
							<td><select class="w3-select" id="sec">
								<option value="" selected disabled>Seleccione</option>
								</select></td>
							<td><textarea id="dirr" cols="40" rows="5"></textarea></td>
							</tr>
							</table><br>

							<table class="w3-table-all w3-hoverable w3-centered">
							<tr class="w3-barras">
							<th>Telefono</th>
							<th>Usuario Login</th>
							<th>Correo</th>
							</tr>
							<tr>
							<td><input class="w3-input" type="txt" id="telf" placeholder="Ingrese Telefono"></td>
							<td><input type="text" class="w3-input" id="user2" placeholder="Ingrese un Usuario para el Login"></td>
							<td><input class="w3-input" type="txt" id="email" placeholder="Ingrese Correo"></td>
							</tr>
							</table><br>

							<button class="w3-button w3-round-xxlarge w3-barras w3-border w3-border-barras w3-hover-white" id="btn-regpass">Guardar</button><br><br>
						</div>
			</div>
		</div>

<script type="text/javascript" src="<?php echo base_url();?>assets/js/jquery-3.3.1.min.js"></script>
<script src="assets/js/sweetalert.min.js"> </script>
<script type="text/javascript" src="<?php echo base_url();?>assets/js/w3.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/js/functions_user.js"></script>
<script>

function email() {
	var baseUrl= "<?php echo base_url() ?>";
	var email=document.getElementById('emailreg').value;

	if (!(/^(?:[^<>()[\].,;:\s@"]+(\.[^<>()[\].,;:\s@"]+)*|"[^\n"]+")@(?:[^<>()[\].,;:\s@"]+\.)+[^<>()[\]\.,;:\s@"]{2,63}$/
	.test(email))) {

		swal(';(','El correo es incorrecto verifique nuevamente.','error');
		return false;
		
	}

	var datos={
		"email" : email
	};

	$.ajax({
		data: datos,
		url: baseUrl+'c_pedido/registro_portal/',
		type: 'post',
		timeout: 5000,
		beforeSend: function(){
			swal({
                title:"", 
                text:"Cargando",
                icon: baseUrl+"images/web/loading2.gif",
                buttons: false,      
                closeOnClickOutside: false,
                timer: 5000,
                //icon: "success"
            });
		},
		success: function(data){

			if(data==1) {
				swal(':)','Se ha enviado un correo con su usuario y clave satisfactoriamente. Por favor verifique su correo dentro de la bandeja SPAM.','success');
			} else {
				swal(';(','El correo ingresado no coincide con el registrado en sistema. Por favor comunicarse a nuestro numero de contacto para actualizar sus datos. Merida  0274-2662734 / 2662056','error');
			}

		}
	});
}


var myIndex = 0;
$(document).ready(carousel());

function carousel() {
  var i;
  var x = document.getElementsByClassName("mySlides");
  for (i = 0; i < x.length; i++) {
    x[i].style.display = "none";  
  }
  myIndex++;
  if (myIndex > x.length) {myIndex = 1;} 
  x[myIndex-1].style.display = "block";  
  setTimeout(carousel, 7000); 
}
</script>
</body>
</html>
