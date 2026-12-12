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

<style>
  @media (max-width:1980px){ 

 #overflow1 {
    width: 750px;
    height: 400px;
    overflow-x: auto; 
    overflow-y: auto;
    font-size: 10px;
    margin-left: 5%;
    margin-top: 5%;
    }
  
#overflow2 {
      width: 250px;
      height: 300px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
      margin-top: 5%;
  
      }

      #overflow3 {
      width: 640px;
      height: 400px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
      margin-top: 5%;
  
      }

      #overflow4 {
      width: 360px;
      height: 280px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
      margin-top: 5%;
  
      }

}

@media (max-width:1180px){ 

 #overflow1 {
    width: 600px;
    height: 400px;
    overflow-x: auto; 
    overflow-y: auto;
    font-size: 10px;
    margin-left: 5%;
    margin-top: 5%;
    }
  
#overflow2 {
      width: 240px;
      height: 270px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
      margin-top: 5%;
  
      }

      #overflow3 {
      width: 320px;
      height: 400px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
      margin-top: 5%;
  
      }

      #overflow4 {
      width: 360px;
      height: 270px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
      margin-top: 5%;
  
      }

}

@media (max-width:600px){ 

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
      width: 300px;
      height: 270px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
      margin-top: 5%;
  
      }

      #overflow3 {
      width: 300px;
      height: 400px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
      margin-top: 5%;
  
      }

      #overflow4 {
      width: 360px;
      height: 270px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
      margin-top: 5%;
  
      }
}

   
</style> 

<script>
$(document).ready(function(){ 
	
	noti_cmbioclave(); 

});</script>
</head>
<body>

<div class="w3-responsive w3-row w3-center">

<div id="overflow1" class="w3-col s6 w3-center">
  <?php if (isset($content)) echo $content;?>
</div>

<div id="overflow2" class="w3-col s6 w3-center"><br>
<label class="w3-barras w3-medium">Bolivares</label><input onclick="w3.show('#bolivares');w3.hide('#dolares');" type="radio" name="moneda" id="moneda">
<label  class="w3-barras w3-medium">Dolares: </label><input onclick="w3.show('#dolares');w3.hide('#bolivares');" type="radio" name="moneda" id="moneda">

<div id="bolivares" style="display:none">
<table class="w3-table-all w3-centered w3-hoverable">
  <tr>
  <td class="w3-barras">Fecha:</td>
  <td><input class="w3-input" type="date" id='fbanco'  value="<?php echo date('Y-m-d');?>" required></td>
  </tr>
  <tr>
  <td class="w3-barras">Banco Origen: </td>
  <td><select class="w3-select w3-padding" id="bancocli" required>
    <option value="" selected disabled>Seleccione</option>
    <?php foreach ($bancos as $dtbanco):?>
      <option value="<?=$dtbanco['cod_banc']?>"><?=$dtbanco['nomb_banc']?></option>
    <?php endforeach ?>
  </select></td>
  </tr>

  <tr>
  <td class="w3-barras">Banco Destino: </td>
  <td><select class="w3-select w3-padding" id="codbanc" required>
    <option value="" selected disabled>Seleccione</option>
    <?php foreach ($bancosd as $dtbn):?>
      <option value="<?=$dtbn['cod_banc']?>"><?=$dtbn['nomb_banc']?></option>
    <?php endforeach ?>
  </select></td>
  </tr>
  
  <tr>
  <td class="w3-barras">Referencia:</td>
  <td><input class="w3-input" type="text" id="numero" placeholder="Referencia..." maxlength="12" pattern="[0-9]{1,12}" required></td>
  </tr>

  <tr>
  <td class="w3-barras">Monto BS:</td>
  <td><input class="w3-input" type="text" id="monto" value="" placeholder="Bs..." maxlength="20" pattern="[0-9]{1,17}[.][0-9]{1,2}" title="(17 Digitos) + (.) + (2 Decimales)" required></td>
  </tr>
  
  <input type="hidden" id="m_dolar" value="0.00">
      
  <tr>
  <td class="w3-barras">Descripcion:</td>
  <td><textarea id="descrip" name="descrip" rows="4" placeholder="Descripcion..." maxlength="255" cols="25"></textarea>
  </tr>
  </table><br>
  <button onclick="regpagosbs();" class="w3-button w3-round-xxlarge w3-greendrocerca w3-hover-white w3-border w3-hover-border-greendrocerca">Registrar</button>

  </div>
  
<div id="dolares" style="display:none">
<table class="w3-table-all w3-centered w3-hoverable">
  <tr>
  <td class="w3-barras">Fecha:</td>
  <td><input class="w3-input" type="date" id='fbanco2'  value="<?php echo date('Y-m-d');?>" required></td>
  </tr>
 
  <input type="hidden" id="bancocli2" value="DIV">

  <input type="hidden" id="codbanc2" value="89">

  <input type="hidden" id="n2" value="N/A">
  
  <input type="hidden" id="m2" value="0.00">
    

  <tr>
  <td class="w3-barras">Monto $:</td>
  <td><input class="w3-input" type="text" id="m_dolar2" placeholder="$..." maxlength="11" value="" pattern="[0-9]{1,8}[.][0-9]{1,2}" title="(8 Digitos) + (.) + (2 Decimales)" required></td>
  </tr>

  <tr>
  <td class="w3-barras">Descripcion:</td>
  <td><textarea id="descrip2" name="descrip2" rows="4"  placeholder="Descripcion..." maxlength="255" cols="25"></textarea>
  </tr>
  </table><br>
  <button onclick="regpagosdl();" class="w3-button w3-round-xxlarge w3-greendrocerca w3-hover-white w3-border w3-hover-border-greendrocerca">Registrar</button>

  </div>

  

</div><br>

<div id="overflow3" class="w3-col s6 w3-center">
  
  <div id="vista_pagos">
  <p class="w3-barras" style="font-size: 16px;">Ultimo 10 Movimientos: </b>
<table class="w3-table-all w3-hoverable w3-center">
<tr class="w3-barras">
<th>Fecha</th>
<th>Descripcion</th>
<th>Referencia</th>
<th>Monto.BS</th>
<th>Monto.$</th>
<th></th>
<th></th>
</tr>

<?php $cont=0; foreach ($historialpagos as $dthistorial) {
 $cont=$cont+1;
 $elim_id_pago= 'elim_id_pago'.$cont.'';
?>
<tr>
  
<td><?php echo $dthistorial['fbanco'];?></td>
<td><?php echo $dthistorial['descrip'];?></td>
<td><?php echo $dthistorial['numero'];?></td>
<td><?php echo $dthistorial['monto'];?></td>
<td><?php echo $dthistorial['mdolar'];?></td>
<input type="hidden" id="<?php echo $elim_id_pago;?>" value="<?php echo $dthistorial['id'];?>">
<?php if ($dthistorial['status']!='E'){ ?>
<td><a onclick="enviarpago($('#<?php echo $elim_id_pago; ?>').val());"><img src="images/cobrado.png" alt="Enviar" title="Enviar" style="width:16px;height:16px;border:0;"></a></td>
<td><a onclick="elim_pago($('#<?php echo $elim_id_pago;?>').val());return false;"><img src="images/borrar.png" alt="Eliminar" title="Eliminar" style="width:16px;height:16px;border:0;"></a></td>
<?php } else { ?>
  <td></td>
  <td></td>
<?php } ?>
</tr>
<?php }?>
</table>
    <?php if (isset($valnoenvia)) {
        if ($valnoenvia>0) {?>
          
          <div class="w3-content w3-section w3-animate-fading w3-border w3-border-greendrocerca w3-barras" style="max-width:360px" id="noenviado2">
        <h2>¡ALERTA!</h2>
        <label class="w3-xlarge">Clic para enviar su pago con éxito. <img src="images/cobrado.png" alt="Enviar" title="Enviar" style="width:50px;height:50px;border:0;"></label></b>
      </div> <?php
    }

      } ?>
</div>

</div>

<div id="info" class="w3-modal">
		<div class="w3-modal-content w3-card-4" style="width: 500px;">
			<header class="w3-container w3-barras w3-padding-large"> 
				<span onclick="document.getElementById('info').style.display='none';" class="w3-button w3-display-topright">&times;</span>
				<h3>¡Notificación!</h3>
			</header>
			<div class="w3-container w3-center" id="reporte"></div>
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

  <div id="overflow4" class="w3-col s6 w3-center">
  <div class="w3-content w3-section" style="max-width:360px"> 
		<?php if (isset($datosnomimg)) {
			foreach ($datosnomimg as $nomimg) {?>
  		<img class="w3-image mySlides w3-round w3-border w3-border-greendrocerca w3-animate-fading" src="uploads/publicidad/<?php echo $nomimg['nom_img'] ?>.<?php echo $nomimg['tip_img'] ?>" style="width: 360px; height: 240px">
		  <?php } } ?>
			</div>
  </div>

</div> <!-- fin 3-responsive -->

</body>
</html>