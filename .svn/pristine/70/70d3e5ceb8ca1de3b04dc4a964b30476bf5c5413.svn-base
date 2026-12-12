<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/w3.css">
    <title>Aspirante</title>
</head>

<style>

    body{
    margin:0;
    padding:0;
    background-image:linear-gradient(to bottom, #E6F68E 0%, #fff 50%, #E6F68E 100%);  
    background-size:cover;
    font-family: sans-serif;
    height: 100vh;
    }

    #overflow1 {
        width: 30%;
    }
    #overflow2{
        width: 70%;
    }


</style>

<body>

<header class="w3-center">
<img src="images/web/portalasp.jpg" class="w3-image w3-round-xlarge w3-border w3-border-greendrocerca" alt="portalasp">
</header><br>

<div class="w3-row-padding w3-center">

<div id="overflow1" class="w3-left-align w3-col s4">
<ul class="w3-ul"><b>
  <li>* Foto Tipo Carnet actualizado.</li>
  <li>* Copia Cedula Vigente.</li>
  <li>* Copia Rif actualizado.</li>
  <li>* Copia Fondo Negro</li>
  <li>* Constancia de los dos ultimos trabajos.</li>
  <li>* Soportes de cursos o talleres ultimos 3 años.</li>
  <li>* Constancia de antecedentes penales.</li>
  <li>* Valoracion Psiquiatrica Vigente.</li>
  <li>* Si posee vehiculo propio. copia del carnet de circulacion.</li>
</b></ul>
</div>

<div id="overflow2"  class="w3-col s8">

<table class="w3-table-all w3-hoverable w3-centered w3-round">
    <tr class="w3-barras">
    <th>Tipo Doc.</th>
    <th>Cedula</th>
    <th>Nombre Completo</th>
    <th>Fecha Nacimiento</th>
    <th>Telefono</th>
    </tr>
    <tr>
    <td><select id="cinac" class="w3-select">
    <option value="" selected disabled>Seleccione</option>
    <option value="V">V</option>
    <option value="E">E</option>
    </select></td>
    <td><input type="text" id="ci" class="w3-input" placeholder="ingrese cedula identidad"></td> 
    <td><input type="text" class="w3-input" id="nomape" placeholder="ingrese nombre completo"></td>  
    <td><input type="date" class="w3-input" id="nac" ></td> 
    <td><input type="text" id="telf_p" class="w3-input" placeholder="ingrese telefono"></td> 
    </tr>
</table><br>

<table class="w3-table-all w3-hoverable w3-centered w3-round">
    <tr class="w3-barras">
    <th>Direccion</th>
    <th>Correo</th>
    <th>Educacion</th>
    <th>Profesion</th>
    <th>Fecha Estudios</th>
    </tr>
    <tr>
    <td><input type="text" class="w3-input" id="dirr" placeholder="ingrese direccion"></td> 
    <td><input type="text" class="w3-input" id="correo" placeholder="ingrese correo"></td> 
    <td><select class="w3-select" id="edu">
        <option value="" disabled selected>Seleccione</option>
        <?php if(isset($educa)) echo $educa;  ?>
    </select></td>
    <td><select class="w3-select" id="prof">
        <option value="" disabled selected>Seleccione</option>
        <?php if(isset($prof)) echo $prof;  ?>
    </select></td> 
    <td><input type="date" class="w3-input" id="fech_ed" ></td> 
    </tr>
</table><br>

  <table class="w3-table-all w3-hoverable w3-centered w3-round">
    <tr class="w3-barras">
    <th>Empresa o Lugar donde Trabajo</th>
    <th>Cargo Ocupado</th>
    <th>Desde</th>
    <th>Hasta</th>
    </tr>

    <tr>
    <td><input type="text" class="w3-input" id="emp" placeholder="ingrese el nombre donde trabajo"></td> 
    <td><input type="text" class="w3-input" id="carg" placeholder="ingrese el cargo ocupado"></td>
    <td><input type="date" class="w3-input" id="dsd" ></td> 
    <td><input type="date" class="w3-input" id="hst" ></td> 
    </tr>
    <tr>
    <td><input type="text" class="w3-input" id="emp2" placeholder="ingrese el nombre donde trabajo"></td> 
    <td><input type="text" class="w3-input" id="carg2" placeholder="ingrese el cargo ocupado"></td>
    <td><input type="date" class="w3-input" id="dsd2" ></td> 
    <td><input type="date" class="w3-input" id="hst2" ></td> 
    </tr>
</table><br>


<table class="w3-table-all w3-hoverable w3-centered w3-round">
    <tr class="w3-barras">
    <th>Tereas Realizadas</th>
    <th>Competencia y Habilidades</th>
    </tr>
    <tr>
    <td><textarea id="tar" cols="40" rows="4"></textarea></td> 
    <td><textarea id="comp" cols="40" rows="4"></textarea></td>  
    </tr>
</table><br>

<table class="w3-table-all w3-hoverable w3-centered">
<tr>
<td class="w3-barras">Soportes para su Curriculum</td>
<td><input type="file" class="w3-button w3-round w3-dark-grey w3-border w3-border-dark-grey" id="files" multiple></td>
</tr>
</table><br>

<input type="submit" class="w3-button w3-round w3-green w3-border w3-border-green" value="GUARDAR" id="btn-gasp">

</div><br>

        </div>

     

<script src="assets/js/jquery-3.3.1.min.js"></script>
<script src="assets/js/w3.js"></script>
<script>var baseUrl= "<?php echo base_url();?>";</script>
<script src="assets/js/functions_user.js?v=3"></script>
<script src="assets/js/sweetalert.min.js"> </script>
</body>
</html>