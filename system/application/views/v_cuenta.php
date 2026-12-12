<!DOCTYPE html>
<!doctype html>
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
<style>
    
@media (max-width:1980px){ 

  #overflow1 {
    width: 500px;
    height: 400px;
    overflow-x: auto; 
    overflow-y: auto;
    font-size: 10px;
    margin-left: 5%;
    margin-top: 5%;
    }
  
#overflow2 {
      width: 500px;
      height: 800px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
      margin-top: 5%;
  
      }

}

@media (max-width:1180px){ 

#overflow1 {
    width: 280px;
    height: 400px;
    overflow-x: auto; 
    overflow-y: auto;
    font-size: 10px;
    margin-left: 5%;
    margin-top: 5%;
    }
  
#overflow2 {
      width: 280px;
      height: 600px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
      margin-top: 5%;
  
      }

}

@media (max-width:600px){ 

#overflow1 {
    width: 360px;
    height: 140px;
    overflow-x: auto; 
    overflow-y: auto;
    font-size: 10px;
    margin-left: 5%;
    margin-top: 5%;
    }
  
#overflow2 {
      width: 360px;
      height: 400px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
      margin-top: 5%;
  
      }

}
    
      
</style>
</head>
<body>

<div class="w3-responsive w3-row w3-center">

<div id="overflow1" class="w3-col s6 w3-center w3-small">
<table class="w3-table-all w3-center w3-hoverable">
<caption class="w3-barras w3-border w3-center">Datos de Usuario</caption>
<?php foreach ($mcliente as $dt1) {?>
<tr>
<td class="w3-barras">Usuario</td>
<td>W<?php echo $dt1['cliente'];?></td>
</tr>
<tr>
<td class="w3-barras">Nombre</td>
<td><?php echo $dt1['nombre'];?></td>
</tr>
<tr>
<td class="w3-barras">RIF</td>
<td><?php echo $dt1['rifci'];?></td>
</tr>
<tr>
<td class="w3-barras">Contacto</td>
<td><?php echo $dt1['contacto'];?></td>
</tr>
<tr>
<td class="w3-barras">Telefono</td>
<td><?php echo $dt1['telefono'];?></td>
</tr>
<tr>
<td class="w3-barras">Correo</td>
<td><?php echo $dt1['email'];?></td>
</tr>
<?php } ?>
</table><br>

<button onclick="w3.show('#formclave');temail();" class="w3-button w3-round-xxlarge w3-greendrocerca w3-border w3-border-greendrocerca w3-hover-white">Actualizar Datos</button><br><br>

<div id="formclave" style="display: none;">
<input type="hidden" id="coduser" value="<?php echo $dt1['cliente'];?>">
<input type="hidden" id="clavorg" value="<?php echo $dt1['clave'];?>">
<table class="w3-table-all w3-hoverable w3-centered">
<tr>
<td class="w3-barras">Clave Anterior:</td>
<td><input class="w3-input" type="password" placeholder="ingrese su clave anterior" id="clave"></td>
</tr>
<tr>
<tr>
<td class="w3-barras">Nueva Clave:</td>
<td><input class="w3-input" type="password" placeholder="ingrese su nueva clave" id="newclave1"></td>
</tr>
<tr>
<td class="w3-barras">Confirme Nueva Clave:</td>
<td><input class="w3-input" type="password" placeholder="confirme su nueva clave" id="newclave2"></td>
</tr>
<tr>
<td class="w3-barras">Correo:</td>
<td><input class="w3-input" type="text" placeholder="ingrese su correo" value="<?php echo $dt1['email'];?>" id="correo"></td>
</tr>
</table><br>

<button onclick="newclave()" class="w3-button w3-round-xxlarge w3-greendrocerca w3-border w3-border-greendrocerca w3-hover-white">Guardar</button>

</div>


</div>

<div id="overflow2" class="w3-col s6 w3-center w3-small">
  <div id="vista_cuentas">
    <table class="w3-table-all w3-centered w3-hoverable">
    <caption class="w3-barras w3-border w3-center">Cuentas de Banco</caption>
<tr class="w3-barras">
<th>Banco</th>
<th>Nro. Cuenta</th>
<th></th>
<th></th>
</tr>
<?php $count=0; foreach ($mcuenta as $dt2) {
    $count++;
    $id='id'.$count.'';?>
<tr>
<td><?php echo $dt2['nomb_banc'];?></td>
<td><?php echo $dt2['cuenta'];?></td>
<td><input type="hidden" id="<?php echo $id; ?>" value="<?php echo $dt2['id'];?>"></td>
<td><a onclick="elimcuenta($('#<?php echo $id;?>').val());return false;"><img src="images/borrar.png" alt="Eliminar" title="Eliminar" style="width:16px;height:16px;border:0;"></a></td>
</tr>
<?php }?>
</table><br>
<a onclick="w3.show('#registrarcuenta')"><img src="images/registrar.png" alt="Registrar" title="Registrar" style="width:30px;height:30px;border:0;"></a>

<div id='registrarcuenta' style="display:none">
<br>
<table class="w3-table-all w3-center w3-hoverable">

<tr>
    <td class="w3-barras">Banco</td>
    <td><select class="w3-select" id="banco">
        <option value="" selected disable>Seleccione</option>
        <?php foreach ($banco as $dtbanco) {?>
            <option value="<?php echo $dtbanco['cod_banc'];?>"><?php echo $dtbanco['nomb_banc'];?></option>
        <?php } ?>
    </select></td>
</tr>
<tr>
    <td class="w3-barras">Cuenta</td>
    <td><input class="w3-input" type="text" id="cuenta" maxlength="20"></td>
</tr>
</table><br>
    
<button onclick="regcuenta();" class="w3-button w3-round-xxlarge w3-greendrocerca w3-hover-white w3-border w3-hover-border-greendrocerca">Registrar</button>
  </div>


</div>

</div>

<div id="info" class="w3-modal">
    <div class="w3-modal-content w3-card-4">
      <header class="w3-container w3-barras"> 
        <span onclick="document.getElementById('info').style.display='none';" class="w3-button w3-display-topright">&times;</span>
        <h2>Notificación:</h2>
      </header>
      <div class="w3-container" id="reporte">
      </div>
    </div>
  </div>

</div> <!-- fin 3-responsive -->

</body>
</html>